<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityReservationState;
use Aws\Services\Ec2\Shape\InterruptibleCapacityAllocation;
use Aws\Services\Ec2\Shape\InterruptionInfo;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetCapacityReservationUsageResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetCapacityReservationUsageResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_TOTAL_INSTANCE_COUNT;
    private static Schema $SCHEMA_AVAILABLE_INSTANCE_COUNT;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_INSTANCE_USAGES;
    private static Schema $SCHEMA_INTERRUPTIBLE;
    private static Schema $SCHEMA_INTERRUPTIBLE_CAPACITY_ALLOCATION;
    private static Schema $SCHEMA_INTERRUPTION_INFO;

    public readonly ?CapacityReservationState $state;

    /**
     * @param ?string $nextToken The token to use to retrieve the next page of results. This value is null when there are no
     *        more results to return.
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?string $instanceType The type of instance for which the Capacity Reservation reserves capacity.
     * @param ?int $totalInstanceCount The number of instances for which the Capacity Reservation reserves capacity.
     * @param ?int $availableInstanceCount The remaining capacity. Indicates the number of instances that can be launched in
     *        the Capacity Reservation.
     * @param ?CapacityReservationState $state The current state of the Capacity Reservation. A Capacity Reservation can be
     *        in one of the following states: active - The capacity is available for use. expired - The Capacity Reservation
     *        expired automatically at the date and time specified in your reservation request. The reserved capacity is no
     * longer
     *        available for your use. cancelled - The Capacity Reservation was canceled. The reserved capacity is no longer
     *        available for your use. pending - The Capacity Reservation request was successful but the capacity
     * provisioning is
     *        still pending. failed - The Capacity Reservation request has failed. A request can fail due to request
     * parameters
     *        that are not valid, capacity constraints, or instance limit constraints. You can view a failed request for 60
     *        minutes. scheduled - (Future-dated Capacity Reservations) The future-dated Capacity Reservation request was
     * approved
     *        and the Capacity Reservation is scheduled for delivery on the requested start date. payment-pending -
     * (Capacity
     *        Blocks) The upfront payment has not been processed yet. payment-failed - (Capacity Blocks) The upfront payment
     * was
     *        not processed in the 12-hour time frame. Your Capacity Block was released. assessing - (Future-dated Capacity
     *        Reservations) Amazon EC2 is assessing your request for a future-dated Capacity Reservation. delayed -
     * (Future-dated
     *        Capacity Reservations) Amazon EC2 encountered a delay in provisioning the requested future-dated Capacity
     *        Reservation. Amazon EC2 is unable to deliver the requested capacity by the requested start date and time.
     * unsupported
     *        - (Future-dated Capacity Reservations) Amazon EC2 can't support the future-dated Capacity Reservation request
     * due to
     *        capacity constraints. You can view unsupported requests for 30 days. The Capacity Reservation will not be
     * delivered.
     *        cancelling - (Future-dated Capacity Reservations) The Capacity Reservation is being cancelled. Capacity has
     * been
     *        released but charges continue for the commitment wind-down period. The reservation transitions to cancelled
     * when the
     *        wind-down completes.
     * @param list<\Aws\Services\Ec2\Shape\InstanceUsage>|null $instanceUsages
     * @param ?bool $interruptible Indicates whether the Capacity Reservation is interruptible, meaning instances may be
     *        terminated when the owner reclaims capacity.
     * @param ?InterruptibleCapacityAllocation $interruptibleCapacityAllocation Information about the capacity allocated to
     *        the interruptible Capacity Reservation, including instance counts and allocation status.
     * @param ?InterruptionInfo $interruptionInfo Details about the interruption configuration and source reservation for
     *        interruptible Capacity Reservations.
     */
    public function __construct(
        public readonly ?string $nextToken = null,
        public readonly ?string $capacityReservationId = null,
        public readonly ?string $instanceType = null,
        public readonly ?int $totalInstanceCount = null,
        public readonly ?int $availableInstanceCount = null,
        CapacityReservationState|string|null $state = null,
        public readonly ?array $instanceUsages = null,
        public readonly ?bool $interruptible = null,
        public readonly ?InterruptibleCapacityAllocation $interruptibleCapacityAllocation = null,
        public readonly ?InterruptionInfo $interruptionInfo = null
    ) {
        $this->state = $state === null || $state instanceof CapacityReservationState ? $state : CapacityReservationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCapacityReservationUsageResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEXT_TOKEN = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[1];
        self::$SCHEMA_INSTANCE_TYPE = $m[2];
        self::$SCHEMA_TOTAL_INSTANCE_COUNT = $m[3];
        self::$SCHEMA_AVAILABLE_INSTANCE_COUNT = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_INSTANCE_USAGES = $m[6];
        self::$SCHEMA_INTERRUPTIBLE = $m[7];
        self::$SCHEMA_INTERRUPTIBLE_CAPACITY_ALLOCATION = $m[8];
        self::$SCHEMA_INTERRUPTION_INFO = $m[9];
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
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 0);
        }
        if (isset($this->capacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_ID, $this->capacityReservationId, 1);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 2);
        }
        if (isset($this->totalInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_INSTANCE_COUNT, $this->totalInstanceCount, 3);
        }
        if (isset($this->availableInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_AVAILABLE_INSTANCE_COUNT, $this->availableInstanceCount, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 5);
        }
        if (isset($this->instanceUsages)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_USAGES, $this->instanceUsages, 6);
        }
        if (isset($this->interruptible)) {
            $serializer->serializeBoolean(self::$SCHEMA_INTERRUPTIBLE, $this->interruptible, 7);
        }
        if (isset($this->interruptibleCapacityAllocation)) {
            $serializer->serializeStruct(self::$SCHEMA_INTERRUPTIBLE_CAPACITY_ALLOCATION, $this->interruptibleCapacityAllocation, 8);
        }
        if (isset($this->interruptionInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_INTERRUPTION_INFO, $this->interruptionInfo, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->nextToken,
            1 => $this->capacityReservationId,
            2 => $this->instanceType,
            3 => $this->totalInstanceCount,
            4 => $this->availableInstanceCount,
            5 => $this->state,
            6 => $this->instanceUsages,
            7 => $this->interruptible,
            8 => $this->interruptibleCapacityAllocation,
            9 => $this->interruptionInfo,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->nextToken,
            $this->capacityReservationId,
            $this->instanceType,
            $this->totalInstanceCount,
            $this->availableInstanceCount,
            $this->state,
            $this->instanceUsages,
            $this->interruptible,
            $this->interruptibleCapacityAllocation,
            $this->interruptionInfo
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
