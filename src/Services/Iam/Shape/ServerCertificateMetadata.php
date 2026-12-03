<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Shape;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains information about a server certificate without its certificate body, certificate chain, and private key.
 * This data type is used as a response element in the UploadServerCertificate and ListServerCertificates operations.
 */
final class ServerCertificateMetadata implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#ServerCertificateMetadata';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PATH;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_NAME;
    private static Schema $SCHEMA_SERVER_CERTIFICATE_ID;
    private static Schema $SCHEMA_ARN;
    private static Schema $SCHEMA_UPLOAD_DATE;
    private static Schema $SCHEMA_EXPIRATION;

    /**
     * @param ?string $path The path to the server certificate. For more information about paths, see IAM identifiers in the
     *        IAM User Guide.
     * @param ?string $serverCertificateName The name that identifies the server certificate.
     * @param ?string $serverCertificateId The stable and unique string identifying the server certificate. For more
     *        information about IDs, see IAM identifiers in the IAM User Guide.
     * @param ?string $arn The Amazon Resource Name (ARN) specifying the server certificate. For more information about ARNs
     *        and how to use them in policies, see IAM identifiers in the IAM User Guide.
     * @param ?float $uploadDate The date when the server certificate was uploaded.
     * @param ?float $expiration The date on which the certificate is set to expire.
     */
    public function __construct(
        public readonly ?string $path = null,
        public readonly ?string $serverCertificateName = null,
        public readonly ?string $serverCertificateId = null,
        public readonly ?string $arn = null,
        public readonly ?float $uploadDate = null,
        public readonly ?float $expiration = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::serverCertificateMetadata();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PATH = $m[0];
        self::$SCHEMA_SERVER_CERTIFICATE_NAME = $m[1];
        self::$SCHEMA_SERVER_CERTIFICATE_ID = $m[2];
        self::$SCHEMA_ARN = $m[3];
        self::$SCHEMA_UPLOAD_DATE = $m[4];
        self::$SCHEMA_EXPIRATION = $m[5];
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
        if (isset($this->path)) {
            $serializer->serializeString(self::$SCHEMA_PATH, $this->path, 0);
        }
        if (isset($this->serverCertificateName)) {
            $serializer->serializeString(self::$SCHEMA_SERVER_CERTIFICATE_NAME, $this->serverCertificateName, 1);
        }
        if (isset($this->serverCertificateId)) {
            $serializer->serializeString(self::$SCHEMA_SERVER_CERTIFICATE_ID, $this->serverCertificateId, 2);
        }
        if (isset($this->arn)) {
            $serializer->serializeString(self::$SCHEMA_ARN, $this->arn, 3);
        }
        if (isset($this->uploadDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPLOAD_DATE, $this->uploadDate, 4);
        }
        if (isset($this->expiration)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION, $this->expiration, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->path,
            1 => $this->serverCertificateName,
            2 => $this->serverCertificateId,
            3 => $this->arn,
            4 => $this->uploadDate,
            5 => $this->expiration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->path,
            $this->serverCertificateName,
            $this->serverCertificateId,
            $this->arn,
            $this->uploadDate,
            $this->expiration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
