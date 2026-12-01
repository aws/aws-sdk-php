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
 * Options for Amazon S3 as a logging destination.
 */
final class VerifiedAccessLogS3DestinationOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessLogS3DestinationOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_BUCKET_NAME;
    private static Schema $SCHEMA_PREFIX;
    private static Schema $SCHEMA_BUCKET_OWNER;

    /**
     * @param ?bool $enabled Indicates whether logging is enabled.
     * @param ?string $bucketName The bucket name.
     * @param ?string $prefix The bucket prefix.
     * @param ?string $bucketOwner The ID of the Amazon Web Services account that owns the Amazon S3 bucket.
     */
    public function __construct(
        public readonly ?bool $enabled = null,
        public readonly ?string $bucketName = null,
        public readonly ?string $prefix = null,
        public readonly ?string $bucketOwner = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessLogS3DestinationOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLED = $m[0];
        self::$SCHEMA_BUCKET_NAME = $m[1];
        self::$SCHEMA_PREFIX = $m[2];
        self::$SCHEMA_BUCKET_OWNER = $m[3];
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
        if (isset($this->enabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLED, $this->enabled, 0);
        }
        if (isset($this->bucketName)) {
            $serializer->serializeString(self::$SCHEMA_BUCKET_NAME, $this->bucketName, 1);
        }
        if (isset($this->prefix)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX, $this->prefix, 2);
        }
        if (isset($this->bucketOwner)) {
            $serializer->serializeString(self::$SCHEMA_BUCKET_OWNER, $this->bucketOwner, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enabled,
            1 => $this->bucketName,
            2 => $this->prefix,
            3 => $this->bucketOwner,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enabled,
            $this->bucketName,
            $this->prefix,
            $this->bucketOwner
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
