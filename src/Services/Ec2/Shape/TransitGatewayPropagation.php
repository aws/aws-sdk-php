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
 * Describes route propagation.
 */
final class TransitGatewayPropagation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayPropagation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID;

    public readonly ?TransitGatewayAttachmentResourceType $resourceType;
    public readonly ?TransitGatewayPropagationState $state;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the attachment.
     * @param ?string $resourceId The ID of the resource.
     * @param ?TransitGatewayAttachmentResourceType $resourceType The resource type. Note that the tgw-peering resource type
     *        has been deprecated.
     * @param ?string $transitGatewayRouteTableId The ID of the transit gateway route table.
     * @param ?TransitGatewayPropagationState $state The state.
     * @param ?string $transitGatewayRouteTableAnnouncementId The ID of the transit gateway route table announcement.
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $resourceId = null,
        TransitGatewayAttachmentResourceType|string|null $resourceType = null,
        public readonly ?string $transitGatewayRouteTableId = null,
        TransitGatewayPropagationState|string|null $state = null,
        public readonly ?string $transitGatewayRouteTableAnnouncementId = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof TransitGatewayAttachmentResourceType ? $resourceType : TransitGatewayAttachmentResourceType::fromValue($resourceType);
        $this->state = $state === null || $state instanceof TransitGatewayPropagationState ? $state : TransitGatewayPropagationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayPropagation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_RESOURCE_ID = $m[1];
        self::$SCHEMA_RESOURCE_TYPE = $m[2];
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID = $m[5];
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
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 1);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 2);
        }
        if (isset($this->transitGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID, $this->transitGatewayRouteTableId, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->transitGatewayRouteTableAnnouncementId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID, $this->transitGatewayRouteTableAnnouncementId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->resourceId,
            2 => $this->resourceType,
            3 => $this->transitGatewayRouteTableId,
            4 => $this->state,
            5 => $this->transitGatewayRouteTableAnnouncementId,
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
            $this->resourceId,
            $this->resourceType,
            $this->transitGatewayRouteTableId,
            $this->state,
            $this->transitGatewayRouteTableAnnouncementId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
