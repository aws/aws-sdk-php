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

final class RevokeSecurityGroupEgressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RevokeSecurityGroupEgressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_SECURITY_GROUP_RULE_IDS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SOURCE_SECURITY_GROUP_NAME;
    private static Schema $SCHEMA_SOURCE_SECURITY_GROUP_OWNER_ID;
    private static Schema $SCHEMA_IP_PROTOCOL;
    private static Schema $SCHEMA_FROM_PORT;
    private static Schema $SCHEMA_TO_PORT;
    private static Schema $SCHEMA_CIDR_IP;
    private static Schema $SCHEMA_IP_PERMISSIONS;

    /**
     * @param ?string $groupId The ID of the security group.
     * @param list<string>|null $securityGroupRuleIds
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $sourceSecurityGroupName Not supported. Use a set of IP permissions to specify a destination security
     *        group.
     * @param ?string $sourceSecurityGroupOwnerId Not supported. Use a set of IP permissions to specify a destination
     *        security group.
     * @param ?string $ipProtocol Not supported. Use a set of IP permissions to specify the protocol name or number.
     * @param ?int $fromPort Not supported. Use a set of IP permissions to specify the port.
     * @param ?int $toPort Not supported. Use a set of IP permissions to specify the port.
     * @param ?string $cidrIp Not supported. Use a set of IP permissions to specify the CIDR.
     * @param list<\Aws\Services\Ec2\Shape\IpPermission>|null $ipPermissions
     */
    public function __construct(
        public readonly ?string $groupId = null,
        public readonly ?array $securityGroupRuleIds = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $sourceSecurityGroupName = null,
        public readonly ?string $sourceSecurityGroupOwnerId = null,
        public readonly ?string $ipProtocol = null,
        public readonly ?int $fromPort = null,
        public readonly ?int $toPort = null,
        public readonly ?string $cidrIp = null,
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
        $s = Schemas::revokeSecurityGroupEgressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_GROUP_ID = $m[0];
        self::$SCHEMA_SECURITY_GROUP_RULE_IDS = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_SOURCE_SECURITY_GROUP_NAME = $m[3];
        self::$SCHEMA_SOURCE_SECURITY_GROUP_OWNER_ID = $m[4];
        self::$SCHEMA_IP_PROTOCOL = $m[5];
        self::$SCHEMA_FROM_PORT = $m[6];
        self::$SCHEMA_TO_PORT = $m[7];
        self::$SCHEMA_CIDR_IP = $m[8];
        self::$SCHEMA_IP_PERMISSIONS = $m[9];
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
        if (isset($this->securityGroupRuleIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_RULE_IDS, $this->securityGroupRuleIds, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->sourceSecurityGroupName)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_SECURITY_GROUP_NAME, $this->sourceSecurityGroupName, 3);
        }
        if (isset($this->sourceSecurityGroupOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_SECURITY_GROUP_OWNER_ID, $this->sourceSecurityGroupOwnerId, 4);
        }
        if (isset($this->ipProtocol)) {
            $serializer->serializeString(self::$SCHEMA_IP_PROTOCOL, $this->ipProtocol, 5);
        }
        if (isset($this->fromPort)) {
            $serializer->serializeInteger(self::$SCHEMA_FROM_PORT, $this->fromPort, 6);
        }
        if (isset($this->toPort)) {
            $serializer->serializeInteger(self::$SCHEMA_TO_PORT, $this->toPort, 7);
        }
        if (isset($this->cidrIp)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_IP, $this->cidrIp, 8);
        }
        if (isset($this->ipPermissions)) {
            $serializer->serializeList(self::$SCHEMA_IP_PERMISSIONS, $this->ipPermissions, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->groupId,
            1 => $this->securityGroupRuleIds,
            2 => $this->dryRun,
            3 => $this->sourceSecurityGroupName,
            4 => $this->sourceSecurityGroupOwnerId,
            5 => $this->ipProtocol,
            6 => $this->fromPort,
            7 => $this->toPort,
            8 => $this->cidrIp,
            9 => $this->ipPermissions,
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
            $this->securityGroupRuleIds,
            $this->dryRun,
            $this->sourceSecurityGroupName,
            $this->sourceSecurityGroupOwnerId,
            $this->ipProtocol,
            $this->fromPort,
            $this->toPort,
            $this->cidrIp,
            $this->ipPermissions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
