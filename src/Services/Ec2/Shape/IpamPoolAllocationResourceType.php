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

final class IpamPoolAllocationResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPoolAllocationResourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function ipam_pool(): self
    {
        return self::$known['ipam-pool'] ??= new self('ipam-pool');
    }

    public static function vpc(): self
    {
        return self::$known['vpc'] ??= new self('vpc');
    }

    public static function ec2_public_ipv4_pool(): self
    {
        return self::$known['ec2-public-ipv4-pool'] ??= new self('ec2-public-ipv4-pool');
    }

    public static function custom(): self
    {
        return self::$known['custom'] ??= new self('custom');
    }

    public static function subnet(): self
    {
        return self::$known['subnet'] ??= new self('subnet');
    }

    public static function eip(): self
    {
        return self::$known['eip'] ??= new self('eip');
    }

    public static function anycast_ip_list(): self
    {
        return self::$known['anycast-ip-list'] ??= new self('anycast-ip-list');
    }

    public static function virtual_edge_network_gateway_allowed_advertisement(): self
    {
        return self::$known['virtual-edge-network-gateway-allowed-advertisement'] ??= new self('virtual-edge-network-gateway-allowed-advertisement');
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
            'ipam-pool' => self::$known['ipam-pool'] ??= new self('ipam-pool'),
            'vpc' => self::$known['vpc'] ??= new self('vpc'),
            'ec2-public-ipv4-pool' => self::$known['ec2-public-ipv4-pool'] ??= new self('ec2-public-ipv4-pool'),
            'custom' => self::$known['custom'] ??= new self('custom'),
            'subnet' => self::$known['subnet'] ??= new self('subnet'),
            'eip' => self::$known['eip'] ??= new self('eip'),
            'anycast-ip-list' => self::$known['anycast-ip-list'] ??= new self('anycast-ip-list'),
            'virtual-edge-network-gateway-allowed-advertisement' => self::$known['virtual-edge-network-gateway-allowed-advertisement'] ??= new self('virtual-edge-network-gateway-allowed-advertisement'),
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
        return [self::ipam_pool(), self::vpc(), self::ec2_public_ipv4_pool(), self::custom(), self::subnet(), self::eip(), self::anycast_ip_list(), self::virtual_edge_network_gateway_allowed_advertisement()];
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
        return Schemas::ipamPoolAllocationResourceType();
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
