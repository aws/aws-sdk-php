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

final class EventCode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#EventCode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function instance_reboot(): self
    {
        return self::$known['instance-reboot'] ??= new self('instance-reboot');
    }

    public static function system_reboot(): self
    {
        return self::$known['system-reboot'] ??= new self('system-reboot');
    }

    public static function system_maintenance(): self
    {
        return self::$known['system-maintenance'] ??= new self('system-maintenance');
    }

    public static function instance_retirement(): self
    {
        return self::$known['instance-retirement'] ??= new self('instance-retirement');
    }

    public static function instance_stop(): self
    {
        return self::$known['instance-stop'] ??= new self('instance-stop');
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
            'instance-reboot' => self::$known['instance-reboot'] ??= new self('instance-reboot'),
            'system-reboot' => self::$known['system-reboot'] ??= new self('system-reboot'),
            'system-maintenance' => self::$known['system-maintenance'] ??= new self('system-maintenance'),
            'instance-retirement' => self::$known['instance-retirement'] ??= new self('instance-retirement'),
            'instance-stop' => self::$known['instance-stop'] ??= new self('instance-stop'),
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
        return [self::instance_reboot(), self::system_reboot(), self::system_maintenance(), self::instance_retirement(), self::instance_stop()];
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
        return Schemas::eventCode();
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
