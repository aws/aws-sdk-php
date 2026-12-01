<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityReservation;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateCapacityReservationBySplittingResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateCapacityReservationBySplittingResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_CAPACITY_RESERVATION;
    private static Schema $SCHEMA_DESTINATION_CAPACITY_RESERVATION;
    private static Schema $SCHEMA_INSTANCE_COUNT;

    /**
     * @param ?CapacityReservation $sourceCapacityReservation Information about the source Capacity Reservation.
     * @param ?CapacityReservation $destinationCapacityReservation Information about the destination Capacity Reservation.
     * @param ?int $instanceCount The number of instances in the new Capacity Reservation. The number of instances in the
     *        source Capacity Reservation was reduced by this amount.
     */
    public function __construct(
        public readonly ?CapacityReservation $sourceCapacityReservation = null,
        public readonly ?CapacityReservation $destinationCapacityReservation = null,
        public readonly ?int $instanceCount = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createCapacityReservationBySplittingResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_CAPACITY_RESERVATION = $m[0];
        self::$SCHEMA_DESTINATION_CAPACITY_RESERVATION = $m[1];
        self::$SCHEMA_INSTANCE_COUNT = $m[2];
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
        if (isset($this->sourceCapacityReservation)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_CAPACITY_RESERVATION, $this->sourceCapacityReservation, 0);
        }
        if (isset($this->destinationCapacityReservation)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_CAPACITY_RESERVATION, $this->destinationCapacityReservation, 1);
        }
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceCapacityReservation,
            1 => $this->destinationCapacityReservation,
            2 => $this->instanceCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceCapacityReservation,
            $this->destinationCapacityReservation,
            $this->instanceCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
