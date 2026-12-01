<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\InterruptibleCapacityReservationAllocationStatus;
use Aws\Services\Ec2\Shape\InterruptionType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateInterruptibleCapacityReservationAllocationResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateInterruptibleCapacityReservationAllocationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_TARGET_INSTANCE_COUNT;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_INTERRUPTION_TYPE;

    public readonly ?InterruptibleCapacityReservationAllocationStatus $status;
    public readonly ?InterruptionType $interruptionType;

    /**
     * @param ?string $sourceCapacityReservationId The ID of the source Capacity Reservation from which the interruptible
     *        Capacity Reservation was created.
     * @param ?int $targetInstanceCount The number of instances allocated to the interruptible reservation.
     * @param ?InterruptibleCapacityReservationAllocationStatus $status The current status of the allocation request
     *        (creating, active, updating).
     * @param ?InterruptionType $interruptionType The type of interruption applied to the interruptible reservation.
     */
    public function __construct(
        public readonly ?string $sourceCapacityReservationId = null,
        public readonly ?int $targetInstanceCount = null,
        InterruptibleCapacityReservationAllocationStatus|string|null $status = null,
        InterruptionType|string|null $interruptionType = null
    ) {
        $this->status = $status === null || $status instanceof InterruptibleCapacityReservationAllocationStatus ? $status : InterruptibleCapacityReservationAllocationStatus::fromValue($status);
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
        $s = Schemas::createInterruptibleCapacityReservationAllocationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_TARGET_INSTANCE_COUNT = $m[1];
        self::$SCHEMA_STATUS = $m[2];
        self::$SCHEMA_INTERRUPTION_TYPE = $m[3];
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
        if (isset($this->targetInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_INSTANCE_COUNT, $this->targetInstanceCount, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 2);
        }
        if (isset($this->interruptionType)) {
            $serializer->serializeString(self::$SCHEMA_INTERRUPTION_TYPE, $this->interruptionType->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceCapacityReservationId,
            1 => $this->targetInstanceCount,
            2 => $this->status,
            3 => $this->interruptionType,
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
            $this->targetInstanceCount,
            $this->status,
            $this->interruptionType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
