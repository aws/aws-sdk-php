<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes the storage parameters for Amazon S3 and Amazon S3 buckets for an instance store-backed AMI.
 */
final class S3Storage implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#S3Storage';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AWS_ACCESS_KEY_ID;
    private static Schema $SCHEMA_BUCKET;
    private static Schema $SCHEMA_PREFIX;
    private static Schema $SCHEMA_UPLOAD_POLICY;
    private static Schema $SCHEMA_UPLOAD_POLICY_SIGNATURE;

    /**
     * @param ?string $aWSAccessKeyId The access key ID of the owner of the bucket. Before you specify a value for your
     *        access key ID, review and follow the guidance in Best Practices for Amazon Web Services accounts in the
     * Account
     *        ManagementReference Guide.
     * @param ?string $bucket The bucket in which to store the AMI. You can specify a bucket that you already own or a new
     *        bucket that Amazon EC2 creates on your behalf. If you specify a bucket that belongs to someone else, Amazon
     * EC2
     *        returns an error.
     * @param ?string $prefix The beginning of the file name of the AMI.
     * @param ?string $uploadPolicy An Amazon S3 upload policy that gives Amazon EC2 permission to upload items into Amazon
     *        S3 on your behalf.
     * @param ?string $uploadPolicySignature The signature of the JSON document.
     */
    public function __construct(
        public readonly ?string $aWSAccessKeyId = null,
        public readonly ?string $bucket = null,
        public readonly ?string $prefix = null,
        /** @sensitive */
        public readonly ?string $uploadPolicy = null,
        /** @sensitive */
        public readonly ?string $uploadPolicySignature = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::s3Storage();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AWS_ACCESS_KEY_ID = $m[0];
        self::$SCHEMA_BUCKET = $m[1];
        self::$SCHEMA_PREFIX = $m[2];
        self::$SCHEMA_UPLOAD_POLICY = $m[3];
        self::$SCHEMA_UPLOAD_POLICY_SIGNATURE = $m[4];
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
        if (isset($this->aWSAccessKeyId)) {
            $serializer->serializeString(self::$SCHEMA_AWS_ACCESS_KEY_ID, $this->aWSAccessKeyId, 0);
        }
        if (isset($this->bucket)) {
            $serializer->serializeString(self::$SCHEMA_BUCKET, $this->bucket, 1);
        }
        if (isset($this->prefix)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX, $this->prefix, 2);
        }
        if (isset($this->uploadPolicy)) {
            $serializer->serializeBlob(self::$SCHEMA_UPLOAD_POLICY, $this->uploadPolicy, 3);
        }
        if (isset($this->uploadPolicySignature)) {
            $serializer->serializeString(self::$SCHEMA_UPLOAD_POLICY_SIGNATURE, $this->uploadPolicySignature, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->aWSAccessKeyId,
            1 => $this->bucket,
            2 => $this->prefix,
            3 => $this->uploadPolicy,
            4 => $this->uploadPolicySignature,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->aWSAccessKeyId,
            $this->bucket,
            $this->prefix,
            $this->uploadPolicy,
            $this->uploadPolicySignature
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
