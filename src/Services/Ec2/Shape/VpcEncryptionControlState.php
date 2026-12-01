<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\EnumInterface;

final class VpcEncryptionControlState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEncryptionControlState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function enforce_in_progress(): self
    {
        return self::$known['enforce-in-progress'] ??= new self('enforce-in-progress');
    }

    public static function monitor_in_progress(): self
    {
        return self::$known['monitor-in-progress'] ??= new self('monitor-in-progress');
    }

    public static function enforce_failed(): self
    {
        return self::$known['enforce-failed'] ??= new self('enforce-failed');
    }

    public static function monitor_failed(): self
    {
        return self::$known['monitor-failed'] ??= new self('monitor-failed');
    }

    public static function deleting(): self
    {
        return self::$known['deleting'] ??= new self('deleting');
    }

    public static function deleted(): self
    {
        return self::$known['deleted'] ??= new self('deleted');
    }

    public static function available(): self
    {
        return self::$known['available'] ??= new self('available');
    }

    public static function creating(): self
    {
        return self::$known['creating'] ??= new self('creating');
    }

    public static function delete_failed(): self
    {
        return self::$known['delete-failed'] ??= new self('delete-failed');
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
            'enforce-in-progress' => self::$known['enforce-in-progress'] ??= new self('enforce-in-progress'),
            'monitor-in-progress' => self::$known['monitor-in-progress'] ??= new self('monitor-in-progress'),
            'enforce-failed' => self::$known['enforce-failed'] ??= new self('enforce-failed'),
            'monitor-failed' => self::$known['monitor-failed'] ??= new self('monitor-failed'),
            'deleting' => self::$known['deleting'] ??= new self('deleting'),
            'deleted' => self::$known['deleted'] ??= new self('deleted'),
            'available' => self::$known['available'] ??= new self('available'),
            'creating' => self::$known['creating'] ??= new self('creating'),
            'delete-failed' => self::$known['delete-failed'] ??= new self('delete-failed'),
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
        return [self::enforce_in_progress(), self::monitor_in_progress(), self::enforce_failed(), self::monitor_failed(), self::deleting(), self::deleted(), self::available(), self::creating(), self::delete_failed()];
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
        return Schemas::vpcEncryptionControlState();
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
