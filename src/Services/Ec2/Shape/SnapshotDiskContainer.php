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
 * The disk container object for the import snapshot request.
 */
final class SnapshotDiskContainer implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SnapshotDiskContainer';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_FORMAT;
    private static Schema $SCHEMA_URL;
    private static Schema $SCHEMA_USER_BUCKET;

    /**
     * @param ?string $description The description of the disk image being imported.
     * @param ?string $format The format of the disk image being imported. Valid values: VHD | VMDK | RAW
     * @param ?string $url The URL to the Amazon S3-based disk image being imported. It can either be a https URL
     *        (https://..) or an Amazon S3 URL (s3://..).
     * @param ?UserBucket $userBucket The Amazon S3 bucket for the disk image.
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $format = null,
        /** @sensitive */
        public readonly ?string $url = null,
        public readonly ?UserBucket $userBucket = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::snapshotDiskContainer();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_FORMAT = $m[1];
        self::$SCHEMA_URL = $m[2];
        self::$SCHEMA_USER_BUCKET = $m[3];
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
        if (isset($this->format)) {
            $serializer->serializeString(self::$SCHEMA_FORMAT, $this->format, 1);
        }
        if (isset($this->url)) {
            $serializer->serializeString(self::$SCHEMA_URL, $this->url, 2);
        }
        if (isset($this->userBucket)) {
            $serializer->serializeStruct(self::$SCHEMA_USER_BUCKET, $this->userBucket, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->format,
            2 => $this->url,
            3 => $this->userBucket,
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
            $this->format,
            $this->url,
            $this->userBucket
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
