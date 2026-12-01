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
 * Describes a tag key that is being monitored by Capacity Manager, including its activation status and the earliest
 * available data point.
 */
final class CapacityManagerMonitoredTagKey implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityManagerMonitoredTagKey';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TAG_KEY;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_CAPACITY_MANAGER_PROVIDED;
    private static Schema $SCHEMA_EARLIEST_DATAPOINT_TIMESTAMP;

    public readonly ?CapacityManagerMonitoredTagKeyStatus $status;

    /**
     * @param ?string $tagKey The tag key being monitored.
     * @param ?CapacityManagerMonitoredTagKeyStatus $status The current status of the monitored tag key. Valid values are
     *        activating, activated, deactivating, and suspended.
     * @param ?string $statusMessage A message providing additional details about the current status of the monitored tag
     *        key.
     * @param ?bool $capacityManagerProvided Indicates whether this tag key is provided by Capacity Manager by default,
     *        rather than being user-activated.
     * @param ?float $earliestDatapointTimestamp The earliest timestamp from which tag data is available for queries, in UTC
     *        ISO 8601 format.
     */
    public function __construct(
        public readonly ?string $tagKey = null,
        CapacityManagerMonitoredTagKeyStatus|string|null $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?bool $capacityManagerProvided = null,
        public readonly ?float $earliestDatapointTimestamp = null
    ) {
        $this->status = $status === null || $status instanceof CapacityManagerMonitoredTagKeyStatus ? $status : CapacityManagerMonitoredTagKeyStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityManagerMonitoredTagKey();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TAG_KEY = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_STATUS_MESSAGE = $m[2];
        self::$SCHEMA_CAPACITY_MANAGER_PROVIDED = $m[3];
        self::$SCHEMA_EARLIEST_DATAPOINT_TIMESTAMP = $m[4];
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
        if (isset($this->tagKey)) {
            $serializer->serializeString(self::$SCHEMA_TAG_KEY, $this->tagKey, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 2);
        }
        if (isset($this->capacityManagerProvided)) {
            $serializer->serializeBoolean(self::$SCHEMA_CAPACITY_MANAGER_PROVIDED, $this->capacityManagerProvided, 3);
        }
        if (isset($this->earliestDatapointTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EARLIEST_DATAPOINT_TIMESTAMP, $this->earliestDatapointTimestamp, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->tagKey,
            1 => $this->status,
            2 => $this->statusMessage,
            3 => $this->capacityManagerProvided,
            4 => $this->earliestDatapointTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->tagKey,
            $this->status,
            $this->statusMessage,
            $this->capacityManagerProvided,
            $this->earliestDatapointTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
