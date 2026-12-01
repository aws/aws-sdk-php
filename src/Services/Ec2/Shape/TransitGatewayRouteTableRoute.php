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
 * Describes a route in a transit gateway route table.
 */
final class TransitGatewayRouteTableRoute implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayRouteTableRoute';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION_CIDR;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_ROUTE_ORIGIN;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_ATTACHMENT_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;

    /**
     * @param ?string $destinationCidr The CIDR block used for destination matches.
     * @param ?string $state The state of the route.
     * @param ?string $routeOrigin The route origin. The following are the possible values: static propagated
     * @param ?string $prefixListId The ID of the prefix list.
     * @param ?string $attachmentId The ID of the route attachment.
     * @param ?string $resourceId The ID of the resource for the route attachment.
     * @param ?string $resourceType The resource type for the route attachment.
     */
    public function __construct(
        public readonly ?string $destinationCidr = null,
        public readonly ?string $state = null,
        public readonly ?string $routeOrigin = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $attachmentId = null,
        public readonly ?string $resourceId = null,
        public readonly ?string $resourceType = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayRouteTableRoute();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION_CIDR = $m[0];
        self::$SCHEMA_STATE = $m[1];
        self::$SCHEMA_ROUTE_ORIGIN = $m[2];
        self::$SCHEMA_PREFIX_LIST_ID = $m[3];
        self::$SCHEMA_ATTACHMENT_ID = $m[4];
        self::$SCHEMA_RESOURCE_ID = $m[5];
        self::$SCHEMA_RESOURCE_TYPE = $m[6];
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
        if (isset($this->destinationCidr)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_CIDR, $this->destinationCidr, 0);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 1);
        }
        if (isset($this->routeOrigin)) {
            $serializer->serializeString(self::$SCHEMA_ROUTE_ORIGIN, $this->routeOrigin, 2);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 3);
        }
        if (isset($this->attachmentId)) {
            $serializer->serializeString(self::$SCHEMA_ATTACHMENT_ID, $this->attachmentId, 4);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 5);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destinationCidr,
            1 => $this->state,
            2 => $this->routeOrigin,
            3 => $this->prefixListId,
            4 => $this->attachmentId,
            5 => $this->resourceId,
            6 => $this->resourceType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destinationCidr,
            $this->state,
            $this->routeOrigin,
            $this->prefixListId,
            $this->attachmentId,
            $this->resourceId,
            $this->resourceType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
