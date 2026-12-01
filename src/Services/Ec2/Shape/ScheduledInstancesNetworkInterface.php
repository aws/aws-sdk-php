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
 * Describes a network interface for a Scheduled Instance.
 */
final class ScheduledInstancesNetworkInterface implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ScheduledInstancesNetworkInterface';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DEVICE_INDEX;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_IPV6_ADDRESS_COUNT;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS_CONFIGS;
    private static Schema $SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT;
    private static Schema $SCHEMA_SUBNET_ID;

    /**
     * @param ?bool $associatePublicIpAddress Indicates whether to assign a public IPv4 address to instances launched in a
     *        VPC. The public IPv4 address can only be assigned to a network interface for eth0, and can only be assigned to
     * a new
     *        network interface, not an existing one. You cannot specify more than one network interface in the request. If
     *        launching into a default subnet, the default value is true. Amazon Web Services charges for all public IPv4
     *        addresses, including public IPv4 addresses associated with running instances and Elastic IP addresses. For
     * more
     *        information, see the Public IPv4 Address tab on the Amazon VPC pricing page.
     * @param ?bool $deleteOnTermination Indicates whether to delete the interface when the instance is terminated.
     * @param ?string $description The description.
     * @param ?int $deviceIndex The index of the device for the network interface attachment.
     * @param list<string>|null $groups
     * @param ?int $ipv6AddressCount The number of IPv6 addresses to assign to the network interface. The IPv6 addresses are
     *        automatically selected from the subnet range.
     * @param list<\Aws\Services\Ec2\Shape\ScheduledInstancesIpv6Address>|null $ipv6Addresses
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?string $privateIpAddress The IPv4 address of the network interface within the subnet.
     * @param list<\Aws\Services\Ec2\Shape\ScheduledInstancesPrivateIpAddressConfig>|null $privateIpAddressConfigs
     * @param ?int $secondaryPrivateIpAddressCount The number of secondary private IPv4 addresses.
     * @param ?string $subnetId The ID of the subnet.
     */
    public function __construct(
        public readonly ?bool $associatePublicIpAddress = null,
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?string $description = null,
        public readonly ?int $deviceIndex = null,
        public readonly ?array $groups = null,
        public readonly ?int $ipv6AddressCount = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?array $privateIpAddressConfigs = null,
        public readonly ?int $secondaryPrivateIpAddressCount = null,
        public readonly ?string $subnetId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scheduledInstancesNetworkInterface();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS = $m[0];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_DEVICE_INDEX = $m[3];
        self::$SCHEMA_GROUPS = $m[4];
        self::$SCHEMA_IPV6_ADDRESS_COUNT = $m[5];
        self::$SCHEMA_IPV6_ADDRESSES = $m[6];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[7];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[8];
        self::$SCHEMA_PRIVATE_IP_ADDRESS_CONFIGS = $m[9];
        self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT = $m[10];
        self::$SCHEMA_SUBNET_ID = $m[11];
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
        if (isset($this->associatePublicIpAddress)) {
            $serializer->serializeBoolean(self::$SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS, $this->associatePublicIpAddress, 0);
        }
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->deviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_DEVICE_INDEX, $this->deviceIndex, 3);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 4);
        }
        if (isset($this->ipv6AddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_ADDRESS_COUNT, $this->ipv6AddressCount, 5);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 6);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 7);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 8);
        }
        if (isset($this->privateIpAddressConfigs)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESS_CONFIGS, $this->privateIpAddressConfigs, 9);
        }
        if (isset($this->secondaryPrivateIpAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT, $this->secondaryPrivateIpAddressCount, 10);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associatePublicIpAddress,
            1 => $this->deleteOnTermination,
            2 => $this->description,
            3 => $this->deviceIndex,
            4 => $this->groups,
            5 => $this->ipv6AddressCount,
            6 => $this->ipv6Addresses,
            7 => $this->networkInterfaceId,
            8 => $this->privateIpAddress,
            9 => $this->privateIpAddressConfigs,
            10 => $this->secondaryPrivateIpAddressCount,
            11 => $this->subnetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associatePublicIpAddress,
            $this->deleteOnTermination,
            $this->description,
            $this->deviceIndex,
            $this->groups,
            $this->ipv6AddressCount,
            $this->ipv6Addresses,
            $this->networkInterfaceId,
            $this->privateIpAddress,
            $this->privateIpAddressConfigs,
            $this->secondaryPrivateIpAddressCount,
            $this->subnetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
