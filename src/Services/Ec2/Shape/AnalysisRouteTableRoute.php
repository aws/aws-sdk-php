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
 * Describes a route table route.
 */
final class AnalysisRouteTableRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AnalysisRouteTableRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION_CIDR;
    private static Schema $SCHEMA_DESTINATION_PREFIX_LIST_ID;
    private static Schema $SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID;
    private static Schema $SCHEMA_GATEWAY_ID;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_NAT_GATEWAY_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_ORIGIN;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CARRIER_GATEWAY_ID;
    private static Schema $SCHEMA_CORE_NETWORK_ARN;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ID;

    /**
     * @param ?string $destinationCidr The destination IPv4 address, in CIDR notation.
     * @param ?string $destinationPrefixListId The prefix of the Amazon Web Services service.
     * @param ?string $egressOnlyInternetGatewayId The ID of an egress-only internet gateway.
     * @param ?string $gatewayId The ID of the gateway, such as an internet gateway or virtual private gateway.
     * @param ?string $instanceId The ID of the instance, such as a NAT instance.
     * @param ?string $natGatewayId The ID of a NAT gateway.
     * @param ?string $networkInterfaceId The ID of a network interface.
     * @param ?string $origin Describes how the route was created. The following are the possible values: CreateRouteTable -
     *        The route was automatically created when the route table was created. CreateRoute - The route was manually
     * added to
     *        the route table. EnableVgwRoutePropagation - The route was propagated by route propagation.
     * @param ?string $transitGatewayId The ID of a transit gateway.
     * @param ?string $vpcPeeringConnectionId The ID of a VPC peering connection.
     * @param ?string $state The state. The following are the possible values: active blackhole
     * @param ?string $carrierGatewayId The ID of a carrier gateway.
     * @param ?string $coreNetworkArn The Amazon Resource Name (ARN) of a core network.
     * @param ?string $localGatewayId The ID of a local gateway.
     */
    public function __construct(
        public readonly ?string $destinationCidr = null,
        public readonly ?string $destinationPrefixListId = null,
        public readonly ?string $egressOnlyInternetGatewayId = null,
        public readonly ?string $gatewayId = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $natGatewayId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $origin = null,
        public readonly ?string $transitGatewayId = null,
        public readonly ?string $vpcPeeringConnectionId = null,
        public readonly ?string $state = null,
        public readonly ?string $carrierGatewayId = null,
        public readonly ?string $coreNetworkArn = null,
        public readonly ?string $localGatewayId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::analysisRouteTableRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION_CIDR = $m[0];
        self::$SCHEMA_DESTINATION_PREFIX_LIST_ID = $m[1];
        self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID = $m[2];
        self::$SCHEMA_GATEWAY_ID = $m[3];
        self::$SCHEMA_INSTANCE_ID = $m[4];
        self::$SCHEMA_NAT_GATEWAY_ID = $m[5];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[6];
        self::$SCHEMA_ORIGIN = $m[7];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[8];
        self::$SCHEMA_VPC_PEERING_CONNECTION_ID = $m[9];
        self::$SCHEMA_STATE = $m[10];
        self::$SCHEMA_CARRIER_GATEWAY_ID = $m[11];
        self::$SCHEMA_CORE_NETWORK_ARN = $m[12];
        self::$SCHEMA_LOCAL_GATEWAY_ID = $m[13];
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
        if (isset($this->destinationCidr)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR, $this->destinationCidr, 0);
        }
        if (isset($this->destinationPrefixListId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PREFIX_LIST_ID, $this->destinationPrefixListId, 1);
        }
        if (isset($this->egressOnlyInternetGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_EGRESS_ONLY_INTERNET_GATEWAY_ID, $this->egressOnlyInternetGatewayId, 2);
        }
        if (isset($this->gatewayId)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_ID, $this->gatewayId, 3);
        }
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 4);
        }
        if (isset($this->natGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_NAT_GATEWAY_ID, $this->natGatewayId, 5);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 6);
        }
        if (isset($this->origin)) {
            $serializer->serializeString(self::$SCHEMA_ORIGIN, $this->origin, 7);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 8);
        }
        if (isset($this->vpcPeeringConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_CONNECTION_ID, $this->vpcPeeringConnectionId, 9);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 10);
        }
        if (isset($this->carrierGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_CARRIER_GATEWAY_ID, $this->carrierGatewayId, 11);
        }
        if (isset($this->coreNetworkArn)) {
            $serializer->serializeString(self::$SCHEMA_CORE_NETWORK_ARN, $this->coreNetworkArn, 12);
        }
        if (isset($this->localGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ID, $this->localGatewayId, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destinationCidr,
            1 => $this->destinationPrefixListId,
            2 => $this->egressOnlyInternetGatewayId,
            3 => $this->gatewayId,
            4 => $this->instanceId,
            5 => $this->natGatewayId,
            6 => $this->networkInterfaceId,
            7 => $this->origin,
            8 => $this->transitGatewayId,
            9 => $this->vpcPeeringConnectionId,
            10 => $this->state,
            11 => $this->carrierGatewayId,
            12 => $this->coreNetworkArn,
            13 => $this->localGatewayId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destinationCidr,
            $this->destinationPrefixListId,
            $this->egressOnlyInternetGatewayId,
            $this->gatewayId,
            $this->instanceId,
            $this->natGatewayId,
            $this->networkInterfaceId,
            $this->origin,
            $this->transitGatewayId,
            $this->vpcPeeringConnectionId,
            $this->state,
            $this->carrierGatewayId,
            $this->coreNetworkArn,
            $this->localGatewayId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
