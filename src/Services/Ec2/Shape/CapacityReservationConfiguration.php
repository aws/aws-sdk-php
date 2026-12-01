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
 * Describes the configuration of a Capacity Reservation.
 */
final class CapacityReservationConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_RESERVATION_STATE;

    /**
     * @param ?int $instanceCount The number of instances in the Capacity Reservation.
     * @param ?string $reservationState The current state of the Capacity Reservation.
     */
    public function __construct(
        public readonly ?int $instanceCount = null,
        public readonly ?string $reservationState = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_COUNT = $m[0];
        self::$SCHEMA_RESERVATION_STATE = $m[1];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceCount,
            1 => $this->reservationState,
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
            $this->reservationState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
