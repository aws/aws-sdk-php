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
 * Describes the route propagation configuration between a route server and a route table. When enabled, route server
 * propagation installs the routes in the FIB on the route table you've specified. Route server supports IPv4 and IPv6
 * route propagation.
 */
final class RouteServerPropagation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServerPropagation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_SERVER_ID;
    private static Schema $SCHEMA_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_STATE;

    public readonly ?RouteServerPropagationState $state;

    /**
     * @param ?string $routeServerId The ID of the route server configured for route propagation.
     * @param ?string $routeTableId The ID of the route table configured for route server propagation.
     * @param ?RouteServerPropagationState $state The current state of route propagation.
     */
    public function __construct(
        public readonly ?string $routeServerId = null,
        public readonly ?string $routeTableId = null,
        RouteServerPropagationState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof RouteServerPropagationState ? $state : RouteServerPropagationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeServerPropagation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_SERVER_ID = $m[0];
        self::$SCHEMA_ROUTE_TABLE_ID = $m[1];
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
        if (isset($this->routeTableId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_TABLE_ID, $this->routeTableId, 1);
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
            1 => $this->routeTableId,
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
            $this->routeTableId,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
