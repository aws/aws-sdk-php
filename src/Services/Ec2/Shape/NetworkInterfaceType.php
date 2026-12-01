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

final class NetworkInterfaceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInterfaceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function interface(): self
    {
        return self::$known['interface'] ??= new self('interface');
    }

    public static function natGateway(): self
    {
        return self::$known['natGateway'] ??= new self('natGateway');
    }

    public static function efa(): self
    {
        return self::$known['efa'] ??= new self('efa');
    }

    public static function efa_only(): self
    {
        return self::$known['efa-only'] ??= new self('efa-only');
    }

    public static function trunk(): self
    {
        return self::$known['trunk'] ??= new self('trunk');
    }

    public static function load_balancer(): self
    {
        return self::$known['load_balancer'] ??= new self('load_balancer');
    }

    public static function network_load_balancer(): self
    {
        return self::$known['network_load_balancer'] ??= new self('network_load_balancer');
    }

    public static function vpc_endpoint(): self
    {
        return self::$known['vpc_endpoint'] ??= new self('vpc_endpoint');
    }

    public static function branch(): self
    {
        return self::$known['branch'] ??= new self('branch');
    }

    public static function transit_gateway(): self
    {
        return self::$known['transit_gateway'] ??= new self('transit_gateway');
    }

    public static function lambda(): self
    {
        return self::$known['lambda'] ??= new self('lambda');
    }

    public static function quicksight(): self
    {
        return self::$known['quicksight'] ??= new self('quicksight');
    }

    public static function global_accelerator_managed(): self
    {
        return self::$known['global_accelerator_managed'] ??= new self('global_accelerator_managed');
    }

    public static function api_gateway_managed(): self
    {
        return self::$known['api_gateway_managed'] ??= new self('api_gateway_managed');
    }

    public static function gateway_load_balancer(): self
    {
        return self::$known['gateway_load_balancer'] ??= new self('gateway_load_balancer');
    }

    public static function gateway_load_balancer_endpoint(): self
    {
        return self::$known['gateway_load_balancer_endpoint'] ??= new self('gateway_load_balancer_endpoint');
    }

    public static function iot_rules_managed(): self
    {
        return self::$known['iot_rules_managed'] ??= new self('iot_rules_managed');
    }

    public static function aws_codestar_connections_managed(): self
    {
        return self::$known['aws_codestar_connections_managed'] ??= new self('aws_codestar_connections_managed');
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
            'interface' => self::$known['interface'] ??= new self('interface'),
            'natGateway' => self::$known['natGateway'] ??= new self('natGateway'),
            'efa' => self::$known['efa'] ??= new self('efa'),
            'efa-only' => self::$known['efa-only'] ??= new self('efa-only'),
            'trunk' => self::$known['trunk'] ??= new self('trunk'),
            'load_balancer' => self::$known['load_balancer'] ??= new self('load_balancer'),
            'network_load_balancer' => self::$known['network_load_balancer'] ??= new self('network_load_balancer'),
            'vpc_endpoint' => self::$known['vpc_endpoint'] ??= new self('vpc_endpoint'),
            'branch' => self::$known['branch'] ??= new self('branch'),
            'transit_gateway' => self::$known['transit_gateway'] ??= new self('transit_gateway'),
            'lambda' => self::$known['lambda'] ??= new self('lambda'),
            'quicksight' => self::$known['quicksight'] ??= new self('quicksight'),
            'global_accelerator_managed' => self::$known['global_accelerator_managed'] ??= new self('global_accelerator_managed'),
            'api_gateway_managed' => self::$known['api_gateway_managed'] ??= new self('api_gateway_managed'),
            'gateway_load_balancer' => self::$known['gateway_load_balancer'] ??= new self('gateway_load_balancer'),
            'gateway_load_balancer_endpoint' => self::$known['gateway_load_balancer_endpoint'] ??= new self('gateway_load_balancer_endpoint'),
            'iot_rules_managed' => self::$known['iot_rules_managed'] ??= new self('iot_rules_managed'),
            'aws_codestar_connections_managed' => self::$known['aws_codestar_connections_managed'] ??= new self('aws_codestar_connections_managed'),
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
        return [self::interface(), self::natGateway(), self::efa(), self::efa_only(), self::trunk(), self::load_balancer(), self::network_load_balancer(), self::vpc_endpoint(), self::branch(), self::transit_gateway(), self::lambda(), self::quicksight(), self::global_accelerator_managed(), self::api_gateway_managed(), self::gateway_load_balancer(), self::gateway_load_balancer_endpoint(), self::iot_rules_managed(), self::aws_codestar_connections_managed()];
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
        return Schemas::networkInterfaceType();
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
