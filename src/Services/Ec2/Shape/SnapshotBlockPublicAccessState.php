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

final class SnapshotBlockPublicAccessState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#SnapshotBlockPublicAccessState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function block_all_sharing(): self
    {
        return self::$known['block-all-sharing'] ??= new self('block-all-sharing');
    }

    public static function block_new_sharing(): self
    {
        return self::$known['block-new-sharing'] ??= new self('block-new-sharing');
    }

    public static function unblocked(): self
    {
        return self::$known['unblocked'] ??= new self('unblocked');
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
            'block-all-sharing' => self::$known['block-all-sharing'] ??= new self('block-all-sharing'),
            'block-new-sharing' => self::$known['block-new-sharing'] ??= new self('block-new-sharing'),
            'unblocked' => self::$known['unblocked'] ??= new self('unblocked'),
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
        return [self::block_all_sharing(), self::block_new_sharing(), self::unblocked()];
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
        return Schemas::snapshotBlockPublicAccessState();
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
