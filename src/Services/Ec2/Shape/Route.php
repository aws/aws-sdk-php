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
 * Describes a route in a route table.
 */
final class Route implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Route';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_DESTINATION_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_DESTINATION_PREFIX_LIST_ID;
    private static Schema $SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID;
    private static Schema $SCHEMA_GATEWAY_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_INSTANCE_OWNER_ID;
    private static Schema $SCHEMA_NAT_GATEWAY_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ID;
    private static Schema $SCHEMA_CARRIER_GATEWAY_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_ORIGIN;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION_ID;
    private static Schema $SCHEMA_CORE_NETWORK_ARN;
    private static Schema $SCHEMA_ODB_NETWORK_ARN;
    private static Schema $SCHEMA_IP_ADDRESS;
    private static Schema $SCHEMA_IGW_FIREWALL;

    public readonly ?RouteOrigin $origin;
    public readonly ?RouteState $state;

    /**
     * @param ?string $destinationCidrBlock The IPv4 CIDR block used for the destination match.
     * @param ?string $destinationIpv6CidrBlock The IPv6 CIDR block used for the destination match.
     * @param ?string $destinationPrefixListId The prefix of the Amazon Web Services service.
     * @param ?string $egressOnlyInternetGatewayId The ID of the egress-only internet gateway.
     * @param ?string $gatewayId The ID of a gateway attached to your VPC.
     * @param ?string $instanceId The ID of a NAT instance in your VPC.
     * @param ?string $instanceOwnerId The ID of Amazon Web Services account that owns the instance.
     * @param ?string $natGatewayId The ID of a NAT gateway.
     * @param ?string $transitGatewayId The ID of a transit gateway.
     * @param ?string $localGatewayId The ID of the local gateway.
     * @param ?string $carrierGatewayId The ID of the carrier gateway.
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?RouteOrigin $origin Describes how the route was created. CreateRouteTable - The route was automatically
     *        created when the route table was created. CreateRoute - The route was manually added to the route table.
     *        EnableVgwRoutePropagation - The route was propagated by route propagation. Advertisement - The route was
     * created
     *        dynamically by Amazon VPC Route Server.
     * @param ?RouteState $state The state of the route. The blackhole state indicates that the route's target isn't
     *        available (for example, the specified gateway isn't attached to the VPC, or the specified NAT instance has
     * been
     *        terminated).
     * @param ?string $vpcPeeringConnectionId The ID of a VPC peering connection.
     * @param ?string $coreNetworkArn The Amazon Resource Name (ARN) of the core network.
     * @param ?string $odbNetworkArn The Amazon Resource Name (ARN) of the ODB network.
     * @param ?string $ipAddress The next hop IP address for routes propagated by VPC Route Server into VPC route tables.
     * @param ?IgwFirewall $igwFirewall Information about the Automated Internet Firewall that inspects traffic for this
     *        route. The response includes this value only for routes that target an internet gateway or egress-only
     * internet
     *        gateway in a VPC that has a firewall. The route target remains the internet gateway or egress-only internet
     * gateway.
     */
    public function __construct(
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $destinationIpv6CidrBlock = null,
        public readonly ?string $destinationPrefixListId = null,
        public readonly ?string $egressOnlyInternetGatewayId = null,
        public readonly ?string $gatewayId = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $instanceOwnerId = null,
        public readonly ?string $natGatewayId = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $localGatewayId = null,
        public readonly ?string $carrierGatewayId = null,
        public readonly ?string $networkInterfaceId = null,
        RouteOrigin|string|null $origin = null,
        RouteState|string|null $state = null,
        public readonly ?string $vpcPeeringConnectionId = null,
        public readonly ?string $coreNetworkArn = null,
        public readonly ?string $odbNetworkArn = null,
        public readonly ?string $ipAddress = null,
        public readonly ?IgwFirewall $igwFirewall = null
    ) {
        $this->origin = $origin === null || $origin instanceof RouteOrigin ? $origin : RouteOrigin::fromValue($origin);
        $this->state = $state === null || $state instanceof RouteState ? $state : RouteState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::route();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[0];
        self::$SCHEMA_DESTINATION_IPV6_CIDR_BLOCK = $m[1];
        self::$SCHEMA_DESTINATION_PREFIX_LIST_ID = $m[2];
        self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID = $m[3];
        self::$SCHEMA_GATEWAY_ID = $m[4];
        self::$SCHEMA_INSTANCE_ID = $m[5];
        self::$SCHEMA_INSTANCE_OWNER_ID = $m[6];
        self::$SCHEMA_NAT_GATEWAY_ID = $m[7];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[8];
        self::$SCHEMA_LOCAL_GATEWAY_ID = $m[9];
        self::$SCHEMA_CARRIER_GATEWAY_ID = $m[10];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[11];
        self::$SCHEMA_ORIGIN = $m[12];
        self::$SCHEMA_STATE = $m[13];
        self::$SCHEMA_VPC_PEERING_CONNECTION_ID = $m[14];
        self::$SCHEMA_CORE_NETWORK_ARN = $m[15];
        self::$SCHEMA_ODB_NETWORK_ARN = $m[16];
        self::$SCHEMA_IP_ADDRESS = $m[17];
        self::$SCHEMA_IGW_FIREWALL = $m[18];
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
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 0);
        }
        if (isset($this->destinationIpv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_IPV6_CIDR_BLOCK, $this->destinationIpv6CidrBlock, 1);
        }
        if (isset($this->destinationPrefixListId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PREFIX_LIST_ID, $this->destinationPrefixListId, 2);
        }
        if (isset($this->egressOnlyInternetGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID, $this->egressOnlyInternetGatewayId, 3);
        }
        if (isset($this->gatewayId)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_ID, $this->gatewayId, 4);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 5);
        }
        if (isset($this->instanceOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_OWNER_ID, $this->instanceOwnerId, 6);
        }
        if (isset($this->natGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_ID, $this->natGatewayId, 7);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 8);
        }
        if (isset($this->localGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ID, $this->localGatewayId, 9);
        }
        if (isset($this->carrierGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_CARRIER_GATEWAY_ID, $this->carrierGatewayId, 10);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 11);
        }
        if (isset($this->origin)) {
            $serializer->serializeString(self::$SCHEMA_ORIGIN, $this->origin->value, 12);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 13);
        }
        if (isset($this->vpcPeeringConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_CONNECTION_ID, $this->vpcPeeringConnectionId, 14);
        }
        if (isset($this->coreNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_CORE_NETWORK_ARN, $this->coreNetworkArn, 15);
        }
        if (isset($this->odbNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_ODB_NETWORK_ARN, $this->odbNetworkArn, 16);
        }
        if (isset($this->ipAddress)) {
            $serializer->serializeString(self::$SCHEMA_IP_ADDRESS, $this->ipAddress, 17);
        }
        if (isset($this->igwFirewall)) {
            $serializer->serializeStruct(self::$SCHEMA_IGW_FIREWALL, $this->igwFirewall, 18);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destinationCidrBlock,
            1 => $this->destinationIpv6CidrBlock,
            2 => $this->destinationPrefixListId,
            3 => $this->egressOnlyInternetGatewayId,
            4 => $this->gatewayId,
            5 => $this->instanceId,
            6 => $this->instanceOwnerId,
            7 => $this->natGatewayId,
            8 => $this->transitGatewayId,
            9 => $this->localGatewayId,
            10 => $this->carrierGatewayId,
            11 => $this->networkInterfaceId,
            12 => $this->origin,
            13 => $this->state,
            14 => $this->vpcPeeringConnectionId,
            15 => $this->coreNetworkArn,
            16 => $this->odbNetworkArn,
            17 => $this->ipAddress,
            18 => $this->igwFirewall,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destinationCidrBlock,
            $this->destinationIpv6CidrBlock,
            $this->destinationPrefixListId,
            $this->egressOnlyInternetGatewayId,
            $this->gatewayId,
            $this->instanceId,
            $this->instanceOwnerId,
            $this->natGatewayId,
            $this->transitGatewayId,
            $this->localGatewayId,
            $this->carrierGatewayId,
            $this->networkInterfaceId,
            $this->origin,
            $this->state,
            $this->vpcPeeringConnectionId,
            $this->coreNetworkArn,
            $this->odbNetworkArn,
            $this->ipAddress,
            $this->igwFirewall
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
