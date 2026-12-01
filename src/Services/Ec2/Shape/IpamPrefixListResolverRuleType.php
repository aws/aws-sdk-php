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

final class IpamPrefixListResolverRuleType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPrefixListResolverRuleType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function static_cidr(): self
    {
        return self::$known['static-cidr'] ??= new self('static-cidr');
    }

    public static function ipam_resource_cidr(): self
    {
        return self::$known['ipam-resource-cidr'] ??= new self('ipam-resource-cidr');
    }

    public static function ipam_pool_cidr(): self
    {
        return self::$known['ipam-pool-cidr'] ??= new self('ipam-pool-cidr');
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
            'static-cidr' => self::$known['static-cidr'] ??= new self('static-cidr'),
            'ipam-resource-cidr' => self::$known['ipam-resource-cidr'] ??= new self('ipam-resource-cidr'),
            'ipam-pool-cidr' => self::$known['ipam-pool-cidr'] ??= new self('ipam-pool-cidr'),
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
        return [self::static_cidr(), self::ipam_resource_cidr(), self::ipam_pool_cidr()];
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
        return Schemas::ipamPrefixListResolverRuleType();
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
