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
 * Contains information about a Capacity Manager data export configuration, including export settings, delivery status,
 * and recent export activity.
 */
final class CapacityManagerDataExportResponse implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CapacityManagerDataExportResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_MANAGER_DATA_EXPORT_ID;
    private static Schema $SCHEMA_S3_BUCKET_NAME;
    private static Schema $SCHEMA_S3_BUCKET_PREFIX;
    private static Schema $SCHEMA_SCHEDULE;
    private static Schema $SCHEMA_OUTPUT_FORMAT;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_LATEST_DELIVERY_STATUS;
    private static Schema $SCHEMA_LATEST_DELIVERY_STATUS_MESSAGE;
    private static Schema $SCHEMA_LATEST_DELIVERY_S3_LOCATION_URI;
    private static Schema $SCHEMA_LATEST_DELIVERY_TIME;
    private static Schema $SCHEMA_TAGS;

    public readonly ?Schedule $schedule;
    public readonly ?OutputFormat $outputFormat;
    public readonly ?CapacityManagerDataExportStatus $latestDeliveryStatus;

    /**
     * @param ?string $capacityManagerDataExportId The unique identifier for the data export configuration.
     * @param ?string $s3BucketName The name of the S3 bucket where export files are delivered.
     * @param ?string $s3BucketPrefix The S3 key prefix used for organizing export files within the bucket.
     * @param ?Schedule $schedule The frequency at which data exports are generated.
     * @param ?OutputFormat $outputFormat The file format of the exported data.
     * @param ?float $createTime The timestamp when the data export configuration was created.
     * @param ?CapacityManagerDataExportStatus $latestDeliveryStatus The status of the most recent export delivery.
     * @param ?string $latestDeliveryStatusMessage A message describing the status of the most recent export delivery,
     *        including any error details if the delivery failed.
     * @param ?string $latestDeliveryS3LocationUri The S3 URI of the most recently delivered export file.
     * @param ?float $latestDeliveryTime The timestamp when the most recent export was delivered to S3.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $capacityManagerDataExportId = null,
        public readonly ?string $s3BucketName = null,
        public readonly ?string $s3BucketPrefix = null,
        Schedule|string|null $schedule = null,
        OutputFormat|string|null $outputFormat = null,
        public readonly ?float $createTime = null,
        CapacityManagerDataExportStatus|string|null $latestDeliveryStatus = null,
        public readonly ?string $latestDeliveryStatusMessage = null,
        public readonly ?string $latestDeliveryS3LocationUri = null,
        public readonly ?float $latestDeliveryTime = null,
        public readonly ?array $tags = null
    ) {
        $this->schedule = $schedule === null || $schedule instanceof Schedule ? $schedule : Schedule::fromValue($schedule);
        $this->outputFormat = $outputFormat === null || $outputFormat instanceof OutputFormat ? $outputFormat : OutputFormat::fromValue($outputFormat);
        $this->latestDeliveryStatus = $latestDeliveryStatus === null || $latestDeliveryStatus instanceof CapacityManagerDataExportStatus ? $latestDeliveryStatus : CapacityManagerDataExportStatus::fromValue($latestDeliveryStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityManagerDataExportResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_MANAGER_DATA_EXPORT_ID = $m[0];
        self::$SCHEMA_S3_BUCKET_NAME = $m[1];
        self::$SCHEMA_S3_BUCKET_PREFIX = $m[2];
        self::$SCHEMA_SCHEDULE = $m[3];
        self::$SCHEMA_OUTPUT_FORMAT = $m[4];
        self::$SCHEMA_CREATE_TIME = $m[5];
        self::$SCHEMA_LATEST_DELIVERY_STATUS = $m[6];
        self::$SCHEMA_LATEST_DELIVERY_STATUS_MESSAGE = $m[7];
        self::$SCHEMA_LATEST_DELIVERY_S3_LOCATION_URI = $m[8];
        self::$SCHEMA_LATEST_DELIVERY_TIME = $m[9];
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
        if (isset($this->capacityManagerDataExportId)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_MANAGER_DATA_EXPORT_ID, $this->capacityManagerDataExportId, 0);
        }
        if (isset($this->s3BucketName)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET_NAME, $this->s3BucketName, 1);
        }
        if (isset($this->s3BucketPrefix)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET_PREFIX, $this->s3BucketPrefix, 2);
        }
        if (isset($this->schedule)) {
            $serializer->serializeString(self::$SCHEMA_SCHEDULE, $this->schedule->value, 3);
        }
        if (isset($this->outputFormat)) {
            $serializer->serializeString(self::$SCHEMA_OUTPUT_FORMAT, $this->outputFormat->value, 4);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 5);
        }
        if (isset($this->latestDeliveryStatus)) {
            $serializer->serializeString(self::$SCHEMA_LATEST_DELIVERY_STATUS, $this->latestDeliveryStatus->value, 6);
        }
        if (isset($this->latestDeliveryStatusMessage)) {
            $serializer->serializeString(self::$SCHEMA_LATEST_DELIVERY_STATUS_MESSAGE, $this->latestDeliveryStatusMessage, 7);
        }
        if (isset($this->latestDeliveryS3LocationUri)) {
            $serializer->serializeString(self::$SCHEMA_LATEST_DELIVERY_S3_LOCATION_URI, $this->latestDeliveryS3LocationUri, 8);
        }
        if (isset($this->latestDeliveryTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LATEST_DELIVERY_TIME, $this->latestDeliveryTime, 9);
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
            0 => $this->capacityManagerDataExportId,
            1 => $this->s3BucketName,
            2 => $this->s3BucketPrefix,
            3 => $this->schedule,
            4 => $this->outputFormat,
            5 => $this->createTime,
            6 => $this->latestDeliveryStatus,
            7 => $this->latestDeliveryStatusMessage,
            8 => $this->latestDeliveryS3LocationUri,
            9 => $this->latestDeliveryTime,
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
            $this->capacityManagerDataExportId,
            $this->s3BucketName,
            $this->s3BucketPrefix,
            $this->schedule,
            $this->outputFormat,
            $this->createTime,
            $this->latestDeliveryStatus,
            $this->latestDeliveryStatusMessage,
            $this->latestDeliveryS3LocationUri,
            $this->latestDeliveryTime,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
