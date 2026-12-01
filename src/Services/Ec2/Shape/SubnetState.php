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

final class SubnetState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#SubnetState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
    }

    public static function available(): self
    {
        return self::$known['available'] ??= new self('available');
    }

    public static function unavailable(): self
    {
        return self::$known['unavailable'] ??= new self('unavailable');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function failed_insufficient_capacity(): self
    {
        return self::$known['failed-insufficient-capacity'] ??= new self('failed-insufficient-capacity');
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
            'pending' => self::$known['pending'] ??= new self('pending'),
            'available' => self::$known['available'] ??= new self('available'),
            'unavailable' => self::$known['unavailable'] ??= new self('unavailable'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'failed-insufficient-capacity' => self::$known['failed-insufficient-capacity'] ??= new self('failed-insufficient-capacity'),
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
        return [self::pending(), self::available(), self::unavailable(), self::failed(), self::failed_insufficient_capacity()];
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
        return Schemas::subnetState();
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
