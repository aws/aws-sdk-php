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

final class TransitGatewayAttachmentResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayAttachmentResourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function vpc(): self
    {
        return self::$known['vpc'] ??= new self('vpc');
    }

    public static function vpn(): self
    {
        return self::$known['vpn'] ??= new self('vpn');
    }

    public static function vpn_concentrator(): self
    {
        return self::$known['vpn-concentrator'] ??= new self('vpn-concentrator');
    }

    public static function direct_connect_gateway(): self
    {
        return self::$known['direct-connect-gateway'] ??= new self('direct-connect-gateway');
    }

    public static function connect(): self
    {
        return self::$known['connect'] ??= new self('connect');
    }

    public static function peering(): self
    {
        return self::$known['peering'] ??= new self('peering');
    }

    public static function tgw_peering(): self
    {
        return self::$known['tgw-peering'] ??= new self('tgw-peering');
    }

    public static function network_function(): self
    {
        return self::$known['network-function'] ??= new self('network-function');
    }

    public static function client_vpn(): self
    {
        return self::$known['client-vpn'] ??= new self('client-vpn');
    }

    public static function sse_connect(): self
    {
        return self::$known['sse-connect'] ??= new self('sse-connect');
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
            'vpc' => self::$known['vpc'] ??= new self('vpc'),
            'vpn' => self::$known['vpn'] ??= new self('vpn'),
            'vpn-concentrator' => self::$known['vpn-concentrator'] ??= new self('vpn-concentrator'),
            'direct-connect-gateway' => self::$known['direct-connect-gateway'] ??= new self('direct-connect-gateway'),
            'connect' => self::$known['connect'] ??= new self('connect'),
            'peering' => self::$known['peering'] ??= new self('peering'),
            'tgw-peering' => self::$known['tgw-peering'] ??= new self('tgw-peering'),
            'network-function' => self::$known['network-function'] ??= new self('network-function'),
            'client-vpn' => self::$known['client-vpn'] ??= new self('client-vpn'),
            'sse-connect' => self::$known['sse-connect'] ??= new self('sse-connect'),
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
        return [self::vpc(), self::vpn(), self::vpn_concentrator(), self::direct_connect_gateway(), self::connect(), self::peering(), self::tgw_peering(), self::network_function(), self::client_vpn(), self::sse_connect()];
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
        return Schemas::transitGatewayAttachmentResourceType();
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
