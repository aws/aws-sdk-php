<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Core\Credentials;

use Smithy\Auth\Aws\AwsCredentialsIdentityInterface;
use Smithy\Auth\IdentityChain;
use Smithy\Auth\IdentityChainInterface;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\IdentityResult;
use Smithy\Auth\ResolvedIdentityMetadata;

/**
 * Resolve AWS credentials through the AWS credential chain.
 *
 * This wraps Smithy's generic {@see IdentityChain} with AWS-specific slot
 * ordering and error handling. Assembly records each slot that is detected,
 * through its environment signal or the selected profile, but that no
 * provider claims. When resolution fails, the error names those slots and the
 * module to install for each.
 *
 * @implements IdentityChainInterface<AwsCredentialsIdentityInterface>
 */
final class AwsCredentialChain implements IdentityChainInterface
{
    /** @var IdentityChain<AwsCredentialsIdentityInterface> */
    private readonly IdentityChain $inner;

    /** @var list<AwsCredentialSource> */
    private readonly array $unclaimedDetectedSlots;

    /**
     * Create a credential chain.
     *
     * @param array<string, mixed> $properties Shared assembly-time state.
     * @param null|callable(string): (string|false|null) $getenv Environment
     *     lookup used during assembly. Null reads the process environment.
     * @throws \InvalidArgumentException When providers collide or a
     *     profile's credential source configuration is invalid.
     */
    public function __construct(
        ?AwsCredentialProviderRegistry $registry = null,
        array $properties = [],
        ?callable $getenv = null
    ) {
        $registry ??= AwsCredentialProviderRegistry::standard();
        $this->inner = new IdentityChain(
            identityType: AwsCredentialsIdentityInterface::class,
            providers: $registry->providers(),
            slotOrder: AwsCredentialSource::slotOrder(),
            properties: $properties,
            getenv: $getenv
        );
        $this->unclaimedDetectedSlots = self::unclaimedDetectedSlots(
            $registry->claimedSlotNames(),
            $this->inner->getDetectedSlots(),
            $getenv
        );
    }

    /**
     * Return true when both identities are credentials with one access key.
     */
    public static function sameCredential(
        IdentityInterface $cached,
        IdentityInterface $rejected
    ): bool
    {
        return $cached instanceof AwsCredentialsIdentityInterface
            && $rejected instanceof AwsCredentialsIdentityInterface
            && $cached->getAccessKeyId() === $rejected->getAccessKeyId();
    }

    /** @inheritDoc */
    public function identityType(): string
    {
        return AwsCredentialsIdentityInterface::class;
    }

    /**
     * Resolve an identity.
     *
     * @return IdentityResult<AwsCredentialsIdentityInterface>
     */
    public function resolveIdentity(array $properties = []): IdentityResult
    {
        $result = $this->inner->resolveIdentity($properties);
        if ($result->identity !== null
            || !$this->canAppendModuleHints($result->error)
        ) {
            return $result;
        }

        return IdentityResult::notFound(
            self::class,
            self::noCredentialsMessage($result->error)
                . $this->detectedButMissingHints()
        );
    }

    /** @inheritDoc */
    public function invalidate(IdentityInterface $rejectedIdentity): void
    {
        $this->inner->invalidate($rejectedIdentity);
    }

    /** @inheritDoc */
    public function isInvalidationSupported(): bool
    {
        return $this->inner->isInvalidationSupported();
    }

    /**
     * Return the metadata for the last resolved identity.
     */
    public function getLastResolvedMetadata(): ?ResolvedIdentityMetadata
    {
        return $this->inner->getLastResolvedMetadata();
    }

    /**
     * Return the providers the most recent resolution called, in order.
     *
     * @return list<string>
     */
    public function getLastProvidersTried(): array
    {
        return $this->inner->getLastProvidersTried();
    }

    /**
     * Return the slots that were detected during assembly but that no
     * registered provider claims, in slot order. Each slot's
     * {@see AwsCredentialSource::moduleSuggestion()} names the package to
     * install.
     *
     * @return list<AwsCredentialSource>
     */
    public function getUnclaimedDetectedSlots(): array
    {
        return $this->unclaimedDetectedSlots;
    }

    /**
     * Return the assembled Smithy identity chain.
     *
     * @return IdentityChain<AwsCredentialsIdentityInterface>
     */
    public function getInner(): IdentityChain
    {
        return $this->inner;
    }

    /**
     * @param array<string, true> $claimed
     * @param list<string> $detectedSlots
     * @param null|callable(string): (string|false|null) $getenv
     * @return list<AwsCredentialSource>
     */
    private static function unclaimedDetectedSlots(
        array $claimed,
        array $detectedSlots,
        ?callable $getenv
    ): array
    {
        $detected = \array_fill_keys($detectedSlots, true);
        $lookup = $getenv === null
            ? null
            : static function (string $name) use ($getenv): ?string {
                $value = $getenv($name);

                return \is_string($value) ? $value : null;
            };
        $slots = [];

        foreach (AwsCredentialSource::cases() as $slot) {
            if (isset($claimed[$slot->value])) {
                continue;
            }

            if (isset($detected[$slot->value]) || $slot->isDetected($lookup)) {
                $slots[] = $slot;
            }
        }

        return $slots;
    }

    /**
     * Describe a failed chain run: each source tried, with its reason.
     */
    private static function noCredentialsMessage(?string $chainError): string
    {
        $prefix = 'Unable to resolve identity from any provider in the chain. Tried: ';
        if ($chainError === null || !str_starts_with($chainError, $prefix)) {
            return 'No AWS credentials were found. No credential sources were available.';
        }

        return 'No AWS credentials were found. Sources tried: '
            . rtrim(substr($chainError, \strlen($prefix)), '. ')
            . '.';
    }

    private function detectedButMissingHints(): string
    {
        $hints = [];

        foreach ($this->unclaimedDetectedSlots as $slot) {
            $package = $slot->moduleSuggestion();
            $hints[] = $package === ''
                ? sprintf(
                    'Detected %s credentials; this source is not supported in this version.',
                    $slot->value
                )
                : sprintf(
                    "Detected %s credentials; add '%s' to your dependencies.",
                    $slot->value,
                    $package
                );
        }

        if ($hints === []) {
            return '';
        }

        return ' ' . implode(' ', $hints);
    }

    private function canAppendModuleHints(?string $message): bool
    {
        if ($message === null) {
            return false;
        }

        return str_starts_with(
            $message,
            'No identity resolvers were registered in the chain.'
        ) || str_starts_with(
            $message,
            'Unable to resolve identity from any provider in the chain.'
        );
    }
}
