<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * In IPAM, an allocation is a CIDR assignment from an IPAM pool to another IPAM pool or to a resource.
 */
final class IpamPoolAllocation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPoolAllocation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_IPAM_POOL_ALLOCATION_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_RESOURCE_OWNER;
    private static Schema $SCHEMA_TAGS;

    public readonly ?IpamPoolAllocationResourceType $resourceType;

    /**
     * @param ?string $cidr The CIDR for the allocation. A CIDR is a representation of an IP address and its associated
     *        network mask (or netmask) and refers to a range of IP addresses. An IPv4 CIDR example is 10.24.34.0/23. An
     * IPv6 CIDR
     *        example is 2001:DB8::/32.
     * @param ?string $ipamPoolAllocationId The ID of an allocation.
     * @param ?string $description A description of the pool allocation.
     * @param ?string $resourceId The ID of the resource.
     * @param ?IpamPoolAllocationResourceType $resourceType The type of the resource.
     * @param ?string $resourceRegion The Amazon Web Services Region of the resource.
     * @param ?string $resourceOwner The owner of the resource.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?string $ipamPoolAllocationId = null,
        public readonly ?string $description = null,
        public readonly ?string $resourceId = null,
        IpamPoolAllocationResourceType|string|null $resourceType = null,
        public readonly ?string $resourceRegion = null,
        public readonly ?string $resourceOwner = null,
        public readonly ?array $tags = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof IpamPoolAllocationResourceType ? $resourceType : IpamPoolAllocationResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPoolAllocation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_IPAM_POOL_ALLOCATION_ID = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_RESOURCE_ID = $m[3];
        self::$SCHEMA_RESOURCE_TYPE = $m[4];
        self::$SCHEMA_RESOURCE_REGION = $m[5];
        self::$SCHEMA_RESOURCE_OWNER = $m[6];
        self::$SCHEMA_TAGS = $m[7];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 0);
        }
        if (isset($this->ipamPoolAllocationId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ALLOCATION_ID, $this->ipamPoolAllocationId, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 3);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 4);
        }
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 5);
        }
        if (isset($this->resourceOwner)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER, $this->resourceOwner, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->ipamPoolAllocationId,
            2 => $this->description,
            3 => $this->resourceId,
            4 => $this->resourceType,
            5 => $this->resourceRegion,
            6 => $this->resourceOwner,
            7 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidr,
            $this->ipamPoolAllocationId,
            $this->description,
            $this->resourceId,
            $this->resourceType,
            $this->resourceRegion,
            $this->resourceOwner,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
