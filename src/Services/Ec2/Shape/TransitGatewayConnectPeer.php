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
 * Describes a transit gateway Connect peer.
 */
final class TransitGatewayConnectPeer implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayConnectPeer';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_CONNECT_PEER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_CONNECT_PEER_CONFIGURATION;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayConnectPeerState $state;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the Connect attachment.
     * @param ?string $transitGatewayConnectPeerId The ID of the Connect peer.
     * @param ?TransitGatewayConnectPeerState $state The state of the Connect peer.
     * @param ?float $creationTime The creation time.
     * @param ?TransitGatewayConnectPeerConfiguration $connectPeerConfiguration The Connect peer details.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $transitGatewayConnectPeerId = null,
        TransitGatewayConnectPeerState|string|null $state = null,
        public readonly ?float $creationTime = null,
        public readonly ?TransitGatewayConnectPeerConfiguration $connectPeerConfiguration = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayConnectPeerState ? $state : TransitGatewayConnectPeerState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayConnectPeer();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_CONNECT_PEER_ID = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_CREATION_TIME = $m[3];
        self::$SCHEMA_CONNECT_PEER_CONFIGURATION = $m[4];
        self::$SCHEMA_TAGS = $m[5];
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
        if (isset($this->transitGatewayConnectPeerId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_CONNECT_PEER_ID, $this->transitGatewayConnectPeerId, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 3);
        }
        if (isset($this->connectPeerConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_CONNECT_PEER_CONFIGURATION, $this->connectPeerConfiguration, 4);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->transitGatewayConnectPeerId,
            2 => $this->state,
            3 => $this->creationTime,
            4 => $this->connectPeerConfiguration,
            5 => $this->tags,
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
            $this->transitGatewayConnectPeerId,
            $this->state,
            $this->creationTime,
            $this->connectPeerConfiguration,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
