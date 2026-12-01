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
 * Describes a route for a local gateway route table.
 */
final class LocalGatewayRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LocalGatewayRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_COIP_POOL_ID;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_DESTINATION_PREFIX_LIST_ID;

    public readonly ?LocalGatewayRouteType $type;
    public readonly ?LocalGatewayRouteState $state;

    /**
     * @param ?string $destinationCidrBlock The CIDR block used for destination matches.
     * @param ?string $localGatewayVirtualInterfaceGroupId The ID of the virtual interface group.
     * @param ?LocalGatewayRouteType $type The route type.
     * @param ?LocalGatewayRouteState $state The state of the route.
     * @param ?string $localGatewayRouteTableId The ID of the local gateway route table.
     * @param ?string $localGatewayRouteTableArn The Amazon Resource Name (ARN) of the local gateway route table.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the local gateway route.
     * @param ?string $subnetId The ID of the subnet.
     * @param ?string $coipPoolId The ID of the customer-owned address pool.
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?string $destinationPrefixListId The ID of the prefix list.
     */
    public function __construct(
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $localGatewayVirtualInterfaceGroupId = null,
        LocalGatewayRouteType|string|null $type = null,
        LocalGatewayRouteState|string|null $state = null,
        public readonly ?string $localGatewayRouteTableId = null,
        public readonly ?string $localGatewayRouteTableArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $coipPoolId = null,
        public readonly ?string $networkInterfaceId = null,
        public readonly ?string $destinationPrefixListId = null
    ) {
        $this->type = $type === null || $type instanceof LocalGatewayRouteType ? $type : LocalGatewayRouteType::fromValue($type);
        $this->state = $state === null || $state instanceof LocalGatewayRouteState ? $state : LocalGatewayRouteState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::localGatewayRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[0];
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID = $m[1];
        self::$SCHEMA_TYPE = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID = $m[4];
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN = $m[5];
        self::$SCHEMA_OWNER_ID = $m[6];
        self::$SCHEMA_SUBNET_ID = $m[7];
        self::$SCHEMA_COIP_POOL_ID = $m[8];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[9];
        self::$SCHEMA_DESTINATION_PREFIX_LIST_ID = $m[10];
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
        if (isset($this->localGatewayVirtualInterfaceGroupId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID, $this->localGatewayVirtualInterfaceGroupId, 1);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->localGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID, $this->localGatewayRouteTableId, 4);
        }
        if (isset($this->localGatewayRouteTableArn)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN, $this->localGatewayRouteTableArn, 5);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 6);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 7);
        }
        if (isset($this->coipPoolId)) {
            $serializer->serializeString(self::$SCHEMA_COIP_POOL_ID, $this->coipPoolId, 8);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 9);
        }
        if (isset($this->destinationPrefixListId)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_PREFIX_LIST_ID, $this->destinationPrefixListId, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destinationCidrBlock,
            1 => $this->localGatewayVirtualInterfaceGroupId,
            2 => $this->type,
            3 => $this->state,
            4 => $this->localGatewayRouteTableId,
            5 => $this->localGatewayRouteTableArn,
            6 => $this->ownerId,
            7 => $this->subnetId,
            8 => $this->coipPoolId,
            9 => $this->networkInterfaceId,
            10 => $this->destinationPrefixListId,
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
            $this->localGatewayVirtualInterfaceGroupId,
            $this->type,
            $this->state,
            $this->localGatewayRouteTableId,
            $this->localGatewayRouteTableArn,
            $this->ownerId,
            $this->subnetId,
            $this->coipPoolId,
            $this->networkInterfaceId,
            $this->destinationPrefixListId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
