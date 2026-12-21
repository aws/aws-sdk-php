<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Contains the response to a successful GetCertificate request.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetCertificateResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetCertificateResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CERTIFICATE;
    private static Schema $SCHEMA_CERTIFICATE_CHAIN;
    private static Schema $SCHEMA_NOT_BEFORE;
    private static Schema $SCHEMA_NOT_AFTER;
    private static Schema $SCHEMA_SUBJECT;

    /**
     * @param ?string $certificate The issued X.509 certificate (X509-SVID), PEM-encoded. The certificate has an empty
     *        subject distinguished name (DN) and one URI subject alternative name (SAN) that contains the SPIFFE ID of the
     *        workload. You can use the certificate for both client and server authentication.
     * @param ?string $certificateChain The PEM-encoded certificate chain that links the certificate to the root certificate
     *        authority (CA), in the same format that Amazon Web Services Private CA returns. The chain can include the root
     * CA
     *        certificate. Don't use the chain as a source of trust anchors. To get the trust anchors for the provider, call
     *        GetTrustBundles.
     * @param ?float $notBefore The date and time, in UTC, when the certificate becomes valid. To allow for differences
     *        between clocks, Amazon Web Services STS sets this to five minutes before it issues the certificate.
     * @param ?float $notAfter The date and time, in UTC, when the certificate expires. This is MaxDurationSeconds after
     *        Amazon Web Services STS issued the certificate, or 12 hours if you didn't specify MaxDurationSeconds.
     * @param ?string $subject The SPIFFE ID of the workload, for example spiffe://example.org/payments/checkout. This is
     *        the same value as the URI subject alternative name (SAN) of the certificate, and comes from the calling
     * session.
     */
    public function __construct(
        public readonly ?string $certificate = null,
        public readonly ?string $certificateChain = null,
        public readonly ?float $notBefore = null,
        public readonly ?float $notAfter = null,
        public readonly ?string $subject = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCertificateResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CERTIFICATE = $m[0];
        self::$SCHEMA_CERTIFICATE_CHAIN = $m[1];
        self::$SCHEMA_NOT_BEFORE = $m[2];
        self::$SCHEMA_NOT_AFTER = $m[3];
        self::$SCHEMA_SUBJECT = $m[4];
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
        if (isset($this->certificate)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE, $this->certificate, 0);
        }
        if (isset($this->certificateChain)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_CHAIN, $this->certificateChain, 1);
        }
        if (isset($this->notBefore)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NOT_BEFORE, $this->notBefore, 2);
        }
        if (isset($this->notAfter)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NOT_AFTER, $this->notAfter, 3);
        }
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->certificate,
            1 => $this->certificateChain,
            2 => $this->notBefore,
            3 => $this->notAfter,
            4 => $this->subject,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->certificate,
            $this->certificateChain,
            $this->notBefore,
            $this->notAfter,
            $this->subject
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
