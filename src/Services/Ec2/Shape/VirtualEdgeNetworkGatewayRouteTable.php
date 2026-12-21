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
 * Describes a virtual edge network gateway route table.
 */
final class VirtualEdgeNetworkGatewayRouteTable implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayRouteTable';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ARN;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_ADDRESS_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TAGS;

    public readonly ?VirtualEdgeNetworkGatewayRouteTableAddressType $addressType;
    public readonly ?VirtualEdgeNetworkGatewayRouteTableState $state;

    /**
     * @param ?string $virtualEdgeNetworkGatewayRouteTableId The ID of the route table.
     * @param ?string $virtualEdgeNetworkGatewayRouteTableArn The Amazon Resource Name (ARN) of the route table.
     * @param ?string $virtualEdgeNetworkGatewayId The ID of the virtual edge network gateway that contains the route table.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the route table.
     * @param ?VirtualEdgeNetworkGatewayRouteTableAddressType $addressType The address family of the route table.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the route table.
     * @param ?string $availabilityZone The Availability Zone of the route table.
     * @param ?VirtualEdgeNetworkGatewayRouteTableState $state The state of the route table.
     * @param ?string $stateReason The reason for the current state of the route table.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayRouteTableId = null,
        public readonly ?string $virtualEdgeNetworkGatewayRouteTableArn = null,
        public readonly ?string $virtualEdgeNetworkGatewayId = null,
        public readonly ?string $ownerId = null,
        VirtualEdgeNetworkGatewayRouteTableAddressType|string|null $addressType = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $availabilityZone = null,
        VirtualEdgeNetworkGatewayRouteTableState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $tags = null
    ) {
        $this->addressType = $addressType === null || $addressType instanceof VirtualEdgeNetworkGatewayRouteTableAddressType ? $addressType : VirtualEdgeNetworkGatewayRouteTableAddressType::fromValue($addressType);
        $this->state = $state === null || $state instanceof VirtualEdgeNetworkGatewayRouteTableState ? $state : VirtualEdgeNetworkGatewayRouteTableState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkGatewayRouteTable();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ARN = $m[1];
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_ADDRESS_TYPE = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[6];
        self::$SCHEMA_STATE = $m[7];
        self::$SCHEMA_STATE_REASON = $m[8];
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
        if (isset($this->virtualEdgeNetworkGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID, $this->virtualEdgeNetworkGatewayRouteTableId, 0);
        }
        if (isset($this->virtualEdgeNetworkGatewayRouteTableArn)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ARN, $this->virtualEdgeNetworkGatewayRouteTableArn, 1);
        }
        if (isset($this->virtualEdgeNetworkGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ID, $this->virtualEdgeNetworkGatewayId, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->addressType)) {
            $serializer->serializeString(self::$SCHEMA_ADDRESS_TYPE, $this->addressType->value, 4);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 5);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 6);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 7);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 8);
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
            0 => $this->virtualEdgeNetworkGatewayRouteTableId,
            1 => $this->virtualEdgeNetworkGatewayRouteTableArn,
            2 => $this->virtualEdgeNetworkGatewayId,
            3 => $this->ownerId,
            4 => $this->addressType,
            5 => $this->availabilityZoneId,
            6 => $this->availabilityZone,
            7 => $this->state,
            8 => $this->stateReason,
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
            $this->virtualEdgeNetworkGatewayRouteTableId,
            $this->virtualEdgeNetworkGatewayRouteTableArn,
            $this->virtualEdgeNetworkGatewayId,
            $this->ownerId,
            $this->addressType,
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
