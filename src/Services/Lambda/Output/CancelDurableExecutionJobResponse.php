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
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CancelDurableExecutionJobResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CancelDurableExecutionJobResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_JOB_ID;
    private static Schema $SCHEMA_JOB_STATUS;
    private static Schema $SCHEMA_JOB_TYPE;

    public readonly ?DurableExecutionJobStatus $jobStatus;
    public readonly ?DurableExecutionJobType $jobType;

    /**
     * @param ?string $jobId The ID of the job.
     * @param ?DurableExecutionJobStatus $jobStatus The status of the job: CANCELLING or CANCELLED.
     * @param ?DurableExecutionJobType $jobType The type of job.
     */
    public function __construct(
        public readonly ?string $jobId = null,
        DurableExecutionJobStatus|string|null $jobStatus = null,
        DurableExecutionJobType|string|null $jobType = null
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
        $s = Schemas::cancelDurableExecutionJobResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_JOB_ID = $m[0];
        self::$SCHEMA_JOB_STATUS = $m[1];
        self::$SCHEMA_JOB_TYPE = $m[2];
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
            $this->jobType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
