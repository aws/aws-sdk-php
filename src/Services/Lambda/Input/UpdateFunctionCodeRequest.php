<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\FunctionVersionLatestPublished;
use Aws\Services\Lambda\Shape\S3ObjectStorageMode;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class UpdateFunctionCodeRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#UpdateFunctionCodeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_ZIP_FILE;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_S3_KEY;
    private static Schema $SCHEMA_S3_OBJECT_VERSION;
    private static Schema $SCHEMA_S3_OBJECT_STORAGE_MODE;
    private static Schema $SCHEMA_IMAGE_URI;
    private static Schema $SCHEMA_ARCHITECTURES;
    private static Schema $SCHEMA_PUBLISH;
    private static Schema $SCHEMA_PUBLISH_TO;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_REVISION_ID;
    private static Schema $SCHEMA_SOURCE_KMS_KEY_ARN;

    public readonly ?S3ObjectStorageMode $s3ObjectStorageMode;
    public readonly ?FunctionVersionLatestPublished $publishTo;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name – my-function.
     *        Function ARN – arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN –
     *        123456789012:function:my-function. The length constraint applies only to the full ARN. If you specify only the
     *        function name, it is limited to 64 characters in length.
     * @param ?string $zipFile The base64-encoded contents of the deployment package. Amazon Web Services SDK and CLI
     *        clients handle the encoding for you. Use only with a function defined with a .zip file archive deployment
     * package.
     * @param ?string $s3Bucket An Amazon S3 bucket in the same Amazon Web Services Region as your function. The bucket can
     *        be in a different Amazon Web Services account. Use only with a function defined with a .zip file archive
     * deployment
     *        package.
     * @param ?string $s3Key The Amazon S3 key of the deployment package. Use only with a function defined with a .zip file
     *        archive deployment package.
     * @param ?string $s3ObjectVersion For versioned objects, the version of the deployment package object to use.
     * @param ?S3ObjectStorageMode $s3ObjectStorageMode Specifies how the deployment package is stored. Valid values: COPY
     *        (default) – Uploads a copy of your deployment package to Lambda. REFERENCE – Lambda references the
     * deployment
     *        package from the specified Amazon S3 bucket.
     * @param ?string $imageUri URI of a container image in the Amazon ECR registry. Do not use for a function defined with
     *        a .zip file archive.
     * @param list<\Aws\Services\Lambda\Shape\Architecture>|null $architectures
     * @param ?bool $publish Set to true to publish a new version of the function after updating the code. This has the same
     *        effect as calling PublishVersion separately.
     * @param ?FunctionVersionLatestPublished $publishTo Specifies where to publish the function version or configuration.
     * @param ?bool $dryRun Set to true to validate the request parameters and access permissions without modifying the
     *        function code.
     * @param ?string $revisionId Update the function only if the revision ID matches the ID that's specified. Use this
     *        option to avoid modifying a function that has changed since you last read it.
     * @param ?string $sourceKMSKeyArn The ARN of the Key Management Service (KMS) customer managed key that's used to
     *        encrypt your function's .zip deployment package. If you don't provide a customer managed key, Lambda uses an
     * Amazon
     *        Web Services managed key.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        /** @sensitive */
        public readonly ?string $zipFile = null,
        public readonly ?string $s3Bucket = null,
        public readonly ?string $s3Key = null,
        public readonly ?string $s3ObjectVersion = null,
        S3ObjectStorageMode|string|null $s3ObjectStorageMode = null,
        public readonly ?string $imageUri = null,
        public readonly ?array $architectures = null,
        public readonly ?bool $publish = null,
        FunctionVersionLatestPublished|string|null $publishTo = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $revisionId = null,
        public readonly ?string $sourceKMSKeyArn = null
    ) {
        $this->s3ObjectStorageMode = $s3ObjectStorageMode === null || $s3ObjectStorageMode instanceof S3ObjectStorageMode ? $s3ObjectStorageMode : S3ObjectStorageMode::fromValue($s3ObjectStorageMode);
        $this->publishTo = $publishTo === null || $publishTo instanceof FunctionVersionLatestPublished ? $publishTo : FunctionVersionLatestPublished::fromValue($publishTo);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateFunctionCodeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_ZIP_FILE = $m[1];
        self::$SCHEMA_S3_BUCKET = $m[2];
        self::$SCHEMA_S3_KEY = $m[3];
        self::$SCHEMA_S3_OBJECT_VERSION = $m[4];
        self::$SCHEMA_S3_OBJECT_STORAGE_MODE = $m[5];
        self::$SCHEMA_IMAGE_URI = $m[6];
        self::$SCHEMA_ARCHITECTURES = $m[7];
        self::$SCHEMA_PUBLISH = $m[8];
        self::$SCHEMA_PUBLISH_TO = $m[9];
        self::$SCHEMA_DRY_RUN = $m[10];
        self::$SCHEMA_REVISION_ID = $m[11];
        self::$SCHEMA_SOURCE_KMS_KEY_ARN = $m[12];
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
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 0);
        }
        if (isset($this->zipFile)) {
            $serializer->serializeBlob(self::$SCHEMA_ZIP_FILE, $this->zipFile, 1);
        }
        if (isset($this->s3Bucket)) {
            $serializer->serializeString(self::$SCHEMA_S3_BUCKET, $this->s3Bucket, 2);
        }
        if (isset($this->s3Key)) {
            $serializer->serializeString(self::$SCHEMA_S3_KEY, $this->s3Key, 3);
        }
        if (isset($this->s3ObjectVersion)) {
            $serializer->serializeString(self::$SCHEMA_S3_OBJECT_VERSION, $this->s3ObjectVersion, 4);
        }
        if (isset($this->s3ObjectStorageMode)) {
            $serializer->serializeString(self::$SCHEMA_S3_OBJECT_STORAGE_MODE, $this->s3ObjectStorageMode->value, 5);
        }
        if (isset($this->imageUri)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_URI, $this->imageUri, 6);
        }
        if (isset($this->architectures)) {
            $serializer->serializeList(self::$SCHEMA_ARCHITECTURES, $this->architectures, 7);
        }
        if (isset($this->publish)) {
            $serializer->serializeBoolean(self::$SCHEMA_PUBLISH, $this->publish, 8);
        }
        if (isset($this->publishTo)) {
            $serializer->serializeString(self::$SCHEMA_PUBLISH_TO, $this->publishTo->value, 9);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 10);
        }
        if (isset($this->revisionId)) {
            $serializer->serializeString(self::$SCHEMA_REVISION_ID, $this->revisionId, 11);
        }
        if (isset($this->sourceKMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_KMS_KEY_ARN, $this->sourceKMSKeyArn, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->zipFile,
            2 => $this->s3Bucket,
            3 => $this->s3Key,
            4 => $this->s3ObjectVersion,
            5 => $this->s3ObjectStorageMode,
            6 => $this->imageUri,
            7 => $this->architectures,
            8 => $this->publish,
            9 => $this->publishTo,
            10 => $this->dryRun,
            11 => $this->revisionId,
            12 => $this->sourceKMSKeyArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionName,
            $this->zipFile,
            $this->s3Bucket,
            $this->s3Key,
            $this->s3ObjectVersion,
            $this->s3ObjectStorageMode,
            $this->imageUri,
            $this->architectures,
            $this->publish,
            $this->publishTo,
            $this->dryRun,
            $this->revisionId,
            $this->sourceKMSKeyArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
