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
 * Contains a single data point from a capacity metrics query, including the dimension values, timestamp, and metric
 * values for that specific combination.
 */
final class MetricDataResult implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MetricDataResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DIMENSION;
    private static Schema $SCHEMA_TIMESTAMP;
    private static Schema $SCHEMA_METRIC_VALUES;

    /**
     * @param ?CapacityManagerDimension $dimension The dimension values that identify this specific data point, such as
     *        account ID, region, and instance family.
     * @param ?float $timestamp The timestamp for this data point, indicating when the capacity usage occurred.
     * @param list<\Aws\Services\Ec2\Shape\MetricValue>|null $metricValues
     */
    public function __construct(
        public readonly ?CapacityManagerDimension $dimension = null,
        public readonly ?float $timestamp = null,
        public readonly ?array $metricValues = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::metricDataResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DIMENSION = $m[0];
        self::$SCHEMA_TIMESTAMP = $m[1];
        self::$SCHEMA_METRIC_VALUES = $m[2];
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
        if (isset($this->dimension)) {
            $serializer->serializeStruct(self::$SCHEMA_DIMENSION, $this->dimension, 0);
        }
        if (isset($this->timestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TIMESTAMP, $this->timestamp, 1);
        }
        if (isset($this->metricValues)) {
            $serializer->serializeList(self::$SCHEMA_METRIC_VALUES, $this->metricValues, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dimension,
            1 => $this->timestamp,
            2 => $this->metricValues,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dimension,
            $this->timestamp,
            $this->metricValues
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
