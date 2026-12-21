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
 * Describes a secondary interface attached to an instance.
 */
final class InstanceSecondaryInterface implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceSecondaryInterface';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTACHMENT;
    private static Schema $SCHEMA_MAC_ADDRESS;
    private static Schema $SCHEMA_SECONDARY_INTERFACE_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ID;
    private static Schema $SCHEMA_INTERFACE_TYPE;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_VLAN_MODE;

    public readonly ?SecondaryInterfaceStatus $status;
    public readonly ?SecondaryInterfaceType $interfaceType;
    public readonly ?SecondaryInterfaceVlanMode $vlanMode;

    /**
     * @param ?InstanceSecondaryInterfaceAttachment $attachment The attachment information for the secondary interface.
     * @param ?string $macAddress The MAC address of the secondary interface.
     * @param ?string $secondaryInterfaceId The ID of the secondary interface.
     * @param ?string $ownerId The Amazon Web Services account ID of the owner of the secondary interface.
     * @param list<\Aws\Services\Ec2\Shape\InstanceSecondaryInterfacePrivateIpAddress>|null $privateIpAddresses
     * @param ?bool $sourceDestCheck Indicates whether source/destination checking is enabled.
     * @param ?SecondaryInterfaceStatus $status The status of the secondary interface.
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?string $secondaryNetworkId The ID of the secondary network.
     * @param ?SecondaryInterfaceType $interfaceType The type of secondary interface.
     * @param list<\Aws\Services\Ec2\Shape\InstanceSecondaryInterfaceIpv6Address>|null $ipv6Addresses
     * @param ?SecondaryInterfaceVlanMode $vlanMode The VLAN mode of the secondary interface. This value is returned only
     *        for secondary interfaces in virtual-edge secondary networks.
     */
    public function __construct(
        public readonly ?InstanceSecondaryInterfaceAttachment $attachment = null,
        public readonly ?string $macAddress = null,
        public readonly ?string $secondaryInterfaceId = null,
        public readonly ?string $ownerId = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?bool $sourceDestCheck = null,
        SecondaryInterfaceStatus|string|null $status = null,
        public readonly ?string $secondarySubnetId = null,
        public readonly ?string $secondaryNetworkId = null,
        SecondaryInterfaceType|string|null $interfaceType = null,
        public readonly ?array $ipv6Addresses = null,
        SecondaryInterfaceVlanMode|string|null $vlanMode = null
    ) {
        $this->status = $status === null || $status instanceof SecondaryInterfaceStatus ? $status : SecondaryInterfaceStatus::fromValue($status);
        $this->interfaceType = $interfaceType === null || $interfaceType instanceof SecondaryInterfaceType ? $interfaceType : SecondaryInterfaceType::fromValue($interfaceType);
        $this->vlanMode = $vlanMode === null || $vlanMode instanceof SecondaryInterfaceVlanMode ? $vlanMode : SecondaryInterfaceVlanMode::fromValue($vlanMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceSecondaryInterface();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTACHMENT = $m[0];
        self::$SCHEMA_MAC_ADDRESS = $m[1];
        self::$SCHEMA_SECONDARY_INTERFACE_ID = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[4];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[5];
        self::$SCHEMA_STATUS = $m[6];
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[7];
        self::$SCHEMA_SECONDARY_NETWORK_ID = $m[8];
        self::$SCHEMA_INTERFACE_TYPE = $m[9];
        self::$SCHEMA_IPV6_ADDRESSES = $m[10];
        self::$SCHEMA_VLAN_MODE = $m[11];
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
        if (isset($this->attachment)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTACHMENT, $this->attachment, 0);
        }
        if (isset($this->macAddress)) {
            $serializer->serializeString(self::$SCHEMA_MAC_ADDRESS, $this->macAddress, 1);
        }
        if (isset($this->secondaryInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_INTERFACE_ID, $this->secondaryInterfaceId, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 4);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeBoolean(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 5);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 6);
        }
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 7);
        }
        if (isset($this->secondaryNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ID, $this->secondaryNetworkId, 8);
        }
        if (isset($this->interfaceType)) {
            $serializer->serializeString(self::$SCHEMA_INTERFACE_TYPE, $this->interfaceType->value, 9);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 10);
        }
        if (isset($this->vlanMode)) {
            $serializer->serializeString(self::$SCHEMA_VLAN_MODE, $this->vlanMode->value, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attachment,
            1 => $this->macAddress,
            2 => $this->secondaryInterfaceId,
            3 => $this->ownerId,
            4 => $this->privateIpAddresses,
            5 => $this->sourceDestCheck,
            6 => $this->status,
            7 => $this->secondarySubnetId,
            8 => $this->secondaryNetworkId,
            9 => $this->interfaceType,
            10 => $this->ipv6Addresses,
            11 => $this->vlanMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attachment,
            $this->macAddress,
            $this->secondaryInterfaceId,
            $this->ownerId,
            $this->privateIpAddresses,
            $this->sourceDestCheck,
            $this->status,
            $this->secondarySubnetId,
            $this->secondaryNetworkId,
            $this->interfaceType,
            $this->ipv6Addresses,
            $this->vlanMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
