<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ReplaceRouteRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReplaceRouteRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_DESTINATION_PREFIX_LIST_ID;
    private static Schema $SCHEMA_VPC_ENDPOINT_ID;
    private static Schema $SCHEMA_LOCAL_TARGET;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ID;
    private static Schema $SCHEMA_CARRIER_GATEWAY_ID;
    private static Schema $SCHEMA_CORE_NETWORK_ARN;
    private static Schema $SCHEMA_ODB_NETWORK_ARN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_GATEWAY_ID;
    private static Schema $SCHEMA_DESTINATION_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION_ID;
    private static Schema $SCHEMA_NAT_GATEWAY_ID;

    /**
     * @param ?string $routeTableId The ID of the route table.
     * @param ?string $destinationPrefixListId The ID of the prefix list for the route.
     * @param ?string $vpcEndpointId The ID of a VPC endpoint. Supported for Gateway Load Balancer endpoints only.
     * @param ?bool $localTarget Specifies whether to reset the local route to its default target (local).
     * @param ?string $transitGatewayId The ID of a transit gateway.
     * @param ?string $localGatewayId The ID of the local gateway.
     * @param ?string $carrierGatewayId [IPv4 traffic only] The ID of a carrier gateway.
     * @param ?string $coreNetworkArn The Amazon Resource Name (ARN) of the core network.
     * @param ?string $odbNetworkArn The Amazon Resource Name (ARN) of the ODB network.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $destinationCidrBlock The IPv4 CIDR address block used for the destination match. The value that you
     *        provide must match the CIDR of an existing route in the table.
     * @param ?string $gatewayId The ID of an internet gateway or virtual private gateway.
     * @param ?string $destinationIpv6CidrBlock The IPv6 CIDR address block used for the destination match. The value that
     *        you provide must match the CIDR of an existing route in the table.
     * @param ?string $egressOnlyInternetGatewayId [IPv6 traffic only] The ID of an egress-only internet gateway.
     * @param ?string $instanceId The ID of a NAT instance in your VPC.
     * @param ?string $networkInterfaceId The ID of a network interface.
     * @param ?string $vpcPeeringConnectionId The ID of a VPC peering connection.
     * @param ?string $natGatewayId [IPv4 traffic only] The ID of a NAT gateway.
     */
    public function __construct(
        public readonly ?string $routeTableId = null,
        public readonly ?string $destinationPrefixListId = null,
        public readonly ?string $vpcEndpointId = null,
        public readonly ?bool $localTarget = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $localGatewayId = null,
        public readonly ?string $carrierGatewayId = null,
        public readonly ?string $coreNetworkArn = null,
        public readonly ?string $odbNetworkArn = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $gatewayId = null,
        public readonly ?string $destinationIpv6CidrBlock = null,
        public readonly ?string $egressOnlyInternetGatewayId = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $vpcPeeringConnectionId = null,
        public readonly ?string $natGatewayId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::replaceRouteRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_DESTINATION_PREFIX_LIST_ID = $m[1];
        self::$SCHEMA_VPC_ENDPOINT_ID = $m[2];
        self::$SCHEMA_LOCAL_TARGET = $m[3];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[4];
        self::$SCHEMA_LOCAL_GATEWAY_ID = $m[5];
        self::$SCHEMA_CARRIER_GATEWAY_ID = $m[6];
        self::$SCHEMA_CORE_NETWORK_ARN = $m[7];
        self::$SCHEMA_ODB_NETWORK_ARN = $m[8];
        self::$SCHEMA_DRY_RUN = $m[9];
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[10];
        self::$SCHEMA_GATEWAY_ID = $m[11];
        self::$SCHEMA_DESTINATION_IPV6_CIDR_BLOCK = $m[12];
        self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID = $m[13];
        self::$SCHEMA_INSTANCE_ID = $m[14];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[15];
        self::$SCHEMA_VPC_PEERING_CONNECTION_ID = $m[16];
        self::$SCHEMA_NAT_GATEWAY_ID = $m[17];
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
        if (isset($this->routeTableId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TABLE_ID, $this->routeTableId, 0);
        }
        if (isset($this->destinationPrefixListId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PREFIX_LIST_ID, $this->destinationPrefixListId, 1);
        }
        if (isset($this->vpcEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ENDPOINT_ID, $this->vpcEndpointId, 2);
        }
        if (isset($this->localTarget)) {
            $serializer->serializeBoolean(self::$SCHEMA_LOCAL_TARGET, $this->localTarget, 3);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 4);
        }
        if (isset($this->localGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ID, $this->localGatewayId, 5);
        }
        if (isset($this->carrierGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_CARRIER_GATEWAY_ID, $this->carrierGatewayId, 6);
        }
        if (isset($this->coreNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_CORE_NETWORK_ARN, $this->coreNetworkArn, 7);
        }
        if (isset($this->odbNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_ODB_NETWORK_ARN, $this->odbNetworkArn, 8);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 9);
        }
        if (isset($this->destinationCidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR_BLOCK, $this->destinationCidrBlock, 10);
        }
        if (isset($this->gatewayId)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_ID, $this->gatewayId, 11);
        }
        if (isset($this->destinationIpv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_IPV6_CIDR_BLOCK, $this->destinationIpv6CidrBlock, 12);
        }
        if (isset($this->egressOnlyInternetGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID, $this->egressOnlyInternetGatewayId, 13);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 14);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 15);
        }
        if (isset($this->vpcPeeringConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_CONNECTION_ID, $this->vpcPeeringConnectionId, 16);
        }
        if (isset($this->natGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_ID, $this->natGatewayId, 17);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeTableId,
            1 => $this->destinationPrefixListId,
            2 => $this->vpcEndpointId,
            3 => $this->localTarget,
            4 => $this->transitGatewayId,
            5 => $this->localGatewayId,
            6 => $this->carrierGatewayId,
            7 => $this->coreNetworkArn,
            8 => $this->odbNetworkArn,
            9 => $this->dryRun,
            10 => $this->destinationCidrBlock,
            11 => $this->gatewayId,
            12 => $this->destinationIpv6CidrBlock,
            13 => $this->egressOnlyInternetGatewayId,
            14 => $this->instanceId,
            15 => $this->networkInterfaceId,
            16 => $this->vpcPeeringConnectionId,
            17 => $this->natGatewayId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routeTableId,
            $this->destinationPrefixListId,
            $this->vpcEndpointId,
            $this->localTarget,
            $this->transitGatewayId,
            $this->localGatewayId,
            $this->carrierGatewayId,
            $this->coreNetworkArn,
            $this->odbNetworkArn,
            $this->dryRun,
            $this->destinationCidrBlock,
            $this->gatewayId,
            $this->destinationIpv6CidrBlock,
            $this->egressOnlyInternetGatewayId,
            $this->instanceId,
            $this->networkInterfaceId,
            $this->vpcPeeringConnectionId,
            $this->natGatewayId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
