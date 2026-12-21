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
 * Describes a virtual edge network gateway.
 */
final class VirtualEdgeNetworkGateway implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGateway';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TAGS;

    public readonly ?VirtualEdgeNetworkGatewayState $state;

    /**
     * @param ?string $virtualEdgeNetworkGatewayId The ID of the virtual edge network gateway.
     * @param ?string $virtualEdgeNetworkGatewayArn The Amazon Resource Name (ARN) of the virtual edge network gateway.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the virtual edge network gateway.
     * @param ?string $secondaryNetworkId The ID of the secondary network that contains the virtual edge network gateway.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the virtual edge network gateway.
     * @param ?string $availabilityZone The Availability Zone of the virtual edge network gateway.
     * @param ?VirtualEdgeNetworkGatewayState $state The state of the virtual edge network gateway.
     * @param ?string $stateReason The reason for the current state of the virtual edge network gateway.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayId = null,
        public readonly ?string $virtualEdgeNetworkGatewayArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $secondaryNetworkId = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $availabilityZone = null,
        VirtualEdgeNetworkGatewayState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof VirtualEdgeNetworkGatewayState ? $state : VirtualEdgeNetworkGatewayState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkGateway();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID = $m[0];
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ARN = $m[1];
        self::$SCHEMA_OWNER_ID = $m[2];
        self::$SCHEMA_SECONDARY_NETWORK_ID = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[5];
        self::$SCHEMA_STATE = $m[6];
        self::$SCHEMA_STATE_REASON = $m[7];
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
        if (isset($this->virtualEdgeNetworkGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID, $this->virtualEdgeNetworkGatewayId, 0);
        }
        if (isset($this->virtualEdgeNetworkGatewayArn)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ARN, $this->virtualEdgeNetworkGatewayArn, 1);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 2);
        }
        if (isset($this->secondaryNetworkId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ID, $this->secondaryNetworkId, 3);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 4);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 5);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 6);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 7);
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
            0 => $this->virtualEdgeNetworkGatewayId,
            1 => $this->virtualEdgeNetworkGatewayArn,
            2 => $this->ownerId,
            3 => $this->secondaryNetworkId,
            4 => $this->availabilityZoneId,
            5 => $this->availabilityZone,
            6 => $this->state,
            7 => $this->stateReason,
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
            $this->virtualEdgeNetworkGatewayId,
            $this->virtualEdgeNetworkGatewayArn,
            $this->ownerId,
            $this->secondaryNetworkId,
            $this->availabilityZoneId,
            $this->availabilityZone,
            $this->state,
            $this->stateReason,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
