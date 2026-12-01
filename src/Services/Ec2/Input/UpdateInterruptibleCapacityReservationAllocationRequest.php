<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ZeroSizePreference;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UpdateInterruptibleCapacityReservationAllocationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UpdateInterruptibleCapacityReservationAllocationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_ID;
    private static Schema $SCHEMA_TARGET_INSTANCE_COUNT;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ZERO_SIZE_PREFERENCE;

    public readonly ?ZeroSizePreference $zeroSizePreference;

    /**
     * @param ?string $capacityReservationId The ID of the source Capacity Reservation containing the interruptible
     *        allocation to modify.
     * @param ?int $targetInstanceCount The new number of instances to allocate. Enter a higher number to add more capacity
     *        to share, or a lower number to reclaim capacity to your source Capacity Reservation.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response.
     * @param ?ZeroSizePreference $zeroSizePreference Specifies the updated behavior for the interruptible Capacity
     *        Reservation when you reduce its allocation to zero instances. Specify retain to keep the interruptible
     * Capacity
     *        Reservation active at zero capacity so that you can allocate instances to it again later. Specify default to
     * cancel
     *        the interruptible Capacity Reservation and return the capacity to your source Capacity Reservation.
     */
    public function __construct(
        public readonly ?string $capacityReservationId = null,
        public readonly ?int $targetInstanceCount = null,
        public readonly ?bool $dryRun = null,
        ZeroSizePreference|string|null $zeroSizePreference = null
    ) {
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
        $s = Schemas::updateInterruptibleCapacityReservationAllocationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_ID = $m[0];
        self::$SCHEMA_TARGET_INSTANCE_COUNT = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_ZERO_SIZE_PREFERENCE = $m[3];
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
        if (isset($this->targetInstanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_INSTANCE_COUNT, $this->targetInstanceCount, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->zeroSizePreference)) {
            $serializer->serializeString(self::$SCHEMA_ZERO_SIZE_PREFERENCE, $this->zeroSizePreference->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationId,
            1 => $this->targetInstanceCount,
            2 => $this->dryRun,
            3 => $this->zeroSizePreference,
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
            $this->targetInstanceCount,
            $this->dryRun,
            $this->zeroSizePreference
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
