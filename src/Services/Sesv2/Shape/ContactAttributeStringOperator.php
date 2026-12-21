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
 * <p>The operator to apply to a string attribute: <code>EQUALS</code>,
            <code>NOT_EQUALS</code>,
 * <code>CONTAINS</code>, or <code>NOT_CONTAINS</code>.</p>
 */
final class ContactAttributeStringOperator implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeStringOperator';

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

    public static function contains(): self
    {
        return self::$known['CONTAINS'] ??= new self('CONTAINS');
    }

    public static function notContains(): self
    {
        return self::$known['NOT_CONTAINS'] ??= new self('NOT_CONTAINS');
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
            'CONTAINS' => self::$known['CONTAINS'] ??= new self('CONTAINS'),
            'NOT_CONTAINS' => self::$known['NOT_CONTAINS'] ??= new self('NOT_CONTAINS'),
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
        return [self::equals(), self::notEquals(), self::contains(), self::notContains()];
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
        return Schemas::contactAttributeStringOperator();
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
