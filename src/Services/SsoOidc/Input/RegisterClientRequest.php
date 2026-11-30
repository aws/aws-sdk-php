<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Input;

use Aws\Services\SsoOidc\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class RegisterClientRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ssooidc#RegisterClientRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_NAME;
    private static Schema $SCHEMA_CLIENT_TYPE;
    private static Schema $SCHEMA_SCOPES;
    private static Schema $SCHEMA_REDIRECT_URIS;
    private static Schema $SCHEMA_GRANT_TYPES;
    private static Schema $SCHEMA_ISSUER_URL;
    private static Schema $SCHEMA_ENTITLED_APPLICATION_ARN;

    /**
     * @param ?string $clientName The friendly name of the client.
     * @param ?string $clientType The type of client. The service supports only public as a client type. Anything other than
     *        public will be rejected by the service.
     * @param list<string>|null $scopes
     * @param list<string>|null $redirectUris
     * @param list<string>|null $grantTypes
     * @param ?string $issuerUrl The IAM Identity Center Issuer URL associated with an instance of IAM Identity Center. This
     *        value is needed for user access to resources through the client.
     * @param ?string $entitledApplicationArn This IAM Identity Center application ARN is used to define
     *        administrator-managed configuration for public client access to resources. At authorization, the scopes,
     * grants, and
     *        redirect URI available to this client will be restricted by this application resource.
     */
    public function __construct(
        public readonly ?string $clientName = null,
        public readonly ?string $clientType = null,
        public readonly ?array $scopes = null,
        public readonly ?array $redirectUris = null,
        public readonly ?array $grantTypes = null,
        public readonly ?string $issuerUrl = null,
        public readonly ?string $entitledApplicationArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::registerClientRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_NAME = $m[0];
        self::$SCHEMA_CLIENT_TYPE = $m[1];
        self::$SCHEMA_SCOPES = $m[2];
        self::$SCHEMA_REDIRECT_URIS = $m[3];
        self::$SCHEMA_GRANT_TYPES = $m[4];
        self::$SCHEMA_ISSUER_URL = $m[5];
        self::$SCHEMA_ENTITLED_APPLICATION_ARN = $m[6];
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
        if (isset($this->clientName)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_NAME, $this->clientName, 0);
        }
        if (isset($this->clientType)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TYPE, $this->clientType, 1);
        }
        if (isset($this->scopes)) {
            $serializer->serializeList(self::$SCHEMA_SCOPES, $this->scopes, 2);
        }
        if (isset($this->redirectUris)) {
            $serializer->serializeList(self::$SCHEMA_REDIRECT_URIS, $this->redirectUris, 3);
        }
        if (isset($this->grantTypes)) {
            $serializer->serializeList(self::$SCHEMA_GRANT_TYPES, $this->grantTypes, 4);
        }
        if (isset($this->issuerUrl)) {
            $serializer->serializeString(self::$SCHEMA_ISSUER_URL, $this->issuerUrl, 5);
        }
        if (isset($this->entitledApplicationArn)) {
            $serializer->serializeString(self::$SCHEMA_ENTITLED_APPLICATION_ARN, $this->entitledApplicationArn, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientName,
            1 => $this->clientType,
            2 => $this->scopes,
            3 => $this->redirectUris,
            4 => $this->grantTypes,
            5 => $this->issuerUrl,
            6 => $this->entitledApplicationArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientName,
            $this->clientType,
            $this->scopes,
            $this->redirectUris,
            $this->grantTypes,
            $this->issuerUrl,
            $this->entitledApplicationArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
