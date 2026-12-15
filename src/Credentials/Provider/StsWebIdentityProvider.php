<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials\Provider;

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
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\NoAuthScheme;
use Smithy\Auth\NonRecoverableIdentityException;
use Smithy\Auth\OrderingConstraint;
use Smithy\Auth\SourceIdentityProviderInterface;
use Smithy\Client\Auth\StaticAuthSchemeResolver;

/**
 * Resolve credentials with STS AssumeRoleWithWebIdentity.
 *
 * One instance owns one slot. `WEB_IDENTITY_TOKEN_ENV` (provider
 * `WebIdentityTokenEnv`) reads `AWS_WEB_IDENTITY_TOKEN_FILE`, `AWS_ROLE_ARN`
 * and `AWS_ROLE_SESSION_NAME`. `PROFILE_WEB_IDENTITY` (provider
 * `ProfileWebIdentity`) reads `role_arn`, `web_identity_token_file` and
 * `role_session_name` from the selected profile, or from the setup profile
 * when another provider requests it as a named source. Settings are read
 * during assembly. A resolver that is not assembled reads the environment,
 * then the shared-config profile, on each call.
 *
 * The provider re-reads the token file before each STS refresh and caches the
 * returned credentials until they near expiration. It requires a resolved
 * region (the `region` property, `AWS_REGION`, `AWS_DEFAULT_REGION` or
 * profile `region`) and otherwise raises
 * {@see NonRecoverableIdentityException}.
 *
 * @implements IdentityResolverInterface<AwsCredentialsIdentityInterface>
 */
