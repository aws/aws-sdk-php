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

final class IpamAddressHistoryResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamAddressHistoryResourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function eip(): self
    {
        return self::$known['eip'] ??= new self('eip');
    }

    public static function vpc(): self
    {
        return self::$known['vpc'] ??= new self('vpc');
    }

    public static function subnet(): self
    {
        return self::$known['subnet'] ??= new self('subnet');
    }

    public static function network_interface(): self
    {
        return self::$known['network-interface'] ??= new self('network-interface');
    }

    public static function instance(): self
    {
        return self::$known['instance'] ??= new self('instance');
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
            'eip' => self::$known['eip'] ??= new self('eip'),
            'vpc' => self::$known['vpc'] ??= new self('vpc'),
            'subnet' => self::$known['subnet'] ??= new self('subnet'),
            'network-interface' => self::$known['network-interface'] ??= new self('network-interface'),
            'instance' => self::$known['instance'] ??= new self('instance'),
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
        return [self::eip(), self::vpc(), self::subnet(), self::network_interface(), self::instance()];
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
        return Schemas::ipamAddressHistoryResourceType();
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
