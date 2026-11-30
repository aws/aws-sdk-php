<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class OperationAction implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#OperationAction';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function start(): self
    {
        return self::$known['START'] ??= new self('START');
    }

    public static function succeed(): self
    {
        return self::$known['SUCCEED'] ??= new self('SUCCEED');
    }

    public static function fail(): self
    {
        return self::$known['FAIL'] ??= new self('FAIL');
    }

    public static function retry(): self
    {
        return self::$known['RETRY'] ??= new self('RETRY');
    }

    public static function cancel(): self
    {
        return self::$known['CANCEL'] ??= new self('CANCEL');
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
            'START' => self::$known['START'] ??= new self('START'),
            'SUCCEED' => self::$known['SUCCEED'] ??= new self('SUCCEED'),
            'FAIL' => self::$known['FAIL'] ??= new self('FAIL'),
            'RETRY' => self::$known['RETRY'] ??= new self('RETRY'),
            'CANCEL' => self::$known['CANCEL'] ??= new self('CANCEL'),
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
        return [self::start(), self::succeed(), self::fail(), self::retry(), self::cancel()];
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
        return Schemas::operationAction();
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
