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

final class FleetStateCode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#FleetStateCode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function submitted(): self
    {
        return self::$known['submitted'] ??= new self('submitted');
    }

    public static function active(): self
    {
        return self::$known['active'] ??= new self('active');
    }

    public static function deleted(): self
    {
        return self::$known['deleted'] ??= new self('deleted');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function deletedRunning(): self
    {
        return self::$known['deleted_running'] ??= new self('deleted_running');
    }

    public static function deletedTerminatingInstances(): self
    {
        return self::$known['deleted_terminating'] ??= new self('deleted_terminating');
    }

    public static function modifying(): self
    {
        return self::$known['modifying'] ??= new self('modifying');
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
            'submitted' => self::$known['submitted'] ??= new self('submitted'),
            'active' => self::$known['active'] ??= new self('active'),
            'deleted' => self::$known['deleted'] ??= new self('deleted'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'deleted_running' => self::$known['deleted_running'] ??= new self('deleted_running'),
            'deleted_terminating' => self::$known['deleted_terminating'] ??= new self('deleted_terminating'),
            'modifying' => self::$known['modifying'] ??= new self('modifying'),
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
        return [self::submitted(), self::active(), self::deleted(), self::failed(), self::deletedRunning(), self::deletedTerminatingInstances(), self::modifying()];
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
        return Schemas::fleetStateCode();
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
