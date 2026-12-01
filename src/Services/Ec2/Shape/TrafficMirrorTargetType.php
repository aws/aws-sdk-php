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

final class TrafficMirrorTargetType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#TrafficMirrorTargetType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function network_interface(): self
    {
        return self::$known['network-interface'] ??= new self('network-interface');
    }

    public static function network_load_balancer(): self
    {
        return self::$known['network-load-balancer'] ??= new self('network-load-balancer');
    }

    public static function gateway_load_balancer_endpoint(): self
    {
        return self::$known['gateway-load-balancer-endpoint'] ??= new self('gateway-load-balancer-endpoint');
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
            'network-interface' => self::$known['network-interface'] ??= new self('network-interface'),
            'network-load-balancer' => self::$known['network-load-balancer'] ??= new self('network-load-balancer'),
            'gateway-load-balancer-endpoint' => self::$known['gateway-load-balancer-endpoint'] ??= new self('gateway-load-balancer-endpoint'),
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
        return [self::network_interface(), self::network_load_balancer(), self::gateway_load_balancer_endpoint()];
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
        return Schemas::trafficMirrorTargetType();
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
