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
 * Describes the configuration that a Capacity Reservation has at the time a modification quote is generated.
 */
final class ModificationQuoteCurrentConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModificationQuoteCurrentConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_RESERVATION_STATE;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_ORIGINAL_START_DATE;

    /**
     * @param ?int $instanceCount The number of instances in the Capacity Reservation.
     * @param ?string $reservationState The current state of the Capacity Reservation.
     * @param ?float $startDate The start date that the Capacity Reservation has before the quoted modification is applied.
     * @param ?float $originalStartDate The start date that the Capacity Reservation was originally requested with. This
     *        value does not change when you push out the start date.
     */
    public function __construct(
        public readonly ?int $instanceCount = null,
        public readonly ?string $reservationState = null,
        public readonly ?float $startDate = null,
        public readonly ?float $originalStartDate = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modificationQuoteCurrentConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_COUNT = $m[0];
        self::$SCHEMA_RESERVATION_STATE = $m[1];
        self::$SCHEMA_START_DATE = $m[2];
        self::$SCHEMA_ORIGINAL_START_DATE = $m[3];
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
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 0);
        }
        if (isset($this->reservationState)) {
            $serializer->serializeString(self::$SCHEMA_RESERVATION_STATE, $this->reservationState, 1);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 2);
        }
        if (isset($this->originalStartDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ORIGINAL_START_DATE, $this->originalStartDate, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceCount,
            1 => $this->reservationState,
            2 => $this->startDate,
            3 => $this->originalStartDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceCount,
            $this->reservationState,
            $this->startDate,
            $this->originalStartDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
