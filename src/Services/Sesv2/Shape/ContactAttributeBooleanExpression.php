<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An expression that tests the value of a boolean attribute.
 */
final class ContactAttributeBooleanExpression implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeBooleanExpression';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTRIBUTE_NAME;
    private static Schema $SCHEMA_OPERATOR;

    public readonly ?ContactAttributeBooleanOperator $operator;

    /**
     * @param ?string $attributeName The name of the attribute.
     * @param ?ContactAttributeBooleanOperator $operator The operator to apply. IS_TRUE matches contacts whose attribute is
     *        true. IS_FALSE matches contacts that have the attribute and whose attribute is false.
     */
    public function __construct(
        public readonly ?string $attributeName = null,
        ContactAttributeBooleanOperator|string|null $operator = null
    ) {
        $this->operator = $operator === null || $operator instanceof ContactAttributeBooleanOperator ? $operator : ContactAttributeBooleanOperator::fromValue($operator);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contactAttributeBooleanExpression();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTRIBUTE_NAME = $m[0];
        self::$SCHEMA_OPERATOR = $m[1];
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
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attributeName,
            1 => $this->operator,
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
            $this->operator
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
