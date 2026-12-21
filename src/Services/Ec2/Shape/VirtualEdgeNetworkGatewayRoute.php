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
 * Describes a static route in a virtual edge network gateway route table.
 */
final class VirtualEdgeNetworkGatewayRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_IPV4_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_TARGET_TYPE;
    private static Schema $SCHEMA_TARGETS;
    private static Schema $SCHEMA_REACHABILITY_SCOPES;
    private static Schema $SCHEMA_ROUTE_PREFERENCE;
    private static Schema $SCHEMA_MTU;
    private static Schema $SCHEMA_OWNER_ID;

    public readonly ?VirtualEdgeNetworkGatewayRouteTargetType $targetType;

    /**
     * @param ?string $virtualEdgeNetworkGatewayRouteTableId The ID of the virtual edge network gateway route table.
     * @param ?string $ipv4DestinationCidrBlock The IPv4 CIDR block used for the destination match.
     * @param ?string $ipv6DestinationCidrBlock The IPv6 CIDR block used for the destination match.
     * @param ?VirtualEdgeNetworkGatewayRouteTargetType $targetType The type of target for the route, which determines where
     *        the gateway forwards matching traffic. Valid values: blackhole – Drops matching traffic. internet –
     * Forwards
     *        matching traffic to the internet. subnet – Forwards matching traffic to a secondary subnet.
     * @param list<\Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayRouteTarget>|null $targets
     * @param list<\Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayRouteReachabilityScope>|null $reachabilityScopes
     * @param ?int $routePreference The route preference. The gateway uses the most specific route that matches a
     *        destination. When routes for the same destination conflict, the route with the lowest route preference takes
     *        precedence. The default is 1 for static routes and 100 for routes learned from route server peers.
     * @param ?int $mtu The maximum transmission unit (MTU), in bytes, for the route. The MTU is 1500 for routes with the
     *        target type internet, and 8500 for other routes.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the route.
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkGatewayRouteTableId = null,
        public readonly ?string $ipv4DestinationCidrBlock = null,
        public readonly ?string $ipv6DestinationCidrBlock = null,
        VirtualEdgeNetworkGatewayRouteTargetType|string|null $targetType = null,
        public readonly ?array $targets = null,
        public readonly ?array $reachabilityScopes = null,
        public readonly ?int $routePreference = null,
        public readonly ?int $mtu = null,
        public readonly ?string $ownerId = null
    ) {
        $this->targetType = $targetType === null || $targetType instanceof VirtualEdgeNetworkGatewayRouteTargetType ? $targetType : VirtualEdgeNetworkGatewayRouteTargetType::fromValue($targetType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkGatewayRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_IPV4_DESTINATION_CIDR_BLOCK = $m[1];
        self::$SCHEMA_IPV6_DESTINATION_CIDR_BLOCK = $m[2];
        self::$SCHEMA_TARGET_TYPE = $m[3];
        self::$SCHEMA_TARGETS = $m[4];
        self::$SCHEMA_REACHABILITY_SCOPES = $m[5];
        self::$SCHEMA_ROUTE_PREFERENCE = $m[6];
        self::$SCHEMA_MTU = $m[7];
        self::$SCHEMA_OWNER_ID = $m[8];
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
        if (isset($this->ipv4DestinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_DESTINATION_CIDR_BLOCK, $this->ipv4DestinationCidrBlock, 1);
        }
        if (isset($this->ipv6DestinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_DESTINATION_CIDR_BLOCK, $this->ipv6DestinationCidrBlock, 2);
        }
        if (isset($this->targetType)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_TYPE, $this->targetType->value, 3);
        }
        if (isset($this->targets)) {
            $serializer->serializeList(self::$SCHEMA_TARGETS, $this->targets, 4);
        }
        if (isset($this->reachabilityScopes)) {
            $serializer->serializeList(self::$SCHEMA_REACHABILITY_SCOPES, $this->reachabilityScopes, 5);
        }
        if (isset($this->routePreference)) {
            $serializer->serializeInteger(self::$SCHEMA_ROUTE_PREFERENCE, $this->routePreference, 6);
        }
        if (isset($this->mtu)) {
            $serializer->serializeInteger(self::$SCHEMA_MTU, $this->mtu, 7);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkGatewayRouteTableId,
            1 => $this->ipv4DestinationCidrBlock,
            2 => $this->ipv6DestinationCidrBlock,
            3 => $this->targetType,
            4 => $this->targets,
            5 => $this->reachabilityScopes,
            6 => $this->routePreference,
            7 => $this->mtu,
            8 => $this->ownerId,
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
            $this->ipv4DestinationCidrBlock,
            $this->ipv6DestinationCidrBlock,
            $this->targetType,
            $this->targets,
            $this->reachabilityScopes,
            $this->routePreference,
            $this->mtu,
            $this->ownerId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
