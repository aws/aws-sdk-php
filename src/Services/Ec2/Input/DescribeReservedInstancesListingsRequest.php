<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for DescribeReservedInstancesListings.
 */
final class DescribeReservedInstancesListingsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeReservedInstancesListingsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESERVED_INSTANCES_ID;
    private static Schema $SCHEMA_RESERVED_INSTANCES_LISTING_ID;
    private static Schema $SCHEMA_FILTERS;

    /**
     * @param ?string $reservedInstancesId One or more Reserved Instance IDs.
     * @param ?string $reservedInstancesListingId One or more Reserved Instance listing IDs.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     */
    public function __construct(
        public readonly ?string $reservedInstancesId = null,
        public readonly ?string $reservedInstancesListingId = null,
        public readonly ?array $filters = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeReservedInstancesListingsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESERVED_INSTANCES_ID = $m[0];
        self::$SCHEMA_RESERVED_INSTANCES_LISTING_ID = $m[1];
        self::$SCHEMA_FILTERS = $m[2];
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
        if (isset($this->reservedInstancesId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_ID, $this->reservedInstancesId, 0);
        }
        if (isset($this->reservedInstancesListingId)) {
            $serializer->serializeString(self::$SCHEMA_RESERVED_INSTANCES_LISTING_ID, $this->reservedInstancesListingId, 1);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->reservedInstancesId,
            1 => $this->reservedInstancesListingId,
            2 => $this->filters,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->reservedInstancesId,
            $this->reservedInstancesListingId,
            $this->filters
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
