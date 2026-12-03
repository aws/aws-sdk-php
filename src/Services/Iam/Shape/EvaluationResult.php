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
 * Contains the results of a simulation. This data type is used by the return parameter of SimulateCustomPolicy and
 * SimulatePrincipalPolicy . The simulator now returns a single EvaluationResult per action, regardless of how many
 * resource ARNs are provided. Previously, simulating one action against N resources returned N evaluation results, each
 * containing the same aggregate decision. The top-level fields (EvalDecision, MatchedStatements, MissingContextValues,
 * EvalDecisionDetails) now represent the aggregate decision across all requested resources. The top-level EvalDecision
 * reflects the most restrictive decision across all resources (for example, if any resource produces explicitDeny, the
 * top-level decision is explicitDeny). To see the decision for each individual resource, use ResourceSpecificResults.
 * If your application parses evaluation results per resource ARN, update your code to read per-resource decisions from
 * ResourceSpecificResults rather than from the top-level result.
 */
final class EvaluationResult implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#EvaluationResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EVAL_ACTION_NAME;
    private static Schema $SCHEMA_EVAL_DECISION;
    private static Schema $SCHEMA_EVAL_RESOURCE_NAME;
    private static Schema $SCHEMA_MATCHED_STATEMENTS;
    private static Schema $SCHEMA_MISSING_CONTEXT_VALUES;
    private static Schema $SCHEMA_ORGANIZATIONS_DECISION_DETAIL;
    private static Schema $SCHEMA_PERMISSIONS_BOUNDARY_DECISION_DETAIL;
    private static Schema $SCHEMA_EVAL_DECISION_DETAILS;
    private static Schema $SCHEMA_RESOURCE_SPECIFIC_RESULTS;

    public readonly ?PolicyEvaluationDecisionType $evalDecision;

    /**
     * @param ?string $evalActionName The name of the API operation tested on the indicated resource.
     * @param ?PolicyEvaluationDecisionType $evalDecision The result of the simulation.
     * @param ?string $evalResourceName The ARN template for the simulated resource type (for example,
     *        arn:${Partition}:s3:::${BucketName}/${KeyName}), or * if no ARN format is defined for the action. This is not
     * a
     *        specific customer-provided resource ARN. To find the decision for a specific resource, use
     * ResourceSpecificResults.
     *        If you previously relied on EvalResourceName to identify which specific resource a result applies to, you must
     * now
     *        use the EvalResourceName field within individual entries in ResourceSpecificResults instead.
     * @param list<\Aws\Services\Iam\Shape\Statement>|null $matchedStatements
     * @param list<string>|null $missingContextValues
     * @param ?OrganizationsDecisionDetail $organizationsDecisionDetail A structure that details how Organizations and its
     *        service control policies affect the results of the simulation. Only applies if the simulated user's account is
     * part
     *        of an organization. For resources that don't support organization-level evaluation, this field is omitted from
     * the
     *        top-level result. For per-resource details, see ResourceSpecificResults.
     * @param ?PermissionsBoundaryDecisionDetail $permissionsBoundaryDecisionDetail Contains information about the effect
     *        that a permissions boundary has on a policy simulation when the boundary is applied to an IAM entity.
     * @param array<string, \Aws\Services\Iam\Shape\PolicyEvaluationDecisionType>|null $evalDecisionDetails
     * @param list<\Aws\Services\Iam\Shape\ResourceSpecificResult>|null $resourceSpecificResults
     */
    public function __construct(
        public readonly ?string $evalActionName = null,
        PolicyEvaluationDecisionType|string|null $evalDecision = null,
        public readonly ?string $evalResourceName = null,
        public readonly ?array $matchedStatements = null,
        public readonly ?array $missingContextValues = null,
        public readonly ?OrganizationsDecisionDetail $organizationsDecisionDetail = null,
        public readonly ?PermissionsBoundaryDecisionDetail $permissionsBoundaryDecisionDetail = null,
        public readonly ?array $evalDecisionDetails = null,
        public readonly ?array $resourceSpecificResults = null
    ) {
        $this->evalDecision = $evalDecision === null || $evalDecision instanceof PolicyEvaluationDecisionType ? $evalDecision : PolicyEvaluationDecisionType::fromValue($evalDecision);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::evaluationResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EVAL_ACTION_NAME = $m[0];
        self::$SCHEMA_EVAL_DECISION = $m[1];
        self::$SCHEMA_EVAL_RESOURCE_NAME = $m[2];
        self::$SCHEMA_MATCHED_STATEMENTS = $m[3];
        self::$SCHEMA_MISSING_CONTEXT_VALUES = $m[4];
        self::$SCHEMA_ORGANIZATIONS_DECISION_DETAIL = $m[5];
        self::$SCHEMA_PERMISSIONS_BOUNDARY_DECISION_DETAIL = $m[6];
        self::$SCHEMA_EVAL_DECISION_DETAILS = $m[7];
        self::$SCHEMA_RESOURCE_SPECIFIC_RESULTS = $m[8];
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
        if (isset($this->evalActionName)) {
            $serializer->serializeString(self::$SCHEMA_EVAL_ACTION_NAME, $this->evalActionName, 0);
        }
        if (isset($this->evalDecision)) {
            $serializer->serializeString(self::$SCHEMA_EVAL_DECISION, $this->evalDecision->value, 1);
        }
        if (isset($this->evalResourceName)) {
            $serializer->serializeString(self::$SCHEMA_EVAL_RESOURCE_NAME, $this->evalResourceName, 2);
        }
        if (isset($this->matchedStatements)) {
            $serializer->serializeList(self::$SCHEMA_MATCHED_STATEMENTS, $this->matchedStatements, 3);
        }
        if (isset($this->missingContextValues)) {
            $serializer->serializeList(self::$SCHEMA_MISSING_CONTEXT_VALUES, $this->missingContextValues, 4);
        }
        if (isset($this->organizationsDecisionDetail)) {
            $serializer->serializeStruct(self::$SCHEMA_ORGANIZATIONS_DECISION_DETAIL, $this->organizationsDecisionDetail, 5);
        }
        if (isset($this->permissionsBoundaryDecisionDetail)) {
            $serializer->serializeStruct(self::$SCHEMA_PERMISSIONS_BOUNDARY_DECISION_DETAIL, $this->permissionsBoundaryDecisionDetail, 6);
        }
        if (isset($this->evalDecisionDetails)) {
            $serializer->serializeMap(self::$SCHEMA_EVAL_DECISION_DETAILS, $this->evalDecisionDetails, 7);
        }
        if (isset($this->resourceSpecificResults)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_SPECIFIC_RESULTS, $this->resourceSpecificResults, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->evalActionName,
            1 => $this->evalDecision,
            2 => $this->evalResourceName,
            3 => $this->matchedStatements,
            4 => $this->missingContextValues,
            5 => $this->organizationsDecisionDetail,
            6 => $this->permissionsBoundaryDecisionDetail,
            7 => $this->evalDecisionDetails,
            8 => $this->resourceSpecificResults,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->evalActionName,
            $this->evalDecision,
            $this->evalResourceName,
            $this->matchedStatements,
            $this->missingContextValues,
            $this->organizationsDecisionDetail,
            $this->permissionsBoundaryDecisionDetail,
            $this->evalDecisionDetails,
            $this->resourceSpecificResults
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
