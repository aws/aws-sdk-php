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

final class AllocationStrategy implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#AllocationStrategy';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function lowestPrice(): self
    {
        return self::$known['lowestPrice'] ??= new self('lowestPrice');
    }

    public static function diversified(): self
    {
        return self::$known['diversified'] ??= new self('diversified');
    }

    public static function capacityOptimized(): self
    {
        return self::$known['capacityOptimized'] ??= new self('capacityOptimized');
    }

    public static function capacityOptimizedPrioritized(): self
    {
        return self::$known['capacityOptimizedPrioritized'] ??= new self('capacityOptimizedPrioritized');
    }

    public static function priceCapacityOptimized(): self
    {
        return self::$known['priceCapacityOptimized'] ??= new self('priceCapacityOptimized');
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
            'lowestPrice' => self::$known['lowestPrice'] ??= new self('lowestPrice'),
            'diversified' => self::$known['diversified'] ??= new self('diversified'),
            'capacityOptimized' => self::$known['capacityOptimized'] ??= new self('capacityOptimized'),
            'capacityOptimizedPrioritized' => self::$known['capacityOptimizedPrioritized'] ??= new self('capacityOptimizedPrioritized'),
            'priceCapacityOptimized' => self::$known['priceCapacityOptimized'] ??= new self('priceCapacityOptimized'),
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
        return Schemas::allocationStrategy();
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
