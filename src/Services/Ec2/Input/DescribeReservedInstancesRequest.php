<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\OfferingClassType;
use Aws\Services\Ec2\Shape\OfferingTypeValues;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for DescribeReservedInstances.
 */
final class DescribeReservedInstancesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeReservedInstancesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OFFERING_CLASS;
    private static Schema $SCHEMA_RESERVED_INSTANCES_IDS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_OFFERING_TYPE;

    public readonly ?OfferingClassType $offeringClass;
    public readonly ?OfferingTypeValues $offeringType;

    /**
     * @param ?OfferingClassType $offeringClass Describes whether the Reserved Instance is Standard or Convertible.
     * @param list<string>|null $reservedInstancesIds
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?OfferingTypeValues $offeringType The Reserved Instance offering type. If you are using tools that predate the
     *        2011-11-01 API version, you only have access to the Medium Utilization Reserved Instance offering type.
     */
    public function __construct(
        OfferingClassType|string|null $offeringClass = null,
        public readonly ?array $reservedInstancesIds = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $filters = null,
        OfferingTypeValues|string|null $offeringType = null
    ) {
        $this->offeringClass = $offeringClass === null || $offeringClass instanceof OfferingClassType ? $offeringClass : OfferingClassType::fromValue($offeringClass);
        $this->offeringType = $offeringType === null || $offeringType instanceof OfferingTypeValues ? $offeringType : OfferingTypeValues::fromValue($offeringType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeReservedInstancesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OFFERING_CLASS = $m[0];
        self::$SCHEMA_RESERVED_INSTANCES_IDS = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_FILTERS = $m[3];
        self::$SCHEMA_OFFERING_TYPE = $m[4];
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
        if (isset($this->offeringClass)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_CLASS, $this->offeringClass->value, 0);
        }
        if (isset($this->reservedInstancesIds)) {
            $serializer->serializeList(self::$SCHEMA_RESERVED_INSTANCES_IDS, $this->reservedInstancesIds, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 3);
        }
        if (isset($this->offeringType)) {
            $serializer->serializeString(self::$SCHEMA_OFFERING_TYPE, $this->offeringType->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->offeringClass,
            1 => $this->reservedInstancesIds,
            2 => $this->dryRun,
            3 => $this->filters,
            4 => $this->offeringType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->offeringClass,
            $this->reservedInstancesIds,
            $this->dryRun,
            $this->filters,
            $this->offeringType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
