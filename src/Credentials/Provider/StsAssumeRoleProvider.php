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
use Aws\Core\Credentials\Provider\ContainerCredentialProvider;
use Aws\Core\Credentials\Provider\EnvCredentialProvider;
use Aws\Core\Credentials\Provider\InstanceProfileProvider;
use Aws\Core\Credentials\Provider\ProfileCredentialProvider;
use Aws\Core\Credentials\Provider\SharedConfigProvider;
use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Output\AssumeRoleResponse;
use Aws\Services\Sts\StsClient;
use Aws\Services\Sts\StsClientConfig;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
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
 * This provider handles role profiles configured with `role_arn` plus either
 * `source_profile` or `credential_source`. It preserves the specification's
 * special static-credential termination behavior for chained source profiles.
 * Configuration errors that no retry can fix raise
 * {@see NonRecoverableIdentityException}.
 *
 * @implements ChainIdentityProviderInterface<AwsCredentialsIdentityInterface>
 * @implements IdentityResolverInterface<AwsCredentialsIdentityInterface>
 */
final class StsAssumeRoleProvider implements
    ChainIdentityProviderInterface,
    IdentityResolverInterface
{
    private const STS_REGIONAL_ENDPOINTS_ENV = 'AWS_STS_REGIONAL_ENDPOINTS';
    private const AWS_REGION_ENV = 'AWS_REGION';
    private const AWS_DEFAULT_REGION_ENV = 'AWS_DEFAULT_REGION';
    private static ?string $generatedSessionName = null;

    /** @var null|callable(AwsCredentialsIdentityInterface, string, bool):object */
    private readonly mixed $clientFactory;
    private ?AwsProfile $profile = null;
    private ?AwsConfigFile $profileFile = null;
    private ?string $profileNameOverride = null;
    private ?string $credentialsFilePath = null;
    private ?string $configFilePath = null;
    private ?ProfileCredentialProvider $profileCredentialProvider = null;
    private ?ContainerCredentialProvider $containerCredentialProvider = null;
    private ?SsoSessionProvider $ssoSessionProvider = null;
    private ?LegacySsoProvider $legacySsoProvider = null;

    /**
     * Create an STS assume-role provider.
     *
     * @param null|callable(AwsCredentialsIdentityInterface, string, bool):object $clientFactory
     *     Create STS clients for the resolved source credentials and endpoint.
     */
    public function __construct(
        ?callable $clientFactory = null,
        private readonly ?int $refreshWindowSeconds = null,
        ?ContainerCredentialProvider $containerCredentialProvider = null,
        ?SsoSessionProvider $ssoSessionProvider = null,
        ?LegacySsoProvider $legacySsoProvider = null,
    ) {
        $this->clientFactory = $clientFactory;
        $this->containerCredentialProvider = $containerCredentialProvider;
        $this->ssoSessionProvider = $ssoSessionProvider;
        $this->legacySsoProvider = $legacySsoProvider;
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
        return OrderingConstraint::after(AwsCredentialSource::SHARED_CONFIG->value);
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
     * Register the provider when an assume-role profile is selected.
     *
     * @return void
     */
    public function setup(ChainSetup $setup): void
    {
        $profile = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        if (!$profile instanceof AwsProfile
            || !$this->hasAssumeRoleConfiguration($profile)
            // shortcut: a profile with credential_process uses the process, as in the
            // AWS SDK for PHP v3; v3 checks the credentials-file role_arn before a
            // config-file process, this check treats both files the same.
            || $profile->get('credential_process') !== null
        ) {
            return;
        }

        $resolver = clone $this;
        $resolver->profile = $profile;

        $profileFile = $setup->getProperty(AwsCredentialChainContext::PROFILE_FILE);
        $resolver->profileFile = $profileFile instanceof AwsConfigFile ? $profileFile : null;

        $profileName = $setup->getProperty(AwsCredentialChainContext::PROFILE_NAME_OVERRIDE);
        $resolver->profileNameOverride =
            \is_string($profileName) && $profileName !== '' ? $profileName : null;

        $credentialsFilePath = $setup->getProperty(
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH
        );
        $resolver->credentialsFilePath =
            \is_string($credentialsFilePath) && $credentialsFilePath !== ''
                ? $credentialsFilePath
                : null;

        $configFilePath = $setup->getProperty(AwsCredentialChainContext::CONFIG_FILE_PATH);
        $resolver->configFilePath = \is_string($configFilePath) && $configFilePath !== ''
            ? $configFilePath
            : null;

        $setup->addTerminalResolver(
            new CachingIdentityResolver(
                $resolver,
                $this->refreshWindowSeconds,
                AwsCredentialChain::sameCredential(...)
            ),
            featureIds: $resolver->featureIdsForProfile($profile),
        );
    }

    /**
     * Resolve top-level assumed credentials for the active profile.
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $profile = $this->resolveCurrentProfile();
        if (!$profile instanceof AwsProfile) {
            return IdentityResult::notFound(
                self::class,
                'No assume-role profile is available'
            );
        }

        if (!$this->hasAssumeRoleConfiguration($profile)) {
            return IdentityResult::notFound(
                self::class,
                'No assume-role configuration available'
            );
        }

        return IdentityResult::success($this->resolveAssumeRoleProfile(
            profile: $profile,
            properties: $properties,
            visited: [$profile->name => true],
        ));
    }

    /**
     * Hold no identity state; the wrapping cache handles invalidation.
     */
    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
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
     * @return list<string>
     */
    private function featureIdsForProfile(AwsProfile $profile): array
    {
        return $profile->get('source_profile') !== null
            ? ['o', 'i']
            : ['p', 'i'];
    }

    private function resolveCurrentProfile(): ?AwsProfile
    {
        return $this->loadProfile() ?? $this->profile;
    }

    /**
     * @param array<string, mixed> $properties
     * @param array<string, true> $visited
     */
    private function resolveAssumeRoleProfile(
        AwsProfile $profile,
        array $properties,
        array $visited,
    ): AwsCredentials
    {
        $roleArn = $profile->get('role_arn');
        if ($roleArn === null) {
            throw new NonRecoverableIdentityException('Assume-role profile is missing role_arn');
        }

        $mfaSerial = $profile->get('mfa_serial');
        if ($mfaSerial !== null) {
            throw new NonRecoverableIdentityException('mfa_serial is not yet supported by StsAssumeRoleProvider');
        }

        $sourceCredentials = $this->resolveSourceCredentials($profile, $properties, $visited);
        $endpoint = $this->resolveEndpointConfig($profile->get('region'), $properties, $profile);

        try {
            $response = $this->assumeRole($profile, $sourceCredentials, $endpoint);
        } catch (\Throwable $e) {
            throw new \RuntimeException(
                sprintf('Failed to assume role %s: %s', $roleArn, $e->getMessage()),
                previous: $e,
            );
        }

        return self::parseCredentials($response);
    }

    /**
     * @param array<string, mixed> $properties
     * @param array<string, true> $visited
     */
    private function resolveSourceCredentials(
        AwsProfile $profile,
        array $properties,
        array $visited,
    ): AwsCredentialsIdentityInterface
    {
        $sourceProfile = $profile->get('source_profile');
        $credentialSource = $profile->get('credential_source');

        if ($sourceProfile !== null && $credentialSource !== null) {
            throw new NonRecoverableIdentityException(
                'Assume-role profile cannot set both source_profile and credential_source'
            );
        }

        if ($sourceProfile !== null) {
            return $this->resolveFromSourceProfile($profile, $sourceProfile, $properties, $visited);
        }

        if ($credentialSource !== null) {
            return $this->resolveFromCredentialSource($credentialSource);
        }

        throw new NonRecoverableIdentityException(
            'Assume-role profile requires either source_profile or credential_source'
        );
    }

    /**
     * @param array<string, mixed> $properties
     * @param array<string, true> $visited
     */
    private function resolveFromSourceProfile(
        AwsProfile $currentProfile,
        string $sourceProfileName,
        array $properties,
        array $visited,
    ): AwsCredentialsIdentityInterface
    {
        $sourceProfile = $this->loadProfileFile()->getProfile($sourceProfileName);
        if (!$sourceProfile instanceof AwsProfile) {
            throw new NonRecoverableIdentityException('Source profile ' . $sourceProfileName . ' does not exist');
        }

        if ($sourceProfileName === $currentProfile->name) {
            $selfStatic = $this->resolveStaticCredentials($sourceProfile, true);
            if ($selfStatic !== null) {
                return $selfStatic;
            }
        }

        if (isset($visited[$sourceProfileName])) {
            throw new NonRecoverableIdentityException(
                'Source profile ' . $sourceProfileName
                . ' creates a circular assume-role chain'
            );
        }

        $static = $this->resolveStaticCredentials($sourceProfile, true);
        if ($static !== null) {
            return $static;
        }

        $nextVisited = $visited;
        $nextVisited[$sourceProfileName] = true;

        if ($this->hasAssumeRoleConfiguration($sourceProfile)) {
            return $this->resolveAssumeRoleProfile($sourceProfile, $properties, $nextVisited);
        }

        if ($sourceProfile->hasSsoSessionCredentialSource()) {
            return $this->resolveSsoSessionSource($sourceProfile);
        }

        if ($sourceProfile->hasLegacySsoCredentialSource()) {
            return $this->resolveLegacySsoSource($sourceProfile);
        }

        $command = $sourceProfile->get('credential_process');
        if ($command !== null) {
            return $this->resolveCredentialProcess($command);
        }

        throw new NonRecoverableIdentityException(
            'Source profile ' . $sourceProfileName
            . ' has no resolvable credential source'
        );
    }

    private function resolveFromCredentialSource(
        string $credentialSource
    ): AwsCredentialsIdentityInterface
    {
        return match ($credentialSource) {
            'Environment' => $this->resolveEnvironmentSource(),
            'Ec2InstanceMetadata' => $this->resolveEc2InstanceMetadataSource(),
            'EcsContainer' => $this->resolveEcsContainerSource(),
            default => throw new NonRecoverableIdentityException(
                'Unsupported credential_source: ' . $credentialSource
            ),
        };
    }

    private function resolveEnvironmentSource(): AwsCredentialsIdentityInterface
    {
        $accessKey = self::readEnv(EnvCredentialProvider::ACCESS_KEY_ENV);
        $secretKey = self::readEnv(EnvCredentialProvider::SECRET_KEY_ENV);
        $sessionToken = self::readEnv(EnvCredentialProvider::SESSION_TOKEN_ENV);
        if ($accessKey === null && $secretKey === null && $sessionToken === null) {
            throw new \RuntimeException(
                'credential_source=Environment did not produce credentials'
            );
        }

        if ($accessKey === null || $secretKey === null) {
            throw new \RuntimeException(
                'credential_source=Environment produced partial credentials'
            );
        }

        return new AwsCredentials(
            accessKeyId: $accessKey,
            secretAccessKey: $secretKey,
            sessionToken: $sessionToken,
        );
    }

    private function resolveEcsContainerSource(): AwsCredentialsIdentityInterface
    {
        return (
            $this->containerCredentialProvider ?? new ContainerCredentialProvider()
        )->resolveIdentity()->unwrap();
    }

    private function resolveEc2InstanceMetadataSource(): AwsCredentialsIdentityInterface
    {
        $provider = new InstanceProfileProvider();

        return $this->resolveSetupIdentity(
            $provider,
            $this->resolveCurrentProfile(),
            'credential_source=Ec2InstanceMetadata did not produce credentials',
        );
    }

    private function resolveLegacySsoSource(
        AwsProfile $sourceProfile
    ): AwsCredentialsIdentityInterface
    {
        $provider = $this->legacySsoProvider ?? new LegacySsoProvider();

        return $this->resolveSetupIdentity(
            $provider,
            $sourceProfile,
            'Source profile ' . $sourceProfile->name . ' did not produce legacy SSO credentials',
        );
    }

    private function resolveSsoSessionSource(
        AwsProfile $sourceProfile
    ): AwsCredentialsIdentityInterface
    {
        $provider = $this->ssoSessionProvider ?? new SsoSessionProvider();

        return $this->resolveSetupIdentity(
            $provider,
            $sourceProfile,
            'Source profile ' . $sourceProfile->name . ' did not produce SSO session credentials',
        );
    }

    /**
     * @param ChainIdentityProviderInterface<AwsCredentialsIdentityInterface>&IdentityResolverInterface<AwsCredentialsIdentityInterface> $provider
     */
    private function resolveSetupIdentity(
        ChainIdentityProviderInterface&IdentityResolverInterface $provider,
        ?AwsProfile $profile,
        string $missingMessage,
    ): AwsCredentialsIdentityInterface
    {
        $setup = $this->newSetup($profile);
        $setup->setCurrentProvider($provider);
        $provider->setup($setup);

        if ($setup->registrations() === []) {
            throw new \RuntimeException($missingMessage);
        }

        return $setup->registrations()[0]['resolver']
            ->resolveIdentity()
            ->unwrap();
    }

    /**
     * @return ChainSetup<AwsCredentialsIdentityInterface>
     */
    private function newSetup(?AwsProfile $profile): ChainSetup
    {
        /** @var ChainSetup<AwsCredentialsIdentityInterface> $setup */
        $setup = new ChainSetup([
            AwsCredentialChainContext::PROFILE_FILE => $this->loadProfileFile(),
            AwsCredentialChainContext::PROFILE => $profile,
            AwsCredentialChainContext::PROFILE_NAME_OVERRIDE => $this->profileNameOverride,
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH => $this->credentialsFilePath,
            AwsCredentialChainContext::CONFIG_FILE_PATH => $this->configFilePath,
        ]);

        return $setup;
    }

    private function resolveStaticCredentials(AwsProfile $profile, bool $strict): ?AwsCredentials
    {
        $accessKey = $profile->get('aws_access_key_id');
        $secretKey = $profile->get('aws_secret_access_key');
        $sessionToken = $profile->get('aws_session_token');

        if ($accessKey === null && $secretKey === null) {
            return null;
        }

        if ($accessKey === null || $secretKey === null) {
            if ($strict) {
                throw new \RuntimeException(
                    'Profile ' . $profile->name . ' has partial static credentials'
                );
            }

            return null;
        }

        return new AwsCredentials($accessKey, $secretKey, $sessionToken);
    }

    private function resolveCredentialProcess(string $command): AwsCredentials
    {
        return $this->profileCredentialProvider()->resolveCredentialProcessCommand($command);
    }

    private function hasAssumeRoleConfiguration(AwsProfile $profile): bool
    {
        return $profile->get('role_arn') !== null
            && $profile->get('web_identity_token_file') === null;
    }

    private function profileCredentialProvider(): ProfileCredentialProvider
    {
        return $this->profileCredentialProvider
            ??= new ProfileCredentialProvider($this->refreshWindowSeconds);
    }

    private function loadProfile(): ?AwsProfile
    {
        $profileFile = $this->loadProfileFile();
        $profileName = $this->profileNameOverride
            ?? self::readEnv(SharedConfigProvider::ENV_PROFILE)
            ?? 'default';

        return $profileFile->getProfile($profileName);
    }

    private function loadProfileFile(): AwsConfigFile
    {
        if ($this->profileFile instanceof AwsConfigFile) {
            return $this->profileFile;
        }

        return $this->profileFile = SharedConfigProvider::loadConfigFile(
            $this->credentialsFilePath,
            $this->configFilePath
        );
    }

    /**
     * @param ?string $sourceRegion
     * @param array<string, mixed> $properties
     * @return array{region:string, useGlobalEndpoint:bool, key:string}
     */
    private function resolveEndpointConfig(
        ?string $sourceRegion,
        array $properties,
        ?AwsProfile $profile,
    ): array
    {
        $region = $sourceRegion;
        if ($region === null || $region === '') {
            $override = $properties['region'] ?? null;
            $region = \is_string($override) && $override !== '' ? $override : null;
        }

        $region ??= self::readEnv(self::AWS_REGION_ENV);
        $region ??= self::readEnv(self::AWS_DEFAULT_REGION_ENV);
        $region ??= $profile?->get('region');

        $mode = self::readEnv(self::STS_REGIONAL_ENDPOINTS_ENV)
            ?? $profile?->get('sts_regional_endpoints');

        if ($region === null) {
            return [
                'region' => 'us-east-1',
                'useGlobalEndpoint' => true,
                'key' => 'us-east-1|global',
            ];
        }

        $useGlobalEndpoint = \strcasecmp((string) $mode, 'legacy') === 0;

        return [
            'region' => $region,
            'useGlobalEndpoint' => $useGlobalEndpoint,
            'key' => $region . '|' . ($useGlobalEndpoint ? 'global' : 'regional'),
        ];
    }

    private function getStsClient(
        AwsCredentialsIdentityInterface $sourceCredentials,
        string $region,
        bool $useGlobalEndpoint,
    ): object
    {
        if ($this->clientFactory !== null) {
            return ($this->clientFactory)($sourceCredentials, $region, $useGlobalEndpoint);
        }

        return new StsClient(new StsClientConfig(
            region: $region,
            credentials: $sourceCredentials,
            useGlobalEndpoint: $useGlobalEndpoint,
        ));
    }

    /**
     * @param array{region:string, useGlobalEndpoint:bool, key:string} $endpoint
     */
    private function assumeRole(
        AwsProfile $profile,
        AwsCredentialsIdentityInterface $sourceCredentials,
        array $endpoint,
    ): AssumeRoleResponse
    {
        $client = $this->getStsClient(
            $sourceCredentials,
            $endpoint['region'],
            $endpoint['useGlobalEndpoint'],
        );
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

        return new AwsCredentials(
            accessKeyId: $credentials->accessKeyId,
            secretAccessKey: $credentials->secretAccessKey,
            sessionToken: $credentials->sessionToken,
            expiration: $credentials->expiration,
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

    private static function readEnv(string $name): ?string
    {
        $value = $_ENV[$name] ?? getenv($name);
        if ($value === false || $value === '') {
            return null;
        }

        return (string) $value;
    }
}
