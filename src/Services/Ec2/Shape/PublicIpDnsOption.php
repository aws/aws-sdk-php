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

final class PublicIpDnsOption implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#PublicIpDnsOption';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function public_dual_stack_dns_name(): self
    {
        return self::$known['public-dual-stack-dns-name'] ??= new self('public-dual-stack-dns-name');
    }

    public static function public_ipv4_dns_name(): self
    {
        return self::$known['public-ipv4-dns-name'] ??= new self('public-ipv4-dns-name');
    }

    public static function public_ipv6_dns_name(): self
    {
        return self::$known['public-ipv6-dns-name'] ??= new self('public-ipv6-dns-name');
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
            'public-dual-stack-dns-name' => self::$known['public-dual-stack-dns-name'] ??= new self('public-dual-stack-dns-name'),
            'public-ipv4-dns-name' => self::$known['public-ipv4-dns-name'] ??= new self('public-ipv4-dns-name'),
            'public-ipv6-dns-name' => self::$known['public-ipv6-dns-name'] ??= new self('public-ipv6-dns-name'),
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
        return [self::public_dual_stack_dns_name(), self::public_ipv4_dns_name(), self::public_ipv6_dns_name()];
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
        return Schemas::publicIpDnsOption();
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
