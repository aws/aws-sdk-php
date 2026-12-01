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
 * Describes overrides for a launch template.
 */
final class LaunchTemplateOverrides implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateOverrides';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_SPOT_PRICE;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_WEIGHTED_CAPACITY;
    private static Schema $SCHEMA_PRIORITY;
    private static Schema $SCHEMA_INSTANCE_REQUIREMENTS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?InstanceType $instanceType;

    /**
     * @param ?InstanceType $instanceType The instance type.
     * @param ?string $spotPrice The maximum price per unit hour that you are willing to pay for a Spot Instance. We do not
     *        recommend using this parameter because it can lead to increased interruptions. If you do not specify this
     * parameter,
     *        you will pay the current Spot price. If you specify a maximum price, your instances will be interrupted more
     *        frequently than if you do not specify this parameter.
     * @param ?string $subnetId The ID of the subnet in which to launch the instances.
     * @param ?string $availabilityZone The Availability Zone in which to launch the instances. For example, us-east-2a.
     *        Either AvailabilityZone or AvailabilityZoneId must be specified in the request, but not both.
     * @param ?float $weightedCapacity The number of units provided by the specified instance type. These are the same units
     *        that you chose to set the target capacity in terms of instances, or a performance characteristic such as
     * vCPUs,
     *        memory, or I/O. If the target capacity divided by this value is not a whole number, Amazon EC2 rounds the
     * number of
     *        instances to the next whole number. If this value is not specified, the default is 1. When specifying weights,
     * the
     *        price used in the lowestPrice and priceCapacityOptimized allocation strategies is per unit hour (where the
     * instance
     *        price is divided by the specified weight). However, if all the specified weights are above the requested
     *        TargetCapacity, resulting in only 1 instance being launched, the price used is per instance hour.
     * @param ?float $priority The priority for the launch template override. The highest priority is launched first. If
     *        OnDemandAllocationStrategy is set to prioritized, Spot Fleet uses priority to determine which launch template
     *        override to use first in fulfilling On-Demand capacity. If the Spot AllocationStrategy is set to
     *        capacityOptimizedPrioritized, Spot Fleet uses priority on a best-effort basis to determine which launch
     * template
     *        override to use in fulfilling Spot capacity, but optimizes for capacity first. Valid values are whole numbers
     *        starting at 0. The lower the number, the higher the priority. If no number is set, the launch template
     * override has
     *        the lowest priority. You can set the same priority for different launch template overrides.
     * @param ?InstanceRequirements $instanceRequirements The instance requirements. When you specify instance requirements,
     *        Amazon EC2 will identify instance types with the provided requirements, and then use your On-Demand and Spot
     *        allocation strategies to launch instances from these instance types, in the same way as when you specify a
     * list of
     *        instance types. If you specify InstanceRequirements, you can't specify InstanceType.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which to launch the instances. For example,
     *        use2-az1. Either AvailabilityZone or AvailabilityZoneId must be specified in the request, but not both.
     */
    public function __construct(
        InstanceType|string|null $instanceType = null,
        public readonly ?string $spotPrice = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?float $weightedCapacity = null,
        public readonly ?float $priority = null,
        public readonly ?InstanceRequirements $instanceRequirements = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplateOverrides();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_TYPE = $m[0];
        self::$SCHEMA_SPOT_PRICE = $m[1];
        self::$SCHEMA_SUBNET_ID = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[3];
        self::$SCHEMA_WEIGHTED_CAPACITY = $m[4];
        self::$SCHEMA_PRIORITY = $m[5];
        self::$SCHEMA_INSTANCE_REQUIREMENTS = $m[6];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[7];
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
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 0);
        }
        if (isset($this->spotPrice)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_PRICE, $this->spotPrice, 1);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 2);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 3);
        }
        if (isset($this->weightedCapacity)) {
            $serializer->serializeFloat(self::$SCHEMA_WEIGHTED_CAPACITY, $this->weightedCapacity, 4);
        }
        if (isset($this->priority)) {
            $serializer->serializeFloat(self::$SCHEMA_PRIORITY, $this->priority, 5);
        }
        if (isset($this->instanceRequirements)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_REQUIREMENTS, $this->instanceRequirements, 6);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceType,
            1 => $this->spotPrice,
            2 => $this->subnetId,
            3 => $this->availabilityZone,
            4 => $this->weightedCapacity,
            5 => $this->priority,
            6 => $this->instanceRequirements,
            7 => $this->availabilityZoneId,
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
            $this->spotPrice,
            $this->subnetId,
            $this->availabilityZone,
            $this->weightedCapacity,
            $this->priority,
            $this->instanceRequirements,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
