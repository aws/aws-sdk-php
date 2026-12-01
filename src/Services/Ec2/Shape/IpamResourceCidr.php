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
 * The CIDR for an IPAM resource.
 */
final class IpamResourceCidr implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamResourceCidr';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_ID;
    private static Schema $SCHEMA_IPAM_SCOPE_ID;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_NAME;
    private static Schema $SCHEMA_RESOURCE_CIDR;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_TAGS;
    private static Schema $SCHEMA_IP_USAGE;
    private static Schema $SCHEMA_COMPLIANCE_STATUS;
    private static Schema $SCHEMA_MANAGEMENT_STATE;
    private static Schema $SCHEMA_OVERLAP_STATUS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?IpamResourceType $resourceType;
    public readonly ?IpamComplianceStatus $complianceStatus;
    public readonly ?IpamManagementState $managementState;
    public readonly ?IpamOverlapStatus $overlapStatus;

    /**
     * @param ?string $ipamId The IPAM ID for an IPAM resource.
     * @param ?string $ipamScopeId The scope ID for an IPAM resource.
     * @param ?string $ipamPoolId The pool ID for an IPAM resource.
     * @param ?string $resourceRegion The Amazon Web Services Region for an IPAM resource.
     * @param ?string $resourceOwnerId The Amazon Web Services account number of the owner of an IPAM resource.
     * @param ?string $resourceId The ID of an IPAM resource.
     * @param ?string $resourceName The name of an IPAM resource.
     * @param ?string $resourceCidr The CIDR for an IPAM resource.
     * @param ?IpamResourceType $resourceType The type of IPAM resource.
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
     * @param ?IpamComplianceStatus $complianceStatus The compliance status of the IPAM resource. For more information on
     *        compliance statuses, see Monitor CIDR usage by resource in the Amazon VPC IPAM User Guide.
     * @param ?IpamManagementState $managementState The management state of the resource. For more information about
     *        management states, see Monitor CIDR usage by resource in the Amazon VPC IPAM User Guide.
     * @param ?IpamOverlapStatus $overlapStatus The overlap status of an IPAM resource. The overlap status tells you if the
     *        CIDR for a resource overlaps with another CIDR in the scope. For more information on overlap statuses, see
     * Monitor
     *        CIDR usage by resource in the Amazon VPC IPAM User Guide.
     * @param ?string $vpcId The ID of a VPC.
     * @param ?string $availabilityZoneId The Availability Zone ID.
     */
    public function __construct(
        public readonly ?string $ipamId = null,
        public readonly ?string $ipamScopeId = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $resourceRegion = null,
        public readonly ?string $resourceOwnerId = null,
        public readonly ?string $resourceId = null,
        public readonly ?string $resourceName = null,
        public readonly ?string $resourceCidr = null,
        IpamResourceType|string|null $resourceType = null,
        public readonly ?array $resourceTags = null,
        public readonly ?float $ipUsage = null,
        IpamComplianceStatus|string|null $complianceStatus = null,
        IpamManagementState|string|null $managementState = null,
        IpamOverlapStatus|string|null $overlapStatus = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof IpamResourceType ? $resourceType : IpamResourceType::fromValue($resourceType);
        $this->complianceStatus = $complianceStatus === null || $complianceStatus instanceof IpamComplianceStatus ? $complianceStatus : IpamComplianceStatus::fromValue($complianceStatus);
        $this->managementState = $managementState === null || $managementState instanceof IpamManagementState ? $managementState : IpamManagementState::fromValue($managementState);
        $this->overlapStatus = $overlapStatus === null || $overlapStatus instanceof IpamOverlapStatus ? $overlapStatus : IpamOverlapStatus::fromValue($overlapStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamResourceCidr();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_ID = $m[0];
        self::$SCHEMA_IPAM_SCOPE_ID = $m[1];
        self::$SCHEMA_IPAM_POOL_ID = $m[2];
        self::$SCHEMA_RESOURCE_REGION = $m[3];
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[4];
        self::$SCHEMA_RESOURCE_ID = $m[5];
        self::$SCHEMA_RESOURCE_NAME = $m[6];
        self::$SCHEMA_RESOURCE_CIDR = $m[7];
        self::$SCHEMA_RESOURCE_TYPE = $m[8];
        self::$SCHEMA_RESOURCE_TAGS = $m[9];
        self::$SCHEMA_IP_USAGE = $m[10];
        self::$SCHEMA_COMPLIANCE_STATUS = $m[11];
        self::$SCHEMA_MANAGEMENT_STATE = $m[12];
        self::$SCHEMA_OVERLAP_STATUS = $m[13];
        self::$SCHEMA_VPC_ID = $m[14];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[15];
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
        if (isset($this->ipamId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_ID, $this->ipamId, 0);
        }
        if (isset($this->ipamScopeId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_ID, $this->ipamScopeId, 1);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 2);
        }
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 3);
        }
        if (isset($this->resourceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER_ID, $this->resourceOwnerId, 4);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 5);
        }
        if (isset($this->resourceName)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_NAME, $this->resourceName, 6);
        }
        if (isset($this->resourceCidr)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_CIDR, $this->resourceCidr, 7);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 8);
        }
        if (isset($this->resourceTags)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_TAGS, $this->resourceTags, 9);
        }
        if (isset($this->ipUsage)) {
            $serializer->serializeFloat(self::$SCHEMA_IP_USAGE, $this->ipUsage, 10);
        }
        if (isset($this->complianceStatus)) {
            $serializer->serializeString(self::$SCHEMA_COMPLIANCE_STATUS, $this->complianceStatus->value, 11);
        }
        if (isset($this->managementState)) {
            $serializer->serializeString(self::$SCHEMA_MANAGEMENT_STATE, $this->managementState->value, 12);
        }
        if (isset($this->overlapStatus)) {
            $serializer->serializeString(self::$SCHEMA_OVERLAP_STATUS, $this->overlapStatus->value, 13);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 14);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 15);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamId,
            1 => $this->ipamScopeId,
            2 => $this->ipamPoolId,
            3 => $this->resourceRegion,
            4 => $this->resourceOwnerId,
            5 => $this->resourceId,
            6 => $this->resourceName,
            7 => $this->resourceCidr,
            8 => $this->resourceType,
            9 => $this->resourceTags,
            10 => $this->ipUsage,
            11 => $this->complianceStatus,
            12 => $this->managementState,
            13 => $this->overlapStatus,
            14 => $this->vpcId,
            15 => $this->availabilityZoneId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamId,
            $this->ipamScopeId,
            $this->ipamPoolId,
            $this->resourceRegion,
            $this->resourceOwnerId,
            $this->resourceId,
            $this->resourceName,
            $this->resourceCidr,
            $this->resourceType,
            $this->resourceTags,
            $this->ipUsage,
            $this->complianceStatus,
            $this->managementState,
            $this->overlapStatus,
            $this->vpcId,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
