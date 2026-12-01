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
 * An IPAM discovered resource CIDR. A discovered resource is a resource CIDR monitored under a resource discovery. The
 * following resources can be discovered: VPCs, Public IPv4 pools, VPC subnets, and Elastic IP addresses. The discovered
 * resource CIDR is the IP address range in CIDR notation that is associated with the resource.
 */
final class IpamDiscoveredResourceCidr implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamDiscoveredResourceCidr';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_RESOURCE_DISCOVERY_ID;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_RESOURCE_CIDR;
    private static Schema $SCHEMA_IP_SOURCE;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_TAGS;
    private static Schema $SCHEMA_IP_USAGE;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ATTACHMENT_STATUS;
    private static Schema $SCHEMA_SAMPLE_TIME;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?IpamResourceCidrIpSource $ipSource;
    public readonly ?IpamResourceType $resourceType;
    public readonly ?IpamNetworkInterfaceAttachmentStatus $networkInterfaceAttachmentStatus;

    /**
     * @param ?string $ipamResourceDiscoveryId The resource discovery ID.
     * @param ?string $resourceRegion The resource Region.
     * @param ?string $resourceId The resource ID.
     * @param ?string $resourceOwnerId The resource owner ID.
     * @param ?string $resourceCidr The resource CIDR.
     * @param ?IpamResourceCidrIpSource $ipSource The source that allocated the IP address space. byoip or amazon indicates
     *        public IP address space allocated by Amazon or space that you have allocated with Bring your own IP (BYOIP).
     * none
     *        indicates private space.
     * @param ?IpamResourceType $resourceType The resource type.
     * @param list<\Aws\Services\Ec2\Shape\IpamResourceTag>|null $resourceTags
     * @param ?float $ipUsage The percentage of IP address space in use. To convert the decimal to a percentage, multiply
     *        the decimal by 100. Note the following: For resources that are VPCs, this is the percentage of IP address
     * space in
     *        the VPC that's taken up by subnet CIDRs. For resources that are subnets, if the subnet has an IPv4 CIDR
     * provisioned
     *        to it, this is the percentage of IPv4 address space in the subnet that's in use. If the subnet has an IPv6
     * CIDR
     *        provisioned to it, the percentage of IPv6 address space in use is not represented. The percentage of IPv6
     * address
     *        space in use cannot currently be calculated. For resources that are public IPv4 pools, this is the percentage
     * of IP
     *        address space in the pool that's been allocated to Elastic IP addresses (EIPs).
     * @param ?string $vpcId The VPC ID.
     * @param ?string $subnetId The subnet ID.
     * @param ?IpamNetworkInterfaceAttachmentStatus $networkInterfaceAttachmentStatus For elastic network interfaces, this
     *        is the status of whether or not the elastic network interface is attached.
     * @param ?float $sampleTime The last successful resource discovery time.
     * @param ?string $availabilityZoneId The Availability Zone ID.
     */
    public function __construct(
        public readonly ?string $ipamResourceDiscoveryId = null,
        public readonly ?string $resourceRegion = null,
        public readonly ?string $resourceId = null,
        public readonly ?string $resourceOwnerId = null,
        public readonly ?string $resourceCidr = null,
        IpamResourceCidrIpSource|string|null $ipSource = null,
        IpamResourceType|string|null $resourceType = null,
        public readonly ?array $resourceTags = null,
        public readonly ?float $ipUsage = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $subnetId = null,
        IpamNetworkInterfaceAttachmentStatus|string|null $networkInterfaceAttachmentStatus = null,
        public readonly ?float $sampleTime = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->ipSource = $ipSource === null || $ipSource instanceof IpamResourceCidrIpSource ? $ipSource : IpamResourceCidrIpSource::fromValue($ipSource);
        $this->resourceType = $resourceType === null || $resourceType instanceof IpamResourceType ? $resourceType : IpamResourceType::fromValue($resourceType);
        $this->networkInterfaceAttachmentStatus = $networkInterfaceAttachmentStatus === null || $networkInterfaceAttachmentStatus instanceof IpamNetworkInterfaceAttachmentStatus ? $networkInterfaceAttachmentStatus : IpamNetworkInterfaceAttachmentStatus::fromValue($networkInterfaceAttachmentStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamDiscoveredResourceCidr();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_RESOURCE_DISCOVERY_ID = $m[0];
        self::$SCHEMA_RESOURCE_REGION = $m[1];
        self::$SCHEMA_RESOURCE_ID = $m[2];
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[3];
        self::$SCHEMA_RESOURCE_CIDR = $m[4];
        self::$SCHEMA_IP_SOURCE = $m[5];
        self::$SCHEMA_RESOURCE_TYPE = $m[6];
        self::$SCHEMA_RESOURCE_TAGS = $m[7];
        self::$SCHEMA_IP_USAGE = $m[8];
        self::$SCHEMA_VPC_ID = $m[9];
        self::$SCHEMA_SUBNET_ID = $m[10];
        self::$SCHEMA_NETWORK_INTERFACE_ATTACHMENT_STATUS = $m[11];
        self::$SCHEMA_SAMPLE_TIME = $m[12];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[13];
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
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 1);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 2);
        }
        if (isset($this->resourceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER_ID, $this->resourceOwnerId, 3);
        }
        if (isset($this->resourceCidr)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_CIDR, $this->resourceCidr, 4);
        }
        if (isset($this->ipSource)) {
            $serializer->serializeString(self::$SCHEMA_IP_SOURCE, $this->ipSource->value, 5);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 6);
        }
        if (isset($this->resourceTags)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_TAGS, $this->resourceTags, 7);
        }
        if (isset($this->ipUsage)) {
            $serializer->serializeFloat(self::$SCHEMA_IP_USAGE, $this->ipUsage, 8);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 9);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 10);
        }
        if (isset($this->networkInterfaceAttachmentStatus)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ATTACHMENT_STATUS, $this->networkInterfaceAttachmentStatus->value, 11);
        }
        if (isset($this->sampleTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SAMPLE_TIME, $this->sampleTime, 12);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamResourceDiscoveryId,
            1 => $this->resourceRegion,
            2 => $this->resourceId,
            3 => $this->resourceOwnerId,
            4 => $this->resourceCidr,
            5 => $this->ipSource,
            6 => $this->resourceType,
            7 => $this->resourceTags,
            8 => $this->ipUsage,
            9 => $this->vpcId,
            10 => $this->subnetId,
            11 => $this->networkInterfaceAttachmentStatus,
            12 => $this->sampleTime,
            13 => $this->availabilityZoneId,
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
            $this->resourceRegion,
            $this->resourceId,
            $this->resourceOwnerId,
            $this->resourceCidr,
            $this->ipSource,
            $this->resourceType,
            $this->resourceTags,
            $this->ipUsage,
            $this->vpcId,
            $this->subnetId,
            $this->networkInterfaceAttachmentStatus,
            $this->sampleTime,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
