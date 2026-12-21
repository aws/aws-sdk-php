<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\S3\Output;

use Aws\Services\S3\Schemas;
use Aws\Services\S3\Shape\MultipartUploadStatus;
use Aws\Services\S3\Shape\RequestCharged;
use Aws\Services\S3\Shape\ServerSideEncryption;
use Aws\Services\S3\Shape\StorageClass;
use JsonSerializable;
use Psr\Http\Message\StreamInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetPartOutput implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.s3#GetPartOutput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BODY;
    private static Schema $SCHEMA_ACCEPT_RANGES;
    private static Schema $SCHEMA_CONTENT_LENGTH;
    private static Schema $SCHEMA_E_TAG;
    private static Schema $SCHEMA_MULTIPART_UPLOAD_STATUS;
    private static Schema $SCHEMA_CHECKSUM_CRC32;
    private static Schema $SCHEMA_CHECKSUM_CRC32_C;
    private static Schema $SCHEMA_CHECKSUM_CRC64_NVME;
    private static Schema $SCHEMA_CHECKSUM_SHA1;
    private static Schema $SCHEMA_CHECKSUM_SHA256;
    private static Schema $SCHEMA_CHECKSUM_SHA512;
    private static Schema $SCHEMA_CHECKSUM_MD5;
    private static Schema $SCHEMA_CHECKSUM_XXHASH64;
    private static Schema $SCHEMA_CHECKSUM_XXHASH3;
    private static Schema $SCHEMA_CHECKSUM_XXHASH128;
    private static Schema $SCHEMA_VERSION_ID;
    private static Schema $SCHEMA_CONTENT_RANGE;
    private static Schema $SCHEMA_SERVER_SIDE_ENCRYPTION;
    private static Schema $SCHEMA_SSEKMS_KEY_ID;
    private static Schema $SCHEMA_BUCKET_KEY_ENABLED;
    private static Schema $SCHEMA_STORAGE_CLASS;
    private static Schema $SCHEMA_REQUEST_CHARGED;

    public readonly string|StreamInterface $body;
    public readonly ?MultipartUploadStatus $multipartUploadStatus;
    public readonly ?ServerSideEncryption $serverSideEncryption;
    public readonly ?StorageClass $storageClass;
    public readonly ?RequestCharged $requestCharged;

    /**
     * @param string|StreamInterface|null $body Part data.
     * @param ?string $acceptRanges Indicates that a range of bytes was specified in the request.
     * @param ?int $contentLength The size of the retrieved part in bytes.
     * @param ?string $eTag The entity tag of the part.
     * @param ?MultipartUploadStatus $multipartUploadStatus The status of the multipart upload. Possible values are:
     *        IN_PROGRESS - CompleteMultipartUpload has not been called. The part data exists, and can be overwritten by a
     *        subsequent UploadPart call with the same part number. COMPLETED - CompleteMultipartUpload has been called. The
     * part
     *        data is immutable, and the full object exists.
     * @param ?string $checksumCRC32 The Base64 encoded, 32-bit CRC32 checksum of the part. This checksum is only present if
     *        the checksum was uploaded with the object. For more information, see Checking object integrity in the Amazon
     * S3 User
     *        Guide.
     * @param ?string $checksumCRC32C The Base64 encoded, 32-bit CRC32C checksum of the part. This checksum is only present
     *        if the checksum was uploaded with the object. For more information, see Checking object integrity in the
     * Amazon S3
     *        User Guide.
     * @param ?string $checksumCRC64NVME The Base64 encoded, 64-bit CRC64NVME checksum of the part. For more information,
     *        see Checking object integrity in the Amazon S3 User Guide.
     * @param ?string $checksumSHA1 The Base64 encoded, 160-bit SHA1 digest of the part. This checksum is only present if
     *        the checksum was uploaded with the object. For more information, see Checking object integrity in the Amazon
     * S3 User
     *        Guide.
     * @param ?string $checksumSHA256 The Base64 encoded, 256-bit SHA256 digest of the part. This checksum is only present
     *        if the checksum was uploaded with the object. For more information, see Checking object integrity in the
     * Amazon S3
     *        User Guide.
     * @param ?string $checksumSHA512 The Base64 encoded, 512-bit SHA512 digest of the part. For more information, see
     *        Checking object integrity in the Amazon S3 User Guide.
     * @param ?string $checksumMD5 The Base64 encoded, 128-bit MD5 digest of the part. For more information, see Checking
     *        object integrity in the Amazon S3 User Guide.
     * @param ?string $checksumXXHASH64 The Base64 encoded, 64-bit XXHASH64 checksum of the part. For more information, see
     *        Checking object integrity in the Amazon S3 User Guide.
     * @param ?string $checksumXXHASH3 The Base64 encoded, 64-bit XXHASH3 checksum of the part. For more information, see
     *        Checking object integrity in the Amazon S3 User Guide.
     * @param ?string $checksumXXHASH128 The Base64 encoded, 128-bit XXHASH128 checksum of the part. For more information,
     *        see Checking object integrity in the Amazon S3 User Guide.
     * @param ?string $versionId Version ID of the object.
     * @param ?string $contentRange The portion of the part that was returned in the response.
     * @param ?ServerSideEncryption $serverSideEncryption The server-side encryption algorithm used when storing this
     *        multipart upload in Amazon S3.
     * @param ?string $sSEKMSKeyId If present, indicates the ID of the KMS key that was used for object encryption.
     * @param ?bool $bucketKeyEnabled Indicates whether the multipart upload uses an S3 Bucket Key for server-side
     *        encryption with Key Management Service (KMS) keys (SSE-KMS).
     * @param ?StorageClass $storageClass Provides storage class information about where this part is stored. For
     *        in-progress multipart uploads, this header can return any of the valid values listed for this header. For
     * completed
     *        multipart uploads, GetPart doesn't support the GLACIER, DEEP_ARCHIVE, or objects in the Archive Access tier or
     * Deep
     *        Archive Access tier of the INTELLIGENT_TIERING storage classes.
     */
    public function __construct(
        string|StreamInterface|null $body = null,
        public readonly ?string $acceptRanges = null,
        public readonly ?int $contentLength = null,
        public readonly ?string $eTag = null,
        MultipartUploadStatus|string|null $multipartUploadStatus = null,
        public readonly ?string $checksumCRC32 = null,
        public readonly ?string $checksumCRC32C = null,
        public readonly ?string $checksumCRC64NVME = null,
        public readonly ?string $checksumSHA1 = null,
        public readonly ?string $checksumSHA256 = null,
        public readonly ?string $checksumSHA512 = null,
        public readonly ?string $checksumMD5 = null,
        public readonly ?string $checksumXXHASH64 = null,
        public readonly ?string $checksumXXHASH3 = null,
        public readonly ?string $checksumXXHASH128 = null,
        public readonly ?string $versionId = null,
        public readonly ?string $contentRange = null,
        ServerSideEncryption|string|null $serverSideEncryption = null,
        /** @sensitive */
        public readonly ?string $sSEKMSKeyId = null,
        public readonly ?bool $bucketKeyEnabled = null,
        StorageClass|string|null $storageClass = null,
        RequestCharged|string|null $requestCharged = null
    ) {
        $this->body = $body ?? '';
        $this->multipartUploadStatus = $multipartUploadStatus === null || $multipartUploadStatus instanceof MultipartUploadStatus ? $multipartUploadStatus : MultipartUploadStatus::fromValue($multipartUploadStatus);
        $this->serverSideEncryption = $serverSideEncryption === null || $serverSideEncryption instanceof ServerSideEncryption ? $serverSideEncryption : ServerSideEncryption::fromValue($serverSideEncryption);
        $this->storageClass = $storageClass === null || $storageClass instanceof StorageClass ? $storageClass : StorageClass::fromValue($storageClass);
        $this->requestCharged = $requestCharged === null || $requestCharged instanceof RequestCharged ? $requestCharged : RequestCharged::fromValue($requestCharged);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getPartOutput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BODY = $m[0];
        self::$SCHEMA_ACCEPT_RANGES = $m[1];
        self::$SCHEMA_CONTENT_LENGTH = $m[2];
        self::$SCHEMA_E_TAG = $m[3];
        self::$SCHEMA_MULTIPART_UPLOAD_STATUS = $m[4];
        self::$SCHEMA_CHECKSUM_CRC32 = $m[5];
        self::$SCHEMA_CHECKSUM_CRC32_C = $m[6];
        self::$SCHEMA_CHECKSUM_CRC64_NVME = $m[7];
        self::$SCHEMA_CHECKSUM_SHA1 = $m[8];
        self::$SCHEMA_CHECKSUM_SHA256 = $m[9];
        self::$SCHEMA_CHECKSUM_SHA512 = $m[10];
        self::$SCHEMA_CHECKSUM_MD5 = $m[11];
        self::$SCHEMA_CHECKSUM_XXHASH64 = $m[12];
        self::$SCHEMA_CHECKSUM_XXHASH3 = $m[13];
        self::$SCHEMA_CHECKSUM_XXHASH128 = $m[14];
        self::$SCHEMA_VERSION_ID = $m[15];
        self::$SCHEMA_CONTENT_RANGE = $m[16];
        self::$SCHEMA_SERVER_SIDE_ENCRYPTION = $m[17];
        self::$SCHEMA_SSEKMS_KEY_ID = $m[18];
        self::$SCHEMA_BUCKET_KEY_ENABLED = $m[19];
        self::$SCHEMA_STORAGE_CLASS = $m[20];
        self::$SCHEMA_REQUEST_CHARGED = $m[21];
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
        $serializer->serializeBlob(self::$SCHEMA_BODY, $this->body, 0);
        if (isset($this->acceptRanges)) {
            $serializer->serializeString(self::$SCHEMA_ACCEPT_RANGES, $this->acceptRanges, 1);
        }
        if (isset($this->contentLength)) {
            $serializer->serializeInteger(self::$SCHEMA_CONTENT_LENGTH, $this->contentLength, 2);
        }
        if (isset($this->eTag)) {
            $serializer->serializeString(self::$SCHEMA_E_TAG, $this->eTag, 3);
        }
        if (isset($this->multipartUploadStatus)) {
            $serializer->serializeString(self::$SCHEMA_MULTIPART_UPLOAD_STATUS, $this->multipartUploadStatus->value, 4);
        }
        if (isset($this->checksumCRC32)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_CRC32, $this->checksumCRC32, 5);
        }
        if (isset($this->checksumCRC32C)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_CRC32_C, $this->checksumCRC32C, 6);
        }
        if (isset($this->checksumCRC64NVME)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_CRC64_NVME, $this->checksumCRC64NVME, 7);
        }
        if (isset($this->checksumSHA1)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_SHA1, $this->checksumSHA1, 8);
        }
        if (isset($this->checksumSHA256)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_SHA256, $this->checksumSHA256, 9);
        }
        if (isset($this->checksumSHA512)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_SHA512, $this->checksumSHA512, 10);
        }
        if (isset($this->checksumMD5)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_MD5, $this->checksumMD5, 11);
        }
        if (isset($this->checksumXXHASH64)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_XXHASH64, $this->checksumXXHASH64, 12);
        }
        if (isset($this->checksumXXHASH3)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_XXHASH3, $this->checksumXXHASH3, 13);
        }
        if (isset($this->checksumXXHASH128)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_XXHASH128, $this->checksumXXHASH128, 14);
        }
        if (isset($this->versionId)) {
            $serializer->serializeString(self::$SCHEMA_VERSION_ID, $this->versionId, 15);
        }
        if (isset($this->contentRange)) {
            $serializer->serializeString(self::$SCHEMA_CONTENT_RANGE, $this->contentRange, 16);
        }
        if (isset($this->serverSideEncryption)) {
            $serializer->serializeString(self::$SCHEMA_SERVER_SIDE_ENCRYPTION, $this->serverSideEncryption->value, 17);
        }
        if (isset($this->sSEKMSKeyId)) {
            $serializer->serializeString(self::$SCHEMA_SSEKMS_KEY_ID, $this->sSEKMSKeyId, 18);
        }
        if (isset($this->bucketKeyEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_BUCKET_KEY_ENABLED, $this->bucketKeyEnabled, 19);
        }
        if (isset($this->storageClass)) {
            $serializer->serializeString(self::$SCHEMA_STORAGE_CLASS, $this->storageClass->value, 20);
        }
        if (isset($this->requestCharged)) {
            $serializer->serializeString(self::$SCHEMA_REQUEST_CHARGED, $this->requestCharged->value, 21);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->body,
            1 => $this->acceptRanges,
            2 => $this->contentLength,
            3 => $this->eTag,
            4 => $this->multipartUploadStatus,
            5 => $this->checksumCRC32,
            6 => $this->checksumCRC32C,
            7 => $this->checksumCRC64NVME,
            8 => $this->checksumSHA1,
            9 => $this->checksumSHA256,
            10 => $this->checksumSHA512,
            11 => $this->checksumMD5,
            12 => $this->checksumXXHASH64,
            13 => $this->checksumXXHASH3,
            14 => $this->checksumXXHASH128,
            15 => $this->versionId,
            16 => $this->contentRange,
            17 => $this->serverSideEncryption,
            18 => $this->sSEKMSKeyId,
            19 => $this->bucketKeyEnabled,
            20 => $this->storageClass,
            21 => $this->requestCharged,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->body,
            $this->acceptRanges,
            $this->contentLength,
            $this->eTag,
            $this->multipartUploadStatus,
            $this->checksumCRC32,
            $this->checksumCRC32C,
            $this->checksumCRC64NVME,
            $this->checksumSHA1,
            $this->checksumSHA256,
            $this->checksumSHA512,
            $this->checksumMD5,
            $this->checksumXXHASH64,
            $this->checksumXXHASH3,
            $this->checksumXXHASH128,
            $this->versionId,
            $this->contentRange,
            $this->serverSideEncryption,
            $this->sSEKMSKeyId,
            $this->bucketKeyEnabled,
            $this->storageClass,
            $this->requestCharged
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
