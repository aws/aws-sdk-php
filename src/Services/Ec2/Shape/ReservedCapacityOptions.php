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
 * Defines EC2 Fleet preferences for utilizing reserved capacity when DefaultTargetCapacityType is set to
 * reserved-capacity. EC2 Fleet can fulfill reserved capacity using On-Demand Capacity Reservations, Capacity Blocks for
 * ML, and interruptible Capacity Reservations.
 */
final class ReservedCapacityOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedCapacityOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_STRATEGY;
    private static Schema $SCHEMA_RESERVATION_TYPES;
    private static Schema $SCHEMA_RESERVED_CAPACITY_FALLBACK_OPTIONS;

    public readonly ?ReservedCapacityAllocationStrategy $allocationStrategy;

    /**
     * @param ?ReservedCapacityAllocationStrategy $allocationStrategy The strategy that determines the order in which EC2
     *        Fleet launches instances across the reservation types that you specify. The only supported value is
     * prioritized,
     *        which launches instances in the priority order that you specify in your launch template overrides. If you
     * don't
     *        specify an allocation strategy, instances are launched in a random order.
     * @param list<\Aws\Services\Ec2\Shape\FleetReservationType>|null $reservationTypes
     * @param ?ReservedCapacityFallbackOptions $reservedCapacityFallbackOptions The fallback behavior for the EC2 Fleet when
     *        there is not enough reserved capacity available to meet the target capacity.
     */
    public function __construct(
        ReservedCapacityAllocationStrategy|string|null $allocationStrategy = null,
        public readonly ?array $reservationTypes = null,
        public readonly ?ReservedCapacityFallbackOptions $reservedCapacityFallbackOptions = null
    ) {
        $this->allocationStrategy = $allocationStrategy === null || $allocationStrategy instanceof ReservedCapacityAllocationStrategy ? $allocationStrategy : ReservedCapacityAllocationStrategy::fromValue($allocationStrategy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservedCapacityOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_STRATEGY = $m[0];
        self::$SCHEMA_RESERVATION_TYPES = $m[1];
        self::$SCHEMA_RESERVED_CAPACITY_FALLBACK_OPTIONS = $m[2];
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
        if (isset($this->allocationStrategy)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_STRATEGY, $this->allocationStrategy->value, 0);
        }
        if (isset($this->reservationTypes)) {
            $serializer->serializeList(self::$SCHEMA_RESERVATION_TYPES, $this->reservationTypes, 1);
        }
        if (isset($this->reservedCapacityFallbackOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_RESERVED_CAPACITY_FALLBACK_OPTIONS, $this->reservedCapacityFallbackOptions, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationStrategy,
            1 => $this->reservationTypes,
            2 => $this->reservedCapacityFallbackOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationStrategy,
            $this->reservationTypes,
            $this->reservedCapacityFallbackOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
