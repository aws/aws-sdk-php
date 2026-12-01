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
 * Information about a Capacity Reservation in a Capacity Reservation Fleet.
 */
final class FleetCapacityReservation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetCapacityReservation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_PLATFORM;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_TOTAL_INSTANCE_COUNT;
    private static Schema $SCHEMA_FULFILLED_CAPACITY;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_WEIGHT;
    private static Schema $SCHEMA_PRIORITY;

    public readonly ?InstanceType $instanceType;
    public readonly ?CapacityReservationInstancePlatform $instancePlatform;

    /**
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which the Capacity Reservation reserves
     *        capacity.
     * @param ?InstanceType $instanceType The instance type for which the Capacity Reservation reserves capacity.
     * @param ?CapacityReservationInstancePlatform $instancePlatform The type of operating system for which the Capacity
     *        Reservation reserves capacity.
     * @param ?string $availabilityZone The Availability Zone in which the Capacity Reservation reserves capacity.
     * @param ?int $totalInstanceCount The total number of instances for which the Capacity Reservation reserves capacity.
     * @param ?float $fulfilledCapacity The number of capacity units fulfilled by the Capacity Reservation. For more
     *        information, see Total target capacity in the Amazon EC2 User Guide.
     * @param ?bool $ebsOptimized Indicates whether the Capacity Reservation reserves capacity for EBS-optimized instance
     *        types.
     * @param ?float $createDate The date and time at which the Capacity Reservation was created.
     * @param ?float $weight The weight of the instance type in the Capacity Reservation Fleet. For more information, see
     *        Instance type weight in the Amazon EC2 User Guide.
     * @param ?int $priority The priority of the instance type in the Capacity Reservation Fleet. For more information, see
     *        Instance type priority in the Amazon EC2 User Guide.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?string $availabilityZoneId = null,
        InstanceType|string|null $instanceType = null,
        CapacityReservationInstancePlatform|string|null $instancePlatform = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?int $totalInstanceCount = null,
        public readonly ?float $fulfilledCapacity = null,
        public readonly ?bool $ebsOptimized = null,
        public readonly ?float $createDate = null,
        public readonly ?float $weight = null,
        public readonly ?int $priority = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->instancePlatform = $instancePlatform === null || $instancePlatform instanceof CapacityReservationInstancePlatform ? $instancePlatform : CapacityReservationInstancePlatform::fromValue($instancePlatform);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetCapacityReservation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_INSTANCE_TYPE = $m[2];
        self::$SCHEMA_INSTANCE_PLATFORM = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[4];
        self::$SCHEMA_TOTAL_INSTANCE_COUNT = $m[5];
        self::$SCHEMA_FULFILLED_CAPACITY = $m[6];
        self::$SCHEMA_EBS_OPTIMIZED = $m[7];
        self::$SCHEMA_CREATE_DATE = $m[8];
        self::$SCHEMA_WEIGHT = $m[9];
        self::$SCHEMA_PRIORITY = $m[10];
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
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 1);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 2);
        }
        if (isset($this->instancePlatform)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PLATFORM, $this->instancePlatform->value, 3);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 4);
        }
        if (isset($this->totalInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_INSTANCE_COUNT, $this->totalInstanceCount, 5);
        }
        if (isset($this->fulfilledCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_FULFILLED_CAPACITY, $this->fulfilledCapacity, 6);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 7);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 8);
        }
        if (isset($this->weight)) {
            $serializer->serializeFloat(self::$SCHEMA_WEIGHT, $this->weight, 9);
        }
        if (isset($this->priority)) {
            $serializer->serializeInteger(self::$SCHEMA_PRIORITY, $this->priority, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->availabilityZoneId,
            2 => $this->instanceType,
            3 => $this->instancePlatform,
            4 => $this->availabilityZone,
            5 => $this->totalInstanceCount,
            6 => $this->fulfilledCapacity,
            7 => $this->ebsOptimized,
            8 => $this->createDate,
            9 => $this->weight,
            10 => $this->priority,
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
            $this->availabilityZoneId,
            $this->instanceType,
            $this->instancePlatform,
            $this->availabilityZone,
            $this->totalInstanceCount,
            $this->fulfilledCapacity,
            $this->ebsOptimized,
            $this->createDate,
            $this->weight,
            $this->priority
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
