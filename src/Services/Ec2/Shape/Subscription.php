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
 * Describes an Infrastructure Performance subscription.
 */
final class Subscription implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Subscription';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_METRIC;
    private static Schema $SCHEMA_STATISTIC;
    private static Schema $SCHEMA_PERIOD;

    public readonly ?MetricType $metric;
    public readonly ?StatisticType $statistic;
    public readonly ?PeriodType $period;

    /**
     * @param ?string $source The Region or Availability Zone that's the source for the subscription. For example,
     *        us-east-1.
     * @param ?string $destination The Region or Availability Zone that's the target for the subscription. For example,
     *        eu-west-1.
     * @param ?MetricType $metric The metric used for the subscription.
     * @param ?StatisticType $statistic The statistic used for the subscription.
     * @param ?PeriodType $period The data aggregation time for the subscription.
     */
    public function __construct(
        public readonly ?string $source = null,
        public readonly ?string $destination = null,
        MetricType|string|null $metric = null,
        StatisticType|string|null $statistic = null,
        PeriodType|string|null $period = null
    ) {
        $this->metric = $metric === null || $metric instanceof MetricType ? $metric : MetricType::fromValue($metric);
        $this->statistic = $statistic === null || $statistic instanceof StatisticType ? $statistic : StatisticType::fromValue($statistic);
        $this->period = $period === null || $period instanceof PeriodType ? $period : PeriodType::fromValue($period);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::subscription();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE = $m[0];
        self::$SCHEMA_DESTINATION = $m[1];
        self::$SCHEMA_METRIC = $m[2];
        self::$SCHEMA_STATISTIC = $m[3];
        self::$SCHEMA_PERIOD = $m[4];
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
        if (isset($this->source)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE, $this->source, 0);
        }
        if (isset($this->destination)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION, $this->destination, 1);
        }
        if (isset($this->metric)) {
            $serializer->serializeString(self::$SCHEMA_METRIC, $this->metric->value, 2);
        }
        if (isset($this->statistic)) {
            $serializer->serializeString(self::$SCHEMA_STATISTIC, $this->statistic->value, 3);
        }
        if (isset($this->period)) {
            $serializer->serializeString(self::$SCHEMA_PERIOD, $this->period->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->source,
            1 => $this->destination,
            2 => $this->metric,
            3 => $this->statistic,
            4 => $this->period,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->source,
            $this->destination,
            $this->metric,
            $this->statistic,
            $this->period
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
