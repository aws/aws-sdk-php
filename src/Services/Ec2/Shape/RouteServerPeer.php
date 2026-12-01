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
 * Describes a BGP peer configuration for a route server endpoint. A route server peer is a session between a route
 * server endpoint and the device deployed in Amazon Web Services (such as a firewall appliance or other network
 * security function running on an EC2 instance). The device must meet these requirements: Have an elastic network
 * interface in the VPC Support BGP (Border Gateway Protocol) Can initiate BGP sessions
 */
final class RouteServerPeer implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServerPeer';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_SERVER_PEER_ID;
    private static Schema $SCHEMA_ROUTE_SERVER_ENDPOINT_ID;
    private static Schema $SCHEMA_ROUTE_SERVER_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_FAILURE_REASON;
    private static Schema $SCHEMA_ENDPOINT_ENI_ID;
    private static Schema $SCHEMA_ENDPOINT_ENI_ADDRESS;
    private static Schema $SCHEMA_PEER_ADDRESS;
    private static Schema $SCHEMA_BGP_OPTIONS;
    private static Schema $SCHEMA_BGP_STATUS;
    private static Schema $SCHEMA_BFD_STATUS;
    private static Schema $SCHEMA_TAGS;

    public readonly ?RouteServerPeerState $state;

    /**
     * @param ?string $routeServerPeerId The unique identifier of the route server peer.
     * @param ?string $routeServerEndpointId The ID of the route server endpoint associated with this peer.
     * @param ?string $routeServerId The ID of the route server associated with this peer.
     * @param ?string $vpcId The ID of the VPC containing the route server peer.
     * @param ?string $subnetId The ID of the subnet containing the route server peer.
     * @param ?RouteServerPeerState $state The current state of the route server peer.
     * @param ?string $failureReason The reason for any failure in peer creation or operation.
     * @param ?string $endpointEniId The ID of the Elastic network interface for the route server endpoint.
     * @param ?string $endpointEniAddress The IP address of the Elastic network interface for the route server endpoint.
     * @param ?string $peerAddress The IPv4 address of the peer device.
     * @param ?RouteServerBgpOptions $bgpOptions The BGP configuration options for this peer, including ASN (Autonomous
     *        System Number) and BFD (Bidrectional Forwarding Detection) settings.
     * @param ?RouteServerBgpStatus $bgpStatus The current status of the BGP session with this peer.
     * @param ?RouteServerBfdStatus $bfdStatus The current status of the BFD session with this peer.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $routeServerPeerId = null,
        public readonly ?string $routeServerEndpointId = null,
        public readonly ?string $routeServerId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $subnetId = null,
        RouteServerPeerState|string|null $state = null,
        public readonly ?string $failureReason = null,
        public readonly ?string $endpointEniId = null,
        public readonly ?string $endpointEniAddress = null,
        public readonly ?string $peerAddress = null,
        public readonly ?RouteServerBgpOptions $bgpOptions = null,
        public readonly ?RouteServerBgpStatus $bgpStatus = null,
        public readonly ?RouteServerBfdStatus $bfdStatus = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof RouteServerPeerState ? $state : RouteServerPeerState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeServerPeer();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_SERVER_PEER_ID = $m[0];
        self::$SCHEMA_ROUTE_SERVER_ENDPOINT_ID = $m[1];
        self::$SCHEMA_ROUTE_SERVER_ID = $m[2];
        self::$SCHEMA_VPC_ID = $m[3];
        self::$SCHEMA_SUBNET_ID = $m[4];
        self::$SCHEMA_STATE = $m[5];
        self::$SCHEMA_FAILURE_REASON = $m[6];
        self::$SCHEMA_ENDPOINT_ENI_ID = $m[7];
        self::$SCHEMA_ENDPOINT_ENI_ADDRESS = $m[8];
        self::$SCHEMA_PEER_ADDRESS = $m[9];
        self::$SCHEMA_BGP_OPTIONS = $m[10];
        self::$SCHEMA_BGP_STATUS = $m[11];
        self::$SCHEMA_BFD_STATUS = $m[12];
        self::$SCHEMA_TAGS = $m[13];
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
        if (isset($this->routeServerPeerId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_PEER_ID, $this->routeServerPeerId, 0);
        }
        if (isset($this->routeServerEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ENDPOINT_ID, $this->routeServerEndpointId, 1);
        }
        if (isset($this->routeServerId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ID, $this->routeServerId, 2);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 3);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 5);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 6);
        }
        if (isset($this->endpointEniId)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_ENI_ID, $this->endpointEniId, 7);
        }
        if (isset($this->endpointEniAddress)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT_ENI_ADDRESS, $this->endpointEniAddress, 8);
        }
        if (isset($this->peerAddress)) {
            $serializer->serializeString(self::$SCHEMA_PEER_ADDRESS, $this->peerAddress, 9);
        }
        if (isset($this->bgpOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_BGP_OPTIONS, $this->bgpOptions, 10);
        }
        if (isset($this->bgpStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_BGP_STATUS, $this->bgpStatus, 11);
        }
        if (isset($this->bfdStatus)) {
            $serializer->serializeStruct(self::$SCHEMA_BFD_STATUS, $this->bfdStatus, 12);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeServerPeerId,
            1 => $this->routeServerEndpointId,
            2 => $this->routeServerId,
            3 => $this->vpcId,
            4 => $this->subnetId,
            5 => $this->state,
            6 => $this->failureReason,
            7 => $this->endpointEniId,
            8 => $this->endpointEniAddress,
            9 => $this->peerAddress,
            10 => $this->bgpOptions,
            11 => $this->bgpStatus,
            12 => $this->bfdStatus,
            13 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routeServerPeerId,
            $this->routeServerEndpointId,
            $this->routeServerId,
            $this->vpcId,
            $this->subnetId,
            $this->state,
            $this->failureReason,
            $this->endpointEniId,
            $this->endpointEniAddress,
            $this->peerAddress,
            $this->bgpOptions,
            $this->bgpStatus,
            $this->bfdStatus,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
