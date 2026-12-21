<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

/**
 * <p>The operator to apply to a number attribute: <code>EQUALS</code>,
            <code>NOT_EQUALS</code>,
 * <code>GREATER_THAN</code>, <code>GREATER_THAN_OR_EQUAL</code>,
            <code>LESS_THAN</code>, or
 * <code>LESS_THAN_OR_EQUAL</code>.</p>
 */
final class ContactAttributeNumberOperator implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeNumberOperator';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function equals(): self
    {
        return self::$known['EQUALS'] ??= new self('EQUALS');
    }

    public static function notEquals(): self
    {
        return self::$known['NOT_EQUALS'] ??= new self('NOT_EQUALS');
    }

    public static function greaterThan(): self
    {
        return self::$known['GREATER_THAN'] ??= new self('GREATER_THAN');
    }

    public static function greaterThanOrEqual(): self
    {
        return self::$known['GREATER_THAN_OR_EQUAL'] ??= new self('GREATER_THAN_OR_EQUAL');
    }

    public static function lessThan(): self
    {
        return self::$known['LESS_THAN'] ??= new self('LESS_THAN');
    }

    public static function lessThanOrEqual(): self
    {
        return self::$known['LESS_THAN_OR_EQUAL'] ??= new self('LESS_THAN_OR_EQUAL');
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
            'EQUALS' => self::$known['EQUALS'] ??= new self('EQUALS'),
            'NOT_EQUALS' => self::$known['NOT_EQUALS'] ??= new self('NOT_EQUALS'),
            'GREATER_THAN' => self::$known['GREATER_THAN'] ??= new self('GREATER_THAN'),
            'GREATER_THAN_OR_EQUAL' => self::$known['GREATER_THAN_OR_EQUAL'] ??= new self('GREATER_THAN_OR_EQUAL'),
            'LESS_THAN' => self::$known['LESS_THAN'] ??= new self('LESS_THAN'),
            'LESS_THAN_OR_EQUAL' => self::$known['LESS_THAN_OR_EQUAL'] ??= new self('LESS_THAN_OR_EQUAL'),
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
        return [self::equals(), self::notEquals(), self::greaterThan(), self::greaterThanOrEqual(), self::lessThan(), self::lessThanOrEqual()];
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
        return Schemas::contactAttributeNumberOperator();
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
