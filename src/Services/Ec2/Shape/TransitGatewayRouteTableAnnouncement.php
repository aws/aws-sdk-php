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
 * Describes a transit gateway route table announcement.
 */
final class TransitGatewayRouteTableAnnouncement implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayRouteTableAnnouncement';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_CORE_NETWORK_ID;
    private static Schema $SCHEMA_PEER_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_PEER_CORE_NETWORK_ID;
    private static Schema $SCHEMA_PEERING_ATTACHMENT_ID;
    private static Schema $SCHEMA_ANNOUNCEMENT_DIRECTION;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayRouteTableAnnouncementDirection $announcementDirection;
    public readonly ?TransitGatewayRouteTableAnnouncementState $state;

    /**
     * @param ?string $transitGatewayRouteTableAnnouncementId The ID of the transit gateway route table announcement.
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?string $coreNetworkId The ID of the core network for the transit gateway route table announcement.
     * @param ?string $peerTransitGatewayId The ID of the peer transit gateway.
     * @param ?string $peerCoreNetworkId The ID of the core network ID for the peer.
     * @param ?string $peeringAttachmentId The ID of the peering attachment.
     * @param ?TransitGatewayRouteTableAnnouncementDirection $announcementDirection The direction for the route table
     *        announcement.
     * @param ?string $transitGatewayRouteTableId The ID of the transit gateway route table.
     * @param ?TransitGatewayRouteTableAnnouncementState $state The state of the transit gateway announcement.
     * @param ?float $creationTime The timestamp when the transit gateway route table announcement was created.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayRouteTableAnnouncementId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $coreNetworkId = null,
        public readonly ?string $peerTransitGatewayId = null,
        public readonly ?string $peerCoreNetworkId = null,
        public readonly ?string $peeringAttachmentId = null,
        TransitGatewayRouteTableAnnouncementDirection|string|null $announcementDirection = null,
        public readonly ?string $transitGatewayRouteTableId = null,
        TransitGatewayRouteTableAnnouncementState|string|null $state = null,
        public readonly ?float $creationTime = null,
        public readonly ?array $tags = null
    ) {
        $this->announcementDirection = $announcementDirection === null || $announcementDirection instanceof TransitGatewayRouteTableAnnouncementDirection ? $announcementDirection : TransitGatewayRouteTableAnnouncementDirection::fromValue($announcementDirection);
        $this->state = $state === null || $state instanceof TransitGatewayRouteTableAnnouncementState ? $state : TransitGatewayRouteTableAnnouncementState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayRouteTableAnnouncement();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_CORE_NETWORK_ID = $m[2];
        self::$SCHEMA_PEER_TRANSIT_GATEWAY_ID = $m[3];
        self::$SCHEMA_PEER_CORE_NETWORK_ID = $m[4];
        self::$SCHEMA_PEERING_ATTACHMENT_ID = $m[5];
        self::$SCHEMA_ANNOUNCEMENT_DIRECTION = $m[6];
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID = $m[7];
        self::$SCHEMA_STATE = $m[8];
        self::$SCHEMA_CREATION_TIME = $m[9];
        self::$SCHEMA_TAGS = $m[10];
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
        if (isset($this->transitGatewayRouteTableAnnouncementId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID, $this->transitGatewayRouteTableAnnouncementId, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->coreNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_CORE_NETWORK_ID, $this->coreNetworkId, 2);
        }
        if (isset($this->peerTransitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_PEER_TRANSIT_GATEWAY_ID, $this->peerTransitGatewayId, 3);
        }
        if (isset($this->peerCoreNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_PEER_CORE_NETWORK_ID, $this->peerCoreNetworkId, 4);
        }
        if (isset($this->peeringAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_PEERING_ATTACHMENT_ID, $this->peeringAttachmentId, 5);
        }
        if (isset($this->announcementDirection)) {
            $serializer->serializeString(self::$SCHEMA_ANNOUNCEMENT_DIRECTION, $this->announcementDirection->value, 6);
        }
        if (isset($this->transitGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID, $this->transitGatewayRouteTableId, 7);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 8);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 9);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayRouteTableAnnouncementId,
            1 => $this->transitGatewayId,
            2 => $this->coreNetworkId,
            3 => $this->peerTransitGatewayId,
            4 => $this->peerCoreNetworkId,
            5 => $this->peeringAttachmentId,
            6 => $this->announcementDirection,
            7 => $this->transitGatewayRouteTableId,
            8 => $this->state,
            9 => $this->creationTime,
            10 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayRouteTableAnnouncementId,
            $this->transitGatewayId,
            $this->coreNetworkId,
            $this->peerTransitGatewayId,
            $this->peerCoreNetworkId,
            $this->peeringAttachmentId,
            $this->announcementDirection,
            $this->transitGatewayRouteTableId,
            $this->state,
            $this->creationTime,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
