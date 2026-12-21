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
 * A group of expressions on contact attributes.
 */
final class ContactAttributeFilterGroup implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeFilterGroup';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOGICAL_OPERATOR;
    private static Schema $SCHEMA_EXPRESSIONS;

    public readonly ?ContactAttributeLogicalOperator $logicalOperator;

    /**
     * @param ?ContactAttributeLogicalOperator $logicalOperator The operator that combines the expressions of the filter
     *        group. If the value is AND, a contact must match every expression. If the value is OR, a contact must match at
     * least
     *        one expression.
     * @param list<\Aws\Services\Sesv2\Shape\ContactAttributeExpression>|null $expressions
     */
    public function __construct(
        ContactAttributeLogicalOperator|string|null $logicalOperator = null,
        public readonly ?array $expressions = null
    ) {
        $this->logicalOperator = $logicalOperator === null || $logicalOperator instanceof ContactAttributeLogicalOperator ? $logicalOperator : ContactAttributeLogicalOperator::fromValue($logicalOperator);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contactAttributeFilterGroup();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOGICAL_OPERATOR = $m[0];
        self::$SCHEMA_EXPRESSIONS = $m[1];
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
        if (isset($this->logicalOperator)) {
            $serializer->serializeString(self::$SCHEMA_LOGICAL_OPERATOR, $this->logicalOperator->value, 0);
        }
        if (isset($this->expressions)) {
            $serializer->serializeList(self::$SCHEMA_EXPRESSIONS, $this->expressions, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->logicalOperator,
            1 => $this->expressions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->logicalOperator,
            $this->expressions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
