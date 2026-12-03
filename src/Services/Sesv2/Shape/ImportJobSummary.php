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
 * A summary of the import job.
 */
final class ImportJobSummary implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ImportJobSummary';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_JOB_ID;
    private static Schema $SCHEMA_IMPORT_DESTINATION;
    private static Schema $SCHEMA_JOB_STATUS;
    private static Schema $SCHEMA_CREATED_TIMESTAMP;
    private static Schema $SCHEMA_PROCESSED_RECORDS_COUNT;
    private static Schema $SCHEMA_FAILED_RECORDS_COUNT;

    public readonly ?JobStatus $jobStatus;

    /**
     * @param ?float $createdTimestamp The date and time when the import job was created.
     * @param ?int $processedRecordsCount The current number of records processed.
     * @param ?int $failedRecordsCount The number of records that failed processing because of invalid input or other
     *        reasons.
     */
    public function __construct(
        public readonly ?string $jobId = null,
        public readonly ?ImportDestination $importDestination = null,
        JobStatus|string|null $jobStatus = null,
        public readonly ?float $createdTimestamp = null,
        public readonly ?int $processedRecordsCount = null,
        public readonly ?int $failedRecordsCount = null
    ) {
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
        $s = Schemas::importJobSummary();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_JOB_ID = $m[0];
        self::$SCHEMA_IMPORT_DESTINATION = $m[1];
        self::$SCHEMA_JOB_STATUS = $m[2];
        self::$SCHEMA_CREATED_TIMESTAMP = $m[3];
        self::$SCHEMA_PROCESSED_RECORDS_COUNT = $m[4];
        self::$SCHEMA_FAILED_RECORDS_COUNT = $m[5];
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
        if (isset($this->importDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_IMPORT_DESTINATION, $this->importDestination, 1);
        }
        if (isset($this->jobStatus)) {
            $serializer->serializeString(self::$SCHEMA_JOB_STATUS, $this->jobStatus->value, 2);
        }
        if (isset($this->createdTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATED_TIMESTAMP, $this->createdTimestamp, 3);
        }
        if (isset($this->processedRecordsCount)) {
            $serializer->serializeInteger(self::$SCHEMA_PROCESSED_RECORDS_COUNT, $this->processedRecordsCount, 4);
        }
        if (isset($this->failedRecordsCount)) {
            $serializer->serializeInteger(self::$SCHEMA_FAILED_RECORDS_COUNT, $this->failedRecordsCount, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->jobId,
            1 => $this->importDestination,
            2 => $this->jobStatus,
            3 => $this->createdTimestamp,
            4 => $this->processedRecordsCount,
            5 => $this->failedRecordsCount,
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
            $this->importDestination,
            $this->jobStatus,
            $this->createdTimestamp,
            $this->processedRecordsCount,
            $this->failedRecordsCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
