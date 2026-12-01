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
 * The number of units to request. You can choose to set the target capacity as the number of instances. Or you can set
 * the target capacity to a performance characteristic that is important to your application workload, such as vCPUs,
 * memory, or I/O. If the request type is maintain, you can specify a target capacity of 0 and add capacity later. You
 * can use the On-Demand Instance MaxTotalPrice parameter, the Spot Instance MaxTotalPrice parameter, or both parameters
 * to ensure that your fleet cost does not exceed your budget. If you set a maximum price per hour for the On-Demand
 * Instances and Spot Instances in your request, EC2 Fleet will launch instances until it reaches the maximum amount
 * that you're willing to pay. When the maximum amount you're willing to pay is reached, the fleet stops launching
 * instances even if it hasn't met the target capacity. The MaxTotalPrice parameters are located in
 * OnDemandOptionsRequest and SpotOptionsRequest.
 */
final class TargetCapacitySpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TargetCapacitySpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOTAL_TARGET_CAPACITY;
    private static Schema $SCHEMA_ON_DEMAND_TARGET_CAPACITY;
    private static Schema $SCHEMA_SPOT_TARGET_CAPACITY;
    private static Schema $SCHEMA_DEFAULT_TARGET_CAPACITY_TYPE;
    private static Schema $SCHEMA_TARGET_CAPACITY_UNIT_TYPE;

    public readonly ?DefaultTargetCapacityType $defaultTargetCapacityType;
    public readonly ?TargetCapacityUnitType $targetCapacityUnitType;

    /**
     * @param ?int $totalTargetCapacity The number of units to request, filled using the default target capacity type.
     * @param ?int $onDemandTargetCapacity The number of On-Demand units to request.
     * @param ?int $spotTargetCapacity The number of Spot units to request.
     * @param ?DefaultTargetCapacityType $defaultTargetCapacityType The default target capacity type.
     * @param ?TargetCapacityUnitType $targetCapacityUnitType The unit for the target capacity. You can specify this
     *        parameter only when using attributed-based instance type selection. Default: units (the number of instances)
     */
    public function __construct(
        public readonly ?int $totalTargetCapacity = null,
        public readonly ?int $onDemandTargetCapacity = null,
        public readonly ?int $spotTargetCapacity = null,
        DefaultTargetCapacityType|string|null $defaultTargetCapacityType = null,
        TargetCapacityUnitType|string|null $targetCapacityUnitType = null
    ) {
        $this->defaultTargetCapacityType = $defaultTargetCapacityType === null || $defaultTargetCapacityType instanceof DefaultTargetCapacityType ? $defaultTargetCapacityType : DefaultTargetCapacityType::fromValue($defaultTargetCapacityType);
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
        $s = Schemas::targetCapacitySpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOTAL_TARGET_CAPACITY = $m[0];
        self::$SCHEMA_ON_DEMAND_TARGET_CAPACITY = $m[1];
        self::$SCHEMA_SPOT_TARGET_CAPACITY = $m[2];
        self::$SCHEMA_DEFAULT_TARGET_CAPACITY_TYPE = $m[3];
        self::$SCHEMA_TARGET_CAPACITY_UNIT_TYPE = $m[4];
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
        if (isset($this->totalTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_TARGET_CAPACITY, $this->totalTargetCapacity, 0);
        }
        if (isset($this->onDemandTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_ON_DEMAND_TARGET_CAPACITY, $this->onDemandTargetCapacity, 1);
        }
        if (isset($this->spotTargetCapacity)) {
            $serializer->serializeInteger(self::$SCHEMA_SPOT_TARGET_CAPACITY, $this->spotTargetCapacity, 2);
        }
        if (isset($this->defaultTargetCapacityType)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_TARGET_CAPACITY_TYPE, $this->defaultTargetCapacityType->value, 3);
        }
        if (isset($this->targetCapacityUnitType)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_CAPACITY_UNIT_TYPE, $this->targetCapacityUnitType->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->totalTargetCapacity,
            1 => $this->onDemandTargetCapacity,
            2 => $this->spotTargetCapacity,
            3 => $this->defaultTargetCapacityType,
            4 => $this->targetCapacityUnitType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->totalTargetCapacity,
            $this->onDemandTargetCapacity,
            $this->spotTargetCapacity,
            $this->defaultTargetCapacityType,
            $this->targetCapacityUnitType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
