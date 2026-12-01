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

final class PeriodType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#PeriodType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function five_minutes(): self
    {
        return self::$known['five-minutes'] ??= new self('five-minutes');
    }

    public static function fifteen_minutes(): self
    {
        return self::$known['fifteen-minutes'] ??= new self('fifteen-minutes');
    }

    public static function one_hour(): self
    {
        return self::$known['one-hour'] ??= new self('one-hour');
    }

    public static function three_hours(): self
    {
        return self::$known['three-hours'] ??= new self('three-hours');
    }

    public static function one_day(): self
    {
        return self::$known['one-day'] ??= new self('one-day');
    }

    public static function one_week(): self
    {
        return self::$known['one-week'] ??= new self('one-week');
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
            'five-minutes' => self::$known['five-minutes'] ??= new self('five-minutes'),
            'fifteen-minutes' => self::$known['fifteen-minutes'] ??= new self('fifteen-minutes'),
            'one-hour' => self::$known['one-hour'] ??= new self('one-hour'),
            'three-hours' => self::$known['three-hours'] ??= new self('three-hours'),
            'one-day' => self::$known['one-day'] ??= new self('one-day'),
            'one-week' => self::$known['one-week'] ??= new self('one-week'),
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
        return [self::five_minutes(), self::fifteen_minutes(), self::one_hour(), self::three_hours(), self::one_day(), self::one_week()];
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
        return Schemas::periodType();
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
