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
 * Describes a transit gateway route table.
 */
final class TransitGatewayRouteTable implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayRouteTable';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_DEFAULT_ASSOCIATION_ROUTE_TABLE;
    private static Schema $SCHEMA_DEFAULT_PROPAGATION_ROUTE_TABLE;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_TAGS;

    public readonly ?TransitGatewayRouteTableState $state;

    /**
     * @param ?string $transitGatewayRouteTableId The ID of the transit gateway route table.
     * @param ?string $transitGatewayId The ID of the transit gateway.
     * @param ?TransitGatewayRouteTableState $state The state of the transit gateway route table.
     * @param ?bool $defaultAssociationRouteTable Indicates whether this is the default association route table for the
     *        transit gateway.
     * @param ?bool $defaultPropagationRouteTable Indicates whether this is the default propagation route table for the
     *        transit gateway.
     * @param ?float $creationTime The creation time.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $transitGatewayRouteTableId = null,
        public readonly ?string $transitGatewayId = null,
        TransitGatewayRouteTableState|string|null $state = null,
        public readonly ?bool $defaultAssociationRouteTable = null,
        public readonly ?bool $defaultPropagationRouteTable = null,
        public readonly ?float $creationTime = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayRouteTableState ? $state : TransitGatewayRouteTableState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayRouteTable();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ID = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_DEFAULT_ASSOCIATION_ROUTE_TABLE = $m[3];
        self::$SCHEMA_DEFAULT_PROPAGATION_ROUTE_TABLE = $m[4];
        self::$SCHEMA_CREATION_TIME = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->transitGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID, $this->transitGatewayRouteTableId, 0);
        }
        if (isset($this->transitGatewayId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ID, $this->transitGatewayId, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->defaultAssociationRouteTable)) {
            $serializer->serializeBoolean(self::$SCHEMA_DEFAULT_ASSOCIATION_ROUTE_TABLE, $this->defaultAssociationRouteTable, 3);
        }
        if (isset($this->defaultPropagationRouteTable)) {
            $serializer->serializeBoolean(self::$SCHEMA_DEFAULT_PROPAGATION_ROUTE_TABLE, $this->defaultPropagationRouteTable, 4);
        }
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayRouteTableId,
            1 => $this->transitGatewayId,
            2 => $this->state,
            3 => $this->defaultAssociationRouteTable,
            4 => $this->defaultPropagationRouteTable,
            5 => $this->creationTime,
            6 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayRouteTableId,
            $this->transitGatewayId,
            $this->state,
            $this->defaultAssociationRouteTable,
            $this->defaultPropagationRouteTable,
            $this->creationTime,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
