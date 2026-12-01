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
 * Describes a Transit Gateway attachment for a Client VPN endpoint.
 */
final class TransitGatewayClientVpnAttachment implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayClientVpnAttachment';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_CLIENT_VPN_ENDPOINT_ID;
    private static Schema $SCHEMA_CLIENT_VPN_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATION_TIME;

    public readonly ?TransitGatewayAttachmentStatusType $state;

    /**
     * @param ?string $transitGatewayAttachmentId The ID of the Transit Gateway attachment.
     * @param ?string $transitGatewayId The ID of the Transit Gateway.
     * @param ?string $clientVpnEndpointId The ID of the Client VPN endpoint.
     * @param ?string $clientVpnOwnerId The ID of the Amazon Web Services account that owns the Client VPN endpoint.
     * @param ?TransitGatewayAttachmentStatusType $state The state of the Transit Gateway attachment.
     * @param ?string $creationTime The date and time the Transit Gateway attachment was created.
     */
    public function __construct(
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $clientVpnEndpointId = null,
        public readonly ?string $clientVpnOwnerId = null,
        TransitGatewayAttachmentStatusType|string|null $state = null,
        public readonly ?string $creationTime = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayAttachmentStatusType ? $state : TransitGatewayAttachmentStatusType::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayClientVpnAttachment();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID = $m[2];
        self::$SCHEMA_CLIENT_VPN_OWNER_ID = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_CREATION_TIME = $m[5];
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
        if (isset($this->clientVpnEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_VPN_ENDPOINT_ID, $this->clientVpnEndpointId, 2);
        }
        if (isset($this->clientVpnOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_VPN_OWNER_ID, $this->clientVpnOwnerId, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeString(self::$SCHEMA_CREATION_TIME, $this->creationTime, 5);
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
            2 => $this->clientVpnEndpointId,
            3 => $this->clientVpnOwnerId,
            4 => $this->state,
            5 => $this->creationTime,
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
            $this->clientVpnEndpointId,
            $this->clientVpnOwnerId,
            $this->state,
            $this->creationTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
