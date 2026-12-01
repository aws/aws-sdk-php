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
 * The strategies for managing your Spot Instances that are at an elevated risk of being interrupted.
 */
final class SpotMaintenanceStrategies implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotMaintenanceStrategies';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_REBALANCE;

    /**
     * @param ?SpotCapacityRebalance $capacityRebalance The Spot Instance replacement strategy to use when Amazon EC2 emits
     *        a signal that your Spot Instance is at an elevated risk of being interrupted. For more information, see
     * Capacity
     *        rebalancing in the Amazon EC2 User Guide.
     */
    public function __construct(
        public readonly ?SpotCapacityRebalance $capacityRebalance = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotMaintenanceStrategies();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_REBALANCE = $m[0];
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
        if (isset($this->capacityRebalance)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_REBALANCE, $this->capacityRebalance, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityRebalance,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityRebalance
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
