<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VirtualEdgeNetworkRouteServerPeerBgpOptionsRequest;
use Aws\Services\Ec2\Shape\VirtualEdgeNetworkRouteServerPeerEndpoint;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVirtualEdgeNetworkRouteServerPeerRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVirtualEdgeNetworkRouteServerPeerRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AMAZON_SIDE_ASN;
    private static Schema $SCHEMA_BGP_OPTIONS;
    private static Schema $SCHEMA_SECONDARY_SUBNET_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_IPV4_PEER_ADDRESS_RANGE;
    private static Schema $SCHEMA_IPV6_PEER_ADDRESS_RANGE;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_ROUTE_SERVER_ENDPOINT;

    public readonly ?VirtualEdgeNetworkRouteServerPeerEndpoint $routeServerEndpoint;

    /**
     * @param ?int $amazonSideAsn The autonomous system number (ASN) for the Amazon side of the BGP session. The ASN must be
     *        a private ASN in the range 64512-65534 or 4200000000-4294967294.
     * @param ?VirtualEdgeNetworkRouteServerPeerBgpOptionsRequest $bgpOptions The BGP options for the route server peer.
     * @param ?string $secondarySubnetId The ID of the secondary subnet in which to create the route server peer.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $ipv4PeerAddressRange The IPv4 CIDR block of the instance IP addresses that are authorized to
     *        establish BGP sessions with the route server endpoint. Specify Ipv4PeerAddressRange for an IPv4 secondary
     * subnet or
     *        Ipv6PeerAddressRange for an IPv6 secondary subnet, but not both. The range must be within the CIDR block of
     * the
     *        secondary subnet and must not include the subnet's reserved IP addresses. It must not overlap the peer address
     * range
     *        of another route server peer on the same route server endpoint. Route server peers on different endpoints can
     * use the
     *        same range, which is the expected configuration for a redundant pair.
     * @param ?string $ipv6PeerAddressRange The IPv6 CIDR block of the instance IP addresses that are authorized to
     *        establish BGP sessions with the route server endpoint. Specify Ipv4PeerAddressRange for an IPv4 secondary
     * subnet or
     *        Ipv6PeerAddressRange for an IPv6 secondary subnet, but not both. The range must be within the CIDR block of
     * the
     *        secondary subnet and must not include the subnet's reserved IP addresses. It must not overlap the peer address
     * range
     *        of another route server peer on the same route server endpoint. Route server peers on different endpoints can
     * use the
     *        same range, which is the expected configuration for a redundant pair.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?VirtualEdgeNetworkRouteServerPeerEndpoint $routeServerEndpoint The route server endpoint in the secondary
     *        subnet to peer with. Each route server peer connects to one endpoint, and each endpoint is an independent BGP
     *        speaker. For redundancy, create a route server peer for each endpoint, with the same peer address range, ASNs,
     * and
     *        BGP options. If you create a peer for only one endpoint, BGP sessions to the other endpoint don't come up and
     * you
     *        have no route server redundancy.
     */
    public function __construct(
        public readonly ?int $amazonSideAsn = null,
        public readonly ?VirtualEdgeNetworkRouteServerPeerBgpOptionsRequest $bgpOptions = null,
        public readonly ?string $secondarySubnetId = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $ipv4PeerAddressRange = null,
        public readonly ?string $ipv6PeerAddressRange = null,
        public readonly ?array $tagSpecifications = null,
        VirtualEdgeNetworkRouteServerPeerEndpoint|string|null $routeServerEndpoint = null
    ) {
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
        $s = Schemas::createVirtualEdgeNetworkRouteServerPeerRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AMAZON_SIDE_ASN = $m[0];
        self::$SCHEMA_BGP_OPTIONS = $m[1];
        self::$SCHEMA_SECONDARY_SUBNET_ID = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_IPV4_PEER_ADDRESS_RANGE = $m[5];
        self::$SCHEMA_IPV6_PEER_ADDRESS_RANGE = $m[6];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[7];
        self::$SCHEMA_ROUTE_SERVER_ENDPOINT = $m[8];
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
        if (isset($this->amazonSideAsn)) {
            $serializer->serializeInteger(self::$SCHEMA_AMAZON_SIDE_ASN, $this->amazonSideAsn, 0);
        }
        if (isset($this->bgpOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_BGP_OPTIONS, $this->bgpOptions, 1);
        }
        if (isset($this->secondarySubnetId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_SUBNET_ID, $this->secondarySubnetId, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->ipv4PeerAddressRange)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_PEER_ADDRESS_RANGE, $this->ipv4PeerAddressRange, 5);
        }
        if (isset($this->ipv6PeerAddressRange)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_PEER_ADDRESS_RANGE, $this->ipv6PeerAddressRange, 6);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 7);
        }
        if (isset($this->routeServerEndpoint)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ENDPOINT, $this->routeServerEndpoint->value, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->amazonSideAsn,
            1 => $this->bgpOptions,
            2 => $this->secondarySubnetId,
            3 => $this->clientToken,
            4 => $this->dryRun,
            5 => $this->ipv4PeerAddressRange,
            6 => $this->ipv6PeerAddressRange,
            7 => $this->tagSpecifications,
            8 => $this->routeServerEndpoint,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->amazonSideAsn,
            $this->bgpOptions,
            $this->secondarySubnetId,
            $this->clientToken,
            $this->dryRun,
            $this->ipv4PeerAddressRange,
            $this->ipv6PeerAddressRange,
            $this->tagSpecifications,
            $this->routeServerEndpoint
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
