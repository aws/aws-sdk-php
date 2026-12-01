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
 * Describes the configuration of Spot Instances in an EC2 Fleet.
 */
final class SpotOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_STRATEGY;
    private static Schema $SCHEMA_MAINTENANCE_STRATEGIES;
    private static Schema $SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR;
    private static Schema $SCHEMA_INSTANCE_POOLS_TO_USE_COUNT;
    private static Schema $SCHEMA_SINGLE_INSTANCE_TYPE;
    private static Schema $SCHEMA_SINGLE_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_MIN_TARGET_CAPACITY;
    private static Schema $SCHEMA_MAX_TOTAL_PRICE;

    public readonly ?SpotAllocationStrategy $allocationStrategy;
    public readonly ?SpotInstanceInterruptionBehavior $instanceInterruptionBehavior;

    /**
     * @param ?SpotAllocationStrategy $allocationStrategy The strategy that determines how to allocate the target Spot
     *        Instance capacity across the Spot Instance pools specified by the EC2 Fleet launch configuration. For more
     *        information, see Allocation strategies for Spot Instances in the Amazon EC2 User Guide.
     * price-capacity-optimized
     *        (recommended) EC2 Fleet identifies the pools with the highest capacity availability for the number of
     * instances that
     *        are launching. This means that we will request Spot Instances from the pools that we believe have the lowest
     * chance
     *        of interruption in the near term. EC2 Fleet then requests Spot Instances from the lowest priced of these
     * pools.
     *        capacity-optimized EC2 Fleet identifies the pools with the highest capacity availability for the number of
     * instances
     *        that are launching. This means that we will request Spot Instances from the pools that we believe have the
     * lowest
     *        chance of interruption in the near term. To give certain instance types a higher chance of launching first,
     * use
     *        capacity-optimized-prioritized. Set a priority for each instance type by using the Priority parameter for
     *        LaunchTemplateOverrides. You can assign the same priority to different LaunchTemplateOverrides. EC2 implements
     * the
     *        priorities on a best-effort basis, but optimizes for capacity first. capacity-optimized-prioritized is
     * supported only
     *        if your EC2 Fleet uses a launch template. Note that if the On-Demand AllocationStrategy is set to prioritized,
     * the
     *        same priority is applied when fulfilling On-Demand capacity. diversified EC2 Fleet requests instances from all
     * of the
     *        Spot Instance pools that you specify. lowest-price (not recommended) We don't recommend the lowest-price
     * allocation
     *        strategy because it has the highest risk of interruption for your Spot Instances. EC2 Fleet requests instances
     * from
     *        the lowest priced Spot Instance pool that has available capacity. If the lowest priced pool doesn't have
     * available
     *        capacity, the Spot Instances come from the next lowest priced pool that has available capacity. If a pool runs
     * out of
     *        capacity before fulfilling your desired capacity, EC2 Fleet will continue to fulfill your request by drawing
     * from the
     *        next lowest priced pool. To ensure that your desired capacity is met, you might receive Spot Instances from
     * several
     *        pools. Because this strategy only considers instance price and not capacity availability, it might lead to
     * high
     *        interruption rates. Default: lowest-price
     * @param ?FleetSpotMaintenanceStrategies $maintenanceStrategies The strategies for managing your workloads on your Spot
     *        Instances that will be interrupted. Currently only the capacity rebalance strategy is available.
     * @param ?SpotInstanceInterruptionBehavior $instanceInterruptionBehavior The behavior when a Spot Instance is
     *        interrupted. Default: terminate
     * @param ?int $instancePoolsToUseCount The number of Spot pools across which to allocate your target Spot capacity.
     *        Supported only when AllocationStrategy is set to lowest-price. EC2 Fleet selects the cheapest Spot pools and
     * evenly
     *        allocates your target Spot capacity across the number of Spot pools that you specify. Note that EC2 Fleet
     * attempts to
     *        draw Spot Instances from the number of pools that you specify on a best effort basis. If a pool runs out of
     * Spot
     *        capacity before fulfilling your target capacity, EC2 Fleet will continue to fulfill your request by drawing
     * from the
     *        next cheapest pool. To ensure that your target capacity is met, you might receive Spot Instances from more
     * than the
     *        number of pools that you specified. Similarly, if most of the pools have no Spot capacity, you might receive
     * your
     *        full target capacity from fewer than the number of pools that you specified.
     * @param ?bool $singleInstanceType Indicates that the fleet uses a single instance type to launch all Spot Instances in
     *        the fleet. Supported only for fleets of type instant.
     * @param ?bool $singleAvailabilityZone Indicates that the fleet launches all Spot Instances into a single Availability
     *        Zone. Supported only for fleets of type instant.
     * @param ?int $minTargetCapacity The minimum target capacity for Spot Instances in the fleet. If this minimum capacity
     *        isn't reached, no instances are launched. Constraints: Maximum value of 1000. Supported only for fleets of
     * type
     *        instant. At least one of the following must be specified: SingleAvailabilityZone | SingleInstanceType
     * @param ?string $maxTotalPrice The maximum amount per hour for Spot Instances that you're willing to pay. We do not
     *        recommend using this parameter because it can lead to increased interruptions. If you do not specify this
     * parameter,
     *        you will pay the current Spot price. If you specify a maximum price, your Spot Instances will be interrupted
     * more
     *        frequently than if you do not specify this parameter. If your fleet includes T instances that are configured
     * as
     *        unlimited, and if their average CPU usage exceeds the baseline utilization, you will incur a charge for
     * surplus
     *        credits. The maxTotalPrice does not account for surplus credits, and, if you use surplus credits, your final
     * cost
     *        might be higher than what you specified for maxTotalPrice. For more information, see Surplus credits can incur
     *        charges in the Amazon EC2 User Guide.
     */
    public function __construct(
        SpotAllocationStrategy|string|null $allocationStrategy = null,
        public readonly ?FleetSpotMaintenanceStrategies $maintenanceStrategies = null,
        SpotInstanceInterruptionBehavior|string|null $instanceInterruptionBehavior = null,
        public readonly ?int $instancePoolsToUseCount = null,
        public readonly ?bool $singleInstanceType = null,
        public readonly ?bool $singleAvailabilityZone = null,
        public readonly ?int $minTargetCapacity = null,
        public readonly ?string $maxTotalPrice = null
    ) {
        $this->allocationStrategy = $allocationStrategy === null || $allocationStrategy instanceof SpotAllocationStrategy ? $allocationStrategy : SpotAllocationStrategy::fromValue($allocationStrategy);
        $this->instanceInterruptionBehavior = $instanceInterruptionBehavior === null || $instanceInterruptionBehavior instanceof SpotInstanceInterruptionBehavior ? $instanceInterruptionBehavior : SpotInstanceInterruptionBehavior::fromValue($instanceInterruptionBehavior);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_STRATEGY = $m[0];
        self::$SCHEMA_MAINTENANCE_STRATEGIES = $m[1];
        self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR = $m[2];
        self::$SCHEMA_INSTANCE_POOLS_TO_USE_COUNT = $m[3];
        self::$SCHEMA_SINGLE_INSTANCE_TYPE = $m[4];
        self::$SCHEMA_SINGLE_AVAILABILITY_ZONE = $m[5];
        self::$SCHEMA_MIN_TARGET_CAPACITY = $m[6];
        self::$SCHEMA_MAX_TOTAL_PRICE = $m[7];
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
        if (isset($this->maintenanceStrategies)) {
            $serializer->serializeStruct(self::$SCHEMA_MAINTENANCE_STRATEGIES, $this->maintenanceStrategies, 1);
        }
        if (isset($this->instanceInterruptionBehavior)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR, $this->instanceInterruptionBehavior->value, 2);
        }
        if (isset($this->instancePoolsToUseCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_POOLS_TO_USE_COUNT, $this->instancePoolsToUseCount, 3);
        }
        if (isset($this->singleInstanceType)) {
            $serializer->serializeBoolean(self::$SCHEMA_SINGLE_INSTANCE_TYPE, $this->singleInstanceType, 4);
        }
        if (isset($this->singleAvailabilityZone)) {
            $serializer->serializeBoolean(self::$SCHEMA_SINGLE_AVAILABILITY_ZONE, $this->singleAvailabilityZone, 5);
        }
        if (isset($this->minTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_MIN_TARGET_CAPACITY, $this->minTargetCapacity, 6);
        }
        if (isset($this->maxTotalPrice)) {
            $serializer->serializeString(self::$SCHEMA_MAX_TOTAL_PRICE, $this->maxTotalPrice, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationStrategy,
            1 => $this->maintenanceStrategies,
            2 => $this->instanceInterruptionBehavior,
            3 => $this->instancePoolsToUseCount,
            4 => $this->singleInstanceType,
            5 => $this->singleAvailabilityZone,
            6 => $this->minTargetCapacity,
            7 => $this->maxTotalPrice,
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
            $this->maintenanceStrategies,
            $this->instanceInterruptionBehavior,
            $this->instancePoolsToUseCount,
            $this->singleInstanceType,
            $this->singleAvailabilityZone,
            $this->minTargetCapacity,
            $this->maxTotalPrice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
