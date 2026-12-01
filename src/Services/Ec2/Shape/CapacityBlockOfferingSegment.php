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
 * Describes an individual segment within a Capacity Block offering. Each segment represents a distinct block of
 * capacity with its own Availability Zone, instance type, duration, pricing, and schedule.
 */
final class CapacityBlockOfferingSegment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityBlockOfferingSegment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_DURATION_HOURS;
    private static Schema $SCHEMA_CAPACITY_BLOCK_DURATION_MINUTES;
    private static Schema $SCHEMA_UPFRONT_FEE;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_ZONE_TYPE;

    /**
     * @param ?string $instanceType The instance type of the Capacity Block offering segment.
     * @param ?string $availabilityZone The Availability Zone of the Capacity Block offering segment.
     * @param ?string $availabilityZoneId The ID of the Availability Zone for the Capacity Block offering segment.
     * @param ?int $instanceCount The number of instances in the Capacity Block offering segment.
     * @param ?float $startDate The start date of the Capacity Block offering segment.
     * @param ?float $endDate The end date of the Capacity Block offering segment.
     * @param ?int $capacityBlockDurationHours The number of hours for the duration of the Capacity Block offering segment.
     * @param ?int $capacityBlockDurationMinutes The number of minutes for the duration of the Capacity Block offering
     *        segment.
     * @param ?string $upfrontFee The total price to be paid up front for the Capacity Block offering segment.
     * @param ?string $currencyCode The currency of the payment for the Capacity Block offering segment.
     * @param ?string $zoneType The type of zone where the Capacity Block offering segment is available.
     */
    public function __construct(
        public readonly ?string $instanceType = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?int $instanceCount = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        public readonly ?int $capacityBlockDurationHours = null,
        public readonly ?int $capacityBlockDurationMinutes = null,
        public readonly ?string $upfrontFee = null,
        public readonly ?string $currencyCode = null,
        public readonly ?string $zoneType = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityBlockOfferingSegment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TYPE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[2];
        self::$SCHEMA_INSTANCE_COUNT = $m[3];
        self::$SCHEMA_START_DATE = $m[4];
        self::$SCHEMA_END_DATE = $m[5];
        self::$SCHEMA_CAPACITY_BLOCK_DURATION_HOURS = $m[6];
        self::$SCHEMA_CAPACITY_BLOCK_DURATION_MINUTES = $m[7];
        self::$SCHEMA_UPFRONT_FEE = $m[8];
        self::$SCHEMA_CURRENCY_CODE = $m[9];
        self::$SCHEMA_ZONE_TYPE = $m[10];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 1);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 2);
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
        if (isset($this->capacityBlockDurationMinutes)) {
            $serializer->serializeInteger(self::$SCHEMA_CAPACITY_BLOCK_DURATION_MINUTES, $this->capacityBlockDurationMinutes, 7);
        }
        if (isset($this->upfrontFee)) {
            $serializer->serializeString(self::$SCHEMA_UPFRONT_FEE, $this->upfrontFee, 8);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode, 9);
        }
        if (isset($this->zoneType)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_TYPE, $this->zoneType, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceType,
            1 => $this->availabilityZone,
            2 => $this->availabilityZoneId,
            3 => $this->instanceCount,
            4 => $this->startDate,
            5 => $this->endDate,
            6 => $this->capacityBlockDurationHours,
            7 => $this->capacityBlockDurationMinutes,
            8 => $this->upfrontFee,
            9 => $this->currencyCode,
            10 => $this->zoneType,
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
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->instanceCount,
            $this->startDate,
            $this->endDate,
            $this->capacityBlockDurationHours,
            $this->capacityBlockDurationMinutes,
            $this->upfrontFee,
            $this->currencyCode,
            $this->zoneType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
