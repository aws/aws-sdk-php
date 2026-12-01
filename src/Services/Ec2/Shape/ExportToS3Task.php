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
 * Describes the format and location for the export task.
 */
final class ExportToS3Task implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ExportToS3Task';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTAINER_FORMAT;
    private static Schema $SCHEMA_DISK_IMAGE_FORMAT;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_S3_KEY;

    public readonly ?ContainerFormat $containerFormat;
    public readonly ?DiskImageFormat $diskImageFormat;

    /**
     * @param ?ContainerFormat $containerFormat The container format used to combine disk images with metadata (such as
     *        OVF). If absent, only the disk image is exported.
     * @param ?DiskImageFormat $diskImageFormat The format for the exported image.
     * @param ?string $s3Bucket The Amazon S3 bucket for the destination image. The destination bucket must exist and have
     *        an access control list (ACL) attached that specifies the Region-specific canonical account ID for the Grantee.
     * For
     *        more information about the ACL to your S3 bucket, see Prerequisites in the VM Import/Export User Guide.
     * @param ?string $s3Key The encryption key for your S3 bucket.
     */
    public function __construct(
        ContainerFormat|string|null $containerFormat = null,
        DiskImageFormat|string|null $diskImageFormat = null,
        public readonly ?string $s3Bucket = null,
        public readonly ?string $s3Key = null
    ) {
        $this->containerFormat = $containerFormat === null || $containerFormat instanceof ContainerFormat ? $containerFormat : ContainerFormat::fromValue($containerFormat);
        $this->diskImageFormat = $diskImageFormat === null || $diskImageFormat instanceof DiskImageFormat ? $diskImageFormat : DiskImageFormat::fromValue($diskImageFormat);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportToS3Task();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTAINER_FORMAT = $m[0];
        self::$SCHEMA_DISK_IMAGE_FORMAT = $m[1];
        self::$SCHEMA_S3_BUCKET = $m[2];
        self::$SCHEMA_S3_KEY = $m[3];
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
        if (isset($this->containerFormat)) {
            $serializer->serializeString(self::$SCHEMA_CONTAINER_FORMAT, $this->containerFormat->value, 0);
        }
        if (isset($this->diskImageFormat)) {
            $serializer->serializeString(self::$SCHEMA_DISK_IMAGE_FORMAT, $this->diskImageFormat->value, 1);
        }
        if (isset($this->s3Bucket)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET, $this->s3Bucket, 2);
        }
        if (isset($this->s3Key)) {
            $serializer->serializeString(self::$SCHEMA_S3_KEY, $this->s3Key, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->containerFormat,
            1 => $this->diskImageFormat,
            2 => $this->s3Bucket,
            3 => $this->s3Key,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->containerFormat,
            $this->diskImageFormat,
            $this->s3Bucket,
            $this->s3Key
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
