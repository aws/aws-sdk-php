<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the output of DescribeSpotFleetRequestHistory.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeSpotFleetRequestHistoryResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeSpotFleetRequestHistoryResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_HISTORY_RECORDS;
    private static Schema $SCHEMA_LAST_EVALUATED_TIME;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_SPOT_FLEET_REQUEST_ID;
    private static Schema $SCHEMA_START_TIME;

    /**
     * @param list<\Aws\Services\Ec2\Shape\HistoryRecord>|null $historyRecords
     * @param ?float $lastEvaluatedTime The last date and time for the events, in UTC format (for example,
     *        YYYY-MM-DDTHH:MM:SSZ). All records up to this time were retrieved. If nextToken indicates that there are more
     * items,
     *        this value is not present.
     * @param ?string $nextToken The token to include in another request to get the next page of items. This value is null
     *        when there are no more items to return.
     * @param ?string $spotFleetRequestId The ID of the Spot Fleet request.
     * @param ?float $startTime The starting date and time for the events, in UTC format (for example,
     *        YYYY-MM-DDTHH:MM:SSZ).
     */
    public function __construct(
        public readonly ?array $historyRecords = null,
        public readonly ?float $lastEvaluatedTime = null,
        public readonly ?string $nextToken = null,
        public readonly ?string $spotFleetRequestId = null,
        public readonly ?float $startTime = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeSpotFleetRequestHistoryResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_HISTORY_RECORDS = $m[0];
        self::$SCHEMA_LAST_EVALUATED_TIME = $m[1];
        self::$SCHEMA_NEXT_TOKEN = $m[2];
        self::$SCHEMA_SPOT_FLEET_REQUEST_ID = $m[3];
        self::$SCHEMA_START_TIME = $m[4];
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
        if (isset($this->historyRecords)) {
            $serializer->serializeList(self::$SCHEMA_HISTORY_RECORDS, $this->historyRecords, 0);
        }
        if (isset($this->lastEvaluatedTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_EVALUATED_TIME, $this->lastEvaluatedTime, 1);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 2);
        }
        if (isset($this->spotFleetRequestId)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_FLEET_REQUEST_ID, $this->spotFleetRequestId, 3);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->historyRecords,
            1 => $this->lastEvaluatedTime,
            2 => $this->nextToken,
            3 => $this->spotFleetRequestId,
            4 => $this->startTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->historyRecords,
            $this->lastEvaluatedTime,
            $this->nextToken,
            $this->spotFleetRequestId,
            $this->startTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
