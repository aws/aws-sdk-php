<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UpdateSecurityGroupRuleDescriptionsIngressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UpdateSecurityGroupRuleDescriptionsIngressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_IP_PERMISSIONS;
    private static Schema $SCHEMA_SECURITY_GROUP_RULE_DESCRIPTIONS;

    /**
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $groupId The ID of the security group. You must specify either the security group ID or the security
     *        group name in the request. For security groups in a nondefault VPC, you must specify the security group ID.
     * @param ?string $groupName [Default VPC] The name of the security group. You must specify either the security group ID
     *        or the security group name. For security groups in a nondefault VPC, you must specify the security group ID.
     * @param list<\Aws\Services\Ec2\Shape\IpPermission>|null $ipPermissions
     * @param list<\Aws\Services\Ec2\Shape\SecurityGroupRuleDescription>|null $securityGroupRuleDescriptions
     */
    public function __construct(
        public readonly ?bool $dryRun = null,
        public readonly ?string $groupId = null,
        public readonly ?string $groupName = null,
        public readonly ?array $ipPermissions = null,
        public readonly ?array $securityGroupRuleDescriptions = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateSecurityGroupRuleDescriptionsIngressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DRY_RUN = $m[0];
        self::$SCHEMA_GROUP_ID = $m[1];
        self::$SCHEMA_GROUP_NAME = $m[2];
        self::$SCHEMA_IP_PERMISSIONS = $m[3];
        self::$SCHEMA_SECURITY_GROUP_RULE_DESCRIPTIONS = $m[4];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 0);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 1);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 2);
        }
        if (isset($this->ipPermissions)) {
            $serializer->serializeList(self::$SCHEMA_IP_PERMISSIONS, $this->ipPermissions, 3);
        }
        if (isset($this->securityGroupRuleDescriptions)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_RULE_DESCRIPTIONS, $this->securityGroupRuleDescriptions, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dryRun,
            1 => $this->groupId,
            2 => $this->groupName,
            3 => $this->ipPermissions,
            4 => $this->securityGroupRuleDescriptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dryRun,
            $this->groupId,
            $this->groupName,
            $this->ipPermissions,
            $this->securityGroupRuleDescriptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
