<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials\Provider;

use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialSource;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\OrderingConstraint;
use Smithy\Auth\SourceIdentityProviderInterface;

/**
 * Resolve credentials from environment variables.
 *
 * This provider implements the standard AWS env source used by the CLI and
 * the other SDKs. It requires `AWS_ACCESS_KEY_ID` and
 * `AWS_SECRET_ACCESS_KEY`, and includes `AWS_SESSION_TOKEN` and
 * `AWS_ACCOUNT_ID` when present.
 *
 * Direct calls to {@see resolveIdentity()} read the current process env each
 * time. In a chain, the provider reads the chain's environment once during
 * assembly and resolves that snapshot. An explicitly selected profile
 * ({@see AwsCredentialChainContext::PROFILE_NAME_OVERRIDE}) keeps the
 * provider out of the top-level chain; it stays available by name as
 * `credential_source = Environment`.
 *
 * @implements IdentityResolverInterface<AwsCredentialsIdentityInterface>
 */
final class EnvCredentialProvider implements
    SourceIdentityProviderInterface,
    IdentityResolverInterface
{
    public const ACCESS_KEY_ENV = 'AWS_ACCESS_KEY_ID';
    public const SECRET_KEY_ENV = 'AWS_SECRET_ACCESS_KEY';
    public const SESSION_TOKEN_ENV = 'AWS_SESSION_TOKEN';
    public const ACCOUNT_ID_ENV = 'AWS_ACCOUNT_ID';

    private bool $snapshot = false;

    private ?AwsCredentials $credentials = null;

    /**
     * Return the provider name.
     */
    public function name(): string
    {
        return AwsCredentialSource::ENVIRONMENT->canonicalName();
    }

    /**
     * Return the provider ordering.
     */
    public function ordering(): OrderingConstraint
    {
        return OrderingConstraint::standard(AwsCredentialSource::ENVIRONMENT->value);
    }

    /**
     * Return the emitted feature IDs.
     *
     * @return list<string>
     */
    public function featureIds(): array
    {
        return ['g'];
    }

    /**
     * Register a terminal resolver when env credentials are present and no
     * profile was selected explicitly.
     *
     * @return void
     */
    public function setup(string $identityType, ChainSetup $setup): void
    {
        $profileName = $setup->getProperty(AwsCredentialChainContext::PROFILE_NAME_OVERRIDE);
        if (\is_string($profileName) && $profileName !== '') {
            return;
        }

        $resolver = $this->createResolver($identityType, $setup);
        if ($resolver === null || $resolver->credentials === null) {
            return;
        }

        $setup->addTerminalResolver($resolver);
    }

    /**
     * Create a resolver over the chain environment's credentials.
     *
     * The resolver reports a miss when the environment holds no complete
     * credentials.
     */
    public function createResolver(string $identityType, ChainSetup $setup): ?self
    {
        if (!\is_a(AwsCredentials::class, $identityType, true)) {
            return null;
        }

        $resolver = clone $this;
        $resolver->snapshot = true;
        $resolver->credentials = self::readCredentials($setup->getenv(...));

        return $resolver;
    }

    /**
     * Resolve credentials from env.
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $credentials = $this->snapshot
            ? $this->credentials
            : self::readCredentials(self::readProcessEnv(...));
        if ($credentials === null) {
            return IdentityResult::notFound(
                self::class,
                sprintf(
                    'AWS credentials not found in environment. Set %s and %s.',
                    self::ACCESS_KEY_ENV,
                    self::SECRET_KEY_ENV
                )
            );
        }

        return IdentityResult::success($credentials);
    }

    /**
     * Keep the snapshot; environment credentials do not refresh.
     */
    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
    }

    /**
     * Return false: the resolver returns the same environment snapshot.
     */
    public function isInvalidationSupported(): bool
    {
        return false;
    }

    /**
     * @param callable(string): ?string $getenv
     */
    private static function readCredentials(callable $getenv): ?AwsCredentials
    {
        $accessKey = $getenv(self::ACCESS_KEY_ENV);
        $secretKey = $getenv(self::SECRET_KEY_ENV);
        if ($accessKey === null || $secretKey === null) {
            return null;
        }

        return new AwsCredentials(
            accessKeyId: $accessKey,
            secretAccessKey: $secretKey,
            sessionToken: $getenv(self::SESSION_TOKEN_ENV),
            accountId: $getenv(self::ACCOUNT_ID_ENV)
        );
    }

    /**
     * Read an env var.
     */
    private static function readProcessEnv(string $name): ?string
    {
        $value = $_ENV[$name] ?? getenv($name);
        if ($value === false || $value === '') {
            return null;
        }

        return (string) $value;
    }
}
