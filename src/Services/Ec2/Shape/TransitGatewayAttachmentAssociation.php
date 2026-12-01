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
 * Describes an association.
 */
final class TransitGatewayAttachmentAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayAttachmentAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID;
    private static Schema $SCHEMA_STATE;

    public readonly ?TransitGatewayAssociationState $state;

    /**
     * @param ?string $transitGatewayRouteTableId The ID of the route table for the transit gateway.
     * @param ?string $transitGatewayPolicyTableId The ID of the transit gateway policy table associated with the
     *        attachment.
     * @param ?TransitGatewayAssociationState $state The state of the association.
     */
    public function __construct(
        public readonly ?string $transitGatewayRouteTableId = null,
        public readonly ?string $transitGatewayPolicyTableId = null,
        TransitGatewayAssociationState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayAssociationState ? $state : TransitGatewayAssociationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayAttachmentAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID = $m[1];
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
        if (isset($this->transitGatewayRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ROUTE_TABLE_ID, $this->transitGatewayRouteTableId, 0);
        }
        if (isset($this->transitGatewayPolicyTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID, $this->transitGatewayPolicyTableId, 1);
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
            0 => $this->transitGatewayRouteTableId,
            1 => $this->transitGatewayPolicyTableId,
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
            $this->transitGatewayRouteTableId,
            $this->transitGatewayPolicyTableId,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
