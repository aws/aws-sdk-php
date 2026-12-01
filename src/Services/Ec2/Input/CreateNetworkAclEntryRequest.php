<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IcmpTypeCode;
use Aws\Services\Ec2\Shape\PortRange;
use Aws\Services\Ec2\Shape\RuleAction;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateNetworkAclEntryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateNetworkAclEntryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_ACL_ID;
    private static Schema $SCHEMA_RULE_NUMBER;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_RULE_ACTION;
    private static Schema $SCHEMA_EGRESS;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_ICMP_TYPE_CODE;
    private static Schema $SCHEMA_PORT_RANGE;

    public readonly ?RuleAction $ruleAction;

    /**
     * @param ?string $networkAclId The ID of the network ACL.
     * @param ?int $ruleNumber The rule number for the entry (for example, 100). ACL entries are processed in ascending
     *        order by rule number. Constraints: Positive integer from 1 to 32766. The range 32767 to 65535 is reserved for
     *        internal use.
     * @param ?string $protocol The protocol number. A value of "-1" means all protocols. If you specify "-1" or a protocol
     *        number other than "6" (TCP), "17" (UDP), or "1" (ICMP), traffic on all ports is allowed, regardless of any
     * ports or
     *        ICMP types or codes that you specify. If you specify protocol "58" (ICMPv6) and specify an IPv4 CIDR block,
     * traffic
     *        for all ICMP types and codes allowed, regardless of any that you specify. If you specify protocol "58"
     * (ICMPv6) and
     *        specify an IPv6 CIDR block, you must specify an ICMP type and code.
     * @param ?RuleAction $ruleAction Indicates whether to allow or deny the traffic that matches the rule.
     * @param ?bool $egress Indicates whether this is an egress rule (rule is applied to traffic leaving the subnet).
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $cidrBlock The IPv4 network range to allow or deny, in CIDR notation (for example 172.16.0.0/24). We
     *        modify the specified CIDR block to its canonical form; for example, if you specify 100.68.0.18/18, we modify
     * it to
     *        100.68.0.0/18.
     * @param ?string $ipv6CidrBlock The IPv6 network range to allow or deny, in CIDR notation (for example
     *        2001:db8:1234:1a00::/64).
     * @param ?IcmpTypeCode $icmpTypeCode ICMP protocol: The ICMP or ICMPv6 type and code. Required if specifying protocol 1
     *        (ICMP) or protocol 58 (ICMPv6) with an IPv6 CIDR block.
     * @param ?PortRange $portRange TCP or UDP protocols: The range of ports the rule applies to. Required if specifying
     *        protocol 6 (TCP) or 17 (UDP).
     */
    public function __construct(
        public readonly ?string $networkAclId = null,
        public readonly ?int $ruleNumber = null,
        public readonly ?string $protocol = null,
        RuleAction|string|null $ruleAction = null,
        public readonly ?bool $egress = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $cidrBlock = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?IcmpTypeCode $icmpTypeCode = null,
        public readonly ?PortRange $portRange = null
    ) {
        $this->ruleAction = $ruleAction === null || $ruleAction instanceof RuleAction ? $ruleAction : RuleAction::fromValue($ruleAction);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createNetworkAclEntryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_ACL_ID = $m[0];
        self::$SCHEMA_RULE_NUMBER = $m[1];
        self::$SCHEMA_PROTOCOL = $m[2];
        self::$SCHEMA_RULE_ACTION = $m[3];
        self::$SCHEMA_EGRESS = $m[4];
        self::$SCHEMA_DRY_RUN = $m[5];
        self::$SCHEMA_CIDR_BLOCK = $m[6];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[7];
        self::$SCHEMA_ICMP_TYPE_CODE = $m[8];
        self::$SCHEMA_PORT_RANGE = $m[9];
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
        if (isset($this->networkAclId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_ACL_ID, $this->networkAclId, 0);
        }
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 1);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 2);
        }
        if (isset($this->ruleAction)) {
            $serializer->serializeString(self::$SCHEMA_RULE_ACTION, $this->ruleAction->value, 3);
        }
        if (isset($this->egress)) {
            $serializer->serializeBoolean(self::$SCHEMA_EGRESS, $this->egress, 4);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 5);
        }
        if (isset($this->cidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_BLOCK, $this->cidrBlock, 6);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 7);
        }
        if (isset($this->icmpTypeCode)) {
            $serializer->serializeStruct(self::$SCHEMA_ICMP_TYPE_CODE, $this->icmpTypeCode, 8);
        }
        if (isset($this->portRange)) {
            $serializer->serializeStruct(self::$SCHEMA_PORT_RANGE, $this->portRange, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkAclId,
            1 => $this->ruleNumber,
            2 => $this->protocol,
            3 => $this->ruleAction,
            4 => $this->egress,
            5 => $this->dryRun,
            6 => $this->cidrBlock,
            7 => $this->ipv6CidrBlock,
            8 => $this->icmpTypeCode,
            9 => $this->portRange,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkAclId,
            $this->ruleNumber,
            $this->protocol,
            $this->ruleAction,
            $this->egress,
            $this->dryRun,
            $this->cidrBlock,
            $this->ipv6CidrBlock,
            $this->icmpTypeCode,
            $this->portRange
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
