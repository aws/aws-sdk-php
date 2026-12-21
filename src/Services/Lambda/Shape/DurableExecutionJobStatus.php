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

final class DurableExecutionJobStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#DurableExecutionJobStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function inProgress(): self
    {
        return self::$known['IN_PROGRESS'] ??= new self('IN_PROGRESS');
    }

    public static function cancelling(): self
    {
        return self::$known['CANCELLING'] ??= new self('CANCELLING');
    }

    public static function cancelled(): self
    {
        return self::$known['CANCELLED'] ??= new self('CANCELLED');
    }

    public static function completed(): self
    {
        return self::$known['COMPLETED'] ??= new self('COMPLETED');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
    }

    public static function timedOut(): self
    {
        return self::$known['TIMED_OUT'] ??= new self('TIMED_OUT');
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
            'IN_PROGRESS' => self::$known['IN_PROGRESS'] ??= new self('IN_PROGRESS'),
            'CANCELLING' => self::$known['CANCELLING'] ??= new self('CANCELLING'),
            'CANCELLED' => self::$known['CANCELLED'] ??= new self('CANCELLED'),
            'COMPLETED' => self::$known['COMPLETED'] ??= new self('COMPLETED'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
            'TIMED_OUT' => self::$known['TIMED_OUT'] ??= new self('TIMED_OUT'),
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
        return [self::inProgress(), self::cancelling(), self::cancelled(), self::completed(), self::failed(), self::timedOut()];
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
        return Schemas::durableExecutionJobStatus();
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
