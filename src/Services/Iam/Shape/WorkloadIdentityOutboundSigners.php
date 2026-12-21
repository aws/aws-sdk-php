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
 * Contains a workload identity provider's outbound signing material. An outbound signer is the signing authority a
 * provider uses to issue credentials of one format. This data type is used as a response element in the
 * CreateWorkloadIdentityProvider and GetWorkloadIdentityProvider operations. None of the outbound signer operations
 * returns it. The two format members are named X509 and Jwt, after the credential the signers under them issue, and
 * they are spelled the way the SignerType enumeration spells them. A format with no signer reports an empty list, a
 * format in the middle of a rotation reports both entries, and retired entries are omitted. There is one OidcIssuerUri
 * and one BundleEndpointUrl per provider, covering every signer reported here.
 */
final class WorkloadIdentityOutboundSigners implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#WorkloadIdentityOutboundSigners';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_X509;
    private static Schema $SCHEMA_JWT;
    private static Schema $SCHEMA_OIDC_ISSUER_URI;
    private static Schema $SCHEMA_BUNDLE_ENDPOINT_URL;

    /**
     * @param list<\Aws\Services\Iam\Shape\WorkloadIdentityX509OutboundSignerDetail>|null $x509
     * @param list<\Aws\Services\Iam\Shape\WorkloadIdentityJwtOutboundSignerDetail>|null $jwt
     * @param ?string $oidcIssuerUri The issuer URI of the provider. It matches the iss claim of the JWT SPIFFE Verifiable
     *        Identity Document (SVID) credentials that the provider issues, and it is the OpenID Connect (OIDC) discovery
     * root for
     *        the provider's JSON Web Key Set (JWKS).
     * @param ?string $bundleEndpointUrl The SPIFFE trust bundle endpoint for the provider's trust domain.
     */
    public function __construct(
        public readonly ?array $x509 = null,
        public readonly ?array $jwt = null,
        public readonly ?string $oidcIssuerUri = null,
        public readonly ?string $bundleEndpointUrl = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::workloadIdentityOutboundSigners();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_X509 = $m[0];
        self::$SCHEMA_JWT = $m[1];
        self::$SCHEMA_OIDC_ISSUER_URI = $m[2];
        self::$SCHEMA_BUNDLE_ENDPOINT_URL = $m[3];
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
        if (isset($this->x509)) {
            $serializer->serializeList(self::$SCHEMA_X509, $this->x509, 0);
        }
        if (isset($this->jwt)) {
            $serializer->serializeList(self::$SCHEMA_JWT, $this->jwt, 1);
        }
        if (isset($this->oidcIssuerUri)) {
            $serializer->serializeString(self::$SCHEMA_OIDC_ISSUER_URI, $this->oidcIssuerUri, 2);
        }
        if (isset($this->bundleEndpointUrl)) {
            $serializer->serializeString(self::$SCHEMA_BUNDLE_ENDPOINT_URL, $this->bundleEndpointUrl, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->x509,
            1 => $this->jwt,
            2 => $this->oidcIssuerUri,
            3 => $this->bundleEndpointUrl,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->x509,
            $this->jwt,
            $this->oidcIssuerUri,
            $this->bundleEndpointUrl
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
