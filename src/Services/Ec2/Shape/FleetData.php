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
 * Describes an EC2 Fleet.
 */
final class FleetData implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetData';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACTIVITY_STATUS;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_FLEET_ID;
    private static Schema $SCHEMA_FLEET_STATE;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY;
    private static Schema $SCHEMA_FULFILLED_CAPACITY;
    private static Schema $SCHEMA_FULFILLED_ON_DEMAND_CAPACITY;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_CONFIGS;
    private static Schema $SCHEMA_TARGET_CAPACITY_SPECIFICATION;
    private static Schema $SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_VALID_FROM;
    private static Schema $SCHEMA_VALID_UNTIL;
    private static Schema $SCHEMA_REPLACE_UNHEALTHY_INSTANCES;
    private static Schema $SCHEMA_SPOT_OPTIONS;
    private static Schema $SCHEMA_ON_DEMAND_OPTIONS;
    private static Schema $SCHEMA_RESERVED_CAPACITY_OPTIONS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_ERRORS;
    private static Schema $SCHEMA_INSTANCES;
    private static Schema $SCHEMA_CONTEXT;

    public readonly ?FleetActivityStatus $activityStatus;
    public readonly ?FleetStateCode $fleetState;
    public readonly ?FleetExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy;
    public readonly ?FleetType $type;

    /**
     * @param ?FleetActivityStatus $activityStatus The progress of the EC2 Fleet. For fleets of type instant, the status is
     *        fulfilled after all requests are placed, regardless of whether target capacity is met (this is the only
     * possible
     *        status for instant fleets). For fleets of type request or maintain, the status is pending_fulfillment after
     * all
     *        requests are placed, fulfilled when the fleet size meets or exceeds target capacity, pending_termination while
     *        instances are terminating when fleet size is decreased, and error if there's an error.
     * @param ?float $createTime The creation date and time of the EC2 Fleet.
     * @param ?string $fleetId The ID of the EC2 Fleet.
     * @param ?FleetStateCode $fleetState The state of the EC2 Fleet.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency. Constraints: Maximum 64 ASCII characters
     * @param ?FleetExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy Indicates whether running instances
     *        should be terminated if the target capacity of the EC2 Fleet is decreased below the current size of the EC2
     * Fleet.
     *        Supported only for fleets of type maintain.
     * @param ?float $fulfilledCapacity The number of units fulfilled by this request compared to the set target capacity.
     * @param ?float $fulfilledOnDemandCapacity The number of units fulfilled by this request compared to the set target
     *        On-Demand capacity.
     * @param list<\Aws\Services\Ec2\Shape\FleetLaunchTemplateConfig>|null $launchTemplateConfigs
     * @param ?TargetCapacitySpecification $targetCapacitySpecification The number of units to request. You can choose to
     *        set the target capacity in terms of instances or a performance characteristic that is important to your
     * application
     *        workload, such as vCPUs, memory, or I/O. If the request type is maintain, you can specify a target capacity of
     * 0 and
     *        add capacity later.
     * @param ?bool $terminateInstancesWithExpiration Indicates whether running instances should be terminated when the EC2
     *        Fleet expires.
     * @param ?FleetType $type The type of request. Indicates whether the EC2 Fleet only requests the target capacity, or
     *        also attempts to maintain it. If you request a certain target capacity, EC2 Fleet only places the required
     * requests;
     *        it does not attempt to replenish instances if capacity is diminished, and it does not submit requests in
     * alternative
     *        capacity pools if capacity is unavailable. To maintain a certain target capacity, EC2 Fleet places the
     * required
     *        requests to meet this target capacity. It also automatically replenishes any interrupted Spot Instances.
     * Default:
     *        maintain.
     * @param ?float $validFrom The start date and time of the request, in UTC format (for example, YYYY-MM-DDTHH:MM:SSZ).
     *        The default is to start fulfilling the request immediately.
     * @param ?float $validUntil The end date and time of the request, in UTC format (for example, YYYY-MM-DDTHH:MM:SSZ). At
     *        this point, no new instance requests are placed or able to fulfill the request. The default end date is 7 days
     * from
     *        the current date.
     * @param ?bool $replaceUnhealthyInstances Indicates whether EC2 Fleet should replace unhealthy Spot Instances.
     *        Supported only for fleets of type maintain. For more information, see EC2 Fleet health checks in the Amazon
     * EC2 User
     *        Guide.
     * @param ?SpotOptions $spotOptions The configuration of Spot Instances in an EC2 Fleet.
     * @param ?OnDemandOptions $onDemandOptions The allocation strategy of On-Demand Instances in an EC2 Fleet.
     * @param ?ReservedCapacityOptions $reservedCapacityOptions Defines EC2 Fleet preferences for utilizing reserved
     *        capacity when DefaultTargetCapacityType is set to reserved-capacity.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param list<\Aws\Services\Ec2\Shape\DescribeFleetError>|null $errors
     * @param list<\Aws\Services\Ec2\Shape\DescribeFleetsInstances>|null $instances
     * @param ?string $context Reserved.
     */
    public function __construct(
        FleetActivityStatus|string|null $activityStatus = null,
        public readonly ?float $createTime = null,
        public readonly ?string $fleetId = null,
        FleetStateCode|string|null $fleetState = null,
        public readonly ?string $clientToken = null,
        FleetExcessCapacityTerminationPolicy|string|null $excessCapacityTerminationPolicy = null,
        public readonly ?float $fulfilledCapacity = null,
        public readonly ?float $fulfilledOnDemandCapacity = null,
        public readonly ?array $launchTemplateConfigs = null,
        public readonly ?TargetCapacitySpecification $targetCapacitySpecification = null,
        public readonly ?bool $terminateInstancesWithExpiration = null,
        FleetType|string|null $type = null,
        public readonly ?float $validFrom = null,
        public readonly ?float $validUntil = null,
        public readonly ?bool $replaceUnhealthyInstances = null,
        public readonly ?SpotOptions $spotOptions = null,
        public readonly ?OnDemandOptions $onDemandOptions = null,
        public readonly ?ReservedCapacityOptions $reservedCapacityOptions = null,
        public readonly ?array $tags = null,
        public readonly ?array $errors = null,
        public readonly ?array $instances = null,
        public readonly ?string $context = null
    ) {
        $this->activityStatus = $activityStatus === null || $activityStatus instanceof FleetActivityStatus ? $activityStatus : FleetActivityStatus::fromValue($activityStatus);
        $this->fleetState = $fleetState === null || $fleetState instanceof FleetStateCode ? $fleetState : FleetStateCode::fromValue($fleetState);
        $this->excessCapacityTerminationPolicy = $excessCapacityTerminationPolicy === null || $excessCapacityTerminationPolicy instanceof FleetExcessCapacityTerminationPolicy ? $excessCapacityTerminationPolicy : FleetExcessCapacityTerminationPolicy::fromValue($excessCapacityTerminationPolicy);
        $this->type = $type === null || $type instanceof FleetType ? $type : FleetType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetData();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACTIVITY_STATUS = $m[0];
        self::$SCHEMA_CREATE_TIME = $m[1];
        self::$SCHEMA_FLEET_ID = $m[2];
        self::$SCHEMA_FLEET_STATE = $m[3];
        self::$SCHEMA_CLIENT_TOKEN = $m[4];
        self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY = $m[5];
        self::$SCHEMA_FULFILLED_CAPACITY = $m[6];
        self::$SCHEMA_FULFILLED_ON_DEMAND_CAPACITY = $m[7];
        self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS = $m[8];
        self::$SCHEMA_TARGET_CAPACITY_SPECIFICATION = $m[9];
        self::$SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION = $m[10];
        self::$SCHEMA_TYPE = $m[11];
        self::$SCHEMA_VALID_FROM = $m[12];
        self::$SCHEMA_VALID_UNTIL = $m[13];
        self::$SCHEMA_REPLACE_UNHEALTHY_INSTANCES = $m[14];
        self::$SCHEMA_SPOT_OPTIONS = $m[15];
        self::$SCHEMA_ON_DEMAND_OPTIONS = $m[16];
        self::$SCHEMA_RESERVED_CAPACITY_OPTIONS = $m[17];
        self::$SCHEMA_TAGS = $m[18];
        self::$SCHEMA_ERRORS = $m[19];
        self::$SCHEMA_INSTANCES = $m[20];
        self::$SCHEMA_CONTEXT = $m[21];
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
        if (isset($this->activityStatus)) {
            $serializer->serializeString(self::$SCHEMA_ACTIVITY_STATUS, $this->activityStatus->value, 0);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 1);
        }
        if (isset($this->fleetId)) {
            $serializer->serializeString(self::$SCHEMA_FLEET_ID, $this->fleetId, 2);
        }
        if (isset($this->fleetState)) {
            $serializer->serializeString(self::$SCHEMA_FLEET_STATE, $this->fleetState->value, 3);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 4);
        }
        if (isset($this->excessCapacityTerminationPolicy)) {
            $serializer->serializeString(self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY, $this->excessCapacityTerminationPolicy->value, 5);
        }
        if (isset($this->fulfilledCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_FULFILLED_CAPACITY, $this->fulfilledCapacity, 6);
        }
        if (isset($this->fulfilledOnDemandCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_FULFILLED_ON_DEMAND_CAPACITY, $this->fulfilledOnDemandCapacity, 7);
        }
        if (isset($this->launchTemplateConfigs)) {
            $serializer->serializeList(self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS, $this->launchTemplateConfigs, 8);
        }
        if (isset($this->targetCapacitySpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_TARGET_CAPACITY_SPECIFICATION, $this->targetCapacitySpecification, 9);
        }
        if (isset($this->terminateInstancesWithExpiration)) {
            $serializer->serializeBoolean(self::$SCHEMA_TERMINATE_INSTANCES_WITH_EXPIRATION, $this->terminateInstancesWithExpiration, 10);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 11);
        }
        if (isset($this->validFrom)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_FROM, $this->validFrom, 12);
        }
        if (isset($this->validUntil)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALID_UNTIL, $this->validUntil, 13);
        }
        if (isset($this->replaceUnhealthyInstances)) {
            $serializer->serializeBoolean(self::$SCHEMA_REPLACE_UNHEALTHY_INSTANCES, $this->replaceUnhealthyInstances, 14);
        }
        if (isset($this->spotOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_SPOT_OPTIONS, $this->spotOptions, 15);
        }
        if (isset($this->onDemandOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_ON_DEMAND_OPTIONS, $this->onDemandOptions, 16);
        }
        if (isset($this->reservedCapacityOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_RESERVED_CAPACITY_OPTIONS, $this->reservedCapacityOptions, 17);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 18);
        }
        if (isset($this->errors)) {
            $serializer->serializeList(self::$SCHEMA_ERRORS, $this->errors, 19);
        }
        if (isset($this->instances)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCES, $this->instances, 20);
        }
        if (isset($this->context)) {
            $serializer->serializeString(self::$SCHEMA_CONTEXT, $this->context, 21);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->activityStatus,
            1 => $this->createTime,
            2 => $this->fleetId,
            3 => $this->fleetState,
            4 => $this->clientToken,
            5 => $this->excessCapacityTerminationPolicy,
            6 => $this->fulfilledCapacity,
            7 => $this->fulfilledOnDemandCapacity,
            8 => $this->launchTemplateConfigs,
            9 => $this->targetCapacitySpecification,
            10 => $this->terminateInstancesWithExpiration,
            11 => $this->type,
            12 => $this->validFrom,
            13 => $this->validUntil,
            14 => $this->replaceUnhealthyInstances,
            15 => $this->spotOptions,
            16 => $this->onDemandOptions,
            17 => $this->reservedCapacityOptions,
            18 => $this->tags,
            19 => $this->errors,
            20 => $this->instances,
            21 => $this->context,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->activityStatus,
            $this->createTime,
            $this->fleetId,
            $this->fleetState,
            $this->clientToken,
            $this->excessCapacityTerminationPolicy,
            $this->fulfilledCapacity,
            $this->fulfilledOnDemandCapacity,
            $this->launchTemplateConfigs,
            $this->targetCapacitySpecification,
            $this->terminateInstancesWithExpiration,
            $this->type,
            $this->validFrom,
            $this->validUntil,
            $this->replaceUnhealthyInstances,
            $this->spotOptions,
            $this->onDemandOptions,
            $this->reservedCapacityOptions,
            $this->tags,
            $this->errors,
            $this->instances,
            $this->context
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
