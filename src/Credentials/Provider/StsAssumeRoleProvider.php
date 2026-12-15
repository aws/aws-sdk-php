<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials\Provider;

use Aws\Core\Credentials\AwsConfigFile;
use Aws\Core\Credentials\AwsCredentialChain;
use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\AwsProfile;
use Aws\Core\Credentials\Provider\ProfileKeysProvider;
use Aws\Core\Credentials\Provider\SharedConfigProvider;
use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Output\AssumeRoleResponse;
use Aws\Services\Sts\StsClient;
use Aws\Services\Sts\StsClientConfig;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\Aws\StaticCredentialProvider;
use Smithy\Auth\CachingIdentityResolver;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\NonRecoverableIdentityException;
use Smithy\Auth\OrderingConstraint;

/**
 * Resolve credentials with STS AssumeRole from shared-config profiles.
 *
 * This provider handles a selected profile with `role_arn` and no
 * `web_identity_token_file`. During assembly it builds the role's source
 * path, a fixed list of resolvers:
 *
 * - `credential_source` requests the named provider (`Environment`,
 *   `EcsContainer` or `Ec2InstanceMetadata`) from the chain setup.
 * - `source_profile` resolves the source profile's session or static keys,
 *   its own role (recursively), web identity, SSO session, legacy SSO, login
 *   or `credential_process`, in that order. Keys end the path. Sources other
 *   than keys and roles come from the provider installed for that slot.
 * - A profile that names itself as `source_profile` uses its own keys.
 *
 * Invalid configuration fails assembly with an
 * {@see \InvalidArgumentException}: both or neither of `source_profile` and
 * `credential_source`, a missing or source-less profile, a self-reference
 * without keys, a cycle such as `A -> B -> A`, and a source whose provider is
 * not installed. STS calls run at resolution, and need a region (profile
 * `region`, the `region` property, `AWS_REGION` or `AWS_DEFAULT_REGION`);
 * without one, and for `mfa_serial`, resolution raises
 * {@see NonRecoverableIdentityException}.
 *
 * @implements IdentityResolverInterface<AwsCredentialsIdentityInterface>
 */
