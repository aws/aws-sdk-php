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

final class SupportabilityScore implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#SupportabilityScore';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function high(): self
    {
        return self::$known['high'] ??= new self('high');
    }

    public static function medium(): self
    {
        return self::$known['medium'] ??= new self('medium');
    }

    public static function low(): self
    {
        return self::$known['low'] ??= new self('low');
    }

    public static function unsupported(): self
    {
        return self::$known['unsupported'] ??= new self('unsupported');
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
            'high' => self::$known['high'] ??= new self('high'),
            'medium' => self::$known['medium'] ??= new self('medium'),
            'low' => self::$known['low'] ??= new self('low'),
            'unsupported' => self::$known['unsupported'] ??= new self('unsupported'),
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
        return [self::high(), self::medium(), self::low(), self::unsupported()];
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
        return Schemas::supportabilityScore();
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
