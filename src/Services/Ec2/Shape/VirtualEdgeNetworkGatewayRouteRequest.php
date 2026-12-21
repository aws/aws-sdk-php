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
 * Describes a static route to create in a virtual edge network gateway route table.
 */
final class VirtualEdgeNetworkGatewayRouteRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayRouteRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPV4_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_TARGET_TYPE;
    private static Schema $SCHEMA_TARGETS;
    private static Schema $SCHEMA_REACHABILITY_SCOPES;
    private static Schema $SCHEMA_ROUTE_PREFERENCE;

    public readonly ?VirtualEdgeNetworkGatewayRouteTargetType $targetType;

    /**
     * @param ?string $ipv4DestinationCidrBlock The IPv4 CIDR block used for the destination match. You must specify either
     *        Ipv4DestinationCidrBlock or Ipv6DestinationCidrBlock, but not both, and it must match the address family of
     * the route
     *        table.
     * @param ?string $ipv6DestinationCidrBlock The IPv6 CIDR block used for the destination match. You must specify either
     *        Ipv4DestinationCidrBlock or Ipv6DestinationCidrBlock, but not both, and it must match the address family of
     * the route
     *        table.
     * @param ?VirtualEdgeNetworkGatewayRouteTargetType $targetType The type of target for the route, which determines where
     *        the gateway forwards matching traffic. Valid values: blackhole – Drops matching traffic. internet –
     * Forwards
     *        matching traffic to the internet. subnet – Forwards matching traffic to a secondary subnet.
     * @param list<\Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayRouteTargetRequest>|null $targets
     * @param list<\Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayRouteReachabilityScope>|null $reachabilityScopes
     * @param ?int $routePreference The route preference. The gateway uses the most specific route that matches a
     *        destination. When routes for the same destination conflict, the route with the lowest route preference takes
     *        precedence. Valid values are from 0 to 255. The default is 1.
     */
    public function __construct(
        public readonly ?string $ipv4DestinationCidrBlock = null,
        public readonly ?string $ipv6DestinationCidrBlock = null,
        VirtualEdgeNetworkGatewayRouteTargetType|string|null $targetType = null,
        public readonly ?array $targets = null,
        public readonly ?array $reachabilityScopes = null,
        public readonly ?int $routePreference = null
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
        $s = Schemas::virtualEdgeNetworkGatewayRouteRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPV4_DESTINATION_CIDR_BLOCK = $m[0];
        self::$SCHEMA_IPV6_DESTINATION_CIDR_BLOCK = $m[1];
        self::$SCHEMA_TARGET_TYPE = $m[2];
        self::$SCHEMA_TARGETS = $m[3];
        self::$SCHEMA_REACHABILITY_SCOPES = $m[4];
        self::$SCHEMA_ROUTE_PREFERENCE = $m[5];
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
        if (isset($this->ipv4DestinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_DESTINATION_CIDR_BLOCK, $this->ipv4DestinationCidrBlock, 0);
        }
        if (isset($this->ipv6DestinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_DESTINATION_CIDR_BLOCK, $this->ipv6DestinationCidrBlock, 1);
        }
        if (isset($this->targetType)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_TYPE, $this->targetType->value, 2);
        }
        if (isset($this->targets)) {
            $serializer->serializeList(self::$SCHEMA_TARGETS, $this->targets, 3);
        }
        if (isset($this->reachabilityScopes)) {
            $serializer->serializeList(self::$SCHEMA_REACHABILITY_SCOPES, $this->reachabilityScopes, 4);
        }
        if (isset($this->routePreference)) {
            $serializer->serializeInteger(self::$SCHEMA_ROUTE_PREFERENCE, $this->routePreference, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipv4DestinationCidrBlock,
            1 => $this->ipv6DestinationCidrBlock,
            2 => $this->targetType,
            3 => $this->targets,
            4 => $this->reachabilityScopes,
            5 => $this->routePreference,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipv4DestinationCidrBlock,
            $this->ipv6DestinationCidrBlock,
            $this->targetType,
            $this->targets,
            $this->reachabilityScopes,
            $this->routePreference
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
