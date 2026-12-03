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
 * Contains the result of the simulation of a single API operation call on a single resource. This data type is used by
 * a member of the EvaluationResult data type.
 */
final class ResourceSpecificResult implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ResourceSpecificResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EVAL_RESOURCE_NAME;
    private static Schema $SCHEMA_EVAL_RESOURCE_DECISION;
    private static Schema $SCHEMA_MATCHED_STATEMENTS;
    private static Schema $SCHEMA_MISSING_CONTEXT_VALUES;
    private static Schema $SCHEMA_EVAL_DECISION_DETAILS;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY_DECISION_DETAIL;

    public readonly ?PolicyEvaluationDecisionType $evalResourceDecision;

    /**
     * @param ?string $evalResourceName The name of the simulated resource, in Amazon Resource Name (ARN) format.
     * @param ?PolicyEvaluationDecisionType $evalResourceDecision The result of the simulation of the simulated API
     *        operation on the resource specified in EvalResourceName.
     * @param list<\Aws\Services\Iam\Shape\Statement>|null $matchedStatements
     * @param list<string>|null $missingContextValues
     * @param array<string, \Aws\Services\Iam\Shape\PolicyEvaluationDecisionType>|null $evalDecisionDetails
     * @param ?PermissionsBoundaryDecisionDetail $permissionsBoundaryDecisionDetail Contains information about the effect
     *        that a permissions boundary has on a policy simulation when that boundary is applied to an IAM entity.
     */
    public function __construct(
        public readonly ?string $evalResourceName = null,
        PolicyEvaluationDecisionType|string|null $evalResourceDecision = null,
        public readonly ?array $matchedStatements = null,
        public readonly ?array $missingContextValues = null,
        public readonly ?array $evalDecisionDetails = null,
        public readonly ?PermissionsBoundaryDecisionDetail $permissionsBoundaryDecisionDetail = null
    ) {
        $this->evalResourceDecision = $evalResourceDecision === null || $evalResourceDecision instanceof PolicyEvaluationDecisionType ? $evalResourceDecision : PolicyEvaluationDecisionType::fromValue($evalResourceDecision);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::resourceSpecificResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EVAL_RESOURCE_NAME = $m[0];
        self::$SCHEMA_EVAL_RESOURCE_DECISION = $m[1];
        self::$SCHEMA_MATCHED_STATEMENTS = $m[2];
        self::$SCHEMA_MISSING_CONTEXT_VALUES = $m[3];
        self::$SCHEMA_EVAL_DECISION_DETAILS = $m[4];
        self::$SCHEMA_PERMISSIONS_BOUNDARY_DECISION_DETAIL = $m[5];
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
        if (isset($this->evalResourceName)) {
            $serializer->serializeString(self::$SCHEMA_EVAL_RESOURCE_NAME, $this->evalResourceName, 0);
        }
        if (isset($this->evalResourceDecision)) {
            $serializer->serializeString(self::$SCHEMA_EVAL_RESOURCE_DECISION, $this->evalResourceDecision->value, 1);
        }
        if (isset($this->matchedStatements)) {
            $serializer->serializeList(self::$SCHEMA_MATCHED_STATEMENTS, $this->matchedStatements, 2);
        }
        if (isset($this->missingContextValues)) {
            $serializer->serializeList(self::$SCHEMA_MISSING_CONTEXT_VALUES, $this->missingContextValues, 3);
        }
        if (isset($this->evalDecisionDetails)) {
            $serializer->serializeMap(self::$SCHEMA_EVAL_DECISION_DETAILS, $this->evalDecisionDetails, 4);
        }
        if (isset($this->permissionsBoundaryDecisionDetail)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS_BOUNDARY_DECISION_DETAIL, $this->permissionsBoundaryDecisionDetail, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->evalResourceName,
            1 => $this->evalResourceDecision,
            2 => $this->matchedStatements,
            3 => $this->missingContextValues,
            4 => $this->evalDecisionDetails,
            5 => $this->permissionsBoundaryDecisionDetail,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->evalResourceName,
            $this->evalResourceDecision,
            $this->matchedStatements,
            $this->missingContextValues,
            $this->evalDecisionDetails,
            $this->permissionsBoundaryDecisionDetail
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
