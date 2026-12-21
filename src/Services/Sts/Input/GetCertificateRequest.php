<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Input;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class GetCertificateRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetCertificateRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CERTIFICATE_SIGNING_REQUEST;
    private static Schema $SCHEMA_MAX_DURATION_SECONDS;

    /**
     * @param ?string $certificateSigningRequest A PEM-encoded PKCS #10 certificate signing request (CSR) that contains the
     *        public key for the certificate. The CSR must be signed with the matching private key. Amazon Web Services STS
     * uses
     *        only the public key from the CSR. Amazon Web Services STS ignores the subject, subject alternative names
     * (SANs), and
     *        requested extensions in the CSR. The signing algorithm of the certificate is set by the signer of the workload
     *        identity provider, not by the CSR. The CSR can be up to 32,768 characters long. If the CSR is blank, can't be
     * parsed,
     *        has a signature that doesn't verify, or uses a key type or key size that the signer doesn't support, the
     * request
     *        fails with MalformedCertificateSigningRequestException.
     * @param ?int $maxDurationSeconds The time, in seconds, that the certificate is valid. The value can range from 3,600
     *        seconds (1 hour) to 43,200 seconds (12 hours). If you don't specify a value, the certificate is valid for
     * 43,200
     *        seconds (12 hours). The expiration of the calling session doesn't limit this value. The certificate can remain
     * valid
     *        after the session that requested it expires. This differs from GetWebIdentityToken, which rejects a token
     * duration
     *        that ends after the calling session expires.
     */
    public function __construct(
        public readonly ?string $certificateSigningRequest = null,
        public readonly ?int $maxDurationSeconds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getCertificateRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CERTIFICATE_SIGNING_REQUEST = $m[0];
        self::$SCHEMA_MAX_DURATION_SECONDS = $m[1];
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
        if (isset($this->certificateSigningRequest)) {
            $serializer->serializeString(self::$SCHEMA_CERTIFICATE_SIGNING_REQUEST, $this->certificateSigningRequest, 0);
        }
        if (isset($this->maxDurationSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_DURATION_SECONDS, $this->maxDurationSeconds, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->certificateSigningRequest,
            1 => $this->maxDurationSeconds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->certificateSigningRequest,
            $this->maxDurationSeconds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
