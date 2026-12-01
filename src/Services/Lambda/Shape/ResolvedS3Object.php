<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Details about the resolved Amazon S3 object that contains a function's deployment package.
 */
final class ResolvedS3Object implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ResolvedS3Object';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_S3_KEY;
    private static Schema $SCHEMA_S3_OBJECT_VERSION;

    /**
     * @param ?string $s3Bucket The Amazon S3 bucket that contains the deployment package.
     * @param ?string $s3Key The Amazon S3 key of the deployment package.
     * @param ?string $s3ObjectVersion The version of the deployment package object.
     */
    public function __construct(
        public readonly ?string $s3Bucket = null,
        public readonly ?string $s3Key = null,
        public readonly ?string $s3ObjectVersion = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::resolvedS3Object();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_S3_BUCKET = $m[0];
        self::$SCHEMA_S3_KEY = $m[1];
        self::$SCHEMA_S3_OBJECT_VERSION = $m[2];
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
            $this->s3ObjectVersion
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
