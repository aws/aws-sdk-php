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
 * Describes a route table.
 */
final class RouteTable implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteTable';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSOCIATIONS;
    private static Schema $SCHEMA_PROPAGATING_VGWS;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_ROUTES;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_OWNER_ID;

    /**
     * @param list<\Aws\Services\Ec2\Shape\RouteTableAssociation>|null $associations
     * @param list<\Aws\Services\Ec2\Shape\PropagatingVgw>|null $propagatingVgws
     * @param ?string $routeTableId The ID of the route table.
     * @param list<\Aws\Services\Ec2\Shape\Route>|null $routes
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $vpcId The ID of the VPC.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the route table.
     */
    public function __construct(
        public readonly ?array $associations = null,
        public readonly ?array $propagatingVgws = null,
        public readonly ?string $routeTableId = null,
        public readonly ?array $routes = null,
        public readonly ?array $tags = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $ownerId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeTable();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSOCIATIONS = $m[0];
        self::$SCHEMA_PROPAGATING_VGWS = $m[1];
        self::$SCHEMA_ROUTE_TABLE_ID = $m[2];
        self::$SCHEMA_ROUTES = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_VPC_ID = $m[5];
        self::$SCHEMA_OWNER_ID = $m[6];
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
        if (isset($this->associations)) {
            $serializer->serializeList(self::$SCHEMA_ASSOCIATIONS, $this->associations, 0);
        }
        if (isset($this->propagatingVgws)) {
            $serializer->serializeList(self::$SCHEMA_PROPAGATING_VGWS, $this->propagatingVgws, 1);
        }
        if (isset($this->routeTableId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TABLE_ID, $this->routeTableId, 2);
        }
        if (isset($this->routes)) {
            $serializer->serializeList(self::$SCHEMA_ROUTES, $this->routes, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 5);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->associations,
            1 => $this->propagatingVgws,
            2 => $this->routeTableId,
            3 => $this->routes,
            4 => $this->tags,
            5 => $this->vpcId,
            6 => $this->ownerId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->associations,
            $this->propagatingVgws,
            $this->routeTableId,
            $this->routes,
            $this->tags,
            $this->vpcId,
            $this->ownerId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
