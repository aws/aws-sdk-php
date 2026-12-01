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
 * Describes a route for a transit gateway route table.
 */
final class TransitGatewayRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION_CIDR_BLOCK;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENTS;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_STATE;

    public readonly ?TransitGatewayRouteType $type;
    public readonly ?TransitGatewayRouteState $state;

    /**
     * @param ?string $destinationCidrBlock The CIDR block used for destination matches.
     * @param ?string $prefixListId The ID of the prefix list used for destination matches.
     * @param ?string $transitGatewayRouteTableAnnouncementId The ID of the transit gateway route table announcement.
     * @param list<\Aws\Services\Ec2\Shape\TransitGatewayRouteAttachment>|null $transitGatewayAttachments
     * @param ?TransitGatewayRouteType $type The route type.
     * @param ?TransitGatewayRouteState $state The state of the route.
     */
    public function __construct(
        public readonly ?string $destinationCidrBlock = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $transitGatewayRouteTableAnnouncementId = null,
        public readonly ?array $transitGatewayAttachments = null,
        TransitGatewayRouteType|string|null $type = null,
        TransitGatewayRouteState|string|null $state = null
    ) {
        $this->type = $type === null || $type instanceof TransitGatewayRouteType ? $type : TransitGatewayRouteType::fromValue($type);
        $this->state = $state === null || $state instanceof TransitGatewayRouteState ? $state : TransitGatewayRouteState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION_CIDR_BLOCK = $m[0];
        self::$SCHEMA_PREFIX_LIST_ID = $m[1];
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID = $m[2];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENTS = $m[3];
        self::$SCHEMA_TYPE = $m[4];
        self::$SCHEMA_STATE = $m[5];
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
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 1);
        }
        if (isset($this->transitGatewayRouteTableAnnouncementId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ANNOUNCEMENT_ID, $this->transitGatewayRouteTableAnnouncementId, 2);
        }
        if (isset($this->transitGatewayAttachments)) {
            $serializer->serializeList(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENTS, $this->transitGatewayAttachments, 3);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 4);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destinationCidrBlock,
            1 => $this->prefixListId,
            2 => $this->transitGatewayRouteTableAnnouncementId,
            3 => $this->transitGatewayAttachments,
            4 => $this->type,
            5 => $this->state,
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
            $this->prefixListId,
            $this->transitGatewayRouteTableAnnouncementId,
            $this->transitGatewayAttachments,
            $this->type,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
