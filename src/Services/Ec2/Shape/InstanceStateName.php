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

final class InstanceStateName implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceStateName';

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

    public static function running(): self
    {
        return self::$known['running'] ??= new self('running');
    }

    public static function shutting_down(): self
    {
        return self::$known['shutting-down'] ??= new self('shutting-down');
    }

    public static function terminated(): self
    {
        return self::$known['terminated'] ??= new self('terminated');
    }

    public static function stopping(): self
    {
        return self::$known['stopping'] ??= new self('stopping');
    }

    public static function stopped(): self
    {
        return self::$known['stopped'] ??= new self('stopped');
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
            'running' => self::$known['running'] ??= new self('running'),
            'shutting-down' => self::$known['shutting-down'] ??= new self('shutting-down'),
            'terminated' => self::$known['terminated'] ??= new self('terminated'),
            'stopping' => self::$known['stopping'] ??= new self('stopping'),
            'stopped' => self::$known['stopped'] ??= new self('stopped'),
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
        return [self::pending(), self::running(), self::shutting_down(), self::terminated(), self::stopping(), self::stopped()];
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
        return Schemas::instanceStateName();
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
