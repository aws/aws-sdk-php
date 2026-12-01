<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes the configuration of a Spot Fleet request.
 */
final class SpotFleetRequestConfigData implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotFleetRequestConfigData';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IAM_FLEET_ROLE;
    private static Schema $SCHEMA_TARGET_CAPACITY;
    private static Schema $SCHEMA_ALLOCATION_STRATEGY;
    private static Schema $SCHEMA_ON_DEMAND_ALLOCATION_STRATEGY;
    private static Schema $SCHEMA_SPOT_MAINTENANCE_STRATEGIES;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY;
    private static Schema $SCHEMA_FULFILLED_CAPACITY;
    private static Schema $SCHEMA_ON_DEMAND_FULFILLED_CAPACITY;
    private static Schema $SCHEMA_LAUNCH_SPECIFICATIONS;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_CONFIGS;
    private static Schema $SCHEMA_SPOT_PRICE;
    private static Schema $SCHEMA_ON_DEMAND_TARGET_CAPACITY;
    private static Schema $SCHEMA_ON_DEMAND_MAX_TOTAL_PRICE;
    private static Schema $SCHEMA_SPOT_MAX_TOTAL_PRICE;
    private static Schema $SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_VALID_FROM;
    private static Schema $SCHEMA_VALID_UNTIL;
    private static Schema $SCHEMA_REPLACE_UNHEALTHY_INSTANCES;
    private static Schema $SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR;
    private static Schema $SCHEMA_LOAD_BALANCERS_CONFIG;
    private static Schema $SCHEMA_INSTANCE_POOLS_TO_USE_COUNT;
    private static Schema $SCHEMA_CONTEXT;
    private static Schema $SCHEMA_TARGET_CAPACITY_UNIT_TYPE;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;

    public readonly ?AllocationStrategy $allocationStrategy;
    public readonly ?OnDemandAllocationStrategy $onDemandAllocationStrategy;
    public readonly ?ExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy;
    public readonly ?FleetType $type;
    public readonly ?InstanceInterruptionBehavior $instanceInterruptionBehavior;
    public readonly ?TargetCapacityUnitType $targetCapacityUnitType;

    /**
     * @param ?string $iamFleetRole The Amazon Resource Name (ARN) of an Identity and Access Management (IAM) role that
     *        grants the Spot Fleet the permission to request, launch, terminate, and tag instances on your behalf. For more
     *        information, see Spot Fleet prerequisites in the Amazon EC2 User Guide. Spot Fleet can terminate Spot
     * Instances on
     *        your behalf when you cancel its Spot Fleet request using CancelSpotFleetRequests or when the Spot Fleet
     * request
     *        expires, if you set TerminateInstancesWithExpiration.
     * @param ?int $targetCapacity The number of units to request for the Spot Fleet. You can choose to set the target
     *        capacity in terms of instances or a performance characteristic that is important to your application workload,
     * such
     *        as vCPUs, memory, or I/O. If the request type is maintain, you can specify a target capacity of 0 and add
     * capacity
     *        later.
     * @param ?AllocationStrategy $allocationStrategy The strategy that determines how to allocate the target Spot Instance
     *        capacity across the Spot Instance pools specified by the Spot Fleet launch configuration. For more
     * information, see
     *        Allocation strategies for Spot Instances in the Amazon EC2 User Guide. priceCapacityOptimized (recommended)
     * Spot
     *        Fleet identifies the pools with the highest capacity availability for the number of instances that are
     * launching.
     *        This means that we will request Spot Instances from the pools that we believe have the lowest chance of
     * interruption
     *        in the near term. Spot Fleet then requests Spot Instances from the lowest priced of these pools.
     * capacityOptimized
     *        Spot Fleet identifies the pools with the highest capacity availability for the number of instances that are
     *        launching. This means that we will request Spot Instances from the pools that we believe have the lowest
     * chance of
     *        interruption in the near term. To give certain instance types a higher chance of launching first, use
     *        capacityOptimizedPrioritized. Set a priority for each instance type by using the Priority parameter for
     *        LaunchTemplateOverrides. You can assign the same priority to different LaunchTemplateOverrides. EC2 implements
     * the
     *        priorities on a best-effort basis, but optimizes for capacity first. capacityOptimizedPrioritized is supported
     * only
     *        if your Spot Fleet uses a launch template. Note that if the OnDemandAllocationStrategy is set to prioritized,
     * the
     *        same priority is applied when fulfilling On-Demand capacity. diversified Spot Fleet requests instances from
     * all of
     *        the Spot Instance pools that you specify. lowestPrice (not recommended) We don't recommend the lowestPrice
     * allocation
     *        strategy because it has the highest risk of interruption for your Spot Instances. Spot Fleet requests
     * instances from
     *        the lowest priced Spot Instance pool that has available capacity. If the lowest priced pool doesn't have
     * available
     *        capacity, the Spot Instances come from the next lowest priced pool that has available capacity. If a pool runs
     * out of
     *        capacity before fulfilling your desired capacity, Spot Fleet will continue to fulfill your request by drawing
     * from
     *        the next lowest priced pool. To ensure that your desired capacity is met, you might receive Spot Instances
     * from
     *        several pools. Because this strategy only considers instance price and not capacity availability, it might
     * lead to
     *        high interruption rates. Default: lowestPrice
     * @param ?OnDemandAllocationStrategy $onDemandAllocationStrategy The order of the launch template overrides to use in
     *        fulfilling On-Demand capacity. If you specify lowestPrice, Spot Fleet uses price to determine the order,
     * launching
     *        the lowest price first. If you specify prioritized, Spot Fleet uses the priority that you assign to each Spot
     * Fleet
     *        launch template override, launching the highest priority first. If you do not specify a value, Spot Fleet
     * defaults to
     *        lowestPrice.
     * @param ?SpotMaintenanceStrategies $spotMaintenanceStrategies The strategies for managing your Spot Instances that are
     *        at an elevated risk of being interrupted.
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide to ensure the idempotency of your
     *        listings. This helps to avoid duplicate listings. For more information, see Ensuring Idempotency.
     * @param ?ExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy Indicates whether running instances should
     *        be terminated if you decrease the target capacity of the Spot Fleet request below the current size of the Spot
     * Fleet.
     *        Supported only for fleets of type maintain.
     * @param ?float $fulfilledCapacity The number of units fulfilled by this request compared to the set target capacity.
     *        You cannot set this value.
     * @param ?float $onDemandFulfilledCapacity The number of On-Demand units fulfilled by this request compared to the set
     *        target On-Demand capacity.
     * @param list<\Aws\Services\Ec2\Shape\SpotFleetLaunchSpecification>|null $launchSpecifications
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateConfig>|null $launchTemplateConfigs
     * @param ?string $spotPrice The maximum price per unit hour that you are willing to pay for a Spot Instance. We do not
     *        recommend using this parameter because it can lead to increased interruptions. If you do not specify this
     * parameter,
     *        you will pay the current Spot price. If you specify a maximum price, your instances will be interrupted more
     *        frequently than if you do not specify this parameter.
     * @param ?int $onDemandTargetCapacity The number of On-Demand units to request. You can choose to set the target
     *        capacity in terms of instances or a performance characteristic that is important to your application workload,
     * such
     *        as vCPUs, memory, or I/O. If the request type is maintain, you can specify a target capacity of 0 and add
     * capacity
     *        later.
     * @param ?string $onDemandMaxTotalPrice The maximum amount per hour for On-Demand Instances that you're willing to pay.
     *        You can use the onDemandMaxTotalPrice parameter, the spotMaxTotalPrice parameter, or both parameters to ensure
     * that
     *        your fleet cost does not exceed your budget. If you set a maximum price per hour for the On-Demand Instances
     * and Spot
     *        Instances in your request, Spot Fleet will launch instances until it reaches the maximum amount you're willing
     * to
     *        pay. When the maximum amount you're willing to pay is reached, the fleet stops launching instances even if it
     *        hasn’t met the target capacity. If your fleet includes T instances that are configured as unlimited, and if
     * their
     *        average CPU usage exceeds the baseline utilization, you will incur a charge for surplus credits. The
     *        onDemandMaxTotalPrice does not account for surplus credits, and, if you use surplus credits, your final cost
     * might be
     *        higher than what you specified for onDemandMaxTotalPrice. For more information, see Surplus credits can incur
     * charges
     *        in the Amazon EC2 User Guide.
     * @param ?string $spotMaxTotalPrice The maximum amount per hour for Spot Instances that you're willing to pay. You can
     *        use the spotMaxTotalPrice parameter, the onDemandMaxTotalPrice parameter, or both parameters to ensure that
     * your
     *        fleet cost does not exceed your budget. If you set a maximum price per hour for the On-Demand Instances and
     * Spot
     *        Instances in your request, Spot Fleet will launch instances until it reaches the maximum amount you're willing
     * to
     *        pay. When the maximum amount you're willing to pay is reached, the fleet stops launching instances even if it
     *        hasn’t met the target capacity. If your fleet includes T instances that are configured as unlimited, and if
     * their
     *        average CPU usage exceeds the baseline utilization, you will incur a charge for surplus credits. The
     *        spotMaxTotalPrice does not account for surplus credits, and, if you use surplus credits, your final cost might
     * be
     *        higher than what you specified for spotMaxTotalPrice. For more information, see Surplus credits can incur
     * charges in
     *        the Amazon EC2 User Guide.
     * @param ?bool $terminateInstancesWithExpiration Indicates whether running Spot Instances are terminated when the Spot
     *        Fleet request expires.
     * @param ?FleetType $type The type of request. Indicates whether the Spot Fleet only requests the target capacity or
     *        also attempts to maintain it. When this value is request, the Spot Fleet only places the required requests. It
     * does
     *        not attempt to replenish Spot Instances if capacity is diminished, nor does it submit requests in alternative
     * Spot
     *        pools if capacity is not available. When this value is maintain, the Spot Fleet maintains the target capacity.
     * The
     *        Spot Fleet places the required requests to meet capacity and automatically replenishes any interrupted
     * instances.
     *        Default: maintain. instant is listed but is not used by Spot Fleet.
     * @param ?float $validFrom The start date and time of the request, in UTC format (YYYY-MM-DDTHH:MM:SSZ). By default,
     *        Amazon EC2 starts fulfilling the request immediately.
     * @param ?float $validUntil The end date and time of the request, in UTC format (YYYY-MM-DDTHH:MM:SSZ). After the end
     *        date and time, no new Spot Instance requests are placed or able to fulfill the request. If no value is
     * specified, the
     *        Spot Fleet request remains until you cancel it.
     * @param ?bool $replaceUnhealthyInstances Indicates whether Spot Fleet should replace unhealthy instances.
     * @param ?InstanceInterruptionBehavior $instanceInterruptionBehavior The behavior when a Spot Instance is interrupted.
     *        The default is terminate.
     * @param ?LoadBalancersConfig $loadBalancersConfig One or more Classic Load Balancers and target groups to attach to
     *        the Spot Fleet request. Spot Fleet registers the running Spot Instances with the specified Classic Load
     * Balancers and
     *        target groups. With Network Load Balancers, Spot Fleet cannot register instances that have the following
     * instance
     *        types: C1, CC1, CC2, CG1, CG2, CR1, CS1, G1, G2, HI1, HS1, M1, M2, M3, and T1.
     * @param ?int $instancePoolsToUseCount The number of Spot pools across which to allocate your target Spot capacity.
     *        Valid only when Spot AllocationStrategy is set to lowest-price. Spot Fleet selects the cheapest Spot pools and
     * evenly
     *        allocates your target Spot capacity across the number of Spot pools that you specify. Note that Spot Fleet
     * attempts
     *        to draw Spot Instances from the number of pools that you specify on a best effort basis. If a pool runs out of
     * Spot
     *        capacity before fulfilling your target capacity, Spot Fleet will continue to fulfill your request by drawing
     * from the
     *        next cheapest pool. To ensure that your target capacity is met, you might receive Spot Instances from more
     * than the
     *        number of pools that you specified. Similarly, if most of the pools have no Spot capacity, you might receive
     * your
     *        full target capacity from fewer than the number of pools that you specified.
     * @param ?string $context Reserved.
     * @param ?TargetCapacityUnitType $targetCapacityUnitType The unit for the target capacity. You can specify this
     *        parameter only when using attribute-based instance type selection. Default: units (the number of instances)
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     */
    public function __construct(
        public readonly ?string $iamFleetRole = null,
        public readonly ?int $targetCapacity = null,
        AllocationStrategy|string|null $allocationStrategy = null,
        OnDemandAllocationStrategy|string|null $onDemandAllocationStrategy = null,
        public readonly ?SpotMaintenanceStrategies $spotMaintenanceStrategies = null,
        public readonly ?string $clientToken = null,
        ExcessCapacityTerminationPolicy|string|null $excessCapacityTerminationPolicy = null,
        public readonly ?float $fulfilledCapacity = null,
        public readonly ?float $onDemandFulfilledCapacity = null,
        public readonly ?array $launchSpecifications = null,
        public readonly ?array $launchTemplateConfigs = null,
        public readonly ?string $spotPrice = null,
        public readonly ?int $onDemandTargetCapacity = null,
        public readonly ?string $onDemandMaxTotalPrice = null,
        public readonly ?string $spotMaxTotalPrice = null,
        public readonly ?bool $terminateInstancesWithExpiration = null,
        FleetType|string|null $type = null,
        public readonly ?float $validFrom = null,
        public readonly ?float $validUntil = null,
        public readonly ?bool $replaceUnhealthyInstances = null,
        InstanceInterruptionBehavior|string|null $instanceInterruptionBehavior = null,
        public readonly ?LoadBalancersConfig $loadBalancersConfig = null,
        public readonly ?int $instancePoolsToUseCount = null,
        public readonly ?string $context = null,
        TargetCapacityUnitType|string|null $targetCapacityUnitType = null,
        public readonly ?array $tagSpecifications = null
    ) {
        $this->allocationStrategy = $allocationStrategy === null || $allocationStrategy instanceof AllocationStrategy ? $allocationStrategy : AllocationStrategy::fromValue($allocationStrategy);
        $this->onDemandAllocationStrategy = $onDemandAllocationStrategy === null || $onDemandAllocationStrategy instanceof OnDemandAllocationStrategy ? $onDemandAllocationStrategy : OnDemandAllocationStrategy::fromValue($onDemandAllocationStrategy);
        $this->excessCapacityTerminationPolicy = $excessCapacityTerminationPolicy === null || $excessCapacityTerminationPolicy instanceof ExcessCapacityTerminationPolicy ? $excessCapacityTerminationPolicy : ExcessCapacityTerminationPolicy::fromValue($excessCapacityTerminationPolicy);
        $this->type = $type === null || $type instanceof FleetType ? $type : FleetType::fromValue($type);
        $this->instanceInterruptionBehavior = $instanceInterruptionBehavior === null || $instanceInterruptionBehavior instanceof InstanceInterruptionBehavior ? $instanceInterruptionBehavior : InstanceInterruptionBehavior::fromValue($instanceInterruptionBehavior);
        $this->targetCapacityUnitType = $targetCapacityUnitType === null || $targetCapacityUnitType instanceof TargetCapacityUnitType ? $targetCapacityUnitType : TargetCapacityUnitType::fromValue($targetCapacityUnitType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotFleetRequestConfigData();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IAM_FLEET_ROLE = $m[0];
        self::$SCHEMA_TARGET_CAPACITY = $m[1];
        self::$SCHEMA_ALLOCATION_STRATEGY = $m[2];
        self::$SCHEMA_ON_DEMAND_ALLOCATION_STRATEGY = $m[3];
        self::$SCHEMA_SPOT_MAINTENANCE_STRATEGIES = $m[4];
        self::$SCHEMA_CLIENT_TOKEN = $m[5];
        self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY = $m[6];
        self::$SCHEMA_FULFILLED_CAPACITY = $m[7];
        self::$SCHEMA_ON_DEMAND_FULFILLED_CAPACITY = $m[8];
        self::$SCHEMA_LAUNCH_SPECIFICATIONS = $m[9];
        self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS = $m[10];
        self::$SCHEMA_SPOT_PRICE = $m[11];
        self::$SCHEMA_ON_DEMAND_TARGET_CAPACITY = $m[12];
        self::$SCHEMA_ON_DEMAND_MAX_TOTAL_PRICE = $m[13];
        self::$SCHEMA_SPOT_MAX_TOTAL_PRICE = $m[14];
        self::$SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION = $m[15];
        self::$SCHEMA_TYPE = $m[16];
        self::$SCHEMA_VALID_FROM = $m[17];
        self::$SCHEMA_VALID_UNTIL = $m[18];
        self::$SCHEMA_REPLACE_UNHEALTHY_INSTANCES = $m[19];
        self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR = $m[20];
        self::$SCHEMA_LOAD_BALANCERS_CONFIG = $m[21];
        self::$SCHEMA_INSTANCE_POOLS_TO_USE_COUNT = $m[22];
        self::$SCHEMA_CONTEXT = $m[23];
        self::$SCHEMA_TARGET_CAPACITY_UNIT_TYPE = $m[24];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[25];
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
        if (isset($this->iamFleetRole)) {
            $serializer->serializeString(self::$SCHEMA_IAM_FLEET_ROLE, $this->iamFleetRole, 0);
        }
        if (isset($this->targetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_CAPACITY, $this->targetCapacity, 1);
        }
        if (isset($this->allocationStrategy)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_STRATEGY, $this->allocationStrategy->value, 2);
        }
        if (isset($this->onDemandAllocationStrategy)) {
            $serializer->serializeString(self::$SCHEMA_ON_DEMAND_ALLOCATION_STRATEGY, $this->onDemandAllocationStrategy->value, 3);
        }
        if (isset($this->spotMaintenanceStrategies)) {
            $serializer->serializeStruct(self::$SCHEMA_SPOT_MAINTENANCE_STRATEGIES, $this->spotMaintenanceStrategies, 4);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 5);
        }
        if (isset($this->excessCapacityTerminationPolicy)) {
            $serializer->serializeString(self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY, $this->excessCapacityTerminationPolicy->value, 6);
        }
        if (isset($this->fulfilledCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_FULFILLED_CAPACITY, $this->fulfilledCapacity, 7);
        }
        if (isset($this->onDemandFulfilledCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_ON_DEMAND_FULFILLED_CAPACITY, $this->onDemandFulfilledCapacity, 8);
        }
        if (isset($this->launchSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_LAUNCH_SPECIFICATIONS, $this->launchSpecifications, 9);
        }
        if (isset($this->launchTemplateConfigs)) {
            $serializer->serializeList(self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS, $this->launchTemplateConfigs, 10);
        }
        if (isset($this->spotPrice)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_PRICE, $this->spotPrice, 11);
        }
        if (isset($this->onDemandTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_ON_DEMAND_TARGET_CAPACITY, $this->onDemandTargetCapacity, 12);
        }
        if (isset($this->onDemandMaxTotalPrice)) {
            $serializer->serializeString(self::$SCHEMA_ON_DEMAND_MAX_TOTAL_PRICE, $this->onDemandMaxTotalPrice, 13);
        }
        if (isset($this->spotMaxTotalPrice)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_MAX_TOTAL_PRICE, $this->spotMaxTotalPrice, 14);
        }
        if (isset($this->terminateInstancesWithExpiration)) {
            $serializer->serializeBoolean(self::$SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION, $this->terminateInstancesWithExpiration, 15);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 16);
        }
        if (isset($this->validFrom)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_FROM, $this->validFrom, 17);
        }
        if (isset($this->validUntil)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_UNTIL, $this->validUntil, 18);
        }
        if (isset($this->replaceUnhealthyInstances)) {
            $serializer->serializeBoolean(self::$SCHEMA_REPLACE_UNHEALTHY_INSTANCES, $this->replaceUnhealthyInstances, 19);
        }
        if (isset($this->instanceInterruptionBehavior)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_INTERRUPTION_BEHAVIOR, $this->instanceInterruptionBehavior->value, 20);
        }
        if (isset($this->loadBalancersConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_LOAD_BALANCERS_CONFIG, $this->loadBalancersConfig, 21);
        }
        if (isset($this->instancePoolsToUseCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_POOLS_TO_USE_COUNT, $this->instancePoolsToUseCount, 22);
        }
        if (isset($this->context)) {
            $serializer->serializeString(self::$SCHEMA_CONTEXT, $this->context, 23);
        }
        if (isset($this->targetCapacityUnitType)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_CAPACITY_UNIT_TYPE, $this->targetCapacityUnitType->value, 24);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 25);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->iamFleetRole,
            1 => $this->targetCapacity,
            2 => $this->allocationStrategy,
            3 => $this->onDemandAllocationStrategy,
            4 => $this->spotMaintenanceStrategies,
            5 => $this->clientToken,
            6 => $this->excessCapacityTerminationPolicy,
            7 => $this->fulfilledCapacity,
            8 => $this->onDemandFulfilledCapacity,
            9 => $this->launchSpecifications,
            10 => $this->launchTemplateConfigs,
            11 => $this->spotPrice,
            12 => $this->onDemandTargetCapacity,
            13 => $this->onDemandMaxTotalPrice,
            14 => $this->spotMaxTotalPrice,
            15 => $this->terminateInstancesWithExpiration,
            16 => $this->type,
            17 => $this->validFrom,
            18 => $this->validUntil,
            19 => $this->replaceUnhealthyInstances,
            20 => $this->instanceInterruptionBehavior,
            21 => $this->loadBalancersConfig,
            22 => $this->instancePoolsToUseCount,
            23 => $this->context,
            24 => $this->targetCapacityUnitType,
            25 => $this->tagSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->iamFleetRole,
            $this->targetCapacity,
            $this->allocationStrategy,
            $this->onDemandAllocationStrategy,
            $this->spotMaintenanceStrategies,
            $this->clientToken,
            $this->excessCapacityTerminationPolicy,
            $this->fulfilledCapacity,
            $this->onDemandFulfilledCapacity,
            $this->launchSpecifications,
            $this->launchTemplateConfigs,
            $this->spotPrice,
            $this->onDemandTargetCapacity,
            $this->onDemandMaxTotalPrice,
            $this->spotMaxTotalPrice,
            $this->terminateInstancesWithExpiration,
            $this->type,
            $this->validFrom,
            $this->validUntil,
            $this->replaceUnhealthyInstances,
            $this->instanceInterruptionBehavior,
            $this->loadBalancersConfig,
            $this->instancePoolsToUseCount,
            $this->context,
            $this->targetCapacityUnitType,
            $this->tagSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
