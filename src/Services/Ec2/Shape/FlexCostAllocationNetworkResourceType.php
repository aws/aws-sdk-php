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

/**
 * <p>The type of network resource that a flex cost allocation policy applies to. Valid values are
           
 * <code>natgw</code> (NAT gateway), <code>pcx</code> (Amazon VPC peering connection), and
            <code>ec2</code>
 * (EC2 instance).</p>
 */
final class FlexCostAllocationNetworkResourceType implements EnumInterface
{
    public const SHAPE_ID = 'com.amazonaws.ec2#FlexCostAllocationNetworkResourceType';

    /** @var array<array-key, self> */
    private static array $known = [];

    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function natgw(): self
    {
        return self::$known['natgw'] ??= new self('natgw');
    }

    public static function pcx(): self
    {
        return self::$known['pcx'] ??= new self('pcx');
    }

    public static function ec2(): self
    {
        return self::$known['ec2'] ??= new self('ec2');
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
            'natgw' => self::$known['natgw'] ??= new self('natgw'),
            'pcx' => self::$known['pcx'] ??= new self('pcx'),
            'ec2' => self::$known['ec2'] ??= new self('ec2'),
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
        return [self::natgw(), self::pcx(), self::ec2()];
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
        return Schemas::flexCostAllocationNetworkResourceType();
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
