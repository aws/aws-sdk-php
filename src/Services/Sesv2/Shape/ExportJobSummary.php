<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A summary of the export job.
 */
final class ExportJobSummary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ExportJobSummary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_JOB_ID;
    private static Schema $SCHEMA_EXPORT_SOURCE_TYPE;
    private static Schema $SCHEMA_JOB_STATUS;
    private static Schema $SCHEMA_CREATED_TIMESTAMP;
    private static Schema $SCHEMA_COMPLETED_TIMESTAMP;

    public readonly ?ExportSourceType $exportSourceType;
    public readonly ?JobStatus $jobStatus;

    /**
     * @param ?string $jobId The export job ID.
     * @param ?ExportSourceType $exportSourceType The source type of the export job.
     * @param ?JobStatus $jobStatus The status of the export job.
     * @param ?float $createdTimestamp The timestamp of when the export job was created.
     * @param ?float $completedTimestamp The timestamp of when the export job was completed.
     */
    public function __construct(
        public readonly ?string $jobId = null,
        ExportSourceType|string|null $exportSourceType = null,
        JobStatus|string|null $jobStatus = null,
        public readonly ?float $createdTimestamp = null,
        public readonly ?float $completedTimestamp = null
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
        $s = Schemas::exportJobSummary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_JOB_ID = $m[0];
        self::$SCHEMA_EXPORT_SOURCE_TYPE = $m[1];
        self::$SCHEMA_JOB_STATUS = $m[2];
        self::$SCHEMA_CREATED_TIMESTAMP = $m[3];
        self::$SCHEMA_COMPLETED_TIMESTAMP = $m[4];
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
        if (isset($this->createdTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_TIMESTAMP, $this->createdTimestamp, 3);
        }
        if (isset($this->completedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_COMPLETED_TIMESTAMP, $this->completedTimestamp, 4);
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
            3 => $this->createdTimestamp,
            4 => $this->completedTimestamp,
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
            $this->createdTimestamp,
            $this->completedTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
