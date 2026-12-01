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
 * The parameters for a network interface.
 */
final class LaunchTemplateInstanceNetworkInterfaceSpecificationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateInstanceNetworkInterfaceSpecificationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATE_CARRIER_IP_ADDRESS;
    private static Schema $SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_DEVICE_INDEX;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_INTERFACE_TYPE;
    private static Schema $SCHEMA_IPV6_ADDRESS_COUNT;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_NETWORK_CARD_INDEX;
    private static Schema $SCHEMA_IPV4_PREFIXES;
    private static Schema $SCHEMA_IPV4_PREFIX_COUNT;
    private static Schema $SCHEMA_IPV6_PREFIXES;
    private static Schema $SCHEMA_IPV6_PREFIX_COUNT;
    private static Schema $SCHEMA_PRIMARY_IPV6;
    private static Schema $SCHEMA_ENA_SRD_SPECIFICATION;
    private static Schema $SCHEMA_CONNECTION_TRACKING_SPECIFICATION;
    private static Schema $SCHEMA_ENA_QUEUE_COUNT;

    /**
     * @param ?bool $associateCarrierIpAddress Associates a Carrier IP address with eth0 for a new network interface. Use
     *        this option when you launch an instance in a Wavelength Zone and want to associate a Carrier IP address with
     * the
     *        network interface. For more information about Carrier IP addresses, see Carrier IP addresses in the Wavelength
     *        Developer Guide.
     * @param ?bool $associatePublicIpAddress Associates a public IPv4 address with eth0 for a new network interface. Amazon
     *        Web Services charges for all public IPv4 addresses, including public IPv4 addresses associated with running
     * instances
     *        and Elastic IP addresses. For more information, see the Public IPv4 Address tab on the Amazon VPC pricing
     * page.
     * @param ?bool $deleteOnTermination Indicates whether the network interface is deleted when the instance is terminated.
     * @param ?string $description A description for the network interface.
     * @param ?int $deviceIndex The device index for the network interface attachment. The primary network interface has a
     *        device index of 0. Each network interface is of type interface, you must specify a device index. If you create
     * a
     *        launch template that includes secondary network interfaces but not a primary network interface, then you must
     * add a
     *        primary network interface as a launch parameter when you launch an instance from the template.
     * @param list<string>|null $groups
     * @param ?string $interfaceType The type of network interface. To create an Elastic Fabric Adapter (EFA), specify efa
     *        or efa. For more information, see Elastic Fabric Adapter for AI/ML and HPC workloads on Amazon EC2 in the
     * Amazon EC2
     *        User Guide. If you are not creating an EFA, specify interface or omit this parameter. If you specify efa-only,
     * do not
     *        assign any IP addresses to the network interface. EFA-only network interfaces do not support IP addresses.
     * Valid
     *        values: interface | efa | efa-only
     * @param ?int $ipv6AddressCount The number of IPv6 addresses to assign to a network interface. Amazon EC2 automatically
     *        selects the IPv6 addresses from the subnet range. You can't use this option if specifying specific IPv6
     * addresses.
     * @param list<\Aws\Services\Ec2\Shape\InstanceIpv6AddressRequest>|null $ipv6Addresses
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?string $privateIpAddress The primary private IPv4 address of the network interface.
     * @param list<\Aws\Services\Ec2\Shape\PrivateIpAddressSpecification>|null $privateIpAddresses
     * @param ?int $secondaryPrivateIpAddressCount The number of secondary private IPv4 addresses to assign to a network
     *        interface.
     * @param ?string $subnetId The ID of the subnet for the network interface.
     * @param ?int $networkCardIndex The index of the network card. Some instance types support multiple network cards. The
     *        primary network interface must be assigned to network card index 0. The default is network card index 0.
     * @param list<\Aws\Services\Ec2\Shape\Ipv4PrefixSpecificationRequest>|null $ipv4Prefixes
     * @param ?int $ipv4PrefixCount The number of IPv4 prefixes to be automatically assigned to the network interface. You
     *        cannot use this option if you use the Ipv4Prefix option.
     * @param list<\Aws\Services\Ec2\Shape\Ipv6PrefixSpecificationRequest>|null $ipv6Prefixes
     * @param ?int $ipv6PrefixCount The number of IPv6 prefixes to be automatically assigned to the network interface. You
     *        cannot use this option if you use the Ipv6Prefix option.
     * @param ?bool $primaryIpv6 The primary IPv6 address of the network interface. When you enable an IPv6 GUA address to
     *        be a primary IPv6, the first IPv6 GUA will be made the primary IPv6 address until the instance is terminated
     * or the
     *        network interface is detached. For more information about primary IPv6 addresses, see RunInstances.
     * @param ?EnaSrdSpecificationRequest $enaSrdSpecification Configure ENA Express settings for your launch template.
     * @param ?ConnectionTrackingSpecificationRequest $connectionTrackingSpecification A security group connection tracking
     *        specification that enables you to set the timeout for connection tracking on an Elastic network interface. For
     * more
     *        information, see Idle connection tracking timeout in the Amazon EC2 User Guide.
     * @param ?int $enaQueueCount The number of ENA queues to be created with the instance.
     */
    public function __construct(
        public readonly ?bool $associateCarrierIpAddress = null,
        public readonly ?bool $associatePublicIpAddress = null,
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?string $description = null,
        public readonly ?int $deviceIndex = null,
        public readonly ?array $groups = null,
        public readonly ?string $interfaceType = null,
        public readonly ?int $ipv6AddressCount = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?int $secondaryPrivateIpAddressCount = null,
        public readonly ?string $subnetId = null,
        public readonly ?int $networkCardIndex = null,
        public readonly ?array $ipv4Prefixes = null,
        public readonly ?int $ipv4PrefixCount = null,
        public readonly ?array $ipv6Prefixes = null,
        public readonly ?int $ipv6PrefixCount = null,
        public readonly ?bool $primaryIpv6 = null,
        public readonly ?EnaSrdSpecificationRequest $enaSrdSpecification = null,
        public readonly ?ConnectionTrackingSpecificationRequest $connectionTrackingSpecification = null,
        public readonly ?int $enaQueueCount = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplateInstanceNetworkInterfaceSpecificationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATE_CARRIER_IP_ADDRESS = $m[0];
        self::$SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS = $m[1];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_DEVICE_INDEX = $m[4];
        self::$SCHEMA_GROUPS = $m[5];
        self::$SCHEMA_INTERFACE_TYPE = $m[6];
        self::$SCHEMA_IPV6_ADDRESS_COUNT = $m[7];
        self::$SCHEMA_IPV6_ADDRESSES = $m[8];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[9];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[10];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[11];
        self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT = $m[12];
        self::$SCHEMA_SUBNET_ID = $m[13];
        self::$SCHEMA_NETWORK_CARD_INDEX = $m[14];
        self::$SCHEMA_IPV4_PREFIXES = $m[15];
        self::$SCHEMA_IPV4_PREFIX_COUNT = $m[16];
        self::$SCHEMA_IPV6_PREFIXES = $m[17];
        self::$SCHEMA_IPV6_PREFIX_COUNT = $m[18];
        self::$SCHEMA_PRIMARY_IPV6 = $m[19];
        self::$SCHEMA_ENA_SRD_SPECIFICATION = $m[20];
        self::$SCHEMA_CONNECTION_TRACKING_SPECIFICATION = $m[21];
        self::$SCHEMA_ENA_QUEUE_COUNT = $m[22];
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
        if (isset($this->associateCarrierIpAddress)) {
            $serializer->serializeBoolean(self::$SCHEMA_ASSOCIATE_CARRIER_IP_ADDRESS, $this->associateCarrierIpAddress, 0);
        }
        if (isset($this->associatePublicIpAddress)) {
            $serializer->serializeBoolean(self::$SCHEMA_ASSOCIATE_PUBLIC_IP_ADDRESS, $this->associatePublicIpAddress, 1);
        }
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->deviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_DEVICE_INDEX, $this->deviceIndex, 4);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 5);
        }
        if (isset($this->interfaceType)) {
            $serializer->serializeString(self::$SCHEMA_INTERFACE_TYPE, $this->interfaceType, 6);
        }
        if (isset($this->ipv6AddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_ADDRESS_COUNT, $this->ipv6AddressCount, 7);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 8);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 9);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 10);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 11);
        }
        if (isset($this->secondaryPrivateIpAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT, $this->secondaryPrivateIpAddressCount, 12);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 13);
        }
        if (isset($this->networkCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_NETWORK_CARD_INDEX, $this->networkCardIndex, 14);
        }
        if (isset($this->ipv4Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_PREFIXES, $this->ipv4Prefixes, 15);
        }
        if (isset($this->ipv4PrefixCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_PREFIX_COUNT, $this->ipv4PrefixCount, 16);
        }
        if (isset($this->ipv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_PREFIXES, $this->ipv6Prefixes, 17);
        }
        if (isset($this->ipv6PrefixCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_PREFIX_COUNT, $this->ipv6PrefixCount, 18);
        }
        if (isset($this->primaryIpv6)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRIMARY_IPV6, $this->primaryIpv6, 19);
        }
        if (isset($this->enaSrdSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_ENA_SRD_SPECIFICATION, $this->enaSrdSpecification, 20);
        }
        if (isset($this->connectionTrackingSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_TRACKING_SPECIFICATION, $this->connectionTrackingSpecification, 21);
        }
        if (isset($this->enaQueueCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ENA_QUEUE_COUNT, $this->enaQueueCount, 22);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associateCarrierIpAddress,
            1 => $this->associatePublicIpAddress,
            2 => $this->deleteOnTermination,
            3 => $this->description,
            4 => $this->deviceIndex,
            5 => $this->groups,
            6 => $this->interfaceType,
            7 => $this->ipv6AddressCount,
            8 => $this->ipv6Addresses,
            9 => $this->networkInterfaceId,
            10 => $this->privateIpAddress,
            11 => $this->privateIpAddresses,
            12 => $this->secondaryPrivateIpAddressCount,
            13 => $this->subnetId,
            14 => $this->networkCardIndex,
            15 => $this->ipv4Prefixes,
            16 => $this->ipv4PrefixCount,
            17 => $this->ipv6Prefixes,
            18 => $this->ipv6PrefixCount,
            19 => $this->primaryIpv6,
            20 => $this->enaSrdSpecification,
            21 => $this->connectionTrackingSpecification,
            22 => $this->enaQueueCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associateCarrierIpAddress,
            $this->associatePublicIpAddress,
            $this->deleteOnTermination,
            $this->description,
            $this->deviceIndex,
            $this->groups,
            $this->interfaceType,
            $this->ipv6AddressCount,
            $this->ipv6Addresses,
            $this->networkInterfaceId,
            $this->privateIpAddress,
            $this->privateIpAddresses,
            $this->secondaryPrivateIpAddressCount,
            $this->subnetId,
            $this->networkCardIndex,
            $this->ipv4Prefixes,
            $this->ipv4PrefixCount,
            $this->ipv6Prefixes,
            $this->ipv6PrefixCount,
            $this->primaryIpv6,
            $this->enaSrdSpecification,
            $this->connectionTrackingSpecification,
            $this->enaQueueCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
