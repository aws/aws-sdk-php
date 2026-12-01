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
 * Describes the Classic Load Balancers and target groups to attach to a Spot Fleet request.
 */
final class LoadBalancersConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LoadBalancersConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLASSIC_LOAD_BALANCERS_CONFIG;
    private static Schema $SCHEMA_TARGET_GROUPS_CONFIG;

    /**
     * @param ?ClassicLoadBalancersConfig $classicLoadBalancersConfig The Classic Load Balancers.
     * @param ?TargetGroupsConfig $targetGroupsConfig The target groups.
     */
    public function __construct(
        public readonly ?ClassicLoadBalancersConfig $classicLoadBalancersConfig = null,
        public readonly ?TargetGroupsConfig $targetGroupsConfig = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::loadBalancersConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLASSIC_LOAD_BALANCERS_CONFIG = $m[0];
        self::$SCHEMA_TARGET_GROUPS_CONFIG = $m[1];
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
        if (isset($this->classicLoadBalancersConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_CLASSIC_LOAD_BALANCERS_CONFIG, $this->classicLoadBalancersConfig, 0);
        }
        if (isset($this->targetGroupsConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_TARGET_GROUPS_CONFIG, $this->targetGroupsConfig, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->classicLoadBalancersConfig,
            1 => $this->targetGroupsConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->classicLoadBalancersConfig,
            $this->targetGroupsConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
