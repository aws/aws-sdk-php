<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class parameterTypeType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#parameterTypeType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function string(): self
    {
        return self::$known['String'] ??= new self('String');
    }

    public static function stringList(): self
    {
        return self::$known['StringList'] ??= new self('StringList');
    }

    public static function number(): self
    {
        return self::$known['Number'] ??= new self('Number');
    }

    public static function numberList(): self
    {
        return self::$known['NumberList'] ??= new self('NumberList');
    }

    public static function arn(): self
    {
        return self::$known['Arn'] ??= new self('Arn');
    }

    public static function arnList(): self
    {
        return self::$known['ArnList'] ??= new self('ArnList');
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
            'String' => self::$known['String'] ??= new self('String'),
            'StringList' => self::$known['StringList'] ??= new self('StringList'),
            'Number' => self::$known['Number'] ??= new self('Number'),
            'NumberList' => self::$known['NumberList'] ??= new self('NumberList'),
            'Arn' => self::$known['Arn'] ??= new self('Arn'),
            'ArnList' => self::$known['ArnList'] ??= new self('ArnList'),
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
        return [self::string(), self::stringList(), self::number(), self::numberList(), self::arn(), self::arnList()];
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
        return Schemas::parameterTypeType();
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
