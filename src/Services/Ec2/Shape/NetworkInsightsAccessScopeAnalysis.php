<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a Network Access Scope analysis.
 */
final class NetworkInsightsAccessScopeAnalysis implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInsightsAccessScopeAnalysis';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ID;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ARN;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_WARNING_MESSAGE;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_END_DATE;
    private static Schema $SCHEMA_FINDINGS_FOUND;
    private static Schema $SCHEMA_ANALYZED_ENI_COUNT;
    private static Schema $SCHEMA_TAGS;

    public readonly ?AnalysisStatus $status;
    public readonly ?FindingsFound $findingsFound;

    /**
     * @param ?string $networkInsightsAccessScopeAnalysisId The ID of the Network Access Scope analysis.
     * @param ?string $networkInsightsAccessScopeAnalysisArn The Amazon Resource Name (ARN) of the Network Access Scope
     *        analysis.
     * @param ?string $networkInsightsAccessScopeId The ID of the Network Access Scope.
     * @param ?AnalysisStatus $status The status.
     * @param ?string $statusMessage The status message.
     * @param ?string $warningMessage The warning message.
     * @param ?float $startDate The analysis start date.
     * @param ?float $endDate The analysis end date.
     * @param ?FindingsFound $findingsFound Indicates whether there are findings.
     * @param ?int $analyzedEniCount The number of network interfaces analyzed.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $networkInsightsAccessScopeAnalysisId = null,
        public readonly ?string $networkInsightsAccessScopeAnalysisArn = null,
        public readonly ?string $networkInsightsAccessScopeId = null,
        AnalysisStatus|string|null $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?string $warningMessage = null,
        public readonly ?float $startDate = null,
        public readonly ?float $endDate = null,
        FindingsFound|string|null $findingsFound = null,
        public readonly ?int $analyzedEniCount = null,
        public readonly ?array $tags = null
    ) {
        $this->status = $status === null || $status instanceof AnalysisStatus ? $status : AnalysisStatus::fromValue($status);
        $this->findingsFound = $findingsFound === null || $findingsFound instanceof FindingsFound ? $findingsFound : FindingsFound::fromValue($findingsFound);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkInsightsAccessScopeAnalysis();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ID = $m[0];
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ARN = $m[1];
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_STATUS_MESSAGE = $m[4];
        self::$SCHEMA_WARNING_MESSAGE = $m[5];
        self::$SCHEMA_START_DATE = $m[6];
        self::$SCHEMA_END_DATE = $m[7];
        self::$SCHEMA_FINDINGS_FOUND = $m[8];
        self::$SCHEMA_ANALYZED_ENI_COUNT = $m[9];
        self::$SCHEMA_TAGS = $m[10];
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
        if (isset($this->networkInsightsAccessScopeAnalysisArn)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_ARN, $this->networkInsightsAccessScopeAnalysisArn, 1);
        }
        if (isset($this->networkInsightsAccessScopeId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID, $this->networkInsightsAccessScopeId, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 4);
        }
        if (isset($this->warningMessage)) {
            $serializer->serializeString(self::$SCHEMA_WARNING_MESSAGE, $this->warningMessage, 5);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 6);
        }
        if (isset($this->endDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_DATE, $this->endDate, 7);
        }
        if (isset($this->findingsFound)) {
            $serializer->serializeString(self::$SCHEMA_FINDINGS_FOUND, $this->findingsFound->value, 8);
        }
        if (isset($this->analyzedEniCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ANALYZED_ENI_COUNT, $this->analyzedEniCount, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsAccessScopeAnalysisId,
            1 => $this->networkInsightsAccessScopeAnalysisArn,
            2 => $this->networkInsightsAccessScopeId,
            3 => $this->status,
            4 => $this->statusMessage,
            5 => $this->warningMessage,
            6 => $this->startDate,
            7 => $this->endDate,
            8 => $this->findingsFound,
            9 => $this->analyzedEniCount,
            10 => $this->tags,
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
            $this->networkInsightsAccessScopeAnalysisArn,
            $this->networkInsightsAccessScopeId,
            $this->status,
            $this->statusMessage,
            $this->warningMessage,
            $this->startDate,
            $this->endDate,
            $this->findingsFound,
            $this->analyzedEniCount,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
