<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Iam\Output;

use Aws\Services\Iam\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class GetOutboundWebIdentityFederationInfoResponse implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.iam#GetOutboundWebIdentityFederationInfoResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_JWT_VENDING_ENABLED;
    private static Schema $SCHEMA_ISSUER_IDENTIFIER;

    public readonly bool $jwtVendingEnabled;

    /**
     * @param ?bool $jwtVendingEnabled Indicates whether outbound identity federation is currently enabled for your Amazon
     *        Web Services account. When true, IAM principals in the account can call the GetWebIdentityToken API to obtain
     * JSON
     *        Web Tokens (JWTs) for authentication with external services.
     * @param ?string $issuerIdentifier A unique issuer URL for your Amazon Web Services account that hosts the OpenID
     *        Connect (OIDC) discovery endpoints at /.well-known/openid-configuration and /.well-known/jwks.json. The OpenID
     *        Connect (OIDC) discovery endpoints contain verification keys and metadata necessary for token verification.
     */
    public function __construct(
        ?bool $jwtVendingEnabled = null,
        public readonly ?string $issuerIdentifier = null
    ) {
        $this->jwtVendingEnabled = $jwtVendingEnabled ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getOutboundWebIdentityFederationInfoResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_JWT_VENDING_ENABLED = $m[0];
        self::$SCHEMA_ISSUER_IDENTIFIER = $m[1];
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
        $serializer->serializeBoolean(self::$SCHEMA_JWT_VENDING_ENABLED, $this->jwtVendingEnabled, 0);
        if (isset($this->issuerIdentifier)) {
            $serializer->serializeString(self::$SCHEMA_ISSUER_IDENTIFIER, $this->issuerIdentifier, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->jwtVendingEnabled,
            1 => $this->issuerIdentifier,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->jwtVendingEnabled,
            $this->issuerIdentifier
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
