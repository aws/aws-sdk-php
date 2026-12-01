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
 * Information about the associated IAM roles.
 */
final class AssociatedRole implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssociatedRole';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATED_ROLE_ARN;
    private static Schema $SCHEMA_CERTIFICATE_S3_BUCKET_NAME;
    private static Schema $SCHEMA_CERTIFICATE_S3_OBJECT_KEY;
    private static Schema $SCHEMA_ENCRYPTION_KMS_KEY_ID;

    /**
     * @param ?string $associatedRoleArn The ARN of the associated IAM role.
     * @param ?string $certificateS3BucketName The name of the Amazon S3 bucket in which the Amazon S3 object is stored.
     * @param ?string $certificateS3ObjectKey The key of the Amazon S3 object where the certificate, certificate chain, and
     *        encrypted private key bundle are stored. The object key is formatted as follows: role_arn/certificate_arn.
     * @param ?string $encryptionKmsKeyId The ID of the KMS key used to encrypt the private key.
     */
    public function __construct(
        public readonly ?string $associatedRoleArn = null,
        public readonly ?string $certificateS3BucketName = null,
        public readonly ?string $certificateS3ObjectKey = null,
        public readonly ?string $encryptionKmsKeyId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associatedRole();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATED_ROLE_ARN = $m[0];
        self::$SCHEMA_CERTIFICATE_S3_BUCKET_NAME = $m[1];
        self::$SCHEMA_CERTIFICATE_S3_OBJECT_KEY = $m[2];
        self::$SCHEMA_ENCRYPTION_KMS_KEY_ID = $m[3];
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
        if (isset($this->associatedRoleArn)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATED_ROLE_ARN, $this->associatedRoleArn, 0);
        }
        if (isset($this->certificateS3BucketName)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_S3_BUCKET_NAME, $this->certificateS3BucketName, 1);
        }
        if (isset($this->certificateS3ObjectKey)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_S3_OBJECT_KEY, $this->certificateS3ObjectKey, 2);
        }
        if (isset($this->encryptionKmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_ENCRYPTION_KMS_KEY_ID, $this->encryptionKmsKeyId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associatedRoleArn,
            1 => $this->certificateS3BucketName,
            2 => $this->certificateS3ObjectKey,
            3 => $this->encryptionKmsKeyId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associatedRoleArn,
            $this->certificateS3BucketName,
            $this->certificateS3ObjectKey,
            $this->encryptionKmsKeyId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
