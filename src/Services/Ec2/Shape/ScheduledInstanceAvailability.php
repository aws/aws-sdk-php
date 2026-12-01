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
 * Describes a schedule that is available for your Scheduled Instances.
 */
final class ScheduledInstanceAvailability implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ScheduledInstanceAvailability';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABLE_INSTANCE_COUNT;
    private static Schema $SCHEMA_FIRST_SLOT_START_TIME;
    private static Schema $SCHEMA_HOURLY_PRICE;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_MAX_TERM_DURATION_IN_DAYS;
    private static Schema $SCHEMA_MIN_TERM_DURATION_IN_DAYS;
    private static Schema $SCHEMA_NETWORK_PLATFORM;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_PURCHASE_TOKEN;
    private static Schema $SCHEMA_RECURRENCE;
    private static Schema $SCHEMA_SLOT_DURATION_IN_HOURS;
    private static Schema $SCHEMA_TOTAL_SCHEDULED_INSTANCE_HOURS;

    /**
     * @param ?string $availabilityZone The Availability Zone.
     * @param ?int $availableInstanceCount The number of available instances.
     * @param ?float $firstSlotStartTime The time period for the first schedule to start.
     * @param ?string $hourlyPrice The hourly price for a single instance.
     * @param ?string $instanceType The instance type. You can specify one of the C3, C4, M4, or R3 instance types.
     * @param ?int $maxTermDurationInDays The maximum term. The only possible value is 365 days.
     * @param ?int $minTermDurationInDays The minimum term. The only possible value is 365 days.
     * @param ?string $networkPlatform The network platform.
     * @param ?string $platform The platform (Linux/UNIX or Windows).
     * @param ?string $purchaseToken The purchase token. This token expires in two hours.
     * @param ?ScheduledInstanceRecurrence $recurrence The schedule recurrence.
     * @param ?int $slotDurationInHours The number of hours in the schedule.
     * @param ?int $totalScheduledInstanceHours The total number of hours for a single instance for the entire term.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?int $availableInstanceCount = null,
        public readonly ?float $firstSlotStartTime = null,
        public readonly ?string $hourlyPrice = null,
        public readonly ?string $instanceType = null,
        public readonly ?int $maxTermDurationInDays = null,
        public readonly ?int $minTermDurationInDays = null,
        public readonly ?string $networkPlatform = null,
        public readonly ?string $platform = null,
        public readonly ?string $purchaseToken = null,
        public readonly ?ScheduledInstanceRecurrence $recurrence = null,
        public readonly ?int $slotDurationInHours = null,
        public readonly ?int $totalScheduledInstanceHours = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scheduledInstanceAvailability();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_AVAILABLE_INSTANCE_COUNT = $m[1];
        self::$SCHEMA_FIRST_SLOT_START_TIME = $m[2];
        self::$SCHEMA_HOURLY_PRICE = $m[3];
        self::$SCHEMA_INSTANCE_TYPE = $m[4];
        self::$SCHEMA_MAX_TERM_DURATION_IN_DAYS = $m[5];
        self::$SCHEMA_MIN_TERM_DURATION_IN_DAYS = $m[6];
        self::$SCHEMA_NETWORK_PLATFORM = $m[7];
        self::$SCHEMA_PLATFORM = $m[8];
        self::$SCHEMA_PURCHASE_TOKEN = $m[9];
        self::$SCHEMA_RECURRENCE = $m[10];
        self::$SCHEMA_SLOT_DURATION_IN_HOURS = $m[11];
        self::$SCHEMA_TOTAL_SCHEDULED_INSTANCE_HOURS = $m[12];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 0);
        }
        if (isset($this->availableInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_AVAILABLE_INSTANCE_COUNT, $this->availableInstanceCount, 1);
        }
        if (isset($this->firstSlotStartTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_FIRST_SLOT_START_TIME, $this->firstSlotStartTime, 2);
        }
        if (isset($this->hourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_HOURLY_PRICE, $this->hourlyPrice, 3);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 4);
        }
        if (isset($this->maxTermDurationInDays)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_TERM_DURATION_IN_DAYS, $this->maxTermDurationInDays, 5);
        }
        if (isset($this->minTermDurationInDays)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN_TERM_DURATION_IN_DAYS, $this->minTermDurationInDays, 6);
        }
        if (isset($this->networkPlatform)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_PLATFORM, $this->networkPlatform, 7);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform, 8);
        }
        if (isset($this->purchaseToken)) {
            $serializer->serializeString(self::$SCHEMA_PURCHASE_TOKEN, $this->purchaseToken, 9);
        }
        if (isset($this->recurrence)) {
            $serializer->serializeStruct(self::$SCHEMA_RECURRENCE, $this->recurrence, 10);
        }
        if (isset($this->slotDurationInHours)) {
            $serializer->serializeInteger(self::$SCHEMA_SLOT_DURATION_IN_HOURS, $this->slotDurationInHours, 11);
        }
        if (isset($this->totalScheduledInstanceHours)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_SCHEDULED_INSTANCE_HOURS, $this->totalScheduledInstanceHours, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->availableInstanceCount,
            2 => $this->firstSlotStartTime,
            3 => $this->hourlyPrice,
            4 => $this->instanceType,
            5 => $this->maxTermDurationInDays,
            6 => $this->minTermDurationInDays,
            7 => $this->networkPlatform,
            8 => $this->platform,
            9 => $this->purchaseToken,
            10 => $this->recurrence,
            11 => $this->slotDurationInHours,
            12 => $this->totalScheduledInstanceHours,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZone,
            $this->availableInstanceCount,
            $this->firstSlotStartTime,
            $this->hourlyPrice,
            $this->instanceType,
            $this->maxTermDurationInDays,
            $this->minTermDurationInDays,
            $this->networkPlatform,
            $this->platform,
            $this->purchaseToken,
            $this->recurrence,
            $this->slotDurationInHours,
            $this->totalScheduledInstanceHours
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
