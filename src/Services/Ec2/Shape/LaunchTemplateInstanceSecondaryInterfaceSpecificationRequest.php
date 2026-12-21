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
 * Describes a secondary interface specification for a launch template request.
 */
final class LaunchTemplateInstanceSecondaryInterfaceSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateInstanceSecondaryInterfaceSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_DEVICE_INDEX;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS_COUNT;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_INTERFACE_TYPE;
    private static Schema $SCHEMA_NETWORK_CARD_INDEX;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_IPV6_ADDRESS_COUNT;
    private static Schema $SCHEMA_ENA_QUEUE_COUNT;
    private static Schema $SCHEMA_VLAN_MODE;

    public readonly ?SecondaryInterfaceType $interfaceType;
    public readonly ?SecondaryInterfaceVlanMode $vlanMode;

    /**
     * @param ?bool $deleteOnTermination Indicates whether the secondary interface is deleted when the instance is
     *        terminated. The only supported value for this field is true.
     * @param ?int $deviceIndex The device index for the secondary interface attachment.
     * @param list<\Aws\Services\Ec2\Shape\SecondaryInterfacePrivateIpAddressSpecificationRequest>|null $privateIpAddresses
     * @param ?int $privateIpAddressCount The number of private IPv4 addresses to assign to the secondary interface.
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?SecondaryInterfaceType $interfaceType The type of secondary interface.
     * @param ?int $networkCardIndex The index of the network card.
     * @param list<\Aws\Services\Ec2\Shape\LaunchTemplateSecondaryInterfaceIpv6AddressRequest>|null $ipv6Addresses
     * @param ?int $ipv6AddressCount The number of IPv6 addresses to assign to the secondary interface. When you launch an
     *        instance from the launch template, the same rules apply as for Ipv6AddressCount in
     *        InstanceSecondaryInterfaceSpecificationRequest.
     * @param ?int $enaQueueCount The number of ENA queues to create for the secondary interface. When you launch an
     *        instance from the launch template, the same rules apply as for EnaQueueCount in
     *        InstanceSecondaryInterfaceSpecificationRequest.
     * @param ?SecondaryInterfaceVlanMode $vlanMode The VLAN mode of the secondary interface. When you launch an instance
     *        from the launch template, the same rules apply as for VlanMode in
     * InstanceSecondaryInterfaceSpecificationRequest.
     */
    public function __construct(
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?int $deviceIndex = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?int $privateIpAddressCount = null,
        public readonly ?string $secondarySubnetId = null,
        SecondaryInterfaceType|string|null $interfaceType = null,
        public readonly ?int $networkCardIndex = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?int $ipv6AddressCount = null,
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
        $s = Schemas::launchTemplateInstanceSecondaryInterfaceSpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[0];
        self::$SCHEMA_DEVICE_INDEX = $m[1];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[2];
        self::$SCHEMA_PRIVATE_IP_ADDRESS_COUNT = $m[3];
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[4];
        self::$SCHEMA_INTERFACE_TYPE = $m[5];
        self::$SCHEMA_NETWORK_CARD_INDEX = $m[6];
        self::$SCHEMA_IPV6_ADDRESSES = $m[7];
        self::$SCHEMA_IPV6_ADDRESS_COUNT = $m[8];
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
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 4);
        }
        if (isset($this->interfaceType)) {
            $serializer->serializeString(self::$SCHEMA_INTERFACE_TYPE, $this->interfaceType->value, 5);
        }
        if (isset($this->networkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_NETWORK_CARD_INDEX, $this->networkCardIndex, 6);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 7);
        }
        if (isset($this->ipv6AddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_ADDRESS_COUNT, $this->ipv6AddressCount, 8);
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
            4 => $this->secondarySubnetId,
            5 => $this->interfaceType,
            6 => $this->networkCardIndex,
            7 => $this->ipv6Addresses,
            8 => $this->ipv6AddressCount,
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
            $this->secondarySubnetId,
            $this->interfaceType,
            $this->networkCardIndex,
            $this->ipv6Addresses,
            $this->ipv6AddressCount,
            $this->enaQueueCount,
            $this->vlanMode
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
