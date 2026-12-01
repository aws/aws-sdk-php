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
 * Describes an association between a local gateway route table and a virtual interface group.
 */
final class LocalGatewayRouteTableVirtualInterfaceGroupAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LocalGatewayRouteTableVirtualInterfaceGroupAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_VIRTUAL_INTERFACE_GROUP_ASSOCIATION_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $localGatewayRouteTableVirtualInterfaceGroupAssociationId The ID of the association.
     * @param ?string $localGatewayVirtualInterfaceGroupId The ID of the virtual interface group.
     * @param ?string $localGatewayId The ID of the local gateway.
     * @param ?string $localGatewayRouteTableId The ID of the local gateway route table.
     * @param ?string $localGatewayRouteTableArn The Amazon Resource Name (ARN) of the local gateway route table for the
     *        virtual interface group.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the local gateway virtual interface group
     *        association.
     * @param ?string $state The state of the association.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $localGatewayRouteTableVirtualInterfaceGroupAssociationId = null,
        public readonly ?string $localGatewayVirtualInterfaceGroupId = null,
        public readonly ?string $localGatewayId = null,
        public readonly ?string $localGatewayRouteTableId = null,
        public readonly ?string $localGatewayRouteTableArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $state = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::localGatewayRouteTableVirtualInterfaceGroupAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_VIRTUAL_INTERFACE_GROUP_ASSOCIATION_ID = $m[0];
        self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID = $m[1];
        self::$SCHEMA_LOCAL_GATEWAY_ID = $m[2];
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID = $m[3];
        self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN = $m[4];
        self::$SCHEMA_OWNER_ID = $m[5];
        self::$SCHEMA_STATE = $m[6];
        self::$SCHEMA_TAGS = $m[7];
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
        if (isset($this->localGatewayRouteTableVirtualInterfaceGroupAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_VIRTUAL_INTERFACE_GROUP_ASSOCIATION_ID, $this->localGatewayRouteTableVirtualInterfaceGroupAssociationId, 0);
        }
        if (isset($this->localGatewayVirtualInterfaceGroupId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_VIRTUAL_INTERFACE_GROUP_ID, $this->localGatewayVirtualInterfaceGroupId, 1);
        }
        if (isset($this->localGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ID, $this->localGatewayId, 2);
        }
        if (isset($this->localGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ID, $this->localGatewayRouteTableId, 3);
        }
        if (isset($this->localGatewayRouteTableArn)) {
            $serializer->serializeString(self::$SCHEMA_LOCAL_GATEWAY_ROUTE_TABLE_ARN, $this->localGatewayRouteTableArn, 4);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 5);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 6);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->localGatewayRouteTableVirtualInterfaceGroupAssociationId,
            1 => $this->localGatewayVirtualInterfaceGroupId,
            2 => $this->localGatewayId,
            3 => $this->localGatewayRouteTableId,
            4 => $this->localGatewayRouteTableArn,
            5 => $this->ownerId,
            6 => $this->state,
            7 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->localGatewayRouteTableVirtualInterfaceGroupAssociationId,
            $this->localGatewayVirtualInterfaceGroupId,
            $this->localGatewayId,
            $this->localGatewayRouteTableId,
            $this->localGatewayRouteTableArn,
            $this->ownerId,
            $this->state,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
