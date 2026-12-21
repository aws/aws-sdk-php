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

final class VirtualEdgeNetworkGatewayRouteFilteredReason implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayRouteFilteredReason';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function route_propagation_disabled(): self
    {
        return self::$known['route-propagation-disabled'] ??= new self('route-propagation-disabled');
    }

    public static function prefix_not_allowed(): self
    {
        return self::$known['prefix-not-allowed'] ??= new self('prefix-not-allowed');
    }

    public static function bogon_or_martian(): self
    {
        return self::$known['bogon-or-martian'] ??= new self('bogon-or-martian');
    }

    public static function prefix_length_exceeded(): self
    {
        return self::$known['prefix-length-exceeded'] ??= new self('prefix-length-exceeded');
    }

    public static function prefix_limit_exceeded(): self
    {
        return self::$known['prefix-limit-exceeded'] ??= new self('prefix-limit-exceeded');
    }

    public static function transit_violation(): self
    {
        return self::$known['transit-violation'] ??= new self('transit-violation');
    }

    public static function dampened(): self
    {
        return self::$known['dampened'] ??= new self('dampened');
    }

    public static function another_route_preferred(): self
    {
        return self::$known['another-route-preferred'] ??= new self('another-route-preferred');
    }

    public static function private_prefix_requires_community(): self
    {
        return self::$known['private-prefix-requires-community'] ??= new self('private-prefix-requires-community');
    }

    public static function invalid_prepend_value(): self
    {
        return self::$known['invalid-prepend-value'] ??= new self('invalid-prepend-value');
    }

    public static function invalid_scope_community_value(): self
    {
        return self::$known['invalid-scope-community-value'] ??= new self('invalid-scope-community-value');
    }

    public static function internal_error(): self
    {
        return self::$known['internal-error'] ??= new self('internal-error');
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
            'route-propagation-disabled' => self::$known['route-propagation-disabled'] ??= new self('route-propagation-disabled'),
            'prefix-not-allowed' => self::$known['prefix-not-allowed'] ??= new self('prefix-not-allowed'),
            'bogon-or-martian' => self::$known['bogon-or-martian'] ??= new self('bogon-or-martian'),
            'prefix-length-exceeded' => self::$known['prefix-length-exceeded'] ??= new self('prefix-length-exceeded'),
            'prefix-limit-exceeded' => self::$known['prefix-limit-exceeded'] ??= new self('prefix-limit-exceeded'),
            'transit-violation' => self::$known['transit-violation'] ??= new self('transit-violation'),
            'dampened' => self::$known['dampened'] ??= new self('dampened'),
            'another-route-preferred' => self::$known['another-route-preferred'] ??= new self('another-route-preferred'),
            'private-prefix-requires-community' => self::$known['private-prefix-requires-community'] ??= new self('private-prefix-requires-community'),
            'invalid-prepend-value' => self::$known['invalid-prepend-value'] ??= new self('invalid-prepend-value'),
            'invalid-scope-community-value' => self::$known['invalid-scope-community-value'] ??= new self('invalid-scope-community-value'),
            'internal-error' => self::$known['internal-error'] ??= new self('internal-error'),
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
        return [self::route_propagation_disabled(), self::prefix_not_allowed(), self::bogon_or_martian(), self::prefix_length_exceeded(), self::prefix_limit_exceeded(), self::transit_violation(), self::dampened(), self::another_route_preferred(), self::private_prefix_requires_community(), self::invalid_prepend_value(), self::invalid_scope_community_value(), self::internal_error()];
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
        return Schemas::virtualEdgeNetworkGatewayRouteFilteredReason();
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
