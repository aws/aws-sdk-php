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
 * Describes a local gateway virtual interface.
 */
final class LocalGatewayVirtualInterface implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LocalGatewayVirtualInterface';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_ARN;
    private static Schema $SCHEMA_OUTPOST_LAG_ID;
    private static Schema $SCHEMA_VLAN;
    private static Schema $SCHEMA_LOCAL_ADDRESS;
    private static Schema $SCHEMA_PEER_ADDRESS;
    private static Schema $SCHEMA_LOCAL_BGP_ASN;
    private static Schema $SCHEMA_PEER_BGP_ASN;
    private static Schema $SCHEMA_PEER_BGP_ASN_EXTENDED;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_CONFIGURATION_STATE;

    public readonly ?LocalGatewayVirtualInterfaceConfigurationState $configurationState;

    /**
     * @param ?string $localGatewayVirtualInterfaceId The ID of the virtual interface.
     * @param ?string $localGatewayId The ID of the local gateway.
     * @param ?string $localGatewayVirtualInterfaceGroupId The ID of the local gateway virtual interface group.
     * @param ?string $localGatewayVirtualInterfaceArn The Amazon Resource Number (ARN) of the local gateway virtual
     *        interface.
     * @param ?string $outpostLagId The Outpost LAG ID.
     * @param ?int $vlan The ID of the VLAN.
     * @param ?string $localAddress The local address.
     * @param ?string $peerAddress The peer address.
     * @param ?int $localBgpAsn The Border Gateway Protocol (BGP) Autonomous System Number (ASN) of the local gateway.
     * @param ?int $peerBgpAsn The peer BGP ASN.
     * @param ?int $peerBgpAsnExtended The extended 32-bit ASN of the BGP peer for use with larger ASN values.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the local gateway virtual interface.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?LocalGatewayVirtualInterfaceConfigurationState $configurationState The current state of the local gateway
     *        virtual interface.
     */
    public function __construct(
        public readonly ?string $localGatewayVirtualInterfaceId = null,
        public readonly ?string $localGatewayId = null,
        public readonly ?string $localGatewayVirtualInterfaceGroupId = null,
        public readonly ?string $localGatewayVirtualInterfaceArn = null,
        public readonly ?string $outpostLagId = null,
        public readonly ?int $vlan = null,
        public readonly ?string $localAddress = null,
        public readonly ?string $peerAddress = null,
        public readonly ?int $localBgpAsn = null,
        public readonly ?int $peerBgpAsn = null,
        public readonly ?int $peerBgpAsnExtended = null,
        public readonly ?string $ownerId = null,
        public readonly ?array $tags = null,
        LocalGatewayVirtualInterfaceConfigurationState|string|null $configurationState = null
    ) {
        $this->configurationState = $configurationState === null || $configurationState instanceof LocalGatewayVirtualInterfaceConfigurationState ? $configurationState : LocalGatewayVirtualInterfaceConfigurationState::fromValue($configurationState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::localGatewayVirtualInterface();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_ID = $m[0];
        self::$SCHEMA_LOCAL_GATEWAY_ID = $m[1];
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID = $m[2];
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_ARN = $m[3];
        self::$SCHEMA_OUTPOST_LAG_ID = $m[4];
        self::$SCHEMA_VLAN = $m[5];
        self::$SCHEMA_LOCAL_ADDRESS = $m[6];
        self::$SCHEMA_PEER_ADDRESS = $m[7];
        self::$SCHEMA_LOCAL_BGP_ASN = $m[8];
        self::$SCHEMA_PEER_BGP_ASN = $m[9];
        self::$SCHEMA_PEER_BGP_ASN_EXTENDED = $m[10];
        self::$SCHEMA_OWNER_ID = $m[11];
        self::$SCHEMA_TAGS = $m[12];
        self::$SCHEMA_CONFIGURATION_STATE = $m[13];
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
        if (isset($this->localGatewayVirtualInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_ID, $this->localGatewayVirtualInterfaceId, 0);
        }
        if (isset($this->localGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ID, $this->localGatewayId, 1);
        }
        if (isset($this->localGatewayVirtualInterfaceGroupId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID, $this->localGatewayVirtualInterfaceGroupId, 2);
        }
        if (isset($this->localGatewayVirtualInterfaceArn)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_ARN, $this->localGatewayVirtualInterfaceArn, 3);
        }
        if (isset($this->outpostLagId)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_LAG_ID, $this->outpostLagId, 4);
        }
        if (isset($this->vlan)) {
            $serializer->serializeInteger(self::$SCHEMA_VLAN, $this->vlan, 5);
        }
        if (isset($this->localAddress)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_ADDRESS, $this->localAddress, 6);
        }
        if (isset($this->peerAddress)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ADDRESS, $this->peerAddress, 7);
        }
        if (isset($this->localBgpAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_LOCAL_BGP_ASN, $this->localBgpAsn, 8);
        }
        if (isset($this->peerBgpAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_PEER_BGP_ASN, $this->peerBgpAsn, 9);
        }
        if (isset($this->peerBgpAsnExtended)) {
            $serializer->serializeInteger(self::$SCHEMA_PEER_BGP_ASN_EXTENDED, $this->peerBgpAsnExtended, 10);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 11);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 12);
        }
        if (isset($this->configurationState)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_STATE, $this->configurationState->value, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->localGatewayVirtualInterfaceId,
            1 => $this->localGatewayId,
            2 => $this->localGatewayVirtualInterfaceGroupId,
            3 => $this->localGatewayVirtualInterfaceArn,
            4 => $this->outpostLagId,
            5 => $this->vlan,
            6 => $this->localAddress,
            7 => $this->peerAddress,
            8 => $this->localBgpAsn,
            9 => $this->peerBgpAsn,
            10 => $this->peerBgpAsnExtended,
            11 => $this->ownerId,
            12 => $this->tags,
            13 => $this->configurationState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->localGatewayVirtualInterfaceId,
            $this->localGatewayId,
            $this->localGatewayVirtualInterfaceGroupId,
            $this->localGatewayVirtualInterfaceArn,
            $this->outpostLagId,
            $this->vlan,
            $this->localAddress,
            $this->peerAddress,
            $this->localBgpAsn,
            $this->peerBgpAsn,
            $this->peerBgpAsnExtended,
            $this->ownerId,
            $this->tags,
            $this->configurationState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
