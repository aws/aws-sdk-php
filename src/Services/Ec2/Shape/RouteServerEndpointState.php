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

final class RouteServerEndpointState implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServerEndpointState';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function pending(): self
    {
        return self::$known['pending'] ??= new self('pending');
    }

    public static function available(): self
    {
        return self::$known['available'] ??= new self('available');
    }

    public static function deleting(): self
    {
        return self::$known['deleting'] ??= new self('deleting');
    }

    public static function deleted(): self
    {
        return self::$known['deleted'] ??= new self('deleted');
    }

    public static function failing(): self
    {
        return self::$known['failing'] ??= new self('failing');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function deleteFailed(): self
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
            'pending' => self::$known['pending'] ??= new self('pending'),
            'available' => self::$known['available'] ??= new self('available'),
            'deleting' => self::$known['deleting'] ??= new self('deleting'),
            'deleted' => self::$known['deleted'] ??= new self('deleted'),
            'failing' => self::$known['failing'] ??= new self('failing'),
            'failed' => self::$known['failed'] ??= new self('failed'),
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
        return [self::pending(), self::available(), self::deleting(), self::deleted(), self::failing(), self::failed(), self::deleteFailed()];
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
        return Schemas::routeServerEndpointState();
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
