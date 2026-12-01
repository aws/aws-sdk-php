<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityReservationFleetState;
use Aws\Services\Ec2\Shape\FleetCapacityReservationTenancy;
use Aws\Services\Ec2\Shape\FleetInstanceMatchCriteria;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateCapacityReservationFleetResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateCapacityReservationFleetResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_FLEET_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TOTAL_TARGET_CAPACITY;
    private static Schema $SCHEMA_TOTAL_FULFILLED_CAPACITY;
    private static Schema $SCHEMA_INSTANCE_MATCH_CRITERIA;
    private static Schema $SCHEMA_ALLOCATION_STRATEGY;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_FLEET_CAPACITY_RESERVATIONS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?CapacityReservationFleetState $state;
    public readonly ?FleetInstanceMatchCriteria $instanceMatchCriteria;
    public readonly ?FleetCapacityReservationTenancy $tenancy;

    /**
     * @param ?string $capacityReservationFleetId The ID of the Capacity Reservation Fleet.
     * @param ?CapacityReservationFleetState $state The status of the Capacity Reservation Fleet.
     * @param ?int $totalTargetCapacity The total number of capacity units for which the Capacity Reservation Fleet reserves
     *        capacity.
     * @param ?float $totalFulfilledCapacity The requested capacity units that have been successfully reserved.
     * @param ?FleetInstanceMatchCriteria $instanceMatchCriteria The instance matching criteria for the Capacity Reservation
     *        Fleet.
     * @param ?string $allocationStrategy The allocation strategy used by the Capacity Reservation Fleet.
     * @param ?float $createTime The date and time at which the Capacity Reservation Fleet was created.
     * @param ?float $endDate The date and time at which the Capacity Reservation Fleet expires.
     * @param ?FleetCapacityReservationTenancy $tenancy Indicates the tenancy of Capacity Reservation Fleet.
     * @param list<\Aws\Services\Ec2\Shape\FleetCapacityReservation>|null $fleetCapacityReservations
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $capacityReservationFleetId = null,
        CapacityReservationFleetState|string|null $state = null,
        public readonly ?int $totalTargetCapacity = null,
        public readonly ?float $totalFulfilledCapacity = null,
        FleetInstanceMatchCriteria|string|null $instanceMatchCriteria = null,
        public readonly ?string $allocationStrategy = null,
        public readonly ?float $createTime = null,
        public readonly ?float $endDate = null,
        FleetCapacityReservationTenancy|string|null $tenancy = null,
        public readonly ?array $fleetCapacityReservations = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof CapacityReservationFleetState ? $state : CapacityReservationFleetState::fromValue($state);
        $this->instanceMatchCriteria = $instanceMatchCriteria === null || $instanceMatchCriteria instanceof FleetInstanceMatchCriteria ? $instanceMatchCriteria : FleetInstanceMatchCriteria::fromValue($instanceMatchCriteria);
        $this->tenancy = $tenancy === null || $tenancy instanceof FleetCapacityReservationTenancy ? $tenancy : FleetCapacityReservationTenancy::fromValue($tenancy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createCapacityReservationFleetResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ID = $m[0];
        self::$SCHEMA_STATE = $m[1];
        self::$SCHEMA_TOTAL_TARGET_CAPACITY = $m[2];
        self::$SCHEMA_TOTAL_FULFILLED_CAPACITY = $m[3];
        self::$SCHEMA_INSTANCE_MATCH_CRITERIA = $m[4];
        self::$SCHEMA_ALLOCATION_STRATEGY = $m[5];
        self::$SCHEMA_CREATE_TIME = $m[6];
        self::$SCHEMA_END_DATE = $m[7];
        self::$SCHEMA_TENANCY = $m[8];
        self::$SCHEMA_FLEET_CAPACITY_RESERVATIONS = $m[9];
        self::$SCHEMA_TAGS = $m[10];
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
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 1);
        }
        if (isset($this->totalTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_TARGET_CAPACITY, $this->totalTargetCapacity, 2);
        }
        if (isset($this->totalFulfilledCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_TOTAL_FULFILLED_CAPACITY, $this->totalFulfilledCapacity, 3);
        }
        if (isset($this->instanceMatchCriteria)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_MATCH_CRITERIA, $this->instanceMatchCriteria->value, 4);
        }
        if (isset($this->allocationStrategy)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_STRATEGY, $this->allocationStrategy, 5);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 6);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 7);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 8);
        }
        if (isset($this->fleetCapacityReservations)) {
            $serializer->serializeList(self::$SCHEMA_FLEET_CAPACITY_RESERVATIONS, $this->fleetCapacityReservations, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationFleetId,
            1 => $this->state,
            2 => $this->totalTargetCapacity,
            3 => $this->totalFulfilledCapacity,
            4 => $this->instanceMatchCriteria,
            5 => $this->allocationStrategy,
            6 => $this->createTime,
            7 => $this->endDate,
            8 => $this->tenancy,
            9 => $this->fleetCapacityReservations,
            10 => $this->tags,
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
            $this->state,
            $this->totalTargetCapacity,
            $this->totalFulfilledCapacity,
            $this->instanceMatchCriteria,
            $this->allocationStrategy,
            $this->createTime,
            $this->endDate,
            $this->tenancy,
            $this->fleetCapacityReservations,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
