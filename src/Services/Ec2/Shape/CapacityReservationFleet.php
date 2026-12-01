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
 * Information about a Capacity Reservation Fleet.
 */
final class CapacityReservationFleet implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationFleet';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_FLEET_ID;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_FLEET_ARN;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TOTAL_TARGET_CAPACITY;
    private static Schema $SCHEMA_TOTAL_FULFILLED_CAPACITY;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_INSTANCE_MATCH_CRITERIA;
    private static Schema $SCHEMA_ALLOCATION_STRATEGY;
    private static Schema $SCHEMA_INSTANCE_TYPE_SPECIFICATIONS;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_TAGS;

    public readonly ?CapacityReservationFleetState $state;
    public readonly ?FleetCapacityReservationTenancy $tenancy;
    public readonly ?FleetInstanceMatchCriteria $instanceMatchCriteria;

    /**
     * @param ?string $capacityReservationFleetId The ID of the Capacity Reservation Fleet.
     * @param ?string $capacityReservationFleetArn The ARN of the Capacity Reservation Fleet.
     * @param ?CapacityReservationFleetState $state The state of the Capacity Reservation Fleet. Possible states include:
     *        submitted - The Capacity Reservation Fleet request has been submitted and Amazon Elastic Compute Cloud is
     * preparing
     *        to create the Capacity Reservations. modifying - The Capacity Reservation Fleet is being modified. The Fleet
     * remains
     *        in this state until the modification is complete. active - The Capacity Reservation Fleet has fulfilled its
     * total
     *        target capacity and it is attempting to maintain this capacity. The Fleet remains in this state until it is
     * modified
     *        or deleted. partially_fulfilled - The Capacity Reservation Fleet has partially fulfilled its total target
     * capacity.
     *        There is insufficient Amazon EC2 to fulfill the total target capacity. The Fleet is attempting to
     * asynchronously
     *        fulfill its total target capacity. expiring - The Capacity Reservation Fleet has reach its end date and it is
     * in the
     *        process of expiring. One or more of its Capacity reservations might still be active. expired - The Capacity
     *        Reservation Fleet has reach its end date. The Fleet and its Capacity Reservations are expired. The Fleet can't
     * create
     *        new Capacity Reservations. cancelling - The Capacity Reservation Fleet is in the process of being cancelled.
     * One or
     *        more of its Capacity reservations might still be active. cancelled - The Capacity Reservation Fleet has been
     * manually
     *        cancelled. The Fleet and its Capacity Reservations are cancelled and the Fleet can't create new Capacity
     *        Reservations. failed - The Capacity Reservation Fleet failed to reserve capacity for the specified instance
     * types.
     * @param ?int $totalTargetCapacity The total number of capacity units for which the Capacity Reservation Fleet reserves
     *        capacity. For more information, see Total target capacity in the Amazon EC2 User Guide.
     * @param ?float $totalFulfilledCapacity The capacity units that have been fulfilled.
     * @param ?FleetCapacityReservationTenancy $tenancy The tenancy of the Capacity Reservation Fleet. Tenancies include:
     *        default - The Capacity Reservation Fleet is created on hardware that is shared with other Amazon Web Services
     *        accounts. dedicated - The Capacity Reservation Fleet is created on single-tenant hardware that is dedicated to
     * a
     *        single Amazon Web Services account.
     * @param ?float $endDate The date and time at which the Capacity Reservation Fleet expires.
     * @param ?float $createTime The date and time at which the Capacity Reservation Fleet was created.
     * @param ?FleetInstanceMatchCriteria $instanceMatchCriteria Indicates the type of instance launches that the Capacity
     *        Reservation Fleet accepts. All Capacity Reservations in the Fleet inherit this instance matching criteria.
     * Currently,
     *        Capacity Reservation Fleets support open instance matching criteria only. This means that instances that have
     *        matching attributes (instance type, platform, and Availability Zone) run in the Capacity Reservations
     * automatically.
     *        Instances do not need to explicitly target a Capacity Reservation Fleet to use its reserved capacity.
     * @param ?string $allocationStrategy The strategy used by the Capacity Reservation Fleet to determine which of the
     *        specified instance types to use. For more information, see For more information, see Allocation strategy in
     * the
     *        Amazon EC2 User Guide.
     * @param list<\Aws\Services\Ec2\Shape\FleetCapacityReservation>|null $instanceTypeSpecifications
     * @param ?InstanceRequirementsRequest $instanceRequirements Reserved for internal use.
     * @param ?string $availabilityZone Reserved for internal use.
     * @param ?string $availabilityZoneId Reserved for internal use.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $capacityReservationFleetId = null,
        public readonly ?string $capacityReservationFleetArn = null,
        CapacityReservationFleetState|string|null $state = null,
        public readonly ?int $totalTargetCapacity = null,
        public readonly ?float $totalFulfilledCapacity = null,
        FleetCapacityReservationTenancy|string|null $tenancy = null,
        public readonly ?float $endDate = null,
        public readonly ?float $createTime = null,
        FleetInstanceMatchCriteria|string|null $instanceMatchCriteria = null,
        public readonly ?string $allocationStrategy = null,
        public readonly ?array $instanceTypeSpecifications = null,
        public readonly ?InstanceRequirementsRequest $instanceRequirements = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof CapacityReservationFleetState ? $state : CapacityReservationFleetState::fromValue($state);
        $this->tenancy = $tenancy === null || $tenancy instanceof FleetCapacityReservationTenancy ? $tenancy : FleetCapacityReservationTenancy::fromValue($tenancy);
        $this->instanceMatchCriteria = $instanceMatchCriteria === null || $instanceMatchCriteria instanceof FleetInstanceMatchCriteria ? $instanceMatchCriteria : FleetInstanceMatchCriteria::fromValue($instanceMatchCriteria);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationFleet();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ID = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ARN = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_TOTAL_TARGET_CAPACITY = $m[3];
        self::$SCHEMA_TOTAL_FULFILLED_CAPACITY = $m[4];
        self::$SCHEMA_TENANCY = $m[5];
        self::$SCHEMA_END_DATE = $m[6];
        self::$SCHEMA_CREATE_TIME = $m[7];
        self::$SCHEMA_INSTANCE_MATCH_CRITERIA = $m[8];
        self::$SCHEMA_ALLOCATION_STRATEGY = $m[9];
        self::$SCHEMA_INSTANCE_TYPE_SPECIFICATIONS = $m[10];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[11];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[12];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[13];
        self::$SCHEMA_TAGS = $m[14];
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
        if (isset($this->capacityReservationFleetId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ID, $this->capacityReservationFleetId, 0);
        }
        if (isset($this->capacityReservationFleetArn)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ARN, $this->capacityReservationFleetArn, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->totalTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_TARGET_CAPACITY, $this->totalTargetCapacity, 3);
        }
        if (isset($this->totalFulfilledCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_TOTAL_FULFILLED_CAPACITY, $this->totalFulfilledCapacity, 4);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 5);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 6);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 7);
        }
        if (isset($this->instanceMatchCriteria)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_MATCH_CRITERIA, $this->instanceMatchCriteria->value, 8);
        }
        if (isset($this->allocationStrategy)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_STRATEGY, $this->allocationStrategy, 9);
        }
        if (isset($this->instanceTypeSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_TYPE_SPECIFICATIONS, $this->instanceTypeSpecifications, 10);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 11);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 12);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 13);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationFleetId,
            1 => $this->capacityReservationFleetArn,
            2 => $this->state,
            3 => $this->totalTargetCapacity,
            4 => $this->totalFulfilledCapacity,
            5 => $this->tenancy,
            6 => $this->endDate,
            7 => $this->createTime,
            8 => $this->instanceMatchCriteria,
            9 => $this->allocationStrategy,
            10 => $this->instanceTypeSpecifications,
            11 => $this->instanceRequirements,
            12 => $this->availabilityZone,
            13 => $this->availabilityZoneId,
            14 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityReservationFleetId,
            $this->capacityReservationFleetArn,
            $this->state,
            $this->totalTargetCapacity,
            $this->totalFulfilledCapacity,
            $this->tenancy,
            $this->endDate,
            $this->createTime,
            $this->instanceMatchCriteria,
            $this->allocationStrategy,
            $this->instanceTypeSpecifications,
            $this->instanceRequirements,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
