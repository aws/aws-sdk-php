<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials;

use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\IdentityChainInterface;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\ResolvedIdentityMetadata;

/**
 * Build the default credential chain on the first identity request.
 *
 * Clients that never sign a request, such as the internal clients used by
 * credential providers, never pay for building the chain. The chain is built
 * once and reused by every later call.
 *
 * @internal
 *
 * @implements IdentityChainInterface<AwsCredentialsIdentityInterface>
 */
final class DefaultCredentialChain implements IdentityChainInterface
{
    /** @var IdentityChainInterface<AwsCredentialsIdentityInterface>|null */
    private ?IdentityChainInterface $chain = null;

    /**
     * @param \Closure(): IdentityChainInterface<AwsCredentialsIdentityInterface> $factory
     *        Builds the chain on first use.
     */
    public function __construct(private readonly \Closure $factory) {}

    /**
     * @return IdentityResult<AwsCredentialsIdentityInterface>
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        return $this->chain()->resolveIdentity($properties);
    }

    /** @inheritDoc */
    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
        // A rejected identity came from the chain, so an unbuilt chain has
        // nothing to invalidate.
        $this->chain?->invalidate($rejectedIdentity);
    }

    /** @inheritDoc */
    public function identityType(): string
    {
        return AwsCredentialsIdentityInterface::class;
    }

    /** @inheritDoc */
    public function isInvalidationSupported(): bool
    {
        return $this->chain()->isInvalidationSupported();
    }

    /** @inheritDoc */
    public function getLastResolvedMetadata(): ?ResolvedIdentityMetadata
    {
        return $this->chain?->getLastResolvedMetadata();
    }

    /**
     * @return IdentityChainInterface<AwsCredentialsIdentityInterface>
     */
    private function chain(): IdentityChainInterface
    {
        return $this->chain ??= ($this->factory)();
    }
}
