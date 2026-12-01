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

final class OfferingTypeValues implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#OfferingTypeValues';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function heavy_Utilization(): self
    {
        return self::$known['Heavy Utilization'] ??= new self('Heavy Utilization');
    }

    public static function medium_Utilization(): self
    {
        return self::$known['Medium Utilization'] ??= new self('Medium Utilization');
    }

    public static function light_Utilization(): self
    {
        return self::$known['Light Utilization'] ??= new self('Light Utilization');
    }

    public static function no_Upfront(): self
    {
        return self::$known['No Upfront'] ??= new self('No Upfront');
    }

    public static function partial_Upfront(): self
    {
        return self::$known['Partial Upfront'] ??= new self('Partial Upfront');
    }

    public static function all_Upfront(): self
    {
        return self::$known['All Upfront'] ??= new self('All Upfront');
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
            'Heavy Utilization' => self::$known['Heavy Utilization'] ??= new self('Heavy Utilization'),
            'Medium Utilization' => self::$known['Medium Utilization'] ??= new self('Medium Utilization'),
            'Light Utilization' => self::$known['Light Utilization'] ??= new self('Light Utilization'),
            'No Upfront' => self::$known['No Upfront'] ??= new self('No Upfront'),
            'Partial Upfront' => self::$known['Partial Upfront'] ??= new self('Partial Upfront'),
            'All Upfront' => self::$known['All Upfront'] ??= new self('All Upfront'),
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
        return [self::heavy_Utilization(), self::medium_Utilization(), self::light_Utilization(), self::no_Upfront(), self::partial_Upfront(), self::all_Upfront()];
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
        return Schemas::offeringTypeValues();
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
