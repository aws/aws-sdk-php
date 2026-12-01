<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Output;

use Aws\Services\SsoOidc\Schemas;
use Aws\Services\SsoOidc\Shape\AwsAdditionalDetails;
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
final class CreateTokenWithIAMResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EXPIRES_IN;
    private static Schema $SCHEMA_ACCESS_TOKEN;
    private static Schema $SCHEMA_TOKEN_TYPE;
    private static Schema $SCHEMA_REFRESH_TOKEN;
    private static Schema $SCHEMA_ID_TOKEN;
    private static Schema $SCHEMA_ISSUED_TOKEN_TYPE;
    private static Schema $SCHEMA_SCOPE;
    private static Schema $SCHEMA_AWS_ADDITIONAL_DETAILS;

    public readonly int $expiresIn;

    /**
     * @param ?int $expiresIn Indicates the time in seconds when an access token will expire.
     * @param ?string $accessToken A bearer token to access Amazon Web Services accounts and applications assigned to a
     *        user.
     * @param ?string $tokenType Used to notify the requester that the returned token is an access token. The supported
     *        token type is Bearer.
     * @param ?string $refreshToken A token that, if present, can be used to refresh a previously issued access token that
     *        might have expired. For more information about the features and limitations of the current IAM Identity Center
     * OIDC
     *        implementation, see Considerations for Using this Guide in the IAM Identity Center OIDC API Reference.
     * @param ?string $idToken A JSON Web Token (JWT) that identifies the user associated with the issued access token.
     * @param ?string $issuedTokenType Indicates the type of tokens that are issued by IAM Identity Center. The following
     *        values are supported: * Access Token - urn:ietf:params:oauth:token-type:access_token * Refresh Token -
     *        urn:ietf:params:oauth:token-type:refresh_token
     * @param list<string>|null $scope
     * @param ?AwsAdditionalDetails $awsAdditionalDetails A structure containing information from IAM Identity Center
     *        managed user and group information.
     */
    public function __construct(
        ?int $expiresIn = null,
        /** @sensitive */
        public readonly ?string $accessToken = null,
        public readonly ?string $tokenType = null,
        /** @sensitive */
        public readonly ?string $refreshToken = null,
        /** @sensitive */
        public readonly ?string $idToken = null,
        public readonly ?string $issuedTokenType = null,
        public readonly ?array $scope = null,
        public readonly ?AwsAdditionalDetails $awsAdditionalDetails = null
    ) {
        $this->expiresIn = $expiresIn ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createTokenWithIAMResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EXPIRES_IN = $m[0];
        self::$SCHEMA_ACCESS_TOKEN = $m[1];
        self::$SCHEMA_TOKEN_TYPE = $m[2];
        self::$SCHEMA_REFRESH_TOKEN = $m[3];
        self::$SCHEMA_ID_TOKEN = $m[4];
        self::$SCHEMA_ISSUED_TOKEN_TYPE = $m[5];
        self::$SCHEMA_SCOPE = $m[6];
        self::$SCHEMA_AWS_ADDITIONAL_DETAILS = $m[7];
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
        $serializer->serializeInteger(self::$SCHEMA_EXPIRES_IN, $this->expiresIn, 0);
        if (isset($this->accessToken)) {
            $serializer->serializeString(self::$SCHEMA_ACCESS_TOKEN, $this->accessToken, 1);
        }
        if (isset($this->tokenType)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN_TYPE, $this->tokenType, 2);
        }
        if (isset($this->refreshToken)) {
            $serializer->serializeString(self::$SCHEMA_REFRESH_TOKEN, $this->refreshToken, 3);
        }
        if (isset($this->idToken)) {
            $serializer->serializeString(self::$SCHEMA_ID_TOKEN, $this->idToken, 4);
        }
        if (isset($this->issuedTokenType)) {
            $serializer->serializeString(self::$SCHEMA_ISSUED_TOKEN_TYPE, $this->issuedTokenType, 5);
        }
        if (isset($this->scope)) {
            $serializer->serializeList(self::$SCHEMA_SCOPE, $this->scope, 6);
        }
        if (isset($this->awsAdditionalDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_AWS_ADDITIONAL_DETAILS, $this->awsAdditionalDetails, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->expiresIn,
            1 => $this->accessToken,
            2 => $this->tokenType,
            3 => $this->refreshToken,
            4 => $this->idToken,
            5 => $this->issuedTokenType,
            6 => $this->scope,
            7 => $this->awsAdditionalDetails,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->expiresIn,
            $this->accessToken,
            $this->tokenType,
            $this->refreshToken,
            $this->idToken,
            $this->issuedTokenType,
            $this->scope,
            $this->awsAdditionalDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
