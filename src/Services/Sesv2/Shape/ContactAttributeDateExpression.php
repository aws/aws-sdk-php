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
 * An expression that compares a date attribute with a timestamp.
 */
final class ContactAttributeDateExpression implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeDateExpression';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTRIBUTE_NAME;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_VALUE;

    public readonly ?ContactAttributeDateOperator $operator;

    /**
     * @param ?string $attributeName The name of the attribute.
     * @param ?ContactAttributeDateOperator $operator The operator to apply. BEFORE matches contacts whose attribute is
     *        before Value. AFTER matches contacts whose attribute is after Value.
     * @param ?float $value The timestamp to compare the attribute with.
     */
    public function __construct(
        public readonly ?string $attributeName = null,
        ContactAttributeDateOperator|string|null $operator = null,
        /** @sensitive */
        public readonly ?float $value = null
    ) {
        $this->operator = $operator === null || $operator instanceof ContactAttributeDateOperator ? $operator : ContactAttributeDateOperator::fromValue($operator);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contactAttributeDateExpression();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTRIBUTE_NAME = $m[0];
        self::$SCHEMA_OPERATOR = $m[1];
        self::$SCHEMA_VALUE = $m[2];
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
        if (isset($this->value)) {
            $serializer->serializeTimestamp(self::$SCHEMA_VALUE, $this->value, 2);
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
            2 => $this->value,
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
            $this->value
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
