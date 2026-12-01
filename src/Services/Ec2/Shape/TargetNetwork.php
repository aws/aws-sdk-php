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
 * Describes a target network associated with a Client VPN endpoint.
 */
final class TargetNetwork implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TargetNetwork';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_TARGET_NETWORK_ID;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_SECURITY_GROUPS;
    private static Schema $SCHEMA_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_IDS;

    /**
     * @param ?string $associationId The ID of the association.
     * @param ?string $vpcId The ID of the VPC in which the target network (subnet) is located.
     * @param ?string $targetNetworkId The ID of the subnet specified as the target network.
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint with which the target network is associated.
     * @param ?AssociationStatus $status The current state of the target network association.
     * @param list<string>|null $securityGroups
     * @param list<string>|null $availabilityZones
     * @param list<string>|null $availabilityZoneIds
     */
    public function __construct(
        public readonly ?string $associationId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $targetNetworkId = null,
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?AssociationStatus $status = null,
        public readonly ?array $securityGroups = null,
        public readonly ?array $availabilityZones = null,
        public readonly ?array $availabilityZoneIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::targetNetwork();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_VPC_ID = $m[1];
        self::$SCHEMA_TARGET_NETWORK_ID = $m[2];
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[3];
        self::$SCHEMA_STATUS = $m[4];
        self::$SCHEMA_SECURITY_GROUPS = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONES = $m[6];
        self::$SCHEMA_AVAILABILITY_ZONE_IDS = $m[7];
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
        if (isset($this->associationId)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_ID, $this->associationId, 0);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 1);
        }
        if (isset($this->targetNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_NETWORK_ID, $this->targetNetworkId, 2);
        }
        if (isset($this->clientVpnEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID, $this->clientVpnEndpointId, 3);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 4);
        }
        if (isset($this->securityGroups)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUPS, $this->securityGroups, 5);
        }
        if (isset($this->availabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONES, $this->availabilityZones, 6);
        }
        if (isset($this->availabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONE_IDS, $this->availabilityZoneIds, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associationId,
            1 => $this->vpcId,
            2 => $this->targetNetworkId,
            3 => $this->clientVpnEndpointId,
            4 => $this->status,
            5 => $this->securityGroups,
            6 => $this->availabilityZones,
            7 => $this->availabilityZoneIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associationId,
            $this->vpcId,
            $this->targetNetworkId,
            $this->clientVpnEndpointId,
            $this->status,
            $this->securityGroups,
            $this->availabilityZones,
            $this->availabilityZoneIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
