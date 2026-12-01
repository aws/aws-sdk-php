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
 * Information about an instance type to use in a Capacity Reservation Fleet.
 */
final class ReservationFleetInstanceSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservationFleetInstanceSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_PLATFORM;
    private static Schema $SCHEMA_WEIGHT;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_PRIORITY;

    public readonly ?InstanceType $instanceType;
    public readonly ?CapacityReservationInstancePlatform $instancePlatform;

    /**
     * @param ?InstanceType $instanceType The instance type for which the Capacity Reservation Fleet reserves capacity.
     * @param ?CapacityReservationInstancePlatform $instancePlatform The type of operating system for which the Capacity
     *        Reservation Fleet reserves capacity.
     * @param ?float $weight The number of capacity units provided by the specified instance type. This value, together with
     *        the total target capacity that you specify for the Fleet determine the number of instances for which the Fleet
     *        reserves capacity. Both values are based on units that make sense for your workload. For more information, see
     * Total
     *        target capacity in the Amazon EC2 User Guide.
     * @param ?string $availabilityZone The Availability Zone in which the Capacity Reservation Fleet reserves the capacity.
     *        A Capacity Reservation Fleet can't span Availability Zones. All instance type specifications that you specify
     * for the
     *        Fleet must use the same Availability Zone.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which the Capacity Reservation Fleet reserves
     *        the capacity. A Capacity Reservation Fleet can't span Availability Zones. All instance type specifications
     * that you
     *        specify for the Fleet must use the same Availability Zone.
     * @param ?bool $ebsOptimized Indicates whether the Capacity Reservation Fleet supports EBS-optimized instances types.
     *        This optimization provides dedicated throughput to Amazon EBS and an optimized configuration stack to provide
     * optimal
     *        I/O performance. This optimization isn't available with all instance types. Additional usage charges apply
     * when using
     *        EBS-optimized instance types.
     * @param ?int $priority The priority to assign to the instance type. This value is used to determine which of the
     *        instance types specified for the Fleet should be prioritized for use. A lower value indicates a high priority.
     * For
     *        more information, see Instance type priority in the Amazon EC2 User Guide.
     */
    public function __construct(
        InstanceType|string|null $instanceType = null,
        CapacityReservationInstancePlatform|string|null $instancePlatform = null,
        public readonly ?float $weight = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?bool $ebsOptimized = null,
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
        $s = Schemas::reservationFleetInstanceSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TYPE = $m[0];
        self::$SCHEMA_INSTANCE_PLATFORM = $m[1];
        self::$SCHEMA_WEIGHT = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[4];
        self::$SCHEMA_EBS_OPTIMIZED = $m[5];
        self::$SCHEMA_PRIORITY = $m[6];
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
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 0);
        }
        if (isset($this->instancePlatform)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PLATFORM, $this->instancePlatform->value, 1);
        }
        if (isset($this->weight)) {
            $serializer->serializeFloat(self::$SCHEMA_WEIGHT, $this->weight, 2);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 3);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 4);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 5);
        }
        if (isset($this->priority)) {
            $serializer->serializeInteger(self::$SCHEMA_PRIORITY, $this->priority, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceType,
            1 => $this->instancePlatform,
            2 => $this->weight,
            3 => $this->availabilityZone,
            4 => $this->availabilityZoneId,
            5 => $this->ebsOptimized,
            6 => $this->priority,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceType,
            $this->instancePlatform,
            $this->weight,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->ebsOptimized,
            $this->priority
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
