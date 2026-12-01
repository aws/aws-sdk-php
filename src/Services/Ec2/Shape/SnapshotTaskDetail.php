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
 * Details about the import snapshot task.
 */
final class SnapshotTaskDetail implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SnapshotTaskDetail';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DISK_IMAGE_SIZE;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_FORMAT;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_URL;
    private static Schema $SCHEMA_USER_BUCKET;

    /**
     * @param ?string $description The description of the disk image being imported.
     * @param ?float $diskImageSize The size of the disk in the snapshot, in GiB.
     * @param ?bool $encrypted Indicates whether the snapshot is encrypted.
     * @param ?string $format The format of the disk image from which the snapshot is created.
     * @param ?string $kmsKeyId The identifier for the KMS key that was used to create the encrypted snapshot.
     * @param ?string $progress The percentage of completion for the import snapshot task.
     * @param ?string $snapshotId The snapshot ID of the disk being imported.
     * @param ?string $status A brief status for the import snapshot task.
     * @param ?string $statusMessage A detailed status message for the import snapshot task.
     * @param ?string $url The URL of the disk image from which the snapshot is created.
     * @param ?UserBucketDetails $userBucket The Amazon S3 bucket for the disk image.
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?float $diskImageSize = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $format = null,
        public readonly ?string $kmsKeyId = null,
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
        $s = Schemas::snapshotTaskDetail();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_DISK_IMAGE_SIZE = $m[1];
        self::$SCHEMA_ENCRYPTED = $m[2];
        self::$SCHEMA_FORMAT = $m[3];
        self::$SCHEMA_KMS_KEY_ID = $m[4];
        self::$SCHEMA_PROGRESS = $m[5];
        self::$SCHEMA_SNAPSHOT_ID = $m[6];
        self::$SCHEMA_STATUS = $m[7];
        self::$SCHEMA_STATUS_MESSAGE = $m[8];
        self::$SCHEMA_URL = $m[9];
        self::$SCHEMA_USER_BUCKET = $m[10];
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
        if (isset($this->diskImageSize)) {
            $serializer->serializeFloat(self::$SCHEMA_DISK_IMAGE_SIZE, $this->diskImageSize, 1);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 2);
        }
        if (isset($this->format)) {
            $serializer->serializeString(self::$SCHEMA_FORMAT, $this->format, 3);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 4);
        }
        if (isset($this->progress)) {
            $serializer->serializeString(self::$SCHEMA_PROGRESS, $this->progress, 5);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 6);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 7);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 8);
        }
        if (isset($this->url)) {
            $serializer->serializeString(self::$SCHEMA_URL, $this->url, 9);
        }
        if (isset($this->userBucket)) {
            $serializer->serializeStruct(self::$SCHEMA_USER_BUCKET, $this->userBucket, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->diskImageSize,
            2 => $this->encrypted,
            3 => $this->format,
            4 => $this->kmsKeyId,
            5 => $this->progress,
            6 => $this->snapshotId,
            7 => $this->status,
            8 => $this->statusMessage,
            9 => $this->url,
            10 => $this->userBucket,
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
            $this->diskImageSize,
            $this->encrypted,
            $this->format,
            $this->kmsKeyId,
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
