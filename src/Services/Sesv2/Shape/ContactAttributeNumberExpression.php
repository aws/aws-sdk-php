<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * An expression that compares a number attribute with one or more values. For the EQUALS and NOT_EQUALS operators,
 * specify Values and not Value. For the other operators, specify Value and not Values. Amazon SES API v2 rejects any
 * other combination with a BadRequestException.
 */
final class ContactAttributeNumberExpression implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeNumberExpression';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTRIBUTE_NAME;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_VALUES;
    private static Schema $SCHEMA_VALUE;

    public readonly ?ContactAttributeNumberOperator $operator;

    /**
     * @param ?string $attributeName The name of the attribute.
     * @param ?ContactAttributeNumberOperator $operator The operator to apply. The following are the possible values: EQUALS
     *        – The attribute equals at least one of the Values. NOT_EQUALS – The contact has the attribute, and the
     * attribute
     *        equals none of the Values. GREATER_THAN, GREATER_THAN_OR_EQUAL, LESS_THAN, and LESS_THAN_OR_EQUAL – The
     * attribute
     *        is greater than, greater than or equal to, less than, or less than or equal to Value, respectively.
     * @param list<float>|null $values
     * @param ?float $value The value to compare the attribute with, for the GREATER_THAN, GREATER_THAN_OR_EQUAL, LESS_THAN,
     *        and LESS_THAN_OR_EQUAL operators.
     */
    public function __construct(
        public readonly ?string $attributeName = null,
        ContactAttributeNumberOperator|string|null $operator = null,
        public readonly ?array $values = null,
        /** @sensitive */
        public readonly ?float $value = null
    ) {
        $this->operator = $operator === null || $operator instanceof ContactAttributeNumberOperator ? $operator : ContactAttributeNumberOperator::fromValue($operator);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contactAttributeNumberExpression();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTRIBUTE_NAME = $m[0];
        self::$SCHEMA_OPERATOR = $m[1];
        self::$SCHEMA_VALUES = $m[2];
        self::$SCHEMA_VALUE = $m[3];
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
        if (isset($this->attributeName)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE_NAME, $this->attributeName, 0);
        }
        if (isset($this->operator)) {
            $serializer->serializeString(self::$SCHEMA_OPERATOR, $this->operator->value, 1);
        }
        if (isset($this->values)) {
            $serializer->serializeList(self::$SCHEMA_VALUES, $this->values, 2);
        }
        if (isset($this->value)) {
            $serializer->serializeFloat(self::$SCHEMA_VALUE, $this->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attributeName,
            1 => $this->operator,
            2 => $this->values,
            3 => $this->value,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attributeName,
            $this->operator,
            $this->values,
            $this->value
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
