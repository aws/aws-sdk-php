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
 * <p>The type of a contact attribute: <code>STRING</code>, <code>NUMBER</code>,
            <code>BOOLEAN</code>, or
 * <code>DATE</code>.</p>
 */
final class ContactAttributeType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function string(): self
    {
        return self::$known['STRING'] ??= new self('STRING');
    }

    public static function number(): self
    {
        return self::$known['NUMBER'] ??= new self('NUMBER');
    }

    public static function boolean(): self
    {
        return self::$known['BOOLEAN'] ??= new self('BOOLEAN');
    }

    public static function date(): self
    {
        return self::$known['DATE'] ??= new self('DATE');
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
            'STRING' => self::$known['STRING'] ??= new self('STRING'),
            'NUMBER' => self::$known['NUMBER'] ??= new self('NUMBER'),
            'BOOLEAN' => self::$known['BOOLEAN'] ??= new self('BOOLEAN'),
            'DATE' => self::$known['DATE'] ??= new self('DATE'),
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
        return [self::string(), self::number(), self::boolean(), self::date()];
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
        return Schemas::contactAttributeType();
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