final class StsAssumeRoleProvider implements
    ChainIdentityProviderInterface,
    IdentityResolverInterface
{
    private const AWS_REGION_ENV = 'AWS_REGION';
    private const AWS_DEFAULT_REGION_ENV = 'AWS_DEFAULT_REGION';

    /**
     * Source-profile types resolved by other providers, after keys, roles and
     * web identity.
     */
    private const PROFILE_SOURCES = [
        AwsCredentialSource::PROFILE_SSO_SESSION,
        AwsCredentialSource::PROFILE_LEGACY_SSO,
        AwsCredentialSource::PROFILE_LOGIN,
        AwsCredentialSource::PROFILE_CREDENTIAL_PROCESS,
    ];

    private static ?string $generatedSessionName = null;

    /** @var null|callable(AwsCredentialsIdentityInterface, string):object */
    private readonly mixed $clientFactory;
    private ?AwsProfile $profile = null;
    /** @var IdentityResolverInterface<IdentityInterface>|null */
    private ?IdentityResolverInterface $sourceResolver = null;
    /** @var array<string, ?string> */
    private array $regionEnv = [];

    /**
     * Create an STS assume-role provider.
     *
     * @param null|callable(AwsCredentialsIdentityInterface, string):object $clientFactory
     *     Create STS clients for the resolved source credentials and region.
     */
    public function __construct(
        ?callable $clientFactory = null,
        private readonly ?int $refreshWindowSeconds = null,
    ) {
        $this->clientFactory = $clientFactory;
    }

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return AwsCredentialSource::PROFILE_ASSUME_ROLE->canonicalName();
    }

    /**
     * Return the provider ordering.
     */
    public function ordering(): OrderingConstraint
    {
        return OrderingConstraint::standard(AwsCredentialSource::PROFILE_ASSUME_ROLE->value);
    }

    /**
     * Return the emitted feature IDs.
     *
     * @return list<string>
     */
    public function featureIds(): array
    {
        return ['o', 'i'];
    }

    /**
     * Build the selected role's source path and register it as a terminal
     * resolver.
     *
     * @return void
     * @throws \InvalidArgumentException When the source path is invalid.
     */
    public function setup(string $identityType, ChainSetup $setup): void
    {
        $profile = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        if (!\is_a(AwsCredentials::class, $identityType, true)
            || !$profile instanceof AwsProfile
            || !self::isAssumeRoleProfile($profile)
        ) {
            return;
        }

        $setup->addTerminalResolver(
            new CachingIdentityResolver(
                $this->assumeRoleStep($profile, $identityType, $setup, [$profile->name]),
                $this->refreshWindowSeconds,
                AwsCredentialChain::sameCredential(...)
            ),
            featureIds: $profile->get('source_profile') !== null
                ? ['o', 'i']
                : ['p', 'i'],
        );
    }

    /**
     * Assume the role with the credentials from the assembled source path.
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $profile = $this->profile;
        $sourceResolver = $this->sourceResolver;
        if ($profile === null || $sourceResolver === null) {
            return IdentityResult::notFound(
                self::class,
                'No assume-role profile is assembled; use StsAssumeRoleProvider in a credential chain'
            );
        }

        $roleArn = (string) $profile->get('role_arn');
        if ($profile->get('mfa_serial') !== null) {
            throw new NonRecoverableIdentityException('mfa_serial is not yet supported by StsAssumeRoleProvider');
        }

        $sourceCredentials = $sourceResolver->resolveIdentity($properties)->unwrap();
        if (!$sourceCredentials instanceof AwsCredentialsIdentityInterface) {
            throw new \UnexpectedValueException(
                'The source of role ' . $roleArn . ' resolved ' . $sourceCredentials::class . ', not AWS credentials'
            );
        }
        $region = $this->resolveRegion($properties, $profile);

        try {
            $response = $this->assumeRole($profile, $sourceCredentials, $region);
        } catch (\Throwable $e) {
            throw new \RuntimeException(
                sprintf('Failed to assume role %s: %s', $roleArn, $e->getMessage()),
                previous: $e,
            );
        }

        return IdentityResult::success(self::parseCredentials($response));
    }

    /**
     * Hold no identity state; the wrapping cache handles invalidation.
     */
    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
    }

    /**
     * Return true: each AssumeRole call returns new credentials.
     */
    public function isInvalidationSupported(): bool
    {
        return true;
    }

    /**
     * Reset the generated session name used by tests.
     *
     * @return void
     */
    public static function resetGeneratedSessionNameForTests(): void
    {
        self::$generatedSessionName = null;
    }

    /**
     * Return true for a profile with `role_arn` and no web identity token.
     */
    private static function isAssumeRoleProfile(AwsProfile $profile): bool
    {
        return $profile->get('role_arn') !== null
            && $profile->get('web_identity_token_file') === null;
    }

    /**
     * @param class-string<IdentityInterface> $identityType
     * @param ChainSetup $setup
     * @param list<string> $path Profile names from the selected profile.
     */
    private function assumeRoleStep(
        AwsProfile $profile,
        string $identityType,
        ChainSetup $setup,
        array $path
    ): self
    {
        $step = clone $this;
        $step->profile = $profile;
        $step->sourceResolver = $this->roleSource($profile, $identityType, $setup, $path);
        $step->regionEnv = [
            self::AWS_REGION_ENV => $setup->getenv(self::AWS_REGION_ENV),
            self::AWS_DEFAULT_REGION_ENV => $setup->getenv(self::AWS_DEFAULT_REGION_ENV),
        ];

        return $step;
    }

    /**
     * @param class-string<IdentityInterface> $identityType
     * @param ChainSetup $setup
     * @param list<string> $path
     * @return IdentityResolverInterface<IdentityInterface>
     */
    private function roleSource(
        AwsProfile $profile,
        string $identityType,
        ChainSetup $setup,
        array $path
    ): IdentityResolverInterface
    {
        $sourceProfile = $profile->get('source_profile');
        $credentialSource = $profile->get('credential_source');
        if ($sourceProfile !== null && $credentialSource !== null) {
            throw self::invalidSourceProfile($profile->name, 'sets both source_profile and credential_source');
        }

        if ($credentialSource !== null) {
            return $setup->sourceResolver($credentialSource, $identityType)
                ?? throw self::missingSourceProvider($credentialSource);
        }

        if ($sourceProfile === null) {
            throw self::invalidSourceProfile($profile->name, 'sets neither source_profile nor credential_source');
        }

        if ($sourceProfile === $profile->name) {
            $keys = ProfileKeysProvider::credentials($profile)
                ?? throw self::invalidSourceProfile($sourceProfile, 'names itself as source_profile without complete keys');

            return new StaticCredentialProvider($keys);
        }

        if (\in_array($sourceProfile, $path, true)) {
            throw new \InvalidArgumentException(
                'Source profile cycle: ' . \implode(' -> ', [...$path, $sourceProfile])
            );
        }

        $source = self::profileFile($setup)->getProfile($sourceProfile)
            ?? throw self::invalidSourceProfile($sourceProfile, 'does not exist');

        return $this->sourceProfileResolver($source, $identityType, $setup, [...$path, $sourceProfile]);
    }

    /**
     * @param class-string<IdentityInterface> $identityType
     * @param ChainSetup $setup
     * @param list<string> $path
     * @return IdentityResolverInterface<IdentityInterface>
     */
    private function sourceProfileResolver(
        AwsProfile $source,
        string $identityType,
        ChainSetup $setup,
        array $path
    ): IdentityResolverInterface
    {
        $keys = ProfileKeysProvider::credentials($source);
        if ($keys !== null) {
            return new StaticCredentialProvider($keys);
        }

        if ($source->get('aws_access_key_id') !== null || $source->get('aws_secret_access_key') !== null) {
            throw self::invalidSourceProfile($source->name, 'has partial static credentials');
        }

        if ($source->get('role_arn') !== null && $source->get('web_identity_token_file') !== null) {
            return self::providerForProfile(AwsCredentialSource::PROFILE_WEB_IDENTITY, $source, $identityType, $setup);
        }

        if ($source->get('role_arn') !== null) {
            return $this->assumeRoleStep($source, $identityType, $setup, $path);
        }

        $detected = $source->detectedCredentialSources();
        foreach (self::PROFILE_SOURCES as $slot) {
            if (\in_array($slot, $detected, true)) {
                return self::providerForProfile($slot, $source, $identityType, $setup);
            }
        }

        throw self::invalidSourceProfile($source->name, 'has no credential source');
    }

    /**
     * Ask the provider installed for a slot to resolve a source profile.
     *
     * @param class-string<IdentityInterface> $identityType
     * @param ChainSetup $setup
     * @return IdentityResolverInterface<IdentityInterface>
     */
    private static function providerForProfile(
        AwsCredentialSource $slot,
        AwsProfile $source,
        string $identityType,
        ChainSetup $setup
    ): IdentityResolverInterface
    {
        $selected = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        $setup->setProperty(AwsCredentialChainContext::PROFILE, $source);
        try {
            $resolver = $setup->sourceResolver($slot->canonicalName(), $identityType);
        } finally {
            $setup->setProperty(AwsCredentialChainContext::PROFILE, $selected);
        }

        return $resolver ?? throw self::missingSourceProvider($slot->canonicalName());
    }

    /**
     * @param ChainSetup $setup
     */
    private static function profileFile(ChainSetup $setup): AwsConfigFile
    {
        $profileFile = $setup->getProperty(AwsCredentialChainContext::PROFILE_FILE);
        if ($profileFile instanceof AwsConfigFile) {
            return $profileFile;
        }

        $credentialsFile = $setup->getProperty(AwsCredentialChainContext::CREDENTIALS_FILE_PATH);
        $configFile = $setup->getProperty(AwsCredentialChainContext::CONFIG_FILE_PATH);

        return SharedConfigProvider::loadConfigFile(
            \is_string($credentialsFile) ? $credentialsFile : null,
            \is_string($configFile) ? $configFile : null
        );
    }

    private static function invalidSourceProfile(string $profile, string $reason): \InvalidArgumentException
    {
        return new \InvalidArgumentException('Invalid source profile ' . $profile . ': ' . $reason);
    }

    private static function missingSourceProvider(string $name): \InvalidArgumentException
    {
        $package = '';
        foreach (AwsCredentialSource::cases() as $slot) {
            if (\strcasecmp($slot->canonicalName(), $name) === 0) {
                $package = $slot->moduleSuggestion();
            }
        }

        return new \InvalidArgumentException(
            'Credential source ' . $name . ' is not installed'
            . ($package === '' ? '.' : "; add '" . $package . "' to your dependencies.")
        );
    }

    /**
     * @param array<string, mixed> $properties
     */
    private function resolveRegion(array $properties, AwsProfile $profile): string
    {
        $region = $profile->get('region');
        if ($region === null) {
            $override = $properties['region'] ?? null;
            $region = \is_string($override) && $override !== '' ? $override : null;
        }

        $region ??= $this->regionEnv[self::AWS_REGION_ENV] ?? null;
        $region ??= $this->regionEnv[self::AWS_DEFAULT_REGION_ENV] ?? null;

        if ($region === null) {
            throw new NonRecoverableIdentityException(
                'StsAssumeRoleProvider could not resolve a region for STS. Set the region option, AWS_REGION, '
                . 'or `region` in the profile.'
            );
        }

        return $region;
    }

    private function getStsClient(
        AwsCredentialsIdentityInterface $sourceCredentials,
        string $region,
    ): object
    {
        if ($this->clientFactory !== null) {
            return ($this->clientFactory)($sourceCredentials, $region);
        }

        return new StsClient(new StsClientConfig(
            region: $region,
            credentials: $sourceCredentials,
        ));
    }

    private function assumeRole(
        AwsProfile $profile,
        AwsCredentialsIdentityInterface $sourceCredentials,
        string $region,
    ): AssumeRoleResponse
    {
        $client = $this->getStsClient($sourceCredentials, $region);
        if (!method_exists($client, 'assumeRole')) {
            throw new \RuntimeException('Configured STS client does not support AssumeRole');
        }

        $request = new AssumeRoleRequest(
            roleArn: (string) $profile->get('role_arn'),
            roleSessionName: $profile->get('role_session_name')
                ?? self::generatedSessionName(),
            durationSeconds: $this->parseDurationSeconds(
                $profile->get('duration_seconds')
            ),
            externalId: $profile->get('external_id'),
        );

        /** @var AssumeRoleResponse $response */
        $response = $client->assumeRole($request);

        return $response;
    }

    private static function parseCredentials(AssumeRoleResponse $response): AwsCredentials
    {
        $credentials = $response->credentials;
        if ($credentials === null
            || $credentials->accessKeyId === null
            || $credentials->secretAccessKey === null
            || $credentials->sessionToken === null
        ) {
            throw new \RuntimeException(
                'STS AssumeRole response did not include complete credentials'
            );
        }

        // The account ID is the fifth field of the assumed-role ARN.
        $arnParts = \explode(':', (string) $response->assumedRoleUser?->arn);
        $accountId = $arnParts[4] ?? '';

        return new AwsCredentials(
            accessKeyId: $credentials->accessKeyId,
            secretAccessKey: $credentials->secretAccessKey,
            sessionToken: $credentials->sessionToken,
            expiration: $credentials->expiration,
            accountId: $accountId === '' ? null : $accountId,
        );
    }

    private function parseDurationSeconds(?string $duration): ?int
    {
        if ($duration === null || $duration === '') {
            return null;
        }

        return ctype_digit($duration) ? (int) $duration : null;
    }

    private static function generatedSessionName(): string
    {
        if (self::$generatedSessionName !== null) {
            return self::$generatedSessionName;
        }

        self::$generatedSessionName = 'aws-sdk-php-' . bin2hex(random_bytes(16));

        return self::$generatedSessionName;
    }
}
