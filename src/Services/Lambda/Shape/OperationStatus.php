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

final class OperationStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#OperationStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function started(): self
    {
        return self::$known['STARTED'] ??= new self('STARTED');
    }

    public static function pending(): self
    {
        return self::$known['PENDING'] ??= new self('PENDING');
    }

    public static function ready(): self
    {
        return self::$known['READY'] ??= new self('READY');
    }

    public static function succeeded(): self
    {
        return self::$known['SUCCEEDED'] ??= new self('SUCCEEDED');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
    }

    public static function cancelled(): self
    {
        return self::$known['CANCELLED'] ??= new self('CANCELLED');
    }

    public static function timedOut(): self
    {
        return self::$known['TIMED_OUT'] ??= new self('TIMED_OUT');
    }

    public static function stopped(): self
    {
        return self::$known['STOPPED'] ??= new self('STOPPED');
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
            'STARTED' => self::$known['STARTED'] ??= new self('STARTED'),
            'PENDING' => self::$known['PENDING'] ??= new self('PENDING'),
            'READY' => self::$known['READY'] ??= new self('READY'),
            'SUCCEEDED' => self::$known['SUCCEEDED'] ??= new self('SUCCEEDED'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
            'CANCELLED' => self::$known['CANCELLED'] ??= new self('CANCELLED'),
            'TIMED_OUT' => self::$known['TIMED_OUT'] ??= new self('TIMED_OUT'),
            'STOPPED' => self::$known['STOPPED'] ??= new self('STOPPED'),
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
        return [self::started(), self::pending(), self::ready(), self::succeeded(), self::failed(), self::cancelled(), self::timedOut(), self::stopped()];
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
        return Schemas::operationStatus();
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
