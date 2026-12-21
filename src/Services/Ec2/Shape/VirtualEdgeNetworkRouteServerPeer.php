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
 * Describes a virtual edge network route server peer. Routes that your instances advertise over its BGP sessions are
 * added to the routing information base (RIB) of the associated gateway route table.
 */
final class VirtualEdgeNetworkRouteServerPeer implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkRouteServerPeer';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER_ID;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER_ARN;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AMAZON_SIDE_ASN;
    private static Schema $SCHEMA_IPV4_PEER_ADDRESS_RANGE;
    private static Schema $SCHEMA_IPV6_PEER_ADDRESS_RANGE;
    private static Schema $SCHEMA_BGP_OPTIONS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_ROUTE_SERVER_ENDPOINT;

    public readonly ?VirtualEdgeNetworkRouteServerPeerState $state;
    public readonly ?VirtualEdgeNetworkRouteServerPeerEndpoint $routeServerEndpoint;

    /**
     * @param ?string $virtualEdgeNetworkRouteServerPeerId The ID of the route server peer.
     * @param ?string $virtualEdgeNetworkRouteServerPeerArn The Amazon Resource Name (ARN) of the route server peer.
     * @param ?string $secondarySubnetId The ID of the secondary subnet.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the route server peer.
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the route server peer.
     * @param ?string $availabilityZone The Availability Zone of the route server peer.
     * @param ?int $amazonSideAsn The autonomous system number (ASN) for the Amazon side of the BGP session.
     * @param ?string $ipv4PeerAddressRange The IPv4 CIDR block of the instance IP addresses that are authorized to
     *        establish BGP sessions with the route server endpoint.
     * @param ?string $ipv6PeerAddressRange The IPv6 CIDR block of the instance IP addresses that are authorized to
     *        establish BGP sessions with the route server endpoint.
     * @param ?VirtualEdgeNetworkRouteServerPeerBgpOptions $bgpOptions The BGP options for the route server peer.
     * @param ?VirtualEdgeNetworkRouteServerPeerState $state The state of the route server peer.
     * @param ?string $stateReason The reason for the current state of the route server peer.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?VirtualEdgeNetworkRouteServerPeerEndpoint $routeServerEndpoint The route server endpoint that the route
     *        server peer connects to.
     */
    public function __construct(
        public readonly ?string $virtualEdgeNetworkRouteServerPeerId = null,
        public readonly ?string $virtualEdgeNetworkRouteServerPeerArn = null,
        public readonly ?string $secondarySubnetId = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?int $amazonSideAsn = null,
        public readonly ?string $ipv4PeerAddressRange = null,
        public readonly ?string $ipv6PeerAddressRange = null,
        public readonly ?VirtualEdgeNetworkRouteServerPeerBgpOptions $bgpOptions = null,
        VirtualEdgeNetworkRouteServerPeerState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?array $tags = null,
        VirtualEdgeNetworkRouteServerPeerEndpoint|string|null $routeServerEndpoint = null
    ) {
        $this->state = $state === null || $state instanceof VirtualEdgeNetworkRouteServerPeerState ? $state : VirtualEdgeNetworkRouteServerPeerState::fromValue($state);
        $this->routeServerEndpoint = $routeServerEndpoint === null || $routeServerEndpoint instanceof VirtualEdgeNetworkRouteServerPeerEndpoint ? $routeServerEndpoint : VirtualEdgeNetworkRouteServerPeerEndpoint::fromValue($routeServerEndpoint);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkRouteServerPeer();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER_ID = $m[0];
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER_ARN = $m[1];
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[5];
        self::$SCHEMA_AMAZON_SIDE_ASN = $m[6];
        self::$SCHEMA_IPV4_PEER_ADDRESS_RANGE = $m[7];
        self::$SCHEMA_IPV6_PEER_ADDRESS_RANGE = $m[8];
        self::$SCHEMA_BGP_OPTIONS = $m[9];
        self::$SCHEMA_STATE = $m[10];
        self::$SCHEMA_STATE_REASON = $m[11];
        self::$SCHEMA_TAGS = $m[12];
        self::$SCHEMA_ROUTE_SERVER_ENDPOINT = $m[13];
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
        if (isset($this->virtualEdgeNetworkRouteServerPeerId)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER_ID, $this->virtualEdgeNetworkRouteServerPeerId, 0);
        }
        if (isset($this->virtualEdgeNetworkRouteServerPeerArn)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER_ARN, $this->virtualEdgeNetworkRouteServerPeerArn, 1);
        }
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 4);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 5);
        }
        if (isset($this->amazonSideAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_AMAZON_SIDE_ASN, $this->amazonSideAsn, 6);
        }
        if (isset($this->ipv4PeerAddressRange)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_PEER_ADDRESS_RANGE, $this->ipv4PeerAddressRange, 7);
        }
        if (isset($this->ipv6PeerAddressRange)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_PEER_ADDRESS_RANGE, $this->ipv6PeerAddressRange, 8);
        }
        if (isset($this->bgpOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_BGP_OPTIONS, $this->bgpOptions, 9);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 10);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 11);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 12);
        }
        if (isset($this->routeServerEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ENDPOINT, $this->routeServerEndpoint->value, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkRouteServerPeerId,
            1 => $this->virtualEdgeNetworkRouteServerPeerArn,
            2 => $this->secondarySubnetId,
            3 => $this->ownerId,
            4 => $this->availabilityZoneId,
            5 => $this->availabilityZone,
            6 => $this->amazonSideAsn,
            7 => $this->ipv4PeerAddressRange,
            8 => $this->ipv6PeerAddressRange,
            9 => $this->bgpOptions,
            10 => $this->state,
            11 => $this->stateReason,
            12 => $this->tags,
            13 => $this->routeServerEndpoint,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->virtualEdgeNetworkRouteServerPeerId,
            $this->virtualEdgeNetworkRouteServerPeerArn,
            $this->secondarySubnetId,
            $this->ownerId,
            $this->availabilityZoneId,
            $this->availabilityZone,
            $this->amazonSideAsn,
            $this->ipv4PeerAddressRange,
            $this->ipv6PeerAddressRange,
            $this->bgpOptions,
            $this->state,
            $this->stateReason,
            $this->tags,
            $this->routeServerEndpoint
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
