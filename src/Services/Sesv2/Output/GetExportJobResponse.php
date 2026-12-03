<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Output;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\ExportDataSource;
use Aws\Services\Sesv2\Shape\ExportDestination;
use Aws\Services\Sesv2\Shape\ExportSourceType;
use Aws\Services\Sesv2\Shape\ExportStatistics;
use Aws\Services\Sesv2\Shape\FailureInfo;
use Aws\Services\Sesv2\Shape\JobStatus;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * An HTTP 200 response if the request succeeds, or an error message if the request fails.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetExportJobResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#GetExportJobResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_JOB_ID;
    private static Schema $SCHEMA_EXPORT_SOURCE_TYPE;
    private static Schema $SCHEMA_JOB_STATUS;
    private static Schema $SCHEMA_EXPORT_DESTINATION;
    private static Schema $SCHEMA_EXPORT_DATA_SOURCE;
    private static Schema $SCHEMA_CREATED_TIMESTAMP;
    private static Schema $SCHEMA_COMPLETED_TIMESTAMP;
    private static Schema $SCHEMA_FAILURE_INFO;
    private static Schema $SCHEMA_STATISTICS;

    public readonly ?ExportSourceType $exportSourceType;
    public readonly ?JobStatus $jobStatus;

    /**
     * @param ?string $jobId The export job ID.
     * @param ?ExportSourceType $exportSourceType The type of source of the export job.
     * @param ?JobStatus $jobStatus The status of the export job.
     * @param ?ExportDestination $exportDestination The destination of the export job. When JobStatus is COMPLETED, this
     *        object includes S3Url, a pre-signed URL that you use to download the export file.
     * @param ?ExportDataSource $exportDataSource The data source of the export job.
     * @param ?float $createdTimestamp The timestamp of when the export job was created.
     * @param ?float $completedTimestamp The timestamp of when the export job was completed.
     * @param ?FailureInfo $failureInfo The failure details about an export job.
     * @param ?ExportStatistics $statistics The statistics about the export job.
     */
    public function __construct(
        public readonly ?string $jobId = null,
        ExportSourceType|string|null $exportSourceType = null,
        JobStatus|string|null $jobStatus = null,
        public readonly ?ExportDestination $exportDestination = null,
        public readonly ?ExportDataSource $exportDataSource = null,
        public readonly ?float $createdTimestamp = null,
        public readonly ?float $completedTimestamp = null,
        public readonly ?FailureInfo $failureInfo = null,
        public readonly ?ExportStatistics $statistics = null
    ) {
        $this->exportSourceType = $exportSourceType === null || $exportSourceType instanceof ExportSourceType ? $exportSourceType : ExportSourceType::fromValue($exportSourceType);
        $this->jobStatus = $jobStatus === null || $jobStatus instanceof JobStatus ? $jobStatus : JobStatus::fromValue($jobStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getExportJobResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_JOB_ID = $m[0];
        self::$SCHEMA_EXPORT_SOURCE_TYPE = $m[1];
        self::$SCHEMA_JOB_STATUS = $m[2];
        self::$SCHEMA_EXPORT_DESTINATION = $m[3];
        self::$SCHEMA_EXPORT_DATA_SOURCE = $m[4];
        self::$SCHEMA_CREATED_TIMESTAMP = $m[5];
        self::$SCHEMA_COMPLETED_TIMESTAMP = $m[6];
        self::$SCHEMA_FAILURE_INFO = $m[7];
        self::$SCHEMA_STATISTICS = $m[8];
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
        if (isset($this->jobId)) {
            $serializer->serializeString(self::$SCHEMA_JOB_ID, $this->jobId, 0);
        }
        if (isset($this->exportSourceType)) {
            $serializer->serializeString(self::$SCHEMA_EXPORT_SOURCE_TYPE, $this->exportSourceType->value, 1);
        }
        if (isset($this->jobStatus)) {
            $serializer->serializeString(self::$SCHEMA_JOB_STATUS, $this->jobStatus->value, 2);
        }
        if (isset($this->exportDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_EXPORT_DESTINATION, $this->exportDestination, 3);
        }
        if (isset($this->exportDataSource)) {
            $serializer->serializeStruct(self::$SCHEMA_EXPORT_DATA_SOURCE, $this->exportDataSource, 4);
        }
        if (isset($this->createdTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_TIMESTAMP, $this->createdTimestamp, 5);
        }
        if (isset($this->completedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_COMPLETED_TIMESTAMP, $this->completedTimestamp, 6);
        }
        if (isset($this->failureInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_FAILURE_INFO, $this->failureInfo, 7);
        }
        if (isset($this->statistics)) {
            $serializer->serializeStruct(self::$SCHEMA_STATISTICS, $this->statistics, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->jobId,
            1 => $this->exportSourceType,
            2 => $this->jobStatus,
            3 => $this->exportDestination,
            4 => $this->exportDataSource,
            5 => $this->createdTimestamp,
            6 => $this->completedTimestamp,
            7 => $this->failureInfo,
            8 => $this->statistics,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->jobId,
            $this->exportSourceType,
            $this->jobStatus,
            $this->exportDestination,
            $this->exportDataSource,
            $this->createdTimestamp,
            $this->completedTimestamp,
            $this->failureInfo,
            $this->statistics
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
