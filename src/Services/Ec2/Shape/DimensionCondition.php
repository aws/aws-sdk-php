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
 * Specifies a condition for filtering capacity data based on dimension values. Used to create precise filters for
 * metric queries and dimension lookups.
 */
final class DimensionCondition implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DimensionCondition';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DIMENSION;
    private static Schema $SCHEMA_COMPARISON;
    private static Schema $SCHEMA_VALUES;

    public readonly ?FilterByDimension $dimension;
    public readonly ?Comparison $comparison;

    /**
     * @param ?FilterByDimension $dimension The name of the dimension to filter by.
     * @param ?Comparison $comparison The comparison operator to use for the filter.
     * @param list<string>|null $values
     */
    public function __construct(
        FilterByDimension|string|null $dimension = null,
        Comparison|string|null $comparison = null,
        public readonly ?array $values = null
    ) {
        $this->dimension = $dimension === null || $dimension instanceof FilterByDimension ? $dimension : FilterByDimension::fromValue($dimension);
        $this->comparison = $comparison === null || $comparison instanceof Comparison ? $comparison : Comparison::fromValue($comparison);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dimensionCondition();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DIMENSION = $m[0];
        self::$SCHEMA_COMPARISON = $m[1];
        self::$SCHEMA_VALUES = $m[2];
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
        if (isset($this->dimension)) {
            $serializer->serializeString(self::$SCHEMA_DIMENSION, $this->dimension->value, 0);
        }
        if (isset($this->comparison)) {
            $serializer->serializeString(self::$SCHEMA_COMPARISON, $this->comparison->value, 1);
        }
        if (isset($this->values)) {
            $serializer->serializeList(self::$SCHEMA_VALUES, $this->values, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dimension,
            1 => $this->comparison,
            2 => $this->values,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dimension,
            $this->comparison,
            $this->values
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
