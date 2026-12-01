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
 * The code for the Lambda function. You can either specify an object in Amazon S3, upload a .zip file archive
 * deployment package directly, or specify the URI of a container image.
 */
final class FunctionCode implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#FunctionCode';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ZIP_FILE;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_S3_KEY;
    private static Schema $SCHEMA_S3_OBJECT_VERSION;
    private static Schema $SCHEMA_S3_OBJECT_STORAGE_MODE;
    private static Schema $SCHEMA_IMAGE_URI;
    private static Schema $SCHEMA_SOURCE_KMS_KEY_ARN;

    public readonly ?S3ObjectStorageMode $s3ObjectStorageMode;

    /**
     * @param ?string $zipFile The base64-encoded contents of the deployment package. Amazon Web Services SDK and CLI
     *        clients handle the encoding for you.
     * @param ?string $s3Bucket An Amazon S3 bucket in the same Amazon Web Services Region as your function. The bucket can
     *        be in a different Amazon Web Services account.
     * @param ?string $s3Key The Amazon S3 key of the deployment package.
     * @param ?string $s3ObjectVersion For versioned objects, the version of the deployment package object to use.
     * @param ?S3ObjectStorageMode $s3ObjectStorageMode Specifies how the deployment package is stored. Valid values: COPY
     *        (default) – Uploads a copy of your deployment package to Lambda. REFERENCE – Lambda references the
     * deployment
     *        package from the specified Amazon S3 bucket.
     * @param ?string $imageUri URI of a container image in the Amazon ECR registry.
     * @param ?string $sourceKMSKeyArn The ARN of the Key Management Service (KMS) customer managed key that's used to
     *        encrypt your function's .zip deployment package. If you don't provide a customer managed key, Lambda uses an
     * Amazon
     *        Web Services owned key.
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $zipFile = null,
        public readonly ?string $s3Bucket = null,
        public readonly ?string $s3Key = null,
        public readonly ?string $s3ObjectVersion = null,
        S3ObjectStorageMode|string|null $s3ObjectStorageMode = null,
        public readonly ?string $imageUri = null,
        public readonly ?string $sourceKMSKeyArn = null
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
        $s = Schemas::functionCode();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ZIP_FILE = $m[0];
        self::$SCHEMA_S3_BUCKET = $m[1];
        self::$SCHEMA_S3_KEY = $m[2];
        self::$SCHEMA_S3_OBJECT_VERSION = $m[3];
        self::$SCHEMA_S3_OBJECT_STORAGE_MODE = $m[4];
        self::$SCHEMA_IMAGE_URI = $m[5];
        self::$SCHEMA_SOURCE_KMS_KEY_ARN = $m[6];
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
        if (isset($this->zipFile)) {
            $serializer->serializeBlob(self::$SCHEMA_ZIP_FILE, $this->zipFile, 0);
        }
        if (isset($this->s3Bucket)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET, $this->s3Bucket, 1);
        }
        if (isset($this->s3Key)) {
            $serializer->serializeString(self::$SCHEMA_S3_KEY, $this->s3Key, 2);
        }
        if (isset($this->s3ObjectVersion)) {
            $serializer->serializeString(self::$SCHEMA_S3_OBJECT_VERSION, $this->s3ObjectVersion, 3);
        }
        if (isset($this->s3ObjectStorageMode)) {
            $serializer->serializeString(self::$SCHEMA_S3_OBJECT_STORAGE_MODE, $this->s3ObjectStorageMode->value, 4);
        }
        if (isset($this->imageUri)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_URI, $this->imageUri, 5);
        }
        if (isset($this->sourceKMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_KMS_KEY_ARN, $this->sourceKMSKeyArn, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->zipFile,
            1 => $this->s3Bucket,
            2 => $this->s3Key,
            3 => $this->s3ObjectVersion,
            4 => $this->s3ObjectStorageMode,
            5 => $this->imageUri,
            6 => $this->sourceKMSKeyArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->zipFile,
            $this->s3Bucket,
            $this->s3Key,
            $this->s3ObjectVersion,
            $this->s3ObjectStorageMode,
            $this->imageUri,
            $this->sourceKMSKeyArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
