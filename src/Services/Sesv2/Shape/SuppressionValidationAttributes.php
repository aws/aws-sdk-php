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
 * Structure containing validation attributes used for suppressing sending to specific destination on account level.
 */
final class SuppressionValidationAttributes implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#SuppressionValidationAttributes';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONDITION_THRESHOLD;

    /**
     * @param ?SuppressionConditionThreshold $conditionThreshold Specifies the condition threshold settings for
     *        account-level suppression.
     */
    public function __construct(
        public readonly ?SuppressionConditionThreshold $conditionThreshold = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::suppressionValidationAttributes();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONDITION_THRESHOLD = $m[0];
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
        if (isset($this->conditionThreshold)) {
            $serializer->serializeStruct(self::$SCHEMA_CONDITION_THRESHOLD, $this->conditionThreshold, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->conditionThreshold,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->conditionThreshold
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
