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
 * Describes the cost allocation policy document for Amazon VPC peering connections.
 */
final class PcxFlexCostAllocationPolicyDocument implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PcxFlexCostAllocationPolicyDocument';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPORTING_GRANULARITY;
    private static Schema $SCHEMA_DIMENSIONS;
    private static Schema $SCHEMA_CIDR_RANGE_SPECIFICATIONS;

    /**
     * @param list<\Aws\Services\Ec2\Shape\FlexCostAllocationReportingGranularity>|null $reportingGranularity
     * @param list<\Aws\Services\Ec2\Shape\FlexCostAllocationCostDimension>|null $dimensions
     * @param ?FlexCostAllocationCidrRangeSpecifications $cidrRangeSpecifications The CIDR range mappings to use for cost
     *        allocation. Specify this value when ReportingGranularity is cidr, and omit it otherwise.
     */
    public function __construct(
        public readonly ?array $reportingGranularity = null,
        public readonly ?array $dimensions = null,
        public readonly ?FlexCostAllocationCidrRangeSpecifications $cidrRangeSpecifications = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::pcxFlexCostAllocationPolicyDocument();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPORTING_GRANULARITY = $m[0];
        self::$SCHEMA_DIMENSIONS = $m[1];
        self::$SCHEMA_CIDR_RANGE_SPECIFICATIONS = $m[2];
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
        if (isset($this->reportingGranularity)) {
            $serializer->serializeList(self::$SCHEMA_REPORTING_GRANULARITY, $this->reportingGranularity, 0);
        }
        if (isset($this->dimensions)) {
            $serializer->serializeList(self::$SCHEMA_DIMENSIONS, $this->dimensions, 1);
        }
        if (isset($this->cidrRangeSpecifications)) {
            $serializer->serializeStruct(self::$SCHEMA_CIDR_RANGE_SPECIFICATIONS, $this->cidrRangeSpecifications, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reportingGranularity,
            1 => $this->dimensions,
            2 => $this->cidrRangeSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reportingGranularity,
            $this->dimensions,
            $this->cidrRangeSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
