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
 * Describes the security group that is referenced in the security group rule.
 */
final class ReferencedSecurityGroup implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReferencedSecurityGroup';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_PEERING_STATUS;
    private static Schema $SCHEMA_USER_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION_ID;

    /**
     * @param ?string $groupId The ID of the security group.
     * @param ?string $peeringStatus The status of a VPC peering connection, if applicable.
     * @param ?string $userId The Amazon Web Services account ID.
     * @param ?string $vpcId The ID of the VPC.
     * @param ?string $vpcPeeringConnectionId The ID of the VPC peering connection (if applicable).
     */
    public function __construct(
        public readonly ?string $groupId = null,
        public readonly ?string $peeringStatus = null,
        public readonly ?string $userId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $vpcPeeringConnectionId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::referencedSecurityGroup();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_ID = $m[0];
        self::$SCHEMA_PEERING_STATUS = $m[1];
        self::$SCHEMA_USER_ID = $m[2];
        self::$SCHEMA_VPC_ID = $m[3];
        self::$SCHEMA_VPC_PEERING_CONNECTION_ID = $m[4];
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
        if (isset($this->peeringStatus)) {
            $serializer->serializeString(self::$SCHEMA_PEERING_STATUS, $this->peeringStatus, 1);
        }
        if (isset($this->userId)) {
            $serializer->serializeString(self::$SCHEMA_USER_ID, $this->userId, 2);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 3);
        }
        if (isset($this->vpcPeeringConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_CONNECTION_ID, $this->vpcPeeringConnectionId, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupId,
            1 => $this->peeringStatus,
            2 => $this->userId,
            3 => $this->vpcId,
            4 => $this->vpcPeeringConnectionId,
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
            $this->peeringStatus,
            $this->userId,
            $this->vpcId,
            $this->vpcPeeringConnectionId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
