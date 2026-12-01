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

final class GetCapacityManagerMetricDataRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetCapacityManagerMetricDataRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_METRIC_NAMES;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_PERIOD;
    private static Schema $SCHEMA_GROUP_BY;
    private static Schema $SCHEMA_FILTER_BY;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param list<\Aws\Services\Ec2\Shape\Metric>|null $metricNames
     * @param ?float $startTime The start time for the metric data query, in ISO 8601 format. The time range (end time -
     *        start time) must be a multiple of the specified period.
     * @param ?float $endTime The end time for the metric data query, in ISO 8601 format. If the end time is beyond the
     *        latest ingested data, it will be automatically adjusted to the latest available data point.
     * @param ?int $period The granularity, in seconds, of the returned data points.
     * @param list<\Aws\Services\Ec2\Shape\GroupBy>|null $groupBy
     * @param list<\Aws\Services\Ec2\Shape\CapacityManagerCondition>|null $filterBy
     * @param ?int $maxResults The maximum number of data points to return. Valid range is 1 to 100,000. Use with NextToken
     *        for pagination of large result sets.
     * @param ?string $nextToken The token for the next page of results. Use this value in a subsequent call to retrieve
     *        additional data points.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?array $metricNames = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        public readonly ?int $period = null,
        public readonly ?array $groupBy = null,
        public readonly ?array $filterBy = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCapacityManagerMetricDataRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_METRIC_NAMES = $m[0];
        self::$SCHEMA_START_TIME = $m[1];
        self::$SCHEMA_END_TIME = $m[2];
        self::$SCHEMA_PERIOD = $m[3];
        self::$SCHEMA_GROUP_BY = $m[4];
        self::$SCHEMA_FILTER_BY = $m[5];
        self::$SCHEMA_MAX_RESULTS = $m[6];
        self::$SCHEMA_NEXT_TOKEN = $m[7];
        self::$SCHEMA_DRY_RUN = $m[8];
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
        if (isset($this->metricNames)) {
            $serializer->serializeList(self::$SCHEMA_METRIC_NAMES, $this->metricNames, 0);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 1);
        }
        if (isset($this->endTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIME, $this->endTime, 2);
        }
        if (isset($this->period)) {
            $serializer->serializeInteger(self::$SCHEMA_PERIOD, $this->period, 3);
        }
        if (isset($this->groupBy)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_BY, $this->groupBy, 4);
        }
        if (isset($this->filterBy)) {
            $serializer->serializeList(self::$SCHEMA_FILTER_BY, $this->filterBy, 5);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 6);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 7);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->metricNames,
            1 => $this->startTime,
            2 => $this->endTime,
            3 => $this->period,
            4 => $this->groupBy,
            5 => $this->filterBy,
            6 => $this->maxResults,
            7 => $this->nextToken,
            8 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->metricNames,
            $this->startTime,
            $this->endTime,
            $this->period,
            $this->groupBy,
            $this->filterBy,
            $this->maxResults,
            $this->nextToken,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
