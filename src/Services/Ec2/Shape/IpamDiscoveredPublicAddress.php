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
 * A public IP Address discovered by IPAM.
 */
final class IpamDiscoveredPublicAddress implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamDiscoveredPublicAddress';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ID;
    private static Schema $SCHEMA_ADDRESS_REGION;
    private static Schema $SCHEMA_ADDRESS;
    private static Schema $SCHEMA_ADDRESS_OWNER_ID;
    private static Schema $SCHEMA_ADDRESS_ALLOCATION_ID;
    private static Schema $SCHEMA_ASSOCIATION_STATUS;
    private static Schema $SCHEMA_ADDRESS_TYPE;
    private static Schema $SCHEMA_SERVICE;
    private static Schema $SCHEMA_SERVICE_RESOURCE;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_PUBLIC_IPV4_POOL_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_DESCRIPTION;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_SECURITY_GROUPS;
    private static Schema $SCHEMA_SAMPLE_TIME;

    public readonly ?IpamPublicAddressAssociationStatus $associationStatus;
    public readonly ?IpamPublicAddressType $addressType;
    public readonly ?IpamPublicAddressAwsService $service;

    /**
     * @param ?string $ipamResourceDiscoveryId The resource discovery ID.
     * @param ?string $addressRegion The Region of the resource the IP address is assigned to.
     * @param ?string $address The IP address.
     * @param ?string $addressOwnerId The ID of the owner of the resource the IP address is assigned to.
     * @param ?string $addressAllocationId The allocation ID of the resource the IP address is assigned to.
     * @param ?IpamPublicAddressAssociationStatus $associationStatus The association status.
     * @param ?IpamPublicAddressType $addressType The IP address type.
     * @param ?IpamPublicAddressAwsService $service The Amazon Web Services service associated with the IP address.
     * @param ?string $serviceResource The resource ARN or ID.
     * @param ?string $vpcId The ID of the VPC that the resource with the assigned IP address is in.
     * @param ?string $subnetId The ID of the subnet that the resource with the assigned IP address is in.
     * @param ?string $publicIpv4PoolId The ID of the public IPv4 pool that the resource with the assigned IP address is
     *        from.
     * @param ?string $networkInterfaceId The network interface ID of the resource with the assigned IP address.
     * @param ?string $networkInterfaceDescription The description of the network interface that IP address is assigned to.
     * @param ?string $instanceId The instance ID of the instance the assigned IP address is assigned to.
     * @param ?IpamPublicAddressTags $tags Tags associated with the IP address.
     * @param ?string $networkBorderGroup The Availability Zone (AZ) or Local Zone (LZ) network border group that the
     *        resource that the IP address is assigned to is in. Defaults to an AZ network border group. For more
     * information on
     *        available Local Zones, see Local Zone availability in the Amazon EC2 User Guide.
     * @param list<\Aws\Services\Ec2\Shape\IpamPublicAddressSecurityGroup>|null $securityGroups
     * @param ?float $sampleTime The last successful resource discovery time.
     */
    public function __construct(
        public readonly ?string $ipamResourceDiscoveryId = null,
        public readonly ?string $addressRegion = null,
        public readonly ?string $address = null,
        public readonly ?string $addressOwnerId = null,
        public readonly ?string $addressAllocationId = null,
        IpamPublicAddressAssociationStatus|string|null $associationStatus = null,
        IpamPublicAddressType|string|null $addressType = null,
        IpamPublicAddressAwsService|string|null $service = null,
        public readonly ?string $serviceResource = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $publicIpv4PoolId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $networkInterfaceDescription = null,
        public readonly ?string $instanceId = null,
        public readonly ?IpamPublicAddressTags $tags = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?array $securityGroups = null,
        public readonly ?float $sampleTime = null
    ) {
        $this->associationStatus = $associationStatus === null || $associationStatus instanceof IpamPublicAddressAssociationStatus ? $associationStatus : IpamPublicAddressAssociationStatus::fromValue($associationStatus);
        $this->addressType = $addressType === null || $addressType instanceof IpamPublicAddressType ? $addressType : IpamPublicAddressType::fromValue($addressType);
        $this->service = $service === null || $service instanceof IpamPublicAddressAwsService ? $service : IpamPublicAddressAwsService::fromValue($service);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamDiscoveredPublicAddress();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID = $m[0];
        self::$SCHEMA_ADDRESS_REGION = $m[1];
        self::$SCHEMA_ADDRESS = $m[2];
        self::$SCHEMA_ADDRESS_OWNER_ID = $m[3];
        self::$SCHEMA_ADDRESS_ALLOCATION_ID = $m[4];
        self::$SCHEMA_ASSOCIATION_STATUS = $m[5];
        self::$SCHEMA_ADDRESS_TYPE = $m[6];
        self::$SCHEMA_SERVICE = $m[7];
        self::$SCHEMA_SERVICE_RESOURCE = $m[8];
        self::$SCHEMA_VPC_ID = $m[9];
        self::$SCHEMA_SUBNET_ID = $m[10];
        self::$SCHEMA_PUBLIC_IPV4_POOL_ID = $m[11];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[12];
        self::$SCHEMA_NETWORK_INTERFACE_DESCRIPTION = $m[13];
        self::$SCHEMA_INSTANCE_ID = $m[14];
        self::$SCHEMA_TAGS = $m[15];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[16];
        self::$SCHEMA_SECURITY_GROUPS = $m[17];
        self::$SCHEMA_SAMPLE_TIME = $m[18];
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
        if (isset($this->ipamResourceDiscoveryId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID, $this->ipamResourceDiscoveryId, 0);
        }
        if (isset($this->addressRegion)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_REGION, $this->addressRegion, 1);
        }
        if (isset($this->address)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS, $this->address, 2);
        }
        if (isset($this->addressOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_OWNER_ID, $this->addressOwnerId, 3);
        }
        if (isset($this->addressAllocationId)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_ALLOCATION_ID, $this->addressAllocationId, 4);
        }
        if (isset($this->associationStatus)) {
            $serializer->serializeString(self::$SCHEMA_ASSOCIATION_STATUS, $this->associationStatus->value, 5);
        }
        if (isset($this->addressType)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_TYPE, $this->addressType->value, 6);
        }
        if (isset($this->service)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE, $this->service->value, 7);
        }
        if (isset($this->serviceResource)) {
            $serializer->serializeString(self::$SCHEMA_SERVICE_RESOURCE, $this->serviceResource, 8);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 9);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 10);
        }
        if (isset($this->publicIpv4PoolId)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IPV4_POOL_ID, $this->publicIpv4PoolId, 11);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 12);
        }
        if (isset($this->networkInterfaceDescription)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_DESCRIPTION, $this->networkInterfaceDescription, 13);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 14);
        }
        if (isset($this->tags)) {
            $serializer->serializeStruct(self::$SCHEMA_TAGS, $this->tags, 15);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 16);
        }
        if (isset($this->securityGroups)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUPS, $this->securityGroups, 17);
        }
        if (isset($this->sampleTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SAMPLE_TIME, $this->sampleTime, 18);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamResourceDiscoveryId,
            1 => $this->addressRegion,
            2 => $this->address,
            3 => $this->addressOwnerId,
            4 => $this->addressAllocationId,
            5 => $this->associationStatus,
            6 => $this->addressType,
            7 => $this->service,
            8 => $this->serviceResource,
            9 => $this->vpcId,
            10 => $this->subnetId,
            11 => $this->publicIpv4PoolId,
            12 => $this->networkInterfaceId,
            13 => $this->networkInterfaceDescription,
            14 => $this->instanceId,
            15 => $this->tags,
            16 => $this->networkBorderGroup,
            17 => $this->securityGroups,
            18 => $this->sampleTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamResourceDiscoveryId,
            $this->addressRegion,
            $this->address,
            $this->addressOwnerId,
            $this->addressAllocationId,
            $this->associationStatus,
            $this->addressType,
            $this->service,
            $this->serviceResource,
            $this->vpcId,
            $this->subnetId,
            $this->publicIpv4PoolId,
            $this->networkInterfaceId,
            $this->networkInterfaceDescription,
            $this->instanceId,
            $this->tags,
            $this->networkBorderGroup,
            $this->securityGroups,
            $this->sampleTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
