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

final class NetworkInterfaceStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInterfaceStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function available(): self
    {
        return self::$known['available'] ??= new self('available');
    }

    public static function associated(): self
    {
        return self::$known['associated'] ??= new self('associated');
    }

    public static function attaching(): self
    {
        return self::$known['attaching'] ??= new self('attaching');
    }

    public static function in_use(): self
    {
        return self::$known['in-use'] ??= new self('in-use');
    }

    public static function detaching(): self
    {
        return self::$known['detaching'] ??= new self('detaching');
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
            'available' => self::$known['available'] ??= new self('available'),
            'associated' => self::$known['associated'] ??= new self('associated'),
            'attaching' => self::$known['attaching'] ??= new self('attaching'),
            'in-use' => self::$known['in-use'] ??= new self('in-use'),
            'detaching' => self::$known['detaching'] ??= new self('detaching'),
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
        return [self::available(), self::associated(), self::attaching(), self::in_use(), self::detaching()];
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
        return Schemas::networkInterfaceStatus();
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
