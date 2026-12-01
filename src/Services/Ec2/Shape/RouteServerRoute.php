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
 * Describes a route in the route server's routing database.
 */
final class RouteServerRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServerRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_SERVER_ENDPOINT_ID;
    private static Schema $SCHEMA_ROUTE_SERVER_PEER_ID;
    private static Schema $SCHEMA_ROUTE_INSTALLATION_DETAILS;
    private static Schema $SCHEMA_ROUTE_STATUS;
    private static Schema $SCHEMA_PREFIX;
    private static Schema $SCHEMA_AS_PATHS;
    private static Schema $SCHEMA_MED;
    private static Schema $SCHEMA_NEXT_HOP_IP;

    public readonly ?RouteServerRouteStatus $routeStatus;

    /**
     * @param ?string $routeServerEndpointId The ID of the route server endpoint that received this route.
     * @param ?string $routeServerPeerId The ID of the route server peer that advertised this route.
     * @param list<\Aws\Services\Ec2\Shape\RouteServerRouteInstallationDetail>|null $routeInstallationDetails
     * @param ?RouteServerRouteStatus $routeStatus The current status of the route in the routing database. Values are
     *        in-rib or in-fib depending on if the routes are in the RIB or the FIB database. The Routing Information Base
     * (RIB)
     *        serves as a database that stores all the routing information and network topology data collected by a router
     * or
     *        routing system, such as routes learned from BGP peers. The RIB is constantly updated as new routing
     * information is
     *        received or existing routes change. This ensures that the route server always has the most current view of the
     *        network topology and can make optimal routing decisions. The Forwarding Information Base (FIB) serves as a
     * forwarding
     *        table for what route server has determined are the best-path routes in the RIB after evaluating all available
     * routing
     *        information and policies. The FIB routes are installed on the route tables. The FIB is recomputed whenever
     * there are
     *        changes to the RIB.
     * @param ?string $prefix The destination CIDR block of the route.
     * @param list<string>|null $asPaths
     * @param ?int $med The Multi-Exit Discriminator (MED) value of the BGP route.
     * @param ?string $nextHopIp The IP address for the next hop.
     */
    public function __construct(
        public readonly ?string $routeServerEndpointId = null,
        public readonly ?string $routeServerPeerId = null,
        public readonly ?array $routeInstallationDetails = null,
        RouteServerRouteStatus|string|null $routeStatus = null,
        public readonly ?string $prefix = null,
        public readonly ?array $asPaths = null,
        public readonly ?int $med = null,
        public readonly ?string $nextHopIp = null
    ) {
        $this->routeStatus = $routeStatus === null || $routeStatus instanceof RouteServerRouteStatus ? $routeStatus : RouteServerRouteStatus::fromValue($routeStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeServerRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_SERVER_ENDPOINT_ID = $m[0];
        self::$SCHEMA_ROUTE_SERVER_PEER_ID = $m[1];
        self::$SCHEMA_ROUTE_INSTALLATION_DETAILS = $m[2];
        self::$SCHEMA_ROUTE_STATUS = $m[3];
        self::$SCHEMA_PREFIX = $m[4];
        self::$SCHEMA_AS_PATHS = $m[5];
        self::$SCHEMA_MED = $m[6];
        self::$SCHEMA_NEXT_HOP_IP = $m[7];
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
        if (isset($this->routeServerEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ENDPOINT_ID, $this->routeServerEndpointId, 0);
        }
        if (isset($this->routeServerPeerId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_PEER_ID, $this->routeServerPeerId, 1);
        }
        if (isset($this->routeInstallationDetails)) {
            $serializer->serializeList(self::$SCHEMA_ROUTE_INSTALLATION_DETAILS, $this->routeInstallationDetails, 2);
        }
        if (isset($this->routeStatus)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_STATUS, $this->routeStatus->value, 3);
        }
        if (isset($this->prefix)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX, $this->prefix, 4);
        }
        if (isset($this->asPaths)) {
            $serializer->serializeList(self::$SCHEMA_AS_PATHS, $this->asPaths, 5);
        }
        if (isset($this->med)) {
            $serializer->serializeInteger(self::$SCHEMA_MED, $this->med, 6);
        }
        if (isset($this->nextHopIp)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_HOP_IP, $this->nextHopIp, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeServerEndpointId,
            1 => $this->routeServerPeerId,
            2 => $this->routeInstallationDetails,
            3 => $this->routeStatus,
            4 => $this->prefix,
            5 => $this->asPaths,
            6 => $this->med,
            7 => $this->nextHopIp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routeServerEndpointId,
            $this->routeServerPeerId,
            $this->routeInstallationDetails,
            $this->routeStatus,
            $this->prefix,
            $this->asPaths,
            $this->med,
            $this->nextHopIp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
