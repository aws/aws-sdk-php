<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AnalysisStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetNetworkInsightsAccessScopeAnalysisFindingsResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetNetworkInsightsAccessScopeAnalysisFindingsResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ID;
    private static Schema $SCHEMA_ANALYSIS_STATUS;
    private static Schema $SCHEMA_ANALYSIS_FINDINGS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    public readonly ?AnalysisStatus $analysisStatus;

    /**
     * @param ?string $networkInsightsAccessScopeAnalysisId The ID of the Network Access Scope analysis.
     * @param ?AnalysisStatus $analysisStatus The status of Network Access Scope Analysis.
     * @param list<\Aws\Services\Ec2\Shape\AccessScopeAnalysisFinding>|null $analysisFindings
     * @param ?string $nextToken The token to use to retrieve the next page of results. This value is null when there are no
     *        more results to return.
     */
    public function __construct(
        public readonly ?string $networkInsightsAccessScopeAnalysisId = null,
        AnalysisStatus|string|null $analysisStatus = null,
        public readonly ?array $analysisFindings = null,
        public readonly ?string $nextToken = null
    ) {
        $this->analysisStatus = $analysisStatus === null || $analysisStatus instanceof AnalysisStatus ? $analysisStatus : AnalysisStatus::fromValue($analysisStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getNetworkInsightsAccessScopeAnalysisFindingsResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ID = $m[0];
        self::$SCHEMA_ANALYSIS_STATUS = $m[1];
        self::$SCHEMA_ANALYSIS_FINDINGS = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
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
        if (isset($this->networkInsightsAccessScopeAnalysisId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ID, $this->networkInsightsAccessScopeAnalysisId, 0);
        }
        if (isset($this->analysisStatus)) {
            $serializer->serializeString(self::$SCHEMA_ANALYSIS_STATUS, $this->analysisStatus->value, 1);
        }
        if (isset($this->analysisFindings)) {
            $serializer->serializeList(self::$SCHEMA_ANALYSIS_FINDINGS, $this->analysisFindings, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsAccessScopeAnalysisId,
            1 => $this->analysisStatus,
            2 => $this->analysisFindings,
            3 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsAccessScopeAnalysisId,
            $this->analysisStatus,
            $this->analysisFindings,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
