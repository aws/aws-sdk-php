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

final class LocationType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#LocationType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function region(): self
    {
        return self::$known['region'] ??= new self('region');
    }

    public static function availability_zone(): self
    {
        return self::$known['availability-zone'] ??= new self('availability-zone');
    }

    public static function availability_zone_id(): self
    {
        return self::$known['availability-zone-id'] ??= new self('availability-zone-id');
    }

    public static function outpost(): self
    {
        return self::$known['outpost'] ??= new self('outpost');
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
            'region' => self::$known['region'] ??= new self('region'),
            'availability-zone' => self::$known['availability-zone'] ??= new self('availability-zone'),
            'availability-zone-id' => self::$known['availability-zone-id'] ??= new self('availability-zone-id'),
            'outpost' => self::$known['outpost'] ??= new self('outpost'),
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
        return [self::region(), self::availability_zone(), self::availability_zone_id(), self::outpost()];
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
        return Schemas::locationType();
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
