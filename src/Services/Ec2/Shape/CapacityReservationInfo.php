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
 * Information about a Capacity Reservation.
 */
final class CapacityReservationInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?CapacityReservationTenancy $tenancy;

    /**
     * @param ?string $instanceType The instance type for the Capacity Reservation.
     * @param ?string $availabilityZone The Availability Zone for the Capacity Reservation.
     * @param ?CapacityReservationTenancy $tenancy The tenancy of the Capacity Reservation.
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     */
    public function __construct(
        public readonly ?string $instanceType = null,
        public readonly ?string $availabilityZone = null,
        CapacityReservationTenancy|string|null $tenancy = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->tenancy = $tenancy === null || $tenancy instanceof CapacityReservationTenancy ? $tenancy : CapacityReservationTenancy::fromValue($tenancy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TYPE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[1];
        self::$SCHEMA_TENANCY = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[3];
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
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType, 0);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 1);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 2);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceType,
            1 => $this->availabilityZone,
            2 => $this->tenancy,
            3 => $this->availabilityZoneId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceType,
            $this->availabilityZone,
            $this->tenancy,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
