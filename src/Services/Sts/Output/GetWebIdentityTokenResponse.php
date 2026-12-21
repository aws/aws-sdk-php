<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Output;

use Aws\Services\Sts\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetWebIdentityTokenResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sts#GetWebIdentityTokenResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_WEB_IDENTITY_TOKEN;
    private static Schema $SCHEMA_EXPIRATION;

    /**
     * @param ?string $webIdentityToken A signed JSON Web Token (JWT) that represents the caller's Amazon Web Services
     *        identity or, if you set SubjectMode to OriginIdentity, the human user or workload on whose behalf the calling
     * session
     *        acts. The token contains standard JWT claims such as subject, audience, expiration time, and additional
     * identity
     *        attributes added by STS as custom claims. These can include the principal_id claim, which contains the ARN of
     * the
     *        principal that requested the token, whichever subject mode you use. You can also add your own custom claims to
     * the
     *        token by passing tags as request parameters to the GetWebIdentityToken API. The token is signed using the
     * specified
     *        signing algorithm and can be verified using the verification keys available at the issuer's JWKS endpoint. If
     * you set
     *        TokenType to JWT_SVID, the token is a SPIFFE JWT-SVID instead. A JWT-SVID contains only the sub (the SPIFFE ID
     * of the
     *        workload), aud, iss, iat, exp, and jti claims. You can verify it through OIDC discovery from its iss claim, or
     * with
     *        the trust bundle that GetTrustBundles returns.
     * @param ?float $expiration The date and time when the web identity token expires, in UTC. The expiration is determined
     *        by adding the DurationSeconds value to the time the token was issued. After this time, the token should no
     * longer be
     *        considered valid.
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $webIdentityToken = null,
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
        $s = Schemas::getWebIdentityTokenResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_WEB_IDENTITY_TOKEN = $m[0];
        self::$SCHEMA_EXPIRATION = $m[1];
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
        if (isset($this->webIdentityToken)) {
            $serializer->serializeString(self::$SCHEMA_WEB_IDENTITY_TOKEN, $this->webIdentityToken, 0);
        }
        if (isset($this->expiration)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION, $this->expiration, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->webIdentityToken,
            1 => $this->expiration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->webIdentityToken,
            $this->expiration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
