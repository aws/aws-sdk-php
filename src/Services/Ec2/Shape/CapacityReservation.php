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
 * Describes a Capacity Reservation.
 */
final class CapacityReservation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ARN;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_PLATFORM;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_TOTAL_INSTANCE_COUNT;
    private static Schema $SCHEMA_AVAILABLE_INSTANCE_COUNT;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_EPHEMERAL_STORAGE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_END_DATE_TYPE;
    private static Schema $SCHEMA_INSTANCE_MATCH_CRITERIA;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_FLEET_ID;
    private static Schema $SCHEMA_PLACEMENT_GROUP_ARN;
    private static Schema $SCHEMA_CAPACITY_ALLOCATIONS;
    private static Schema $SCHEMA_RESERVATION_TYPE;
    private static Schema $SCHEMA_UNUSED_RESERVATION_BILLING_OWNER_ID;
    private static Schema $SCHEMA_COMMITMENT_INFO;
    private static Schema $SCHEMA_DELIVERY_PREFERENCE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_ID;
    private static Schema $SCHEMA_INTERRUPTIBLE;
    private static Schema $SCHEMA_INTERRUPTIBLE_CAPACITY_ALLOCATION;
    private static Schema $SCHEMA_INTERRUPTION_INFO;
    private static Schema $SCHEMA_ADJUSTMENT_STATUS;
    private static Schema $SCHEMA_ADJUSTMENT_DETAILS;
    private static Schema $SCHEMA_ORIGINAL_START_DATE;
    private static Schema $SCHEMA_ZERO_SIZE_PREFERENCE;
    private static Schema $SCHEMA_LAUNCH_STATUS;

    public readonly ?CapacityReservationInstancePlatform $instancePlatform;
    public readonly ?CapacityReservationTenancy $tenancy;
    public readonly ?CapacityReservationState $state;
    public readonly ?EndDateType $endDateType;
    public readonly ?InstanceMatchCriteria $instanceMatchCriteria;
    public readonly ?CapacityReservationType $reservationType;
    public readonly ?CapacityReservationDeliveryPreference $deliveryPreference;
    public readonly ?CapacityReservationAdjustmentStatus $adjustmentStatus;
    public readonly ?ZeroSizePreference $zeroSizePreference;
    public readonly ?CapacityReservationLaunchStatus $launchStatus;

    /**
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the Capacity Reservation.
     * @param ?string $capacityReservationArn The Amazon Resource Name (ARN) of the Capacity Reservation.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which the capacity is reserved.
     * @param ?string $instanceType The type of instance for which the Capacity Reservation reserves capacity.
     * @param ?CapacityReservationInstancePlatform $instancePlatform The type of operating system for which the Capacity
     *        Reservation reserves capacity.
     * @param ?string $availabilityZone The Availability Zone in which the capacity is reserved.
     * @param ?CapacityReservationTenancy $tenancy Indicates the tenancy of the Capacity Reservation. A Capacity Reservation
     *        can have one of the following tenancy settings: default - The Capacity Reservation is created on hardware that
     * is
     *        shared with other Amazon Web Services accounts. dedicated - The Capacity Reservation is created on
     * single-tenant
     *        hardware that is dedicated to a single Amazon Web Services account.
     * @param ?int $totalInstanceCount The total number of instances for which the Capacity Reservation reserves capacity.
     * @param ?int $availableInstanceCount The remaining capacity. Indicates the number of instances that can be launched in
     *        the Capacity Reservation.
     * @param ?bool $ebsOptimized Indicates whether the Capacity Reservation supports EBS-optimized instances. This
     *        optimization provides dedicated throughput to Amazon EBS and an optimized configuration stack to provide
     * optimal I/O
     *        performance. This optimization isn't available with all instance types. Additional usage charges apply when
     * using an
     *        EBS- optimized instance.
     * @param ?bool $ephemeralStorage Deprecated.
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
     * @param ?float $startDate The date and time the Capacity Reservation was started.
     * @param ?float $endDate The date and time the Capacity Reservation expires. When a Capacity Reservation expires, the
     *        reserved capacity is released and you can no longer launch instances into it. The Capacity Reservation's state
     *        changes to expired when it reaches its end date and time.
     * @param ?EndDateType $endDateType Indicates the way in which the Capacity Reservation ends. A Capacity Reservation can
     *        have one of the following end types: unlimited - The Capacity Reservation remains active until you explicitly
     * cancel
     *        it. limited - The Capacity Reservation expires automatically at a specified date and time.
     * @param ?InstanceMatchCriteria $instanceMatchCriteria Indicates the type of instance launches that the Capacity
     *        Reservation accepts. The options include: open - The Capacity Reservation accepts all instances that have
     * matching
     *        attributes (instance type, platform, and Availability Zone). Instances that have matching attributes launch
     * into the
     *        Capacity Reservation automatically without specifying any additional parameters. targeted - The Capacity
     * Reservation
     *        only accepts instances that have matching attributes (instance type, platform, and Availability Zone), and
     * explicitly
     *        target the Capacity Reservation. This ensures that only permitted instances can use the reserved capacity.
     * @param ?float $createDate The date and time the Capacity Reservation was created.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost on which the Capacity Reservation was
     *        created.
     * @param ?string $capacityReservationFleetId The ID of the Capacity Reservation Fleet to which the Capacity Reservation
     *        belongs. Only valid for Capacity Reservations that were created by a Capacity Reservation Fleet.
     * @param ?string $placementGroupArn The Amazon Resource Name (ARN) of the cluster placement group in which the Capacity
     *        Reservation was created. For more information, see Capacity Reservations for cluster placement groups in the
     * Amazon
     *        EC2 User Guide.
     * @param list<\Aws\Services\Ec2\Shape\CapacityAllocation>|null $capacityAllocations
     * @param ?CapacityReservationType $reservationType The type of Capacity Reservation.
     * @param ?string $unusedReservationBillingOwnerId The ID of the Amazon Web Services account to which billing of the
     *        unused capacity of the Capacity Reservation is assigned.
     * @param ?CapacityReservationCommitmentInfo $commitmentInfo Information about your commitment for a future-dated
     *        Capacity Reservation.
     * @param ?CapacityReservationDeliveryPreference $deliveryPreference The delivery method for a future-dated Capacity
     *        Reservation. incremental indicates that the requested capacity is delivered in addition to any running
     * instances and
     *        reserved capacity that you have in your account at the requested date and time.
     * @param ?string $capacityBlockId The ID of the Capacity Block.
     * @param ?bool $interruptible Indicates whether this Capacity Reservation is interruptible, meaning instances may be
     *        terminated when the owner reclaims capacity.
     * @param ?InterruptibleCapacityAllocation $interruptibleCapacityAllocation Contains allocation details for
     *        interruptible reservations, including current allocated instances and target instance counts within the
     *        interruptibleCapacityAllocation object.
     * @param ?InterruptionInfo $interruptionInfo Information about the interruption configuration and association with the
     *        source reservation for interruptible Capacity Reservations.
     * @param ?CapacityReservationAdjustmentStatus $adjustmentStatus The status of the most recent modification to the
     *        Capacity Reservation. A Capacity Reservation can have one of the following adjustment statuses: requested -
     * The
     *        modification was requested and is being processed. applied - The modification was applied to the Capacity
     *        Reservation. rejected - The modification was not applied and the Capacity Reservation keeps its existing
     *        configuration. This field is not returned if the Capacity Reservation has never been modified.
     * @param ?CapacityReservationAdjustmentDetails $adjustmentDetails The configuration that the Capacity Reservation will
     *        have after the requested adjustment is applied.
     * @param ?float $originalStartDate The start date that you originally requested for the Capacity Reservation, in the
     *        ISO8601 format in the UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ). This value doesn't change when you push out
     * the start
     *        date.
     * @param ?ZeroSizePreference $zeroSizePreference The zero-size preference configured for the interruptible Capacity
     *        Reservation. A value of retain keeps the interruptible Capacity Reservation active at zero capacity when you
     * reduce
     *        its allocation to zero. A value of default cancels the interruptible Capacity Reservation when you reduce its
     *        allocation to zero.
     * @param ?CapacityReservationLaunchStatus $launchStatus Only supported for UltraServers. Indicates whether you can
     *        launch instances into the Capacity Reservation. A Capacity Reservation can have the following launch statuses:
     *        launchable - You can launch instances into the Capacity Reservation. unlaunchable - You can't launch instances
     * into
     *        the Capacity Reservation. For example, the Capacity Reservation is not active.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $capacityReservationArn = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $instanceType = null,
        CapacityReservationInstancePlatform|string|null $instancePlatform = null,
        public readonly ?string $availabilityZone = null,
        CapacityReservationTenancy|string|null $tenancy = null,
        public readonly ?int $totalInstanceCount = null,
        public readonly ?int $availableInstanceCount = null,
        public readonly ?bool $ebsOptimized = null,
        public readonly ?bool $ephemeralStorage = null,
        CapacityReservationState|string|null $state = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        EndDateType|string|null $endDateType = null,
        InstanceMatchCriteria|string|null $instanceMatchCriteria = null,
        public readonly ?float $createDate = null,
        public readonly ?array $tags = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $capacityReservationFleetId = null,
        public readonly ?string $placementGroupArn = null,
        public readonly ?array $capacityAllocations = null,
        CapacityReservationType|string|null $reservationType = null,
        public readonly ?string $unusedReservationBillingOwnerId = null,
        public readonly ?CapacityReservationCommitmentInfo $commitmentInfo = null,
        CapacityReservationDeliveryPreference|string|null $deliveryPreference = null,
        public readonly ?string $capacityBlockId = null,
        public readonly ?bool $interruptible = null,
        public readonly ?InterruptibleCapacityAllocation $interruptibleCapacityAllocation = null,
        public readonly ?InterruptionInfo $interruptionInfo = null,
        CapacityReservationAdjustmentStatus|string|null $adjustmentStatus = null,
        public readonly ?CapacityReservationAdjustmentDetails $adjustmentDetails = null,
        public readonly ?float $originalStartDate = null,
        ZeroSizePreference|string|null $zeroSizePreference = null,
        CapacityReservationLaunchStatus|string|null $launchStatus = null
    ) {
        $this->instancePlatform = $instancePlatform === null || $instancePlatform instanceof CapacityReservationInstancePlatform ? $instancePlatform : CapacityReservationInstancePlatform::fromValue($instancePlatform);
        $this->tenancy = $tenancy === null || $tenancy instanceof CapacityReservationTenancy ? $tenancy : CapacityReservationTenancy::fromValue($tenancy);
        $this->state = $state === null || $state instanceof CapacityReservationState ? $state : CapacityReservationState::fromValue($state);
        $this->endDateType = $endDateType === null || $endDateType instanceof EndDateType ? $endDateType : EndDateType::fromValue($endDateType);
        $this->instanceMatchCriteria = $instanceMatchCriteria === null || $instanceMatchCriteria instanceof InstanceMatchCriteria ? $instanceMatchCriteria : InstanceMatchCriteria::fromValue($instanceMatchCriteria);
        $this->reservationType = $reservationType === null || $reservationType instanceof CapacityReservationType ? $reservationType : CapacityReservationType::fromValue($reservationType);
        $this->deliveryPreference = $deliveryPreference === null || $deliveryPreference instanceof CapacityReservationDeliveryPreference ? $deliveryPreference : CapacityReservationDeliveryPreference::fromValue($deliveryPreference);
        $this->adjustmentStatus = $adjustmentStatus === null || $adjustmentStatus instanceof CapacityReservationAdjustmentStatus ? $adjustmentStatus : CapacityReservationAdjustmentStatus::fromValue($adjustmentStatus);
        $this->zeroSizePreference = $zeroSizePreference === null || $zeroSizePreference instanceof ZeroSizePreference ? $zeroSizePreference : ZeroSizePreference::fromValue($zeroSizePreference);
        $this->launchStatus = $launchStatus === null || $launchStatus instanceof CapacityReservationLaunchStatus ? $launchStatus : CapacityReservationLaunchStatus::fromValue($launchStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_OWNER_ID = $m[1];
        self::$SCHEMA_CAPACITY_RESERVATION_ARN = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[3];
        self::$SCHEMA_INSTANCE_TYPE = $m[4];
        self::$SCHEMA_INSTANCE_PLATFORM = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[6];
        self::$SCHEMA_TENANCY = $m[7];
        self::$SCHEMA_TOTAL_INSTANCE_COUNT = $m[8];
        self::$SCHEMA_AVAILABLE_INSTANCE_COUNT = $m[9];
        self::$SCHEMA_EBS_OPTIMIZED = $m[10];
        self::$SCHEMA_EPHEMERAL_STORAGE = $m[11];
        self::$SCHEMA_STATE = $m[12];
        self::$SCHEMA_START_DATE = $m[13];
        self::$SCHEMA_END_DATE = $m[14];
        self::$SCHEMA_END_DATE_TYPE = $m[15];
        self::$SCHEMA_INSTANCE_MATCH_CRITERIA = $m[16];
        self::$SCHEMA_CREATE_DATE = $m[17];
        self::$SCHEMA_TAGS = $m[18];
        self::$SCHEMA_OUTPOST_ARN = $m[19];
        self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ID = $m[20];
        self::$SCHEMA_PLACEMENT_GROUP_ARN = $m[21];
        self::$SCHEMA_CAPACITY_ALLOCATIONS = $m[22];
        self::$SCHEMA_RESERVATION_TYPE = $m[23];
        self::$SCHEMA_UNUSED_RESERVATION_BILLING_OWNER_ID = $m[24];
        self::$SCHEMA_COMMITMENT_INFO = $m[25];
        self::$SCHEMA_DELIVERY_PREFERENCE = $m[26];
        self::$SCHEMA_CAPACITY_BLOCK_ID = $m[27];
        self::$SCHEMA_INTERRUPTIBLE = $m[28];
        self::$SCHEMA_INTERRUPTIBLE_CAPACITY_ALLOCATION = $m[29];
        self::$SCHEMA_INTERRUPTION_INFO = $m[30];
        self::$SCHEMA_ADJUSTMENT_STATUS = $m[31];
        self::$SCHEMA_ADJUSTMENT_DETAILS = $m[32];
        self::$SCHEMA_ORIGINAL_START_DATE = $m[33];
        self::$SCHEMA_ZERO_SIZE_PREFERENCE = $m[34];
        self::$SCHEMA_LAUNCH_STATUS = $m[35];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 1);
        }
        if (isset($this->capacityReservationArn)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_ARN, $this->capacityReservationArn, 2);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 3);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 4);
        }
        if (isset($this->instancePlatform)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PLATFORM, $this->instancePlatform->value, 5);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 6);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 7);
        }
        if (isset($this->totalInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_INSTANCE_COUNT, $this->totalInstanceCount, 8);
        }
        if (isset($this->availableInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_AVAILABLE_INSTANCE_COUNT, $this->availableInstanceCount, 9);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 10);
        }
        if (isset($this->ephemeralStorage)) {
            $serializer->serializeBoolean(self::$SCHEMA_EPHEMERAL_STORAGE, $this->ephemeralStorage, 11);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 12);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 13);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 14);
        }
        if (isset($this->endDateType)) {
            $serializer->serializeString(self::$SCHEMA_END_DATE_TYPE, $this->endDateType->value, 15);
        }
        if (isset($this->instanceMatchCriteria)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_MATCH_CRITERIA, $this->instanceMatchCriteria->value, 16);
        }
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 17);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 18);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 19);
        }
        if (isset($this->capacityReservationFleetId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ID, $this->capacityReservationFleetId, 20);
        }
        if (isset($this->placementGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_PLACEMENT_GROUP_ARN, $this->placementGroupArn, 21);
        }
        if (isset($this->capacityAllocations)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_ALLOCATIONS, $this->capacityAllocations, 22);
        }
        if (isset($this->reservationType)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_TYPE, $this->reservationType->value, 23);
        }
        if (isset($this->unusedReservationBillingOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_UNUSED_RESERVATION_BILLING_OWNER_ID, $this->unusedReservationBillingOwnerId, 24);
        }
        if (isset($this->commitmentInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_COMMITMENT_INFO, $this->commitmentInfo, 25);
        }
        if (isset($this->deliveryPreference)) {
            $serializer->serializeString(self::$SCHEMA_DELIVERY_PREFERENCE, $this->deliveryPreference->value, 26);
        }
        if (isset($this->capacityBlockId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_ID, $this->capacityBlockId, 27);
        }
        if (isset($this->interruptible)) {
            $serializer->serializeBoolean(self::$SCHEMA_INTERRUPTIBLE, $this->interruptible, 28);
        }
        if (isset($this->interruptibleCapacityAllocation)) {
            $serializer->serializeStruct(self::$SCHEMA_INTERRUPTIBLE_CAPACITY_ALLOCATION, $this->interruptibleCapacityAllocation, 29);
        }
        if (isset($this->interruptionInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_INTERRUPTION_INFO, $this->interruptionInfo, 30);
        }
        if (isset($this->adjustmentStatus)) {
            $serializer->serializeString(self::$SCHEMA_ADJUSTMENT_STATUS, $this->adjustmentStatus->value, 31);
        }
        if (isset($this->adjustmentDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_ADJUSTMENT_DETAILS, $this->adjustmentDetails, 32);
        }
        if (isset($this->originalStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ORIGINAL_START_DATE, $this->originalStartDate, 33);
        }
        if (isset($this->zeroSizePreference)) {
            $serializer->serializeString(self::$SCHEMA_ZERO_SIZE_PREFERENCE, $this->zeroSizePreference->value, 34);
        }
        if (isset($this->launchStatus)) {
            $serializer->serializeString(self::$SCHEMA_LAUNCH_STATUS, $this->launchStatus->value, 35);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->ownerId,
            2 => $this->capacityReservationArn,
            3 => $this->availabilityZoneId,
            4 => $this->instanceType,
            5 => $this->instancePlatform,
            6 => $this->availabilityZone,
            7 => $this->tenancy,
            8 => $this->totalInstanceCount,
            9 => $this->availableInstanceCount,
            10 => $this->ebsOptimized,
            11 => $this->ephemeralStorage,
            12 => $this->state,
            13 => $this->startDate,
            14 => $this->endDate,
            15 => $this->endDateType,
            16 => $this->instanceMatchCriteria,
            17 => $this->createDate,
            18 => $this->tags,
            19 => $this->outpostArn,
            20 => $this->capacityReservationFleetId,
            21 => $this->placementGroupArn,
            22 => $this->capacityAllocations,
            23 => $this->reservationType,
            24 => $this->unusedReservationBillingOwnerId,
            25 => $this->commitmentInfo,
            26 => $this->deliveryPreference,
            27 => $this->capacityBlockId,
            28 => $this->interruptible,
            29 => $this->interruptibleCapacityAllocation,
            30 => $this->interruptionInfo,
            31 => $this->adjustmentStatus,
            32 => $this->adjustmentDetails,
            33 => $this->originalStartDate,
            34 => $this->zeroSizePreference,
            35 => $this->launchStatus,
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
            $this->ownerId,
            $this->capacityReservationArn,
            $this->availabilityZoneId,
            $this->instanceType,
            $this->instancePlatform,
            $this->availabilityZone,
            $this->tenancy,
            $this->totalInstanceCount,
            $this->availableInstanceCount,
            $this->ebsOptimized,
            $this->ephemeralStorage,
            $this->state,
            $this->startDate,
            $this->endDate,
            $this->endDateType,
            $this->instanceMatchCriteria,
            $this->createDate,
            $this->tags,
            $this->outpostArn,
            $this->capacityReservationFleetId,
            $this->placementGroupArn,
            $this->capacityAllocations,
            $this->reservationType,
            $this->unusedReservationBillingOwnerId,
            $this->commitmentInfo,
            $this->deliveryPreference,
            $this->capacityBlockId,
            $this->interruptible,
            $this->interruptibleCapacityAllocation,
            $this->interruptionInfo,
            $this->adjustmentStatus,
            $this->adjustmentDetails,
            $this->originalStartDate,
            $this->zeroSizePreference,
            $this->launchStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
