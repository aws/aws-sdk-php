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
 * Describes an entry in a network ACL.
 */
final class NetworkAclEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#NetworkAclEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR_BLOCK;
    private static Schema $SCHEMA_EGRESS;
    private static Schema $SCHEMA_ICMP_TYPE_CODE;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_PORT_RANGE;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_RULE_ACTION;
    private static Schema $SCHEMA_RULE_NUMBER;

    public readonly ?RuleAction $ruleAction;

    /**
     * @param ?string $cidrBlock The IPv4 network range to allow or deny, in CIDR notation.
     * @param ?bool $egress Indicates whether the rule is an egress rule (applied to traffic leaving the subnet).
     * @param ?IcmpTypeCode $icmpTypeCode ICMP protocol: The ICMP type and code.
     * @param ?string $ipv6CidrBlock The IPv6 network range to allow or deny, in CIDR notation.
     * @param ?PortRange $portRange TCP or UDP protocols: The range of ports the rule applies to.
     * @param ?string $protocol The protocol number. A value of "-1" means all protocols.
     * @param ?RuleAction $ruleAction Indicates whether to allow or deny the traffic that matches the rule.
     * @param ?int $ruleNumber The rule number for the entry. ACL entries are processed in ascending order by rule number.
     */
    public function __construct(
        public readonly ?string $cidrBlock = null,
        public readonly ?bool $egress = null,
        public readonly ?IcmpTypeCode $icmpTypeCode = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?PortRange $portRange = null,
        public readonly ?string $protocol = null,
        RuleAction|string|null $ruleAction = null,
        public readonly ?int $ruleNumber = null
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
        $s = Schemas::networkAclEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR_BLOCK = $m[0];
        self::$SCHEMA_EGRESS = $m[1];
        self::$SCHEMA_ICMP_TYPE_CODE = $m[2];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[3];
        self::$SCHEMA_PORT_RANGE = $m[4];
        self::$SCHEMA_PROTOCOL = $m[5];
        self::$SCHEMA_RULE_ACTION = $m[6];
        self::$SCHEMA_RULE_NUMBER = $m[7];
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
        if (isset($this->cidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_BLOCK, $this->cidrBlock, 0);
        }
        if (isset($this->egress)) {
            $serializer->serializeBoolean(self::$SCHEMA_EGRESS, $this->egress, 1);
        }
        if (isset($this->icmpTypeCode)) {
            $serializer->serializeStruct(self::$SCHEMA_ICMP_TYPE_CODE, $this->icmpTypeCode, 2);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 3);
        }
        if (isset($this->portRange)) {
            $serializer->serializeStruct(self::$SCHEMA_PORT_RANGE, $this->portRange, 4);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 5);
        }
        if (isset($this->ruleAction)) {
            $serializer->serializeString(self::$SCHEMA_RULE_ACTION, $this->ruleAction->value, 6);
        }
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidrBlock,
            1 => $this->egress,
            2 => $this->icmpTypeCode,
            3 => $this->ipv6CidrBlock,
            4 => $this->portRange,
            5 => $this->protocol,
            6 => $this->ruleAction,
            7 => $this->ruleNumber,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidrBlock,
            $this->egress,
            $this->icmpTypeCode,
            $this->ipv6CidrBlock,
            $this->portRange,
            $this->protocol,
            $this->ruleAction,
            $this->ruleNumber
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
