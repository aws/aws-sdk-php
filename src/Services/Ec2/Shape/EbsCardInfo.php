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
 * Describes the performance characteristics of an EBS card on the instance type.
 */
final class EbsCardInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#EbsCardInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EBS_CARD_INDEX;
    private static Schema $SCHEMA_BASELINE_BANDWIDTH_IN_MBPS;
    private static Schema $SCHEMA_BASELINE_THROUGHPUT_IN_M_BPS;
    private static Schema $SCHEMA_BASELINE_IOPS;
    private static Schema $SCHEMA_MAXIMUM_BANDWIDTH_IN_MBPS;
    private static Schema $SCHEMA_MAXIMUM_THROUGHPUT_IN_M_BPS;
    private static Schema $SCHEMA_MAXIMUM_IOPS;

    /**
     * @param ?int $ebsCardIndex The index of the EBS card.
     * @param ?int $baselineBandwidthInMbps The baseline bandwidth performance for the EBS card, in Mbps.
     * @param ?float $baselineThroughputInMBps The baseline throughput performance for the EBS card, in MBps.
     * @param ?int $baselineIops The baseline IOPS performance for the EBS card.
     * @param ?int $maximumBandwidthInMbps The maximum bandwidth performance for the EBS card, in Mbps.
     * @param ?float $maximumThroughputInMBps The maximum throughput performance for the EBS card, in MBps.
     * @param ?int $maximumIops The maximum IOPS performance for the EBS card.
     */
    public function __construct(
        public readonly ?int $ebsCardIndex = null,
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
        $s = Schemas::ebsCardInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EBS_CARD_INDEX = $m[0];
        self::$SCHEMA_BASELINE_BANDWIDTH_IN_MBPS = $m[1];
        self::$SCHEMA_BASELINE_THROUGHPUT_IN_M_BPS = $m[2];
        self::$SCHEMA_BASELINE_IOPS = $m[3];
        self::$SCHEMA_MAXIMUM_BANDWIDTH_IN_MBPS = $m[4];
        self::$SCHEMA_MAXIMUM_THROUGHPUT_IN_M_BPS = $m[5];
        self::$SCHEMA_MAXIMUM_IOPS = $m[6];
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
        if (isset($this->ebsCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_EBS_CARD_INDEX, $this->ebsCardIndex, 0);
        }
        if (isset($this->baselineBandwidthInMbps)) {
            $serializer->serializeInteger(self::$SCHEMA_BASELINE_BANDWIDTH_IN_MBPS, $this->baselineBandwidthInMbps, 1);
        }
        if (isset($this->baselineThroughputInMBps)) {
            $serializer->serializeFloat(self::$SCHEMA_BASELINE_THROUGHPUT_IN_M_BPS, $this->baselineThroughputInMBps, 2);
        }
        if (isset($this->baselineIops)) {
            $serializer->serializeInteger(self::$SCHEMA_BASELINE_IOPS, $this->baselineIops, 3);
        }
        if (isset($this->maximumBandwidthInMbps)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_BANDWIDTH_IN_MBPS, $this->maximumBandwidthInMbps, 4);
        }
        if (isset($this->maximumThroughputInMBps)) {
            $serializer->serializeFloat(self::$SCHEMA_MAXIMUM_THROUGHPUT_IN_M_BPS, $this->maximumThroughputInMBps, 5);
        }
        if (isset($this->maximumIops)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_IOPS, $this->maximumIops, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ebsCardIndex,
            1 => $this->baselineBandwidthInMbps,
            2 => $this->baselineThroughputInMBps,
            3 => $this->baselineIops,
            4 => $this->maximumBandwidthInMbps,
            5 => $this->maximumThroughputInMBps,
            6 => $this->maximumIops,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ebsCardIndex,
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
