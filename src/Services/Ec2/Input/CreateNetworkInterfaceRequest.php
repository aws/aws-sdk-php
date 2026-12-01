<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\ConnectionTrackingSpecificationRequest;
use Aws\Services\Ec2\Shape\NetworkInterfaceCreationType;
use Aws\Services\Ec2\Shape\OperatorRequest;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateNetworkInterfaceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateNetworkInterfaceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_IPV4_PREFIXES;
    private static Schema $SCHEMA_IPV4_PREFIX_COUNT;
    private static Schema $SCHEMA_IPV6_PREFIXES;
    private static Schema $SCHEMA_IPV6_PREFIX_COUNT;
    private static Schema $SCHEMA_INTERFACE_TYPE;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_ENABLE_PRIMARY_IPV6;
    private static Schema $SCHEMA_CONNECTION_TRACKING_SPECIFICATION;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_GROUPS;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_IPV6_ADDRESS_COUNT;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?NetworkInterfaceCreationType $interfaceType;

    /**
     * @param ?string $subnetId The ID of the subnet to associate with the network interface.
     * @param list<\Aws\Services\Ec2\Shape\Ipv4PrefixSpecificationRequest>|null $ipv4Prefixes
     * @param ?int $ipv4PrefixCount The number of IPv4 prefixes that Amazon Web Services automatically assigns to the
     *        network interface. You can't specify a count of IPv4 prefixes if you've specified one of the following:
     * specific IPv4
     *        prefixes, specific private IPv4 addresses, or a count of private IPv4 addresses.
     * @param list<\Aws\Services\Ec2\Shape\Ipv6PrefixSpecificationRequest>|null $ipv6Prefixes
     * @param ?int $ipv6PrefixCount The number of IPv6 prefixes that Amazon Web Services automatically assigns to the
     *        network interface. You can't specify a count of IPv6 prefixes if you've specified one of the following:
     * specific IPv6
     *        prefixes, specific IPv6 addresses, or a count of IPv6 addresses.
     * @param ?NetworkInterfaceCreationType $interfaceType The type of network interface. The default is interface. If you
     *        specify efa-only, do not assign any IP addresses to the network interface. EFA-only network interfaces do not
     * support
     *        IP addresses. The only supported values are interface, efa, efa-only, and trunk.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring idempotency.
     * @param ?bool $enablePrimaryIpv6 If you’re creating a network interface in a dual-stack or IPv6-only subnet, you
     *        have the option to assign a primary IPv6 IP address. A primary IPv6 address is an IPv6 GUA address associated
     * with an
     *        ENI that you have enabled to use a primary IPv6 address. Use this option if the instance that this ENI will be
     *        attached to relies on its IPv6 address not changing. Amazon Web Services will automatically assign an IPv6
     * address
     *        associated with the ENI attached to your instance to be the primary IPv6 address. Once you enable an IPv6 GUA
     * address
     *        to be a primary IPv6, you cannot disable it. When you enable an IPv6 GUA address to be a primary IPv6, the
     * first IPv6
     *        GUA will be made the primary IPv6 address until the instance is terminated or the network interface is
     * detached. If
     *        you have multiple IPv6 addresses associated with an ENI attached to your instance and you enable a primary
     * IPv6
     *        address, the first IPv6 GUA address associated with the ENI becomes the primary IPv6 address.
     * @param ?ConnectionTrackingSpecificationRequest $connectionTrackingSpecification A connection tracking specification
     *        for the network interface.
     * @param ?OperatorRequest $operator Reserved for internal use.
     * @param ?string $description A description for the network interface.
     * @param ?string $privateIpAddress The primary private IPv4 address of the network interface. If you don't specify an
     *        IPv4 address, Amazon EC2 selects one for you from the subnet's IPv4 CIDR range. If you specify an IP address,
     * you
     *        cannot indicate any IP addresses specified in privateIpAddresses as primary (only one IP address can be
     * designated as
     *        primary).
     * @param list<string>|null $groups
     * @param list<\Aws\Services\Ec2\Shape\PrivateIpAddressSpecification>|null $privateIpAddresses
     * @param ?int $secondaryPrivateIpAddressCount The number of secondary private IPv4 addresses to assign to a network
     *        interface. When you specify a number of secondary IPv4 addresses, Amazon EC2 selects these IP addresses within
     * the
     *        subnet's IPv4 CIDR range. You can't specify this option and specify more than one private IP address using
     *        privateIpAddresses. You can't specify a count of private IPv4 addresses if you've specified one of the
     * following:
     *        specific private IPv4 addresses, specific IPv4 prefixes, or a count of IPv4 prefixes.
     * @param list<\Aws\Services\Ec2\Shape\InstanceIpv6Address>|null $ipv6Addresses
     * @param ?int $ipv6AddressCount The number of IPv6 addresses to assign to a network interface. Amazon EC2 automatically
     *        selects the IPv6 addresses from the subnet range. You can't specify a count of IPv6 addresses using this
     * parameter if
     *        you've specified one of the following: specific IPv6 addresses, specific IPv6 prefixes, or a count of IPv6
     * prefixes.
     *        If your subnet has the AssignIpv6AddressOnCreation attribute set, you can override that setting by specifying
     * 0 as
     *        the IPv6 address count.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $subnetId = null,
        public readonly ?array $ipv4Prefixes = null,
        public readonly ?int $ipv4PrefixCount = null,
        public readonly ?array $ipv6Prefixes = null,
        public readonly ?int $ipv6PrefixCount = null,
        NetworkInterfaceCreationType|string|null $interfaceType = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $enablePrimaryIpv6 = null,
        public readonly ?ConnectionTrackingSpecificationRequest $connectionTrackingSpecification = null,
        public readonly ?OperatorRequest $operator = null,
        public readonly ?string $description = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?array $groups = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?int $secondaryPrivateIpAddressCount = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?int $ipv6AddressCount = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->interfaceType = $interfaceType === null || $interfaceType instanceof NetworkInterfaceCreationType ? $interfaceType : NetworkInterfaceCreationType::fromValue($interfaceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createNetworkInterfaceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_ID = $m[0];
        self::$SCHEMA_IPV4_PREFIXES = $m[1];
        self::$SCHEMA_IPV4_PREFIX_COUNT = $m[2];
        self::$SCHEMA_IPV6_PREFIXES = $m[3];
        self::$SCHEMA_IPV6_PREFIX_COUNT = $m[4];
        self::$SCHEMA_INTERFACE_TYPE = $m[5];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[6];
        self::$SCHEMA_CLIENT_TOKEN = $m[7];
        self::$SCHEMA_ENABLE_PRIMARY_IPV6 = $m[8];
        self::$SCHEMA_CONNECTION_TRACKING_SPECIFICATION = $m[9];
        self::$SCHEMA_OPERATOR = $m[10];
        self::$SCHEMA_DESCRIPTION = $m[11];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[12];
        self::$SCHEMA_GROUPS = $m[13];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[14];
        self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT = $m[15];
        self::$SCHEMA_IPV6_ADDRESSES = $m[16];
        self::$SCHEMA_IPV6_ADDRESS_COUNT = $m[17];
        self::$SCHEMA_DRY_RUN = $m[18];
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
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 0);
        }
        if (isset($this->ipv4Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_PREFIXES, $this->ipv4Prefixes, 1);
        }
        if (isset($this->ipv4PrefixCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_PREFIX_COUNT, $this->ipv4PrefixCount, 2);
        }
        if (isset($this->ipv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_PREFIXES, $this->ipv6Prefixes, 3);
        }
        if (isset($this->ipv6PrefixCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_PREFIX_COUNT, $this->ipv6PrefixCount, 4);
        }
        if (isset($this->interfaceType)) {
            $serializer->serializeString(self::$SCHEMA_INTERFACE_TYPE, $this->interfaceType->value, 5);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 6);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 7);
        }
        if (isset($this->enablePrimaryIpv6)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLE_PRIMARY_IPV6, $this->enablePrimaryIpv6, 8);
        }
        if (isset($this->connectionTrackingSpecification)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECTION_TRACKING_SPECIFICATION, $this->connectionTrackingSpecification, 9);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 10);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 11);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 12);
        }
        if (isset($this->groups)) {
            $serializer->serializeList(self::$SCHEMA_GROUPS, $this->groups, 13);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 14);
        }
        if (isset($this->secondaryPrivateIpAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT, $this->secondaryPrivateIpAddressCount, 15);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 16);
        }
        if (isset($this->ipv6AddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_ADDRESS_COUNT, $this->ipv6AddressCount, 17);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 18);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetId,
            1 => $this->ipv4Prefixes,
            2 => $this->ipv4PrefixCount,
            3 => $this->ipv6Prefixes,
            4 => $this->ipv6PrefixCount,
            5 => $this->interfaceType,
            6 => $this->tagSpecifications,
            7 => $this->clientToken,
            8 => $this->enablePrimaryIpv6,
            9 => $this->connectionTrackingSpecification,
            10 => $this->operator,
            11 => $this->description,
            12 => $this->privateIpAddress,
            13 => $this->groups,
            14 => $this->privateIpAddresses,
            15 => $this->secondaryPrivateIpAddressCount,
            16 => $this->ipv6Addresses,
            17 => $this->ipv6AddressCount,
            18 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetId,
            $this->ipv4Prefixes,
            $this->ipv4PrefixCount,
            $this->ipv6Prefixes,
            $this->ipv6PrefixCount,
            $this->interfaceType,
            $this->tagSpecifications,
            $this->clientToken,
            $this->enablePrimaryIpv6,
            $this->connectionTrackingSpecification,
            $this->operator,
            $this->description,
            $this->privateIpAddress,
            $this->groups,
            $this->privateIpAddresses,
            $this->secondaryPrivateIpAddressCount,
            $this->ipv6Addresses,
            $this->ipv6AddressCount,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
