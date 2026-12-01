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
 * The historical record of a CIDR within an IPAM scope. For more information, see View the history of IP addresses in
 * the Amazon VPC IPAM User Guide.
 */
final class IpamAddressHistoryRecord implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamAddressHistoryRecord';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_CIDR;
    private static Schema $SCHEMA_RESOURCE_NAME;
    private static Schema $SCHEMA_RESOURCE_COMPLIANCE_STATUS;
    private static Schema $SCHEMA_RESOURCE_OVERLAP_STATUS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SAMPLED_START_TIME;
    private static Schema $SCHEMA_SAMPLED_END_TIME;

    public readonly ?IpamAddressHistoryResourceType $resourceType;
    public readonly ?IpamComplianceStatus $resourceComplianceStatus;
    public readonly ?IpamOverlapStatus $resourceOverlapStatus;

    /**
     * @param ?string $resourceOwnerId The ID of the resource owner.
     * @param ?string $resourceRegion The Amazon Web Services Region of the resource.
     * @param ?IpamAddressHistoryResourceType $resourceType The type of the resource.
     * @param ?string $resourceId The ID of the resource.
     * @param ?string $resourceCidr The CIDR of the resource.
     * @param ?string $resourceName The name of the resource.
     * @param ?IpamComplianceStatus $resourceComplianceStatus The compliance status of a resource. For more information on
     *        compliance statuses, see Monitor CIDR usage by resource in the Amazon VPC IPAM User Guide.
     * @param ?IpamOverlapStatus $resourceOverlapStatus The overlap status of an IPAM resource. The overlap status tells you
     *        if the CIDR for a resource overlaps with another CIDR in the scope. For more information on overlap statuses,
     * see
     *        Monitor CIDR usage by resource in the Amazon VPC IPAM User Guide.
     * @param ?string $vpcId The VPC ID of the resource.
     * @param ?float $sampledStartTime Sampled start time of the resource-to-CIDR association within the IPAM scope. Changes
     *        are picked up in periodic snapshots, so the start time may have occurred before this specific time.
     * @param ?float $sampledEndTime Sampled end time of the resource-to-CIDR association within the IPAM scope. Changes are
     *        picked up in periodic snapshots, so the end time may have occurred before this specific time.
     */
    public function __construct(
        public readonly ?string $resourceOwnerId = null,
        public readonly ?string $resourceRegion = null,
        IpamAddressHistoryResourceType|string|null $resourceType = null,
        public readonly ?string $resourceId = null,
        public readonly ?string $resourceCidr = null,
        public readonly ?string $resourceName = null,
        IpamComplianceStatus|string|null $resourceComplianceStatus = null,
        IpamOverlapStatus|string|null $resourceOverlapStatus = null,
        public readonly ?string $vpcId = null,
        public readonly ?float $sampledStartTime = null,
        public readonly ?float $sampledEndTime = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof IpamAddressHistoryResourceType ? $resourceType : IpamAddressHistoryResourceType::fromValue($resourceType);
        $this->resourceComplianceStatus = $resourceComplianceStatus === null || $resourceComplianceStatus instanceof IpamComplianceStatus ? $resourceComplianceStatus : IpamComplianceStatus::fromValue($resourceComplianceStatus);
        $this->resourceOverlapStatus = $resourceOverlapStatus === null || $resourceOverlapStatus instanceof IpamOverlapStatus ? $resourceOverlapStatus : IpamOverlapStatus::fromValue($resourceOverlapStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamAddressHistoryRecord();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[0];
        self::$SCHEMA_RESOURCE_REGION = $m[1];
        self::$SCHEMA_RESOURCE_TYPE = $m[2];
        self::$SCHEMA_RESOURCE_ID = $m[3];
        self::$SCHEMA_RESOURCE_CIDR = $m[4];
        self::$SCHEMA_RESOURCE_NAME = $m[5];
        self::$SCHEMA_RESOURCE_COMPLIANCE_STATUS = $m[6];
        self::$SCHEMA_RESOURCE_OVERLAP_STATUS = $m[7];
        self::$SCHEMA_VPC_ID = $m[8];
        self::$SCHEMA_SAMPLED_START_TIME = $m[9];
        self::$SCHEMA_SAMPLED_END_TIME = $m[10];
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
        if (isset($this->resourceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER_ID, $this->resourceOwnerId, 0);
        }
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 1);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 2);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 3);
        }
        if (isset($this->resourceCidr)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_CIDR, $this->resourceCidr, 4);
        }
        if (isset($this->resourceName)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_NAME, $this->resourceName, 5);
        }
        if (isset($this->resourceComplianceStatus)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_COMPLIANCE_STATUS, $this->resourceComplianceStatus->value, 6);
        }
        if (isset($this->resourceOverlapStatus)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OVERLAP_STATUS, $this->resourceOverlapStatus->value, 7);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 8);
        }
        if (isset($this->sampledStartTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SAMPLED_START_TIME, $this->sampledStartTime, 9);
        }
        if (isset($this->sampledEndTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_SAMPLED_END_TIME, $this->sampledEndTime, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceOwnerId,
            1 => $this->resourceRegion,
            2 => $this->resourceType,
            3 => $this->resourceId,
            4 => $this->resourceCidr,
            5 => $this->resourceName,
            6 => $this->resourceComplianceStatus,
            7 => $this->resourceOverlapStatus,
            8 => $this->vpcId,
            9 => $this->sampledStartTime,
            10 => $this->sampledEndTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceOwnerId,
            $this->resourceRegion,
            $this->resourceType,
            $this->resourceId,
            $this->resourceCidr,
            $this->resourceName,
            $this->resourceComplianceStatus,
            $this->resourceOverlapStatus,
            $this->vpcId,
            $this->sampledStartTime,
            $this->sampledEndTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
