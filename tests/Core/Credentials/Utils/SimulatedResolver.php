<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Utils;

use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Auth\BearerToken;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResolverInterface;
use Smithy\Auth\IdentityResult;

/**
 * Resolver that returns a canned identity, or a miss with the canned error,
 * and records each invalidation in a shared log.
 *
 * @template TIdentity of IdentityInterface
 * @implements IdentityResolverInterface<TIdentity>
 */
final class SimulatedResolver implements IdentityResolverInterface
{
    /**
     * @param TIdentity|null $identity Null resolves to a miss.
     */
    public function __construct(
        private readonly ?IdentityInterface $identity,
        private readonly string $error = 'no response configured',
        private readonly string $name = '',
        private readonly ?InvalidationLog $log = null,
        private readonly bool $invalidationSupported = false
    ) {}

    /**
     * Build the credentials a canned response describes, or null when it
     * holds an error or no keys.
     *
     * @param array<string, mixed>|null $response
     */
    public static function credentials(?array $response): ?AwsCredentials
    {
        if (!isset($response['accessKeyId'], $response['secretAccessKey'])) {
            return null;
        }

        return new AwsCredentials(
            accessKeyId: (string) $response['accessKeyId'],
            secretAccessKey: (string) $response['secretAccessKey'],
            sessionToken: isset($response['sessionToken']) ? (string) $response['sessionToken'] : null,
            accountId: isset($response['accountId']) ? (string) $response['accountId'] : null
        );
    }

    /**
     * Build the bearer token a canned response describes, or null.
     *
     * @param array<string, mixed>|null $response
     */
    public static function token(?array $response): ?BearerToken
    {
        return isset($response['token']) ? new BearerToken((string) $response['token']) : null;
    }

    /**
     * Return the canned error of a response.
     *
     * @param array<string, mixed>|null $response
     */
    public static function error(?array $response): string
    {
        return (string) ($response['error'] ?? 'no response configured');
    }

    public function resolveIdentity(array $properties = []): IdentityResult
    {
        if ($this->identity === null) {
            return IdentityResult::notFound(self::class, $this->error);
        }

        return IdentityResult::success($this->identity);
    }

    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
        if ($this->log !== null) {
            $this->log->names[] = $this->name;
            $this->log->identities[] = $rejectedIdentity;
        }
    }

    public function isInvalidationSupported(): bool
    {
        return $this->invalidationSupported;
    }
}
