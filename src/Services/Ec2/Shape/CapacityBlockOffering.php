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
 * The recommended Capacity Block that fits your search requirements.
 */
final class CapacityBlockOffering implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityBlockOffering';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_BLOCK_OFFERING_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_DURATION_HOURS;
    private static Schema $SCHEMA_UPFRONT_FEE;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_ULTRASERVER_TYPE;
    private static Schema $SCHEMA_ULTRASERVER_COUNT;
    private static Schema $SCHEMA_CAPACITY_BLOCK_DURATION_MINUTES;
    private static Schema $SCHEMA_ZONE_TYPE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_OFFERING_SEGMENTS;

    public readonly ?CapacityReservationTenancy $tenancy;

    /**
     * @param ?string $capacityBlockOfferingId The ID of the Capacity Block offering.
     * @param ?string $instanceType The instance type of the Capacity Block offering.
     * @param ?string $availabilityZone The Availability Zone of the Capacity Block offering.
     * @param ?int $instanceCount The number of instances in the Capacity Block offering.
     * @param ?float $startDate The start date of the Capacity Block offering.
     * @param ?float $endDate The end date of the Capacity Block offering.
     * @param ?int $capacityBlockDurationHours The number of hours (in addition to capacityBlockDurationMinutes) for the
     *        duration of the Capacity Block reservation. For example, if a Capacity Block starts at 04:55 and ends at
     * 11:30, the
     *        hours field would be 6.
     * @param ?string $upfrontFee The total price to be paid up front.
     * @param ?string $currencyCode The currency of the payment for the Capacity Block.
     * @param ?CapacityReservationTenancy $tenancy The tenancy of the Capacity Block.
     * @param ?string $ultraserverType The EC2 UltraServer type of the Capacity Block offering.
     * @param ?int $ultraserverCount The number of EC2 UltraServers in the offering.
     * @param ?int $capacityBlockDurationMinutes The number of minutes (in addition to capacityBlockDurationHours) for the
     *        duration of the Capacity Block reservation. For example, if a Capacity Block starts at 08:55 and ends at
     * 11:30, the
     *        minutes field would be 35.
     * @param ?string $zoneType The type of zone where the Capacity Block offering is available.
     * @param list<\Aws\Services\Ec2\Shape\CapacityBlockOfferingSegment>|null $capacityBlockOfferingSegments
     */
    public function __construct(
        public readonly ?string $capacityBlockOfferingId = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?int $instanceCount = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        public readonly ?int $capacityBlockDurationHours = null,
        public readonly ?string $upfrontFee = null,
        public readonly ?string $currencyCode = null,
        CapacityReservationTenancy|string|null $tenancy = null,
        public readonly ?string $ultraserverType = null,
        public readonly ?int $ultraserverCount = null,
        public readonly ?int $capacityBlockDurationMinutes = null,
        public readonly ?string $zoneType = null,
        public readonly ?array $capacityBlockOfferingSegments = null
    ) {
        $this->tenancy = $tenancy === null || $tenancy instanceof CapacityReservationTenancy ? $tenancy : CapacityReservationTenancy::fromValue($tenancy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityBlockOffering();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_BLOCK_OFFERING_ID = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[2];
        self::$SCHEMA_INSTANCE_COUNT = $m[3];
        self::$SCHEMA_START_DATE = $m[4];
        self::$SCHEMA_END_DATE = $m[5];
        self::$SCHEMA_CAPACITY_BLOCK_DURATION_HOURS = $m[6];
        self::$SCHEMA_UPFRONT_FEE = $m[7];
        self::$SCHEMA_CURRENCY_CODE = $m[8];
        self::$SCHEMA_TENANCY = $m[9];
        self::$SCHEMA_ULTRASERVER_TYPE = $m[10];
        self::$SCHEMA_ULTRASERVER_COUNT = $m[11];
        self::$SCHEMA_CAPACITY_BLOCK_DURATION_MINUTES = $m[12];
        self::$SCHEMA_ZONE_TYPE = $m[13];
        self::$SCHEMA_CAPACITY_BLOCK_OFFERING_SEGMENTS = $m[14];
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
        if (isset($this->capacityBlockOfferingId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_OFFERING_ID, $this->capacityBlockOfferingId, 0);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 1);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 2);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 3);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 4);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 5);
        }
        if (isset($this->capacityBlockDurationHours)) {
            $serializer->serializeInteger(self::$SCHEMA_CAPACITY_BLOCK_DURATION_HOURS, $this->capacityBlockDurationHours, 6);
        }
        if (isset($this->upfrontFee)) {
            $serializer->serializeString(self::$SCHEMA_UPFRONT_FEE, $this->upfrontFee, 7);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode, 8);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 9);
        }
        if (isset($this->ultraserverType)) {
            $serializer->serializeString(self::$SCHEMA_ULTRASERVER_TYPE, $this->ultraserverType, 10);
        }
        if (isset($this->ultraserverCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ULTRASERVER_COUNT, $this->ultraserverCount, 11);
        }
        if (isset($this->capacityBlockDurationMinutes)) {
            $serializer->serializeInteger(self::$SCHEMA_CAPACITY_BLOCK_DURATION_MINUTES, $this->capacityBlockDurationMinutes, 12);
        }
        if (isset($this->zoneType)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_TYPE, $this->zoneType, 13);
        }
        if (isset($this->capacityBlockOfferingSegments)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_BLOCK_OFFERING_SEGMENTS, $this->capacityBlockOfferingSegments, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityBlockOfferingId,
            1 => $this->instanceType,
            2 => $this->availabilityZone,
            3 => $this->instanceCount,
            4 => $this->startDate,
            5 => $this->endDate,
            6 => $this->capacityBlockDurationHours,
            7 => $this->upfrontFee,
            8 => $this->currencyCode,
            9 => $this->tenancy,
            10 => $this->ultraserverType,
            11 => $this->ultraserverCount,
            12 => $this->capacityBlockDurationMinutes,
            13 => $this->zoneType,
            14 => $this->capacityBlockOfferingSegments,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityBlockOfferingId,
            $this->instanceType,
            $this->availabilityZone,
            $this->instanceCount,
            $this->startDate,
            $this->endDate,
            $this->capacityBlockDurationHours,
            $this->upfrontFee,
            $this->currencyCode,
            $this->tenancy,
            $this->ultraserverType,
            $this->ultraserverCount,
            $this->capacityBlockDurationMinutes,
            $this->zoneType,
            $this->capacityBlockOfferingSegments
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
