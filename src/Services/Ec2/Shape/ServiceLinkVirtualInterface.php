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
 * Describes the service link virtual interfaces that establish connectivity between Amazon Web Services Outpost and
 * on-premises networks.
 */
final class ServiceLinkVirtualInterface implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ServiceLinkVirtualInterface';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_ID;
    private static Schema $SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_ARN;
    private static Schema $SCHEMA_OUTPOST_ID;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_LOCAL_ADDRESS;
    private static Schema $SCHEMA_PEER_ADDRESS;
    private static Schema $SCHEMA_PEER_BGP_ASN;
    private static Schema $SCHEMA_VLAN;
    private static Schema $SCHEMA_OUTPOST_LAG_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_CONFIGURATION_STATE;

    public readonly ?ServiceLinkVirtualInterfaceConfigurationState $configurationState;

    /**
     * @param ?string $serviceLinkVirtualInterfaceId The ID of the service link virtual interface.
     * @param ?string $serviceLinkVirtualInterfaceArn The Amazon Resource Number (ARN) for the service link virtual
     *        interface.
     * @param ?string $outpostId The Outpost ID for the service link virtual interface.
     * @param ?string $outpostArn The Outpost Amazon Resource Number (ARN) for the service link virtual interface.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the service link virtual interface..
     * @param ?string $localAddress The IPv4 address assigned to the local gateway virtual interface on the Outpost side.
     * @param ?string $peerAddress The IPv4 peer address for the service link virtual interface.
     * @param ?int $peerBgpAsn The ASN for the Border Gateway Protocol (BGP) associated with the service link virtual
     *        interface.
     * @param ?int $vlan The virtual local area network for the service link virtual interface.
     * @param ?string $outpostLagId The link aggregation group (LAG) ID for the service link virtual interface.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?ServiceLinkVirtualInterfaceConfigurationState $configurationState The current state of the service link
     *        virtual interface.
     */
    public function __construct(
        public readonly ?string $serviceLinkVirtualInterfaceId = null,
        public readonly ?string $serviceLinkVirtualInterfaceArn = null,
        public readonly ?string $outpostId = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $localAddress = null,
        public readonly ?string $peerAddress = null,
        public readonly ?int $peerBgpAsn = null,
        public readonly ?int $vlan = null,
        public readonly ?string $outpostLagId = null,
        public readonly ?array $tags = null,
        ServiceLinkVirtualInterfaceConfigurationState|string|null $configurationState = null
    ) {
        $this->configurationState = $configurationState === null || $configurationState instanceof ServiceLinkVirtualInterfaceConfigurationState ? $configurationState : ServiceLinkVirtualInterfaceConfigurationState::fromValue($configurationState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::serviceLinkVirtualInterface();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_ID = $m[0];
        self::$SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_ARN = $m[1];
        self::$SCHEMA_OUTPOST_ID = $m[2];
        self::$SCHEMA_OUTPOST_ARN = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_LOCAL_ADDRESS = $m[5];
        self::$SCHEMA_PEER_ADDRESS = $m[6];
        self::$SCHEMA_PEER_BGP_ASN = $m[7];
        self::$SCHEMA_VLAN = $m[8];
        self::$SCHEMA_OUTPOST_LAG_ID = $m[9];
        self::$SCHEMA_TAGS = $m[10];
        self::$SCHEMA_CONFIGURATION_STATE = $m[11];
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
        if (isset($this->serviceLinkVirtualInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_ID, $this->serviceLinkVirtualInterfaceId, 0);
        }
        if (isset($this->serviceLinkVirtualInterfaceArn)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_LINK_VIRTUAL_INTERFACE_ARN, $this->serviceLinkVirtualInterfaceArn, 1);
        }
        if (isset($this->outpostId)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ID, $this->outpostId, 2);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->localAddress)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_ADDRESS, $this->localAddress, 5);
        }
        if (isset($this->peerAddress)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ADDRESS, $this->peerAddress, 6);
        }
        if (isset($this->peerBgpAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_PEER_BGP_ASN, $this->peerBgpAsn, 7);
        }
        if (isset($this->vlan)) {
            $serializer->serializeInteger(self::$SCHEMA_VLAN, $this->vlan, 8);
        }
        if (isset($this->outpostLagId)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_LAG_ID, $this->outpostLagId, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
        if (isset($this->configurationState)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_STATE, $this->configurationState->value, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->serviceLinkVirtualInterfaceId,
            1 => $this->serviceLinkVirtualInterfaceArn,
            2 => $this->outpostId,
            3 => $this->outpostArn,
            4 => $this->ownerId,
            5 => $this->localAddress,
            6 => $this->peerAddress,
            7 => $this->peerBgpAsn,
            8 => $this->vlan,
            9 => $this->outpostLagId,
            10 => $this->tags,
            11 => $this->configurationState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->serviceLinkVirtualInterfaceId,
            $this->serviceLinkVirtualInterfaceArn,
            $this->outpostId,
            $this->outpostArn,
            $this->ownerId,
            $this->localAddress,
            $this->peerAddress,
            $this->peerBgpAsn,
            $this->vlan,
            $this->outpostLagId,
            $this->tags,
            $this->configurationState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
