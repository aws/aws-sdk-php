<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A ZIP archive that contains the contents of an Lambda layer. You can specify either an Amazon S3 location, or upload
 * a layer archive directly.
 */
final class LayerVersionContentInput implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#LayerVersionContentInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_S3_KEY;
    private static Schema $SCHEMA_S3_OBJECT_VERSION;
    private static Schema $SCHEMA_S3_OBJECT_STORAGE_MODE;
    private static Schema $SCHEMA_ZIP_FILE;

    public readonly ?S3ObjectStorageMode $s3ObjectStorageMode;

    /**
     * @param ?string $s3Bucket The Amazon S3 bucket of the layer archive.
     * @param ?string $s3Key The Amazon S3 key of the layer archive.
     * @param ?string $s3ObjectVersion For versioned objects, the version of the layer archive object to use.
     * @param ?S3ObjectStorageMode $s3ObjectStorageMode Specifies how the layer archive is stored. Valid values: COPY
     *        (default) – Uploads a copy of your layer archive to Lambda. REFERENCE – Lambda references the layer
     * archive from
     *        the specified Amazon S3 bucket.
     * @param ?string $zipFile The base64-encoded contents of the layer archive. Amazon Web Services SDK and Amazon Web
     *        Services CLI clients handle the encoding for you.
     */
    public function __construct(
        public readonly ?string $s3Bucket = null,
        public readonly ?string $s3Key = null,
        public readonly ?string $s3ObjectVersion = null,
        S3ObjectStorageMode|string|null $s3ObjectStorageMode = null,
        /** @sensitive */
        public readonly ?string $zipFile = null
    ) {
        $this->s3ObjectStorageMode = $s3ObjectStorageMode === null || $s3ObjectStorageMode instanceof S3ObjectStorageMode ? $s3ObjectStorageMode : S3ObjectStorageMode::fromValue($s3ObjectStorageMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::layerVersionContentInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_S3_BUCKET = $m[0];
        self::$SCHEMA_S3_KEY = $m[1];
        self::$SCHEMA_S3_OBJECT_VERSION = $m[2];
        self::$SCHEMA_S3_OBJECT_STORAGE_MODE = $m[3];
        self::$SCHEMA_ZIP_FILE = $m[4];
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
        if (isset($this->s3Bucket)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET, $this->s3Bucket, 0);
        }
        if (isset($this->s3Key)) {
            $serializer->serializeString(self::$SCHEMA_S3_KEY, $this->s3Key, 1);
        }
        if (isset($this->s3ObjectVersion)) {
            $serializer->serializeString(self::$SCHEMA_S3_OBJECT_VERSION, $this->s3ObjectVersion, 2);
        }
        if (isset($this->s3ObjectStorageMode)) {
            $serializer->serializeString(self::$SCHEMA_S3_OBJECT_STORAGE_MODE, $this->s3ObjectStorageMode->value, 3);
        }
        if (isset($this->zipFile)) {
            $serializer->serializeBlob(self::$SCHEMA_ZIP_FILE, $this->zipFile, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->s3Bucket,
            1 => $this->s3Key,
            2 => $this->s3ObjectVersion,
            3 => $this->s3ObjectStorageMode,
            4 => $this->zipFile,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->s3Bucket,
            $this->s3Key,
            $this->s3ObjectVersion,
            $this->s3ObjectStorageMode,
            $this->zipFile
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
