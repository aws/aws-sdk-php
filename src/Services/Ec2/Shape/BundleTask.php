<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a bundle task.
 */
final class BundleTask implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#BundleTask';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_BUNDLE_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_UPDATE_TIME;
    private static Schema $SCHEMA_STORAGE;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_BUNDLE_TASK_ERROR;

    public readonly ?BundleTaskState $state;

    /**
     * @param ?string $instanceId The ID of the instance associated with this bundle task.
     * @param ?string $bundleId The ID of the bundle task.
     * @param ?BundleTaskState $state The state of the task.
     * @param ?float $startTime The time this task started.
     * @param ?float $updateTime The time of the most recent update for the task.
     * @param ?Storage $storage The Amazon S3 storage locations.
     * @param ?string $progress The level of task completion, as a percent (for example, 20%).
     * @param ?BundleTaskError $bundleTaskError If the task fails, a description of the error.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?string $bundleId = null,
        BundleTaskState|string|null $state = null,
        public readonly ?float $startTime = null,
        public readonly ?float $updateTime = null,
        public readonly ?Storage $storage = null,
        public readonly ?string $progress = null,
        public readonly ?BundleTaskError $bundleTaskError = null
    ) {
        $this->state = $state === null || $state instanceof BundleTaskState ? $state : BundleTaskState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::bundleTask();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_BUNDLE_ID = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_START_TIME = $m[3];
        self::$SCHEMA_UPDATE_TIME = $m[4];
        self::$SCHEMA_STORAGE = $m[5];
        self::$SCHEMA_PROGRESS = $m[6];
        self::$SCHEMA_BUNDLE_TASK_ERROR = $m[7];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->bundleId)) {
            $serializer->serializeString(self::$SCHEMA_BUNDLE_ID, $this->bundleId, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 3);
        }
        if (isset($this->updateTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATE_TIME, $this->updateTime, 4);
        }
        if (isset($this->storage)) {
            $serializer->serializeStruct(self::$SCHEMA_STORAGE, $this->storage, 5);
        }
        if (isset($this->progress)) {
            $serializer->serializeString(self::$SCHEMA_PROGRESS, $this->progress, 6);
        }
        if (isset($this->bundleTaskError)) {
            $serializer->serializeStruct(self::$SCHEMA_BUNDLE_TASK_ERROR, $this->bundleTaskError, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->bundleId,
            2 => $this->state,
            3 => $this->startTime,
            4 => $this->updateTime,
            5 => $this->storage,
            6 => $this->progress,
            7 => $this->bundleTaskError,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->bundleId,
            $this->state,
            $this->startTime,
            $this->updateTime,
            $this->storage,
            $this->progress,
            $this->bundleTaskError
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
