<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\S3\Shape;

use Aws\Services\S3\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The configuration that specifies the default storage class of the general purpose bucket. Amazon S3 applies the
 * default storage class to new objects that you write to the bucket without the x-amz-storage-class request header. For
 * more information, see Setting the default storage class for a bucket in the Amazon S3 User Guide.
 */
final class DefaultStorageClassConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.s3#DefaultStorageClassConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEFAULT_STORAGE_CLASS;

    public readonly ?BucketDefaultStorageClass $defaultStorageClass;

    /**
     * @param ?BucketDefaultStorageClass $defaultStorageClass The default storage class of the general purpose bucket. Valid
     *        values are STANDARD and INTELLIGENT_TIERING.
     */
    public function __construct(
        BucketDefaultStorageClass|string|null $defaultStorageClass = null
    ) {
        $this->defaultStorageClass = $defaultStorageClass === null || $defaultStorageClass instanceof BucketDefaultStorageClass ? $defaultStorageClass : BucketDefaultStorageClass::fromValue($defaultStorageClass);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::defaultStorageClassConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEFAULT_STORAGE_CLASS = $m[0];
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
        if (isset($this->defaultStorageClass)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_STORAGE_CLASS, $this->defaultStorageClass->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->defaultStorageClass,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->defaultStorageClass
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
