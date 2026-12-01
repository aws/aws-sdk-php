<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeBooleanValue;
use Aws\Services\Ec2\Shape\HostnameType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifySubnetAttributeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifySubnetAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_ASSIGN_IPV6_ADDRESS_ON_CREATION;
    private static Schema $SCHEMA_MAP_PUBLIC_IP_ON_LAUNCH;
    private static Schema $SCHEMA_MAP_CUSTOMER_OWNED_IP_ON_LAUNCH;
    private static Schema $SCHEMA_CUSTOMER_OWNED_IPV4_POOL;
    private static Schema $SCHEMA_ENABLE_DNS64;
    private static Schema $SCHEMA_PRIVATE_DNS_HOSTNAME_TYPE_ON_LAUNCH;
    private static Schema $SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD_ON_LAUNCH;
    private static Schema $SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD_ON_LAUNCH;
    private static Schema $SCHEMA_ENABLE_LNI_AT_DEVICE_INDEX;
    private static Schema $SCHEMA_DISABLE_LNI_AT_DEVICE_INDEX;

    public readonly ?HostnameType $privateDnsHostnameTypeOnLaunch;

    /**
     * @param ?string $subnetId The ID of the subnet.
     * @param ?AttributeBooleanValue $assignIpv6AddressOnCreation Specify true to indicate that network interfaces created
     *        in the specified subnet should be assigned an IPv6 address. This includes a network interface that's created
     * when
     *        launching an instance into the subnet (the instance therefore receives an IPv6 address). If you enable the
     * IPv6
     *        addressing feature for your subnet, your network interface or instance only receives an IPv6 address if it's
     * created
     *        using version 2016-11-15 or later of the Amazon EC2 API.
     * @param ?AttributeBooleanValue $mapPublicIpOnLaunch Specify true to indicate that network interfaces attached to
     *        instances created in the specified subnet should be assigned a public IPv4 address. Amazon Web Services
     * charges for
     *        all public IPv4 addresses, including public IPv4 addresses associated with running instances and Elastic IP
     *        addresses. For more information, see the Public IPv4 Address tab on the Amazon VPC pricing page.
     * @param ?AttributeBooleanValue $mapCustomerOwnedIpOnLaunch Specify true to indicate that network interfaces attached
     *        to instances created in the specified subnet should be assigned a customer-owned IPv4 address. When this value
     * is
     *        true, you must specify the customer-owned IP pool using CustomerOwnedIpv4Pool.
     * @param ?string $customerOwnedIpv4Pool The customer-owned IPv4 address pool associated with the subnet. You must set
     *        this value when you specify true for MapCustomerOwnedIpOnLaunch.
     * @param ?AttributeBooleanValue $enableDns64 Indicates whether DNS queries made to the Amazon-provided DNS Resolver in
     *        this subnet should return synthetic IPv6 addresses for IPv4-only destinations. You must first configure a NAT
     * gateway
     *        in a public subnet (separate from the subnet containing the IPv6-only workloads). For example, the subnet
     * containing
     *        the NAT gateway should have a 0.0.0.0/0 route pointing to the internet gateway. For more information, see
     * Configure
     *        DNS64 and NAT64 in the Amazon VPC User Guide.
     * @param ?HostnameType $privateDnsHostnameTypeOnLaunch The type of hostname to assign to instances in the subnet at
     *        launch. For IPv4-only and dual-stack (IPv4 and IPv6) subnets, an instance DNS name can be based on the
     * instance IPv4
     *        address (ip-name) or the instance ID (resource-name). For IPv6 only subnets, an instance DNS name must be
     * based on
     *        the instance ID (resource-name).
     * @param ?AttributeBooleanValue $enableResourceNameDnsARecordOnLaunch Indicates whether to respond to DNS queries for
     *        instance hostnames with DNS A records.
     * @param ?AttributeBooleanValue $enableResourceNameDnsAAAARecordOnLaunch Indicates whether to respond to DNS queries
     *        for instance hostnames with DNS AAAA records.
     * @param ?int $enableLniAtDeviceIndex Indicates the device position for local network interfaces in this subnet. For
     *        example, 1 indicates local network interfaces in this subnet are the secondary network interface (eth1). A
     * local
     *        network interface cannot be the primary network interface (eth0).
     * @param ?AttributeBooleanValue $disableLniAtDeviceIndex Specify true to indicate that local network interfaces at the
     *        current position should be disabled.
     */
    public function __construct(
        public readonly ?string $subnetId = null,
        public readonly ?AttributeBooleanValue $assignIpv6AddressOnCreation = null,
        public readonly ?AttributeBooleanValue $mapPublicIpOnLaunch = null,
        public readonly ?AttributeBooleanValue $mapCustomerOwnedIpOnLaunch = null,
        public readonly ?string $customerOwnedIpv4Pool = null,
        public readonly ?AttributeBooleanValue $enableDns64 = null,
        HostnameType|string|null $privateDnsHostnameTypeOnLaunch = null,
        public readonly ?AttributeBooleanValue $enableResourceNameDnsARecordOnLaunch = null,
        public readonly ?AttributeBooleanValue $enableResourceNameDnsAAAARecordOnLaunch = null,
        public readonly ?int $enableLniAtDeviceIndex = null,
        public readonly ?AttributeBooleanValue $disableLniAtDeviceIndex = null
    ) {
        $this->privateDnsHostnameTypeOnLaunch = $privateDnsHostnameTypeOnLaunch === null || $privateDnsHostnameTypeOnLaunch instanceof HostnameType ? $privateDnsHostnameTypeOnLaunch : HostnameType::fromValue($privateDnsHostnameTypeOnLaunch);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifySubnetAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_ID = $m[0];
        self::$SCHEMA_ASSIGN_IPV6_ADDRESS_ON_CREATION = $m[1];
        self::$SCHEMA_MAP_PUBLIC_IP_ON_LAUNCH = $m[2];
        self::$SCHEMA_MAP_CUSTOMER_OWNED_IP_ON_LAUNCH = $m[3];
        self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL = $m[4];
        self::$SCHEMA_ENABLE_DNS64 = $m[5];
        self::$SCHEMA_PRIVATE_DNS_HOSTNAME_TYPE_ON_LAUNCH = $m[6];
        self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD_ON_LAUNCH = $m[7];
        self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD_ON_LAUNCH = $m[8];
        self::$SCHEMA_ENABLE_LNI_AT_DEVICE_INDEX = $m[9];
        self::$SCHEMA_DISABLE_LNI_AT_DEVICE_INDEX = $m[10];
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
        if (isset($this->assignIpv6AddressOnCreation)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSIGN_IPV6_ADDRESS_ON_CREATION, $this->assignIpv6AddressOnCreation, 1);
        }
        if (isset($this->mapPublicIpOnLaunch)) {
            $serializer->serializeStruct(self::$SCHEMA_MAP_PUBLIC_IP_ON_LAUNCH, $this->mapPublicIpOnLaunch, 2);
        }
        if (isset($this->mapCustomerOwnedIpOnLaunch)) {
            $serializer->serializeStruct(self::$SCHEMA_MAP_CUSTOMER_OWNED_IP_ON_LAUNCH, $this->mapCustomerOwnedIpOnLaunch, 3);
        }
        if (isset($this->customerOwnedIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL, $this->customerOwnedIpv4Pool, 4);
        }
        if (isset($this->enableDns64)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_DNS64, $this->enableDns64, 5);
        }
        if (isset($this->privateDnsHostnameTypeOnLaunch)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_HOSTNAME_TYPE_ON_LAUNCH, $this->privateDnsHostnameTypeOnLaunch->value, 6);
        }
        if (isset($this->enableResourceNameDnsARecordOnLaunch)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_A_RECORD_ON_LAUNCH, $this->enableResourceNameDnsARecordOnLaunch, 7);
        }
        if (isset($this->enableResourceNameDnsAAAARecordOnLaunch)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_RESOURCE_NAME_DNS_AAAA_RECORD_ON_LAUNCH, $this->enableResourceNameDnsAAAARecordOnLaunch, 8);
        }
        if (isset($this->enableLniAtDeviceIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_ENABLE_LNI_AT_DEVICE_INDEX, $this->enableLniAtDeviceIndex, 9);
        }
        if (isset($this->disableLniAtDeviceIndex)) {
            $serializer->serializeStruct(self::$SCHEMA_DISABLE_LNI_AT_DEVICE_INDEX, $this->disableLniAtDeviceIndex, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetId,
            1 => $this->assignIpv6AddressOnCreation,
            2 => $this->mapPublicIpOnLaunch,
            3 => $this->mapCustomerOwnedIpOnLaunch,
            4 => $this->customerOwnedIpv4Pool,
            5 => $this->enableDns64,
            6 => $this->privateDnsHostnameTypeOnLaunch,
            7 => $this->enableResourceNameDnsARecordOnLaunch,
            8 => $this->enableResourceNameDnsAAAARecordOnLaunch,
            9 => $this->enableLniAtDeviceIndex,
            10 => $this->disableLniAtDeviceIndex,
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
            $this->assignIpv6AddressOnCreation,
            $this->mapPublicIpOnLaunch,
            $this->mapCustomerOwnedIpOnLaunch,
            $this->customerOwnedIpv4Pool,
            $this->enableDns64,
            $this->privateDnsHostnameTypeOnLaunch,
            $this->enableResourceNameDnsARecordOnLaunch,
            $this->enableResourceNameDnsAAAARecordOnLaunch,
            $this->enableLniAtDeviceIndex,
            $this->disableLniAtDeviceIndex
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
