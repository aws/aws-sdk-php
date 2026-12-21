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
 * A filter that selects contacts by the values of their contact attributes. The filter contains from 1 to 5 filter
 * groups, and each filter group contains from 1 to 30 expressions. If the filter contains more than 30 expressions in
 * total across all of its filter groups, or more than 30 CONTAINS values in total, Amazon SES API v2 rejects the
 * request with a BadRequestException.
 */
final class ContactAttributeFilter implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ContactAttributeFilter';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOGICAL_OPERATOR;
    private static Schema $SCHEMA_FILTER_GROUPS;

    public readonly ?ContactAttributeLogicalOperator $logicalOperator;

    /**
     * @param ?ContactAttributeLogicalOperator $logicalOperator The operator that combines the filter groups. If the value
     *        is AND, a contact must match every filter group. If the value is OR, a contact must match at least one filter
     * group.
     * @param list<\Aws\Services\Sesv2\Shape\ContactAttributeFilterGroup>|null $filterGroups
     */
    public function __construct(
        ContactAttributeLogicalOperator|string|null $logicalOperator = null,
        public readonly ?array $filterGroups = null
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
        $s = Schemas::contactAttributeFilter();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOGICAL_OPERATOR = $m[0];
        self::$SCHEMA_FILTER_GROUPS = $m[1];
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
        if (isset($this->filterGroups)) {
            $serializer->serializeList(self::$SCHEMA_FILTER_GROUPS, $this->filterGroups, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->logicalOperator,
            1 => $this->filterGroups,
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
            $this->filterGroups
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
