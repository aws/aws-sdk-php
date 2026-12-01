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
 * Describes the recurring schedule for a Scheduled Instance.
 */
final class ScheduledInstanceRecurrence implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ScheduledInstanceRecurrence';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FREQUENCY;
    private static Schema $SCHEMA_INTERVAL;
    private static Schema $SCHEMA_OCCURRENCE_DAY_SET;
    private static Schema $SCHEMA_OCCURRENCE_RELATIVE_TO_END;
    private static Schema $SCHEMA_OCCURRENCE_UNIT;

    /**
     * @param ?string $frequency The frequency (Daily, Weekly, or Monthly).
     * @param ?int $interval The interval quantity. The interval unit depends on the value of frequency. For example, every
     *        2 weeks or every 2 months.
     * @param list<int>|null $occurrenceDaySet
     * @param ?bool $occurrenceRelativeToEnd Indicates whether the occurrence is relative to the end of the specified week
     *        or month.
     * @param ?string $occurrenceUnit The unit for occurrenceDaySet (DayOfWeek or DayOfMonth).
     */
    public function __construct(
        public readonly ?string $frequency = null,
        public readonly ?int $interval = null,
        public readonly ?array $occurrenceDaySet = null,
        public readonly ?bool $occurrenceRelativeToEnd = null,
        public readonly ?string $occurrenceUnit = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scheduledInstanceRecurrence();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FREQUENCY = $m[0];
        self::$SCHEMA_INTERVAL = $m[1];
        self::$SCHEMA_OCCURRENCE_DAY_SET = $m[2];
        self::$SCHEMA_OCCURRENCE_RELATIVE_TO_END = $m[3];
        self::$SCHEMA_OCCURRENCE_UNIT = $m[4];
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
        if (isset($this->frequency)) {
            $serializer->serializeString(self::$SCHEMA_FREQUENCY, $this->frequency, 0);
        }
        if (isset($this->interval)) {
            $serializer->serializeInteger(self::$SCHEMA_INTERVAL, $this->interval, 1);
        }
        if (isset($this->occurrenceDaySet)) {
            $serializer->serializeList(self::$SCHEMA_OCCURRENCE_DAY_SET, $this->occurrenceDaySet, 2);
        }
        if (isset($this->occurrenceRelativeToEnd)) {
            $serializer->serializeBoolean(self::$SCHEMA_OCCURRENCE_RELATIVE_TO_END, $this->occurrenceRelativeToEnd, 3);
        }
        if (isset($this->occurrenceUnit)) {
            $serializer->serializeString(self::$SCHEMA_OCCURRENCE_UNIT, $this->occurrenceUnit, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->frequency,
            1 => $this->interval,
            2 => $this->occurrenceDaySet,
            3 => $this->occurrenceRelativeToEnd,
            4 => $this->occurrenceUnit,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->frequency,
            $this->interval,
            $this->occurrenceDaySet,
            $this->occurrenceRelativeToEnd,
            $this->occurrenceUnit
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
