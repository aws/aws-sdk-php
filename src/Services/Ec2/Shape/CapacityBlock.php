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
 * Reserve powerful GPU instances on a future date to support your short duration machine learning (ML) workloads.
 * Instances that run inside a Capacity Block are automatically placed close together inside Amazon EC2 UltraClusters,
 * for low-latency, petabit-scale, non-blocking networking. You can also reserve Amazon EC2 UltraServers. UltraServers
 * connect multiple EC2 instances using a low-latency, high-bandwidth accelerator interconnect (NeuronLink). They are
 * built to tackle very large-scale AI/ML workloads that require significant processing power. For more information, see
 * Amazon EC2 UltraServers.
 */
final class CapacityBlock implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityBlock';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_BLOCK_ID;
    private static Schema $SCHEMA_ULTRASERVER_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_IDS;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?CapacityBlockResourceState $state;

    /**
     * @param ?string $capacityBlockId The ID of the Capacity Block.
     * @param ?string $ultraserverType The EC2 UltraServer type of the Capacity Block.
     * @param ?string $availabilityZone The Availability Zone of the Capacity Block.
     * @param ?string $availabilityZoneId The Availability Zone ID of the Capacity Block.
     * @param list<string>|null $capacityReservationIds
     * @param ?float $startDate The date and time at which the Capacity Block was started.
     * @param ?float $endDate The date and time at which the Capacity Block expires. When a Capacity Block expires, all
     *        instances in the Capacity Block are terminated.
     * @param ?float $createDate The date and time at which the Capacity Block was created.
     * @param ?CapacityBlockResourceState $state The state of the Capacity Block.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $capacityBlockId = null,
        public readonly ?string $ultraserverType = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?array $capacityReservationIds = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        public readonly ?float $createDate = null,
        CapacityBlockResourceState|string|null $state = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof CapacityBlockResourceState ? $state : CapacityBlockResourceState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityBlock();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_BLOCK_ID = $m[0];
        self::$SCHEMA_ULTRASERVER_TYPE = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[3];
        self::$SCHEMA_CAPACITY_RESERVATION_IDS = $m[4];
        self::$SCHEMA_START_DATE = $m[5];
        self::$SCHEMA_END_DATE = $m[6];
        self::$SCHEMA_CREATE_DATE = $m[7];
        self::$SCHEMA_STATE = $m[8];
        self::$SCHEMA_TAGS = $m[9];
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
        if (isset($this->capacityBlockId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_ID, $this->capacityBlockId, 0);
        }
        if (isset($this->ultraserverType)) {
            $serializer->serializeString(self::$SCHEMA_ULTRASERVER_TYPE, $this->ultraserverType, 1);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 2);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 3);
        }
        if (isset($this->capacityReservationIds)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_RESERVATION_IDS, $this->capacityReservationIds, 4);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 5);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 6);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 7);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 8);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityBlockId,
            1 => $this->ultraserverType,
            2 => $this->availabilityZone,
            3 => $this->availabilityZoneId,
            4 => $this->capacityReservationIds,
            5 => $this->startDate,
            6 => $this->endDate,
            7 => $this->createDate,
            8 => $this->state,
            9 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityBlockId,
            $this->ultraserverType,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->capacityReservationIds,
            $this->startDate,
            $this->endDate,
            $this->createDate,
            $this->state,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
