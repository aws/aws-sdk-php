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

final class GetCapacityManagerMetricDimensionsRequest implements
    SerializableStructInterface,
    PaginatedRequestInterface,
    PageSizePaginatedRequestInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetCapacityManagerMetricDimensionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_BY;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_METRIC_NAMES;
    private static Schema $SCHEMA_FILTER_BY;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param list<\Aws\Services\Ec2\Shape\GroupBy>|null $groupBy
     * @param ?float $startTime The start time for the dimension query, in ISO 8601 format. Only dimensions with data in
     *        this time range will be returned.
     * @param ?float $endTime The end time for the dimension query, in ISO 8601 format. Only dimensions with data in this
     *        time range will be returned.
     * @param list<\Aws\Services\Ec2\Shape\Metric>|null $metricNames
     * @param list<\Aws\Services\Ec2\Shape\CapacityManagerCondition>|null $filterBy
     * @param ?int $maxResults The maximum number of dimension combinations to return. Valid range is 1 to 1000. Use with
     *        NextToken for pagination.
     * @param ?string $nextToken The token for the next page of results. Use this value in a subsequent call to retrieve
     *        additional dimension values.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?array $groupBy = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        public readonly ?array $metricNames = null,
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
        $s = Schemas::getCapacityManagerMetricDimensionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_BY = $m[0];
        self::$SCHEMA_START_TIME = $m[1];
        self::$SCHEMA_END_TIME = $m[2];
        self::$SCHEMA_METRIC_NAMES = $m[3];
        self::$SCHEMA_FILTER_BY = $m[4];
        self::$SCHEMA_MAX_RESULTS = $m[5];
        self::$SCHEMA_NEXT_TOKEN = $m[6];
        self::$SCHEMA_DRY_RUN = $m[7];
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
        if (isset($this->groupBy)) {
            $serializer->serializeList(self::$SCHEMA_GROUP_BY, $this->groupBy, 0);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 1);
        }
        if (isset($this->endTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIME, $this->endTime, 2);
        }
        if (isset($this->metricNames)) {
            $serializer->serializeList(self::$SCHEMA_METRIC_NAMES, $this->metricNames, 3);
        }
        if (isset($this->filterBy)) {
            $serializer->serializeList(self::$SCHEMA_FILTER_BY, $this->filterBy, 4);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 5);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 6);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupBy,
            1 => $this->startTime,
            2 => $this->endTime,
            3 => $this->metricNames,
            4 => $this->filterBy,
            5 => $this->maxResults,
            6 => $this->nextToken,
            7 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupBy,
            $this->startTime,
            $this->endTime,
            $this->metricNames,
            $this->filterBy,
            $this->maxResults,
            $this->nextToken,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
