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

final class ArchitectureValues implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ArchitectureValues';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function i386(): self
    {
        return self::$known['i386'] ??= new self('i386');
    }

    public static function x86_64(): self
    {
        return self::$known['x86_64'] ??= new self('x86_64');
    }

    public static function arm64(): self
    {
        return self::$known['arm64'] ??= new self('arm64');
    }

    public static function x86_64_mac(): self
    {
        return self::$known['x86_64_mac'] ??= new self('x86_64_mac');
    }

    public static function arm64_mac(): self
    {
        return self::$known['arm64_mac'] ??= new self('arm64_mac');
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
            'i386' => self::$known['i386'] ??= new self('i386'),
            'x86_64' => self::$known['x86_64'] ??= new self('x86_64'),
            'arm64' => self::$known['arm64'] ??= new self('arm64'),
            'x86_64_mac' => self::$known['x86_64_mac'] ??= new self('x86_64_mac'),
            'arm64_mac' => self::$known['arm64_mac'] ??= new self('arm64_mac'),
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
        return [self::i386(), self::x86_64(), self::arm64(), self::x86_64_mac(), self::arm64_mac()];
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
        return Schemas::architectureValues();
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
