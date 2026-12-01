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
 * Describes a route server endpoint and its properties. A route server endpoint is an Amazon Web Services-managed
 * component inside a subnet that facilitates BGP (Border Gateway Protocol) connections between your route server and
 * your BGP peers.
 */
final class RouteServerEndpoint implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RouteServerEndpoint';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ROUTE_SERVER_ID;
    private static Schema $SCHEMA_ROUTE_SERVER_ENDPOINT_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SUBNET_ID;
    private static Schema $SCHEMA_ENI_ID;
    private static Schema $SCHEMA_ENI_ADDRESS;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_FAILURE_REASON;
    private static Schema $SCHEMA_TAGS;

    public readonly ?RouteServerEndpointState $state;

    /**
     * @param ?string $routeServerId The ID of the route server associated with this endpoint.
     * @param ?string $routeServerEndpointId The unique identifier of the route server endpoint.
     * @param ?string $vpcId The ID of the VPC containing the endpoint.
     * @param ?string $subnetId The ID of the subnet to place the route server endpoint into.
     * @param ?string $eniId The ID of the Elastic network interface for the endpoint.
     * @param ?string $eniAddress The IP address of the Elastic network interface for the endpoint.
     * @param ?RouteServerEndpointState $state The current state of the route server endpoint.
     * @param ?string $failureReason The reason for any failure in endpoint creation or operation.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $routeServerId = null,
        public readonly ?string $routeServerEndpointId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $subnetId = null,
        public readonly ?string $eniId = null,
        public readonly ?string $eniAddress = null,
        RouteServerEndpointState|string|null $state = null,
        public readonly ?string $failureReason = null,
        public readonly ?array $tags = null
    ) {
        $this->state = $state === null || $state instanceof RouteServerEndpointState ? $state : RouteServerEndpointState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::routeServerEndpoint();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ROUTE_SERVER_ID = $m[0];
        self::$SCHEMA_ROUTE_SERVER_ENDPOINT_ID = $m[1];
        self::$SCHEMA_VPC_ID = $m[2];
        self::$SCHEMA_SUBNET_ID = $m[3];
        self::$SCHEMA_ENI_ID = $m[4];
        self::$SCHEMA_ENI_ADDRESS = $m[5];
        self::$SCHEMA_STATE = $m[6];
        self::$SCHEMA_FAILURE_REASON = $m[7];
        self::$SCHEMA_TAGS = $m[8];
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
        if (isset($this->routeServerEndpointId)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_SERVER_ENDPOINT_ID, $this->routeServerEndpointId, 1);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 2);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 3);
        }
        if (isset($this->eniId)) {
            $serializer->serializeString(self::$SCHEMA_ENI_ID, $this->eniId, 4);
        }
        if (isset($this->eniAddress)) {
            $serializer->serializeString(self::$SCHEMA_ENI_ADDRESS, $this->eniAddress, 5);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 6);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 7);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->routeServerId,
            1 => $this->routeServerEndpointId,
            2 => $this->vpcId,
            3 => $this->subnetId,
            4 => $this->eniId,
            5 => $this->eniAddress,
            6 => $this->state,
            7 => $this->failureReason,
            8 => $this->tags,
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
            $this->routeServerEndpointId,
            $this->vpcId,
            $this->subnetId,
            $this->eniId,
            $this->eniAddress,
            $this->state,
            $this->failureReason,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
