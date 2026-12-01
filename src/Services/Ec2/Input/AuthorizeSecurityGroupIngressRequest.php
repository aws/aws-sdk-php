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

final class AuthorizeSecurityGroupIngressRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AuthorizeSecurityGroupIngressRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR_IP;
    private static Schema $SCHEMA_FROM_PORT;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_IP_PERMISSIONS;
    private static Schema $SCHEMA_IP_PROTOCOL;
    private static Schema $SCHEMA_SOURCE_SECURITY_GROUP_NAME;
    private static Schema $SCHEMA_SOURCE_SECURITY_GROUP_OWNER_ID;
    private static Schema $SCHEMA_TO_PORT;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $cidrIp The IPv4 address range, in CIDR format. Amazon Web Services canonicalizes IPv4 and IPv6 CIDRs.
     *        For example, if you specify 100.68.0.18/18 for the CIDR block, Amazon Web Services canonicalizes the CIDR
     * block to
     *        100.68.0.0/18. Any subsequent DescribeSecurityGroups and DescribeSecurityGroupRules calls will return the
     *        canonicalized form of the CIDR block. Additionally, if you attempt to add another rule with the non-canonical
     * form of
     *        the CIDR (such as 100.68.0.18/18) and there is already a rule for the canonicalized form of the CIDR block
     * (such as
     *        100.68.0.0/18), the API throws an duplicate rule error. To specify an IPv6 address range, use IP permissions
     * instead.
     *        To specify multiple rules and descriptions for the rules, use IP permissions instead.
     * @param ?int $fromPort If the protocol is TCP or UDP, this is the start of the port range. If the protocol is ICMP,
     *        this is the ICMP type or -1 (all ICMP types). To specify multiple rules and descriptions for the rules, use IP
     *        permissions instead.
     * @param ?string $groupId The ID of the security group.
     * @param ?string $groupName [Default VPC] The name of the security group. For security groups for a default VPC you can
     *        specify either the ID or the name of the security group. For security groups for a nondefault VPC, you must
     * specify
     *        the ID of the security group.
     * @param list<\Aws\Services\Ec2\Shape\IpPermission>|null $ipPermissions
     * @param ?string $ipProtocol The IP protocol name (tcp, udp, icmp) or number (see Protocol Numbers). To specify all
     *        protocols, use -1. To specify icmpv6, use IP permissions instead. If you specify a protocol other than one of
     * the
     *        supported values, traffic is allowed on all ports, regardless of any ports that you specify. To specify
     * multiple
     *        rules and descriptions for the rules, use IP permissions instead.
     * @param ?string $sourceSecurityGroupName [Default VPC] The name of the source security group. The rule grants full
     *        ICMP, UDP, and TCP access. To create a rule with a specific protocol and port range, specify a set of IP
     * permissions
     *        instead.
     * @param ?string $sourceSecurityGroupOwnerId The Amazon Web Services account ID for the source security group, if the
     *        source security group is in a different account. The rule grants full ICMP, UDP, and TCP access. To create a
     * rule
     *        with a specific protocol and port range, use IP permissions instead.
     * @param ?int $toPort If the protocol is TCP or UDP, this is the end of the port range. If the protocol is ICMP, this
     *        is the ICMP code or -1 (all ICMP codes). If the start port is -1 (all ICMP types), then the end port must be
     * -1 (all
     *        ICMP codes). To specify multiple rules and descriptions for the rules, use IP permissions instead.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $cidrIp = null,
        public readonly ?int $fromPort = null,
        public readonly ?string $groupId = null,
        public readonly ?string $groupName = null,
        public readonly ?array $ipPermissions = null,
        public readonly ?string $ipProtocol = null,
        public readonly ?string $sourceSecurityGroupName = null,
        public readonly ?string $sourceSecurityGroupOwnerId = null,
        public readonly ?int $toPort = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::authorizeSecurityGroupIngressRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR_IP = $m[0];
        self::$SCHEMA_FROM_PORT = $m[1];
        self::$SCHEMA_GROUP_ID = $m[2];
        self::$SCHEMA_GROUP_NAME = $m[3];
        self::$SCHEMA_IP_PERMISSIONS = $m[4];
        self::$SCHEMA_IP_PROTOCOL = $m[5];
        self::$SCHEMA_SOURCE_SECURITY_GROUP_NAME = $m[6];
        self::$SCHEMA_SOURCE_SECURITY_GROUP_OWNER_ID = $m[7];
        self::$SCHEMA_TO_PORT = $m[8];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[9];
        self::$SCHEMA_DRY_RUN = $m[10];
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
        if (isset($this->cidrIp)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_IP, $this->cidrIp, 0);
        }
        if (isset($this->fromPort)) {
            $serializer->serializeInteger(self::$SCHEMA_FROM_PORT, $this->fromPort, 1);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 2);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 3);
        }
        if (isset($this->ipPermissions)) {
            $serializer->serializeList(self::$SCHEMA_IP_PERMISSIONS, $this->ipPermissions, 4);
        }
        if (isset($this->ipProtocol)) {
            $serializer->serializeString(self::$SCHEMA_IP_PROTOCOL, $this->ipProtocol, 5);
        }
        if (isset($this->sourceSecurityGroupName)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_SECURITY_GROUP_NAME, $this->sourceSecurityGroupName, 6);
        }
        if (isset($this->sourceSecurityGroupOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_SECURITY_GROUP_OWNER_ID, $this->sourceSecurityGroupOwnerId, 7);
        }
        if (isset($this->toPort)) {
            $serializer->serializeInteger(self::$SCHEMA_TO_PORT, $this->toPort, 8);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 9);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidrIp,
            1 => $this->fromPort,
            2 => $this->groupId,
            3 => $this->groupName,
            4 => $this->ipPermissions,
            5 => $this->ipProtocol,
            6 => $this->sourceSecurityGroupName,
            7 => $this->sourceSecurityGroupOwnerId,
            8 => $this->toPort,
            9 => $this->tagSpecifications,
            10 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidrIp,
            $this->fromPort,
            $this->groupId,
            $this->groupName,
            $this->ipPermissions,
            $this->ipProtocol,
            $this->sourceSecurityGroupName,
            $this->sourceSecurityGroupOwnerId,
            $this->toPort,
            $this->tagSpecifications,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
