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
 * Describes a Capacity Reservation Fleet that could not be cancelled.
 */
final class FailedCapacityReservationFleetCancellationResult implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FailedCapacityReservationFleetCancellationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_FLEET_ID;
    private static Schema $SCHEMA_CANCEL_CAPACITY_RESERVATION_FLEET_ERROR;

    /**
     * @param ?string $capacityReservationFleetId The ID of the Capacity Reservation Fleet that could not be cancelled.
     * @param ?CancelCapacityReservationFleetError $cancelCapacityReservationFleetError Information about the Capacity
     *        Reservation Fleet cancellation error.
     */
    public function __construct(
        public readonly ?string $capacityReservationFleetId = null,
        public readonly ?CancelCapacityReservationFleetError $cancelCapacityReservationFleetError = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::failedCapacityReservationFleetCancellationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ID = $m[0];
        self::$SCHEMA_CANCEL_CAPACITY_RESERVATION_FLEET_ERROR = $m[1];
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
        if (isset($this->capacityReservationFleetId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ID, $this->capacityReservationFleetId, 0);
        }
        if (isset($this->cancelCapacityReservationFleetError)) {
            $serializer->serializeStruct(self::$SCHEMA_CANCEL_CAPACITY_RESERVATION_FLEET_ERROR, $this->cancelCapacityReservationFleetError, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationFleetId,
            1 => $this->cancelCapacityReservationFleetError,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityReservationFleetId,
            $this->cancelCapacityReservationFleetError
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
