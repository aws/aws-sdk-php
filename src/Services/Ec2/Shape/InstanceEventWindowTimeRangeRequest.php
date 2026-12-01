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
 * The start day and time and the end day and time of the time range, in UTC.
 */
final class InstanceEventWindowTimeRangeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceEventWindowTimeRangeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_START_WEEK_DAY;
    private static Schema $SCHEMA_START_HOUR;
    private static Schema $SCHEMA_END_WEEK_DAY;
    private static Schema $SCHEMA_END_HOUR;

    public readonly ?WeekDay $startWeekDay;
    public readonly ?WeekDay $endWeekDay;

    /**
     * @param ?WeekDay $startWeekDay The day on which the time range begins.
     * @param ?int $startHour The hour when the time range begins.
     * @param ?WeekDay $endWeekDay The day on which the time range ends.
     * @param ?int $endHour The hour when the time range ends.
     */
    public function __construct(
        WeekDay|string|null $startWeekDay = null,
        public readonly ?int $startHour = null,
        WeekDay|string|null $endWeekDay = null,
        public readonly ?int $endHour = null
    ) {
        $this->startWeekDay = $startWeekDay === null || $startWeekDay instanceof WeekDay ? $startWeekDay : WeekDay::fromValue($startWeekDay);
        $this->endWeekDay = $endWeekDay === null || $endWeekDay instanceof WeekDay ? $endWeekDay : WeekDay::fromValue($endWeekDay);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceEventWindowTimeRangeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_START_WEEK_DAY = $m[0];
        self::$SCHEMA_START_HOUR = $m[1];
        self::$SCHEMA_END_WEEK_DAY = $m[2];
        self::$SCHEMA_END_HOUR = $m[3];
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
        if (isset($this->startWeekDay)) {
            $serializer->serializeString(self::$SCHEMA_START_WEEK_DAY, $this->startWeekDay->value, 0);
        }
        if (isset($this->startHour)) {
            $serializer->serializeInteger(self::$SCHEMA_START_HOUR, $this->startHour, 1);
        }
        if (isset($this->endWeekDay)) {
            $serializer->serializeString(self::$SCHEMA_END_WEEK_DAY, $this->endWeekDay->value, 2);
        }
        if (isset($this->endHour)) {
            $serializer->serializeInteger(self::$SCHEMA_END_HOUR, $this->endHour, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->startWeekDay,
            1 => $this->startHour,
            2 => $this->endWeekDay,
            3 => $this->endHour,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->startWeekDay,
            $this->startHour,
            $this->endWeekDay,
            $this->endHour
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
