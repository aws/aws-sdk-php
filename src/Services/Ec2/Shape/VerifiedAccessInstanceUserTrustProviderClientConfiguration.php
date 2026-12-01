<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes the trust provider.
 */
final class VerifiedAccessInstanceUserTrustProviderClientConfiguration implements
    SerializableStructInterface,
    JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VerifiedAccessInstanceUserTrustProviderClientConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_SCOPES;
    private static Schema $SCHEMA_ISSUER;
    private static Schema $SCHEMA_AUTHORIZATION_ENDPOINT;
    private static Schema $SCHEMA_PUBLIC_SIGNING_KEY_ENDPOINT;
    private static Schema $SCHEMA_TOKEN_ENDPOINT;
    private static Schema $SCHEMA_USER_INFO_ENDPOINT;
    private static Schema $SCHEMA_CLIENT_ID;
    private static Schema $SCHEMA_CLIENT_SECRET;
    private static Schema $SCHEMA_PKCE_ENABLED;

    public readonly ?UserTrustProviderType $type;

    /**
     * @param ?UserTrustProviderType $type The trust provider type.
     * @param ?string $scopes The set of user claims to be requested from the IdP.
     * @param ?string $issuer The OIDC issuer identifier of the IdP.
     * @param ?string $authorizationEndpoint The authorization endpoint of the IdP.
     * @param ?string $publicSigningKeyEndpoint The public signing key endpoint.
     * @param ?string $tokenEndpoint The token endpoint of the IdP.
     * @param ?string $userInfoEndpoint The user info endpoint of the IdP.
     * @param ?string $clientId The OAuth 2.0 client identifier.
     * @param ?string $clientSecret The OAuth 2.0 client secret.
     * @param ?bool $pkceEnabled Indicates whether Proof of Key Code Exchange (PKCE) is enabled.
     */
    public function __construct(
        UserTrustProviderType|string|null $type = null,
        public readonly ?string $scopes = null,
        public readonly ?string $issuer = null,
        public readonly ?string $authorizationEndpoint = null,
        public readonly ?string $publicSigningKeyEndpoint = null,
        public readonly ?string $tokenEndpoint = null,
        public readonly ?string $userInfoEndpoint = null,
        public readonly ?string $clientId = null,
        /** @sensitive */
        public readonly ?string $clientSecret = null,
        public readonly ?bool $pkceEnabled = null
    ) {
        $this->type = $type === null || $type instanceof UserTrustProviderType ? $type : UserTrustProviderType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::verifiedAccessInstanceUserTrustProviderClientConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TYPE = $m[0];
        self::$SCHEMA_SCOPES = $m[1];
        self::$SCHEMA_ISSUER = $m[2];
        self::$SCHEMA_AUTHORIZATION_ENDPOINT = $m[3];
        self::$SCHEMA_PUBLIC_SIGNING_KEY_ENDPOINT = $m[4];
        self::$SCHEMA_TOKEN_ENDPOINT = $m[5];
        self::$SCHEMA_USER_INFO_ENDPOINT = $m[6];
        self::$SCHEMA_CLIENT_ID = $m[7];
        self::$SCHEMA_CLIENT_SECRET = $m[8];
        self::$SCHEMA_PKCE_ENABLED = $m[9];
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
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 0);
        }
        if (isset($this->scopes)) {
            $serializer->serializeString(self::$SCHEMA_SCOPES, $this->scopes, 1);
        }
        if (isset($this->issuer)) {
            $serializer->serializeString(self::$SCHEMA_ISSUER, $this->issuer, 2);
        }
        if (isset($this->authorizationEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_AUTHORIZATION_ENDPOINT, $this->authorizationEndpoint, 3);
        }
        if (isset($this->publicSigningKeyEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_SIGNING_KEY_ENDPOINT, $this->publicSigningKeyEndpoint, 4);
        }
        if (isset($this->tokenEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN_ENDPOINT, $this->tokenEndpoint, 5);
        }
        if (isset($this->userInfoEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_USER_INFO_ENDPOINT, $this->userInfoEndpoint, 6);
        }
        if (isset($this->clientId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_ID, $this->clientId, 7);
        }
        if (isset($this->clientSecret)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_SECRET, $this->clientSecret, 8);
        }
        if (isset($this->pkceEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_PKCE_ENABLED, $this->pkceEnabled, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->type,
            1 => $this->scopes,
            2 => $this->issuer,
            3 => $this->authorizationEndpoint,
            4 => $this->publicSigningKeyEndpoint,
            5 => $this->tokenEndpoint,
            6 => $this->userInfoEndpoint,
            7 => $this->clientId,
            8 => $this->clientSecret,
            9 => $this->pkceEnabled,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->type,
            $this->scopes,
            $this->issuer,
            $this->authorizationEndpoint,
            $this->publicSigningKeyEndpoint,
            $this->tokenEndpoint,
            $this->userInfoEndpoint,
            $this->clientId,
            $this->clientSecret,
            $this->pkceEnabled
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
