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
 * Setting controls how your function accesses data from an Amazon S3 file system.
 */
final class S3FilesConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#S3FilesConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DIRECT_S3_READ;

    public readonly ?DirectS3Read $directS3Read;

    /**
     * @param ?DirectS3Read $directS3Read Specifies if a function reads from the file system for the lowest latency, or
     *        through Amazon S3 Files feature "direct Amazon S3 bucket reads" for the highest throughput. Valid values: AUTO
     *        (default) – Direct reads are active for functions you configure with 512 MB or more of memory. ENABLED –
     * Enforces
     *        all reads are directly from the Amazon S3 bucket, regardless of available memory (less than 512 MB). DISABLED
     * –
     *        Routes all reads through the file system, regardless of memory configuration. To use direct reads, you must
     * grant the
     *        execution role the s3:GetObject and s3:GetObjectVersion permissions. If a direct read fails, Lambda
     * automatically
     *        falls back to reading through the file system.
     */
    public function __construct(
        DirectS3Read|string|null $directS3Read = null
    ) {
        $this->directS3Read = $directS3Read === null || $directS3Read instanceof DirectS3Read ? $directS3Read : DirectS3Read::fromValue($directS3Read);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::s3FilesConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DIRECT_S3_READ = $m[0];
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
        if (isset($this->directS3Read)) {
            $serializer->serializeString(self::$SCHEMA_DIRECT_S3_READ, $this->directS3Read->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->directS3Read,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->directS3Read
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
