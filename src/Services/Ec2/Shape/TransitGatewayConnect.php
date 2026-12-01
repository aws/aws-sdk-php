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
 * Describes a transit gateway Connect attachment.
 */
final class TransitGatewayConnect implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayConnect';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TRANSPORT_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_OPTIONS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayAttachmentState $state;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the Connect attachment.
     * @param ?string $transportTransitGatewayAttachmentId The ID of the attachment from which the Connect attachment was
     *        created.
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?TransitGatewayAttachmentState $state The state of the attachment.
     * @param ?float $creationTime The creation time.
     * @param ?TransitGatewayConnectOptions $options The Connect attachment options.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $transportTransitGatewayAttachmentId = null,
        public readonly ?string $transitGatewayId = null,
        TransitGatewayAttachmentState|string|null $state = null,
        public readonly ?float $creationTime = null,
        public readonly ?TransitGatewayConnectOptions $options = null,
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
        $s = Schemas::transitGatewayConnect();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_TRANSPORT_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[1];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_CREATION_TIME = $m[4];
        self::$SCHEMA_OPTIONS = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->transportTransitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSPORT_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transportTransitGatewayAttachmentId, 1);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 4);
        }
        if (isset($this->options)) {
            $serializer->serializeStruct(self::$SCHEMA_OPTIONS, $this->options, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayAttachmentId,
            1 => $this->transportTransitGatewayAttachmentId,
            2 => $this->transitGatewayId,
            3 => $this->state,
            4 => $this->creationTime,
            5 => $this->options,
            6 => $this->tags,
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
            $this->transportTransitGatewayAttachmentId,
            $this->transitGatewayId,
            $this->state,
            $this->creationTime,
            $this->options,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
