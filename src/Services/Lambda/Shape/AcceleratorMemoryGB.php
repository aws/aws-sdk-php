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

final class AcceleratorMemoryGB implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#AcceleratorMemoryGB';

    /** @var array<int, self> */
    private static array $known = [];

    public readonly int $value;

    private function __construct(int $value)
    {
        $this->value = $value;
    }

    /**
     * Allocates at least 3 GB of accelerator memory to each execution environment.
     */
    public static function memory3(): self
    {
        return self::$known[3] ??= new self(3);
    }

    /**
     * Allocates at least 6 GB of accelerator memory to each execution environment.
     */
    public static function memory6(): self
    {
        return self::$known[6] ??= new self(6);
    }

    /**
     * Allocates at least 12 GB of accelerator memory to each execution environment.
     */
    public static function memory12(): self
    {
        return self::$known[12] ??= new self(12);
    }

    /**
     * Allocates at least 16 GB of accelerator memory to each execution environment.
     */
    public static function memory16(): self
    {
        return self::$known[16] ??= new self(16);
    }

    /**
     * Allocates at least 24 GB of accelerator memory to each execution environment.
     */
    public static function memory24(): self
    {
        return self::$known[24] ??= new self(24);
    }

    /**
     * Allocates at least 48 GB of accelerator memory to each execution environment.
     */
    public static function memory48(): self
    {
        return self::$known[48] ??= new self(48);
    }

    /**
     * Create an instance from a int value.
     *
     * Known values are cached as singletons.
     * Unknown values create a fresh instance
     * for forward-compatibility with newer service versions.
     *
     * @param int $value
     * @return self
     */
    public static function fromValue(int $value): self
    {
        return match ($value) {
            3 => self::$known[3] ??= new self(3),
            6 => self::$known[6] ??= new self(6),
            12 => self::$known[12] ??= new self(12),
            16 => self::$known[16] ??= new self(16),
            24 => self::$known[24] ??= new self(24),
            48 => self::$known[48] ??= new self(48),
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
        return [self::memory3(), self::memory6(), self::memory12(), self::memory16(), self::memory24(), self::memory48()];
    }

    public function getValue(): int
    {
        return $this->value;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return Schemas::acceleratorMemoryGB();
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
        $serializer->serializeInteger(self::schema(), $this->value, $idx);
    }

}
