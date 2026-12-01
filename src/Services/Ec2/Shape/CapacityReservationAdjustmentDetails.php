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
 * Describes the configuration that a Capacity Reservation will have after a pending adjustment is applied.
 */
final class CapacityReservationAdjustmentDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationAdjustmentDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_COMMITMENT_END_DATE;
    private static Schema $SCHEMA_END_DATE_TYPE;
    private static Schema $SCHEMA_COMMITMENT_DURATION;

    /**
     * @param ?float $startDate The start date that the Capacity Reservation will have after the adjustment.
     * @param ?float $endDate The end date that the Capacity Reservation will have after the adjustment.
     * @param ?float $commitmentEndDate The date and time at which the commitment duration will expire after the adjustment.
     * @param ?string $endDateType Indicates the way in which the Capacity Reservation will end after the adjustment.
     *        Possible values are: unlimited - The Capacity Reservation remains active until you explicitly cancel it.
     * limited -
     *        The Capacity Reservation expires automatically at the date and time given by endDate.
     * @param ?int $commitmentDuration The commitment duration, in seconds, that the Capacity Reservation will have after
     *        the adjustment.
     */
    public function __construct(
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        public readonly ?float $commitmentEndDate = null,
        public readonly ?string $endDateType = null,
        public readonly ?int $commitmentDuration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationAdjustmentDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_START_DATE = $m[0];
        self::$SCHEMA_END_DATE = $m[1];
        self::$SCHEMA_COMMITMENT_END_DATE = $m[2];
        self::$SCHEMA_END_DATE_TYPE = $m[3];
        self::$SCHEMA_COMMITMENT_DURATION = $m[4];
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
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 0);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 1);
        }
        if (isset($this->commitmentEndDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_COMMITMENT_END_DATE, $this->commitmentEndDate, 2);
        }
        if (isset($this->endDateType)) {
            $serializer->serializeString(self::$SCHEMA_END_DATE_TYPE, $this->endDateType, 3);
        }
        if (isset($this->commitmentDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_COMMITMENT_DURATION, $this->commitmentDuration, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->startDate,
            1 => $this->endDate,
            2 => $this->commitmentEndDate,
            3 => $this->endDateType,
            4 => $this->commitmentDuration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->startDate,
            $this->endDate,
            $this->commitmentEndDate,
            $this->endDateType,
            $this->commitmentDuration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
