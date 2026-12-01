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
 * Describes the association between a route server and a VPC. A route server association is the connection established
 * between a route server and a VPC.
 */
final class RouteServerAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServerAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_SERVER_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_STATE;

    public readonly ?RouteServerAssociationState $state;

    /**
     * @param ?string $routeServerId The ID of the associated route server.
     * @param ?string $vpcId The ID of the associated VPC.
     * @param ?RouteServerAssociationState $state The current state of the association.
     */
    public function __construct(
        public readonly ?string $routeServerId = null,
        public readonly ?string $vpcId = null,
        RouteServerAssociationState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof RouteServerAssociationState ? $state : RouteServerAssociationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeServerAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_SERVER_ID = $m[0];
        self::$SCHEMA_VPC_ID = $m[1];
        self::$SCHEMA_STATE = $m[2];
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
        if (isset($this->routeServerId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ID, $this->routeServerId, 0);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeServerId,
            1 => $this->vpcId,
            2 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routeServerId,
            $this->vpcId,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
