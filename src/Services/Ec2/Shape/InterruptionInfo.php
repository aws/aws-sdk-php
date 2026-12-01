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
 * Contains information about how and when instances in an interruptible reservation can be terminated when capacity is
 * reclaimed.
 */
final class InterruptionInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InterruptionInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_INTERRUPTION_TYPE;

    public readonly ?InterruptionType $interruptionType;

    /**
     * @param ?string $sourceCapacityReservationId The ID of the source Capacity Reservation from which the interruptible
     *        reservation was created.
     * @param ?InterruptionType $interruptionType The interruption type that determines how instances are terminated when
     *        capacity is reclaimed.
     */
    public function __construct(
        public readonly ?string $sourceCapacityReservationId = null,
        InterruptionType|string|null $interruptionType = null
    ) {
        $this->interruptionType = $interruptionType === null || $interruptionType instanceof InterruptionType ? $interruptionType : InterruptionType::fromValue($interruptionType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::interruptionInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_INTERRUPTION_TYPE = $m[1];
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
        if (isset($this->sourceCapacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_CAPACITY_RESERVATION_ID, $this->sourceCapacityReservationId, 0);
        }
        if (isset($this->interruptionType)) {
            $serializer->serializeString(self::$SCHEMA_INTERRUPTION_TYPE, $this->interruptionType->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceCapacityReservationId,
            1 => $this->interruptionType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceCapacityReservationId,
            $this->interruptionType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
