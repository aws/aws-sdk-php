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
use Aws\Services\Sts\Input\AssumeRoleWithWebIdentityRequest;
use Aws\Services\Sts\Output\AssumeRoleWithWebIdentityResponse;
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
use Smithy\Auth\NoAuthScheme;
use Smithy\Auth\OrderingConstraint;
use Smithy\Client\Auth\StaticAuthSchemeResolver;

/**
 * Resolve credentials with STS AssumeRoleWithWebIdentity.
 *
 * This provider prefers environment configuration over shared-config profile
 * settings, re-reads the token file before each STS refresh, and caches the
 * returned credentials until they near expiration.
 *
 * @implements ChainIdentityProviderInterface<AwsCredentialsIdentityInterface>
 * @implements IdentityResolverInterface<AwsCredentialsIdentityInterface>
 */
final class StsWebIdentityProvider implements
    ChainIdentityProviderInterface,
    IdentityResolverInterface
{
    private const TOKEN_FILE_ENV = 'AWS_WEB_IDENTITY_TOKEN_FILE';
    private const ROLE_ARN_ENV = 'AWS_ROLE_ARN';
    private const ROLE_SESSION_NAME_ENV = 'AWS_ROLE_SESSION_NAME';
    private const STS_REGIONAL_ENDPOINTS_ENV = 'AWS_STS_REGIONAL_ENDPOINTS';
    private const AWS_REGION_ENV = 'AWS_REGION';
    private const AWS_DEFAULT_REGION_ENV = 'AWS_DEFAULT_REGION';
    private const EXPIRED_TOKEN_ERROR_CODES = ['ExpiredToken', 'ExpiredTokenException'];
    private const IDP_COMMUNICATION_ERROR_CODES = [
        'IDPCommunicationError',
        'IDPCommunicationErrorException',
    ];
    private const DEFAULT_MAX_ATTEMPTS = 4;

    private static ?string $generatedSessionName = null;

    /** @var null|callable(string, bool):object */
    private readonly mixed $clientFactory;
    private ?AwsProfile $profile = null;
    private ?AwsConfigFile $profileFile = null;
    private ?string $profileNameOverride = null;
    private ?string $credentialsFilePath = null;
    private ?string $configFilePath = null;
    /** @var array<string, object> */
    private array $stsClients = [];

    /**
     * Create an STS web identity provider.
     *
     * @param null|callable(string, bool):object $clientFactory Create STS
     *                                                          clients for the
     *                                                          resolved
     *                                                          endpoint.
     */
    public function __construct(
        ?callable $clientFactory = null,
        private readonly ?int $refreshWindowSeconds = null,
        private readonly int $maxAttempts = self::DEFAULT_MAX_ATTEMPTS,
    ) {
        $this->clientFactory = $clientFactory;
    }

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return 'StsWebIdentity';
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
        return ['k'];
    }

    /**
     * Register the provider when web identity configuration is available.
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

        if (!$resolver->hasAnySourceConfiguration()) {
            return;
        }

        $setup->addTerminalResolver(new CachingIdentityResolver(
            $resolver,
            $this->refreshWindowSeconds,
            AwsCredentialChain::sameCredential(...)
        ));
    }

    /**
     * Resolve credentials from env or shared-config web identity settings.
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $profile = $this->loadProfile() ?? $this->profile;
        $source = $this->resolveSource($profile);
        if ($source === null) {
            return IdentityResult::notFound(
                self::class,
                'No web identity configuration available'
            );
        }

        $endpoint = $this->resolveEndpointConfig($source['region'], $properties, $profile);

        return IdentityResult::success(
            $this->resolveFreshCredentials($source, $endpoint)
        );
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
     * @return array{roleArn:string, tokenFile:string, roleSessionName:?string, region:?string}|null
     */
    private function resolveSource(?AwsProfile $profile): ?array
    {
        return $this->resolveEnvSource() ?? $this->resolveProfileSource($profile);
    }

    /**
     * @return array{roleArn:string, tokenFile:string, roleSessionName:?string, region:?string}|null
     */
    private function resolveEnvSource(): ?array
    {
        $tokenFile = self::readEnv(self::TOKEN_FILE_ENV);
        $roleArn = self::readEnv(self::ROLE_ARN_ENV);
        if ($tokenFile === null || $roleArn === null) {
            return null;
        }

        return [
            'roleArn' => $roleArn,
            'tokenFile' => $tokenFile,
            'roleSessionName' => self::readEnv(self::ROLE_SESSION_NAME_ENV),
            'region' => null,
        ];
    }

    /**
     * @return array{roleArn:string, tokenFile:string, roleSessionName:?string, region:?string}|null
     */
    private function resolveProfileSource(?AwsProfile $profile): ?array
    {
        if (!$profile instanceof AwsProfile) {
            return null;
        }

        $roleArn = $profile->get('role_arn');
        $tokenFile = $profile->get('web_identity_token_file');
        if ($roleArn === null || $tokenFile === null) {
            return null;
        }

        return [
            'roleArn' => $roleArn,
            'tokenFile' => $tokenFile,
            'roleSessionName' => $profile->get('role_session_name'),
            'region' => $profile->get('region'),
        ];
    }

    private function hasAnySourceConfiguration(): bool
    {
        return $this->resolveSource($this->profile ?? $this->loadProfile()) !== null;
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

        $credentialsFilePath = $setup->getProperty(
            AwsCredentialChainContext::CREDENTIALS_FILE_PATH
        );
        $configFilePath = $setup->getProperty(AwsCredentialChainContext::CONFIG_FILE_PATH);
        $profileName = $setup->getProperty(AwsCredentialChainContext::PROFILE_NAME_OVERRIDE);

        return $this->loadProfile(
            credentialsFilePath: \is_string($credentialsFilePath)
                && $credentialsFilePath !== ''
                ? $credentialsFilePath
                : null,
            configFilePath: \is_string($configFilePath)
                && $configFilePath !== ''
                ? $configFilePath
                : null,
            profileName: \is_string($profileName) && $profileName !== ''
                ? $profileName
                : null,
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

    /**
     * @param array{roleArn:string, tokenFile:string, roleSessionName:?string,
     *              region:?string} $source
     * @param array{region:string, useGlobalEndpoint:bool, key:string} $endpoint
     */
    private function resolveFreshCredentials(array $source, array $endpoint): AwsCredentials
    {
        $roleSessionName = $source['roleSessionName'] ?? self::generatedSessionName();
        $token = null;
        $reloadToken = true;

        for ($attempt = 1; $attempt <= $this->maxAttempts; $attempt++) {
            if ($reloadToken) {
                try {
                    $token = $this->readWebIdentityToken($source['tokenFile']);
                } catch (\Throwable $e) {
                    if ($this->shouldRetry($attempt)) {
                        continue;
                    }

                    throw $this->wrapFailure($source['roleArn'], $e);
                }
            }

            try {
                $response = $this->assumeRoleWithWebIdentity(
                    $source['roleArn'],
                    $roleSessionName,
                    (string) $token,
                    $endpoint,
                );

                return self::parseCredentials($response);
            } catch (\Throwable $e) {
                if ($this->isExpiredTokenError($e) && $this->shouldRetry($attempt)) {
                    $reloadToken = true;
                    continue;
                }

                if ($this->isIdpCommunicationError($e) && $this->shouldRetry($attempt)) {
                    $reloadToken = false;
                    continue;
                }

                throw $this->wrapFailure($source['roleArn'], $e);
            }
        }

        throw new \LogicException(
            'STS web identity resolution exhausted without returning or throwing'
        );
    }

    /**
     * @param array{region:string, useGlobalEndpoint:bool, key:string} $endpoint
     */
    private function assumeRoleWithWebIdentity(
        string $roleArn,
        string $roleSessionName,
        string $token,
        array $endpoint,
    ): AssumeRoleWithWebIdentityResponse
    {
        $client = $this->getStsClient($endpoint['region'], $endpoint['useGlobalEndpoint']);
        if (!method_exists($client, 'assumeRoleWithWebIdentity')) {
            throw new \RuntimeException(
                'Configured STS client does not support AssumeRoleWithWebIdentity'
            );
        }

        $request = new AssumeRoleWithWebIdentityRequest(
            roleArn: $roleArn,
            roleSessionName: $roleSessionName,
            webIdentityToken: $token,
        );

        /** @var AssumeRoleWithWebIdentityResponse $response */
        $response = $client->assumeRoleWithWebIdentity($request);

        return $response;
    }

    private function shouldRetry(int $attempt): bool
    {
        return $attempt < $this->maxAttempts;
    }

    private function isExpiredTokenError(\Throwable $error): bool
    {
        return in_array($this->errorCode($error), self::EXPIRED_TOKEN_ERROR_CODES, true);
    }

    private function isIdpCommunicationError(\Throwable $error): bool
    {
        return in_array($this->errorCode($error), self::IDP_COMMUNICATION_ERROR_CODES, true);
    }

    private function errorCode(\Throwable $error): ?string
    {
        $class = $error::class;
        if (defined($class . '::AWS_QUERY_ERROR_CODE')) {
            $code = constant($class . '::AWS_QUERY_ERROR_CODE');
            if (is_string($code) && $code !== '') {
                return $code;
            }
        }

        if (defined($class . '::SHAPE_ID')) {
            $shapeId = constant($class . '::SHAPE_ID');
            if (is_string($shapeId) && str_contains($shapeId, '#')) {
                return substr($shapeId, strrpos($shapeId, '#') + 1);
            }
        }

        return null;
    }

    private function wrapFailure(string $roleArn, \Throwable $error): \RuntimeException
    {
        return new \RuntimeException(
            sprintf(
                'Failed to assume role with web identity (role=%s): %s',
                $roleArn,
                $error->getMessage(),
            ),
            previous: $error,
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

    private function getStsClient(string $region, bool $useGlobalEndpoint): object
    {
        $key = $region . '|' . ($useGlobalEndpoint ? 'global' : 'regional');
        if (isset($this->stsClients[$key])) {
            return $this->stsClients[$key];
        }

        $client = $this->clientFactory !== null
            ? ($this->clientFactory)($region, $useGlobalEndpoint)
            : new StsClient(new StsClientConfig(
                region: $region,
                credentials: null,
                useGlobalEndpoint: $useGlobalEndpoint,
                supportedAuthSchemes: [NoAuthScheme::instance()],
                authSchemeResolver: StaticAuthSchemeResolver::noAuth(),
            ));

        return $this->stsClients[$key] = $client;
    }

    private function readWebIdentityToken(string $tokenFile): string
    {
        $contents = @file_get_contents($tokenFile);
        if ($contents === false) {
            $error = error_get_last();
            $detail = isset($error['message']) ? ': ' . $error['message'] : '';
            throw new \RuntimeException(
                'Unable to read web identity token file ' . $tokenFile . $detail
            );
        }

        return trim($contents);
    }

    private static function parseCredentials(
        AssumeRoleWithWebIdentityResponse $response
    ): AwsCredentials
    {
        $credentials = $response->credentials;
        if ($credentials === null
            || $credentials->accessKeyId === null
            || $credentials->secretAccessKey === null
            || $credentials->sessionToken === null
        ) {
            throw new \RuntimeException(
                'STS AssumeRoleWithWebIdentity response did not include complete credentials'
            );
        }

        return new AwsCredentials(
            accessKeyId: $credentials->accessKeyId,
            secretAccessKey: $credentials->secretAccessKey,
            sessionToken: $credentials->sessionToken,
            expiration: $credentials->expiration,
        );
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
