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
 * Describes an allowed advertisement for a virtual edge network gateway.
 */
final class VirtualEdgeNetworkGatewayAllowedAdvertisement implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayAllowedAdvertisement';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TYPES;

    public readonly ?VirtualEdgeNetworkGatewayAllowedAdvertisementState $state;

    /**
     * @param ?string $virtualEdgeNetworkGatewayId The ID of the virtual edge network gateway.
     * @param ?string $ipamPoolId The ID of the IPAM pool that manages the CIDR block.
     * @param ?string $ipv4CidrBlock The IPv4 CIDR block that the virtual edge network gateway is allowed to advertise.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block that the virtual edge network gateway is allowed to advertise.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the allowed advertisement.
     * @param ?VirtualEdgeNetworkGatewayAllowedAdvertisementState $state The state of the allowed advertisement.
     * @param ?string $stateReason The reason for the current state of the allowed advertisement.
     * @param list<\Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayAllowedAdvertisementType>|null $types
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayId = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $ipv4CidrBlock = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?string $ownerId = null,
        VirtualEdgeNetworkGatewayAllowedAdvertisementState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $types = null
    ) {
        $this->state = $state === null || $state instanceof VirtualEdgeNetworkGatewayAllowedAdvertisementState ? $state : VirtualEdgeNetworkGatewayAllowedAdvertisementState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkGatewayAllowedAdvertisement();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID = $m[0];
        self::$SCHEMA_IPAM_POOL_ID = $m[1];
        self::$SCHEMA_IPV4_CIDR_BLOCK = $m[2];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_STATE_REASON = $m[6];
        self::$SCHEMA_TYPES = $m[7];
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
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 1);
        }
        if (isset($this->ipv4CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_CIDR_BLOCK, $this->ipv4CidrBlock, 2);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 5);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 6);
        }
        if (isset($this->types)) {
            $serializer->serializeList(self::$SCHEMA_TYPES, $this->types, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkGatewayId,
            1 => $this->ipamPoolId,
            2 => $this->ipv4CidrBlock,
            3 => $this->ipv6CidrBlock,
            4 => $this->ownerId,
            5 => $this->state,
            6 => $this->stateReason,
            7 => $this->types,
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
            $this->ipamPoolId,
            $this->ipv4CidrBlock,
            $this->ipv6CidrBlock,
            $this->ownerId,
            $this->state,
            $this->stateReason,
            $this->types
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
