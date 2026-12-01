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

final class IpamPublicAddressType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPublicAddressType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function serviceManagedIp(): self
    {
        return self::$known['service-managed-ip'] ??= new self('service-managed-ip');
    }

    public static function serviceManagedByoip(): self
    {
        return self::$known['service-managed-byoip'] ??= new self('service-managed-byoip');
    }

    public static function amazonOwnedEip(): self
    {
        return self::$known['amazon-owned-eip'] ??= new self('amazon-owned-eip');
    }

    public static function amazonOwnedContig(): self
    {
        return self::$known['amazon-owned-contig'] ??= new self('amazon-owned-contig');
    }

    public static function byoip(): self
    {
        return self::$known['byoip'] ??= new self('byoip');
    }

    public static function ec2PublicIp(): self
    {
        return self::$known['ec2-public-ip'] ??= new self('ec2-public-ip');
    }

    public static function anycastIpListIp(): self
    {
        return self::$known['anycast-ip-list-ip'] ??= new self('anycast-ip-list-ip');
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
            'service-managed-ip' => self::$known['service-managed-ip'] ??= new self('service-managed-ip'),
            'service-managed-byoip' => self::$known['service-managed-byoip'] ??= new self('service-managed-byoip'),
            'amazon-owned-eip' => self::$known['amazon-owned-eip'] ??= new self('amazon-owned-eip'),
            'amazon-owned-contig' => self::$known['amazon-owned-contig'] ??= new self('amazon-owned-contig'),
            'byoip' => self::$known['byoip'] ??= new self('byoip'),
            'ec2-public-ip' => self::$known['ec2-public-ip'] ??= new self('ec2-public-ip'),
            'anycast-ip-list-ip' => self::$known['anycast-ip-list-ip'] ??= new self('anycast-ip-list-ip'),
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
        return [self::serviceManagedIp(), self::serviceManagedByoip(), self::amazonOwnedEip(), self::amazonOwnedContig(), self::byoip(), self::ec2PublicIp(), self::anycastIpListIp()];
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
        return Schemas::ipamPublicAddressType();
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
