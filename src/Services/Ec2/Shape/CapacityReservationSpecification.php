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
 * Describes an instance's Capacity Reservation targeting option. Use the CapacityReservationPreference parameter to
 * configure the instance to run as an On-Demand Instance, to run in any open Capacity Reservation that has matching
 * attributes, or to run only in a Capacity Reservation or Capacity Reservation group. Use the CapacityReservationTarget
 * parameter to explicitly target a specific Capacity Reservation or a Capacity Reservation group. You can only specify
 * CapacityReservationPreference and CapacityReservationTarget if the CapacityReservationPreference is
 * capacity-reservations-only.
 */
final class CapacityReservationSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_PREFERENCE;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_TARGET;

    public readonly ?CapacityReservationPreference $capacityReservationPreference;

    /**
     * @param ?CapacityReservationPreference $capacityReservationPreference Indicates the instance's Capacity Reservation
     *        preferences. Possible preferences include: capacity-reservations-only - The instance will only run in a
     * Capacity
     *        Reservation or Capacity Reservation group. If capacity isn't available, the instance will fail to launch. open
     * - The
     *        instance can run in any open Capacity Reservation that has matching attributes (instance type, platform,
     * Availability
     *        Zone, and tenancy). If capacity isn't available, the instance runs as an On-Demand Instance. none - The
     * instance
     *        doesn't run in a Capacity Reservation even if one is available. The instance runs as an On-Demand Instance.
     * @param ?CapacityReservationTarget $capacityReservationTarget Information about the target Capacity Reservation or
     *        Capacity Reservation group.
     */
    public function __construct(
        CapacityReservationPreference|string|null $capacityReservationPreference = null,
        public readonly ?CapacityReservationTarget $capacityReservationTarget = null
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
        $s = Schemas::capacityReservationSpecification();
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
