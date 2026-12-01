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
 * Describes a network interface.
 */
final class NetworkInterface implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkInterface';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION;
    private static Schema $SCHEMA_ATTACHMENT;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_CONNECTION_TRACKING_CONFIGURATION;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_INTERFACE_TYPE;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_MAC_ADDRESS;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_PUBLIC_DNS_NAME;
    private static Schema $SCHEMA_PUBLIC_IP_DNS_NAME_OPTIONS;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_IPV4_PREFIXES;
    private static Schema $SCHEMA_IPV6_PREFIXES;
    private static Schema $SCHEMA_REQUESTER_ID;
    private static Schema $SCHEMA_REQUESTER_MANAGED;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_TAG_SET;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_DENY_ALL_IGW_TRAFFIC;
    private static Schema $SCHEMA_IPV6_NATIVE;
    private static Schema $SCHEMA_IPV6_ADDRESS;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_ASSOCIATED_SUBNETS;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?NetworkInterfaceType $interfaceType;
    public readonly ?NetworkInterfaceStatus $status;

    /**
     * @param ?NetworkInterfaceAssociation $association The association information for an Elastic IP address (IPv4)
     *        associated with the network interface.
     * @param ?NetworkInterfaceAttachment $attachment The network interface attachment.
     * @param ?string $availabilityZone The Availability Zone.
     * @param ?ConnectionTrackingConfiguration $connectionTrackingConfiguration A security group connection tracking
     *        configuration that enables you to set the timeout for connection tracking on an Elastic network interface. For
     * more
     *        information, see Connection tracking timeouts in the Amazon EC2 User Guide.
     * @param ?string $description A description.
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $groups
     * @param ?NetworkInterfaceType $interfaceType The type of network interface.
     * @param list<\Aws\Services\Ec2\Shape\NetworkInterfaceIpv6Address>|null $ipv6Addresses
     * @param ?string $macAddress The MAC address.
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost.
     * @param ?string $ownerId The Amazon Web Services account ID of the owner of the network interface.
     * @param ?string $privateDnsName The private hostname. For more information, see EC2 instance hostnames, DNS names, and
     *        domains in the Amazon EC2 User Guide.
     * @param ?string $publicDnsName A public hostname. For more information, see EC2 instance hostnames, DNS names, and
     *        domains in the Amazon EC2 User Guide.
     * @param ?PublicIpDnsNameOptions $publicIpDnsNameOptions Public hostname type options. For more information, see EC2
     *        instance hostnames, DNS names, and domains in the Amazon EC2 User Guide.
     * @param ?string $privateIpAddress The IPv4 address of the network interface within the subnet.
     * @param list<\Aws\Services\Ec2\Shape\NetworkInterfacePrivateIpAddress>|null $privateIpAddresses
     * @param list<\Aws\Services\Ec2\Shape\Ipv4PrefixSpecification>|null $ipv4Prefixes
     * @param list<\Aws\Services\Ec2\Shape\Ipv6PrefixSpecification>|null $ipv6Prefixes
     * @param ?string $requesterId The alias or Amazon Web Services account ID of the principal or service that created the
     *        network interface.
     * @param ?bool $requesterManaged Indicates whether the network interface is being managed by Amazon Web Services.
     * @param ?bool $sourceDestCheck Indicates whether source/destination checking is enabled.
     * @param ?NetworkInterfaceStatus $status The status of the network interface.
     * @param ?string $subnetId The ID of the subnet.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tagSet
     * @param ?string $vpcId The ID of the VPC.
     * @param ?bool $denyAllIgwTraffic Indicates whether a network interface with an IPv6 address is unreachable from the
     *        public internet. If the value is true, inbound traffic from the internet is dropped and you cannot assign an
     * elastic
     *        IP address to the network interface. The network interface is reachable from peered VPCs and resources
     * connected
     *        through a transit gateway, including on-premises networks.
     * @param ?bool $ipv6Native Indicates whether this is an IPv6 only network interface.
     * @param ?string $ipv6Address The IPv6 globally unique address associated with the network interface.
     * @param ?OperatorResponse $operator The service provider that manages the network interface.
     * @param list<string>|null $associatedSubnets
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     */
    public function __construct(
        public readonly ?NetworkInterfaceAssociation $association = null,
        public readonly ?NetworkInterfaceAttachment $attachment = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?ConnectionTrackingConfiguration $connectionTrackingConfiguration = null,
        public readonly ?string $description = null,
        public readonly ?array $groups = null,
        NetworkInterfaceType|string|null $interfaceType = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?string $macAddress = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $privateDnsName = null,
        public readonly ?string $publicDnsName = null,
        public readonly ?PublicIpDnsNameOptions $publicIpDnsNameOptions = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?array $ipv4Prefixes = null,
        public readonly ?array $ipv6Prefixes = null,
        public readonly ?string $requesterId = null,
        public readonly ?bool $requesterManaged = null,
        public readonly ?bool $sourceDestCheck = null,
        NetworkInterfaceStatus|string|null $status = null,
        public readonly ?string $subnetId = null,
        public readonly ?array $tagSet = null,
        public readonly ?string $vpcId = null,
        public readonly ?bool $denyAllIgwTraffic = null,
        public readonly ?bool $ipv6Native = null,
        public readonly ?string $ipv6Address = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?array $associatedSubnets = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->interfaceType = $interfaceType === null || $interfaceType instanceof NetworkInterfaceType ? $interfaceType : NetworkInterfaceType::fromValue($interfaceType);
        $this->status = $status === null || $status instanceof NetworkInterfaceStatus ? $status : NetworkInterfaceStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::networkInterface();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION = $m[0];
        self::$SCHEMA_ATTACHMENT = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[2];
        self::$SCHEMA_CONNECTION_TRACKING_CONFIGURATION = $m[3];
        self::$SCHEMA_DESCRIPTION = $m[4];
        self::$SCHEMA_GROUPS = $m[5];
        self::$SCHEMA_INTERFACE_TYPE = $m[6];
        self::$SCHEMA_IPV6_ADDRESSES = $m[7];
        self::$SCHEMA_MAC_ADDRESS = $m[8];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[9];
        self::$SCHEMA_OUTPOST_ARN = $m[10];
        self::$SCHEMA_OWNER_ID = $m[11];
        self::$SCHEMA_PRIVATE_DNS_NAME = $m[12];
        self::$SCHEMA_PUBLIC_DNS_NAME = $m[13];
        self::$SCHEMA_PUBLIC_IP_DNS_NAME_OPTIONS = $m[14];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[15];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[16];
        self::$SCHEMA_IPV4_PREFIXES = $m[17];
        self::$SCHEMA_IPV6_PREFIXES = $m[18];
        self::$SCHEMA_REQUESTER_ID = $m[19];
        self::$SCHEMA_REQUESTER_MANAGED = $m[20];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[21];
        self::$SCHEMA_STATUS = $m[22];
        self::$SCHEMA_SUBNET_ID = $m[23];
        self::$SCHEMA_TAG_SET = $m[24];
        self::$SCHEMA_VPC_ID = $m[25];
        self::$SCHEMA_DENY_ALL_IGW_TRAFFIC = $m[26];
        self::$SCHEMA_IPV6_NATIVE = $m[27];
        self::$SCHEMA_IPV6_ADDRESS = $m[28];
        self::$SCHEMA_OPERATOR = $m[29];
        self::$SCHEMA_ASSOCIATED_SUBNETS = $m[30];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[31];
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
        if (isset($this->association)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSOCIATION, $this->association, 0);
        }
        if (isset($this->attachment)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTACHMENT, $this->attachment, 1);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 2);
        }
        if (isset($this->connectionTrackingConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_TRACKING_CONFIGURATION, $this->connectionTrackingConfiguration, 3);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 4);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 5);
        }
        if (isset($this->interfaceType)) {
            $serializer->serializeString(self::$SCHEMA_INTERFACE_TYPE, $this->interfaceType->value, 6);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 7);
        }
        if (isset($this->macAddress)) {
            $serializer->serializeString(self::$SCHEMA_MAC_ADDRESS, $this->macAddress, 8);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 9);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 10);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 11);
        }
        if (isset($this->privateDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME, $this->privateDnsName, 12);
        }
        if (isset($this->publicDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_DNS_NAME, $this->publicDnsName, 13);
        }
        if (isset($this->publicIpDnsNameOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_PUBLIC_IP_DNS_NAME_OPTIONS, $this->publicIpDnsNameOptions, 14);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 15);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 16);
        }
        if (isset($this->ipv4Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_PREFIXES, $this->ipv4Prefixes, 17);
        }
        if (isset($this->ipv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_PREFIXES, $this->ipv6Prefixes, 18);
        }
        if (isset($this->requesterId)) {
            $serializer->serializeString(self::$SCHEMA_REQUESTER_ID, $this->requesterId, 19);
        }
        if (isset($this->requesterManaged)) {
            $serializer->serializeBoolean(self::$SCHEMA_REQUESTER_MANAGED, $this->requesterManaged, 20);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeBoolean(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 21);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 22);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 23);
        }
        if (isset($this->tagSet)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SET, $this->tagSet, 24);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 25);
        }
        if (isset($this->denyAllIgwTraffic)) {
            $serializer->serializeBoolean(self::$SCHEMA_DENY_ALL_IGW_TRAFFIC, $this->denyAllIgwTraffic, 26);
        }
        if (isset($this->ipv6Native)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPV6_NATIVE, $this->ipv6Native, 27);
        }
        if (isset($this->ipv6Address)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_ADDRESS, $this->ipv6Address, 28);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 29);
        }
        if (isset($this->associatedSubnets)) {
            $serializer->serializeList(self::$SCHEMA_ASSOCIATED_SUBNETS, $this->associatedSubnets, 30);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 31);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->association,
            1 => $this->attachment,
            2 => $this->availabilityZone,
            3 => $this->connectionTrackingConfiguration,
            4 => $this->description,
            5 => $this->groups,
            6 => $this->interfaceType,
            7 => $this->ipv6Addresses,
            8 => $this->macAddress,
            9 => $this->networkInterfaceId,
            10 => $this->outpostArn,
            11 => $this->ownerId,
            12 => $this->privateDnsName,
            13 => $this->publicDnsName,
            14 => $this->publicIpDnsNameOptions,
            15 => $this->privateIpAddress,
            16 => $this->privateIpAddresses,
            17 => $this->ipv4Prefixes,
            18 => $this->ipv6Prefixes,
            19 => $this->requesterId,
            20 => $this->requesterManaged,
            21 => $this->sourceDestCheck,
            22 => $this->status,
            23 => $this->subnetId,
            24 => $this->tagSet,
            25 => $this->vpcId,
            26 => $this->denyAllIgwTraffic,
            27 => $this->ipv6Native,
            28 => $this->ipv6Address,
            29 => $this->operator,
            30 => $this->associatedSubnets,
            31 => $this->availabilityZoneId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->association,
            $this->attachment,
            $this->availabilityZone,
            $this->connectionTrackingConfiguration,
            $this->description,
            $this->groups,
            $this->interfaceType,
            $this->ipv6Addresses,
            $this->macAddress,
            $this->networkInterfaceId,
            $this->outpostArn,
            $this->ownerId,
            $this->privateDnsName,
            $this->publicDnsName,
            $this->publicIpDnsNameOptions,
            $this->privateIpAddress,
            $this->privateIpAddresses,
            $this->ipv4Prefixes,
            $this->ipv6Prefixes,
            $this->requesterId,
            $this->requesterManaged,
            $this->sourceDestCheck,
            $this->status,
            $this->subnetId,
            $this->tagSet,
            $this->vpcId,
            $this->denyAllIgwTraffic,
            $this->ipv6Native,
            $this->ipv6Address,
            $this->operator,
            $this->associatedSubnets,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
