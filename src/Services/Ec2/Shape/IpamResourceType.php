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

final class IpamResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamResourceType';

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

    public static function subnet(): self
    {
        return self::$known['subnet'] ??= new self('subnet');
    }

    public static function eip(): self
    {
        return self::$known['eip'] ??= new self('eip');
    }

    public static function public_ipv4_pool(): self
    {
        return self::$known['public-ipv4-pool'] ??= new self('public-ipv4-pool');
    }

    public static function ipv6_pool(): self
    {
        return self::$known['ipv6-pool'] ??= new self('ipv6-pool');
    }

    public static function eni(): self
    {
        return self::$known['eni'] ??= new self('eni');
    }

    public static function anycast_ip_list(): self
    {
        return self::$known['anycast-ip-list'] ??= new self('anycast-ip-list');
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
            'subnet' => self::$known['subnet'] ??= new self('subnet'),
            'eip' => self::$known['eip'] ??= new self('eip'),
            'public-ipv4-pool' => self::$known['public-ipv4-pool'] ??= new self('public-ipv4-pool'),
            'ipv6-pool' => self::$known['ipv6-pool'] ??= new self('ipv6-pool'),
            'eni' => self::$known['eni'] ??= new self('eni'),
            'anycast-ip-list' => self::$known['anycast-ip-list'] ??= new self('anycast-ip-list'),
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
        return [self::vpc(), self::subnet(), self::eip(), self::public_ipv4_pool(), self::ipv6_pool(), self::eni(), self::anycast_ip_list()];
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
        return Schemas::ipamResourceType();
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
