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
 * Represents dimension values for capacity metrics, including resource identifiers, geographic information, and
 * reservation details used for grouping and filtering capacity data.
 */
final class CapacityManagerDimension implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityManagerDimension';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_ACCOUNT_ID;
    private static Schema $SCHEMA_ACCOUNT_NAME;
    private static Schema $SCHEMA_INSTANCE_FAMILY;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_PLATFORM;
    private static Schema $SCHEMA_RESERVATION_ARN;
    private static Schema $SCHEMA_RESERVATION_ID;
    private static Schema $SCHEMA_RESERVATION_TYPE;
    private static Schema $SCHEMA_RESERVATION_CREATE_TIMESTAMP;
    private static Schema $SCHEMA_RESERVATION_START_TIMESTAMP;
    private static Schema $SCHEMA_RESERVATION_END_TIMESTAMP;
    private static Schema $SCHEMA_RESERVATION_END_DATE_TYPE;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_RESERVATION_STATE;
    private static Schema $SCHEMA_RESERVATION_INSTANCE_MATCH_CRITERIA;
    private static Schema $SCHEMA_RESERVATION_UNUSED_FINANCIAL_OWNER;
    private static Schema $SCHEMA_TAGS;

    public readonly ?ReservationType $reservationType;
    public readonly ?ReservationEndDateType $reservationEndDateType;
    public readonly ?CapacityTenancy $tenancy;
    public readonly ?ReservationState $reservationState;

    /**
     * @param ?string $resourceRegion The Amazon Web Services Region where the capacity resource is located.
     * @param ?string $availabilityZoneId The unique identifier of the Availability Zone where the capacity resource is
     *        located.
     * @param ?string $accountId The Amazon Web Services account ID that owns the capacity resource.
     * @param ?string $accountName The name of the Amazon Web Services account that owns the capacity resource. This
     *        dimension is only available when Organizations access is enabled for Capacity Manager.
     * @param ?string $instanceFamily The EC2 instance family of the capacity resource.
     * @param ?string $instanceType The specific EC2 instance type of the capacity resource.
     * @param ?string $instancePlatform The platform or operating system of the instance.
     * @param ?string $reservationArn The Amazon Resource Name (ARN) of the capacity reservation. This provides a unique
     *        identifier that can be used across Amazon Web Services services to reference the specific reservation.
     * @param ?string $reservationId The unique identifier of the capacity reservation.
     * @param ?ReservationType $reservationType The type of capacity reservation.
     * @param ?float $reservationCreateTimestamp The timestamp when the capacity reservation was originally created, in
     *        milliseconds since epoch. This differs from the start timestamp as reservations can be created before they
     * become
     *        active.
     * @param ?float $reservationStartTimestamp The timestamp when the capacity reservation becomes active and available for
     *        use, in milliseconds since epoch. This is when the reservation begins providing capacity.
     * @param ?float $reservationEndTimestamp The timestamp when the capacity reservation expires and is no longer
     *        available, in milliseconds since epoch. After this time, the reservation will not provide any capacity.
     * @param ?ReservationEndDateType $reservationEndDateType The type of end date for the capacity reservation. This
     *        indicates whether the reservation has a fixed end date, is open-ended, or follows a specific termination
     * pattern.
     * @param ?CapacityTenancy $tenancy The tenancy of the EC2 instances associated with this capacity dimension. Valid
     *        values are 'default' for shared tenancy, 'dedicated' for dedicated instances, or 'host' for dedicated hosts.
     * @param ?ReservationState $reservationState The current state of the capacity reservation.
     * @param ?string $reservationInstanceMatchCriteria The instance matching criteria for the capacity reservation,
     *        determining how instances are matched to the reservation.
     * @param ?string $reservationUnusedFinancialOwner The Amazon Web Services account ID that is financially responsible
     *        for unused capacity reservation costs.
     * @param list<\Aws\Services\Ec2\Shape\CapacityManagerTagDimension>|null $tags
     */
    public function __construct(
        public readonly ?string $resourceRegion = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $accountId = null,
        public readonly ?string $accountName = null,
        public readonly ?string $instanceFamily = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $instancePlatform = null,
        public readonly ?string $reservationArn = null,
        public readonly ?string $reservationId = null,
        ReservationType|string|null $reservationType = null,
        public readonly ?float $reservationCreateTimestamp = null,
        public readonly ?float $reservationStartTimestamp = null,
        public readonly ?float $reservationEndTimestamp = null,
        ReservationEndDateType|string|null $reservationEndDateType = null,
        CapacityTenancy|string|null $tenancy = null,
        ReservationState|string|null $reservationState = null,
        public readonly ?string $reservationInstanceMatchCriteria = null,
        public readonly ?string $reservationUnusedFinancialOwner = null,
        public readonly ?array $tags = null
    ) {
        $this->reservationType = $reservationType === null || $reservationType instanceof ReservationType ? $reservationType : ReservationType::fromValue($reservationType);
        $this->reservationEndDateType = $reservationEndDateType === null || $reservationEndDateType instanceof ReservationEndDateType ? $reservationEndDateType : ReservationEndDateType::fromValue($reservationEndDateType);
        $this->tenancy = $tenancy === null || $tenancy instanceof CapacityTenancy ? $tenancy : CapacityTenancy::fromValue($tenancy);
        $this->reservationState = $reservationState === null || $reservationState instanceof ReservationState ? $reservationState : ReservationState::fromValue($reservationState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityManagerDimension();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_REGION = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_ACCOUNT_ID = $m[2];
        self::$SCHEMA_ACCOUNT_NAME = $m[3];
        self::$SCHEMA_INSTANCE_FAMILY = $m[4];
        self::$SCHEMA_INSTANCE_TYPE = $m[5];
        self::$SCHEMA_INSTANCE_PLATFORM = $m[6];
        self::$SCHEMA_RESERVATION_ARN = $m[7];
        self::$SCHEMA_RESERVATION_ID = $m[8];
        self::$SCHEMA_RESERVATION_TYPE = $m[9];
        self::$SCHEMA_RESERVATION_CREATE_TIMESTAMP = $m[10];
        self::$SCHEMA_RESERVATION_START_TIMESTAMP = $m[11];
        self::$SCHEMA_RESERVATION_END_TIMESTAMP = $m[12];
        self::$SCHEMA_RESERVATION_END_DATE_TYPE = $m[13];
        self::$SCHEMA_TENANCY = $m[14];
        self::$SCHEMA_RESERVATION_STATE = $m[15];
        self::$SCHEMA_RESERVATION_INSTANCE_MATCH_CRITERIA = $m[16];
        self::$SCHEMA_RESERVATION_UNUSED_FINANCIAL_OWNER = $m[17];
        self::$SCHEMA_TAGS = $m[18];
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
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 0);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 1);
        }
        if (isset($this->accountId)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_ID, $this->accountId, 2);
        }
        if (isset($this->accountName)) {
            $serializer->serializeString(self::$SCHEMA_ACCOUNT_NAME, $this->accountName, 3);
        }
        if (isset($this->instanceFamily)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_FAMILY, $this->instanceFamily, 4);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 5);
        }
        if (isset($this->instancePlatform)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_PLATFORM, $this->instancePlatform, 6);
        }
        if (isset($this->reservationArn)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_ARN, $this->reservationArn, 7);
        }
        if (isset($this->reservationId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_ID, $this->reservationId, 8);
        }
        if (isset($this->reservationType)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_TYPE, $this->reservationType->value, 9);
        }
        if (isset($this->reservationCreateTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESERVATION_CREATE_TIMESTAMP, $this->reservationCreateTimestamp, 10);
        }
        if (isset($this->reservationStartTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESERVATION_START_TIMESTAMP, $this->reservationStartTimestamp, 11);
        }
        if (isset($this->reservationEndTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESERVATION_END_TIMESTAMP, $this->reservationEndTimestamp, 12);
        }
        if (isset($this->reservationEndDateType)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_END_DATE_TYPE, $this->reservationEndDateType->value, 13);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 14);
        }
        if (isset($this->reservationState)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_STATE, $this->reservationState->value, 15);
        }
        if (isset($this->reservationInstanceMatchCriteria)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_INSTANCE_MATCH_CRITERIA, $this->reservationInstanceMatchCriteria, 16);
        }
        if (isset($this->reservationUnusedFinancialOwner)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_UNUSED_FINANCIAL_OWNER, $this->reservationUnusedFinancialOwner, 17);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 18);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceRegion,
            1 => $this->availabilityZoneId,
            2 => $this->accountId,
            3 => $this->accountName,
            4 => $this->instanceFamily,
            5 => $this->instanceType,
            6 => $this->instancePlatform,
            7 => $this->reservationArn,
            8 => $this->reservationId,
            9 => $this->reservationType,
            10 => $this->reservationCreateTimestamp,
            11 => $this->reservationStartTimestamp,
            12 => $this->reservationEndTimestamp,
            13 => $this->reservationEndDateType,
            14 => $this->tenancy,
            15 => $this->reservationState,
            16 => $this->reservationInstanceMatchCriteria,
            17 => $this->reservationUnusedFinancialOwner,
            18 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceRegion,
            $this->availabilityZoneId,
            $this->accountId,
            $this->accountName,
            $this->instanceFamily,
            $this->instanceType,
            $this->instancePlatform,
            $this->reservationArn,
            $this->reservationId,
            $this->reservationType,
            $this->reservationCreateTimestamp,
            $this->reservationStartTimestamp,
            $this->reservationEndTimestamp,
            $this->reservationEndDateType,
            $this->tenancy,
            $this->reservationState,
            $this->reservationInstanceMatchCriteria,
            $this->reservationUnusedFinancialOwner,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
