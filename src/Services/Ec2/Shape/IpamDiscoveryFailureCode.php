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

final class IpamDiscoveryFailureCode implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamDiscoveryFailureCode';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function assume_role_failure(): self
    {
        return self::$known['assume-role-failure'] ??= new self('assume-role-failure');
    }

    public static function throttling_failure(): self
    {
        return self::$known['throttling-failure'] ??= new self('throttling-failure');
    }

    public static function unauthorized_failure(): self
    {
        return self::$known['unauthorized-failure'] ??= new self('unauthorized-failure');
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
            'assume-role-failure' => self::$known['assume-role-failure'] ??= new self('assume-role-failure'),
            'throttling-failure' => self::$known['throttling-failure'] ??= new self('throttling-failure'),
            'unauthorized-failure' => self::$known['unauthorized-failure'] ??= new self('unauthorized-failure'),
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
        return [self::assume_role_failure(), self::throttling_failure(), self::unauthorized_failure()];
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
        return Schemas::ipamDiscoveryFailureCode();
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
