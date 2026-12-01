<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\CapacityManagerStatus;
use Aws\Services\Ec2\Shape\IngestionStatus;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetCapacityManagerAttributesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetCapacityManagerAttributesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_MANAGER_STATUS;
    private static Schema $SCHEMA_ORGANIZATIONS_ACCESS;
    private static Schema $SCHEMA_DATA_EXPORT_COUNT;
    private static Schema $SCHEMA_INGESTION_STATUS;
    private static Schema $SCHEMA_INGESTION_STATUS_MESSAGE;
    private static Schema $SCHEMA_EARLIEST_DATAPOINT_TIMESTAMP;
    private static Schema $SCHEMA_LATEST_DATAPOINT_TIMESTAMP;

    public readonly ?CapacityManagerStatus $capacityManagerStatus;
    public readonly ?IngestionStatus $ingestionStatus;

    /**
     * @param ?CapacityManagerStatus $capacityManagerStatus The current status of Capacity Manager.
     * @param ?bool $organizationsAccess Indicates whether Organizations access is enabled for cross-account data
     *        aggregation.
     * @param ?int $dataExportCount The number of active data export configurations for this account. This count includes
     *        all data exports regardless of their current delivery status.
     * @param ?IngestionStatus $ingestionStatus The current data ingestion status. Initial ingestion may take several hours
     *        after enabling Capacity Manager.
     * @param ?string $ingestionStatusMessage A descriptive message providing additional details about the current ingestion
     *        status. This may include error information if ingestion has failed or progress details during initial setup.
     * @param ?float $earliestDatapointTimestamp The timestamp of the earliest data point available in Capacity Manager, in
     *        milliseconds since epoch. This indicates how far back historical data is available for queries.
     * @param ?float $latestDatapointTimestamp The timestamp of the most recent data point ingested by Capacity Manager, in
     *        milliseconds since epoch. This indicates how current your capacity data is.
     */
    public function __construct(
        CapacityManagerStatus|string|null $capacityManagerStatus = null,
        public readonly ?bool $organizationsAccess = null,
        public readonly ?int $dataExportCount = null,
        IngestionStatus|string|null $ingestionStatus = null,
        public readonly ?string $ingestionStatusMessage = null,
        public readonly ?float $earliestDatapointTimestamp = null,
        public readonly ?float $latestDatapointTimestamp = null
    ) {
        $this->capacityManagerStatus = $capacityManagerStatus === null || $capacityManagerStatus instanceof CapacityManagerStatus ? $capacityManagerStatus : CapacityManagerStatus::fromValue($capacityManagerStatus);
        $this->ingestionStatus = $ingestionStatus === null || $ingestionStatus instanceof IngestionStatus ? $ingestionStatus : IngestionStatus::fromValue($ingestionStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCapacityManagerAttributesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_MANAGER_STATUS = $m[0];
        self::$SCHEMA_ORGANIZATIONS_ACCESS = $m[1];
        self::$SCHEMA_DATA_EXPORT_COUNT = $m[2];
        self::$SCHEMA_INGESTION_STATUS = $m[3];
        self::$SCHEMA_INGESTION_STATUS_MESSAGE = $m[4];
        self::$SCHEMA_EARLIEST_DATAPOINT_TIMESTAMP = $m[5];
        self::$SCHEMA_LATEST_DATAPOINT_TIMESTAMP = $m[6];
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
        if (isset($this->capacityManagerStatus)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_MANAGER_STATUS, $this->capacityManagerStatus->value, 0);
        }
        if (isset($this->organizationsAccess)) {
            $serializer->serializeBoolean(self::$SCHEMA_ORGANIZATIONS_ACCESS, $this->organizationsAccess, 1);
        }
        if (isset($this->dataExportCount)) {
            $serializer->serializeInteger(self::$SCHEMA_DATA_EXPORT_COUNT, $this->dataExportCount, 2);
        }
        if (isset($this->ingestionStatus)) {
            $serializer->serializeString(self::$SCHEMA_INGESTION_STATUS, $this->ingestionStatus->value, 3);
        }
        if (isset($this->ingestionStatusMessage)) {
            $serializer->serializeString(self::$SCHEMA_INGESTION_STATUS_MESSAGE, $this->ingestionStatusMessage, 4);
        }
        if (isset($this->earliestDatapointTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EARLIEST_DATAPOINT_TIMESTAMP, $this->earliestDatapointTimestamp, 5);
        }
        if (isset($this->latestDatapointTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LATEST_DATAPOINT_TIMESTAMP, $this->latestDatapointTimestamp, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityManagerStatus,
            1 => $this->organizationsAccess,
            2 => $this->dataExportCount,
            3 => $this->ingestionStatus,
            4 => $this->ingestionStatusMessage,
            5 => $this->earliestDatapointTimestamp,
            6 => $this->latestDatapointTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityManagerStatus,
            $this->organizationsAccess,
            $this->dataExportCount,
            $this->ingestionStatus,
            $this->ingestionStatusMessage,
            $this->earliestDatapointTimestamp,
            $this->latestDatapointTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
