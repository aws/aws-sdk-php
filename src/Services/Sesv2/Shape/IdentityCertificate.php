<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * An object that contains information about an S/MIME certificate that's associated with an email identity.
 */
final class IdentityCertificate implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#IdentityCertificate';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FROM_ADDRESS;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_CERTIFICATE_ARN;
    private static Schema $SCHEMA_CERTIFICATE_EXPIRY_TIME;

    public readonly ?IdentityCertificateStatus $status;

    /**
     * @param ?string $fromAddress The email address that the certificate applies to.
     * @param ?IdentityCertificateStatus $status The status of the certificate association. A status of ACTIVE indicates
     *        that the certificate is ready to use for signing.
     * @param ?string $certificateArn The Amazon Resource Name (ARN) of the Certificate Manager (ACM) certificate that's
     *        associated with the email identity.
     * @param ?float $certificateExpiryTime The timestamp after which the certificate is no longer valid.
     */
    public function __construct(
        public readonly ?string $fromAddress = null,
        IdentityCertificateStatus|string|null $status = null,
        public readonly ?string $certificateArn = null,
        public readonly ?float $certificateExpiryTime = null
    ) {
        $this->status = $status === null || $status instanceof IdentityCertificateStatus ? $status : IdentityCertificateStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::identityCertificate();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FROM_ADDRESS = $m[0];
        self::$SCHEMA_STATUS = $m[1];
        self::$SCHEMA_CERTIFICATE_ARN = $m[2];
        self::$SCHEMA_CERTIFICATE_EXPIRY_TIME = $m[3];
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
        if (isset($this->fromAddress)) {
            $serializer->serializeString(self::$SCHEMA_FROM_ADDRESS, $this->fromAddress, 0);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 1);
        }
        if (isset($this->certificateArn)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_ARN, $this->certificateArn, 2);
        }
        if (isset($this->certificateExpiryTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CERTIFICATE_EXPIRY_TIME, $this->certificateExpiryTime, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->fromAddress,
            1 => $this->status,
            2 => $this->certificateArn,
            3 => $this->certificateExpiryTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->fromAddress,
            $this->status,
            $this->certificateArn,
            $this->certificateExpiryTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
