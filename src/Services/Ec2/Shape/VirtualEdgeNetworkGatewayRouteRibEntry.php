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
 * Describes a route in the routing information base (RIB) of a virtual edge network gateway route table.
 */
final class VirtualEdgeNetworkGatewayRouteRibEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayRouteRibEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPV4_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_TARGET_TYPE;
    private static Schema $SCHEMA_TARGETS;
    private static Schema $SCHEMA_ANNOUNCEMENT_TARGET;
    private static Schema $SCHEMA_BORDER_SCOPE;
    private static Schema $SCHEMA_INTERNET_SCOPE;
    private static Schema $SCHEMA_PREPEND_COUNT;
    private static Schema $SCHEMA_ROUTE_PREFERENCE;
    private static Schema $SCHEMA_ORIGIN;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_AS_PATH_LENGTH;
    private static Schema $SCHEMA_MED;
    private static Schema $SCHEMA_LOCAL_PREF;
    private static Schema $SCHEMA_MTU;
    private static Schema $SCHEMA_FILTERED;
    private static Schema $SCHEMA_FILTERED_REASON;

    public readonly ?VirtualEdgeNetworkGatewayRouteTargetType $targetType;
    public readonly ?VirtualEdgeNetworkGatewayRouteAnnouncementTarget $announcementTarget;
    public readonly ?VirtualEdgeNetworkGatewayRouteBorderScope $borderScope;
    public readonly ?VirtualEdgeNetworkGatewayRouteInternetScope $internetScope;
    public readonly ?VirtualEdgeNetworkGatewayRouteOrigin $origin;
    public readonly ?VirtualEdgeNetworkGatewayRouteStatus $status;
    public readonly ?VirtualEdgeNetworkGatewayRouteFilteredReason $filteredReason;

    /**
     * @param ?string $ipv4DestinationCidrBlock The IPv4 CIDR block used for the destination match.
     * @param ?string $ipv6DestinationCidrBlock The IPv6 CIDR block used for the destination match.
     * @param ?VirtualEdgeNetworkGatewayRouteTargetType $targetType The type of target for the route, which determines where
     *        the gateway forwards matching traffic. Valid values: blackhole – Drops matching traffic. internet –
     * Forwards
     *        matching traffic to the internet. subnet – Forwards matching traffic to a secondary subnet.
     * @param list<\Aws\Services\Ec2\Shape\VirtualEdgeNetworkGatewayRouteTarget>|null $targets
     * @param ?VirtualEdgeNetworkGatewayRouteAnnouncementTarget $announcementTarget The highest target to which the route is
     *        announced. local announces the route within the virtual edge network only. aws-global-network also announces
     * it to
     *        the Amazon Web Services global network. internet also announces it to the internet.
     * @param ?VirtualEdgeNetworkGatewayRouteBorderScope $borderScope The scope of the route announcement on the Amazon Web
     *        Services network. region announces it within the edge location's Amazon Web Services Region. continental
     * announces it
     *        within the edge location's continent. global announces it worldwide.
     * @param ?VirtualEdgeNetworkGatewayRouteInternetScope $internetScope The scope of the route announcement on the
     *        internet. city announces it to the internet from the edge location's metro only.
     * @param ?int $prependCount The number of times the AS path is prepended for the route, from 1 to 3. The value is 0 for
     *        blackhole routes.
     * @param ?int $routePreference The route preference of the route.
     * @param ?VirtualEdgeNetworkGatewayRouteOrigin $origin The origin of the route. Valid values:
     *        create-virtual-edge-network-gateway-route – A static route. route-server-peer-endpoint-1 – A route learned
     * from a
     *        route server peer on route server endpoint 1. route-server-peer-endpoint-2 – A route learned from a route
     * server
     *        peer on route server endpoint 2.
     * @param ?VirtualEdgeNetworkGatewayRouteStatus $status The status of a route learned from a route server peer. Valid
     *        values: active – Both route server endpoints report the same route. mismatch – Only one route server
     * endpoint
     *        reports the route, or the endpoints report different versions of it. Static routes don't have a status.
     * @param ?int $asPathLength The length of the BGP AS path of the route.
     * @param ?int $med The BGP multi-exit discriminator (MED) of the route.
     * @param ?int $localPref The BGP local preference of the route.
     * @param ?int $mtu The maximum transmission unit (MTU), in bytes, for the route.
     * @param ?bool $filtered Indicates whether the route is filtered out of the forwarding information base (FIB).
     * @param ?VirtualEdgeNetworkGatewayRouteFilteredReason $filteredReason The reason that the route is filtered out of the
     *        FIB. another-route-preferred – BGP best-path selection prefers another route for the same prefix (higher
     * local
     *        preference, shorter AS path, or lower MED). bogon-or-martian – The route is for a bogon or martian prefix
     * (an
     *        address range that shouldn't appear on the public internet) and is announced beyond the virtual edge network.
     * Bogon
     *        prefixes include 0.0.0.0/0, 10.0.0.0/8, 100.64.0.0/10, 127.0.0.0/8, 169.254.0.0/16, 172.16.0.0/12,
     * 192.0.2.0/24,
     *        192.168.0.0/16, 198.51.100.0/24, 203.0.113.0/24, 240.0.0.0/4, ::/0, 2001:db8::/32, and fc00::/7. dampened –
     * The
     *        route is suppressed because it was repeatedly announced and withdrawn. internal-error – The route is
     * filtered
     *        because of an internal error. invalid-prepend-value – The AS path prepend value is invalid. The prepend
     * value must
     *        be between 1 and 3. invalid-scope-community-value – The route carries a community with ASN 16509 and an
     * unsupported
     *        function or value, or a public prefix doesn't carry an announcement community. The supported announcement
     * communities
     *        are 16509:1:1000000, 16509:1:2100000, 16509:1:2200000, 16509:1:2300000, 16509:1:3110000, 16509:1:3210000, and
     *        16509:1:3310000. prefix-length-exceeded – The route is more specific than the maximum prefix length of the
     * route
     *        filter or the maximum prefix length for its announcement target. The maximum prefix length for IPv4 is /32 for
     * local,
     *        /28 for aws-global-network, and /24 for internet. For IPv6, the maximum prefix length is /128 for local, /64
     * for
     *        aws-global-network, and /48 for internet. prefix-limit-exceeded – The secondary network has reached the
     * maximum
     *        number of routes learned from route server peers for the announcement target. prefix-not-allowed – The route
     * is for
     *        a public prefix that isn't covered by an allowed advertisement of the virtual edge network gateway.
     *        private-prefix-requires-community – The route is for a private prefix and isn't limited to the virtual edge
     *        network. Private prefixes are 10.0.0.0/8, 172.16.0.0/12, 192.168.0.0/16, and 100.64.0.0/10 for IPv4, and
     * unique local
     *        address prefixes in fd00::/8 outside fd00::/16 for IPv6. A private prefix must carry the NO_EXPORT community,
     * the
     *        blackhole community 65535:666, or the community 16509:1:1000000. route-propagation-disabled – Route
     * propagation is
     *        disabled for the route table association. transit-violation – A prefix learned from Direct Connect is
     * re-advertised
     *        beyond the virtual edge network.
     */
    public function __construct(
        public readonly ?string $ipv4DestinationCidrBlock = null,
        public readonly ?string $ipv6DestinationCidrBlock = null,
        VirtualEdgeNetworkGatewayRouteTargetType|string|null $targetType = null,
        public readonly ?array $targets = null,
        VirtualEdgeNetworkGatewayRouteAnnouncementTarget|string|null $announcementTarget = null,
        VirtualEdgeNetworkGatewayRouteBorderScope|string|null $borderScope = null,
        VirtualEdgeNetworkGatewayRouteInternetScope|string|null $internetScope = null,
        public readonly ?int $prependCount = null,
        public readonly ?int $routePreference = null,
        VirtualEdgeNetworkGatewayRouteOrigin|string|null $origin = null,
        VirtualEdgeNetworkGatewayRouteStatus|string|null $status = null,
        public readonly ?int $asPathLength = null,
        public readonly ?int $med = null,
        public readonly ?int $localPref = null,
        public readonly ?int $mtu = null,
        public readonly ?bool $filtered = null,
        VirtualEdgeNetworkGatewayRouteFilteredReason|string|null $filteredReason = null
    ) {
        $this->targetType = $targetType === null || $targetType instanceof VirtualEdgeNetworkGatewayRouteTargetType ? $targetType : VirtualEdgeNetworkGatewayRouteTargetType::fromValue($targetType);
        $this->announcementTarget = $announcementTarget === null || $announcementTarget instanceof VirtualEdgeNetworkGatewayRouteAnnouncementTarget ? $announcementTarget : VirtualEdgeNetworkGatewayRouteAnnouncementTarget::fromValue($announcementTarget);
        $this->borderScope = $borderScope === null || $borderScope instanceof VirtualEdgeNetworkGatewayRouteBorderScope ? $borderScope : VirtualEdgeNetworkGatewayRouteBorderScope::fromValue($borderScope);
        $this->internetScope = $internetScope === null || $internetScope instanceof VirtualEdgeNetworkGatewayRouteInternetScope ? $internetScope : VirtualEdgeNetworkGatewayRouteInternetScope::fromValue($internetScope);
        $this->origin = $origin === null || $origin instanceof VirtualEdgeNetworkGatewayRouteOrigin ? $origin : VirtualEdgeNetworkGatewayRouteOrigin::fromValue($origin);
        $this->status = $status === null || $status instanceof VirtualEdgeNetworkGatewayRouteStatus ? $status : VirtualEdgeNetworkGatewayRouteStatus::fromValue($status);
        $this->filteredReason = $filteredReason === null || $filteredReason instanceof VirtualEdgeNetworkGatewayRouteFilteredReason ? $filteredReason : VirtualEdgeNetworkGatewayRouteFilteredReason::fromValue($filteredReason);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkGatewayRouteRibEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPV4_DESTINATION_CIDR_BLOCK = $m[0];
        self::$SCHEMA_IPV6_DESTINATION_CIDR_BLOCK = $m[1];
        self::$SCHEMA_TARGET_TYPE = $m[2];
        self::$SCHEMA_TARGETS = $m[3];
        self::$SCHEMA_ANNOUNCEMENT_TARGET = $m[4];
        self::$SCHEMA_BORDER_SCOPE = $m[5];
        self::$SCHEMA_INTERNET_SCOPE = $m[6];
        self::$SCHEMA_PREPEND_COUNT = $m[7];
        self::$SCHEMA_ROUTE_PREFERENCE = $m[8];
        self::$SCHEMA_ORIGIN = $m[9];
        self::$SCHEMA_STATUS = $m[10];
        self::$SCHEMA_AS_PATH_LENGTH = $m[11];
        self::$SCHEMA_MED = $m[12];
        self::$SCHEMA_LOCAL_PREF = $m[13];
        self::$SCHEMA_MTU = $m[14];
        self::$SCHEMA_FILTERED = $m[15];
        self::$SCHEMA_FILTERED_REASON = $m[16];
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
        if (isset($this->announcementTarget)) {
            $serializer->serializeString(self::$SCHEMA_ANNOUNCEMENT_TARGET, $this->announcementTarget->value, 4);
        }
        if (isset($this->borderScope)) {
            $serializer->serializeString(self::$SCHEMA_BORDER_SCOPE, $this->borderScope->value, 5);
        }
        if (isset($this->internetScope)) {
            $serializer->serializeString(self::$SCHEMA_INTERNET_SCOPE, $this->internetScope->value, 6);
        }
        if (isset($this->prependCount)) {
            $serializer->serializeInteger(self::$SCHEMA_PREPEND_COUNT, $this->prependCount, 7);
        }
        if (isset($this->routePreference)) {
            $serializer->serializeInteger(self::$SCHEMA_ROUTE_PREFERENCE, $this->routePreference, 8);
        }
        if (isset($this->origin)) {
            $serializer->serializeString(self::$SCHEMA_ORIGIN, $this->origin->value, 9);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 10);
        }
        if (isset($this->asPathLength)) {
            $serializer->serializeInteger(self::$SCHEMA_AS_PATH_LENGTH, $this->asPathLength, 11);
        }
        if (isset($this->med)) {
            $serializer->serializeInteger(self::$SCHEMA_MED, $this->med, 12);
        }
        if (isset($this->localPref)) {
            $serializer->serializeInteger(self::$SCHEMA_LOCAL_PREF, $this->localPref, 13);
        }
        if (isset($this->mtu)) {
            $serializer->serializeInteger(self::$SCHEMA_MTU, $this->mtu, 14);
        }
        if (isset($this->filtered)) {
            $serializer->serializeBoolean(self::$SCHEMA_FILTERED, $this->filtered, 15);
        }
        if (isset($this->filteredReason)) {
            $serializer->serializeString(self::$SCHEMA_FILTERED_REASON, $this->filteredReason->value, 16);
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
            4 => $this->announcementTarget,
            5 => $this->borderScope,
            6 => $this->internetScope,
            7 => $this->prependCount,
            8 => $this->routePreference,
            9 => $this->origin,
            10 => $this->status,
            11 => $this->asPathLength,
            12 => $this->med,
            13 => $this->localPref,
            14 => $this->mtu,
            15 => $this->filtered,
            16 => $this->filteredReason,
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
            $this->announcementTarget,
            $this->borderScope,
            $this->internetScope,
            $this->prependCount,
            $this->routePreference,
            $this->origin,
            $this->status,
            $this->asPathLength,
            $this->med,
            $this->localPref,
            $this->mtu,
            $this->filtered,
            $this->filteredReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
