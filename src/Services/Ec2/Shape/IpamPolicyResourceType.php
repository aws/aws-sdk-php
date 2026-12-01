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

final class IpamPolicyResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPolicyResourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function alb(): self
    {
        return self::$known['alb'] ??= new self('alb');
    }

    public static function eip(): self
    {
        return self::$known['eip'] ??= new self('eip');
    }

    public static function rds(): self
    {
        return self::$known['rds'] ??= new self('rds');
    }

    public static function rnat(): self
    {
        return self::$known['rnat'] ??= new self('rnat');
    }

    public static function lambda_network_connector(): self
    {
        return self::$known['lambda-network-connector'] ??= new self('lambda-network-connector');
    }

    public static function igw_firewall(): self
    {
        return self::$known['igw-firewall'] ??= new self('igw-firewall');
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
            'alb' => self::$known['alb'] ??= new self('alb'),
            'eip' => self::$known['eip'] ??= new self('eip'),
            'rds' => self::$known['rds'] ??= new self('rds'),
            'rnat' => self::$known['rnat'] ??= new self('rnat'),
            'lambda-network-connector' => self::$known['lambda-network-connector'] ??= new self('lambda-network-connector'),
            'igw-firewall' => self::$known['igw-firewall'] ??= new self('igw-firewall'),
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
        return [self::alb(), self::eip(), self::rds(), self::rnat(), self::lambda_network_connector(), self::igw_firewall()];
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
        return Schemas::ipamPolicyResourceType();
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
