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
 * Contains information about an X.509 signing certificate. This data type is used as a response element in the
 * UploadSigningCertificate and ListSigningCertificates operations.
 */
final class SigningCertificate implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#SigningCertificate';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USER_NAME;
    private static Schema $SCHEMA_CERTIFICATE_ID;
    private static Schema $SCHEMA_CERTIFICATE_BODY;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_UPLOAD_DATE;

    public readonly ?statusType $status;

    /**
     * @param ?string $userName The name of the user the signing certificate is associated with.
     * @param ?string $certificateId The ID for the signing certificate.
     * @param ?string $certificateBody The contents of the signing certificate.
     * @param ?statusType $status The status of the signing certificate. Active means that the key is valid for API calls,
     *        while Inactive means it is not.
     * @param ?float $uploadDate The date when the signing certificate was uploaded.
     */
    public function __construct(
        public readonly ?string $userName = null,
        public readonly ?string $certificateId = null,
        public readonly ?string $certificateBody = null,
        statusType|string|null $status = null,
        public readonly ?float $uploadDate = null
    ) {
        $this->status = $status === null || $status instanceof statusType ? $status : statusType::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::signingCertificate();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USER_NAME = $m[0];
        self::$SCHEMA_CERTIFICATE_ID = $m[1];
        self::$SCHEMA_CERTIFICATE_BODY = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_UPLOAD_DATE = $m[4];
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
        if (isset($this->userName)) {
            $serializer->serializeString(self::$SCHEMA_USER_NAME, $this->userName, 0);
        }
        if (isset($this->certificateId)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_ID, $this->certificateId, 1);
        }
        if (isset($this->certificateBody)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_BODY, $this->certificateBody, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->uploadDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPLOAD_DATE, $this->uploadDate, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->userName,
            1 => $this->certificateId,
            2 => $this->certificateBody,
            3 => $this->status,
            4 => $this->uploadDate,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->userName,
            $this->certificateId,
            $this->certificateBody,
            $this->status,
            $this->uploadDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
