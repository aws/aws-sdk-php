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
 * Describes the availability of capacity for a Capacity Reservation.
 */
final class CapacityReservationStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_TOTAL_CAPACITY;
    private static Schema $SCHEMA_TOTAL_AVAILABLE_CAPACITY;
    private static Schema $SCHEMA_TOTAL_UNAVAILABLE_CAPACITY;

    /**
     * @param ?string $capacityReservationId The ID of the Capacity Reservation.
     * @param ?int $totalCapacity The combined amount of Available and Unavailable capacity in the Capacity Reservation.
     * @param ?int $totalAvailableCapacity The remaining capacity. Indicates the amount of resources that can be launched
     *        into the Capacity Reservation.
     * @param ?int $totalUnavailableCapacity The used capacity. Indicates that the capacity is in use by resources that are
     *        running in the Capacity Reservation.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?int $totalCapacity = null,
        public readonly ?int $totalAvailableCapacity = null,
        public readonly ?int $totalUnavailableCapacity = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_TOTAL_CAPACITY = $m[1];
        self::$SCHEMA_TOTAL_AVAILABLE_CAPACITY = $m[2];
        self::$SCHEMA_TOTAL_UNAVAILABLE_CAPACITY = $m[3];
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
        if (isset($this->totalCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_CAPACITY, $this->totalCapacity, 1);
        }
        if (isset($this->totalAvailableCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_AVAILABLE_CAPACITY, $this->totalAvailableCapacity, 2);
        }
        if (isset($this->totalUnavailableCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_UNAVAILABLE_CAPACITY, $this->totalUnavailableCapacity, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->totalCapacity,
            2 => $this->totalAvailableCapacity,
            3 => $this->totalUnavailableCapacity,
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
            $this->totalCapacity,
            $this->totalAvailableCapacity,
            $this->totalUnavailableCapacity
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
