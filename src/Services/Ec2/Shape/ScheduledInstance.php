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
 * Describes a Scheduled Instance.
 */
final class ScheduledInstance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ScheduledInstance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_CREATE_DATE;
    private static Schema $SCHEMA_HOURLY_PRICE;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_NETWORK_PLATFORM;
    private static Schema $SCHEMA_NEXT_SLOT_START_TIME;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_PREVIOUS_SLOT_END_TIME;
    private static Schema $SCHEMA_RECURRENCE;
    private static Schema $SCHEMA_SCHEDULED_INSTANCE_ID;
    private static Schema $SCHEMA_SLOT_DURATION_IN_HOURS;
    private static Schema $SCHEMA_TERM_END_DATE;
    private static Schema $SCHEMA_TERM_START_DATE;
    private static Schema $SCHEMA_TOTAL_SCHEDULED_INSTANCE_HOURS;

    /**
     * @param ?string $availabilityZone The Availability Zone.
     * @param ?float $createDate The date when the Scheduled Instance was purchased.
     * @param ?string $hourlyPrice The hourly price for a single instance.
     * @param ?int $instanceCount The number of instances.
     * @param ?string $instanceType The instance type.
     * @param ?string $networkPlatform The network platform.
     * @param ?float $nextSlotStartTime The time for the next schedule to start.
     * @param ?string $platform The platform (Linux/UNIX or Windows).
     * @param ?float $previousSlotEndTime The time that the previous schedule ended or will end.
     * @param ?ScheduledInstanceRecurrence $recurrence The schedule recurrence.
     * @param ?string $scheduledInstanceId The Scheduled Instance ID.
     * @param ?int $slotDurationInHours The number of hours in the schedule.
     * @param ?float $termEndDate The end date for the Scheduled Instance.
     * @param ?float $termStartDate The start date for the Scheduled Instance.
     * @param ?int $totalScheduledInstanceHours The total number of hours for a single instance for the entire term.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?float $createDate = null,
        public readonly ?string $hourlyPrice = null,
        public readonly ?int $instanceCount = null,
        public readonly ?string $instanceType = null,
        public readonly ?string $networkPlatform = null,
        public readonly ?float $nextSlotStartTime = null,
        public readonly ?string $platform = null,
        public readonly ?float $previousSlotEndTime = null,
        public readonly ?ScheduledInstanceRecurrence $recurrence = null,
        public readonly ?string $scheduledInstanceId = null,
        public readonly ?int $slotDurationInHours = null,
        public readonly ?float $termEndDate = null,
        public readonly ?float $termStartDate = null,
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
        $s = Schemas::scheduledInstance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_CREATE_DATE = $m[1];
        self::$SCHEMA_HOURLY_PRICE = $m[2];
        self::$SCHEMA_INSTANCE_COUNT = $m[3];
        self::$SCHEMA_INSTANCE_TYPE = $m[4];
        self::$SCHEMA_NETWORK_PLATFORM = $m[5];
        self::$SCHEMA_NEXT_SLOT_START_TIME = $m[6];
        self::$SCHEMA_PLATFORM = $m[7];
        self::$SCHEMA_PREVIOUS_SLOT_END_TIME = $m[8];
        self::$SCHEMA_RECURRENCE = $m[9];
        self::$SCHEMA_SCHEDULED_INSTANCE_ID = $m[10];
        self::$SCHEMA_SLOT_DURATION_IN_HOURS = $m[11];
        self::$SCHEMA_TERM_END_DATE = $m[12];
        self::$SCHEMA_TERM_START_DATE = $m[13];
        self::$SCHEMA_TOTAL_SCHEDULED_INSTANCE_HOURS = $m[14];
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
        if (isset($this->createDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_DATE, $this->createDate, 1);
        }
        if (isset($this->hourlyPrice)) {
            $serializer->serializeString(self::$SCHEMA_HOURLY_PRICE, $this->hourlyPrice, 2);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 3);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 4);
        }
        if (isset($this->networkPlatform)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_PLATFORM, $this->networkPlatform, 5);
        }
        if (isset($this->nextSlotStartTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NEXT_SLOT_START_TIME, $this->nextSlotStartTime, 6);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform, 7);
        }
        if (isset($this->previousSlotEndTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_PREVIOUS_SLOT_END_TIME, $this->previousSlotEndTime, 8);
        }
        if (isset($this->recurrence)) {
            $serializer->serializeStruct(self::$SCHEMA_RECURRENCE, $this->recurrence, 9);
        }
        if (isset($this->scheduledInstanceId)) {
            $serializer->serializeString(self::$SCHEMA_SCHEDULED_INSTANCE_ID, $this->scheduledInstanceId, 10);
        }
        if (isset($this->slotDurationInHours)) {
            $serializer->serializeInteger(self::$SCHEMA_SLOT_DURATION_IN_HOURS, $this->slotDurationInHours, 11);
        }
        if (isset($this->termEndDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TERM_END_DATE, $this->termEndDate, 12);
        }
        if (isset($this->termStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TERM_START_DATE, $this->termStartDate, 13);
        }
        if (isset($this->totalScheduledInstanceHours)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_SCHEDULED_INSTANCE_HOURS, $this->totalScheduledInstanceHours, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->createDate,
            2 => $this->hourlyPrice,
            3 => $this->instanceCount,
            4 => $this->instanceType,
            5 => $this->networkPlatform,
            6 => $this->nextSlotStartTime,
            7 => $this->platform,
            8 => $this->previousSlotEndTime,
            9 => $this->recurrence,
            10 => $this->scheduledInstanceId,
            11 => $this->slotDurationInHours,
            12 => $this->termEndDate,
            13 => $this->termStartDate,
            14 => $this->totalScheduledInstanceHours,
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
            $this->createDate,
            $this->hourlyPrice,
            $this->instanceCount,
            $this->instanceType,
            $this->networkPlatform,
            $this->nextSlotStartTime,
            $this->platform,
            $this->previousSlotEndTime,
            $this->recurrence,
            $this->scheduledInstanceId,
            $this->slotDurationInHours,
            $this->termEndDate,
            $this->termStartDate,
            $this->totalScheduledInstanceHours
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
