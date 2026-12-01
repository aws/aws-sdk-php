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
 * Represents a filter condition for Capacity Manager queries. Contains dimension-based filtering criteria used to
 * narrow down metric data and dimension results.
 */
final class CapacityManagerCondition implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityManagerCondition';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DIMENSION_CONDITION;

    /**
     * @param ?DimensionCondition $dimensionCondition The dimension-based condition that specifies how to filter the data
     *        based on dimension values.
     */
    public function __construct(
        public readonly ?DimensionCondition $dimensionCondition = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityManagerCondition();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DIMENSION_CONDITION = $m[0];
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
        if (isset($this->dimensionCondition)) {
            $serializer->serializeStruct(self::$SCHEMA_DIMENSION_CONDITION, $this->dimensionCondition, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dimensionCondition,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dimensionCondition
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
