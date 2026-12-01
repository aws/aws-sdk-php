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
 * Information about an authorization rule.
 */
final class AuthorizationRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AuthorizationRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_ACCESS_ALL;
    private static Schema $SCHEMA_DESTINATION_CIDR;
    private static Schema $SCHEMA_STATUS;

    /**
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint with which the authorization rule is
     *        associated.
     * @param ?string $description A brief description of the authorization rule.
     * @param ?string $groupId The ID of the Active Directory group to which the authorization rule grants access.
     * @param ?bool $accessAll Indicates whether the authorization rule grants access to all clients.
     * @param ?string $destinationCidr The IPv4 address range, in CIDR notation, of the network to which the authorization
     *        rule applies.
     * @param ?ClientVpnAuthorizationRuleStatus $status The current state of the authorization rule.
     */
    public function __construct(
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $description = null,
        public readonly ?string $groupId = null,
        public readonly ?bool $accessAll = null,
        public readonly ?string $destinationCidr = null,
        public readonly ?ClientVpnAuthorizationRuleStatus $status = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::authorizationRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_GROUP_ID = $m[2];
        self::$SCHEMA_ACCESS_ALL = $m[3];
        self::$SCHEMA_DESTINATION_CIDR = $m[4];
        self::$SCHEMA_STATUS = $m[5];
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
        if (isset($this->clientVpnEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID, $this->clientVpnEndpointId, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 2);
        }
        if (isset($this->accessAll)) {
            $serializer->serializeBoolean(self::$SCHEMA_ACCESS_ALL, $this->accessAll, 3);
        }
        if (isset($this->destinationCidr)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR, $this->destinationCidr, 4);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->clientVpnEndpointId,
            1 => $this->description,
            2 => $this->groupId,
            3 => $this->accessAll,
            4 => $this->destinationCidr,
            5 => $this->status,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->clientVpnEndpointId,
            $this->description,
            $this->groupId,
            $this->accessAll,
            $this->destinationCidr,
            $this->status
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
