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
 * Describes an Elastic IP address, or a carrier IP address.
 */
final class Address implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Address';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_ASSOCIATION_ID;
    private static Schema $SCHEMA_DOMAIN;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_OWNER_ID;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_PUBLIC_IPV4_POOL;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_CUSTOMER_OWNED_IP;
    private static Schema $SCHEMA_CUSTOMER_OWNED_IPV4_POOL;
    private static Schema $SCHEMA_CARRIER_IP;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_SERVICE_MANAGED;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_PUBLIC_IP;

    public readonly ?DomainType $domain;
    public readonly ?ServiceManaged $serviceManaged;

    /**
     * @param ?string $allocationId The ID representing the allocation of the address.
     * @param ?string $associationId The ID representing the association of the address with an instance.
     * @param ?DomainType $domain The network (vpc).
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?string $networkInterfaceOwnerId The ID of the Amazon Web Services account that owns the network interface.
     * @param ?string $privateIpAddress The private IP address associated with the Elastic IP address.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $publicIpv4Pool The ID of an address pool.
     * @param ?string $networkBorderGroup The name of the unique set of Availability Zones, Local Zones, or Wavelength Zones
     *        from which Amazon Web Services advertises IP addresses.
     * @param ?string $customerOwnedIp The customer-owned IP address.
     * @param ?string $customerOwnedIpv4Pool The ID of the customer-owned address pool.
     * @param ?string $carrierIp The carrier IP address associated. This option is only available for network interfaces
     *        which reside in a subnet in a Wavelength Zone (for example an EC2 instance).
     * @param ?string $subnetId The ID of the subnet where the IP address is allocated.
     * @param ?ServiceManaged $serviceManaged The service that manages the elastic IP address.
     * @param ?string $instanceId The ID of the instance that the address is associated with (if any).
     * @param ?string $publicIp The Elastic IP address.
     */
    public function __construct(
        public readonly ?string $allocationId = null,
        public readonly ?string $associationId = null,
        DomainType|string|null $domain = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $networkInterfaceOwnerId = null,
        public readonly ?string $privateIpAddress = null,
        public readonly ?array $tags = null,
        public readonly ?string $publicIpv4Pool = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?string $customerOwnedIp = null,
        public readonly ?string $customerOwnedIpv4Pool = null,
        public readonly ?string $carrierIp = null,
        public readonly ?string $subnetId = null,
        ServiceManaged|string|null $serviceManaged = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $publicIp = null
    ) {
        $this->domain = $domain === null || $domain instanceof DomainType ? $domain : DomainType::fromValue($domain);
        $this->serviceManaged = $serviceManaged === null || $serviceManaged instanceof ServiceManaged ? $serviceManaged : ServiceManaged::fromValue($serviceManaged);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::address();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_ID = $m[0];
        self::$SCHEMA_ASSOCIATION_ID = $m[1];
        self::$SCHEMA_DOMAIN = $m[2];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[3];
        self::$SCHEMA_NETWORK_INTERFACE_OWNER_ID = $m[4];
        self::$SCHEMA_PRIVATE_IP_ADDRESS = $m[5];
        self::$SCHEMA_TAGS = $m[6];
        self::$SCHEMA_PUBLIC_IPV4_POOL = $m[7];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[8];
        self::$SCHEMA_CUSTOMER_OWNED_IP = $m[9];
        self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL = $m[10];
        self::$SCHEMA_CARRIER_IP = $m[11];
        self::$SCHEMA_SUBNET_ID = $m[12];
        self::$SCHEMA_SERVICE_MANAGED = $m[13];
        self::$SCHEMA_INSTANCE_ID = $m[14];
        self::$SCHEMA_PUBLIC_IP = $m[15];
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
        if (isset($this->allocationId)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_ID, $this->allocationId, 0);
        }
        if (isset($this->associationId)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_ID, $this->associationId, 1);
        }
        if (isset($this->domain)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN, $this->domain->value, 2);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 3);
        }
        if (isset($this->networkInterfaceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_OWNER_ID, $this->networkInterfaceOwnerId, 4);
        }
        if (isset($this->privateIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_IP_ADDRESS, $this->privateIpAddress, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
        if (isset($this->publicIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IPV4_POOL, $this->publicIpv4Pool, 7);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 8);
        }
        if (isset($this->customerOwnedIp)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_OWNED_IP, $this->customerOwnedIp, 9);
        }
        if (isset($this->customerOwnedIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL, $this->customerOwnedIpv4Pool, 10);
        }
        if (isset($this->carrierIp)) {
            $serializer->serializeString(self::$SCHEMA_CARRIER_IP, $this->carrierIp, 11);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 12);
        }
        if (isset($this->serviceManaged)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_MANAGED, $this->serviceManaged->value, 13);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 14);
        }
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 15);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationId,
            1 => $this->associationId,
            2 => $this->domain,
            3 => $this->networkInterfaceId,
            4 => $this->networkInterfaceOwnerId,
            5 => $this->privateIpAddress,
            6 => $this->tags,
            7 => $this->publicIpv4Pool,
            8 => $this->networkBorderGroup,
            9 => $this->customerOwnedIp,
            10 => $this->customerOwnedIpv4Pool,
            11 => $this->carrierIp,
            12 => $this->subnetId,
            13 => $this->serviceManaged,
            14 => $this->instanceId,
            15 => $this->publicIp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationId,
            $this->associationId,
            $this->domain,
            $this->networkInterfaceId,
            $this->networkInterfaceOwnerId,
            $this->privateIpAddress,
            $this->tags,
            $this->publicIpv4Pool,
            $this->networkBorderGroup,
            $this->customerOwnedIp,
            $this->customerOwnedIpv4Pool,
            $this->carrierIp,
            $this->subnetId,
            $this->serviceManaged,
            $this->instanceId,
            $this->publicIp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
