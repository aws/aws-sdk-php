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
 * Describes a secondary interface specification for launching an instance.
 */
final class InstanceSecondaryInterfaceSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceSecondaryInterfaceSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_DEVICE_INDEX;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS_COUNT;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_IPV6_ADDRESS_COUNT;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_INTERFACE_TYPE;
    private static Schema $SCHEMA_NETWORK_CARD_INDEX;
    private static Schema $SCHEMA_ENA_QUEUE_COUNT;
    private static Schema $SCHEMA_VLAN_MODE;

    public readonly ?SecondaryInterfaceType $interfaceType;
    public readonly ?SecondaryInterfaceVlanMode $vlanMode;

    /**
     * @param ?bool $deleteOnTermination Indicates whether the secondary interface is deleted when the instance is
     *        terminated. The only supported value for this field is true.
     * @param ?int $deviceIndex The device index for the secondary interface attachment.
     * @param list<\Aws\Services\Ec2\Shape\InstanceSecondaryInterfacePrivateIpAddressRequest>|null $privateIpAddresses
     * @param ?int $privateIpAddressCount The number of private IPv4 addresses to assign to the secondary interface.
     * @param list<\Aws\Services\Ec2\Shape\InstanceSecondaryInterfaceIpv6AddressRequest>|null $ipv6Addresses
     * @param ?int $ipv6AddressCount The number of IPv6 addresses to assign to the secondary interface. The value must be
     *        greater than 0. You can specify this parameter only for a secondary interface in an IPv6 secondary subnet. You
     * can't
     *        specify both Ipv6Addresses and Ipv6AddressCount. Supported only for virtual-edge secondary networks.
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?SecondaryInterfaceType $interfaceType The type of secondary interface.
     * @param ?int $networkCardIndex The index of the network card. The network card must support secondary interfaces.
     * @param ?int $enaQueueCount The number of ENA queues to create for the secondary interface. The value must be a power
     *        of 2 and can't exceed the maximum for each interface. The total for the interfaces on a network card can't
     * exceed the
     *        network card's maximum. If you don't specify a value, Amazon EC2 uses the network card's default. Supported
     * only for
     *        virtual-edge secondary networks.
     * @param ?SecondaryInterfaceVlanMode $vlanMode The VLAN mode of the secondary interface. Required for secondary
     *        interfaces in virtual-edge secondary networks, and not supported for secondary interfaces in rdma secondary
     * networks.
     */
    public function __construct(
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?int $deviceIndex = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?int $privateIpAddressCount = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?int $ipv6AddressCount = null,
        public readonly ?string $secondarySubnetId = null,
        SecondaryInterfaceType|string|null $interfaceType = null,
        public readonly ?int $networkCardIndex = null,
        public readonly ?int $enaQueueCount = null,
        SecondaryInterfaceVlanMode|string|null $vlanMode = null
    ) {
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
        $s = Schemas::instanceSecondaryInterfaceSpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[0];
        self::$SCHEMA_DEVICE_INDEX = $m[1];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[2];
        self::$SCHEMA_PRIVATE_IP_ADDRESS_COUNT = $m[3];
        self::$SCHEMA_IPV6_ADDRESSES = $m[4];
        self::$SCHEMA_IPV6_ADDRESS_COUNT = $m[5];
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[6];
        self::$SCHEMA_INTERFACE_TYPE = $m[7];
        self::$SCHEMA_NETWORK_CARD_INDEX = $m[8];
        self::$SCHEMA_ENA_QUEUE_COUNT = $m[9];
        self::$SCHEMA_VLAN_MODE = $m[10];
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
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 0);
        }
        if (isset($this->deviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_DEVICE_INDEX, $this->deviceIndex, 1);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 2);
        }
        if (isset($this->privateIpAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_PRIVATE_IP_ADDRESS_COUNT, $this->privateIpAddressCount, 3);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 4);
        }
        if (isset($this->ipv6AddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_ADDRESS_COUNT, $this->ipv6AddressCount, 5);
        }
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 6);
        }
        if (isset($this->interfaceType)) {
            $serializer->serializeString(self::$SCHEMA_INTERFACE_TYPE, $this->interfaceType->value, 7);
        }
        if (isset($this->networkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_NETWORK_CARD_INDEX, $this->networkCardIndex, 8);
        }
        if (isset($this->enaQueueCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ENA_QUEUE_COUNT, $this->enaQueueCount, 9);
        }
        if (isset($this->vlanMode)) {
            $serializer->serializeString(self::$SCHEMA_VLAN_MODE, $this->vlanMode->value, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deleteOnTermination,
            1 => $this->deviceIndex,
            2 => $this->privateIpAddresses,
            3 => $this->privateIpAddressCount,
            4 => $this->ipv6Addresses,
            5 => $this->ipv6AddressCount,
            6 => $this->secondarySubnetId,
            7 => $this->interfaceType,
            8 => $this->networkCardIndex,
            9 => $this->enaQueueCount,
            10 => $this->vlanMode,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deleteOnTermination,
            $this->deviceIndex,
            $this->privateIpAddresses,
            $this->privateIpAddressCount,
            $this->ipv6Addresses,
            $this->ipv6AddressCount,
            $this->secondarySubnetId,
            $this->interfaceType,
            $this->networkCardIndex,
            $this->enaQueueCount,
            $this->vlanMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
