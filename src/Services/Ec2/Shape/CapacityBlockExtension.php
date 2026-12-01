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
 * Describes a Capacity Block extension. With an extension, you can extend the duration of time for an existing Capacity
 * Block.
 */
final class CapacityBlockExtension implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityBlockExtension';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_OFFERING_ID;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_STATUS;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_PURCHASE_DATE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_START_DATE;
    private static Schema $SCHEMA_CAPACITY_BLOCK_EXTENSION_END_DATE;
    private static Schema $SCHEMA_UPFRONT_FEE;
    private static Schema $SCHEMA_CURRENCY_CODE;
    private static Schema $SCHEMA_ZONE_TYPE;

    public readonly ?CapacityBlockExtensionStatus $capacityBlockExtensionStatus;

    /**
     * @param ?string $capacityReservationId The reservation ID of the Capacity Block extension.
     * @param ?string $instanceType The instance type of the Capacity Block extension.
     * @param ?int $instanceCount The number of instances in the Capacity Block extension.
     * @param ?string $availabilityZone The Availability Zone of the Capacity Block extension.
     * @param ?string $availabilityZoneId The Availability Zone ID of the Capacity Block extension.
     * @param ?string $capacityBlockExtensionOfferingId The ID of the Capacity Block extension offering.
     * @param ?int $capacityBlockExtensionDurationHours The duration of the Capacity Block extension in hours.
     * @param ?CapacityBlockExtensionStatus $capacityBlockExtensionStatus The status of the Capacity Block extension. A
     *        Capacity Block extension can have one of the following statuses: payment-pending - The Capacity Block
     * extension
     *        payment is processing. If your payment can't be processed within 12 hours, the Capacity Block extension is
     * failed.
     *        payment-failed - Payment for the Capacity Block extension request was not successful. payment-succeeded -
     * Payment for
     *        the Capacity Block extension request was successful. You receive an invoice that reflects the one-time upfront
     *        payment. In the invoice, you can associate the paid amount with the Capacity Block reservation ID.
     * @param ?float $capacityBlockExtensionPurchaseDate The date when the Capacity Block extension was purchased.
     * @param ?float $capacityBlockExtensionStartDate The start date of the Capacity Block extension.
     * @param ?float $capacityBlockExtensionEndDate The end date of the Capacity Block extension.
     * @param ?string $upfrontFee The total price to be paid up front.
     * @param ?string $currencyCode The currency of the payment for the Capacity Block extension.
     * @param ?string $zoneType The type of zone where the Capacity Block extension is located.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?string $instanceType = null,
        public readonly ?int $instanceCount = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $capacityBlockExtensionOfferingId = null,
        public readonly ?int $capacityBlockExtensionDurationHours = null,
        CapacityBlockExtensionStatus|string|null $capacityBlockExtensionStatus = null,
        public readonly ?float $capacityBlockExtensionPurchaseDate = null,
        public readonly ?float $capacityBlockExtensionStartDate = null,
        public readonly ?float $capacityBlockExtensionEndDate = null,
        public readonly ?string $upfrontFee = null,
        public readonly ?string $currencyCode = null,
        public readonly ?string $zoneType = null
    ) {
        $this->capacityBlockExtensionStatus = $capacityBlockExtensionStatus === null || $capacityBlockExtensionStatus instanceof CapacityBlockExtensionStatus ? $capacityBlockExtensionStatus : CapacityBlockExtensionStatus::fromValue($capacityBlockExtensionStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityBlockExtension();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_INSTANCE_TYPE = $m[1];
        self::$SCHEMA_INSTANCE_COUNT = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[4];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_OFFERING_ID = $m[5];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS = $m[6];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_STATUS = $m[7];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_PURCHASE_DATE = $m[8];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_START_DATE = $m[9];
        self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_END_DATE = $m[10];
        self::$SCHEMA_UPFRONT_FEE = $m[11];
        self::$SCHEMA_CURRENCY_CODE = $m[12];
        self::$SCHEMA_ZONE_TYPE = $m[13];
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
        if (isset($this->capacityBlockExtensionOfferingId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_OFFERING_ID, $this->capacityBlockExtensionOfferingId, 5);
        }
        if (isset($this->capacityBlockExtensionDurationHours)) {
            $serializer->serializeInteger(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_DURATION_HOURS, $this->capacityBlockExtensionDurationHours, 6);
        }
        if (isset($this->capacityBlockExtensionStatus)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_STATUS, $this->capacityBlockExtensionStatus->value, 7);
        }
        if (isset($this->capacityBlockExtensionPurchaseDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_PURCHASE_DATE, $this->capacityBlockExtensionPurchaseDate, 8);
        }
        if (isset($this->capacityBlockExtensionStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_START_DATE, $this->capacityBlockExtensionStartDate, 9);
        }
        if (isset($this->capacityBlockExtensionEndDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CAPACITY_BLOCK_EXTENSION_END_DATE, $this->capacityBlockExtensionEndDate, 10);
        }
        if (isset($this->upfrontFee)) {
            $serializer->serializeString(self::$SCHEMA_UPFRONT_FEE, $this->upfrontFee, 11);
        }
        if (isset($this->currencyCode)) {
            $serializer->serializeString(self::$SCHEMA_CURRENCY_CODE, $this->currencyCode, 12);
        }
        if (isset($this->zoneType)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_TYPE, $this->zoneType, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->instanceType,
            2 => $this->instanceCount,
            3 => $this->availabilityZone,
            4 => $this->availabilityZoneId,
            5 => $this->capacityBlockExtensionOfferingId,
            6 => $this->capacityBlockExtensionDurationHours,
            7 => $this->capacityBlockExtensionStatus,
            8 => $this->capacityBlockExtensionPurchaseDate,
            9 => $this->capacityBlockExtensionStartDate,
            10 => $this->capacityBlockExtensionEndDate,
            11 => $this->upfrontFee,
            12 => $this->currencyCode,
            13 => $this->zoneType,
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
            $this->instanceType,
            $this->instanceCount,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->capacityBlockExtensionOfferingId,
            $this->capacityBlockExtensionDurationHours,
            $this->capacityBlockExtensionStatus,
            $this->capacityBlockExtensionPurchaseDate,
            $this->capacityBlockExtensionStartDate,
            $this->capacityBlockExtensionEndDate,
            $this->upfrontFee,
            $this->currencyCode,
            $this->zoneType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
