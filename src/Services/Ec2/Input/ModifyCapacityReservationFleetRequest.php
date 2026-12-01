<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyCapacityReservationFleetRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyCapacityReservationFleetRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_FLEET_ID;
    private static Schema $SCHEMA_TOTAL_TARGET_CAPACITY;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_REMOVE_END_DATE;

    /**
     * @param ?string $capacityReservationFleetId The ID of the Capacity Reservation Fleet to modify.
     * @param ?int $totalTargetCapacity The total number of capacity units to be reserved by the Capacity Reservation Fleet.
     *        This value, together with the instance type weights that you assign to each instance type used by the Fleet
     * determine
     *        the number of instances for which the Fleet reserves capacity. Both values are based on units that make sense
     * for
     *        your workload. For more information, see Total target capacity in the Amazon EC2 User Guide.
     * @param ?float $endDate The date and time at which the Capacity Reservation Fleet expires. When the Capacity
     *        Reservation Fleet expires, its state changes to expired and all of the Capacity Reservations in the Fleet
     * expire. The
     *        Capacity Reservation Fleet expires within an hour after the specified time. For example, if you specify
     * 5/31/2019,
     *        13:30:55, the Capacity Reservation Fleet is guaranteed to expire between 13:30:55 and 14:30:55 on 5/31/2019.
     * You
     *        can't specify EndDate and RemoveEndDate in the same request.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?bool $removeEndDate Indicates whether to remove the end date from the Capacity Reservation Fleet. If you
     *        remove the end date, the Capacity Reservation Fleet does not expire and it remains active until you explicitly
     * cancel
     *        it using the CancelCapacityReservationFleet action. You can't specify RemoveEndDate and EndDate in the same
     * request.
     */
    public function __construct(
        public readonly ?string $capacityReservationFleetId = null,
        public readonly ?int $totalTargetCapacity = null,
        public readonly ?float $endDate = null,
        public readonly ?bool $dryRun = null,
        public readonly ?bool $removeEndDate = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyCapacityReservationFleetRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_FLEET_ID = $m[0];
        self::$SCHEMA_TOTAL_TARGET_CAPACITY = $m[1];
        self::$SCHEMA_END_DATE = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_REMOVE_END_DATE = $m[4];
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
        if (isset($this->totalTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_TARGET_CAPACITY, $this->totalTargetCapacity, 1);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->removeEndDate)) {
            $serializer->serializeBoolean(self::$SCHEMA_REMOVE_END_DATE, $this->removeEndDate, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationFleetId,
            1 => $this->totalTargetCapacity,
            2 => $this->endDate,
            3 => $this->dryRun,
            4 => $this->removeEndDate,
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
            $this->totalTargetCapacity,
            $this->endDate,
            $this->dryRun,
            $this->removeEndDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
