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
 * Describes an export instance task.
 */
final class ExportTask implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ExportTask';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_EXPORT_TASK_ID;
    private static Schema $SCHEMA_EXPORT_TO_S3_TASK;
    private static Schema $SCHEMA_INSTANCE_EXPORT_DETAILS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_TAGS;

    public readonly ?ExportTaskState $state;

    /**
     * @param ?string $description A description of the resource being exported.
     * @param ?string $exportTaskId The ID of the export task.
     * @param ?ExportToS3Task $exportToS3Task Information about the export task.
     * @param ?InstanceExportDetails $instanceExportDetails Information about the instance to export.
     * @param ?ExportTaskState $state The state of the export task.
     * @param ?string $statusMessage The status message related to the export task.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $exportTaskId = null,
        public readonly ?ExportToS3Task $exportToS3Task = null,
        public readonly ?InstanceExportDetails $instanceExportDetails = null,
        ExportTaskState|string|null $state = null,
        public readonly ?string $statusMessage = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof ExportTaskState ? $state : ExportTaskState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportTask();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_EXPORT_TASK_ID = $m[1];
        self::$SCHEMA_EXPORT_TO_S3_TASK = $m[2];
        self::$SCHEMA_INSTANCE_EXPORT_DETAILS = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_STATUS_MESSAGE = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 0);
        }
        if (isset($this->exportTaskId)) {
            $serializer->serializeString(self::$SCHEMA_EXPORT_TASK_ID, $this->exportTaskId, 1);
        }
        if (isset($this->exportToS3Task)) {
            $serializer->serializeStruct(self::$SCHEMA_EXPORT_TO_S3_TASK, $this->exportToS3Task, 2);
        }
        if (isset($this->instanceExportDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_INSTANCE_EXPORT_DETAILS, $this->instanceExportDetails, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->exportTaskId,
            2 => $this->exportToS3Task,
            3 => $this->instanceExportDetails,
            4 => $this->state,
            5 => $this->statusMessage,
            6 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->description,
            $this->exportTaskId,
            $this->exportToS3Task,
            $this->instanceExportDetails,
            $this->state,
            $this->statusMessage,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
