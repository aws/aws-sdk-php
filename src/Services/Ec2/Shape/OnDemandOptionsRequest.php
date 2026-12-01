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
 * Describes the configuration of On-Demand Instances in an EC2 Fleet.
 */
final class OnDemandOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#OnDemandOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_STRATEGY;
    private static Schema $SCHEMA_CAPACITY_RESERVATION_OPTIONS;
    private static Schema $SCHEMA_SINGLE_INSTANCE_TYPE;
    private static Schema $SCHEMA_SINGLE_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_MIN_TARGET_CAPACITY;
    private static Schema $SCHEMA_MAX_TOTAL_PRICE;

    public readonly ?FleetOnDemandAllocationStrategy $allocationStrategy;

    /**
     * @param ?FleetOnDemandAllocationStrategy $allocationStrategy The strategy that determines the order of the launch
     *        template overrides to use in fulfilling On-Demand capacity. lowest-price - EC2 Fleet uses price to determine
     * the
     *        order, launching the lowest price first. prioritized - EC2 Fleet uses the priority that you assigned to each
     * launch
     *        template override, launching the highest priority first. Default: lowest-price
     * @param ?CapacityReservationOptionsRequest $capacityReservationOptions The strategy for using unused Capacity
     *        Reservations for fulfilling On-Demand capacity. Supported only for fleets of type instant.
     * @param ?bool $singleInstanceType Indicates that the fleet uses a single instance type to launch all On-Demand
     *        Instances in the fleet. Supported only for fleets of type instant.
     * @param ?bool $singleAvailabilityZone Indicates that the fleet launches all On-Demand Instances into a single
     *        Availability Zone. Supported only for fleets of type instant.
     * @param ?int $minTargetCapacity The minimum target capacity for On-Demand Instances in the fleet. If this minimum
     *        capacity isn't reached, no instances are launched. Constraints: Maximum value of 1000. Supported only for
     * fleets of
     *        type instant. At least one of the following must be specified: SingleAvailabilityZone | SingleInstanceType
     * @param ?string $maxTotalPrice The maximum amount per hour for On-Demand Instances that you're willing to pay. If your
     *        fleet includes T instances that are configured as unlimited, and if their average CPU usage exceeds the
     * baseline
     *        utilization, you will incur a charge for surplus credits. The MaxTotalPrice does not account for surplus
     * credits,
     *        and, if you use surplus credits, your final cost might be higher than what you specified for MaxTotalPrice.
     * For more
     *        information, see Surplus credits can incur charges in the Amazon EC2 User Guide.
     */
    public function __construct(
        FleetOnDemandAllocationStrategy|string|null $allocationStrategy = null,
        public readonly ?CapacityReservationOptionsRequest $capacityReservationOptions = null,
        public readonly ?bool $singleInstanceType = null,
        public readonly ?bool $singleAvailabilityZone = null,
        public readonly ?int $minTargetCapacity = null,
        public readonly ?string $maxTotalPrice = null
    ) {
        $this->allocationStrategy = $allocationStrategy === null || $allocationStrategy instanceof FleetOnDemandAllocationStrategy ? $allocationStrategy : FleetOnDemandAllocationStrategy::fromValue($allocationStrategy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::onDemandOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_STRATEGY = $m[0];
        self::$SCHEMA_CAPACITY_RESERVATION_OPTIONS = $m[1];
        self::$SCHEMA_SINGLE_INSTANCE_TYPE = $m[2];
        self::$SCHEMA_SINGLE_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_MIN_TARGET_CAPACITY = $m[4];
        self::$SCHEMA_MAX_TOTAL_PRICE = $m[5];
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
        if (isset($this->capacityReservationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_RESERVATION_OPTIONS, $this->capacityReservationOptions, 1);
        }
        if (isset($this->singleInstanceType)) {
            $serializer->serializeBoolean(self::$SCHEMA_SINGLE_INSTANCE_TYPE, $this->singleInstanceType, 2);
        }
        if (isset($this->singleAvailabilityZone)) {
            $serializer->serializeBoolean(self::$SCHEMA_SINGLE_AVAILABILITY_ZONE, $this->singleAvailabilityZone, 3);
        }
        if (isset($this->minTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN_TARGET_CAPACITY, $this->minTargetCapacity, 4);
        }
        if (isset($this->maxTotalPrice)) {
            $serializer->serializeString(self::$SCHEMA_MAX_TOTAL_PRICE, $this->maxTotalPrice, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationStrategy,
            1 => $this->capacityReservationOptions,
            2 => $this->singleInstanceType,
            3 => $this->singleAvailabilityZone,
            4 => $this->minTargetCapacity,
            5 => $this->maxTotalPrice,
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
            $this->capacityReservationOptions,
            $this->singleInstanceType,
            $this->singleAvailabilityZone,
            $this->minTargetCapacity,
            $this->maxTotalPrice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
