<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A request to associate an S/MIME certificate with an email identity.
 */
final class AssociateEmailIdentityCertificateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#AssociateEmailIdentityCertificateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EMAIL_IDENTITY;
    private static Schema $SCHEMA_CERTIFICATE_ARN;
    private static Schema $SCHEMA_FROM_ADDRESS;

    /**
     * @param ?string $emailIdentity The email identity, either an email address or a domain, to associate the certificate
     *        with.
     * @param ?string $certificateArn The Amazon Resource Name (ARN) of the Certificate Manager (ACM) certificate to
     *        associate with the email identity.
     * @param ?string $fromAddress The email address that the certificate applies to. This value is required when the email
     *        identity is a domain, and the address must belong to that domain or one of its subdomains. When the email
     * identity is
     *        an email address, this value is optional. If you specify it, it must exactly match the email identity.
     */
    public function __construct(
        public readonly ?string $emailIdentity = null,
        public readonly ?string $certificateArn = null,
        public readonly ?string $fromAddress = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::associateEmailIdentityCertificateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EMAIL_IDENTITY = $m[0];
        self::$SCHEMA_CERTIFICATE_ARN = $m[1];
        self::$SCHEMA_FROM_ADDRESS = $m[2];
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
        if (isset($this->emailIdentity)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_IDENTITY, $this->emailIdentity, 0);
        }
        if (isset($this->certificateArn)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_ARN, $this->certificateArn, 1);
        }
        if (isset($this->fromAddress)) {
            $serializer->serializeString(self::$SCHEMA_FROM_ADDRESS, $this->fromAddress, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->emailIdentity,
            1 => $this->certificateArn,
            2 => $this->fromAddress,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->emailIdentity,
            $this->certificateArn,
            $this->fromAddress
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
