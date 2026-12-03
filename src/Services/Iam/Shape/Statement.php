<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains a reference to a Statement element in a policy document that determines the result of the simulation. This
 * data type is used by the MatchedStatements member of the EvaluationResult type.
 */
final class Statement implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#Statement';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_POLICY_ID;
    private static Schema $SCHEMA_SOURCE_POLICY_TYPE;
    private static Schema $SCHEMA_START_POSITION;
    private static Schema $SCHEMA_END_POSITION;

    public readonly ?PolicySourceType $sourcePolicyType;

    /**
     * @param ?string $sourcePolicyId The identifier of the policy that was provided as an input.
     * @param ?PolicySourceType $sourcePolicyType The type of the policy.
     * @param ?Position $startPosition The row and column of the beginning of the Statement in an IAM policy.
     * @param ?Position $endPosition The row and column of the end of a Statement in an IAM policy.
     */
    public function __construct(
        public readonly ?string $sourcePolicyId = null,
        PolicySourceType|string|null $sourcePolicyType = null,
        public readonly ?Position $startPosition = null,
        public readonly ?Position $endPosition = null
    ) {
        $this->sourcePolicyType = $sourcePolicyType === null || $sourcePolicyType instanceof PolicySourceType ? $sourcePolicyType : PolicySourceType::fromValue($sourcePolicyType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::statement();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_POLICY_ID = $m[0];
        self::$SCHEMA_SOURCE_POLICY_TYPE = $m[1];
        self::$SCHEMA_START_POSITION = $m[2];
        self::$SCHEMA_END_POSITION = $m[3];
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
        if (isset($this->sourcePolicyId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_POLICY_ID, $this->sourcePolicyId, 0);
        }
        if (isset($this->sourcePolicyType)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_POLICY_TYPE, $this->sourcePolicyType->value, 1);
        }
        if (isset($this->startPosition)) {
            $serializer->serializeStruct(self::$SCHEMA_START_POSITION, $this->startPosition, 2);
        }
        if (isset($this->endPosition)) {
            $serializer->serializeStruct(self::$SCHEMA_END_POSITION, $this->endPosition, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourcePolicyId,
            1 => $this->sourcePolicyType,
            2 => $this->startPosition,
            3 => $this->endPosition,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourcePolicyId,
            $this->sourcePolicyType,
            $this->startPosition,
            $this->endPosition
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
