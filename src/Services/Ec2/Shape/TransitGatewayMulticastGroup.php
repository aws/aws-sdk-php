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
 * Describes the transit gateway multicast group resources.
 */
final class TransitGatewayMulticastGroup implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayMulticastGroup';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_IP_ADDRESS;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_GROUP_MEMBER;
    private static Schema $SCHEMA_GROUP_SOURCE;
    private static Schema $SCHEMA_MEMBER_TYPE;
    private static Schema $SCHEMA_SOURCE_TYPE;

    public readonly ?TransitGatewayAttachmentResourceType $resourceType;
    public readonly ?MembershipType $memberType;
    public readonly ?MembershipType $sourceType;

    /**
     * @param ?string $groupIpAddress The IP address assigned to the transit gateway multicast group.
     * @param ?string $transitGatewayAttachmentId The ID of the transit gateway attachment.
     * @param ?string $subnetId The ID of the subnet.
     * @param ?string $resourceId The ID of the resource.
     * @param ?TransitGatewayAttachmentResourceType $resourceType The type of resource, for example a VPC attachment.
     * @param ?string $resourceOwnerId The ID of the Amazon Web Services account that owns the transit gateway multicast
     *        domain group resource.
     * @param ?string $networkInterfaceId The ID of the transit gateway attachment.
     * @param ?bool $groupMember Indicates that the resource is a transit gateway multicast group member.
     * @param ?bool $groupSource Indicates that the resource is a transit gateway multicast group member.
     * @param ?MembershipType $memberType The member type (for example, static).
     * @param ?MembershipType $sourceType The source type.
     */
    public function __construct(
        public readonly ?string $groupIpAddress = null,
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $resourceId = null,
        TransitGatewayAttachmentResourceType|string|null $resourceType = null,
        public readonly ?string $resourceOwnerId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?bool $groupMember = null,
        public readonly ?bool $groupSource = null,
        MembershipType|string|null $memberType = null,
        MembershipType|string|null $sourceType = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof TransitGatewayAttachmentResourceType ? $resourceType : TransitGatewayAttachmentResourceType::fromValue($resourceType);
        $this->memberType = $memberType === null || $memberType instanceof MembershipType ? $memberType : MembershipType::fromValue($memberType);
        $this->sourceType = $sourceType === null || $sourceType instanceof MembershipType ? $sourceType : MembershipType::fromValue($sourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayMulticastGroup();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_IP_ADDRESS = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[1];
        self::$SCHEMA_SUBNET_ID = $m[2];
        self::$SCHEMA_RESOURCE_ID = $m[3];
        self::$SCHEMA_RESOURCE_TYPE = $m[4];
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[5];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[6];
        self::$SCHEMA_GROUP_MEMBER = $m[7];
        self::$SCHEMA_GROUP_SOURCE = $m[8];
        self::$SCHEMA_MEMBER_TYPE = $m[9];
        self::$SCHEMA_SOURCE_TYPE = $m[10];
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
        if (isset($this->groupIpAddress)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_IP_ADDRESS, $this->groupIpAddress, 0);
        }
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 1);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 2);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 3);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 4);
        }
        if (isset($this->resourceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER_ID, $this->resourceOwnerId, 5);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 6);
        }
        if (isset($this->groupMember)) {
            $serializer->serializeBoolean(self::$SCHEMA_GROUP_MEMBER, $this->groupMember, 7);
        }
        if (isset($this->groupSource)) {
            $serializer->serializeBoolean(self::$SCHEMA_GROUP_SOURCE, $this->groupSource, 8);
        }
        if (isset($this->memberType)) {
            $serializer->serializeString(self::$SCHEMA_MEMBER_TYPE, $this->memberType->value, 9);
        }
        if (isset($this->sourceType)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_TYPE, $this->sourceType->value, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupIpAddress,
            1 => $this->transitGatewayAttachmentId,
            2 => $this->subnetId,
            3 => $this->resourceId,
            4 => $this->resourceType,
            5 => $this->resourceOwnerId,
            6 => $this->networkInterfaceId,
            7 => $this->groupMember,
            8 => $this->groupSource,
            9 => $this->memberType,
            10 => $this->sourceType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupIpAddress,
            $this->transitGatewayAttachmentId,
            $this->subnetId,
            $this->resourceId,
            $this->resourceType,
            $this->resourceOwnerId,
            $this->networkInterfaceId,
            $this->groupMember,
            $this->groupSource,
            $this->memberType,
            $this->sourceType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
