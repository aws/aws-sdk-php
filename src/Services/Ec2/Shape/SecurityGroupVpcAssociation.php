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
 * A security group association with a VPC that you made with AssociateSecurityGroupVpc.
 */
final class SecurityGroupVpcAssociation implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecurityGroupVpcAssociation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_VPC_OWNER_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_REASON;
    private static Schema $SCHEMA_GROUP_OWNER_ID;

    public readonly ?SecurityGroupVpcAssociationState $state;

    /**
     * @param ?string $groupId The association's security group ID.
     * @param ?string $vpcId The association's VPC ID.
     * @param ?string $vpcOwnerId The Amazon Web Services account ID of the owner of the VPC.
     * @param ?SecurityGroupVpcAssociationState $state The association's state.
     * @param ?string $stateReason The association's state reason.
     * @param ?string $groupOwnerId The Amazon Web Services account ID of the owner of the security group.
     */
    public function __construct(
        public readonly ?string $groupId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $vpcOwnerId = null,
        SecurityGroupVpcAssociationState|string|null $state = null,
        public readonly ?string $stateReason = null,
        public readonly ?string $groupOwnerId = null
    ) {
        $this->state = $state === null || $state instanceof SecurityGroupVpcAssociationState ? $state : SecurityGroupVpcAssociationState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::securityGroupVpcAssociation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_ID = $m[0];
        self::$SCHEMA_VPC_ID = $m[1];
        self::$SCHEMA_VPC_OWNER_ID = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_STATE_REASON = $m[4];
        self::$SCHEMA_GROUP_OWNER_ID = $m[5];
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
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 0);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 1);
        }
        if (isset($this->vpcOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_OWNER_ID, $this->vpcOwnerId, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->stateReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_REASON, $this->stateReason, 4);
        }
        if (isset($this->groupOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_OWNER_ID, $this->groupOwnerId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupId,
            1 => $this->vpcId,
            2 => $this->vpcOwnerId,
            3 => $this->state,
            4 => $this->stateReason,
            5 => $this->groupOwnerId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->groupId,
            $this->vpcId,
            $this->vpcOwnerId,
            $this->state,
            $this->stateReason,
            $this->groupOwnerId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
