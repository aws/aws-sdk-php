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
 * A security group that can be used by interfaces in the VPC.
 */
final class SecurityGroupForVpc implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecurityGroupForVpc';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_PRIMARY_VPC_ID;
    private static Schema $SCHEMA_MAX_RULES;

    /**
     * @param ?string $description The security group's description.
     * @param ?string $groupName The security group name.
     * @param ?string $ownerId The security group owner ID.
     * @param ?string $groupId The security group ID.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $primaryVpcId The VPC ID in which the security group was created.
     * @param ?int $maxRules The maximum number of inbound or outbound rules for the security group.
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $groupName = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $groupId = null,
        public readonly ?array $tags = null,
        public readonly ?string $primaryVpcId = null,
        public readonly ?int $maxRules = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::securityGroupForVpc();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_GROUP_NAME = $m[1];
        self::$SCHEMA_OWNER_ID = $m[2];
        self::$SCHEMA_GROUP_ID = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_PRIMARY_VPC_ID = $m[5];
        self::$SCHEMA_MAX_RULES = $m[6];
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
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 1);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 2);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->primaryVpcId)) {
            $serializer->serializeString(self::$SCHEMA_PRIMARY_VPC_ID, $this->primaryVpcId, 5);
        }
        if (isset($this->maxRules)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RULES, $this->maxRules, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->groupName,
            2 => $this->ownerId,
            3 => $this->groupId,
            4 => $this->tags,
            5 => $this->primaryVpcId,
            6 => $this->maxRules,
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
            $this->groupName,
            $this->ownerId,
            $this->groupId,
            $this->tags,
            $this->primaryVpcId,
            $this->maxRules
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
