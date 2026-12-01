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
 * The resource used to provision CIDRs to a resource planning pool.
 */
final class IpamPoolSourceResourceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPoolSourceResourceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_RESOURCE_OWNER;

    public readonly ?IpamPoolSourceResourceType $resourceType;

    /**
     * @param ?string $resourceId The source resource ID.
     * @param ?IpamPoolSourceResourceType $resourceType The source resource type.
     * @param ?string $resourceRegion The source resource Region.
     * @param ?string $resourceOwner The source resource owner.
     */
    public function __construct(
        public readonly ?string $resourceId = null,
        IpamPoolSourceResourceType|string|null $resourceType = null,
        public readonly ?string $resourceRegion = null,
        public readonly ?string $resourceOwner = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof IpamPoolSourceResourceType ? $resourceType : IpamPoolSourceResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPoolSourceResourceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_ID = $m[0];
        self::$SCHEMA_RESOURCE_TYPE = $m[1];
        self::$SCHEMA_RESOURCE_REGION = $m[2];
        self::$SCHEMA_RESOURCE_OWNER = $m[3];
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
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 0);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 1);
        }
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 2);
        }
        if (isset($this->resourceOwner)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER, $this->resourceOwner, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceId,
            1 => $this->resourceType,
            2 => $this->resourceRegion,
            3 => $this->resourceOwner,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceId,
            $this->resourceType,
            $this->resourceRegion,
            $this->resourceOwner
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
