<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\EventType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the parameters for DescribeSpotFleetRequestHistory.
 */
final class DescribeSpotFleetRequestHistoryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeSpotFleetRequestHistoryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SPOT_FLEET_REQUEST_ID;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_EVENT_TYPE;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_MAX_RESULTS;

    public readonly ?EventType $eventType;

    /**
     * @param ?string $spotFleetRequestId The ID of the Spot Fleet request.
     * @param ?float $startTime The starting date and time for the events, in UTC format (for example,
     *        YYYY-MM-DDTHH:MM:SSZ).
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?EventType $eventType The type of events to describe. By default, all events are described.
     * @param ?string $nextToken The token to include in another request to get the next page of items. This value is null
     *        when there are no more items to return.
     * @param ?int $maxResults The maximum number of items to return for this request. To get the next page of items, make
     *        another request with the token returned in the output. For more information, see Pagination.
     */
    public function __construct(
        public readonly ?string $spotFleetRequestId = null,
        public readonly ?float $startTime = null,
        public readonly ?bool $dryRun = null,
        EventType|string|null $eventType = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $maxResults = null
    ) {
        $this->eventType = $eventType === null || $eventType instanceof EventType ? $eventType : EventType::fromValue($eventType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeSpotFleetRequestHistoryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SPOT_FLEET_REQUEST_ID = $m[0];
        self::$SCHEMA_START_TIME = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_EVENT_TYPE = $m[3];
        self::$SCHEMA_NEXT_TOKEN = $m[4];
        self::$SCHEMA_MAX_RESULTS = $m[5];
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
        if (isset($this->spotFleetRequestId)) {
            $serializer->serializeString(self::$SCHEMA_SPOT_FLEET_REQUEST_ID, $this->spotFleetRequestId, 0);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->eventType)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_TYPE, $this->eventType->value, 3);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 4);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->spotFleetRequestId,
            1 => $this->startTime,
            2 => $this->dryRun,
            3 => $this->eventType,
            4 => $this->nextToken,
            5 => $this->maxResults,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->spotFleetRequestId,
            $this->startTime,
            $this->dryRun,
            $this->eventType,
            $this->nextToken,
            $this->maxResults
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
