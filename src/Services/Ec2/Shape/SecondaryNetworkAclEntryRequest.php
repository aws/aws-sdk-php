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
 * Describes an entry to add to a secondary network ACL.
 */
final class SecondaryNetworkAclEntryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkAclEntryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ACTION;
    private static Schema $SCHEMA_DIRECTION;
    private static Schema $SCHEMA_ICMP_TYPE_CODE;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_PORT_RANGE;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_RULE_NUMBER;

    public readonly ?SecondaryNetworkAclEntryAction $action;
    public readonly ?SecondaryNetworkAclEntryDirection $direction;

    /**
     * @param ?SecondaryNetworkAclEntryAction $action The action to take on traffic that matches the entry.
     * @param ?SecondaryNetworkAclEntryDirection $direction The direction of traffic that the entry applies to.
     * @param ?SecondaryNetworkAclEntryIcmpTypeCodeRequest $icmpTypeCode The ICMP type and code that the entry applies to.
     *        An ICMP type and code is required for ICMP (protocol 1) and ICMPv6 (protocol 58), and isn't accepted for any
     * other
     *        protocol.
     * @param ?string $ipv4CidrBlock The IPv4 CIDR block that the entry matches. You must specify either Ipv4CidrBlock or
     *        Ipv6CidrBlock, but not both, and it must match the address family of the secondary network ACL.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block that the entry matches. You must specify either Ipv4CidrBlock or
     *        Ipv6CidrBlock, but not both, and it must match the address family of the secondary network ACL.
     * @param ?SecondaryNetworkAclEntryPortRangeRequest $portRange The range of ports that the entry applies to. A port
     *        range is required for TCP (protocol 6) and UDP (protocol 17), and isn't accepted for any other protocol.
     * @param ?int $protocol The protocol number that the entry applies to. Specify -1 for all protocols, or a protocol
     *        number from 0 to 255.
     * @param ?int $ruleNumber The rule number of the entry. Entries are evaluated in order, starting with the lowest rule
     *        number. Constraints: Positive integer from 1 to 32766.
     */
    public function __construct(
        SecondaryNetworkAclEntryAction|string|null $action = null,
        SecondaryNetworkAclEntryDirection|string|null $direction = null,
        public readonly ?SecondaryNetworkAclEntryIcmpTypeCodeRequest $icmpTypeCode = null,
        public readonly ?string $ipv4CidrBlock = null,
        public readonly ?string $ipv6CidrBlock = null,
        public readonly ?SecondaryNetworkAclEntryPortRangeRequest $portRange = null,
        public readonly ?int $protocol = null,
        public readonly ?int $ruleNumber = null
    ) {
        $this->action = $action === null || $action instanceof SecondaryNetworkAclEntryAction ? $action : SecondaryNetworkAclEntryAction::fromValue($action);
        $this->direction = $direction === null || $direction instanceof SecondaryNetworkAclEntryDirection ? $direction : SecondaryNetworkAclEntryDirection::fromValue($direction);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetworkAclEntryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ACTION = $m[0];
        self::$SCHEMA_DIRECTION = $m[1];
        self::$SCHEMA_ICMP_TYPE_CODE = $m[2];
        self::$SCHEMA_IPV4_CIDR_BLOCK = $m[3];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[4];
        self::$SCHEMA_PORT_RANGE = $m[5];
        self::$SCHEMA_PROTOCOL = $m[6];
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
        if (isset($this->action)) {
            $serializer->serializeString(self::$SCHEMA_ACTION, $this->action->value, 0);
        }
        if (isset($this->direction)) {
            $serializer->serializeString(self::$SCHEMA_DIRECTION, $this->direction->value, 1);
        }
        if (isset($this->icmpTypeCode)) {
            $serializer->serializeStruct(self::$SCHEMA_ICMP_TYPE_CODE, $this->icmpTypeCode, 2);
        }
        if (isset($this->ipv4CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_CIDR_BLOCK, $this->ipv4CidrBlock, 3);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 4);
        }
        if (isset($this->portRange)) {
            $serializer->serializeStruct(self::$SCHEMA_PORT_RANGE, $this->portRange, 5);
        }
        if (isset($this->protocol)) {
            $serializer->serializeInteger(self::$SCHEMA_PROTOCOL, $this->protocol, 6);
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
            0 => $this->action,
            1 => $this->direction,
            2 => $this->icmpTypeCode,
            3 => $this->ipv4CidrBlock,
            4 => $this->ipv6CidrBlock,
            5 => $this->portRange,
            6 => $this->protocol,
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
            $this->action,
            $this->direction,
            $this->icmpTypeCode,
            $this->ipv4CidrBlock,
            $this->ipv6CidrBlock,
            $this->portRange,
            $this->protocol,
            $this->ruleNumber
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
