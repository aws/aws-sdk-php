<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Utils;

use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\IdentityChainInterface;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\ResolvedIdentityMetadata;

/**
 * Credential chain double that records resolves and invalidations.
 *
 * @implements IdentityChainInterface<AwsCredentialsIdentityInterface>
 */
final class RecordingChain implements IdentityChainInterface
{
    public int $resolveCalls = 0;

    /** @var list<IdentityInterface> */
    public array $invalidated = [];

    public readonly ResolvedIdentityMetadata $metadata;

    public function __construct(
        public readonly AwsCredentialsIdentityInterface $credentials
    ) {
        $this->metadata = new ResolvedIdentityMetadata('Recording');
    }

    /** @inheritDoc */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $this->resolveCalls++;

        return IdentityResult::success($this->credentials);
    }

    /** @inheritDoc */
    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
        $this->invalidated[] = $rejectedIdentity;
    }

    /** @inheritDoc */
    public function identityType(): string
    {
        return AwsCredentialsIdentityInterface::class;
    }

    /** @inheritDoc */
    public function isInvalidationSupported(): bool
    {
        return true;
    }

    /** @inheritDoc */
    public function getLastResolvedMetadata(): ?ResolvedIdentityMetadata
    {
        return $this->resolveCalls > 0 ? $this->metadata : null;
    }
}
