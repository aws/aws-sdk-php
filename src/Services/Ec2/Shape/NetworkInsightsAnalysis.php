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
 * Describes a network insights analysis.
 */
final class NetworkInsightsAnalysis implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInsightsAnalysis';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ANALYSIS_ID;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ANALYSIS_ARN;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_PATH_ID;
    private static Schema $SCHEMA_ADDITIONAL_ACCOUNTS;
    private static Schema $SCHEMA_FILTER_IN_ARNS;
    private static Schema $SCHEMA_FILTER_OUT_ARNS;
    private static Schema $SCHEMA_START_DATE;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_WARNING_MESSAGE;
    private static Schema $SCHEMA_NETWORK_PATH_FOUND;
    private static Schema $SCHEMA_FORWARD_PATH_COMPONENTS;
    private static Schema $SCHEMA_RETURN_PATH_COMPONENTS;
    private static Schema $SCHEMA_EXPLANATIONS;
    private static Schema $SCHEMA_ALTERNATE_PATH_HINTS;
    private static Schema $SCHEMA_SUGGESTED_ACCOUNTS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?AnalysisStatus $status;

    /**
     * @param ?string $networkInsightsAnalysisId The ID of the network insights analysis.
     * @param ?string $networkInsightsAnalysisArn The Amazon Resource Name (ARN) of the network insights analysis.
     * @param ?string $networkInsightsPathId The ID of the path.
     * @param list<string>|null $additionalAccounts
     * @param list<string>|null $filterInArns
     * @param list<string>|null $filterOutArns
     * @param ?float $startDate The time the analysis started.
     * @param ?AnalysisStatus $status The status of the network insights analysis.
     * @param ?string $statusMessage The status message, if the status is failed.
     * @param ?string $warningMessage The warning message.
     * @param ?bool $networkPathFound Indicates whether the destination is reachable from the source.
     * @param list<\Aws\Services\Ec2\Shape\PathComponent>|null $forwardPathComponents
     * @param list<\Aws\Services\Ec2\Shape\PathComponent>|null $returnPathComponents
     * @param list<\Aws\Services\Ec2\Shape\Explanation>|null $explanations
     * @param list<\Aws\Services\Ec2\Shape\AlternatePathHint>|null $alternatePathHints
     * @param list<string>|null $suggestedAccounts
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $networkInsightsAnalysisId = null,
        public readonly ?string $networkInsightsAnalysisArn = null,
        public readonly ?string $networkInsightsPathId = null,
        public readonly ?array $additionalAccounts = null,
        public readonly ?array $filterInArns = null,
        public readonly ?array $filterOutArns = null,
        public readonly ?float $startDate = null,
        AnalysisStatus|string|null $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?string $warningMessage = null,
        public readonly ?bool $networkPathFound = null,
        public readonly ?array $forwardPathComponents = null,
        public readonly ?array $returnPathComponents = null,
        public readonly ?array $explanations = null,
        public readonly ?array $alternatePathHints = null,
        public readonly ?array $suggestedAccounts = null,
        public readonly ?array $tags = null
    ) {
        $this->status = $status === null || $status instanceof AnalysisStatus ? $status : AnalysisStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkInsightsAnalysis();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_ANALYSIS_ID = $m[0];
        self::$SCHEMA_NETWORK_INSIGHTS_ANALYSIS_ARN = $m[1];
        self::$SCHEMA_NETWORK_INSIGHTS_PATH_ID = $m[2];
        self::$SCHEMA_ADDITIONAL_ACCOUNTS = $m[3];
        self::$SCHEMA_FILTER_IN_ARNS = $m[4];
        self::$SCHEMA_FILTER_OUT_ARNS = $m[5];
        self::$SCHEMA_START_DATE = $m[6];
        self::$SCHEMA_STATUS = $m[7];
        self::$SCHEMA_STATUS_MESSAGE = $m[8];
        self::$SCHEMA_WARNING_MESSAGE = $m[9];
        self::$SCHEMA_NETWORK_PATH_FOUND = $m[10];
        self::$SCHEMA_FORWARD_PATH_COMPONENTS = $m[11];
        self::$SCHEMA_RETURN_PATH_COMPONENTS = $m[12];
        self::$SCHEMA_EXPLANATIONS = $m[13];
        self::$SCHEMA_ALTERNATE_PATH_HINTS = $m[14];
        self::$SCHEMA_SUGGESTED_ACCOUNTS = $m[15];
        self::$SCHEMA_TAGS = $m[16];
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
        if (isset($this->networkInsightsAnalysisId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ANALYSIS_ID, $this->networkInsightsAnalysisId, 0);
        }
        if (isset($this->networkInsightsAnalysisArn)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ANALYSIS_ARN, $this->networkInsightsAnalysisArn, 1);
        }
        if (isset($this->networkInsightsPathId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_PATH_ID, $this->networkInsightsPathId, 2);
        }
        if (isset($this->additionalAccounts)) {
            $serializer->serializeList(self::$SCHEMA_ADDITIONAL_ACCOUNTS, $this->additionalAccounts, 3);
        }
        if (isset($this->filterInArns)) {
            $serializer->serializeList(self::$SCHEMA_FILTER_IN_ARNS, $this->filterInArns, 4);
        }
        if (isset($this->filterOutArns)) {
            $serializer->serializeList(self::$SCHEMA_FILTER_OUT_ARNS, $this->filterOutArns, 5);
        }
        if (isset($this->startDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_DATE, $this->startDate, 6);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 7);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 8);
        }
        if (isset($this->warningMessage)) {
            $serializer->serializeString(self::$SCHEMA_WARNING_MESSAGE, $this->warningMessage, 9);
        }
        if (isset($this->networkPathFound)) {
            $serializer->serializeBoolean(self::$SCHEMA_NETWORK_PATH_FOUND, $this->networkPathFound, 10);
        }
        if (isset($this->forwardPathComponents)) {
            $serializer->serializeList(self::$SCHEMA_FORWARD_PATH_COMPONENTS, $this->forwardPathComponents, 11);
        }
        if (isset($this->returnPathComponents)) {
            $serializer->serializeList(self::$SCHEMA_RETURN_PATH_COMPONENTS, $this->returnPathComponents, 12);
        }
        if (isset($this->explanations)) {
            $serializer->serializeList(self::$SCHEMA_EXPLANATIONS, $this->explanations, 13);
        }
        if (isset($this->alternatePathHints)) {
            $serializer->serializeList(self::$SCHEMA_ALTERNATE_PATH_HINTS, $this->alternatePathHints, 14);
        }
        if (isset($this->suggestedAccounts)) {
            $serializer->serializeList(self::$SCHEMA_SUGGESTED_ACCOUNTS, $this->suggestedAccounts, 15);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsAnalysisId,
            1 => $this->networkInsightsAnalysisArn,
            2 => $this->networkInsightsPathId,
            3 => $this->additionalAccounts,
            4 => $this->filterInArns,
            5 => $this->filterOutArns,
            6 => $this->startDate,
            7 => $this->status,
            8 => $this->statusMessage,
            9 => $this->warningMessage,
            10 => $this->networkPathFound,
            11 => $this->forwardPathComponents,
            12 => $this->returnPathComponents,
            13 => $this->explanations,
            14 => $this->alternatePathHints,
            15 => $this->suggestedAccounts,
            16 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsAnalysisId,
            $this->networkInsightsAnalysisArn,
            $this->networkInsightsPathId,
            $this->additionalAccounts,
            $this->filterInArns,
            $this->filterOutArns,
            $this->startDate,
            $this->status,
            $this->statusMessage,
            $this->warningMessage,
            $this->networkPathFound,
            $this->forwardPathComponents,
            $this->returnPathComponents,
            $this->explanations,
            $this->alternatePathHints,
            $this->suggestedAccounts,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
