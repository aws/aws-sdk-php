<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes the authentication method to be used by a Client VPN endpoint. For more information, see Authentication in
 * the Client VPN Administrator Guide.
 */
final class ClientVpnAuthenticationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ClientVpnAuthenticationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_ACTIVE_DIRECTORY;
    private static Schema $SCHEMA_MUTUAL_AUTHENTICATION;
    private static Schema $SCHEMA_FEDERATED_AUTHENTICATION;

    public readonly ?ClientVpnAuthenticationType $type;

    /**
     * @param ?ClientVpnAuthenticationType $type The type of client authentication to be used.
     * @param ?DirectoryServiceAuthenticationRequest $activeDirectory Information about the Active Directory to be used, if
     *        applicable. You must provide this information if Type is directory-service-authentication.
     * @param ?CertificateAuthenticationRequest $mutualAuthentication Information about the authentication certificates to
     *        be used, if applicable. You must provide this information if Type is certificate-authentication.
     * @param ?FederatedAuthenticationRequest $federatedAuthentication Information about the IAM SAML identity provider to
     *        be used, if applicable. You must provide this information if Type is federated-authentication.
     */
    public function __construct(
        ClientVpnAuthenticationType|string|null $type = null,
        public readonly ?DirectoryServiceAuthenticationRequest $activeDirectory = null,
        public readonly ?CertificateAuthenticationRequest $mutualAuthentication = null,
        public readonly ?FederatedAuthenticationRequest $federatedAuthentication = null
    ) {
        $this->type = $type === null || $type instanceof ClientVpnAuthenticationType ? $type : ClientVpnAuthenticationType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::clientVpnAuthenticationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TYPE = $m[0];
        self::$SCHEMA_ACTIVE_DIRECTORY = $m[1];
        self::$SCHEMA_MUTUAL_AUTHENTICATION = $m[2];
        self::$SCHEMA_FEDERATED_AUTHENTICATION = $m[3];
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
        if (isset($this->activeDirectory)) {
            $serializer->serializeStruct(self::$SCHEMA_ACTIVE_DIRECTORY, $this->activeDirectory, 1);
        }
        if (isset($this->mutualAuthentication)) {
            $serializer->serializeStruct(self::$SCHEMA_MUTUAL_AUTHENTICATION, $this->mutualAuthentication, 2);
        }
        if (isset($this->federatedAuthentication)) {
            $serializer->serializeStruct(self::$SCHEMA_FEDERATED_AUTHENTICATION, $this->federatedAuthentication, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->type,
            1 => $this->activeDirectory,
            2 => $this->mutualAuthentication,
            3 => $this->federatedAuthentication,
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
            $this->activeDirectory,
            $this->mutualAuthentication,
            $this->federatedAuthentication
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
