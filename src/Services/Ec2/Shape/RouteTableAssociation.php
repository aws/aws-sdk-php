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
 * Describes an association between a route table and a subnet or gateway.
 */
final class RouteTableAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteTableAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MAIN;
    private static Schema $SCHEMA_ROUTE_TABLE_ASSOCIATION_ID;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_GATEWAY_ID;
    private static Schema $SCHEMA_PUBLIC_IPV4_POOL;
    private static Schema $SCHEMA_ASSOCIATION_STATE;

    /**
     * @param ?bool $main Indicates whether this is the main route table.
     * @param ?string $routeTableAssociationId The ID of the association.
     * @param ?string $routeTableId The ID of the route table.
     * @param ?string $subnetId The ID of the subnet. A subnet ID is not returned for an implicit association.
     * @param ?string $gatewayId The ID of the internet gateway or virtual private gateway.
     * @param ?string $publicIpv4Pool The ID of a public IPv4 pool. A public IPv4 pool is a pool of IPv4 addresses that
     *        you've brought to Amazon Web Services with BYOIP.
     * @param ?RouteTableAssociationState $associationState The state of the association.
     */
    public function __construct(
        public readonly ?bool $main = null,
        public readonly ?string $routeTableAssociationId = null,
        public readonly ?string $routeTableId = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $gatewayId = null,
        public readonly ?string $publicIpv4Pool = null,
        public readonly ?RouteTableAssociationState $associationState = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeTableAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MAIN = $m[0];
        self::$SCHEMA_ROUTE_TABLE_ASSOCIATION_ID = $m[1];
        self::$SCHEMA_ROUTE_TABLE_ID = $m[2];
        self::$SCHEMA_SUBNET_ID = $m[3];
        self::$SCHEMA_GATEWAY_ID = $m[4];
        self::$SCHEMA_PUBLIC_IPV4_POOL = $m[5];
        self::$SCHEMA_ASSOCIATION_STATE = $m[6];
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
        if (isset($this->main)) {
            $serializer->serializeBoolean(self::$SCHEMA_MAIN, $this->main, 0);
        }
        if (isset($this->routeTableAssociationId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TABLE_ASSOCIATION_ID, $this->routeTableAssociationId, 1);
        }
        if (isset($this->routeTableId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TABLE_ID, $this->routeTableId, 2);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 3);
        }
        if (isset($this->gatewayId)) {
            $serializer->serializeString(self::$SCHEMA_GATEWAY_ID, $this->gatewayId, 4);
        }
        if (isset($this->publicIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IPV4_POOL, $this->publicIpv4Pool, 5);
        }
        if (isset($this->associationState)) {
            $serializer->serializeStruct(self::$SCHEMA_ASSOCIATION_STATE, $this->associationState, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->main,
            1 => $this->routeTableAssociationId,
            2 => $this->routeTableId,
            3 => $this->subnetId,
            4 => $this->gatewayId,
            5 => $this->publicIpv4Pool,
            6 => $this->associationState,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->main,
            $this->routeTableAssociationId,
            $this->routeTableId,
            $this->subnetId,
            $this->gatewayId,
            $this->publicIpv4Pool,
            $this->associationState
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
