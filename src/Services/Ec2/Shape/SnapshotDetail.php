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
 * Describes the snapshot created from the imported disk.
 */
final class SnapshotDetail implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SnapshotDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DEVICE_NAME;
    private static Schema $SCHEMA_DISK_IMAGE_SIZE;
    private static Schema $SCHEMA_FORMAT;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_URL;
    private static Schema $SCHEMA_USER_BUCKET;

    /**
     * @param ?string $description A description for the snapshot.
     * @param ?string $deviceName The block device mapping for the snapshot.
     * @param ?float $diskImageSize The size of the disk in the snapshot, in GiB.
     * @param ?string $format The format of the disk image from which the snapshot is created.
     * @param ?string $progress The percentage of progress for the task.
     * @param ?string $snapshotId The snapshot ID of the disk being imported.
     * @param ?string $status A brief status of the snapshot creation.
     * @param ?string $statusMessage A detailed status message for the snapshot creation.
     * @param ?string $url The URL used to access the disk image.
     * @param ?UserBucketDetails $userBucket The Amazon S3 bucket for the disk image.
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $deviceName = null,
        public readonly ?float $diskImageSize = null,
        public readonly ?string $format = null,
        public readonly ?string $progress = null,
        public readonly ?string $snapshotId = null,
        public readonly ?string $status = null,
        public readonly ?string $statusMessage = null,
        /** @sensitive */
        public readonly ?string $url = null,
        public readonly ?UserBucketDetails $userBucket = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::snapshotDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_DEVICE_NAME = $m[1];
        self::$SCHEMA_DISK_IMAGE_SIZE = $m[2];
        self::$SCHEMA_FORMAT = $m[3];
        self::$SCHEMA_PROGRESS = $m[4];
        self::$SCHEMA_SNAPSHOT_ID = $m[5];
        self::$SCHEMA_STATUS = $m[6];
        self::$SCHEMA_STATUS_MESSAGE = $m[7];
        self::$SCHEMA_URL = $m[8];
        self::$SCHEMA_USER_BUCKET = $m[9];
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
        if (isset($this->deviceName)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_NAME, $this->deviceName, 1);
        }
        if (isset($this->diskImageSize)) {
            $serializer->serializeFloat(self::$SCHEMA_DISK_IMAGE_SIZE, $this->diskImageSize, 2);
        }
        if (isset($this->format)) {
            $serializer->serializeString(self::$SCHEMA_FORMAT, $this->format, 3);
        }
        if (isset($this->progress)) {
            $serializer->serializeString(self::$SCHEMA_PROGRESS, $this->progress, 4);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 5);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 6);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 7);
        }
        if (isset($this->url)) {
            $serializer->serializeString(self::$SCHEMA_URL, $this->url, 8);
        }
        if (isset($this->userBucket)) {
            $serializer->serializeStruct(self::$SCHEMA_USER_BUCKET, $this->userBucket, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->deviceName,
            2 => $this->diskImageSize,
            3 => $this->format,
            4 => $this->progress,
            5 => $this->snapshotId,
            6 => $this->status,
            7 => $this->statusMessage,
            8 => $this->url,
            9 => $this->userBucket,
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
            $this->deviceName,
            $this->diskImageSize,
            $this->format,
            $this->progress,
            $this->snapshotId,
            $this->status,
            $this->statusMessage,
            $this->url,
            $this->userBucket
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
