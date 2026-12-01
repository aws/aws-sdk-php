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
 * Information about the instance topology.
 */
final class InstanceTopology implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceTopology';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_NETWORK_NODES;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_ZONE_ID;
    private static Schema $SCHEMA_CAPACITY_BLOCK_ID;

    /**
     * @param ?string $instanceId The instance ID.
     * @param ?string $instanceType The instance type.
     * @param ?string $groupName The name of the placement group that the instance is in.
     * @param list<string>|null $networkNodes
     * @param ?string $availabilityZone The name of the Availability Zone or Local Zone that the instance is in.
     * @param ?string $zoneId The ID of the Availability Zone or Local Zone that the instance is in.
     * @param ?string $capacityBlockId The ID of the Capacity Block. This parameter is only supported for UltraServer
     *        instances and identifies instances within the UltraServer domain.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $groupName = null,
        public readonly ?array $networkNodes = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $zoneId = null,
        public readonly ?string $capacityBlockId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceTopology();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_GROUP_NAME = $m[2];
        self::$SCHEMA_NETWORK_NODES = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[4];
        self::$SCHEMA_ZONE_ID = $m[5];
        self::$SCHEMA_CAPACITY_BLOCK_ID = $m[6];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 1);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 2);
        }
        if (isset($this->networkNodes)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_NODES, $this->networkNodes, 3);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 4);
        }
        if (isset($this->zoneId)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_ID, $this->zoneId, 5);
        }
        if (isset($this->capacityBlockId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_ID, $this->capacityBlockId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->instanceType,
            2 => $this->groupName,
            3 => $this->networkNodes,
            4 => $this->availabilityZone,
            5 => $this->zoneId,
            6 => $this->capacityBlockId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->instanceType,
            $this->groupName,
            $this->networkNodes,
            $this->availabilityZone,
            $this->zoneId,
            $this->capacityBlockId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
