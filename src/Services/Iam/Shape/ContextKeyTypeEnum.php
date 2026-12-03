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

final class ContextKeyTypeEnum implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#ContextKeyTypeEnum';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function string(): self
    {
        return self::$known['string'] ??= new self('string');
    }

    public static function stringList(): self
    {
        return self::$known['stringList'] ??= new self('stringList');
    }

    public static function numeric(): self
    {
        return self::$known['numeric'] ??= new self('numeric');
    }

    public static function numericList(): self
    {
        return self::$known['numericList'] ??= new self('numericList');
    }

    public static function boolean(): self
    {
        return self::$known['boolean'] ??= new self('boolean');
    }

    public static function booleanList(): self
    {
        return self::$known['booleanList'] ??= new self('booleanList');
    }

    public static function ip(): self
    {
        return self::$known['ip'] ??= new self('ip');
    }

    public static function ipList(): self
    {
        return self::$known['ipList'] ??= new self('ipList');
    }

    public static function binary(): self
    {
        return self::$known['binary'] ??= new self('binary');
    }

    public static function binaryList(): self
    {
        return self::$known['binaryList'] ??= new self('binaryList');
    }

    public static function date(): self
    {
        return self::$known['date'] ??= new self('date');
    }

    public static function dateList(): self
    {
        return self::$known['dateList'] ??= new self('dateList');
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
            'string' => self::$known['string'] ??= new self('string'),
            'stringList' => self::$known['stringList'] ??= new self('stringList'),
            'numeric' => self::$known['numeric'] ??= new self('numeric'),
            'numericList' => self::$known['numericList'] ??= new self('numericList'),
            'boolean' => self::$known['boolean'] ??= new self('boolean'),
            'booleanList' => self::$known['booleanList'] ??= new self('booleanList'),
            'ip' => self::$known['ip'] ??= new self('ip'),
            'ipList' => self::$known['ipList'] ??= new self('ipList'),
            'binary' => self::$known['binary'] ??= new self('binary'),
            'binaryList' => self::$known['binaryList'] ??= new self('binaryList'),
            'date' => self::$known['date'] ??= new self('date'),
            'dateList' => self::$known['dateList'] ??= new self('dateList'),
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
        return [self::string(), self::stringList(), self::numeric(), self::numericList(), self::boolean(), self::booleanList(), self::ip(), self::ipList(), self::binary(), self::binaryList(), self::date(), self::dateList()];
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
        return Schemas::contextKeyTypeEnum();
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
