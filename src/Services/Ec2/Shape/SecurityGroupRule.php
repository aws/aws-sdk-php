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
 * Describes a security group rule.
 */
final class SecurityGroupRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecurityGroupRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECURITY_GROUP_RULE_ID;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_GROUP_OWNER_ID;
    private static Schema $SCHEMA_IS_EGRESS;
    private static Schema $SCHEMA_IP_PROTOCOL;
    private static Schema $SCHEMA_FROM_PORT;
    private static Schema $SCHEMA_TO_PORT;
    private static Schema $SCHEMA_CIDR_IPV4;
    private static Schema $SCHEMA_CIDR_IPV6;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_REFERENCED_GROUP_INFO;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_SECURITY_GROUP_RULE_ARN;

    /**
     * @param ?string $securityGroupRuleId The ID of the security group rule.
     * @param ?string $groupId The ID of the security group.
     * @param ?string $groupOwnerId The ID of the Amazon Web Services account that owns the security group.
     * @param ?bool $isEgress Indicates whether the security group rule is an outbound rule.
     * @param ?string $ipProtocol The IP protocol name (tcp, udp, icmp, icmpv6) or number (see Protocol Numbers). Use -1 to
     *        specify all protocols.
     * @param ?int $fromPort If the protocol is TCP or UDP, this is the start of the port range. If the protocol is ICMP or
     *        ICMPv6, this is the ICMP type or -1 (all ICMP types).
     * @param ?int $toPort If the protocol is TCP or UDP, this is the end of the port range. If the protocol is ICMP or
     *        ICMPv6, this is the ICMP code or -1 (all ICMP codes). If the start port is -1 (all ICMP types), then the end
     * port
     *        must be -1 (all ICMP codes).
     * @param ?string $cidrIpv4 The IPv4 CIDR range.
     * @param ?string $cidrIpv6 The IPv6 CIDR range.
     * @param ?string $prefixListId The ID of the prefix list.
     * @param ?ReferencedSecurityGroup $referencedGroupInfo Describes the security group that is referenced in the rule.
     * @param ?string $description The security group rule description.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?string $securityGroupRuleArn The ARN of the security group rule.
     */
    public function __construct(
        public readonly ?string $securityGroupRuleId = null,
        public readonly ?string $groupId = null,
        public readonly ?string $groupOwnerId = null,
        public readonly ?bool $isEgress = null,
        public readonly ?string $ipProtocol = null,
        public readonly ?int $fromPort = null,
        public readonly ?int $toPort = null,
        public readonly ?string $cidrIpv4 = null,
        public readonly ?string $cidrIpv6 = null,
        public readonly ?string $prefixListId = null,
        public readonly ?ReferencedSecurityGroup $referencedGroupInfo = null,
        public readonly ?string $description = null,
        public readonly ?array $tags = null,
        public readonly ?string $securityGroupRuleArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::securityGroupRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECURITY_GROUP_RULE_ID = $m[0];
        self::$SCHEMA_GROUP_ID = $m[1];
        self::$SCHEMA_GROUP_OWNER_ID = $m[2];
        self::$SCHEMA_IS_EGRESS = $m[3];
        self::$SCHEMA_IP_PROTOCOL = $m[4];
        self::$SCHEMA_FROM_PORT = $m[5];
        self::$SCHEMA_TO_PORT = $m[6];
        self::$SCHEMA_CIDR_IPV4 = $m[7];
        self::$SCHEMA_CIDR_IPV6 = $m[8];
        self::$SCHEMA_PREFIX_LIST_ID = $m[9];
        self::$SCHEMA_REFERENCED_GROUP_INFO = $m[10];
        self::$SCHEMA_DESCRIPTION = $m[11];
        self::$SCHEMA_TAGS = $m[12];
        self::$SCHEMA_SECURITY_GROUP_RULE_ARN = $m[13];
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
        if (isset($this->securityGroupRuleId)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_RULE_ID, $this->securityGroupRuleId, 0);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 1);
        }
        if (isset($this->groupOwnerId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_OWNER_ID, $this->groupOwnerId, 2);
        }
        if (isset($this->isEgress)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_EGRESS, $this->isEgress, 3);
        }
        if (isset($this->ipProtocol)) {
            $serializer->serializeString(self::$SCHEMA_IP_PROTOCOL, $this->ipProtocol, 4);
        }
        if (isset($this->fromPort)) {
            $serializer->serializeInteger(self::$SCHEMA_FROM_PORT, $this->fromPort, 5);
        }
        if (isset($this->toPort)) {
            $serializer->serializeInteger(self::$SCHEMA_TO_PORT, $this->toPort, 6);
        }
        if (isset($this->cidrIpv4)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_IPV4, $this->cidrIpv4, 7);
        }
        if (isset($this->cidrIpv6)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_IPV6, $this->cidrIpv6, 8);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 9);
        }
        if (isset($this->referencedGroupInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_REFERENCED_GROUP_INFO, $this->referencedGroupInfo, 10);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 11);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 12);
        }
        if (isset($this->securityGroupRuleArn)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_RULE_ARN, $this->securityGroupRuleArn, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->securityGroupRuleId,
            1 => $this->groupId,
            2 => $this->groupOwnerId,
            3 => $this->isEgress,
            4 => $this->ipProtocol,
            5 => $this->fromPort,
            6 => $this->toPort,
            7 => $this->cidrIpv4,
            8 => $this->cidrIpv6,
            9 => $this->prefixListId,
            10 => $this->referencedGroupInfo,
            11 => $this->description,
            12 => $this->tags,
            13 => $this->securityGroupRuleArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->securityGroupRuleId,
            $this->groupId,
            $this->groupOwnerId,
            $this->isEgress,
            $this->ipProtocol,
            $this->fromPort,
            $this->toPort,
            $this->cidrIpv4,
            $this->cidrIpv6,
            $this->prefixListId,
            $this->referencedGroupInfo,
            $this->description,
            $this->tags,
            $this->securityGroupRuleArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
