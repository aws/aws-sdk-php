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
 * Contains information about a transit gateway network function attachment, including the attachment ID, the transit
 * gateway, the endpoint service, the Availability Zones, and the state of the attachment.
 */
final class TransitGatewayNetworkFunctionAttachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayNetworkFunctionAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_OWNER_ID;
    private static Schema $SCHEMA_RESOURCE_OWNER_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_IDS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayAttachmentState $state;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the attachment.
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?string $transitGatewayOwnerId The ID of the Amazon Web Services account that owns the transit gateway.
     * @param ?string $resourceOwnerId The ID of the Amazon Web Services account that owns the attachment.
     * @param ?string $resourceId The name of the Gateway Load Balancer endpoint service.
     * @param list<string>|null $availabilityZones
     * @param list<string>|null $availabilityZoneIds
     * @param ?TransitGatewayAttachmentState $state The state of the attachment.
     * @param ?float $creationTime The date and time the attachment was created.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $transitGatewayOwnerId = null,
        public readonly ?string $resourceOwnerId = null,
        public readonly ?string $resourceId = null,
        public readonly ?array $availabilityZones = null,
        public readonly ?array $availabilityZoneIds = null,
        TransitGatewayAttachmentState|string|null $state = null,
        public readonly ?float $creationTime = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayAttachmentState ? $state : TransitGatewayAttachmentState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayNetworkFunctionAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_TRANSIT_GATEWAY_OWNER_ID = $m[2];
        self::$SCHEMA_RESOURCE_OWNER_ID = $m[3];
        self::$SCHEMA_RESOURCE_ID = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONES = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE_IDS = $m[6];
        self::$SCHEMA_STATE = $m[7];
        self::$SCHEMA_CREATION_TIME = $m[8];
        self::$SCHEMA_TAGS = $m[9];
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
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 4);
        }
        if (isset($this->availabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONES, $this->availabilityZones, 5);
        }
        if (isset($this->availabilityZoneIds)) {
            $serializer->serializeList(self::$SCHEMA_AVAILABILITY_ZONE_IDS, $this->availabilityZoneIds, 6);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 7);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 8);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 9);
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
            4 => $this->resourceId,
            5 => $this->availabilityZones,
            6 => $this->availabilityZoneIds,
            7 => $this->state,
            8 => $this->creationTime,
            9 => $this->tags,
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
            $this->resourceId,
            $this->availabilityZones,
            $this->availabilityZoneIds,
            $this->state,
            $this->creationTime,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