final class StsWebIdentityProvider implements
    SourceIdentityProviderInterface,
    IdentityResolverInterface
{
    private const TOKEN_FILE_ENV = 'AWS_WEB_IDENTITY_TOKEN_FILE';
    private const ROLE_ARN_ENV = 'AWS_ROLE_ARN';
    private const ROLE_SESSION_NAME_ENV = 'AWS_ROLE_SESSION_NAME';
    private const AWS_REGION_ENV = 'AWS_REGION';
    private const AWS_DEFAULT_REGION_ENV = 'AWS_DEFAULT_REGION';
    private const EXPIRED_TOKEN_ERROR_CODES = ['ExpiredToken', 'ExpiredTokenException'];
    private const IDP_COMMUNICATION_ERROR_CODES = [
        'IDPCommunicationError',
        'IDPCommunicationErrorException',
    ];
    private const DEFAULT_MAX_ATTEMPTS = 4;

    private static ?string $generatedSessionName = null;

    /** @var null|callable(string):object */
    private readonly mixed $clientFactory;
    private ?AwsProfile $profile = null;
    /** @var array{roleArn:string, tokenFile:string, roleSessionName:?string, region:?string}|null */
    private ?array $boundSource = null;
    /** @var array<string, ?string>|null */
    private ?array $boundEnv = null;
    /** @var array<string, object> */
    private array $stsClients = [];

    /**
     * Create an STS web identity provider.
     *
     * @param null|callable(string):object $clientFactory Create STS
     *                                                       clients for the
     *                                                       resolved region.
     * @param AwsCredentialSource $source `WEB_IDENTITY_TOKEN_ENV` or
     *     `PROFILE_WEB_IDENTITY`.
     * @throws \InvalidArgumentException When `$source` is not a web identity
     *     slot.
     */
    public function __construct(
        ?callable $clientFactory = null,
        private readonly ?int $refreshWindowSeconds = null,
        private readonly int $maxAttempts = self::DEFAULT_MAX_ATTEMPTS,
        private readonly AwsCredentialSource $source = AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV,
    ) {
        if ($source !== AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV
            && $source !== AwsCredentialSource::PROFILE_WEB_IDENTITY
        ) {
            throw new \InvalidArgumentException(
                'StsWebIdentityProvider supports WEB_IDENTITY_TOKEN_ENV and PROFILE_WEB_IDENTITY, not '
                . $source->value
            );
        }

        $this->clientFactory = $clientFactory;
    }

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return $this->source->canonicalName();
    }

    /**
     * Return the provider ordering.
     */
    public function ordering(): OrderingConstraint
    {
        return OrderingConstraint::standard($this->source->value);
    }

    /**
     * Return the emitted feature IDs.
     *
     * @return list<string>
     */
    public function featureIds(): array
    {
        return $this->source === AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV
            ? ['h', 'k']
            : ['q', 'k'];
    }

    /**
     * Register a terminal resolver when this slot's web identity settings
     * are present.
     *
     * @return void
     */
    public function setup(string $identityType, ChainSetup $setup): void
    {
        $resolver = $this->createResolver($identityType, $setup);
        if ($resolver !== null) {
            $setup->addTerminalResolver($resolver);
        }
    }

    /**
     * Create a caching resolver for this slot's web identity settings, or
     * null when they are absent.
     *
     * @return CachingIdentityResolver<AwsCredentialsIdentityInterface>|null
     */
    public function createResolver(
        string $identityType,
        ChainSetup $setup
    ): ?CachingIdentityResolver
    {
        if (!\is_a(AwsCredentials::class, $identityType, true)) {
            return null;
        }

        $profile = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        $profile = $profile instanceof AwsProfile ? $profile : null;
        $source = $this->source === AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV
            ? self::envSource($setup->getenv(...))
            : self::profileSource($profile);
        if ($source === null) {
            return null;
        }

        $resolver = clone $this;
        $resolver->profile = $profile;
        $resolver->boundSource = $source;
        $resolver->boundEnv = [
            self::AWS_REGION_ENV => $setup->getenv(self::AWS_REGION_ENV),
            self::AWS_DEFAULT_REGION_ENV => $setup->getenv(self::AWS_DEFAULT_REGION_ENV),
        ];

        return new CachingIdentityResolver(
            $resolver,
            $this->refreshWindowSeconds,
            AwsCredentialChain::sameCredential(...)
        );
    }

    /**
     * Resolve credentials from the assembled web identity settings.
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $profile = $this->profile;
        $source = $this->boundSource;
        if ($source === null) {
            $profile = self::loadProfile();
            $source = self::envSource(self::readEnv(...)) ?? self::profileSource($profile);
        }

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
     * Return true: each STS call returns new credentials.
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
     * @param callable(string): ?string $getenv
     * @return array{roleArn:string, tokenFile:string, roleSessionName:?string, region:?string}|null
     */
    private static function envSource(callable $getenv): ?array
    {
        $tokenFile = $getenv(self::TOKEN_FILE_ENV);
        $roleArn = $getenv(self::ROLE_ARN_ENV);
        if ($tokenFile === null || $roleArn === null) {
            return null;
        }

        return [
            'roleArn' => $roleArn,
            'tokenFile' => $tokenFile,
            'roleSessionName' => $getenv(self::ROLE_SESSION_NAME_ENV),
            'region' => null,
        ];
    }

    /**
     * @return array{roleArn:string, tokenFile:string, roleSessionName:?string, region:?string}|null
     */
    private static function profileSource(?AwsProfile $profile): ?array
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

    private static function loadProfile(): ?AwsProfile
    {
        return SharedConfigProvider::loadConfigFile()->getProfile(
            self::readEnv(SharedConfigProvider::ENV_PROFILE) ?? 'default'
        );
    }

    private function env(string $name): ?string
    {
        return $this->boundEnv === null
            ? self::readEnv($name)
            : $this->boundEnv[$name] ?? null;
    }

    /**
     * @param array{roleArn:string, tokenFile:string, roleSessionName:?string,
     *              region:?string} $source
     * @param array{region:string, key:string} $endpoint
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
     * @param array{region:string, key:string} $endpoint
     */
    private function assumeRoleWithWebIdentity(
        string $roleArn,
        string $roleSessionName,
        string $token,
        array $endpoint,
    ): AssumeRoleWithWebIdentityResponse
    {
        $client = $this->getStsClient($endpoint['region']);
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
     * @return array{region:string, key:string}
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

        $region ??= $this->env(self::AWS_REGION_ENV);
        $region ??= $this->env(self::AWS_DEFAULT_REGION_ENV);
        $region ??= $profile?->get('region');

        if ($region === null) {
            throw new NonRecoverableIdentityException(
                'StsWebIdentityProvider could not resolve a region for STS. Set the region option, AWS_REGION, '
                . 'or `region` in the profile.'
            );
        }

        return [
            'region' => $region,
            'key' => $region . '|regional',
        ];
    }

    private function getStsClient(string $region): object
    {
        $key = $region . '|regional';
        if (isset($this->stsClients[$key])) {
            return $this->stsClients[$key];
        }

        $client = $this->clientFactory !== null
            ? ($this->clientFactory)($region)
            : new StsClient(new StsClientConfig(
                region: $region,
                credentials: null,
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
