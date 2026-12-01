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
 * The information about the AMI store task, including the progress of the task.
 */
final class StoreImageTaskResult implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#StoreImageTaskResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AMI_ID;
    private static Schema $SCHEMA_TASK_START_TIME;
    private static Schema $SCHEMA_BUCKET;
    private static Schema $SCHEMA_S3OBJECT_KEY;
    private static Schema $SCHEMA_PROGRESS_PERCENTAGE;
    private static Schema $SCHEMA_STORE_TASK_STATE;
    private static Schema $SCHEMA_STORE_TASK_FAILURE_REASON;

    /**
     * @param ?string $amiId The ID of the AMI that is being stored.
     * @param ?float $taskStartTime The time the task started.
     * @param ?string $bucket The name of the Amazon S3 bucket that contains the stored AMI object.
     * @param ?string $s3objectKey The name of the stored AMI object in the bucket.
     * @param ?int $progressPercentage The progress of the task as a percentage.
     * @param ?string $storeTaskState The state of the store task (InProgress, Completed, or Failed).
     * @param ?string $storeTaskFailureReason If the tasks fails, the reason for the failure is returned. If the task
     *        succeeds, null is returned.
     */
    public function __construct(
        public readonly ?string $amiId = null,
        public readonly ?float $taskStartTime = null,
        public readonly ?string $bucket = null,
        public readonly ?string $s3objectKey = null,
        public readonly ?int $progressPercentage = null,
        public readonly ?string $storeTaskState = null,
        public readonly ?string $storeTaskFailureReason = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::storeImageTaskResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AMI_ID = $m[0];
        self::$SCHEMA_TASK_START_TIME = $m[1];
        self::$SCHEMA_BUCKET = $m[2];
        self::$SCHEMA_S3OBJECT_KEY = $m[3];
        self::$SCHEMA_PROGRESS_PERCENTAGE = $m[4];
        self::$SCHEMA_STORE_TASK_STATE = $m[5];
        self::$SCHEMA_STORE_TASK_FAILURE_REASON = $m[6];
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
        if (isset($this->amiId)) {
            $serializer->serializeString(self::$SCHEMA_AMI_ID, $this->amiId, 0);
        }
        if (isset($this->taskStartTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_TASK_START_TIME, $this->taskStartTime, 1);
        }
        if (isset($this->bucket)) {
            $serializer->serializeString(self::$SCHEMA_BUCKET, $this->bucket, 2);
        }
        if (isset($this->s3objectKey)) {
            $serializer->serializeString(self::$SCHEMA_S3OBJECT_KEY, $this->s3objectKey, 3);
        }
        if (isset($this->progressPercentage)) {
            $serializer->serializeInteger(self::$SCHEMA_PROGRESS_PERCENTAGE, $this->progressPercentage, 4);
        }
        if (isset($this->storeTaskState)) {
            $serializer->serializeString(self::$SCHEMA_STORE_TASK_STATE, $this->storeTaskState, 5);
        }
        if (isset($this->storeTaskFailureReason)) {
            $serializer->serializeString(self::$SCHEMA_STORE_TASK_FAILURE_REASON, $this->storeTaskFailureReason, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->amiId,
            1 => $this->taskStartTime,
            2 => $this->bucket,
            3 => $this->s3objectKey,
            4 => $this->progressPercentage,
            5 => $this->storeTaskState,
            6 => $this->storeTaskFailureReason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->amiId,
            $this->taskStartTime,
            $this->bucket,
            $this->s3objectKey,
            $this->progressPercentage,
            $this->storeTaskState,
            $this->storeTaskFailureReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
