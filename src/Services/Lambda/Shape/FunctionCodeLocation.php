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
 * Details about a function's deployment package.
 */
final class FunctionCodeLocation implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#FunctionCodeLocation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPOSITORY_TYPE;
    private static Schema $SCHEMA_LOCATION;
    private static Schema $SCHEMA_IMAGE_URI;
    private static Schema $SCHEMA_RESOLVED_IMAGE_URI;
    private static Schema $SCHEMA_RESOLVED_S3_OBJECT;
    private static Schema $SCHEMA_SOURCE_KMS_KEY_ARN;
    private static Schema $SCHEMA_ERROR;

    /**
     * @param ?string $repositoryType The service that's hosting the file.
     * @param ?string $location A presigned URL that you can use to download the deployment package.
     * @param ?string $imageUri URI of a container image in the Amazon ECR registry.
     * @param ?string $resolvedImageUri The resolved URI for the image.
     * @param ?ResolvedS3Object $resolvedS3Object The resolved Amazon S3 object that contains the deployment package.
     * @param ?string $sourceKMSKeyArn The ARN of the Key Management Service (KMS) customer managed key that's used to
     *        encrypt your function's .zip deployment package. If you don't provide a customer managed key, Lambda uses an
     * Amazon
     *        Web Services owned key.
     * @param ?FunctionCodeLocationError $error An object that contains details about an error related to function
     *        deployment package retrieval.
     */
    public function __construct(
        public readonly ?string $repositoryType = null,
        public readonly ?string $location = null,
        public readonly ?string $imageUri = null,
        public readonly ?string $resolvedImageUri = null,
        public readonly ?ResolvedS3Object $resolvedS3Object = null,
        public readonly ?string $sourceKMSKeyArn = null,
        public readonly ?FunctionCodeLocationError $error = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::functionCodeLocation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPOSITORY_TYPE = $m[0];
        self::$SCHEMA_LOCATION = $m[1];
        self::$SCHEMA_IMAGE_URI = $m[2];
        self::$SCHEMA_RESOLVED_IMAGE_URI = $m[3];
        self::$SCHEMA_RESOLVED_S3_OBJECT = $m[4];
        self::$SCHEMA_SOURCE_KMS_KEY_ARN = $m[5];
        self::$SCHEMA_ERROR = $m[6];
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
        if (isset($this->repositoryType)) {
            $serializer->serializeString(self::$SCHEMA_REPOSITORY_TYPE, $this->repositoryType, 0);
        }
        if (isset($this->location)) {
            $serializer->serializeString(self::$SCHEMA_LOCATION, $this->location, 1);
        }
        if (isset($this->imageUri)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_URI, $this->imageUri, 2);
        }
        if (isset($this->resolvedImageUri)) {
            $serializer->serializeString(self::$SCHEMA_RESOLVED_IMAGE_URI, $this->resolvedImageUri, 3);
        }
        if (isset($this->resolvedS3Object)) {
            $serializer->serializeStruct(self::$SCHEMA_RESOLVED_S3_OBJECT, $this->resolvedS3Object, 4);
        }
        if (isset($this->sourceKMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_KMS_KEY_ARN, $this->sourceKMSKeyArn, 5);
        }
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->repositoryType,
            1 => $this->location,
            2 => $this->imageUri,
            3 => $this->resolvedImageUri,
            4 => $this->resolvedS3Object,
            5 => $this->sourceKMSKeyArn,
            6 => $this->error,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->repositoryType,
            $this->location,
            $this->imageUri,
            $this->resolvedImageUri,
            $this->resolvedS3Object,
            $this->sourceKMSKeyArn,
            $this->error
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
