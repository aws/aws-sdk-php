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
 * Describes a secondary interface.
 */
final class SecondaryInterface implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryInterface';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_ATTACHMENT;
    private static Schema $SCHEMA_MAC_ADDRESS;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PRIVATE_IPV4_ADDRESSES;
    private static Schema $SCHEMA_SECONDARY_INTERFACE_ID;
    private static Schema $SCHEMA_SECONDARY_INTERFACE_ARN;
    private static Schema $SCHEMA_SECONDARY_INTERFACE_TYPE;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ID;
    private static Schema $SCHEMA_SECONDARY_NETWORK_TYPE;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_VLAN_MODE;

    public readonly ?SecondaryInterfaceType $secondaryInterfaceType;
    public readonly ?SecondaryNetworkType $secondaryNetworkType;
    public readonly ?SecondaryInterfaceStatus $status;
    public readonly ?SecondaryInterfaceVlanMode $vlanMode;

    /**
     * @param ?string $availabilityZone The Availability Zone of the secondary interface.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the secondary interface.
     * @param ?SecondaryInterfaceAttachment $attachment The attachment information for the secondary interface.
     * @param ?string $macAddress The MAC address of the secondary interface.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the secondary interface.
     * @param list<\Aws\Services\Ec2\Shape\SecondaryInterfaceIpv4Address>|null $privateIpv4Addresses
     * @param ?string $secondaryInterfaceId The ID of the secondary interface.
     * @param ?string $secondaryInterfaceArn The Amazon Resource Name (ARN) of the secondary interface.
     * @param ?SecondaryInterfaceType $secondaryInterfaceType The type of secondary interface.
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?string $secondaryNetworkId The ID of the secondary network.
     * @param ?SecondaryNetworkType $secondaryNetworkType The type of the secondary network.
     * @param ?bool $sourceDestCheck Indicates whether source/destination checking is enabled.
     * @param ?SecondaryInterfaceStatus $status The status of the secondary interface.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param list<\Aws\Services\Ec2\Shape\SecondaryInterfaceIpv6Address>|null $ipv6Addresses
     * @param ?SecondaryInterfaceVlanMode $vlanMode The VLAN mode of the secondary interface. This value is returned only
     *        for secondary interfaces in virtual-edge secondary networks.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?SecondaryInterfaceAttachment $attachment = null,
        public readonly ?string $macAddress = null,
        public readonly ?string $ownerId = null,
        public readonly ?array $privateIpv4Addresses = null,
        public readonly ?string $secondaryInterfaceId = null,
        public readonly ?string $secondaryInterfaceArn = null,
        SecondaryInterfaceType|string|null $secondaryInterfaceType = null,
        public readonly ?string $secondarySubnetId = null,
        public readonly ?string $secondaryNetworkId = null,
        SecondaryNetworkType|string|null $secondaryNetworkType = null,
        public readonly ?bool $sourceDestCheck = null,
        SecondaryInterfaceStatus|string|null $status = null,
        public readonly ?array $tags = null,
        public readonly ?array $ipv6Addresses = null,
        SecondaryInterfaceVlanMode|string|null $vlanMode = null
    ) {
        $this->secondaryInterfaceType = $secondaryInterfaceType === null || $secondaryInterfaceType instanceof SecondaryInterfaceType ? $secondaryInterfaceType : SecondaryInterfaceType::fromValue($secondaryInterfaceType);
        $this->secondaryNetworkType = $secondaryNetworkType === null || $secondaryNetworkType instanceof SecondaryNetworkType ? $secondaryNetworkType : SecondaryNetworkType::fromValue($secondaryNetworkType);
        $this->status = $status === null || $status instanceof SecondaryInterfaceStatus ? $status : SecondaryInterfaceStatus::fromValue($status);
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
        $s = Schemas::secondaryInterface();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_ATTACHMENT = $m[2];
        self::$SCHEMA_MAC_ADDRESS = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_PRIVATE_IPV4_ADDRESSES = $m[5];
        self::$SCHEMA_SECONDARY_INTERFACE_ID = $m[6];
        self::$SCHEMA_SECONDARY_INTERFACE_ARN = $m[7];
        self::$SCHEMA_SECONDARY_INTERFACE_TYPE = $m[8];
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[9];
        self::$SCHEMA_SECONDARY_NETWORK_ID = $m[10];
        self::$SCHEMA_SECONDARY_NETWORK_TYPE = $m[11];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[12];
        self::$SCHEMA_STATUS = $m[13];
        self::$SCHEMA_TAGS = $m[14];
        self::$SCHEMA_IPV6_ADDRESSES = $m[15];
        self::$SCHEMA_VLAN_MODE = $m[16];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 0);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 1);
        }
        if (isset($this->attachment)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTACHMENT, $this->attachment, 2);
        }
        if (isset($this->macAddress)) {
            $serializer->serializeString(self::$SCHEMA_MAC_ADDRESS, $this->macAddress, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->privateIpv4Addresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IPV4_ADDRESSES, $this->privateIpv4Addresses, 5);
        }
        if (isset($this->secondaryInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_INTERFACE_ID, $this->secondaryInterfaceId, 6);
        }
        if (isset($this->secondaryInterfaceArn)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_INTERFACE_ARN, $this->secondaryInterfaceArn, 7);
        }
        if (isset($this->secondaryInterfaceType)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_INTERFACE_TYPE, $this->secondaryInterfaceType->value, 8);
        }
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 9);
        }
        if (isset($this->secondaryNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ID, $this->secondaryNetworkId, 10);
        }
        if (isset($this->secondaryNetworkType)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_TYPE, $this->secondaryNetworkType->value, 11);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeBoolean(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 12);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 13);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 14);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 15);
        }
        if (isset($this->vlanMode)) {
            $serializer->serializeString(self::$SCHEMA_VLAN_MODE, $this->vlanMode->value, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->availabilityZoneId,
            2 => $this->attachment,
            3 => $this->macAddress,
            4 => $this->ownerId,
            5 => $this->privateIpv4Addresses,
            6 => $this->secondaryInterfaceId,
            7 => $this->secondaryInterfaceArn,
            8 => $this->secondaryInterfaceType,
            9 => $this->secondarySubnetId,
            10 => $this->secondaryNetworkId,
            11 => $this->secondaryNetworkType,
            12 => $this->sourceDestCheck,
            13 => $this->status,
            14 => $this->tags,
            15 => $this->ipv6Addresses,
            16 => $this->vlanMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->attachment,
            $this->macAddress,
            $this->ownerId,
            $this->privateIpv4Addresses,
            $this->secondaryInterfaceId,
            $this->secondaryInterfaceArn,
            $this->secondaryInterfaceType,
            $this->secondarySubnetId,
            $this->secondaryNetworkId,
            $this->secondaryNetworkType,
            $this->sourceDestCheck,
            $this->status,
            $this->tags,
            $this->ipv6Addresses,
            $this->vlanMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
