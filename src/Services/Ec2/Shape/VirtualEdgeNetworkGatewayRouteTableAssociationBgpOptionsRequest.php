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
 * Describes the BGP options for routes advertised by route server peers in the associated secondary subnet.
 */
final class VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VirtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_PROPAGATION_ENABLED;
    private static Schema $SCHEMA_ROUTE_FILTER;

    /**
     * @param ?bool $routePropagationEnabled Indicates whether to propagate routes that route server peers advertise to the
     *        forwarding information base (FIB). If false, route server peers can establish BGP sessions and their routes
     * are added
     *        to the routing information base (RIB), but the routes are filtered out of the FIB. The default is true.
     * @param ?VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilterRequest $routeFilter The route filter for routes
     *        that route server peers advertise.
     */
    public function __construct(
        public readonly ?bool $routePropagationEnabled = null,
        public readonly ?VirtualEdgeNetworkGatewayRouteTableAssociationRouteFilterRequest $routeFilter = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::virtualEdgeNetworkGatewayRouteTableAssociationBgpOptionsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_PROPAGATION_ENABLED = $m[0];
        self::$SCHEMA_ROUTE_FILTER = $m[1];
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
        if (isset($this->routePropagationEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ROUTE_PROPAGATION_ENABLED, $this->routePropagationEnabled, 0);
        }
        if (isset($this->routeFilter)) {
            $serializer->serializeStruct(self::$SCHEMA_ROUTE_FILTER, $this->routeFilter, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routePropagationEnabled,
            1 => $this->routeFilter,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->routePropagationEnabled,
            $this->routeFilter
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
