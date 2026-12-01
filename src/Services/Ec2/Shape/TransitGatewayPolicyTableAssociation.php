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
 * Describes a transit gateway policy table association.
 */
final class TransitGatewayPolicyTableAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayPolicyTableAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_STATE;

    public readonly ?TransitGatewayAttachmentResourceType $resourceType;
    public readonly ?TransitGatewayAssociationState $state;

    /**
     * @param ?string $transitGatewayPolicyTableId The ID of the transit gateway policy table.
     * @param ?string $transitGatewayAttachmentId The ID of the transit gateway attachment.
     * @param ?string $resourceId The resource ID of the transit gateway attachment.
     * @param ?TransitGatewayAttachmentResourceType $resourceType The resource type for the transit gateway policy table
     *        association.
     * @param ?TransitGatewayAssociationState $state The state of the transit gateway policy table association.
     */
    public function __construct(
        public readonly ?string $transitGatewayPolicyTableId = null,
        public readonly ?string $transitGatewayAttachmentId = null,
        public readonly ?string $resourceId = null,
        TransitGatewayAttachmentResourceType|string|null $resourceType = null,
        TransitGatewayAssociationState|string|null $state = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof TransitGatewayAttachmentResourceType ? $resourceType : TransitGatewayAttachmentResourceType::fromValue($resourceType);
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
        $s = Schemas::transitGatewayPolicyTableAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID = $m[0];
        self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID = $m[1];
        self::$SCHEMA_RESOURCE_ID = $m[2];
        self::$SCHEMA_RESOURCE_TYPE = $m[3];
        self::$SCHEMA_STATE = $m[4];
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
        if (isset($this->transitGatewayPolicyTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID, $this->transitGatewayPolicyTableId, 0);
        }
        if (isset($this->transitGatewayAttachmentId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_ATTACHMENT_ID, $this->transitGatewayAttachmentId, 1);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 2);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayPolicyTableId,
            1 => $this->transitGatewayAttachmentId,
            2 => $this->resourceId,
            3 => $this->resourceType,
            4 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayPolicyTableId,
            $this->transitGatewayAttachmentId,
            $this->resourceId,
            $this->resourceType,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
