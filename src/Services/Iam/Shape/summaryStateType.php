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

final class summaryStateType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.iam#summaryStateType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function available(): self
    {
        return self::$known['AVAILABLE'] ??= new self('AVAILABLE');
    }

    public static function notAvailable(): self
    {
        return self::$known['NOT_AVAILABLE'] ??= new self('NOT_AVAILABLE');
    }

    public static function notSupported(): self
    {
        return self::$known['NOT_SUPPORTED'] ??= new self('NOT_SUPPORTED');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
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
            'AVAILABLE' => self::$known['AVAILABLE'] ??= new self('AVAILABLE'),
            'NOT_AVAILABLE' => self::$known['NOT_AVAILABLE'] ??= new self('NOT_AVAILABLE'),
            'NOT_SUPPORTED' => self::$known['NOT_SUPPORTED'] ??= new self('NOT_SUPPORTED'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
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
        return [self::available(), self::notAvailable(), self::notSupported(), self::failed()];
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
        return Schemas::summaryStateType();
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
