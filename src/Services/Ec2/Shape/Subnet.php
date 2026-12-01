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
 * Describes a subnet.
 */
final class Subnet implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Subnet';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_ENABLE_LNI_AT_DEVICE_INDEX;
    private static Schema $SCHEMA_MAP_CUSTOMER_OWNED_IP_ON_LAUNCH;
    private static Schema $SCHEMA_CUSTOMER_OWNED_IPV4_POOL;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_ASSIGN_IPV6_ADDRESS_ON_CREATION;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION_SET;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SUBNET_ARN;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_ENABLE_DNS64;
    private static Schema $SCHEMA_IPV6_NATIVE;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME_OPTIONS_ON_LAUNCH;
    private static Schema $SCHEMA_BLOCK_PUBLIC_ACCESS_STATES;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_NETWORK_FIREWALL_CONNECTIVITY_TYPE;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_AVAILABLE_IP_ADDRESS_COUNT;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_DEFAULT_FOR_AZ;
    private static Schema $SCHEMA_MAP_PUBLIC_IP_ON_LAUNCH;

    public readonly ?NetworkFirewallConnectivityType $networkFirewallConnectivityType;
    public readonly ?SubnetState $state;

    /**
     * @param ?string $availabilityZoneId The AZ ID of the subnet.
     * @param ?int $enableLniAtDeviceIndex Indicates the device position for local network interfaces in this subnet. For
     *        example, 1 indicates local network interfaces in this subnet are the secondary network interface (eth1).
     * @param ?bool $mapCustomerOwnedIpOnLaunch Indicates whether a network interface created in this subnet (including a
     *        network interface created by RunInstances) receives a customer-owned IPv4 address.
     * @param ?string $customerOwnedIpv4Pool The customer-owned IPv4 address pool associated with the subnet.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the subnet.
     * @param ?bool $assignIpv6AddressOnCreation Indicates whether a network interface created in this subnet (including a
     *        network interface created by RunInstances) receives an IPv6 address.
     * @param list<\Aws\Services\Ec2\Shape\SubnetIpv6CidrBlockAssociation>|null $ipv6CidrBlockAssociationSet
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $subnetArn The Amazon Resource Name (ARN) of the subnet.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost.
     * @param ?bool $enableDns64 Indicates whether DNS queries made to the Amazon-provided DNS Resolver in this subnet
     *        should return synthetic IPv6 addresses for IPv4-only destinations.
     * @param ?bool $ipv6Native Indicates whether this is an IPv6 only subnet.
     * @param ?PrivateDnsNameOptionsOnLaunch $privateDnsNameOptionsOnLaunch The type of hostnames to assign to instances in
     *        the subnet at launch. An instance hostname is based on the IPv4 address or ID of the instance.
     * @param ?BlockPublicAccessStates $blockPublicAccessStates The state of VPC Block Public Access (BPA).
     * @param ?string $type Indicates if this is a subnet used with Amazon Elastic VMware Service (EVS). Possible values are
     *        Elastic VMware Service or no value. For more information about Amazon EVS, see Amazon Elastic VMware Service
     * API
     *        Reference .
     * @param ?NetworkFirewallConnectivityType $networkFirewallConnectivityType The internet connectivity treatment that the
     *        Automated Internet Firewall applies to the subnet. The response includes this value only if the subnet is in a
     * VPC
     *        that has a firewall. Possible values: az-unsupported: The firewall doesn't support the subnet's Availability
     * Zone, so
     *        it doesn't inspect traffic for the subnet. bidirectional: Provides bidirectional internet connectivity to
     * every
     *        network interface that has a public IP association. Any network interface without a public IP cannot
     * communicate with
     *        the internet unless a NAT device is explicitly inserted in the path. All inbound and outbound traffic is
     * inspected
     *        against your firewall rules. exclude: The firewall doesn't inspect traffic for the subnet. The subnet bypasses
     * the
     *        firewall, and its traffic passes directly through the internet gateway. flexible: Sets the connectivity for
     * each
     *        network interface in the subnet based on whether it is associated with a public IP address. A network
     * interface with
     *        a public IP address gets bidirectional internet connectivity. A network interface without a public IP address
     * gets
     *        outbound-only connectivity. All traffic is inspected against your firewall rules. outbound-only: Provides
     * egress-only
     *        connectivity for all network interfaces in the subnet. All outbound traffic and inbound responses are
     * inspected
     *        against your firewall rules. Unsolicited inbound connections are dropped. For IPv4 traffic, the firewall
     * performs
     *        NAT.
     * @param ?string $subnetId The ID of the subnet.
     * @param ?SubnetState $state The current state of the subnet. failed: The underlying infrastructure to support the
     *        subnet failed to provision as expected. failed-insufficient-capacity: The underlying infrastructure to support
     * the
     *        subnet failed to provision due to a shortage of EC2 instance capacity.
     * @param ?string $vpcId The ID of the VPC the subnet is in.
     * @param ?string $cidrBlock The IPv4 CIDR block assigned to the subnet.
     * @param ?int $availableIpAddressCount The number of unused private IPv4 addresses in the subnet. The IPv4 addresses
     *        for any stopped instances are considered unavailable.
     * @param ?string $availabilityZone The Availability Zone of the subnet.
     * @param ?bool $defaultForAz Indicates whether this is the default subnet for the Availability Zone.
     * @param ?bool $mapPublicIpOnLaunch Indicates whether instances launched in this subnet receive a public IPv4 address.
     *        Amazon Web Services charges for all public IPv4 addresses, including public IPv4 addresses associated with
     * running
     *        instances and Elastic IP addresses. For more information, see the Public IPv4 Address tab on the Amazon VPC
     * pricing
     *        page.
     */
    public function __construct(
        public readonly ?string $availabilityZoneId = null,
        public readonly ?int $enableLniAtDeviceIndex = null,
        public readonly ?bool $mapCustomerOwnedIpOnLaunch = null,
        public readonly ?string $customerOwnedIpv4Pool = null,
        public readonly ?string $ownerId = null,
        public readonly ?bool $assignIpv6AddressOnCreation = null,
        public readonly ?array $ipv6CidrBlockAssociationSet = null,
        public readonly ?array $tags = null,
        public readonly ?string $subnetArn = null,
        public readonly ?string $outpostArn = null,
        public readonly ?bool $enableDns64 = null,
        public readonly ?bool $ipv6Native = null,
        public readonly ?PrivateDnsNameOptionsOnLaunch $privateDnsNameOptionsOnLaunch = null,
        public readonly ?BlockPublicAccessStates $blockPublicAccessStates = null,
        public readonly ?string $type = null,
        NetworkFirewallConnectivityType|string|null $networkFirewallConnectivityType = null,
        public readonly ?string $subnetId = null,
        SubnetState|string|null $state = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $cidrBlock = null,
        public readonly ?int $availableIpAddressCount = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?bool $defaultForAz = null,
        public readonly ?bool $mapPublicIpOnLaunch = null
    ) {
        $this->networkFirewallConnectivityType = $networkFirewallConnectivityType === null || $networkFirewallConnectivityType instanceof NetworkFirewallConnectivityType ? $networkFirewallConnectivityType : NetworkFirewallConnectivityType::fromValue($networkFirewallConnectivityType);
        $this->state = $state === null || $state instanceof SubnetState ? $state : SubnetState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::subnet();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[0];
        self::$SCHEMA_ENABLE_LNI_AT_DEVICE_INDEX = $m[1];
        self::$SCHEMA_MAP_CUSTOMER_OWNED_IP_ON_LAUNCH = $m[2];
        self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_ASSIGN_IPV6_ADDRESS_ON_CREATION = $m[5];
        self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION_SET = $m[6];
        self::$SCHEMA_TAGS = $m[7];
        self::$SCHEMA_SUBNET_ARN = $m[8];
        self::$SCHEMA_OUTPOST_ARN = $m[9];
        self::$SCHEMA_ENABLE_DNS64 = $m[10];
        self::$SCHEMA_IPV6_NATIVE = $m[11];
        self::$SCHEMA_PRIVATE_DNS_NAME_OPTIONS_ON_LAUNCH = $m[12];
        self::$SCHEMA_BLOCK_PUBLIC_ACCESS_STATES = $m[13];
        self::$SCHEMA_TYPE = $m[14];
        self::$SCHEMA_NETWORK_FIREWALL_CONNECTIVITY_TYPE = $m[15];
        self::$SCHEMA_SUBNET_ID = $m[16];
        self::$SCHEMA_STATE = $m[17];
        self::$SCHEMA_VPC_ID = $m[18];
        self::$SCHEMA_CIDR_BLOCK = $m[19];
        self::$SCHEMA_AVAILABLE_IP_ADDRESS_COUNT = $m[20];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[21];
        self::$SCHEMA_DEFAULT_FOR_AZ = $m[22];
        self::$SCHEMA_MAP_PUBLIC_IP_ON_LAUNCH = $m[23];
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
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 0);
        }
        if (isset($this->enableLniAtDeviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_ENABLE_LNI_AT_DEVICE_INDEX, $this->enableLniAtDeviceIndex, 1);
        }
        if (isset($this->mapCustomerOwnedIpOnLaunch)) {
            $serializer->serializeBoolean(self::$SCHEMA_MAP_CUSTOMER_OWNED_IP_ON_LAUNCH, $this->mapCustomerOwnedIpOnLaunch, 2);
        }
        if (isset($this->customerOwnedIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL, $this->customerOwnedIpv4Pool, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->assignIpv6AddressOnCreation)) {
            $serializer->serializeBoolean(self::$SCHEMA_ASSIGN_IPV6_ADDRESS_ON_CREATION, $this->assignIpv6AddressOnCreation, 5);
        }
        if (isset($this->ipv6CidrBlockAssociationSet)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_CIDR_BLOCK_ASSOCIATION_SET, $this->ipv6CidrBlockAssociationSet, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
        if (isset($this->subnetArn)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ARN, $this->subnetArn, 8);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 9);
        }
        if (isset($this->enableDns64)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_DNS64, $this->enableDns64, 10);
        }
        if (isset($this->ipv6Native)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPV6_NATIVE, $this->ipv6Native, 11);
        }
        if (isset($this->privateDnsNameOptionsOnLaunch)) {
            $serializer->serializeStruct(self::$SCHEMA_PRIVATE_DNS_NAME_OPTIONS_ON_LAUNCH, $this->privateDnsNameOptionsOnLaunch, 12);
        }
        if (isset($this->blockPublicAccessStates)) {
            $serializer->serializeStruct(self::$SCHEMA_BLOCK_PUBLIC_ACCESS_STATES, $this->blockPublicAccessStates, 13);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type, 14);
        }
        if (isset($this->networkFirewallConnectivityType)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_FIREWALL_CONNECTIVITY_TYPE, $this->networkFirewallConnectivityType->value, 15);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 16);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 17);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 18);
        }
        if (isset($this->cidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_BLOCK, $this->cidrBlock, 19);
        }
        if (isset($this->availableIpAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_AVAILABLE_IP_ADDRESS_COUNT, $this->availableIpAddressCount, 20);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 21);
        }
        if (isset($this->defaultForAz)) {
            $serializer->serializeBoolean(self::$SCHEMA_DEFAULT_FOR_AZ, $this->defaultForAz, 22);
        }
        if (isset($this->mapPublicIpOnLaunch)) {
            $serializer->serializeBoolean(self::$SCHEMA_MAP_PUBLIC_IP_ON_LAUNCH, $this->mapPublicIpOnLaunch, 23);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZoneId,
            1 => $this->enableLniAtDeviceIndex,
            2 => $this->mapCustomerOwnedIpOnLaunch,
            3 => $this->customerOwnedIpv4Pool,
            4 => $this->ownerId,
            5 => $this->assignIpv6AddressOnCreation,
            6 => $this->ipv6CidrBlockAssociationSet,
            7 => $this->tags,
            8 => $this->subnetArn,
            9 => $this->outpostArn,
            10 => $this->enableDns64,
            11 => $this->ipv6Native,
            12 => $this->privateDnsNameOptionsOnLaunch,
            13 => $this->blockPublicAccessStates,
            14 => $this->type,
            15 => $this->networkFirewallConnectivityType,
            16 => $this->subnetId,
            17 => $this->state,
            18 => $this->vpcId,
            19 => $this->cidrBlock,
            20 => $this->availableIpAddressCount,
            21 => $this->availabilityZone,
            22 => $this->defaultForAz,
            23 => $this->mapPublicIpOnLaunch,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZoneId,
            $this->enableLniAtDeviceIndex,
            $this->mapCustomerOwnedIpOnLaunch,
            $this->customerOwnedIpv4Pool,
            $this->ownerId,
            $this->assignIpv6AddressOnCreation,
            $this->ipv6CidrBlockAssociationSet,
            $this->tags,
            $this->subnetArn,
            $this->outpostArn,
            $this->enableDns64,
            $this->ipv6Native,
            $this->privateDnsNameOptionsOnLaunch,
            $this->blockPublicAccessStates,
            $this->type,
            $this->networkFirewallConnectivityType,
            $this->subnetId,
            $this->state,
            $this->vpcId,
            $this->cidrBlock,
            $this->availableIpAddressCount,
            $this->availabilityZone,
            $this->defaultForAz,
            $this->mapPublicIpOnLaunch
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
