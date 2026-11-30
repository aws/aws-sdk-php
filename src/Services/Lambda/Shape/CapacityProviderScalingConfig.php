<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Configuration that defines how the capacity provider scales compute instances based on demand and policies.
 */
final class CapacityProviderScalingConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CapacityProviderScalingConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAX_V_CPU_COUNT;
    private static Schema $SCHEMA_SCALING_MODE;
    private static Schema $SCHEMA_SCALING_POLICIES;

    public readonly ?CapacityProviderScalingMode $scalingMode;

    /**
     * @param ?int $maxVCpuCount The maximum number of vCPUs that the capacity provider can provision across all compute
     *        instances.
     * @param ?CapacityProviderScalingMode $scalingMode The scaling mode that determines how the capacity provider responds
     *        to changes in demand.
     * @param list<\Aws\Services\Lambda\Shape\TargetTrackingScalingPolicy>|null $scalingPolicies
     */
    public function __construct(
        public readonly ?int $maxVCpuCount = null,
        CapacityProviderScalingMode|string|null $scalingMode = null,
        public readonly ?array $scalingPolicies = null
    ) {
        $this->scalingMode = $scalingMode === null || $scalingMode instanceof CapacityProviderScalingMode ? $scalingMode : CapacityProviderScalingMode::fromValue($scalingMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityProviderScalingConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAX_V_CPU_COUNT = $m[0];
        self::$SCHEMA_SCALING_MODE = $m[1];
        self::$SCHEMA_SCALING_POLICIES = $m[2];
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
        if (isset($this->maxVCpuCount)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_V_CPU_COUNT, $this->maxVCpuCount, 0);
        }
        if (isset($this->scalingMode)) {
            $serializer->serializeString(self::$SCHEMA_SCALING_MODE, $this->scalingMode->value, 1);
        }
        if (isset($this->scalingPolicies)) {
            $serializer->serializeList(self::$SCHEMA_SCALING_POLICIES, $this->scalingPolicies, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->maxVCpuCount,
            1 => $this->scalingMode,
            2 => $this->scalingPolicies,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->maxVCpuCount,
            $this->scalingMode,
            $this->scalingPolicies
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
