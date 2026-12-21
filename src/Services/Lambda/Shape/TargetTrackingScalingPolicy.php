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
 * A scaling policy for the capacity provider that automatically adjusts capacity to maintain a target value for a
 * specific metric.
 */
final class TargetTrackingScalingPolicy implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#TargetTrackingScalingPolicy';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PREDEFINED_METRIC_TYPE;
    private static Schema $SCHEMA_TARGET_VALUE;

    public readonly ?CapacityProviderPredefinedMetricType $predefinedMetricType;

    /**
     * @param ?CapacityProviderPredefinedMetricType $predefinedMetricType The predefined metric type to track for scaling
     *        decisions. Use LambdaCapacityProviderAverageCPUUtilization to scale on the average CPU utilization of compute
     *        instances, or LambdaCapacityProviderAverageGPUUtilization to scale on the average GPU utilization of GPU
     * instances.
     * @param ?float $targetValue The target value for the metric that the scaling policy attempts to maintain through
     *        scaling actions.
     */
    public function __construct(
        CapacityProviderPredefinedMetricType|string|null $predefinedMetricType = null,
        public readonly ?float $targetValue = null
    ) {
        $this->predefinedMetricType = $predefinedMetricType === null || $predefinedMetricType instanceof CapacityProviderPredefinedMetricType ? $predefinedMetricType : CapacityProviderPredefinedMetricType::fromValue($predefinedMetricType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::targetTrackingScalingPolicy();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PREDEFINED_METRIC_TYPE = $m[0];
        self::$SCHEMA_TARGET_VALUE = $m[1];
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
        if (isset($this->predefinedMetricType)) {
            $serializer->serializeString(self::$SCHEMA_PREDEFINED_METRIC_TYPE, $this->predefinedMetricType->value, 0);
        }
        if (isset($this->targetValue)) {
            $serializer->serializeFloat(self::$SCHEMA_TARGET_VALUE, $this->targetValue, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->predefinedMetricType,
            1 => $this->targetValue,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->predefinedMetricType,
            $this->targetValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
