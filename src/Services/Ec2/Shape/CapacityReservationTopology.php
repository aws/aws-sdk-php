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
 * Information about the Capacity Reservation topology.
 */
final class CapacityReservationTopology implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationTopology';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_CAPACITY_BLOCK_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_NETWORK_NODES;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;

    /**
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?string $capacityBlockId The ID of the Capacity Block. This parameter is only supported for UltraServer
     *        instances and identifies instances within the UltraServer domain.
     * @param ?string $state The current state of the Capacity Reservation. For the list of possible states, see
     *        DescribeCapacityReservations.
     * @param ?string $instanceType The instance type.
     * @param ?string $groupName The name of the placement group that the Capacity Reservation is in.
     * @param list<string>|null $networkNodes
     * @param ?string $availabilityZoneId The ID of the Availability Zone or Local Zone that the Capacity Reservation is in.
     * @param ?string $availabilityZone The name of the Availability Zone or Local Zone that the Capacity Reservation is in.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?string $capacityBlockId = null,
        public readonly ?string $state = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $groupName = null,
        public readonly ?array $networkNodes = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $availabilityZone = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationTopology();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_CAPACITY_BLOCK_ID = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_INSTANCE_TYPE = $m[3];
        self::$SCHEMA_GROUP_NAME = $m[4];
        self::$SCHEMA_NETWORK_NODES = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[6];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[7];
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
        if (isset($this->capacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_ID, $this->capacityReservationId, 0);
        }
        if (isset($this->capacityBlockId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_ID, $this->capacityBlockId, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 2);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 3);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 4);
        }
        if (isset($this->networkNodes)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_NODES, $this->networkNodes, 5);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 6);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->capacityBlockId,
            2 => $this->state,
            3 => $this->instanceType,
            4 => $this->groupName,
            5 => $this->networkNodes,
            6 => $this->availabilityZoneId,
            7 => $this->availabilityZone,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityReservationId,
            $this->capacityBlockId,
            $this->state,
            $this->instanceType,
            $this->groupName,
            $this->networkNodes,
            $this->availabilityZoneId,
            $this->availabilityZone
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
