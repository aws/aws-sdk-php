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
 * The recommended Capacity Block extension that fits your search requirements.
 */
final class CapacityBlockExtensionOffering implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityBlockExtensionOffering';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_OFFERING_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_START_DATE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_END_DATE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS;
    private static Schema $SCHEMA_UPFRONT_FEE;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_ZONE_TYPE;

    public readonly ?CapacityReservationTenancy $tenancy;

    /**
     * @param ?string $capacityBlockExtensionOfferingId The ID of the Capacity Block extension offering.
     * @param ?string $instanceType The instance type of the Capacity Block that will be extended.
     * @param ?int $instanceCount The number of instances in the Capacity Block extension offering.
     * @param ?string $availabilityZone The Availability Zone of the Capacity Block that will be extended.
     * @param ?string $availabilityZoneId The Availability Zone ID of the Capacity Block that will be extended.
     * @param ?float $startDate The start date of the Capacity Block that will be extended.
     * @param ?float $capacityBlockExtensionStartDate The date and time at which the Capacity Block extension will start.
     *        This date is also the same as the end date of the Capacity Block that will be extended.
     * @param ?float $capacityBlockExtensionEndDate The date and time at which the Capacity Block extension expires. When a
     *        Capacity Block expires, the reserved capacity is released and you can no longer launch instances into it. The
     *        Capacity Block's state changes to expired when it reaches its end date
     * @param ?int $capacityBlockExtensionDurationHours The amount of time of the Capacity Block extension offering in
     *        hours.
     * @param ?string $upfrontFee The total price of the Capacity Block extension offering, to be paid up front.
     * @param ?string $currencyCode The currency of the payment for the Capacity Block extension offering.
     * @param ?CapacityReservationTenancy $tenancy Indicates the tenancy of the Capacity Block extension offering. A
     *        Capacity Block can have one of the following tenancy settings: default - The Capacity Block is created on
     * hardware
     *        that is shared with other Amazon Web Services accounts. dedicated - The Capacity Block is created on
     * single-tenant
     *        hardware that is dedicated to a single Amazon Web Services account.
     * @param ?string $zoneType The type of zone where the Capacity Block extension offering is available.
     */
    public function __construct(
        public readonly ?string $capacityBlockExtensionOfferingId = null,
        public readonly ?string $instanceType = null,
        public readonly ?int $instanceCount = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?float $startDate = null,
        public readonly ?float $capacityBlockExtensionStartDate = null,
        public readonly ?float $capacityBlockExtensionEndDate = null,
        public readonly ?int $capacityBlockExtensionDurationHours = null,
        public readonly ?string $upfrontFee = null,
        public readonly ?string $currencyCode = null,
        CapacityReservationTenancy|string|null $tenancy = null,
        public readonly ?string $zoneType = null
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
        $s = Schemas::capacityBlockExtensionOffering();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_OFFERING_ID = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_INSTANCE_COUNT = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[4];
        self::$SCHEMA_START_DATE = $m[5];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_START_DATE = $m[6];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_END_DATE = $m[7];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS = $m[8];
        self::$SCHEMA_UPFRONT_FEE = $m[9];
        self::$SCHEMA_CURRENCY_CODE = $m[10];
        self::$SCHEMA_TENANCY = $m[11];
        self::$SCHEMA_ZONE_TYPE = $m[12];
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
        if (isset($this->capacityBlockExtensionOfferingId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_OFFERING_ID, $this->capacityBlockExtensionOfferingId, 0);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 1);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 2);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 3);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 4);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 5);
        }
        if (isset($this->capacityBlockExtensionStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_START_DATE, $this->capacityBlockExtensionStartDate, 6);
        }
        if (isset($this->capacityBlockExtensionEndDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_END_DATE, $this->capacityBlockExtensionEndDate, 7);
        }
        if (isset($this->capacityBlockExtensionDurationHours)) {
            $serializer->serializeInteger(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS, $this->capacityBlockExtensionDurationHours, 8);
        }
        if (isset($this->upfrontFee)) {
            $serializer->serializeString(self::$SCHEMA_UPFRONT_FEE, $this->upfrontFee, 9);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode, 10);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 11);
        }
        if (isset($this->zoneType)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_TYPE, $this->zoneType, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityBlockExtensionOfferingId,
            1 => $this->instanceType,
            2 => $this->instanceCount,
            3 => $this->availabilityZone,
            4 => $this->availabilityZoneId,
            5 => $this->startDate,
            6 => $this->capacityBlockExtensionStartDate,
            7 => $this->capacityBlockExtensionEndDate,
            8 => $this->capacityBlockExtensionDurationHours,
            9 => $this->upfrontFee,
            10 => $this->currencyCode,
            11 => $this->tenancy,
            12 => $this->zoneType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityBlockExtensionOfferingId,
            $this->instanceType,
            $this->instanceCount,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->startDate,
            $this->capacityBlockExtensionStartDate,
            $this->capacityBlockExtensionEndDate,
            $this->capacityBlockExtensionDurationHours,
            $this->upfrontFee,
            $this->currencyCode,
            $this->tenancy,
            $this->zoneType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
