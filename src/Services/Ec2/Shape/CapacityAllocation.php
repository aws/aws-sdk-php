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
 * Information about instance capacity usage for a Capacity Reservation.
 */
final class CapacityAllocation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityAllocation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_TYPE;
    private static Schema $SCHEMA_COUNT;
    private static Schema $SCHEMA_ALLOCATION_METADATA;

    public readonly ?AllocationType $allocationType;

    /**
     * @param ?AllocationType $allocationType The usage type. used indicates that the instance capacity is in use by
     *        instances that are running in the Capacity Reservation.
     * @param ?int $count The amount of instance capacity associated with the usage. For example a value of 4 indicates that
     *        instance capacity for 4 instances is currently in use.
     * @param list<\Aws\Services\Ec2\Shape\CapacityAllocationMetadataEntry>|null $allocationMetadata
     */
    public function __construct(
        AllocationType|string|null $allocationType = null,
        public readonly ?int $count = null,
        public readonly ?array $allocationMetadata = null
    ) {
        $this->allocationType = $allocationType === null || $allocationType instanceof AllocationType ? $allocationType : AllocationType::fromValue($allocationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityAllocation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_TYPE = $m[0];
        self::$SCHEMA_COUNT = $m[1];
        self::$SCHEMA_ALLOCATION_METADATA = $m[2];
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
        if (isset($this->allocationType)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_TYPE, $this->allocationType->value, 0);
        }
        if (isset($this->count)) {
            $serializer->serializeInteger(self::$SCHEMA_COUNT, $this->count, 1);
        }
        if (isset($this->allocationMetadata)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_METADATA, $this->allocationMetadata, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationType,
            1 => $this->count,
            2 => $this->allocationMetadata,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationType,
            $this->count,
            $this->allocationMetadata
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
