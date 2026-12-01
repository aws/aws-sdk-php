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
 * Describes the availability of capacity for a Capacity Block.
 */
final class CapacityBlockStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityBlockStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_BLOCK_ID;
    private static Schema $SCHEMA_INTERCONNECT_STATUS;
    private static Schema $SCHEMA_TOTAL_CAPACITY;
    private static Schema $SCHEMA_TOTAL_AVAILABLE_CAPACITY;
    private static Schema $SCHEMA_TOTAL_UNAVAILABLE_CAPACITY;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_STATUSES;

    public readonly ?CapacityBlockInterconnectStatus $interconnectStatus;

    /**
     * @param ?string $capacityBlockId The ID of the Capacity Block.
     * @param ?CapacityBlockInterconnectStatus $interconnectStatus The status of the high-bandwidth accelerator
     *        interconnect. Possible states include: ok the accelerator interconnect is healthy. impaired - accelerator
     *        interconnect communication is impaired. insufficient-data - insufficient data to determine accelerator
     * interconnect
     *        status.
     * @param ?int $totalCapacity The combined amount of Available and Unavailable capacity in the Capacity Block.
     * @param ?int $totalAvailableCapacity The remaining capacity. Indicates the number of resources that can be launched
     *        into the Capacity Block.
     * @param ?int $totalUnavailableCapacity The unavailable capacity. Indicates the instance capacity that is unavailable
     *        for use due to a system status check failure.
     * @param list<\Aws\Services\Ec2\Shape\CapacityReservationStatus>|null $capacityReservationStatuses
     */
    public function __construct(
        public readonly ?string $capacityBlockId = null,
        CapacityBlockInterconnectStatus|string|null $interconnectStatus = null,
        public readonly ?int $totalCapacity = null,
        public readonly ?int $totalAvailableCapacity = null,
        public readonly ?int $totalUnavailableCapacity = null,
        public readonly ?array $capacityReservationStatuses = null
    ) {
        $this->interconnectStatus = $interconnectStatus === null || $interconnectStatus instanceof CapacityBlockInterconnectStatus ? $interconnectStatus : CapacityBlockInterconnectStatus::fromValue($interconnectStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityBlockStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_BLOCK_ID = $m[0];
        self::$SCHEMA_INTERCONNECT_STATUS = $m[1];
        self::$SCHEMA_TOTAL_CAPACITY = $m[2];
        self::$SCHEMA_TOTAL_AVAILABLE_CAPACITY = $m[3];
        self::$SCHEMA_TOTAL_UNAVAILABLE_CAPACITY = $m[4];
        self::$SCHEMA_CAPACITY_RESERVATION_STATUSES = $m[5];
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
        if (isset($this->capacityBlockId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_BLOCK_ID, $this->capacityBlockId, 0);
        }
        if (isset($this->interconnectStatus)) {
            $serializer->serializeString(self::$SCHEMA_INTERCONNECT_STATUS, $this->interconnectStatus->value, 1);
        }
        if (isset($this->totalCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_CAPACITY, $this->totalCapacity, 2);
        }
        if (isset($this->totalAvailableCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_AVAILABLE_CAPACITY, $this->totalAvailableCapacity, 3);
        }
        if (isset($this->totalUnavailableCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_UNAVAILABLE_CAPACITY, $this->totalUnavailableCapacity, 4);
        }
        if (isset($this->capacityReservationStatuses)) {
            $serializer->serializeList(self::$SCHEMA_CAPACITY_RESERVATION_STATUSES, $this->capacityReservationStatuses, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityBlockId,
            1 => $this->interconnectStatus,
            2 => $this->totalCapacity,
            3 => $this->totalAvailableCapacity,
            4 => $this->totalUnavailableCapacity,
            5 => $this->capacityReservationStatuses,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityBlockId,
            $this->interconnectStatus,
            $this->totalCapacity,
            $this->totalAvailableCapacity,
            $this->totalUnavailableCapacity,
            $this->capacityReservationStatuses
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
