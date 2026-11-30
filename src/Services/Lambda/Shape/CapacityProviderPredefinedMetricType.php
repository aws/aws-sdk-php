<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class CapacityProviderPredefinedMetricType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#CapacityProviderPredefinedMetricType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function lambdaCapacityProviderAverageCPUUtilization(): self
    {
        return self::$known['LambdaCapacityProviderAverageCPUUtilization'] ??= new self('LambdaCapacityProviderAverageCPUUtilization');
    }

    public static function lambdaCapacityProviderAverageGPUUtilization(): self
    {
        return self::$known['LambdaCapacityProviderAverageGPUUtilization'] ??= new self('LambdaCapacityProviderAverageGPUUtilization');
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
            'LambdaCapacityProviderAverageCPUUtilization' => self::$known['LambdaCapacityProviderAverageCPUUtilization'] ??= new self('LambdaCapacityProviderAverageCPUUtilization'),
            'LambdaCapacityProviderAverageGPUUtilization' => self::$known['LambdaCapacityProviderAverageGPUUtilization'] ??= new self('LambdaCapacityProviderAverageGPUUtilization'),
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
        return [self::lambdaCapacityProviderAverageCPUUtilization(), self::lambdaCapacityProviderAverageGPUUtilization()];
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
        return Schemas::capacityProviderPredefinedMetricType();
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
