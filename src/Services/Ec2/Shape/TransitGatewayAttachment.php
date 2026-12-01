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
 * Describes an attachment between a resource and a transit gateway.
 */
final class TransitGatewayAttachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_OWNER_ID;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_ASSOCIATION;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_NAT_GATEWAY_SUPPORT;

    public readonly ?TransitGatewayAttachmentResourceType $resourceType;
    public readonly ?TransitGatewayAttachmentState $state;
    public readonly ?TransitGatewayAttachmentNatGatewaySupportState $natGatewaySupport;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the attachment.
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?string $transitGatewayOwnerId The ID of the Amazon Web Services account that owns the transit gateway.
     * @param ?string $resourceOwnerId The ID of the Amazon Web Services account that owns the resource.
     * @param ?TransitGatewayAttachmentResourceType $resourceType The resource type. Note that the tgw-peering resource type
     *        has been deprecated.
     * @param ?string $resourceId The ID of the resource.
     * @param ?TransitGatewayAttachmentState $state The attachment state. Note that the initiating state has been
     *        deprecated.
     * @param ?TransitGatewayAttachmentAssociation $association The association.
     * @param ?float $creationTime The creation time.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?TransitGatewayAttachmentNatGatewaySupportState $natGatewaySupport The state of NAT gateway support for the
     *        attachment. Only the owner of the transit gateway receives this parameter.
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $transitGatewayOwnerId = null,
        public readonly ?string $resourceOwnerId = null,
        TransitGatewayAttachmentResourceType|string|null $resourceType = null,
        public readonly ?string $resourceId = null,
        TransitGatewayAttachmentState|string|null $state = null,
        public readonly ?TransitGatewayAttachmentAssociation $association = null,
        public readonly ?float $creationTime = null,
        public readonly ?array $tags = null,
        TransitGatewayAttachmentNatGatewaySupportState|string|null $natGatewaySupport = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof TransitGatewayAttachmentResourceType ? $resourceType : TransitGatewayAttachmentResourceType::fromValue($resourceType);
        $this->state = $state === null || $state instanceof TransitGatewayAttachmentState ? $state : TransitGatewayAttachmentState::fromValue($state);
        $this->natGatewaySupport = $natGatewaySupport === null || $natGatewaySupport instanceof TransitGatewayAttachmentNatGatewaySupportState ? $natGatewaySupport : TransitGatewayAttachmentNatGatewaySupportState::fromValue($natGatewaySupport);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_TRANSIT_GATEWAY_OWNER_ID = $m[2];
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[3];
        self::$SCHEMA_RESOURCE_TYPE = $m[4];
        self::$SCHEMA_RESOURCE_ID = $m[5];
        self::$SCHEMA_STATE = $m[6];
        self::$SCHEMA_ASSOCIATION = $m[7];
        self::$SCHEMA_CREATION_TIME = $m[8];
        self::$SCHEMA_TAGS = $m[9];
        self::$SCHEMA_NAT_GATEWAY_SUPPORT = $m[10];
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
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->transitGatewayOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_OWNER_ID, $this->transitGatewayOwnerId, 2);
        }
        if (isset($this->resourceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER_ID, $this->resourceOwnerId, 3);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 4);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 5);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 6);
        }
        if (isset($this->association)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSOCIATION, $this->association, 7);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 8);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 9);
        }
        if (isset($this->natGatewaySupport)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_SUPPORT, $this->natGatewaySupport->value, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->transitGatewayId,
            2 => $this->transitGatewayOwnerId,
            3 => $this->resourceOwnerId,
            4 => $this->resourceType,
            5 => $this->resourceId,
            6 => $this->state,
            7 => $this->association,
            8 => $this->creationTime,
            9 => $this->tags,
            10 => $this->natGatewaySupport,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayAttachmentId,
            $this->transitGatewayId,
            $this->transitGatewayOwnerId,
            $this->resourceOwnerId,
            $this->resourceType,
            $this->resourceId,
            $this->state,
            $this->association,
            $this->creationTime,
            $this->tags,
            $this->natGatewaySupport
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
