<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ExcessCapacityTerminationPolicy;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for ModifySpotFleetRequest.
 */
final class ModifySpotFleetRequestRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifySpotFleetRequestRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SPOT_FLEET_REQUEST_ID;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_CONFIGS;
    private static Schema $SCHEMA_ON_DEMAND_TARGET_CAPACITY;
    private static Schema $SCHEMA_CONTEXT;
    private static Schema $SCHEMA_TARGET_CAPACITY;
    private static Schema $SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY;

    public readonly ?ExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy;

    /**
     * @param ?string $spotFleetRequestId The ID of the Spot Fleet request.
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateConfig>|null $launchTemplateConfigs
     * @param ?int $onDemandTargetCapacity The number of On-Demand Instances in the fleet.
     * @param ?string $context Reserved.
     * @param ?int $targetCapacity The size of the fleet.
     * @param ?ExcessCapacityTerminationPolicy $excessCapacityTerminationPolicy Indicates whether running instances should
     *        be terminated if the target capacity of the Spot Fleet request is decreased below the current size of the Spot
     * Fleet.
     *        Supported only for fleets of type maintain.
     */
    public function __construct(
        public readonly ?string $spotFleetRequestId = null,
        public readonly ?array $launchTemplateConfigs = null,
        public readonly ?int $onDemandTargetCapacity = null,
        public readonly ?string $context = null,
        public readonly ?int $targetCapacity = null,
        ExcessCapacityTerminationPolicy|string|null $excessCapacityTerminationPolicy = null
    ) {
        $this->excessCapacityTerminationPolicy = $excessCapacityTerminationPolicy === null || $excessCapacityTerminationPolicy instanceof ExcessCapacityTerminationPolicy ? $excessCapacityTerminationPolicy : ExcessCapacityTerminationPolicy::fromValue($excessCapacityTerminationPolicy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifySpotFleetRequestRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SPOT_FLEET_REQUEST_ID = $m[0];
        self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS = $m[1];
        self::$SCHEMA_ON_DEMAND_TARGET_CAPACITY = $m[2];
        self::$SCHEMA_CONTEXT = $m[3];
        self::$SCHEMA_TARGET_CAPACITY = $m[4];
        self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY = $m[5];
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
        if (isset($this->spotFleetRequestId)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_FLEET_REQUEST_ID, $this->spotFleetRequestId, 0);
        }
        if (isset($this->launchTemplateConfigs)) {
            $serializer->serializeList(self::$SCHEMA_LAUNCH_TEMPLATE_CONFIGS, $this->launchTemplateConfigs, 1);
        }
        if (isset($this->onDemandTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_ON_DEMAND_TARGET_CAPACITY, $this->onDemandTargetCapacity, 2);
        }
        if (isset($this->context)) {
            $serializer->serializeString(self::$SCHEMA_CONTEXT, $this->context, 3);
        }
        if (isset($this->targetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_CAPACITY, $this->targetCapacity, 4);
        }
        if (isset($this->excessCapacityTerminationPolicy)) {
            $serializer->serializeString(self::$SCHEMA_EXCESS_CAPACITY_TERMINATION_POLICY, $this->excessCapacityTerminationPolicy->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->spotFleetRequestId,
            1 => $this->launchTemplateConfigs,
            2 => $this->onDemandTargetCapacity,
            3 => $this->context,
            4 => $this->targetCapacity,
            5 => $this->excessCapacityTerminationPolicy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->spotFleetRequestId,
            $this->launchTemplateConfigs,
            $this->onDemandTargetCapacity,
            $this->context,
            $this->targetCapacity,
            $this->excessCapacityTerminationPolicy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
