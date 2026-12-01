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
 * Describes an export image task.
 */
final class ExportImageTask implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ExportImageTask';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_EXPORT_IMAGE_TASK_ID;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_S3_EXPORT_LOCATION;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $description A description of the image being exported.
     * @param ?string $exportImageTaskId The ID of the export image task.
     * @param ?string $imageId The ID of the image.
     * @param ?string $progress The percent complete of the export image task.
     * @param ?ExportTaskS3Location $s3ExportLocation Information about the destination Amazon S3 bucket.
     * @param ?string $status The status of the export image task. The possible values are active, completed, deleting, and
     *        deleted.
     * @param ?string $statusMessage The status message for the export image task.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $exportImageTaskId = null,
        public readonly ?string $imageId = null,
        public readonly ?string $progress = null,
        public readonly ?ExportTaskS3Location $s3ExportLocation = null,
        public readonly ?string $status = null,
        public readonly ?string $statusMessage = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportImageTask();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_EXPORT_IMAGE_TASK_ID = $m[1];
        self::$SCHEMA_IMAGE_ID = $m[2];
        self::$SCHEMA_PROGRESS = $m[3];
        self::$SCHEMA_S3_EXPORT_LOCATION = $m[4];
        self::$SCHEMA_STATUS = $m[5];
        self::$SCHEMA_STATUS_MESSAGE = $m[6];
        self::$SCHEMA_TAGS = $m[7];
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
        if (isset($this->exportImageTaskId)) {
            $serializer->serializeString(self::$SCHEMA_EXPORT_IMAGE_TASK_ID, $this->exportImageTaskId, 1);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 2);
        }
        if (isset($this->progress)) {
            $serializer->serializeString(self::$SCHEMA_PROGRESS, $this->progress, 3);
        }
        if (isset($this->s3ExportLocation)) {
            $serializer->serializeStruct(self::$SCHEMA_S3_EXPORT_LOCATION, $this->s3ExportLocation, 4);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 5);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->exportImageTaskId,
            2 => $this->imageId,
            3 => $this->progress,
            4 => $this->s3ExportLocation,
            5 => $this->status,
            6 => $this->statusMessage,
            7 => $this->tags,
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
            $this->exportImageTaskId,
            $this->imageId,
            $this->progress,
            $this->s3ExportLocation,
            $this->status,
            $this->statusMessage,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
