<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\DurableExecutionJobStatus;
use Aws\Services\Lambda\Shape\DurableExecutionJobType;
use Aws\Services\Lambda\Shape\StopDurableExecutionsByFunctionDetails;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDurableExecutionJobResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetDurableExecutionJobResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_JOB_ID;
    private static Schema $SCHEMA_JOB_STATUS;
    private static Schema $SCHEMA_JOB_TYPE;
    private static Schema $SCHEMA_START_TIMESTAMP;
    private static Schema $SCHEMA_END_TIMESTAMP;
    private static Schema $SCHEMA_FAILURE_REASON;
    private static Schema $SCHEMA_STOP_DURABLE_EXECUTIONS_BY_FUNCTION_DETAILS;

    public readonly ?DurableExecutionJobStatus $jobStatus;
    public readonly ?DurableExecutionJobType $jobType;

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
     * @param ?float $endTimestamp The date and time when the job finished, in Unix timestamp format. This field isn't
     *        present until the job reaches a final status.
     * @param ?string $failureReason The reason that the job failed or timed out. This field is only present when the job
     *        status is FAILED or TIMED_OUT. For more information, see Find out why a job failed.
     * @param ?StopDurableExecutionsByFunctionDetails $stopDurableExecutionsByFunctionDetails The filters and progress of a
     *        StopDurableExecutionsByFunction job.
     */
    public function __construct(
        public readonly ?string $jobId = null,
        DurableExecutionJobStatus|string|null $jobStatus = null,
        DurableExecutionJobType|string|null $jobType = null,
        public readonly ?float $startTimestamp = null,
        public readonly ?float $endTimestamp = null,
        public readonly ?string $failureReason = null,
        public readonly ?StopDurableExecutionsByFunctionDetails $stopDurableExecutionsByFunctionDetails = null
    ) {
        $this->jobStatus = $jobStatus === null || $jobStatus instanceof DurableExecutionJobStatus ? $jobStatus : DurableExecutionJobStatus::fromValue($jobStatus);
        $this->jobType = $jobType === null || $jobType instanceof DurableExecutionJobType ? $jobType : DurableExecutionJobType::fromValue($jobType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDurableExecutionJobResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_JOB_ID = $m[0];
        self::$SCHEMA_JOB_STATUS = $m[1];
        self::$SCHEMA_JOB_TYPE = $m[2];
        self::$SCHEMA_START_TIMESTAMP = $m[3];
        self::$SCHEMA_END_TIMESTAMP = $m[4];
        self::$SCHEMA_FAILURE_REASON = $m[5];
        self::$SCHEMA_STOP_DURABLE_EXECUTIONS_BY_FUNCTION_DETAILS = $m[6];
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
        if (isset($this->endTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIMESTAMP, $this->endTimestamp, 4);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 5);
        }
        if (isset($this->stopDurableExecutionsByFunctionDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_STOP_DURABLE_EXECUTIONS_BY_FUNCTION_DETAILS, $this->stopDurableExecutionsByFunctionDetails, 6);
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
            4 => $this->endTimestamp,
            5 => $this->failureReason,
            6 => $this->stopDurableExecutionsByFunctionDetails,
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
            $this->endTimestamp,
            $this->failureReason,
            $this->stopDurableExecutionsByFunctionDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
