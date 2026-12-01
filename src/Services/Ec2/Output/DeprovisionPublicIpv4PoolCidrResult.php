<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DeprovisionPublicIpv4PoolCidrResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DeprovisionPublicIpv4PoolCidrResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POOL_ID;
    private static Schema $SCHEMA_DEPROVISIONED_ADDRESSES;

    /**
     * @param ?string $poolId The ID of the pool that you deprovisioned the CIDR from.
     * @param list<string>|null $deprovisionedAddresses
     */
    public function __construct(
        public readonly ?string $poolId = null,
        public readonly ?array $deprovisionedAddresses = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::deprovisionPublicIpv4PoolCidrResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POOL_ID = $m[0];
        self::$SCHEMA_DEPROVISIONED_ADDRESSES = $m[1];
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
        if (isset($this->deprovisionedAddresses)) {
            $serializer->serializeList(self::$SCHEMA_DEPROVISIONED_ADDRESSES, $this->deprovisionedAddresses, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->poolId,
            1 => $this->deprovisionedAddresses,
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
            $this->deprovisionedAddresses
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
