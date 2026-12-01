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

final class SnapshotState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#SnapshotState';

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

    public static function completed(): self
    {
        return self::$known['completed'] ??= new self('completed');
    }

    public static function error(): self
    {
        return self::$known['error'] ??= new self('error');
    }

    public static function recoverable(): self
    {
        return self::$known['recoverable'] ??= new self('recoverable');
    }

    public static function recovering(): self
    {
        return self::$known['recovering'] ??= new self('recovering');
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
            'completed' => self::$known['completed'] ??= new self('completed'),
            'error' => self::$known['error'] ??= new self('error'),
            'recoverable' => self::$known['recoverable'] ??= new self('recoverable'),
            'recovering' => self::$known['recovering'] ??= new self('recovering'),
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
        return [self::pending(), self::completed(), self::error(), self::recoverable(), self::recovering()];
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
        return Schemas::snapshotState();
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
