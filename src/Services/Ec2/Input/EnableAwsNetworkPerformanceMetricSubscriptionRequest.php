<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\MetricType;
use Aws\Services\Ec2\Shape\StatisticType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class EnableAwsNetworkPerformanceMetricSubscriptionRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EnableAwsNetworkPerformanceMetricSubscriptionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_METRIC;
    private static Schema $SCHEMA_STATISTIC;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?MetricType $metric;
    public readonly ?StatisticType $statistic;

    /**
     * @param ?string $source The source Region (like us-east-1) or Availability Zone ID (like use1-az1) that the metric
     *        subscription is enabled for. If you use Availability Zone IDs, the Source and Destination Availability Zones
     * must be
     *        in the same Region.
     * @param ?string $destination The target Region (like us-east-2) or Availability Zone ID (like use2-az2) that the
     *        metric subscription is enabled for. If you use Availability Zone IDs, the Source and Destination Availability
     * Zones
     *        must be in the same Region.
     * @param ?MetricType $metric The metric used for the enabled subscription.
     * @param ?StatisticType $statistic The statistic used for the enabled subscription.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $source = null,
        public readonly ?string $destination = null,
        MetricType|string|null $metric = null,
        StatisticType|string|null $statistic = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->metric = $metric === null || $metric instanceof MetricType ? $metric : MetricType::fromValue($metric);
        $this->statistic = $statistic === null || $statistic instanceof StatisticType ? $statistic : StatisticType::fromValue($statistic);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::enableAwsNetworkPerformanceMetricSubscriptionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE = $m[0];
        self::$SCHEMA_DESTINATION = $m[1];
        self::$SCHEMA_METRIC = $m[2];
        self::$SCHEMA_STATISTIC = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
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
            4 => $this->dryRun,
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
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
