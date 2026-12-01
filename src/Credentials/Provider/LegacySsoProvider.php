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
use Aws\Core\Credentials\Provider\SharedConfigProvider;
use Aws\Services\Sso\Input\GetRoleCredentialsRequest;
use Aws\Services\Sso\Output\GetRoleCredentialsResponse;
use Aws\Services\Sso\SsoClient;
use Aws\Services\Sso\SsoClientConfig;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\CachingIdentityResolver;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\NoAuthScheme;
use Smithy\Auth\NonRecoverableIdentityException;
use Smithy\Auth\OrderingConstraint;
use Smithy\Client\Auth\StaticAuthSchemeResolver;

/**
 * Resolve credentials from the legacy inline SSO profile format.
 *
 * This provider owns profiles with inline `sso_start_url` / `sso_region`
 * configuration and no `sso_session`. It reloads the cached SSO access token
 * from disk whenever AWS role credentials must be acquired or refreshed. The
 * token cache key remains the unresolved `sso_start_url`, matching the legacy
 * behavior.
 *
 * @implements ChainIdentityProviderInterface<AwsCredentialsIdentityInterface>
 * @implements IdentityResolverInterface<AwsCredentialsIdentityInterface>
 */
final class LegacySsoProvider implements
    ChainIdentityProviderInterface,
    IdentityResolverInterface
{
    private const INVALID_SESSION_MESSAGE = 'The SSO session associated with this profile has expired or is otherwise invalid. To refresh this SSO session run aws sso login with the corresponding profile.';

    /** @var null|callable(string):object */
    private readonly mixed $clientFactory;
    private ?AwsProfile $profile = null;
    private ?AwsConfigFile $profileFile = null;
    private ?string $profileNameOverride = null;
    private ?string $credentialsFilePath = null;
    private ?string $configFilePath = null;
    /** @var array<string, object> */
    private array $ssoClients = [];

    /**
     * @param null|callable(string):object $clientFactory
     */
    public function __construct(
        ?callable $clientFactory = null,
        private readonly ?int $refreshWindowSeconds = null,
        private readonly ?string $cacheDirectory = null,
    ) {
        $this->clientFactory = $clientFactory;
    }

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return AwsCredentialSource::PROFILE_LEGACY_SSO->canonicalName();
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
        return ['t', 'u'];
    }

    /**
     * Register the provider for supported legacy SSO profiles.
     *
     * @return void
     */
    public function setup(ChainSetup $setup): void
    {
        $resolver = clone $this;
        $profileFile = $setup->getProperty(AwsCredentialChainContext::PROFILE_FILE);
        $resolver->profileFile = $profileFile instanceof AwsConfigFile ? $profileFile : null;
        $resolver->profile = $resolver->resolveProfileFromSetup($setup);

        $profileName = $setup->getProperty(AwsCredentialChainContext::PROFILE_NAME_OVERRIDE);
        $resolver->profileNameOverride = \is_string($profileName) && $profileName !== '' ? $profileName : null;

        $credentialsFilePath = $setup->getProperty(AwsCredentialChainContext::CREDENTIALS_FILE_PATH);
        $resolver->credentialsFilePath = \is_string($credentialsFilePath) && $credentialsFilePath !== ''
            ? $credentialsFilePath
            : null;

        $configFilePath = $setup->getProperty(AwsCredentialChainContext::CONFIG_FILE_PATH);
        $resolver->configFilePath = \is_string($configFilePath) && $configFilePath !== ''
            ? $configFilePath
            : null;

        if (!$resolver->supportsProfile($resolver->profile)) {
            return;
        }

        $setup->addResolver(new CachingIdentityResolver(
            $resolver,
            $this->refreshWindowSeconds,
            AwsCredentialChain::sameCredential(...)
        ));
    }

    /**
     * Resolve credentials from a legacy SSO profile.
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $profile = $this->profile ?? $this->loadProfile();
        if (!$profile instanceof AwsProfile || !$this->supportsProfile($profile)) {
            return IdentityResult::notFound(
                self::class,
                'No legacy SSO configuration available'
            );
        }

        $source = $this->resolveProfileSource($profile);

        $request = new GetRoleCredentialsRequest(
            roleName: $source['roleName'],
            accountId: $source['accountId'],
            accessToken: $this->loadLegacyAccessToken($source['startUrl']),
        );

        try {
            $client = $this->getSsoClient($source['region']);
            if (!method_exists($client, 'getRoleCredentials')) {
                throw new \RuntimeException('Configured SSO client does not support GetRoleCredentials');
            }

            /** @var GetRoleCredentialsResponse $response */
            $response = $client->getRoleCredentials($request);
        } catch (\Throwable $e) {
            throw new \RuntimeException(
                sprintf(
                    'Failed to resolve legacy SSO credentials (account=%s, role=%s): %s',
                    $source['accountId'],
                    $source['roleName'],
                    $e->getMessage(),
                ),
                previous: $e,
            );
        }

        return IdentityResult::success(
            self::parseCredentials($response, $source['accountId'])
        );
    }

    /**
     * Hold no identity state; the wrapping cache handles invalidation.
     */
    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
    }

    /**
     * @return array{startUrl:string, region:string, accountId:string, roleName:string}
     */
    private function resolveProfileSource(AwsProfile $profile): array
    {
        $startUrl = $profile->get('sso_start_url');
        $region = $profile->get('sso_region');
        $accountId = $profile->get('sso_account_id');
        $roleName = $profile->get('sso_role_name');

        $missing = [];
        if ($startUrl === null) {
            $missing[] = 'sso_start_url';
        }
        if ($region === null) {
            $missing[] = 'sso_region';
        }
        if ($accountId === null) {
            $missing[] = 'sso_account_id';
        }
        if ($roleName === null) {
            $missing[] = 'sso_role_name';
        }

        if ($startUrl === null || $region === null || $accountId === null || $roleName === null) {
            throw new \RuntimeException(
                sprintf(
                    'Legacy SSO profile %s is invalid: missing %s',
                    $profile->name,
                    implode(', ', $missing),
                ),
            );
        }

        return [
            'startUrl' => $startUrl,
            'region' => $region,
            'accountId' => $accountId,
            'roleName' => $roleName,
        ];
    }

    private function supportsProfile(?AwsProfile $profile): bool
    {
        return $profile instanceof AwsProfile && $profile->hasLegacySsoCredentialSource();
    }

    private function loadLegacyAccessToken(string $startUrl): string
    {
        $path = $this->legacyTokenPath($startUrl);
        $contents = @file_get_contents($path);
        if ($contents === false) {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        $data = json_decode($contents, true);
        if (!\is_array($data)) {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        $accessToken = $data['accessToken'] ?? null;
        $expiresAt = $data['expiresAt'] ?? null;
        if (!\is_string($accessToken) || $accessToken === '' || !\is_string($expiresAt) || $expiresAt === '') {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        try {
            $expiration = new \DateTimeImmutable($expiresAt);
        } catch (\Exception) {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        if ((float) $expiration->getTimestamp() <= microtime(true)) {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        return $accessToken;
    }

    private function legacyTokenPath(string $startUrl): string
    {
        $cacheDirectory = $this->cacheDirectory ?? self::defaultCacheDirectory();
        if ($cacheDirectory === null || $cacheDirectory === '') {
            throw new \RuntimeException('Unable to determine AWS SSO cache directory');
        }

        return rtrim($cacheDirectory, '/\\') . DIRECTORY_SEPARATOR . sha1($startUrl) . '.json';
    }

    private function getSsoClient(string $region): object
    {
        if (isset($this->ssoClients[$region])) {
            return $this->ssoClients[$region];
        }

        $client = $this->clientFactory !== null
            ? ($this->clientFactory)($region)
            : new SsoClient(new SsoClientConfig(
                region: $region,
                credentials: null,
                supportedAuthSchemes: [NoAuthScheme::instance()],
                authSchemeResolver: StaticAuthSchemeResolver::noAuth(),
            ));

        return $this->ssoClients[$region] = $client;
    }

    /**
     * @param ChainSetup<AwsCredentialsIdentityInterface> $setup
     */
    private function resolveProfileFromSetup(ChainSetup $setup): ?AwsProfile
    {
        $profile = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        if ($profile instanceof AwsProfile) {
            return $profile;
        }

        $credentialsFilePath = $setup->getProperty(AwsCredentialChainContext::CREDENTIALS_FILE_PATH);
        $configFilePath = $setup->getProperty(AwsCredentialChainContext::CONFIG_FILE_PATH);
        $profileName = $setup->getProperty(AwsCredentialChainContext::PROFILE_NAME_OVERRIDE);

        return $this->loadProfile(
            credentialsFilePath: \is_string($credentialsFilePath) && $credentialsFilePath !== '' ? $credentialsFilePath : null,
            configFilePath: \is_string($configFilePath) && $configFilePath !== '' ? $configFilePath : null,
            profileName: \is_string($profileName) && $profileName !== '' ? $profileName : null,
        );
    }

    private function loadProfile(
        ?string $credentialsFilePath = null,
        ?string $configFilePath = null,
        ?string $profileName = null,
    ): ?AwsProfile
    {
        $profileFile = $this->profileFile ?? SharedConfigProvider::loadConfigFile(
            $credentialsFilePath ?? $this->credentialsFilePath,
            $configFilePath ?? $this->configFilePath
        );

        $resolvedProfileName = $profileName
            ?? $this->profileNameOverride
            ?? self::readEnv(SharedConfigProvider::ENV_PROFILE)
            ?? 'default';

        return $profileFile->getProfile($resolvedProfileName);
    }

    private static function parseCredentials(GetRoleCredentialsResponse $response, string $accountId): AwsCredentials
    {
        $credentials = $response->roleCredentials;
        if ($credentials === null) {
            throw new \RuntimeException('GetRoleCredentials response did not contain roleCredentials');
        }

        $accessKey = $credentials->accessKeyId;
        $secretKey = $credentials->secretAccessKey;
        $sessionToken = $credentials->sessionToken;
        if (!\is_string($accessKey) || $accessKey === ''
            || !\is_string($secretKey) || $secretKey === ''
            || !\is_string($sessionToken) || $sessionToken === '') {
            throw new \RuntimeException('GetRoleCredentials response did not contain valid credentials');
        }

        $expiration = $credentials->expiration / 1000;
        if ($expiration <= microtime(true)) {
            throw new \RuntimeException('GetRoleCredentials returned expired credentials');
        }

        return new AwsCredentials(
            $accessKey,
            $secretKey,
            $sessionToken,
            $expiration,
            $accountId,
        );
    }

    private static function defaultCacheDirectory(): ?string
    {
        $home = self::homeDirectory();
        return $home === null ? null : $home . '/.aws/sso/cache';
    }

    private static function homeDirectory(): ?string
    {
        $home = self::readEnv('HOME');
        if ($home !== null) {
            return $home;
        }

        $drive = self::readEnv('HOMEDRIVE');
        $path = self::readEnv('HOMEPATH');
        if ($drive !== null && $path !== null) {
            return $drive . $path;
        }

        return null;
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
