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

final class VpcBlockPublicAccessState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#VpcBlockPublicAccessState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function default_state(): self
    {
        return self::$known['default-state'] ??= new self('default-state');
    }

    public static function update_in_progress(): self
    {
        return self::$known['update-in-progress'] ??= new self('update-in-progress');
    }

    public static function update_complete(): self
    {
        return self::$known['update-complete'] ??= new self('update-complete');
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
            'default-state' => self::$known['default-state'] ??= new self('default-state'),
            'update-in-progress' => self::$known['update-in-progress'] ??= new self('update-in-progress'),
            'update-complete' => self::$known['update-complete'] ??= new self('update-complete'),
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
        return [self::default_state(), self::update_in_progress(), self::update_complete()];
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
        return Schemas::vpcBlockPublicAccessState();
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
