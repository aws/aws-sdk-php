<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\S3\Input;

use Aws\Services\S3\Schemas;
use Aws\Services\S3\Shape\ChecksumMode;
use Aws\Services\S3\Shape\RequestPayer;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetPartRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.s3#GetPartRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_BUCKET;
    private static Schema $SCHEMA_KEY;
    private static Schema $SCHEMA_UPLOAD_ID;
    private static Schema $SCHEMA_PART_NUMBER;
    private static Schema $SCHEMA_RANGE;
    private static Schema $SCHEMA_REQUEST_PAYER;
    private static Schema $SCHEMA_EXPECTED_BUCKET_OWNER;
    private static Schema $SCHEMA_CHECKSUM_MODE;

    public readonly ?RequestPayer $requestPayer;
    public readonly ?ChecksumMode $checksumMode;

    /**
     * @param ?string $bucket The name of the bucket containing the part to retrieve.
     * @param ?string $key Object key for which the multipart upload was initiated.
     * @param ?string $uploadId Upload ID identifying the multipart upload to retrieve the specified part from.
     * @param ?int $partNumber Part number of the part to retrieve. This is a positive integer between 1 and 10,000.
     * @param ?string $range Downloads the specified byte range of a part. For more information about the HTTP Range header,
     *        see https://www.rfc-editor.org/rfc/rfc9110.html#name-range. Amazon S3 doesn't support retrieving multiple
     * ranges of
     *        data per GetPart request.
     * @param ?string $expectedBucketOwner The account ID of the expected bucket owner. If the account ID that you provide
     *        does not match the actual owner of the bucket, the request fails with the HTTP status code 403 Forbidden
     * (access
     *        denied).
     * @param ?ChecksumMode $checksumMode To retrieve the checksum, this mode must be enabled.
     */
    public function __construct(
        public readonly ?string $bucket = null,
        public readonly ?string $key = null,
        public readonly ?string $uploadId = null,
        public readonly ?int $partNumber = null,
        public readonly ?string $range = null,
        RequestPayer|string|null $requestPayer = null,
        public readonly ?string $expectedBucketOwner = null,
        ChecksumMode|string|null $checksumMode = null
    ) {
        $this->requestPayer = $requestPayer === null || $requestPayer instanceof RequestPayer ? $requestPayer : RequestPayer::fromValue($requestPayer);
        $this->checksumMode = $checksumMode === null || $checksumMode instanceof ChecksumMode ? $checksumMode : ChecksumMode::fromValue($checksumMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getPartRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_BUCKET = $m[0];
        self::$SCHEMA_KEY = $m[1];
        self::$SCHEMA_UPLOAD_ID = $m[2];
        self::$SCHEMA_PART_NUMBER = $m[3];
        self::$SCHEMA_RANGE = $m[4];
        self::$SCHEMA_REQUEST_PAYER = $m[5];
        self::$SCHEMA_EXPECTED_BUCKET_OWNER = $m[6];
        self::$SCHEMA_CHECKSUM_MODE = $m[7];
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
        if (isset($this->bucket)) {
            $serializer->serializeString(self::$SCHEMA_BUCKET, $this->bucket, 0);
        }
        if (isset($this->key)) {
            $serializer->serializeString(self::$SCHEMA_KEY, $this->key, 1);
        }
        if (isset($this->uploadId)) {
            $serializer->serializeString(self::$SCHEMA_UPLOAD_ID, $this->uploadId, 2);
        }
        if (isset($this->partNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_PART_NUMBER, $this->partNumber, 3);
        }
        if (isset($this->range)) {
            $serializer->serializeString(self::$SCHEMA_RANGE, $this->range, 4);
        }
        if (isset($this->requestPayer)) {
            $serializer->serializeString(self::$SCHEMA_REQUEST_PAYER, $this->requestPayer->value, 5);
        }
        if (isset($this->expectedBucketOwner)) {
            $serializer->serializeString(self::$SCHEMA_EXPECTED_BUCKET_OWNER, $this->expectedBucketOwner, 6);
        }
        if (isset($this->checksumMode)) {
            $serializer->serializeString(self::$SCHEMA_CHECKSUM_MODE, $this->checksumMode->value, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->bucket,
            1 => $this->key,
            2 => $this->uploadId,
            3 => $this->partNumber,
            4 => $this->range,
            5 => $this->requestPayer,
            6 => $this->expectedBucketOwner,
            7 => $this->checksumMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->bucket,
            $this->key,
            $this->uploadId,
            $this->partNumber,
            $this->range,
            $this->requestPayer,
            $this->expectedBucketOwner,
            $this->checksumMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
