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

final class ExecutionStatus implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.lambda#ExecutionStatus';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function running(): self
    {
        return self::$known['RUNNING'] ??= new self('RUNNING');
    }

    public static function succeeded(): self
    {
        return self::$known['SUCCEEDED'] ??= new self('SUCCEEDED');
    }

    public static function failed(): self
    {
        return self::$known['FAILED'] ??= new self('FAILED');
    }

    public static function timedOut(): self
    {
        return self::$known['TIMED_OUT'] ??= new self('TIMED_OUT');
    }

    public static function stopped(): self
    {
        return self::$known['STOPPED'] ??= new self('STOPPED');
    }

    public static function deleting(): self
    {
        return self::$known['DELETING'] ??= new self('DELETING');
    }

    public static function pausing(): self
    {
        return self::$known['PAUSING'] ??= new self('PAUSING');
    }

    public static function paused(): self
    {
        return self::$known['PAUSED'] ??= new self('PAUSED');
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
            'RUNNING' => self::$known['RUNNING'] ??= new self('RUNNING'),
            'SUCCEEDED' => self::$known['SUCCEEDED'] ??= new self('SUCCEEDED'),
            'FAILED' => self::$known['FAILED'] ??= new self('FAILED'),
            'TIMED_OUT' => self::$known['TIMED_OUT'] ??= new self('TIMED_OUT'),
            'STOPPED' => self::$known['STOPPED'] ??= new self('STOPPED'),
            'DELETING' => self::$known['DELETING'] ??= new self('DELETING'),
            'PAUSING' => self::$known['PAUSING'] ??= new self('PAUSING'),
            'PAUSED' => self::$known['PAUSED'] ??= new self('PAUSED'),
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
        return [self::running(), self::succeeded(), self::failed(), self::timedOut(), self::stopped(), self::deleting(), self::pausing(), self::paused()];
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
        return Schemas::executionStatus();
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
