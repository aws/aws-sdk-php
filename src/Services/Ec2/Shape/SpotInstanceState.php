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

final class SpotInstanceState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#SpotInstanceState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function open(): self
    {
        return self::$known['open'] ??= new self('open');
    }

    public static function active(): self
    {
        return self::$known['active'] ??= new self('active');
    }

    public static function closed(): self
    {
        return self::$known['closed'] ??= new self('closed');
    }

    public static function cancelled(): self
    {
        return self::$known['cancelled'] ??= new self('cancelled');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function disabled(): self
    {
        return self::$known['disabled'] ??= new self('disabled');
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
            'open' => self::$known['open'] ??= new self('open'),
            'active' => self::$known['active'] ??= new self('active'),
            'closed' => self::$known['closed'] ??= new self('closed'),
            'cancelled' => self::$known['cancelled'] ??= new self('cancelled'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'disabled' => self::$known['disabled'] ??= new self('disabled'),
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
        return [self::open(), self::active(), self::closed(), self::cancelled(), self::failed(), self::disabled()];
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
        return Schemas::spotInstanceState();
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
