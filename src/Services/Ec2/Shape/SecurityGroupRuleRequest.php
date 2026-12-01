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
 * Describes a security group rule. You must specify exactly one of the following parameters, based on the rule type:
 * CidrIpv4 CidrIpv6 PrefixListId ReferencedGroupId Amazon Web Services canonicalizes IPv4 and IPv6 CIDRs. For example,
 * if you specify 100.68.0.18/18 for the CIDR block, Amazon Web Services canonicalizes the CIDR block to 100.68.0.0/18.
 * Any subsequent DescribeSecurityGroups and DescribeSecurityGroupRules calls will return the canonicalized form of the
 * CIDR block. Additionally, if you attempt to add another rule with the non-canonical form of the CIDR (such as
 * 100.68.0.18/18) and there is already a rule for the canonicalized form of the CIDR block (such as 100.68.0.0/18), the
 * API throws an duplicate rule error. When you modify a rule, you cannot change the rule type. For example, if the rule
 * uses an IPv4 address range, you must use CidrIpv4 to specify a new IPv4 address range.
 */
final class SecurityGroupRuleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecurityGroupRuleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IP_PROTOCOL;
    private static Schema $SCHEMA_FROM_PORT;
    private static Schema $SCHEMA_TO_PORT;
    private static Schema $SCHEMA_CIDR_IPV4;
    private static Schema $SCHEMA_CIDR_IPV6;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_REFERENCED_GROUP_ID;
    private static Schema $SCHEMA_DESCRIPTION;

    /**
     * @param ?string $ipProtocol The IP protocol name (tcp, udp, icmp, icmpv6) or number (see Protocol Numbers). Use -1 to
     *        specify all protocols.
     * @param ?int $fromPort If the protocol is TCP or UDP, this is the start of the port range. If the protocol is ICMP or
     *        ICMPv6, this is the ICMP type or -1 (all ICMP types).
     * @param ?int $toPort If the protocol is TCP or UDP, this is the end of the port range. If the protocol is ICMP or
     *        ICMPv6, this is the ICMP code or -1 (all ICMP codes). If the start port is -1 (all ICMP types), then the end
     * port
     *        must be -1 (all ICMP codes).
     * @param ?string $cidrIpv4 The IPv4 CIDR range. To specify a single IPv4 address, use the /32 prefix length.
     * @param ?string $cidrIpv6 The IPv6 CIDR range. To specify a single IPv6 address, use the /128 prefix length.
     * @param ?string $prefixListId The ID of the prefix list.
     * @param ?string $referencedGroupId The ID of the security group that is referenced in the security group rule.
     * @param ?string $description The description of the security group rule.
     */
    public function __construct(
        public readonly ?string $ipProtocol = null,
        public readonly ?int $fromPort = null,
        public readonly ?int $toPort = null,
        public readonly ?string $cidrIpv4 = null,
        public readonly ?string $cidrIpv6 = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $referencedGroupId = null,
        public readonly ?string $description = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::securityGroupRuleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IP_PROTOCOL = $m[0];
        self::$SCHEMA_FROM_PORT = $m[1];
        self::$SCHEMA_TO_PORT = $m[2];
        self::$SCHEMA_CIDR_IPV4 = $m[3];
        self::$SCHEMA_CIDR_IPV6 = $m[4];
        self::$SCHEMA_PREFIX_LIST_ID = $m[5];
        self::$SCHEMA_REFERENCED_GROUP_ID = $m[6];
        self::$SCHEMA_DESCRIPTION = $m[7];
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
        if (isset($this->ipProtocol)) {
            $serializer->serializeString(self::$SCHEMA_IP_PROTOCOL, $this->ipProtocol, 0);
        }
        if (isset($this->fromPort)) {
            $serializer->serializeInteger(self::$SCHEMA_FROM_PORT, $this->fromPort, 1);
        }
        if (isset($this->toPort)) {
            $serializer->serializeInteger(self::$SCHEMA_TO_PORT, $this->toPort, 2);
        }
        if (isset($this->cidrIpv4)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_IPV4, $this->cidrIpv4, 3);
        }
        if (isset($this->cidrIpv6)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_IPV6, $this->cidrIpv6, 4);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 5);
        }
        if (isset($this->referencedGroupId)) {
            $serializer->serializeString(self::$SCHEMA_REFERENCED_GROUP_ID, $this->referencedGroupId, 6);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipProtocol,
            1 => $this->fromPort,
            2 => $this->toPort,
            3 => $this->cidrIpv4,
            4 => $this->cidrIpv6,
            5 => $this->prefixListId,
            6 => $this->referencedGroupId,
            7 => $this->description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipProtocol,
            $this->fromPort,
            $this->toPort,
            $this->cidrIpv4,
            $this->cidrIpv6,
            $this->prefixListId,
            $this->referencedGroupId,
            $this->description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
