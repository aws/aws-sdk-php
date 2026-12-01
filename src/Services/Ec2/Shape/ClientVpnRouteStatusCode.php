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

final class ClientVpnRouteStatusCode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnRouteStatusCode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function creating(): self
    {
        return self::$known['creating'] ??= new self('creating');
    }

    public static function active(): self
    {
        return self::$known['active'] ??= new self('active');
    }

    public static function failed(): self
    {
        return self::$known['failed'] ??= new self('failed');
    }

    public static function deleting(): self
    {
        return self::$known['deleting'] ??= new self('deleting');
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
            'creating' => self::$known['creating'] ??= new self('creating'),
            'active' => self::$known['active'] ??= new self('active'),
            'failed' => self::$known['failed'] ??= new self('failed'),
            'deleting' => self::$known['deleting'] ??= new self('deleting'),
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
        return [self::creating(), self::active(), self::failed(), self::deleting()];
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
        return Schemas::clientVpnRouteStatusCode();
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
