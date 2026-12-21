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

final class ReplicationDataState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ReplicationDataState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function in_sync(): self
    {
        return self::$known['in-sync'] ??= new self('in-sync');
    }

    public static function out_of_sync(): self
    {
        return self::$known['out-of-sync'] ??= new self('out-of-sync');
    }

    public static function catching_up(): self
    {
        return self::$known['catching-up'] ??= new self('catching-up');
    }

    public static function insufficient_data(): self
    {
        return self::$known['insufficient-data'] ??= new self('insufficient-data');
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
            'in-sync' => self::$known['in-sync'] ??= new self('in-sync'),
            'out-of-sync' => self::$known['out-of-sync'] ??= new self('out-of-sync'),
            'catching-up' => self::$known['catching-up'] ??= new self('catching-up'),
            'insufficient-data' => self::$known['insufficient-data'] ??= new self('insufficient-data'),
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
        return [self::in_sync(), self::out_of_sync(), self::catching_up(), self::insufficient_data()];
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
        return Schemas::replicationDataState();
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
