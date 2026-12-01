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

final class VerifiedAccessEndpointType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessEndpointType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function load_balancer(): self
    {
        return self::$known['load-balancer'] ??= new self('load-balancer');
    }

    public static function network_interface(): self
    {
        return self::$known['network-interface'] ??= new self('network-interface');
    }

    public static function rds(): self
    {
        return self::$known['rds'] ??= new self('rds');
    }

    public static function cidr(): self
    {
        return self::$known['cidr'] ??= new self('cidr');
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
            'load-balancer' => self::$known['load-balancer'] ??= new self('load-balancer'),
            'network-interface' => self::$known['network-interface'] ??= new self('network-interface'),
            'rds' => self::$known['rds'] ??= new self('rds'),
            'cidr' => self::$known['cidr'] ??= new self('cidr'),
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
        return [self::load_balancer(), self::network_interface(), self::rds(), self::cidr()];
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
        return Schemas::verifiedAccessEndpointType();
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
