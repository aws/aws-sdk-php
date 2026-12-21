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

final class IpamPoolAwsService implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPoolAwsService';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function ec2(): self
    {
        return self::$known['ec2'] ??= new self('ec2');
    }

    public static function global_services(): self
    {
        return self::$known['global-services'] ??= new self('global-services');
    }

    public static function virtual_edge_network(): self
    {
        return self::$known['virtual-edge-network'] ??= new self('virtual-edge-network');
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
            'ec2' => self::$known['ec2'] ??= new self('ec2'),
            'global-services' => self::$known['global-services'] ??= new self('global-services'),
            'virtual-edge-network' => self::$known['virtual-edge-network'] ??= new self('virtual-edge-network'),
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
        return [self::ec2(), self::global_services(), self::virtual_edge_network()];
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
        return Schemas::ipamPoolAwsService();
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
