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
 * Describes the multicast domain associations.
 */
final class TransitGatewayMulticastDomainAssociations implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayMulticastDomainAssociations';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_SUBNETS;

    public readonly ?TransitGatewayAttachmentResourceType $resourceType;

    /**
     * @param ?string $transitGatewayMulticastDomainId The ID of the transit gateway multicast domain.
     * @param ?string $transitGatewayAttachmentId The ID of the transit gateway attachment.
     * @param ?string $resourceId The ID of the resource.
     * @param ?TransitGatewayAttachmentResourceType $resourceType The type of resource, for example a VPC attachment.
     * @param ?string $resourceOwnerId The ID of the Amazon Web Services account that owns the resource.
     * @param list<\Aws\Services\Ec2\Shape\SubnetAssociation>|null $subnets
     */
    public function __construct(
        public readonly ?string $transitGatewayMulticastDomainId = null,
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $resourceId = null,
        TransitGatewayAttachmentResourceType|string|null $resourceType = null,
        public readonly ?string $resourceOwnerId = null,
        public readonly ?array $subnets = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof TransitGatewayAttachmentResourceType ? $resourceType : TransitGatewayAttachmentResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayMulticastDomainAssociations();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[1];
        self::$SCHEMA_RESOURCE_ID = $m[2];
        self::$SCHEMA_RESOURCE_TYPE = $m[3];
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[4];
        self::$SCHEMA_SUBNETS = $m[5];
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
        if (isset($this->transitGatewayMulticastDomainId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_MULTICAST_DOMAIN_ID, $this->transitGatewayMulticastDomainId, 0);
        }
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 1);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 2);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 3);
        }
        if (isset($this->resourceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER_ID, $this->resourceOwnerId, 4);
        }
        if (isset($this->subnets)) {
            $serializer->serializeList(self::$SCHEMA_SUBNETS, $this->subnets, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayMulticastDomainId,
            1 => $this->transitGatewayAttachmentId,
            2 => $this->resourceId,
            3 => $this->resourceType,
            4 => $this->resourceOwnerId,
            5 => $this->subnets,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayMulticastDomainId,
            $this->transitGatewayAttachmentId,
            $this->resourceId,
            $this->resourceType,
            $this->resourceOwnerId,
            $this->subnets
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
