<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class SpotAllocationStrategy implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#SpotAllocationStrategy';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function lowestPrice(): self
    {
        return self::$known['lowest-price'] ??= new self('lowest-price');
    }

    public static function diversified(): self
    {
        return self::$known['diversified'] ??= new self('diversified');
    }

    public static function capacityOptimized(): self
    {
        return self::$known['capacity-optimized'] ??= new self('capacity-optimized');
    }

    public static function capacityOptimizedPrioritized(): self
    {
        return self::$known['capacity-optimized-prioritized'] ??= new self('capacity-optimized-prioritized');
    }

    public static function priceCapacityOptimized(): self
    {
        return self::$known['price-capacity-optimized'] ??= new self('price-capacity-optimized');
    }

    /**
     * Create an instance from a string value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param string $value
     * @return self
     */
    public static function fromValue(string $value): self
    {
        return match ($value) {
            'lowest-price' => self::$known['lowest-price'] ??= new self('lowest-price'),
            'diversified' => self::$known['diversified'] ??= new self('diversified'),
            'capacity-optimized' => self::$known['capacity-optimized'] ??= new self('capacity-optimized'),
            'capacity-optimized-prioritized' => self::$known['capacity-optimized-prioritized'] ??= new self('capacity-optimized-prioritized'),
            'price-capacity-optimized' => self::$known['price-capacity-optimized'] ??= new self('price-capacity-optimized'),
            default => new self($value),
        };
    }

    /**
     * Returns all known enum values.
     *
     * @return list<self>
     */
    public static function cases(): array
    {
        return [self::lowestPrice(), self::diversified(), self::capacityOptimized(), self::capacityOptimizedPrioritized(), self::priceCapacityOptimized()];
    }

    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::spotAllocationStrategy();
    }

    /**
     * Get the shape schema for this instance.
     */
    public function getSchema(): Schema
    {
        return self::schema();
    }

    /**
     * Serialize the shape to the desired wire format.
     *
     * @return void
     */
    public function serialize(ShapeSerializerInterface $serializer, int $idx): void
    {
        $serializer->serializeString(self::schema(), $this->value, $idx);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
