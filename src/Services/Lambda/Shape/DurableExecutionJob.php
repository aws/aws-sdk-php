<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A summary of a job, including its ID, status, type, start and end times, function version, and whether it's a dry
 * run. To get the job's details, call GetDurableExecutionJob.
 */
final class DurableExecutionJob implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#DurableExecutionJob';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_JOB_ID;
    private static Schema $SCHEMA_JOB_STATUS;
    private static Schema $SCHEMA_JOB_TYPE;
    private static Schema $SCHEMA_START_TIMESTAMP;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_END_TIMESTAMP;
    private static Schema $SCHEMA_QUALIFIER;

    public readonly ?DurableExecutionJobStatus $jobStatus;
    public readonly ?DurableExecutionJobType $jobType;
    public readonly bool $dryRun;

    /**
     * @param ?string $jobId The ID of the job.
     * @param ?DurableExecutionJobStatus $jobStatus The job has one of the following statuses: IN_PROGRESS – The job is
     *        running. A job is active while its status is IN_PROGRESS or CANCELLING. CANCELLING – A
     * CancelDurableExecutionJob
     *        request is cancelling the job. The job then changes to CANCELLED, or to COMPLETED, FAILED, or TIMED_OUT if it
     *        finishes before Lambda processes the cancellation. CANCELLED – A CancelDurableExecutionJob request cancelled
     * the
     *        job. COMPLETED – The job processed every matching execution that it found. FAILED – The job failed. For
     * details,
     *        see FailureReason in the GetDurableExecutionJob response. TIMED_OUT – The job didn't finish within 12 hours.
     * @param ?DurableExecutionJobType $jobType The type of job.
     * @param ?float $startTimestamp The date and time when the job started, in Unix timestamp format.
     * @param ?bool $dryRun Specifies whether the job is a dry run, which counts the matching executions without stopping
     *        them.
     * @param ?float $endTimestamp The date and time when the job finished, in Unix timestamp format. This field isn't
     *        present until the job reaches a final status.
     * @param ?string $qualifier The function version that you started the job for. This field isn't present for a job that
     *        covers all versions.
     */
    public function __construct(
        public readonly ?string $jobId = null,
        DurableExecutionJobStatus|string|null $jobStatus = null,
        DurableExecutionJobType|string|null $jobType = null,
        public readonly ?float $startTimestamp = null,
        ?bool $dryRun = null,
        public readonly ?float $endTimestamp = null,
        public readonly ?string $qualifier = null
    ) {
        $this->jobStatus = $jobStatus === null || $jobStatus instanceof DurableExecutionJobStatus ? $jobStatus : DurableExecutionJobStatus::fromValue($jobStatus);
        $this->jobType = $jobType === null || $jobType instanceof DurableExecutionJobType ? $jobType : DurableExecutionJobType::fromValue($jobType);
        $this->dryRun = $dryRun ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::durableExecutionJob();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_JOB_ID = $m[0];
        self::$SCHEMA_JOB_STATUS = $m[1];
        self::$SCHEMA_JOB_TYPE = $m[2];
        self::$SCHEMA_START_TIMESTAMP = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_END_TIMESTAMP = $m[5];
        self::$SCHEMA_QUALIFIER = $m[6];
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
        if (isset($this->jobStatus)) {
            $serializer->serializeString(self::$SCHEMA_JOB_STATUS, $this->jobStatus->value, 1);
        }
        if (isset($this->jobType)) {
            $serializer->serializeString(self::$SCHEMA_JOB_TYPE, $this->jobType->value, 2);
        }
        if (isset($this->startTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIMESTAMP, $this->startTimestamp, 3);
        }
        $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        if (isset($this->endTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIMESTAMP, $this->endTimestamp, 5);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->jobId,
            1 => $this->jobStatus,
            2 => $this->jobType,
            3 => $this->startTimestamp,
            4 => $this->dryRun,
            5 => $this->endTimestamp,
            6 => $this->qualifier,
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
            $this->jobStatus,
            $this->jobType,
            $this->startTimestamp,
            $this->dryRun,
            $this->endTimestamp,
            $this->qualifier
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
