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
 * The Spot Instance replacement strategy to use when Amazon EC2 emits a rebalance notification signal that your Spot
 * Instance is at an elevated risk of being interrupted. For more information, see Capacity rebalancing in the Amazon
 * EC2 User Guide.
 */
final class FleetSpotCapacityRebalanceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetSpotCapacityRebalanceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPLACEMENT_STRATEGY;
    private static Schema $SCHEMA_TERMINATION_DELAY;

    public readonly ?FleetReplacementStrategy $replacementStrategy;

    /**
     * @param ?FleetReplacementStrategy $replacementStrategy The replacement strategy to use. Only available for fleets of
     *        type maintain. launch - EC2 Fleet launches a replacement Spot Instance when a rebalance notification is
     * emitted for
     *        an existing Spot Instance in the fleet. EC2 Fleet does not terminate the instances that receive a rebalance
     *        notification. You can terminate the old instances, or you can leave them running. You are charged for all
     * instances
     *        while they are running. launch-before-terminate - EC2 Fleet launches a replacement Spot Instance when a
     * rebalance
     *        notification is emitted for an existing Spot Instance in the fleet, and then, after a delay that you specify
     * (in
     *        TerminationDelay), terminates the instances that received a rebalance notification.
     * @param ?int $terminationDelay The amount of time (in seconds) that Amazon EC2 waits before terminating the old Spot
     *        Instance after launching a new replacement Spot Instance. Required when ReplacementStrategy is set to
     *        launch-before-terminate. Not valid when ReplacementStrategy is set to launch. Valid values: Minimum value of
     * 120
     *        seconds. Maximum value of 7200 seconds.
     */
    public function __construct(
        FleetReplacementStrategy|string|null $replacementStrategy = null,
        public readonly ?int $terminationDelay = null
    ) {
        $this->replacementStrategy = $replacementStrategy === null || $replacementStrategy instanceof FleetReplacementStrategy ? $replacementStrategy : FleetReplacementStrategy::fromValue($replacementStrategy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetSpotCapacityRebalanceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPLACEMENT_STRATEGY = $m[0];
        self::$SCHEMA_TERMINATION_DELAY = $m[1];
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
        if (isset($this->replacementStrategy)) {
            $serializer->serializeString(self::$SCHEMA_REPLACEMENT_STRATEGY, $this->replacementStrategy->value, 0);
        }
        if (isset($this->terminationDelay)) {
            $serializer->serializeInteger(self::$SCHEMA_TERMINATION_DELAY, $this->terminationDelay, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->replacementStrategy,
            1 => $this->terminationDelay,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->replacementStrategy,
            $this->terminationDelay
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
