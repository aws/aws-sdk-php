<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VirtualEdgeNetworkRouteServerPeer;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class CreateVirtualEdgeNetworkRouteServerPeerResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVirtualEdgeNetworkRouteServerPeerResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?VirtualEdgeNetworkRouteServerPeer $virtualEdgeNetworkRouteServerPeer Information about the route server peer.
     * @param ?string $clientToken Unique, case-sensitive identifier to ensure the idempotency of the request. Only returned
     *        if a client token was provided in the request.
     */
    public function __construct(
        public readonly ?VirtualEdgeNetworkRouteServerPeer $virtualEdgeNetworkRouteServerPeer = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createVirtualEdgeNetworkRouteServerPeerResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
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
        if (isset($this->virtualEdgeNetworkRouteServerPeer)) {
            $serializer->serializeStruct(self::$SCHEMA_VIRTUAL_EDGE_NETWORK_ROUTE_SERVER_PEER, $this->virtualEdgeNetworkRouteServerPeer, 0);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->virtualEdgeNetworkRouteServerPeer,
            1 => $this->clientToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->virtualEdgeNetworkRouteServerPeer,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
