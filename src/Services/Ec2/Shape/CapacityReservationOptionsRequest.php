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
 * Describes the strategy for using unused Capacity Reservations for fulfilling On-Demand capacity. This strategy can
 * only be used if the EC2 Fleet is of type instant. For more information about Capacity Reservations, see On-Demand
 * Capacity Reservations in the Amazon EC2 User Guide. For examples of using Capacity Reservations in an EC2 Fleet, see
 * EC2 Fleet example configurations in the Amazon EC2 User Guide.
 */
final class CapacityReservationOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityReservationOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USAGE_STRATEGY;

    public readonly ?FleetCapacityReservationUsageStrategy $usageStrategy;

    /**
     * @param ?FleetCapacityReservationUsageStrategy $usageStrategy Indicates whether to use unused Capacity Reservations
     *        for fulfilling On-Demand capacity. If you specify use-capacity-reservations-first, the fleet uses unused
     * Capacity
     *        Reservations to fulfill On-Demand capacity up to the target On-Demand capacity. If multiple instance pools
     * have
     *        unused Capacity Reservations, the On-Demand allocation strategy (lowest-price or prioritized) is applied. If
     * the
     *        number of unused Capacity Reservations is less than the On-Demand target capacity, the remaining On-Demand
     * target
     *        capacity is launched according to the On-Demand allocation strategy (lowest-price or prioritized). If you do
     * not
     *        specify a value, the fleet fulfils the On-Demand capacity according to the chosen On-Demand allocation
     * strategy.
     */
    public function __construct(
        FleetCapacityReservationUsageStrategy|string|null $usageStrategy = null
    ) {
        $this->usageStrategy = $usageStrategy === null || $usageStrategy instanceof FleetCapacityReservationUsageStrategy ? $usageStrategy : FleetCapacityReservationUsageStrategy::fromValue($usageStrategy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityReservationOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USAGE_STRATEGY = $m[0];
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
        if (isset($this->usageStrategy)) {
            $serializer->serializeString(self::$SCHEMA_USAGE_STRATEGY, $this->usageStrategy->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->usageStrategy,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->usageStrategy
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
