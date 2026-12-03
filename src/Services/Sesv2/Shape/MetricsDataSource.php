<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains details about the data source for the metrics export.
 */
final class MetricsDataSource implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#MetricsDataSource';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DIMENSIONS;
    private static Schema $SCHEMA_NAMESPACE;
    private static Schema $SCHEMA_METRICS;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;

    public readonly ?MetricNamespace $namespace;

    /**
     * @param array<\Aws\Services\Sesv2\Shape\MetricDimensionName, list<string>>|null $dimensions
     * @param ?MetricNamespace $namespace The metrics namespace - e.g., VDM.
     * @param list<\Aws\Services\Sesv2\Shape\ExportMetric>|null $metrics
     * @param ?float $startDate Represents the start date for the export interval as a timestamp.
     * @param ?float $endDate Represents the end date for the export interval as a timestamp.
     */
    public function __construct(
        public readonly ?array $dimensions = null,
        MetricNamespace|string|null $namespace = null,
        public readonly ?array $metrics = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null
    ) {
        $this->namespace = $namespace === null || $namespace instanceof MetricNamespace ? $namespace : MetricNamespace::fromValue($namespace);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::metricsDataSource();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DIMENSIONS = $m[0];
        self::$SCHEMA_NAMESPACE = $m[1];
        self::$SCHEMA_METRICS = $m[2];
        self::$SCHEMA_START_DATE = $m[3];
        self::$SCHEMA_END_DATE = $m[4];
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
        if (isset($this->dimensions)) {
            $serializer->serializeMap(self::$SCHEMA_DIMENSIONS, $this->dimensions, 0);
        }
        if (isset($this->namespace)) {
            $serializer->serializeString(self::$SCHEMA_NAMESPACE, $this->namespace->value, 1);
        }
        if (isset($this->metrics)) {
            $serializer->serializeList(self::$SCHEMA_METRICS, $this->metrics, 2);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 3);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dimensions,
            1 => $this->namespace,
            2 => $this->metrics,
            3 => $this->startDate,
            4 => $this->endDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dimensions,
            $this->namespace,
            $this->metrics,
            $this->startDate,
            $this->endDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
