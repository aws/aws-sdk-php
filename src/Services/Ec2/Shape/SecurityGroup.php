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
 * Describes a security group.
 */
final class SecurityGroup implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecurityGroup';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_IP_PERMISSIONS_EGRESS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_SECURITY_GROUP_ARN;
    private static Schema $SCHEMA_MAX_RULES;
    private static Schema $SCHEMA_MAX_RULES_UPDATE;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_IP_PERMISSIONS;

    /**
     * @param ?string $groupId The ID of the security group.
     * @param list<\Aws\Services\Ec2\Shape\IpPermission>|null $ipPermissionsEgress
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $vpcId The ID of the VPC for the security group.
     * @param ?string $securityGroupArn The ARN of the security group.
     * @param ?int $maxRules The maximum number of inbound or outbound rules for the security group.
     * @param ?MaxRulesUpdate $maxRulesUpdate The status of the most recent update to MaxRules for the security group. This
     *        information is present while an update is in progress and for a limited time after it completes or fails.
     * Setting
     *        MaxRules when you create a security group also counts as an update. To find the current value, check maxRules.
     * @param ?string $ownerId The Amazon Web Services account ID of the owner of the security group.
     * @param ?string $groupName The name of the security group.
     * @param ?string $description A description of the security group.
     * @param list<\Aws\Services\Ec2\Shape\IpPermission>|null $ipPermissions
     */
    public function __construct(
        public readonly ?string $groupId = null,
        public readonly ?array $ipPermissionsEgress = null,
        public readonly ?array $tags = null,
        public readonly ?string $vpcId = null,
        public readonly ?string $securityGroupArn = null,
        public readonly ?int $maxRules = null,
        public readonly ?MaxRulesUpdate $maxRulesUpdate = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $groupName = null,
        public readonly ?string $description = null,
        public readonly ?array $ipPermissions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::securityGroup();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_ID = $m[0];
        self::$SCHEMA_IP_PERMISSIONS_EGRESS = $m[1];
        self::$SCHEMA_TAGS = $m[2];
        self::$SCHEMA_VPC_ID = $m[3];
        self::$SCHEMA_SECURITY_GROUP_ARN = $m[4];
        self::$SCHEMA_MAX_RULES = $m[5];
        self::$SCHEMA_MAX_RULES_UPDATE = $m[6];
        self::$SCHEMA_OWNER_ID = $m[7];
        self::$SCHEMA_GROUP_NAME = $m[8];
        self::$SCHEMA_DESCRIPTION = $m[9];
        self::$SCHEMA_IP_PERMISSIONS = $m[10];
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
        if (isset($this->ipPermissionsEgress)) {
            $serializer->serializeList(self::$SCHEMA_IP_PERMISSIONS_EGRESS, $this->ipPermissionsEgress, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 3);
        }
        if (isset($this->securityGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_ARN, $this->securityGroupArn, 4);
        }
        if (isset($this->maxRules)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RULES, $this->maxRules, 5);
        }
        if (isset($this->maxRulesUpdate)) {
            $serializer->serializeStruct(self::$SCHEMA_MAX_RULES_UPDATE, $this->maxRulesUpdate, 6);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 7);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 8);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 9);
        }
        if (isset($this->ipPermissions)) {
            $serializer->serializeList(self::$SCHEMA_IP_PERMISSIONS, $this->ipPermissions, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupId,
            1 => $this->ipPermissionsEgress,
            2 => $this->tags,
            3 => $this->vpcId,
            4 => $this->securityGroupArn,
            5 => $this->maxRules,
            6 => $this->maxRulesUpdate,
            7 => $this->ownerId,
            8 => $this->groupName,
            9 => $this->description,
            10 => $this->ipPermissions,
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
            $this->ipPermissionsEgress,
            $this->tags,
            $this->vpcId,
            $this->securityGroupArn,
            $this->maxRules,
            $this->maxRulesUpdate,
            $this->ownerId,
            $this->groupName,
            $this->description,
            $this->ipPermissions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
