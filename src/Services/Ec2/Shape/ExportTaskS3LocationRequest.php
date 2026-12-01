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
 * Describes the destination for an export image task.
 */
final class ExportTaskS3LocationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ExportTaskS3LocationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_S3_BUCKET;
    private static Schema $SCHEMA_S3_PREFIX;

    /**
     * @param ?string $s3Bucket The destination Amazon S3 bucket.
     * @param ?string $s3Prefix The prefix (logical hierarchy) in the bucket.
     */
    public function __construct(
        public readonly ?string $s3Bucket = null,
        public readonly ?string $s3Prefix = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::exportTaskS3LocationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_S3_BUCKET = $m[0];
        self::$SCHEMA_S3_PREFIX = $m[1];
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
        if (isset($this->s3Prefix)) {
            $serializer->serializeString(self::$SCHEMA_S3_PREFIX, $this->s3Prefix, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->s3Bucket,
            1 => $this->s3Prefix,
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
            $this->s3Prefix
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
