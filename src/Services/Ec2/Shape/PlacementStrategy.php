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

final class PlacementStrategy implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#PlacementStrategy';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function cluster(): self
    {
        return self::$known['cluster'] ??= new self('cluster');
    }

    public static function spread(): self
    {
        return self::$known['spread'] ??= new self('spread');
    }

    public static function partition(): self
    {
        return self::$known['partition'] ??= new self('partition');
    }

    public static function precision_time(): self
    {
        return self::$known['precision-time'] ??= new self('precision-time');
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
            'cluster' => self::$known['cluster'] ??= new self('cluster'),
            'spread' => self::$known['spread'] ??= new self('spread'),
            'partition' => self::$known['partition'] ??= new self('partition'),
            'precision-time' => self::$known['precision-time'] ??= new self('precision-time'),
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
        return [self::cluster(), self::spread(), self::partition(), self::precision_time()];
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
        return Schemas::placementStrategy();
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
