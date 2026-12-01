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
 * Describes the transit gateway peering attachment.
 */
final class TransitGatewayPeeringAttachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayPeeringAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_ACCEPTER_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_REQUESTER_TGW_INFO;
    private static Schema $SCHEMA_ACCEPTER_TGW_INFO;
    private static Schema $SCHEMA_OPTIONS;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayAttachmentState $state;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the transit gateway peering attachment.
     * @param ?string $accepterTransitGatewayAttachmentId The ID of the accepter transit gateway attachment.
     * @param ?PeeringTgwInfo $requesterTgwInfo Information about the requester transit gateway.
     * @param ?PeeringTgwInfo $accepterTgwInfo Information about the accepter transit gateway.
     * @param ?TransitGatewayPeeringAttachmentOptions $options Details about the transit gateway peering attachment.
     * @param ?PeeringAttachmentStatus $status The status of the transit gateway peering attachment.
     * @param ?TransitGatewayAttachmentState $state The state of the transit gateway peering attachment. Note that the
     *        initiating state has been deprecated.
     * @param ?float $creationTime The time the transit gateway peering attachment was created.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $accepterTransitGatewayAttachmentId = null,
        public readonly ?PeeringTgwInfo $requesterTgwInfo = null,
        public readonly ?PeeringTgwInfo $accepterTgwInfo = null,
        public readonly ?TransitGatewayPeeringAttachmentOptions $options = null,
        public readonly ?PeeringAttachmentStatus $status = null,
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
        $s = Schemas::transitGatewayPeeringAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_ACCEPTER_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[1];
        self::$SCHEMA_REQUESTER_TGW_INFO = $m[2];
        self::$SCHEMA_ACCEPTER_TGW_INFO = $m[3];
        self::$SCHEMA_OPTIONS = $m[4];
        self::$SCHEMA_STATUS = $m[5];
        self::$SCHEMA_STATE = $m[6];
        self::$SCHEMA_CREATION_TIME = $m[7];
        self::$SCHEMA_TAGS = $m[8];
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
        if (isset($this->accepterTransitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_ACCEPTER_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->accepterTransitGatewayAttachmentId, 1);
        }
        if (isset($this->requesterTgwInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_REQUESTER_TGW_INFO, $this->requesterTgwInfo, 2);
        }
        if (isset($this->accepterTgwInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_ACCEPTER_TGW_INFO, $this->accepterTgwInfo, 3);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 4);
        }
        if (isset($this->status)) {
            $serializer->serializeStruct(self::$SCHEMA_STATUS, $this->status, 5);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 6);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->accepterTransitGatewayAttachmentId,
            2 => $this->requesterTgwInfo,
            3 => $this->accepterTgwInfo,
            4 => $this->options,
            5 => $this->status,
            6 => $this->state,
            7 => $this->creationTime,
            8 => $this->tags,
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
            $this->accepterTransitGatewayAttachmentId,
            $this->requesterTgwInfo,
            $this->accepterTgwInfo,
            $this->options,
            $this->status,
            $this->state,
            $this->creationTime,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
