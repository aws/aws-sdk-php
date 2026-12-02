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
use Aws\Services\SsoOidc\Input\CreateTokenRequest;
use Aws\Services\SsoOidc\Output\CreateTokenResponse;
use Aws\Services\SsoOidc\SsoOidcClient;
use Aws\Services\SsoOidc\SsoOidcClientConfig;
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
 * Resolve credentials from the `sso_session` profile format.
 *
 * This provider implements the role-credential side of the SSO token-provider
 * flow. It reads the named `[sso-session ...]` section, loads the cached token
 * from disk by session name, refreshes it through `CreateToken` when needed,
 * and then exchanges the access token for AWS role credentials via
 * `GetRoleCredentials`. The cached token's `region` remains authoritative for
 * both token refresh and the credentials exchange when it is present.
 *
 * @implements ChainIdentityProviderInterface<AwsCredentialsIdentityInterface>
 * @implements IdentityResolverInterface<AwsCredentialsIdentityInterface>
 */
final class SsoSessionProvider implements
    ChainIdentityProviderInterface,
    IdentityResolverInterface
{
    private const DEFAULT_REFRESH_WINDOW_SECONDS = 300;
    private const REFRESH_DEBOUNCE_SECONDS = 30;
    private const INVALID_SESSION_MESSAGE = 'The SSO session associated with this profile has expired or is otherwise invalid. To refresh this SSO session run aws sso login with the corresponding profile.';

    /** @var null|callable(string):object */
    private readonly mixed $ssoClientFactory;
    /** @var null|callable(string):object */
    private readonly mixed $oidcClientFactory;
    private ?AwsProfile $profile = null;
    private ?AwsConfigFile $profileFile = null;
    private ?string $profileNameOverride = null;
    private ?string $credentialsFilePath = null;
    private ?string $configFilePath = null;
    /** @var array<string, float> */
    private array $lastRefreshAttemptAt = [];
    /** @var array<string, object> */
    private array $ssoClients = [];
    /** @var array<string, object> */
    private array $oidcClients = [];

    /**
     * @param null|callable(string):object $ssoClientFactory
     * @param null|callable(string):object $oidcClientFactory
     */
    public function __construct(
        ?callable $ssoClientFactory = null,
        ?callable $oidcClientFactory = null,
        private readonly int $refreshWindowSeconds = self::DEFAULT_REFRESH_WINDOW_SECONDS,
        private readonly ?string $cacheDirectory = null,
    ) {
        $this->ssoClientFactory = $ssoClientFactory;
        $this->oidcClientFactory = $oidcClientFactory;
    }

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return AwsCredentialSource::PROFILE_SSO_SESSION->canonicalName();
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
        return ['r', 's'];
    }

    /**
     * Register the provider for supported `sso_session` profiles.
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
            identityMatcher: AwsCredentialChain::sameCredential(...)
        ));
    }

    /**
     * Resolve credentials from an `sso_session` profile.
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $profile = $this->profile ?? $this->loadProfile();
        if (!$profile instanceof AwsProfile || !$this->supportsProfile($profile)) {
            return IdentityResult::notFound(
                self::class,
                'No SSO session configuration available'
            );
        }

        $source = $this->resolveProfileSource($profile, $this->loadProfileFile());

        $token = $this->resolveCachedToken(
            sessionName: $source['sessionName'],
            region: $source['region'],
            startUrl: $source['startUrl'],
        );

        $request = new GetRoleCredentialsRequest(
            roleName: $source['roleName'],
            accountId: $source['accountId'],
            accessToken: $this->resolveAccessToken($token),
        );

        try {
            $client = $this->getSsoClient($this->resolveTokenRegion($token, $source['region']));
            if (!method_exists($client, 'getRoleCredentials')) {
                throw new \RuntimeException('Configured SSO client does not support GetRoleCredentials');
            }

            /** @var GetRoleCredentialsResponse $response */
            $response = $client->getRoleCredentials($request);
        } catch (\Throwable $e) {
            throw new \RuntimeException(
                sprintf(
                    'Failed to resolve SSO session credentials (session=%s, account=%s, role=%s): %s',
                    $source['sessionName'],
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
     * @return array{sessionName:string, startUrl:string, region:string, accountId:string, roleName:string}
     */
    private function resolveProfileSource(AwsProfile $profile, AwsConfigFile $profileFile): array
    {
        $sessionName = $profile->get('sso_session');
        $accountId = $profile->get('sso_account_id');
        $roleName = $profile->get('sso_role_name');

        $missing = [];
        if ($sessionName === null) {
            $missing[] = 'sso_session';
        }
        if ($accountId === null) {
            $missing[] = 'sso_account_id';
        }
        if ($roleName === null) {
            $missing[] = 'sso_role_name';
        }
        if ($sessionName === null || $accountId === null || $roleName === null) {
            throw new \RuntimeException(
                sprintf('SSO session profile %s is invalid: missing %s', $profile->name, implode(', ', $missing)),
            );
        }

        $session = $profileFile->getSsoSession($sessionName);
        if ($session === null) {
            throw new \RuntimeException('Configured sso-session ' . $sessionName . ' does not exist');
        }

        $region = self::nullableValue($session['sso_region'] ?? null);
        $startUrl = self::nullableValue($session['sso_start_url'] ?? null);
        $sessionMissing = [];
        if ($region === null) {
            $sessionMissing[] = 'sso_region';
        }
        if ($startUrl === null) {
            $sessionMissing[] = 'sso_start_url';
        }
        if ($region === null || $startUrl === null) {
            throw new \RuntimeException(
                sprintf(
                    'SSO session %s is invalid: missing %s',
                    $sessionName,
                    implode(', ', $sessionMissing),
                ),
            );
        }

        $profileRegion = $profile->get('sso_region');
        if ($profileRegion !== null && $profileRegion !== $region) {
            throw new \RuntimeException(
                sprintf(
                    'SSO profile %s has mismatched sso_region between profile and sso-session %s',
                    $profile->name,
                    $sessionName,
                ),
            );
        }

        $profileStartUrl = $profile->get('sso_start_url');
        if ($profileStartUrl !== null && $profileStartUrl !== $startUrl) {
            throw new \RuntimeException(
                sprintf(
                    'SSO profile %s has mismatched sso_start_url between profile and sso-session %s',
                    $profile->name,
                    $sessionName,
                ),
            );
        }

        return [
            'sessionName' => $sessionName,
            'startUrl' => $startUrl,
            'region' => $region,
            'accountId' => $accountId,
            'roleName' => $roleName,
        ];
    }

    private function supportsProfile(?AwsProfile $profile): bool
    {
        return $profile instanceof AwsProfile && $profile->hasSsoSessionCredentialSource();
    }

    /**
     * @return array<string, mixed>
     */
    private function resolveCachedToken(
        string $sessionName,
        string $region,
        string $startUrl,
    ): array
    {
        $path = $this->sessionTokenPath($sessionName);
        $token = $this->loadCachedToken($path);

        return $this->refreshTokenIfNeeded($token, $path, $region, $startUrl);
    }

    /**
     * @param array<string, mixed> $token
     */
    private function resolveAccessToken(array $token): string
    {
        $accessToken = $token['accessToken'] ?? null;
        if (!\is_string($accessToken) || $accessToken === '') {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        return $accessToken;
    }

    /**
     * @param array<string, mixed> $token
     * @return array<string, mixed>
     */
    private function refreshTokenIfNeeded(array $token, string $path, string $region, string $startUrl): array
    {
        if (!$this->needsRefresh($token)) {
            return $token;
        }

        try {
            $token = $this->loadCachedToken($path);
        } catch (\RuntimeException) {
            if ($this->isExpired($token)) {
                throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
            }
            return $token;
        }

        if (!$this->needsRefresh($token)) {
            return $token;
        }

        if (!$this->canAttemptRefresh($path)) {
            if ($this->isExpired($token)) {
                throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
            }

            return $token;
        }

        if ($this->canRefreshToken($token)) {
            $this->lastRefreshAttemptAt[$path] = microtime(true);
            $refreshRegion = $this->resolveTokenRegion($token, $region);
            $refreshStartUrl = $this->resolveTokenStartUrl($token, $startUrl);

            try {
                $refreshed = $this->requestTokenRefresh(
                    $token,
                    $refreshRegion,
                    $refreshStartUrl,
                );
                $this->writeTokenBestEffort($path, $refreshed);

                return $refreshed;
            } catch (\Throwable) {
            }
        }

        if ($this->isExpired($token)) {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        return $token;
    }

    /**
     * @param array<string, mixed> $token
     */
    private function resolveTokenRegion(array $token, string $fallbackRegion): string
    {
        $region = $token['region'] ?? null;

        return \is_string($region) && $region !== '' ? $region : $fallbackRegion;
    }

    /**
     * @param array<string, mixed> $token
     */
    private function resolveTokenStartUrl(array $token, string $fallbackStartUrl): string
    {
        $startUrl = $token['startUrl'] ?? null;

        return \is_string($startUrl) && $startUrl !== ''
            ? $startUrl
            : $fallbackStartUrl;
    }

    private function canAttemptRefresh(string $path): bool
    {
        $lastAttempt = $this->lastRefreshAttemptAt[$path] ?? null;
        return $lastAttempt === null || $lastAttempt <= microtime(true) - self::REFRESH_DEBOUNCE_SECONDS;
    }

    /**
     * @param array<string, mixed> $token
     */
    private function needsRefresh(array $token): bool
    {
        return $this->parseTokenExpiration($token) <= microtime(true) + $this->refreshWindowSeconds;
    }

    /**
     * @param array<string, mixed> $token
     */
    private function isExpired(array $token): bool
    {
        return $this->parseTokenExpiration($token) <= microtime(true);
    }

    /**
     * @param array<string, mixed> $token
     */
    private function canRefreshToken(array $token): bool
    {
        $clientId = $token['clientId'] ?? null;
        $clientSecret = $token['clientSecret'] ?? null;
        $refreshToken = $token['refreshToken'] ?? null;
        $registrationExpiresAt = $token['registrationExpiresAt'] ?? null;

        if (!\is_string($clientId) || $clientId === ''
            || !\is_string($clientSecret) || $clientSecret === ''
            || !\is_string($refreshToken) || $refreshToken === ''
            || !\is_string($registrationExpiresAt) || $registrationExpiresAt === '') {
            return false;
        }

        try {
            $registrationExpiration = new \DateTimeImmutable($registrationExpiresAt);
        } catch (\Exception) {
            return false;
        }

        return (float) $registrationExpiration->getTimestamp() > microtime(true);
    }

    /**
     * @param array<string, mixed> $token
     * @return array<string, mixed>
     */
    private function requestTokenRefresh(array $token, string $region, string $startUrl): array
    {
        $client = $this->getOidcClient($region);
        if (!method_exists($client, 'createToken')) {
            throw new \RuntimeException('Configured SSOOIDC client does not support CreateToken');
        }

        /** @var CreateTokenResponse $response */
        $response = $client->createToken(new CreateTokenRequest(
            clientId: (string) $token['clientId'],
            clientSecret: (string) $token['clientSecret'],
            grantType: 'refresh_token',
            refreshToken: (string) $token['refreshToken'],
        ));

        $accessToken = $response->accessToken;
        if (!\is_string($accessToken) || $accessToken === '') {
            throw new \RuntimeException('CreateToken did not return an access token');
        }

        $expiresIn = $response->expiresIn;
        if ($expiresIn <= 0) {
            throw new \RuntimeException('CreateToken did not return a valid expiration');
        }

        $refreshed = [
            'startUrl' => $startUrl,
            'region' => $region,
            'accessToken' => $accessToken,
            'expiresAt' => gmdate('Y-m-d\\TH:i:s\\Z', time() + $expiresIn),
            'clientId' => (string) $token['clientId'],
            'clientSecret' => (string) $token['clientSecret'],
            'registrationExpiresAt' => (string) $token['registrationExpiresAt'],
        ];

        if (\is_string($response->refreshToken) && $response->refreshToken !== '') {
            $refreshed['refreshToken'] = $response->refreshToken;
        }

        return $refreshed;
    }

    /**
     * @return array<string, mixed>
     */
    private function loadCachedToken(string $path): array
    {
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
            new \DateTimeImmutable($expiresAt);
        } catch (\Exception) {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $token
     */
    private function parseTokenExpiration(array $token): float
    {
        $expiresAt = $token['expiresAt'] ?? null;
        if (!\is_string($expiresAt) || $expiresAt === '') {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        try {
            $expiration = new \DateTimeImmutable($expiresAt);
        } catch (\Exception) {
            throw new NonRecoverableIdentityException(self::INVALID_SESSION_MESSAGE);
        }

        return (float) $expiration->getTimestamp();
    }

    /**
     * @param array<string, mixed> $token
     */
    private function writeTokenBestEffort(string $path, array $token): void
    {
        try {
            @file_put_contents($path, json_encode($token, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT));
        } catch (\Throwable) {
        }
    }

    private function sessionTokenPath(string $sessionName): string
    {
        $cacheDirectory = $this->cacheDirectory ?? self::defaultCacheDirectory();
        if ($cacheDirectory === null || $cacheDirectory === '') {
            throw new \RuntimeException('Unable to determine AWS SSO cache directory');
        }

        return rtrim($cacheDirectory, '/\\') . DIRECTORY_SEPARATOR . sha1($sessionName) . '.json';
    }

    private function getSsoClient(string $region): object
    {
        if (isset($this->ssoClients[$region])) {
            return $this->ssoClients[$region];
        }

        $client = $this->ssoClientFactory !== null
            ? ($this->ssoClientFactory)($region)
            : new SsoClient(new SsoClientConfig(
                region: $region,
                credentials: null,
                supportedAuthSchemes: [NoAuthScheme::instance()],
                authSchemeResolver: StaticAuthSchemeResolver::noAuth(),
            ));

        return $this->ssoClients[$region] = $client;
    }

    private function getOidcClient(string $region): object
    {
        if (isset($this->oidcClients[$region])) {
            return $this->oidcClients[$region];
        }

        $client = $this->oidcClientFactory !== null
            ? ($this->oidcClientFactory)($region)
            : new SsoOidcClient(new SsoOidcClientConfig(
                region: $region,
                credentials: null,
                supportedAuthSchemes: [NoAuthScheme::instance()],
                authSchemeResolver: StaticAuthSchemeResolver::noAuth(),
            ));

        return $this->oidcClients[$region] = $client;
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

    private static function nullableValue(mixed $value): ?string
    {
        if (!\is_string($value) || $value === '') {
            return null;
        }

        return $value;
    }
}
