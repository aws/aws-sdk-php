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

final class InstanceLifecycleType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceLifecycleType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function spot(): self
    {
        return self::$known['spot'] ??= new self('spot');
    }

    public static function scheduled(): self
    {
        return self::$known['scheduled'] ??= new self('scheduled');
    }

    public static function capacity_block(): self
    {
        return self::$known['capacity-block'] ??= new self('capacity-block');
    }

    public static function interruptible_capacity_reservation(): self
    {
        return self::$known['interruptible-capacity-reservation'] ??= new self('interruptible-capacity-reservation');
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
            'spot' => self::$known['spot'] ??= new self('spot'),
            'scheduled' => self::$known['scheduled'] ??= new self('scheduled'),
            'capacity-block' => self::$known['capacity-block'] ??= new self('capacity-block'),
            'interruptible-capacity-reservation' => self::$known['interruptible-capacity-reservation'] ??= new self('interruptible-capacity-reservation'),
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
        return [self::spot(), self::scheduled(), self::capacity_block(), self::interruptible_capacity_reservation()];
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
        return Schemas::instanceLifecycleType();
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
