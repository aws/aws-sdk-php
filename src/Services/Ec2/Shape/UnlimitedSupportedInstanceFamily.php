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

final class UnlimitedSupportedInstanceFamily implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#UnlimitedSupportedInstanceFamily';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function t2(): self
    {
        return self::$known['t2'] ??= new self('t2');
    }

    public static function t3(): self
    {
        return self::$known['t3'] ??= new self('t3');
    }

    public static function t3a(): self
    {
        return self::$known['t3a'] ??= new self('t3a');
    }

    public static function t4g(): self
    {
        return self::$known['t4g'] ??= new self('t4g');
    }

    public static function t8i(): self
    {
        return self::$known['t8i'] ??= new self('t8i');
    }

    public static function t9g(): self
    {
        return self::$known['t9g'] ??= new self('t9g');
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
            't2' => self::$known['t2'] ??= new self('t2'),
            't3' => self::$known['t3'] ??= new self('t3'),
            't3a' => self::$known['t3a'] ??= new self('t3a'),
            't4g' => self::$known['t4g'] ??= new self('t4g'),
            't8i' => self::$known['t8i'] ??= new self('t8i'),
            't9g' => self::$known['t9g'] ??= new self('t9g'),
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
        return [self::t2(), self::t3(), self::t3a(), self::t4g(), self::t8i(), self::t9g()];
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
        return Schemas::unlimitedSupportedInstanceFamily();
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
