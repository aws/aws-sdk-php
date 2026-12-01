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

final class MonitoringState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#MonitoringState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function disabled(): self
    {
        return self::$known['disabled'] ??= new self('disabled');
    }

    public static function disabling(): self
    {
        return self::$known['disabling'] ??= new self('disabling');
    }

    public static function enabled(): self
    {
        return self::$known['enabled'] ??= new self('enabled');
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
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
            'disabled' => self::$known['disabled'] ??= new self('disabled'),
            'disabling' => self::$known['disabling'] ??= new self('disabling'),
            'enabled' => self::$known['enabled'] ??= new self('enabled'),
            'pending' => self::$known['pending'] ??= new self('pending'),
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
        return [self::disabled(), self::disabling(), self::enabled(), self::pending()];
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
        return Schemas::monitoringState();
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
