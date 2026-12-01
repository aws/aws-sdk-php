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
 * Describes the instance's Capacity Reservation targeting preferences. The action returns the
 * capacityReservationPreference response element if the instance is configured to run in On-Demand capacity, or if it
 * is configured in run in any open Capacity Reservation that has matching attributes (instance type, platform,
 * Availability Zone). The action returns the capacityReservationTarget response element if the instance explicily
 * targets a specific Capacity Reservation or Capacity Reservation group.
 */
final class CapacityReservationSpecificationResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationSpecificationResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_PREFERENCE;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_TARGET;

    public readonly ?CapacityReservationPreference $capacityReservationPreference;

    /**
     * @param ?CapacityReservationPreference $capacityReservationPreference Describes the instance's Capacity Reservation
     *        preferences. Possible preferences include: open - The instance can run in any open Capacity Reservation that
     * has
     *        matching attributes (instance type, platform, Availability Zone). none - The instance avoids running in a
     * Capacity
     *        Reservation even if one is available. The instance runs in On-Demand capacity.
     * @param ?CapacityReservationTargetResponse $capacityReservationTarget Information about the targeted Capacity
     *        Reservation or Capacity Reservation group.
     */
    public function __construct(
        CapacityReservationPreference|string|null $capacityReservationPreference = null,
        public readonly ?CapacityReservationTargetResponse $capacityReservationTarget = null
    ) {
        $this->capacityReservationPreference = $capacityReservationPreference === null || $capacityReservationPreference instanceof CapacityReservationPreference ? $capacityReservationPreference : CapacityReservationPreference::fromValue($capacityReservationPreference);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationSpecificationResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_RESERVATION_PREFERENCE = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_TARGET = $m[1];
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
        if (isset($this->capacityReservationPreference)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_RESERVATION_PREFERENCE, $this->capacityReservationPreference->value, 0);
        }
        if (isset($this->capacityReservationTarget)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_RESERVATION_TARGET, $this->capacityReservationTarget, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityReservationPreference,
            1 => $this->capacityReservationTarget,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityReservationPreference,
            $this->capacityReservationTarget
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
