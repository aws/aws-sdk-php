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
 * Describes the optimized EBS performance for supported instance types.
 */
final class EbsOptimizedInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EbsOptimizedInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BASELINE_BANDWIDTH_IN_MBPS;
    private static Schema $SCHEMA_BASELINE_THROUGHPUT_IN_M_BPS;
    private static Schema $SCHEMA_BASELINE_IOPS;
    private static Schema $SCHEMA_MAXIMUM_BANDWIDTH_IN_MBPS;
    private static Schema $SCHEMA_MAXIMUM_THROUGHPUT_IN_M_BPS;
    private static Schema $SCHEMA_MAXIMUM_IOPS;

    /**
     * @param ?int $baselineBandwidthInMbps The baseline bandwidth performance for an EBS-optimized instance type, in Mbps.
     * @param ?float $baselineThroughputInMBps The baseline throughput performance for an EBS-optimized instance type, in
     *        MB/s.
     * @param ?int $baselineIops The baseline input/output storage operations per seconds for an EBS-optimized instance
     *        type.
     * @param ?int $maximumBandwidthInMbps The maximum bandwidth performance for an EBS-optimized instance type, in Mbps.
     * @param ?float $maximumThroughputInMBps The maximum throughput performance for an EBS-optimized instance type, in
     *        MB/s.
     * @param ?int $maximumIops The maximum input/output storage operations per second for an EBS-optimized instance type.
     */
    public function __construct(
        public readonly ?int $baselineBandwidthInMbps = null,
        public readonly ?float $baselineThroughputInMBps = null,
        public readonly ?int $baselineIops = null,
        public readonly ?int $maximumBandwidthInMbps = null,
        public readonly ?float $maximumThroughputInMBps = null,
        public readonly ?int $maximumIops = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ebsOptimizedInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BASELINE_BANDWIDTH_IN_MBPS = $m[0];
        self::$SCHEMA_BASELINE_THROUGHPUT_IN_M_BPS = $m[1];
        self::$SCHEMA_BASELINE_IOPS = $m[2];
        self::$SCHEMA_MAXIMUM_BANDWIDTH_IN_MBPS = $m[3];
        self::$SCHEMA_MAXIMUM_THROUGHPUT_IN_M_BPS = $m[4];
        self::$SCHEMA_MAXIMUM_IOPS = $m[5];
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
        if (isset($this->baselineBandwidthInMbps)) {
            $serializer->serializeInteger(self::$SCHEMA_BASELINE_BANDWIDTH_IN_MBPS, $this->baselineBandwidthInMbps, 0);
        }
        if (isset($this->baselineThroughputInMBps)) {
            $serializer->serializeFloat(self::$SCHEMA_BASELINE_THROUGHPUT_IN_M_BPS, $this->baselineThroughputInMBps, 1);
        }
        if (isset($this->baselineIops)) {
            $serializer->serializeInteger(self::$SCHEMA_BASELINE_IOPS, $this->baselineIops, 2);
        }
        if (isset($this->maximumBandwidthInMbps)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_BANDWIDTH_IN_MBPS, $this->maximumBandwidthInMbps, 3);
        }
        if (isset($this->maximumThroughputInMBps)) {
            $serializer->serializeFloat(self::$SCHEMA_MAXIMUM_THROUGHPUT_IN_M_BPS, $this->maximumThroughputInMBps, 4);
        }
        if (isset($this->maximumIops)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_IOPS, $this->maximumIops, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->baselineBandwidthInMbps,
            1 => $this->baselineThroughputInMBps,
            2 => $this->baselineIops,
            3 => $this->maximumBandwidthInMbps,
            4 => $this->maximumThroughputInMBps,
            5 => $this->maximumIops,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->baselineBandwidthInMbps,
            $this->baselineThroughputInMBps,
            $this->baselineIops,
            $this->maximumBandwidthInMbps,
            $this->maximumThroughputInMBps,
            $this->maximumIops
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
