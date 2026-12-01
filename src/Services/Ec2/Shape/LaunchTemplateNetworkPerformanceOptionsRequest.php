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
 * When you configure network performance options in your launch template, your instance is geared for performance
 * improvements based on the workload that it runs as soon as it's available.
 */
final class LaunchTemplateNetworkPerformanceOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateNetworkPerformanceOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BANDWIDTH_WEIGHTING;

    public readonly ?InstanceBandwidthWeighting $bandwidthWeighting;

    /**
     * @param ?InstanceBandwidthWeighting $bandwidthWeighting Specify the bandwidth weighting option to boost the associated
     *        type of baseline bandwidth, as follows: default This option uses the standard bandwidth configuration for your
     *        instance type. vpc-1 This option boosts your networking baseline bandwidth and reduces your EBS baseline
     * bandwidth.
     *        ebs-1 This option boosts your EBS baseline bandwidth and reduces your networking baseline bandwidth.
     */
    public function __construct(
        InstanceBandwidthWeighting|string|null $bandwidthWeighting = null
    ) {
        $this->bandwidthWeighting = $bandwidthWeighting === null || $bandwidthWeighting instanceof InstanceBandwidthWeighting ? $bandwidthWeighting : InstanceBandwidthWeighting::fromValue($bandwidthWeighting);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplateNetworkPerformanceOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BANDWIDTH_WEIGHTING = $m[0];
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
        if (isset($this->bandwidthWeighting)) {
            $serializer->serializeString(self::$SCHEMA_BANDWIDTH_WEIGHTING, $this->bandwidthWeighting->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->bandwidthWeighting,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->bandwidthWeighting
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
