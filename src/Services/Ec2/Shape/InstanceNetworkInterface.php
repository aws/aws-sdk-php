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
final class InstanceNetworkInterface implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceNetworkInterface';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATION;
    private static Schema $SCHEMA_ATTACHMENT;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_MAC_ADDRESS;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PRIVATE_DNS_NAME;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_SOURCE_DEST_CHECK;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_INTERFACE_TYPE;
    private static Schema $SCHEMA_IPV4_PREFIXES;
    private static Schema $SCHEMA_IPV6_PREFIXES;
    private static Schema $SCHEMA_CONNECTION_TRACKING_CONFIGURATION;
    private static Schema $SCHEMA_OPERATOR;

    public readonly ?NetworkInterfaceStatus $status;

    /**
     * @param ?InstanceNetworkInterfaceAssociation $association The association information for an Elastic IPv4 associated
     *        with the network interface.
     * @param ?InstanceNetworkInterfaceAttachment $attachment The network interface attachment.
     * @param ?string $description The description.
     * @param list<\Aws\Services\Ec2\Shape\GroupIdentifier>|null $groups
     * @param list<\Aws\Services\Ec2\Shape\InstanceIpv6Address>|null $ipv6Addresses
     * @param ?string $macAddress The MAC address.
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?string $ownerId The ID of the Amazon Web Services account that created the network interface.
     * @param ?string $privateDnsName The private DNS name.
     * @param ?string $privateIpAddress The IPv4 address of the network interface within the subnet.
     * @param list<\Aws\Services\Ec2\Shape\InstancePrivateIpAddress>|null $privateIpAddresses
     * @param ?bool $sourceDestCheck Indicates whether source/destination checking is enabled.
     * @param ?NetworkInterfaceStatus $status The status of the network interface.
     * @param ?string $subnetId The ID of the subnet.
     * @param ?string $vpcId The ID of the VPC.
     * @param ?string $interfaceType The type of network interface. Valid values: interface | efa | efa-only | evs | trunk
     * @param list<\Aws\Services\Ec2\Shape\InstanceIpv4Prefix>|null $ipv4Prefixes
     * @param list<\Aws\Services\Ec2\Shape\InstanceIpv6Prefix>|null $ipv6Prefixes
     * @param ?ConnectionTrackingSpecificationResponse $connectionTrackingConfiguration A security group connection tracking
     *        configuration that enables you to set the timeout for connection tracking on an Elastic network interface. For
     * more
     *        information, see Connection tracking timeouts in the Amazon EC2 User Guide.
     * @param ?OperatorResponse $operator The service provider that manages the network interface.
     */
    public function __construct(
        public readonly ?InstanceNetworkInterfaceAssociation $association = null,
        public readonly ?InstanceNetworkInterfaceAttachment $attachment = null,
        public readonly ?string $description = null,
        public readonly ?array $groups = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?string $macAddress = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $privateDnsName = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?bool $sourceDestCheck = null,
        NetworkInterfaceStatus|string|null $status = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $interfaceType = null,
        public readonly ?array $ipv4Prefixes = null,
        public readonly ?array $ipv6Prefixes = null,
        public readonly ?ConnectionTrackingSpecificationResponse $connectionTrackingConfiguration = null,
        public readonly ?OperatorResponse $operator = null
    ) {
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
        $s = Schemas::instanceNetworkInterface();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATION = $m[0];
        self::$SCHEMA_ATTACHMENT = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_GROUPS = $m[3];
        self::$SCHEMA_IPV6_ADDRESSES = $m[4];
        self::$SCHEMA_MAC_ADDRESS = $m[5];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[6];
        self::$SCHEMA_OWNER_ID = $m[7];
        self::$SCHEMA_PRIVATE_DNS_NAME = $m[8];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[9];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[10];
        self::$SCHEMA_SOURCE_DEST_CHECK = $m[11];
        self::$SCHEMA_STATUS = $m[12];
        self::$SCHEMA_SUBNET_ID = $m[13];
        self::$SCHEMA_VPC_ID = $m[14];
        self::$SCHEMA_INTERFACE_TYPE = $m[15];
        self::$SCHEMA_IPV4_PREFIXES = $m[16];
        self::$SCHEMA_IPV6_PREFIXES = $m[17];
        self::$SCHEMA_CONNECTION_TRACKING_CONFIGURATION = $m[18];
        self::$SCHEMA_OPERATOR = $m[19];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 3);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 4);
        }
        if (isset($this->macAddress)) {
            $serializer->serializeString(self::$SCHEMA_MAC_ADDRESS, $this->macAddress, 5);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 6);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 7);
        }
        if (isset($this->privateDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_NAME, $this->privateDnsName, 8);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 9);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 10);
        }
        if (isset($this->sourceDestCheck)) {
            $serializer->serializeBoolean(self::$SCHEMA_SOURCE_DEST_CHECK, $this->sourceDestCheck, 11);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 12);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 13);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 14);
        }
        if (isset($this->interfaceType)) {
            $serializer->serializeString(self::$SCHEMA_INTERFACE_TYPE, $this->interfaceType, 15);
        }
        if (isset($this->ipv4Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_PREFIXES, $this->ipv4Prefixes, 16);
        }
        if (isset($this->ipv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_PREFIXES, $this->ipv6Prefixes, 17);
        }
        if (isset($this->connectionTrackingConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_TRACKING_CONFIGURATION, $this->connectionTrackingConfiguration, 18);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 19);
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
            2 => $this->description,
            3 => $this->groups,
            4 => $this->ipv6Addresses,
            5 => $this->macAddress,
            6 => $this->networkInterfaceId,
            7 => $this->ownerId,
            8 => $this->privateDnsName,
            9 => $this->privateIpAddress,
            10 => $this->privateIpAddresses,
            11 => $this->sourceDestCheck,
            12 => $this->status,
            13 => $this->subnetId,
            14 => $this->vpcId,
            15 => $this->interfaceType,
            16 => $this->ipv4Prefixes,
            17 => $this->ipv6Prefixes,
            18 => $this->connectionTrackingConfiguration,
            19 => $this->operator,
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
            $this->description,
            $this->groups,
            $this->ipv6Addresses,
            $this->macAddress,
            $this->networkInterfaceId,
            $this->ownerId,
            $this->privateDnsName,
            $this->privateIpAddress,
            $this->privateIpAddresses,
            $this->sourceDestCheck,
            $this->status,
            $this->subnetId,
            $this->vpcId,
            $this->interfaceType,
            $this->ipv4Prefixes,
            $this->ipv6Prefixes,
            $this->connectionTrackingConfiguration,
            $this->operator
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
