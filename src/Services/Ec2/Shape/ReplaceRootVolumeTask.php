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
 * Information about a root volume replacement task.
 */
final class ReplaceRootVolumeTask implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReplaceRootVolumeTask';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPLACE_ROOT_VOLUME_TASK_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_TASK_STATE;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_COMPLETE_TIME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_DELETE_REPLACED_ROOT_VOLUME;

    public readonly ?ReplaceRootVolumeTaskState $taskState;

    /**
     * @param ?string $replaceRootVolumeTaskId The ID of the root volume replacement task.
     * @param ?string $instanceId The ID of the instance for which the root volume replacement task was created.
     * @param ?ReplaceRootVolumeTaskState $taskState The state of the task. The task can be in one of the following states:
     *        pending - the replacement volume is being created. in-progress - the original volume is being detached and the
     *        replacement volume is being attached. succeeded - the replacement volume has been successfully attached to the
     *        instance and the instance is available. failing - the replacement task is in the process of failing. failed -
     * the
     *        replacement task has failed but the original root volume is still attached. failing-detached - the replacement
     * task
     *        is in the process of failing. The instance might have no root volume attached. failed-detached - the
     * replacement task
     *        has failed and the instance has no root volume attached.
     * @param ?string $startTime The time the task was started.
     * @param ?string $completeTime The time the task completed.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $imageId The ID of the AMI used to create the replacement root volume.
     * @param ?string $snapshotId The ID of the snapshot used to create the replacement root volume.
     * @param ?bool $deleteReplacedRootVolume Indicates whether the original root volume is to be deleted after the root
     *        volume replacement task completes.
     */
    public function __construct(
        public readonly ?string $replaceRootVolumeTaskId = null,
        public readonly ?string $instanceId = null,
        ReplaceRootVolumeTaskState|string|null $taskState = null,
        public readonly ?string $startTime = null,
        public readonly ?string $completeTime = null,
        public readonly ?array $tags = null,
        public readonly ?string $imageId = null,
        public readonly ?string $snapshotId = null,
        public readonly ?bool $deleteReplacedRootVolume = null
    ) {
        $this->taskState = $taskState === null || $taskState instanceof ReplaceRootVolumeTaskState ? $taskState : ReplaceRootVolumeTaskState::fromValue($taskState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::replaceRootVolumeTask();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPLACE_ROOT_VOLUME_TASK_ID = $m[0];
        self::$SCHEMA_INSTANCE_ID = $m[1];
        self::$SCHEMA_TASK_STATE = $m[2];
        self::$SCHEMA_START_TIME = $m[3];
        self::$SCHEMA_COMPLETE_TIME = $m[4];
        self::$SCHEMA_TAGS = $m[5];
        self::$SCHEMA_IMAGE_ID = $m[6];
        self::$SCHEMA_SNAPSHOT_ID = $m[7];
        self::$SCHEMA_DELETE_REPLACED_ROOT_VOLUME = $m[8];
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
        if (isset($this->replaceRootVolumeTaskId)) {
            $serializer->serializeString(self::$SCHEMA_REPLACE_ROOT_VOLUME_TASK_ID, $this->replaceRootVolumeTaskId, 0);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 1);
        }
        if (isset($this->taskState)) {
            $serializer->serializeString(self::$SCHEMA_TASK_STATE, $this->taskState->value, 2);
        }
        if (isset($this->startTime)) {
            $serializer->serializeString(self::$SCHEMA_START_TIME, $this->startTime, 3);
        }
        if (isset($this->completeTime)) {
            $serializer->serializeString(self::$SCHEMA_COMPLETE_TIME, $this->completeTime, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 6);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 7);
        }
        if (isset($this->deleteReplacedRootVolume)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_REPLACED_ROOT_VOLUME, $this->deleteReplacedRootVolume, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->replaceRootVolumeTaskId,
            1 => $this->instanceId,
            2 => $this->taskState,
            3 => $this->startTime,
            4 => $this->completeTime,
            5 => $this->tags,
            6 => $this->imageId,
            7 => $this->snapshotId,
            8 => $this->deleteReplacedRootVolume,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->replaceRootVolumeTaskId,
            $this->instanceId,
            $this->taskState,
            $this->startTime,
            $this->completeTime,
            $this->tags,
            $this->imageId,
            $this->snapshotId,
            $this->deleteReplacedRootVolume
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
