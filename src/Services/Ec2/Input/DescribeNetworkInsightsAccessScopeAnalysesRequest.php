<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Client\Pagination\PageSizePaginatedRequestInterface;
use Smithy\Client\Pagination\PaginatedRequestInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DescribeNetworkInsightsAccessScopeAnalysesRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeNetworkInsightsAccessScopeAnalysesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_IDS;
    private static Schema $SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID;
    private static Schema $SCHEMA_ANALYSIS_START_TIME_BEGIN;
    private static Schema $SCHEMA_ANALYSIS_START_TIME_END;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<string>|null $networkInsightsAccessScopeAnalysisIds
     * @param ?string $networkInsightsAccessScopeId The ID of the Network Access Scope.
     * @param ?float $analysisStartTimeBegin Filters the results based on the start time. The analysis must have started on
     *        or after this time.
     * @param ?float $analysisStartTimeEnd Filters the results based on the start time. The analysis must have started on or
     *        before this time.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?int $maxResults The maximum number of results to return with a single call. To retrieve the remaining
     *        results, make another call with the returned nextToken value.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $nextToken The token for the next page of results.
     */
    public function __construct(
        public readonly ?array $networkInsightsAccessScopeAnalysisIds = null,
        public readonly ?string $networkInsightsAccessScopeId = null,
        public readonly ?float $analysisStartTimeBegin = null,
        public readonly ?float $analysisStartTimeEnd = null,
        public readonly ?array $filters = null,
        public readonly ?int $maxResults = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeNetworkInsightsAccessScopeAnalysesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_IDS = $m[0];
        self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID = $m[1];
        self::$SCHEMA_ANALYSIS_START_TIME_BEGIN = $m[2];
        self::$SCHEMA_ANALYSIS_START_TIME_END = $m[3];
        self::$SCHEMA_FILTERS = $m[4];
        self::$SCHEMA_MAX_RESULTS = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
        self::$SCHEMA_NEXT_TOKEN = $m[7];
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
     * Get the pagination token.
     */
    public function getPaginationToken(): ?string
    {
        return $this->nextToken;
    }

    /**
     * Create a copy with a pagination token.
     *
     * @param string|array<array-key, mixed>|null $token Token of type `string|null`.
     */
    public function withPaginationToken(string|array|null $token): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_NEXT_TOKEN, $token);
    }

    /**
     * Get the pagination page size.
     */
    public function getPaginationPageSize(): ?int
    {
        return $this->maxResults;
    }

    /**
     * Create a copy with a pagination page size.
     */
    public function withPaginationPageSize(int $pageSize): self
    {
        self::schema();

        return $this->withMemberValue(self::$SCHEMA_MAX_RESULTS, $pageSize);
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
        if (isset($this->networkInsightsAccessScopeAnalysisIds)) {
            $serializer->serializeList(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ANALYSIS_IDS, $this->networkInsightsAccessScopeAnalysisIds, 0);
        }
        if (isset($this->networkInsightsAccessScopeId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INSIGHTS_ACCESS_SCOPE_ID, $this->networkInsightsAccessScopeId, 1);
        }
        if (isset($this->analysisStartTimeBegin)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ANALYSIS_START_TIME_BEGIN, $this->analysisStartTimeBegin, 2);
        }
        if (isset($this->analysisStartTimeEnd)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ANALYSIS_START_TIME_END, $this->analysisStartTimeEnd, 3);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 4);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInsightsAccessScopeAnalysisIds,
            1 => $this->networkInsightsAccessScopeId,
            2 => $this->analysisStartTimeBegin,
            3 => $this->analysisStartTimeEnd,
            4 => $this->filters,
            5 => $this->maxResults,
            6 => $this->dryRun,
            7 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInsightsAccessScopeAnalysisIds,
            $this->networkInsightsAccessScopeId,
            $this->analysisStartTimeBegin,
            $this->analysisStartTimeEnd,
            $this->filters,
            $this->maxResults,
            $this->dryRun,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
