<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Credentials\Utils;

use Smithy\Auth\ChainIdentityProviderInterface;
use Smithy\Auth\ChainSetup;
use Smithy\Auth\IdentityInterface;
use Smithy\Auth\OrderingConstraint;

/**
 * Third-party chain provider described by a `customProviders` entry of the
 * modular credential chain test cases.
 *
 * @template TIdentity of IdentityInterface
 */
final class CustomChainProvider implements ChainIdentityProviderInterface
{
    /**
     * @param array<string, mixed> $definition
     * @param TIdentity|null $identity Null resolves to a miss with the
     *     definition's error.
     */
    public function __construct(
        private readonly array $definition,
        private readonly ?IdentityInterface $identity,
        private readonly InvalidationLog $log
    ) {}

    public function name(): string
    {
        return (string) $this->definition['name'];
    }

    public function ordering(): OrderingConstraint
    {
        /** @var array{type: string, slot: string} $ordering */
        $ordering = $this->definition['ordering'];

        return match ($ordering['type']) {
            'Standard' => OrderingConstraint::standard($ordering['slot']),
            'Before' => OrderingConstraint::before($ordering['slot']),
            default => OrderingConstraint::after($ordering['slot']),
        };
    }

    public function featureIds(): array
    {
        return [];
    }

    public function setup(string $identityType, ChainSetup $setup): void
    {
        if (!($this->definition['supportsIdentityType'] ?? true)
            || !($this->definition['present'] ?? true)
        ) {
            return;
        }

        /** @var array<string, mixed>|null $response */
        $response = $this->definition['response'] ?? null;
        $resolver = new SimulatedResolver(
            $this->identity,
            SimulatedResolver::error($response),
            $this->name(),
            $this->log,
            (bool) ($this->definition['invalidationSupported'] ?? false)
        );

        if ($this->definition['terminal'] ?? true) {
            $setup->addTerminalResolver($resolver);
        } else {
            $setup->addResolver($resolver);
        }
    }
}
