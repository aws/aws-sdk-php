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

final class StatusType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#StatusType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function passed(): self
    {
        return self::$known['passed'] ??= new self('passed');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function insufficient_data(): self
    {
        return self::$known['insufficient-data'] ??= new self('insufficient-data');
    }

    public static function initializing(): self
    {
        return self::$known['initializing'] ??= new self('initializing');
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
            'passed' => self::$known['passed'] ??= new self('passed'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'insufficient-data' => self::$known['insufficient-data'] ??= new self('insufficient-data'),
            'initializing' => self::$known['initializing'] ??= new self('initializing'),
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
        return [self::passed(), self::failed(), self::insufficient_data(), self::initializing()];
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
        return Schemas::statusType();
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
