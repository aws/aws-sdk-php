<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Shape;

use Aws\Services\Sts\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A SPIFFE trust bundle and the trust domain that it belongs to.
 */
final class TrustBundleEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#TrustBundleEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRUST_DOMAIN;
    private static Schema $SCHEMA_BUNDLE;

    /**
     * @param ?string $trustDomain The SPIFFE trust domain that the trust bundle is for, for example example.org. The SPIFFE
     *        IDs of workloads in this trust domain begin with spiffe:// followed by the trust domain.
     * @param ?string $bundle The SPIFFE trust bundle for the trust domain, as a JSON document. The document is a JSON Web
     *        Key (JWK) Set, as defined in RFC 7517, with the following members: spiffe_refresh_hint – How often, in
     * seconds, to
     *        get the trust bundle again. keys – The public keys for the trust domain. A key with a use value of x509-svid
     *        verifies X509-SVIDs, and its x5c member contains the root certificate authority (CA) certificate. A key with a
     * use
     *        value of jwt-svid verifies JWT-SVIDs, and its kid member matches the kid header of the JWT-SVIDs that it
     * signs. For
     *        more information, see SPIFFE Trust Domain and Bundle.
     */
    public function __construct(
        public readonly ?string $trustDomain = null,
        public readonly ?string $bundle = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::trustBundleEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRUST_DOMAIN = $m[0];
        self::$SCHEMA_BUNDLE = $m[1];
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
        if (isset($this->trustDomain)) {
            $serializer->serializeString(self::$SCHEMA_TRUST_DOMAIN, $this->trustDomain, 0);
        }
        if (isset($this->bundle)) {
            $serializer->serializeString(self::$SCHEMA_BUNDLE, $this->bundle, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->trustDomain,
            1 => $this->bundle,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->trustDomain,
            $this->bundle
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
