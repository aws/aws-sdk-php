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

final class DnsRecordIpType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#DnsRecordIpType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function ipv4(): self
    {
        return self::$known['ipv4'] ??= new self('ipv4');
    }

    public static function dualstack(): self
    {
        return self::$known['dualstack'] ??= new self('dualstack');
    }

    public static function ipv6(): self
    {
        return self::$known['ipv6'] ??= new self('ipv6');
    }

    public static function service_defined(): self
    {
        return self::$known['service-defined'] ??= new self('service-defined');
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
            'ipv4' => self::$known['ipv4'] ??= new self('ipv4'),
            'dualstack' => self::$known['dualstack'] ??= new self('dualstack'),
            'ipv6' => self::$known['ipv6'] ??= new self('ipv6'),
            'service-defined' => self::$known['service-defined'] ??= new self('service-defined'),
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
        return [self::ipv4(), self::dualstack(), self::ipv6(), self::service_defined()];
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
        return Schemas::dnsRecordIpType();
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
