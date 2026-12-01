<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class DescribeInstanceSqlHaHistoryStatesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeInstanceSqlHaHistoryStatesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_IDS;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param list<string>|null $instanceIds
     * @param ?float $startTime The start data and time of the period for which to get the historical SQL Server High
     *        Availability states. If omitted, the API returns all available historical states. Timezone: UTC Format:
     *        YYYY-MM-DDThh:mm:ss.sssZ
     * @param ?float $endTime The end data and time of the period for which to get historical SQL Server High Availability
     *        states. If omitted, the API returns historical states up to the current date and time. Timezone: UTC Format:
     *        YYYY-MM-DDThh:mm:ss.sssZ
     * @param ?string $nextToken The token to use to retrieve the next page of results.
     * @param ?int $maxResults The maximum number of results to return for the request in a single page. The remaining
     *        results can be seen by sending another request with the returned nextToken value.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?array $instanceIds = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null,
        public readonly ?array $filters = null,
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
        $s = Schemas::describeInstanceSqlHaHistoryStatesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_IDS = $m[0];
        self::$SCHEMA_START_TIME = $m[1];
        self::$SCHEMA_END_TIME = $m[2];
        self::$SCHEMA_NEXT_TOKEN = $m[3];
        self::$SCHEMA_MAX_RESULTS = $m[4];
        self::$SCHEMA_FILTERS = $m[5];
        self::$SCHEMA_DRY_RUN = $m[6];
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
        if (isset($this->instanceIds)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_IDS, $this->instanceIds, 0);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 1);
        }
        if (isset($this->endTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIME, $this->endTime, 2);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 3);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 4);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 5);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceIds,
            1 => $this->startTime,
            2 => $this->endTime,
            3 => $this->nextToken,
            4 => $this->maxResults,
            5 => $this->filters,
            6 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceIds,
            $this->startTime,
            $this->endTime,
            $this->nextToken,
            $this->maxResults,
            $this->filters,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
