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
 * Represents the allocation of capacity from a source reservation to an interruptible reservation, tracking current and
 * target instance counts for allocation management.
 */
final class InterruptibleCapacityAllocation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InterruptibleCapacityAllocation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_TARGET_INSTANCE_COUNT;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_INTERRUPTIBLE_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_INTERRUPTION_TYPE;
    private static Schema $SCHEMA_ZERO_SIZE_PREFERENCE;

    public readonly ?InterruptibleCapacityReservationAllocationStatus $status;
    public readonly ?InterruptionType $interruptionType;
    public readonly ?ZeroSizePreference $zeroSizePreference;

    /**
     * @param ?int $instanceCount The current number of instances allocated to the interruptible reservation.
     * @param ?int $targetInstanceCount After your modify request, the requested number of instances allocated to
     *        interruptible reservation.
     * @param ?InterruptibleCapacityReservationAllocationStatus $status The current status of the allocation (updating
     *        during reclamation, active when complete).
     * @param ?string $interruptibleCapacityReservationId The ID of the interruptible Capacity Reservation created from the
     *        allocation.
     * @param ?InterruptionType $interruptionType The type of interruption policy applied to the interruptible reservation.
     * @param ?ZeroSizePreference $zeroSizePreference Specifies how Amazon EC2 handles the interruptible Capacity
     *        Reservation when you reduce its allocation to zero instances. A value of retain keeps the interruptible
     * Capacity
     *        Reservation active at zero capacity so that you can allocate instances to it again later. A value of default
     * cancels
     *        the interruptible Capacity Reservation and returns the capacity to your source Capacity Reservation.
     */
    public function __construct(
        public readonly ?int $instanceCount = null,
        public readonly ?int $targetInstanceCount = null,
        InterruptibleCapacityReservationAllocationStatus|string|null $status = null,
        public readonly ?string $interruptibleCapacityReservationId = null,
        InterruptionType|string|null $interruptionType = null,
        ZeroSizePreference|string|null $zeroSizePreference = null
    ) {
        $this->status = $status === null || $status instanceof InterruptibleCapacityReservationAllocationStatus ? $status : InterruptibleCapacityReservationAllocationStatus::fromValue($status);
        $this->interruptionType = $interruptionType === null || $interruptionType instanceof InterruptionType ? $interruptionType : InterruptionType::fromValue($interruptionType);
        $this->zeroSizePreference = $zeroSizePreference === null || $zeroSizePreference instanceof ZeroSizePreference ? $zeroSizePreference : ZeroSizePreference::fromValue($zeroSizePreference);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::interruptibleCapacityAllocation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_COUNT = $m[0];
        self::$SCHEMA_TARGET_INSTANCE_COUNT = $m[1];
        self::$SCHEMA_STATUS = $m[2];
        self::$SCHEMA_INTERRUPTIBLE_CAPACITY_RESERVATION_ID = $m[3];
        self::$SCHEMA_INTERRUPTION_TYPE = $m[4];
        self::$SCHEMA_ZERO_SIZE_PREFERENCE = $m[5];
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
        if (isset($this->targetInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_INSTANCE_COUNT, $this->targetInstanceCount, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 2);
        }
        if (isset($this->interruptibleCapacityReservationId)) {
            $serializer->serializeString(self::$SCHEMA_INTERRUPTIBLE_CAPACITY_RESERVATION_ID, $this->interruptibleCapacityReservationId, 3);
        }
        if (isset($this->interruptionType)) {
            $serializer->serializeString(self::$SCHEMA_INTERRUPTION_TYPE, $this->interruptionType->value, 4);
        }
        if (isset($this->zeroSizePreference)) {
            $serializer->serializeString(self::$SCHEMA_ZERO_SIZE_PREFERENCE, $this->zeroSizePreference->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceCount,
            1 => $this->targetInstanceCount,
            2 => $this->status,
            3 => $this->interruptibleCapacityReservationId,
            4 => $this->interruptionType,
            5 => $this->zeroSizePreference,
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
            $this->targetInstanceCount,
            $this->status,
            $this->interruptibleCapacityReservationId,
            $this->interruptionType,
            $this->zeroSizePreference
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
