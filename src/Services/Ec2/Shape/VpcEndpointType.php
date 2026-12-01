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

final class VpcEndpointType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#VpcEndpointType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function interface(): self
    {
        return self::$known['Interface'] ??= new self('Interface');
    }

    public static function gateway(): self
    {
        return self::$known['Gateway'] ??= new self('Gateway');
    }

    public static function gatewayLoadBalancer(): self
    {
        return self::$known['GatewayLoadBalancer'] ??= new self('GatewayLoadBalancer');
    }

    public static function resource(): self
    {
        return self::$known['Resource'] ??= new self('Resource');
    }

    public static function serviceNetwork(): self
    {
        return self::$known['ServiceNetwork'] ??= new self('ServiceNetwork');
    }

    public static function tunnel(): self
    {
        return self::$known['Tunnel'] ??= new self('Tunnel');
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
            'Interface' => self::$known['Interface'] ??= new self('Interface'),
            'Gateway' => self::$known['Gateway'] ??= new self('Gateway'),
            'GatewayLoadBalancer' => self::$known['GatewayLoadBalancer'] ??= new self('GatewayLoadBalancer'),
            'Resource' => self::$known['Resource'] ??= new self('Resource'),
            'ServiceNetwork' => self::$known['ServiceNetwork'] ??= new self('ServiceNetwork'),
            'Tunnel' => self::$known['Tunnel'] ??= new self('Tunnel'),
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
        return [self::interface(), self::gateway(), self::gatewayLoadBalancer(), self::resource(), self::serviceNetwork(), self::tunnel()];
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
        return Schemas::vpcEndpointType();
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
