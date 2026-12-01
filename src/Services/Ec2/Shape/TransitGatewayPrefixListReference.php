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
 * Describes a prefix list reference.
 */
final class TransitGatewayPrefixListReference implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayPrefixListReference';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_PREFIX_LIST_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_BLACKHOLE;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT;

    public readonly ?TransitGatewayPrefixListReferenceState $state;

    /**
     * @param ?string $transitGatewayRouteTableId The ID of the transit gateway route table.
     * @param ?string $prefixListId The ID of the prefix list.
     * @param ?string $prefixListOwnerId The ID of the prefix list owner.
     * @param ?TransitGatewayPrefixListReferenceState $state The state of the prefix list reference.
     * @param ?bool $blackhole Indicates whether traffic that matches this route is dropped.
     * @param ?TransitGatewayPrefixListAttachment $transitGatewayAttachment Information about the transit gateway
     *        attachment.
     */
    public function __construct(
        public readonly ?string $transitGatewayRouteTableId = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $prefixListOwnerId = null,
        TransitGatewayPrefixListReferenceState|string|null $state = null,
        public readonly ?bool $blackhole = null,
        public readonly ?TransitGatewayPrefixListAttachment $transitGatewayAttachment = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayPrefixListReferenceState ? $state : TransitGatewayPrefixListReferenceState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayPrefixListReference();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_PREFIX_LIST_ID = $m[1];
        self::$SCHEMA_PREFIX_LIST_OWNER_ID = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_BLACKHOLE = $m[4];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT = $m[5];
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
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 1);
        }
        if (isset($this->prefixListOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_OWNER_ID, $this->prefixListOwnerId, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->blackhole)) {
            $serializer->serializeBoolean(self::$SCHEMA_BLACKHOLE, $this->blackhole, 4);
        }
        if (isset($this->transitGatewayAttachment)) {
            $serializer->serializeStruct(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT, $this->transitGatewayAttachment, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayRouteTableId,
            1 => $this->prefixListId,
            2 => $this->prefixListOwnerId,
            3 => $this->state,
            4 => $this->blackhole,
            5 => $this->transitGatewayAttachment,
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
            $this->prefixListId,
            $this->prefixListOwnerId,
            $this->state,
            $this->blackhole,
            $this->transitGatewayAttachment
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
