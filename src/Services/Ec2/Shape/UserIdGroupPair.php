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
 * Describes a security group and Amazon Web Services account ID pair.
 */
final class UserIdGroupPair implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UserIdGroupPair';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_USER_ID;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_VPC_PEERING_CONNECTION_ID;
    private static Schema $SCHEMA_PEERING_STATUS;

    /**
     * @param ?string $description A description for the security group rule that references this user ID group pair.
     *        Constraints: Up to 255 characters in length. Allowed characters are a-z, A-Z, 0-9, spaces, and
     * ._-:/()#,@[]+=;{}!$*
     * @param ?string $userId The ID of an Amazon Web Services account. For a referenced security group in another VPC, the
     *        account ID of the referenced security group is returned in the response. If the referenced security group is
     * deleted,
     *        this value is not returned.
     * @param ?string $groupName [Default VPC] The name of the security group. For a security group in a nondefault VPC, use
     *        the security group ID. For a referenced security group in another VPC, this value is not returned if the
     * referenced
     *        security group is deleted.
     * @param ?string $groupId The ID of the security group.
     * @param ?string $vpcId The ID of the VPC for the referenced security group, if applicable.
     * @param ?string $vpcPeeringConnectionId The ID of the VPC peering connection, if applicable.
     * @param ?string $peeringStatus The status of a VPC peering connection, if applicable.
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $userId = null,
        public readonly ?string $groupName = null,
        public readonly ?string $groupId = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $vpcPeeringConnectionId = null,
        public readonly ?string $peeringStatus = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::userIdGroupPair();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_USER_ID = $m[1];
        self::$SCHEMA_GROUP_NAME = $m[2];
        self::$SCHEMA_GROUP_ID = $m[3];
        self::$SCHEMA_VPC_ID = $m[4];
        self::$SCHEMA_VPC_PEERING_CONNECTION_ID = $m[5];
        self::$SCHEMA_PEERING_STATUS = $m[6];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 0);
        }
        if (isset($this->userId)) {
            $serializer->serializeString(self::$SCHEMA_USER_ID, $this->userId, 1);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 2);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 3);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 4);
        }
        if (isset($this->vpcPeeringConnectionId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_PEERING_CONNECTION_ID, $this->vpcPeeringConnectionId, 5);
        }
        if (isset($this->peeringStatus)) {
            $serializer->serializeString(self::$SCHEMA_PEERING_STATUS, $this->peeringStatus, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->userId,
            2 => $this->groupName,
            3 => $this->groupId,
            4 => $this->vpcId,
            5 => $this->vpcPeeringConnectionId,
            6 => $this->peeringStatus,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->description,
            $this->userId,
            $this->groupName,
            $this->groupId,
            $this->vpcId,
            $this->vpcPeeringConnectionId,
            $this->peeringStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
