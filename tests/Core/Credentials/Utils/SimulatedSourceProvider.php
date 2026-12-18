<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Utils;

use Aws\Core\Credentials\AwsCredentialChainContext;
use Aws\Core\Credentials\AwsCredentialSource;
use Aws\Core\Credentials\AwsProfile;
use Smithy\Auth\BearerToken;
use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\OrderingConstraint;
use Smithy\Auth\SourceIdentityProviderInterface;

/**
 * Stand-in for a provider whose source calls a service or runs a process.
 *
 * It takes its name, slot and feature IDs from the real provider it mirrors,
 * detects its source the way that provider does, and resolves a canned
 * identity of one type instead of making the call.
 *
 * @template TIdentity of IdentityInterface
 */
final class SimulatedSourceProvider implements SourceIdentityProviderInterface
{
    private readonly AwsCredentialSource $slot;

    /**
     * @param class-string<IdentityInterface> $resolvedType Identity type
     *     this stand-in resolves.
     * @param TIdentity|null $identity Null resolves to a miss with `$error`.
     */
    public function __construct(
        private readonly ChainIdentityProviderInterface $mirrored,
        private readonly string $resolvedType,
        private readonly ?IdentityInterface $identity,
        private readonly string $error
    ) {
        $this->slot = AwsCredentialSource::from($mirrored->ordering()->slot);
    }

    public function name(): string
    {
        return $this->mirrored->name();
    }

    public function ordering(): OrderingConstraint
    {
        return $this->mirrored->ordering();
    }

    public function featureIds(): array
    {
        return $this->mirrored->featureIds();
    }

    public function setup(string $identityType, ChainSetup $setup): void
    {
        $resolver = $this->createResolver($identityType, $setup);
        if ($resolver !== null) {
            $setup->addTerminalResolver($resolver);
        }
    }

    /**
     * @return SimulatedResolver<TIdentity>|null
     */
    public function createResolver(string $identityType, ChainSetup $setup): ?SimulatedResolver
    {
        if ($identityType !== $this->resolvedType) {
            return null;
        }

        $profile = $setup->getProperty(AwsCredentialChainContext::PROFILE);
        $profile = $profile instanceof AwsProfile ? $profile : null;
        $present = match (true) {
            $identityType === BearerToken::class => $this->slot === AwsCredentialSource::PROFILE_SSO_SESSION
                && $profile?->get('sso_session') !== null,
            $this->slot === AwsCredentialSource::WEB_IDENTITY_TOKEN_ENV => $this->slot->isDetected($setup->getenv(...)),
            default => $profile !== null && \in_array($this->slot, $profile->detectedCredentialSources(), true),
        };

        return $present ? new SimulatedResolver($this->identity, $this->error) : null;
    }
}
