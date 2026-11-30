<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Output;

use Aws\Services\SsoOidc\Schemas;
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
final class RegisterClientResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ssooidc#RegisterClientResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_ID_ISSUED_AT;
    private static Schema $SCHEMA_CLIENT_SECRET_EXPIRES_AT;
    private static Schema $SCHEMA_CLIENT_ID;
    private static Schema $SCHEMA_CLIENT_SECRET;
    private static Schema $SCHEMA_AUTHORIZATION_ENDPOINT;
    private static Schema $SCHEMA_TOKEN_ENDPOINT;

    public readonly int $clientIdIssuedAt;
    public readonly int $clientSecretExpiresAt;

    /**
     * @param ?int $clientIdIssuedAt Indicates the time at which the clientId and clientSecret were issued.
     * @param ?int $clientSecretExpiresAt Indicates the time at which the clientId and clientSecret will become invalid.
     * @param ?string $clientId The unique identifier string for each client. This client uses this identifier to get
     *        authenticated by the service in subsequent calls.
     * @param ?string $clientSecret A secret string generated for the client. The client will use this string to get
     *        authenticated by the service in subsequent calls.
     * @param ?string $authorizationEndpoint An endpoint that the client can use to request authorization.
     * @param ?string $tokenEndpoint An endpoint that the client can use to create tokens.
     */
    public function __construct(
        ?int $clientIdIssuedAt = null,
        ?int $clientSecretExpiresAt = null,
        public readonly ?string $clientId = null,
        /** @sensitive */
        public readonly ?string $clientSecret = null,
        public readonly ?string $authorizationEndpoint = null,
        public readonly ?string $tokenEndpoint = null
    ) {
        $this->clientIdIssuedAt = $clientIdIssuedAt ?? 0;
        $this->clientSecretExpiresAt = $clientSecretExpiresAt ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::registerClientResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_ID_ISSUED_AT = $m[0];
        self::$SCHEMA_CLIENT_SECRET_EXPIRES_AT = $m[1];
        self::$SCHEMA_CLIENT_ID = $m[2];
        self::$SCHEMA_CLIENT_SECRET = $m[3];
        self::$SCHEMA_AUTHORIZATION_ENDPOINT = $m[4];
        self::$SCHEMA_TOKEN_ENDPOINT = $m[5];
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
        $serializer->serializeInteger(self::$SCHEMA_CLIENT_ID_ISSUED_AT, $this->clientIdIssuedAt, 0);
        $serializer->serializeInteger(self::$SCHEMA_CLIENT_SECRET_EXPIRES_AT, $this->clientSecretExpiresAt, 1);
        if (isset($this->clientId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_ID, $this->clientId, 2);
        }
        if (isset($this->clientSecret)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_SECRET, $this->clientSecret, 3);
        }
        if (isset($this->authorizationEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_AUTHORIZATION_ENDPOINT, $this->authorizationEndpoint, 4);
        }
        if (isset($this->tokenEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN_ENDPOINT, $this->tokenEndpoint, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientIdIssuedAt,
            1 => $this->clientSecretExpiresAt,
            2 => $this->clientId,
            3 => $this->clientSecret,
            4 => $this->authorizationEndpoint,
            5 => $this->tokenEndpoint,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientIdIssuedAt,
            $this->clientSecretExpiresAt,
            $this->clientId,
            $this->clientSecret,
            $this->authorizationEndpoint,
            $this->tokenEndpoint
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
