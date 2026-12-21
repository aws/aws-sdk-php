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

final class ThrottleReason implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#ThrottleReason';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function concurrentInvocationLimitExceeded(): self
    {
        return self::$known['ConcurrentInvocationLimitExceeded'] ??= new self('ConcurrentInvocationLimitExceeded');
    }

    public static function functionInvocationRateLimitExceeded(): self
    {
        return self::$known['FunctionInvocationRateLimitExceeded'] ??= new self('FunctionInvocationRateLimitExceeded');
    }

    public static function reservedFunctionConcurrentInvocationLimitExceeded(): self
    {
        return self::$known['ReservedFunctionConcurrentInvocationLimitExceeded'] ??= new self('ReservedFunctionConcurrentInvocationLimitExceeded');
    }

    public static function reservedFunctionInvocationRateLimitExceeded(): self
    {
        return self::$known['ReservedFunctionInvocationRateLimitExceeded'] ??= new self('ReservedFunctionInvocationRateLimitExceeded');
    }

    public static function callerRateLimitExceeded(): self
    {
        return self::$known['CallerRateLimitExceeded'] ??= new self('CallerRateLimitExceeded');
    }

    public static function concurrentSnapshotCreateLimitExceeded(): self
    {
        return self::$known['ConcurrentSnapshotCreateLimitExceeded'] ??= new self('ConcurrentSnapshotCreateLimitExceeded');
    }

    public static function concurrentJobLimitExceeded(): self
    {
        return self::$known['ConcurrentJobLimitExceeded'] ??= new self('ConcurrentJobLimitExceeded');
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
            'ConcurrentInvocationLimitExceeded' => self::$known['ConcurrentInvocationLimitExceeded'] ??= new self('ConcurrentInvocationLimitExceeded'),
            'FunctionInvocationRateLimitExceeded' => self::$known['FunctionInvocationRateLimitExceeded'] ??= new self('FunctionInvocationRateLimitExceeded'),
            'ReservedFunctionConcurrentInvocationLimitExceeded' => self::$known['ReservedFunctionConcurrentInvocationLimitExceeded'] ??= new self('ReservedFunctionConcurrentInvocationLimitExceeded'),
            'ReservedFunctionInvocationRateLimitExceeded' => self::$known['ReservedFunctionInvocationRateLimitExceeded'] ??= new self('ReservedFunctionInvocationRateLimitExceeded'),
            'CallerRateLimitExceeded' => self::$known['CallerRateLimitExceeded'] ??= new self('CallerRateLimitExceeded'),
            'ConcurrentSnapshotCreateLimitExceeded' => self::$known['ConcurrentSnapshotCreateLimitExceeded'] ??= new self('ConcurrentSnapshotCreateLimitExceeded'),
            'ConcurrentJobLimitExceeded' => self::$known['ConcurrentJobLimitExceeded'] ??= new self('ConcurrentJobLimitExceeded'),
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
        return [self::concurrentInvocationLimitExceeded(), self::functionInvocationRateLimitExceeded(), self::reservedFunctionConcurrentInvocationLimitExceeded(), self::reservedFunctionInvocationRateLimitExceeded(), self::callerRateLimitExceeded(), self::concurrentSnapshotCreateLimitExceeded(), self::concurrentJobLimitExceeded()];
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
        return Schemas::throttleReason();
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
