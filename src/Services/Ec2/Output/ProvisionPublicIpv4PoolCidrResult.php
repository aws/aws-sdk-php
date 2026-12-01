<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\PublicIpv4PoolRange;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ProvisionPublicIpv4PoolCidrResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ProvisionPublicIpv4PoolCidrResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POOL_ID;
    private static Schema $SCHEMA_POOL_ADDRESS_RANGE;

    /**
     * @param ?string $poolId The ID of the pool that you want to provision the CIDR to.
     * @param ?PublicIpv4PoolRange $poolAddressRange Information about the address range of the public IPv4 pool.
     */
    public function __construct(
        public readonly ?string $poolId = null,
        public readonly ?PublicIpv4PoolRange $poolAddressRange = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::provisionPublicIpv4PoolCidrResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POOL_ID = $m[0];
        self::$SCHEMA_POOL_ADDRESS_RANGE = $m[1];
        return self::$SCHEMA = $s;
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
        $serializer->serializeStruct(self::schema(), $this, $idx);
    }

    /**
     * Serialize the shape members to the desired wire format.
     *
     * @return void
     */
    public function serializeMembers(ShapeSerializerInterface $serializer): void
    {
        if (isset($this->poolId)) {
            $serializer->serializeString(self::$SCHEMA_POOL_ID, $this->poolId, 0);
        }
        if (isset($this->poolAddressRange)) {
            $serializer->serializeStruct(self::$SCHEMA_POOL_ADDRESS_RANGE, $this->poolAddressRange, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->poolId,
            1 => $this->poolAddressRange,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->poolId,
            $this->poolAddressRange
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
