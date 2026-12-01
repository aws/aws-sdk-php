<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityReservationDeliveryPreference;
use Aws\Services\Ec2\Shape\CapacityReservationInstancePlatform;
use Aws\Services\Ec2\Shape\CapacityReservationTenancy;
use Aws\Services\Ec2\Shape\EndDateType;
use Aws\Services\Ec2\Shape\InstanceMatchCriteria;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateCapacityReservationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateCapacityReservationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_PLATFORM;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_EBS_OPTIMIZED;
    private static Schema $SCHEMA_EPHEMERAL_STORAGE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_END_DATE_TYPE;
    private static Schema $SCHEMA_INSTANCE_MATCH_CRITERIA;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_PLACEMENT_GROUP_ARN;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_COMMITMENT_DURATION;
    private static Schema $SCHEMA_DELIVERY_PREFERENCE;

    public readonly ?CapacityReservationInstancePlatform $instancePlatform;
    public readonly ?CapacityReservationTenancy $tenancy;
    public readonly ?EndDateType $endDateType;
    public readonly ?InstanceMatchCriteria $instanceMatchCriteria;
    public readonly ?CapacityReservationDeliveryPreference $deliveryPreference;

    /**
     * @param ?string $instanceType The instance type for which to reserve capacity. You can request future-dated Capacity
     *        Reservations for instance types in the C, M, R, I, T, and G instance families only. For more information, see
     *        Instance types in the Amazon EC2 User Guide.
     * @param ?CapacityReservationInstancePlatform $instancePlatform The type of operating system for which to reserve
     *        capacity.
     * @param ?int $instanceCount The number of instances for which to reserve capacity. You can request future-dated
     *        Capacity Reservations for an instance count with a minimum of 32 vCPUs. For example, if you request a
     * future-dated
     *        Capacity Reservation for m5.xlarge instances, you must request at least 8 instances (8 * m5.xlarge = 32
     * vCPUs). Valid
     *        range: 1 - 1000
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?string $availabilityZone The Availability Zone in which to create the Capacity Reservation.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which to create the Capacity Reservation.
     * @param ?CapacityReservationTenancy $tenancy Indicates the tenancy of the Capacity Reservation. A Capacity Reservation
     *        can have one of the following tenancy settings: default - The Capacity Reservation is created on hardware that
     * is
     *        shared with other Amazon Web Services accounts. dedicated - The Capacity Reservation is created on
     * single-tenant
     *        hardware that is dedicated to a single Amazon Web Services account.
     * @param ?bool $ebsOptimized Indicates whether the Capacity Reservation supports EBS-optimized instances. This
     *        optimization provides dedicated throughput to Amazon EBS and an optimized configuration stack to provide
     * optimal I/O
     *        performance. This optimization isn't available with all instance types. Additional usage charges apply when
     * using an
     *        EBS- optimized instance.
     * @param ?bool $ephemeralStorage Deprecated.
     * @param ?float $endDate The date and time at which the Capacity Reservation expires. When a Capacity Reservation
     *        expires, the reserved capacity is released and you can no longer launch instances into it. The Capacity
     * Reservation's
     *        state changes to expired when it reaches its end date and time. You must provide an EndDate value if
     * EndDateType is
     *        limited. Omit EndDate if EndDateType is unlimited. If the EndDateType is limited, the Capacity Reservation is
     *        cancelled within an hour from the specified time. For example, if you specify 5/31/2019, 13:30:55, the
     * Capacity
     *        Reservation is guaranteed to end between 13:30:55 and 14:30:55 on 5/31/2019. If you are requesting a
     * future-dated
     *        Capacity Reservation, you can't specify an end date and time that is within the commitment duration.
     * @param ?EndDateType $endDateType Indicates the way in which the Capacity Reservation ends. A Capacity Reservation can
     *        have one of the following end types: unlimited - The Capacity Reservation remains active until you explicitly
     * cancel
     *        it. Do not provide an EndDate if the EndDateType is unlimited. limited - The Capacity Reservation expires
     *        automatically at a specified date and time. You must provide an EndDate value if the EndDateType value is
     * limited.
     * @param ?InstanceMatchCriteria $instanceMatchCriteria Indicates the type of instance launches that the Capacity
     *        Reservation accepts. The options include: open - The Capacity Reservation automatically matches all instances
     * that
     *        have matching attributes (instance type, platform, and Availability Zone). Instances that have matching
     * attributes
     *        run in the Capacity Reservation automatically without specifying any additional parameters. targeted - The
     * Capacity
     *        Reservation only accepts instances that have matching attributes (instance type, platform, and Availability
     * Zone),
     *        and explicitly target the Capacity Reservation. This ensures that only permitted instances can use the
     * reserved
     *        capacity. If you are requesting a future-dated Capacity Reservation, you must specify targeted. Default: open
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $outpostArn Not supported for future-dated Capacity Reservations. The Amazon Resource Name (ARN) of
     *        the Outpost on which to create the Capacity Reservation.
     * @param ?string $placementGroupArn Not supported for future-dated Capacity Reservations. The Amazon Resource Name
     *        (ARN) of the cluster placement group in which to create the Capacity Reservation. For more information, see
     * Capacity
     *        Reservations for cluster placement groups in the Amazon EC2 User Guide.
     * @param ?float $startDate Required for future-dated Capacity Reservations only. To create a Capacity Reservation for
     *        immediate use, omit this parameter. The date and time at which the future-dated Capacity Reservation should
     * become
     *        available for use, in the ISO8601 format in the UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ). You can request a
     *        future-dated Capacity Reservation between 5 and 120 days in advance.
     * @param ?int $commitmentDuration Required for future-dated Capacity Reservations only. To create a Capacity
     *        Reservation for immediate use, omit this parameter. Specify a commitment duration, in seconds, for the
     * future-dated
     *        Capacity Reservation. The commitment duration is a minimum duration for which you commit to having the
     * future-dated
     *        Capacity Reservation in the active state in your account after it has been delivered. For more information,
     * see
     *        Commitment duration.
     * @param ?CapacityReservationDeliveryPreference $deliveryPreference Required for future-dated Capacity Reservations
     *        only. To create a Capacity Reservation for immediate use, omit this parameter. Indicates that the requested
     * capacity
     *        will be delivered in addition to any running instances or reserved capacity that you have in your account at
     * the
     *        requested date and time. The only supported value is incremental.
     */
    public function __construct(
        public readonly ?string $instanceType = null,
        CapacityReservationInstancePlatform|string|null $instancePlatform = null,
        public readonly ?int $instanceCount = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        CapacityReservationTenancy|string|null $tenancy = null,
        public readonly ?bool $ebsOptimized = null,
        public readonly ?bool $ephemeralStorage = null,
        public readonly ?float $endDate = null,
        EndDateType|string|null $endDateType = null,
        InstanceMatchCriteria|string|null $instanceMatchCriteria = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $placementGroupArn = null,
        public readonly ?float $startDate = null,
        public readonly ?int $commitmentDuration = null,
        CapacityReservationDeliveryPreference|string|null $deliveryPreference = null
    ) {
        $this->instancePlatform = $instancePlatform === null || $instancePlatform instanceof CapacityReservationInstancePlatform ? $instancePlatform : CapacityReservationInstancePlatform::fromValue($instancePlatform);
        $this->tenancy = $tenancy === null || $tenancy instanceof CapacityReservationTenancy ? $tenancy : CapacityReservationTenancy::fromValue($tenancy);
        $this->endDateType = $endDateType === null || $endDateType instanceof EndDateType ? $endDateType : EndDateType::fromValue($endDateType);
        $this->instanceMatchCriteria = $instanceMatchCriteria === null || $instanceMatchCriteria instanceof InstanceMatchCriteria ? $instanceMatchCriteria : InstanceMatchCriteria::fromValue($instanceMatchCriteria);
        $this->deliveryPreference = $deliveryPreference === null || $deliveryPreference instanceof CapacityReservationDeliveryPreference ? $deliveryPreference : CapacityReservationDeliveryPreference::fromValue($deliveryPreference);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createCapacityReservationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TYPE = $m[0];
        self::$SCHEMA_INSTANCE_PLATFORM = $m[1];
        self::$SCHEMA_INSTANCE_COUNT = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[5];
        self::$SCHEMA_TENANCY = $m[6];
        self::$SCHEMA_EBS_OPTIMIZED = $m[7];
        self::$SCHEMA_EPHEMERAL_STORAGE = $m[8];
        self::$SCHEMA_END_DATE = $m[9];
        self::$SCHEMA_END_DATE_TYPE = $m[10];
        self::$SCHEMA_INSTANCE_MATCH_CRITERIA = $m[11];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[12];
        self::$SCHEMA_DRY_RUN = $m[13];
        self::$SCHEMA_OUTPOST_ARN = $m[14];
        self::$SCHEMA_PLACEMENT_GROUP_ARN = $m[15];
        self::$SCHEMA_START_DATE = $m[16];
        self::$SCHEMA_COMMITMENT_DURATION = $m[17];
        self::$SCHEMA_DELIVERY_PREFERENCE = $m[18];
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
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 0);
        }
        if (isset($this->instancePlatform)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PLATFORM, $this->instancePlatform->value, 1);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 4);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 5);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 6);
        }
        if (isset($this->ebsOptimized)) {
            $serializer->serializeBoolean(self::$SCHEMA_EBS_OPTIMIZED, $this->ebsOptimized, 7);
        }
        if (isset($this->ephemeralStorage)) {
            $serializer->serializeBoolean(self::$SCHEMA_EPHEMERAL_STORAGE, $this->ephemeralStorage, 8);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 9);
        }
        if (isset($this->endDateType)) {
            $serializer->serializeString(self::$SCHEMA_END_DATE_TYPE, $this->endDateType->value, 10);
        }
        if (isset($this->instanceMatchCriteria)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_MATCH_CRITERIA, $this->instanceMatchCriteria->value, 11);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 12);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 13);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 14);
        }
        if (isset($this->placementGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_PLACEMENT_GROUP_ARN, $this->placementGroupArn, 15);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 16);
        }
        if (isset($this->commitmentDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_COMMITMENT_DURATION, $this->commitmentDuration, 17);
        }
        if (isset($this->deliveryPreference)) {
            $serializer->serializeString(self::$SCHEMA_DELIVERY_PREFERENCE, $this->deliveryPreference->value, 18);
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
            2 => $this->instanceCount,
            3 => $this->clientToken,
            4 => $this->availabilityZone,
            5 => $this->availabilityZoneId,
            6 => $this->tenancy,
            7 => $this->ebsOptimized,
            8 => $this->ephemeralStorage,
            9 => $this->endDate,
            10 => $this->endDateType,
            11 => $this->instanceMatchCriteria,
            12 => $this->tagSpecifications,
            13 => $this->dryRun,
            14 => $this->outpostArn,
            15 => $this->placementGroupArn,
            16 => $this->startDate,
            17 => $this->commitmentDuration,
            18 => $this->deliveryPreference,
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
            $this->instanceCount,
            $this->clientToken,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->tenancy,
            $this->ebsOptimized,
            $this->ephemeralStorage,
            $this->endDate,
            $this->endDateType,
            $this->instanceMatchCriteria,
            $this->tagSpecifications,
            $this->dryRun,
            $this->outpostArn,
            $this->placementGroupArn,
            $this->startDate,
            $this->commitmentDuration,
            $this->deliveryPreference
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
