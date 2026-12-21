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
 * Describes an entry in a secondary network ACL.
 */
final class SecondaryNetworkAclEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SecondaryNetworkAclEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECONDARY_NETWORK_ACL_ID;
    private static Schema $SCHEMA_RULE_NUMBER;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_PORT_RANGE;
    private static Schema $SCHEMA_ICMP_TYPE_CODE;
    private static Schema $SCHEMA_IPV4_CIDR_BLOCK;
    private static Schema $SCHEMA_IPV6_CIDR_BLOCK;
    private static Schema $SCHEMA_DIRECTION;
    private static Schema $SCHEMA_ACTION;
    private static Schema $SCHEMA_OWNER_ID;

    public readonly ?SecondaryNetworkAclEntryDirection $direction;
    public readonly ?SecondaryNetworkAclEntryAction $action;

    /**
     * @param ?string $secondaryNetworkAclId The ID of the secondary network ACL.
     * @param ?int $ruleNumber The rule number of the entry. Entries are evaluated in order, starting with the lowest rule
     *        number.
     * @param ?int $protocol The protocol number that the entry applies to.
     * @param ?SecondaryNetworkAclEntryPortRange $portRange The range of ports that the entry applies to. For a protocol
     *        other than TCP (protocol 6) or UDP (protocol 17), from and to are both -1.
     * @param ?SecondaryNetworkAclEntryIcmpTypeCode $icmpTypeCode The ICMP type and code that the entry applies to. Returned
     *        only for entries that specify the ICMP (protocol 1) or ICMPv6 (protocol 58) protocol.
     * @param ?string $ipv4CidrBlock The IPv4 CIDR block that the entry matches.
     * @param ?string $ipv6CidrBlock The IPv6 CIDR block that the entry matches.
     * @param ?SecondaryNetworkAclEntryDirection $direction The direction of traffic that the entry applies to.
     * @param ?SecondaryNetworkAclEntryAction $action The action to take on traffic that matches the entry.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the secondary network ACL.
     */
    public function __construct(
        public readonly ?string $secondaryNetworkAclId = null,
        public readonly ?int $ruleNumber = null,
        public readonly ?int $protocol = null,
        public readonly ?SecondaryNetworkAclEntryPortRange $portRange = null,
        public readonly ?SecondaryNetworkAclEntryIcmpTypeCode $icmpTypeCode = null,
        public readonly ?string $ipv4CidrBlock = null,
        public readonly ?string $ipv6CidrBlock = null,
        SecondaryNetworkAclEntryDirection|string|null $direction = null,
        SecondaryNetworkAclEntryAction|string|null $action = null,
        public readonly ?string $ownerId = null
    ) {
        $this->direction = $direction === null || $direction instanceof SecondaryNetworkAclEntryDirection ? $direction : SecondaryNetworkAclEntryDirection::fromValue($direction);
        $this->action = $action === null || $action instanceof SecondaryNetworkAclEntryAction ? $action : SecondaryNetworkAclEntryAction::fromValue($action);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::secondaryNetworkAclEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECONDARY_NETWORK_ACL_ID = $m[0];
        self::$SCHEMA_RULE_NUMBER = $m[1];
        self::$SCHEMA_PROTOCOL = $m[2];
        self::$SCHEMA_PORT_RANGE = $m[3];
        self::$SCHEMA_ICMP_TYPE_CODE = $m[4];
        self::$SCHEMA_IPV4_CIDR_BLOCK = $m[5];
        self::$SCHEMA_IPV6_CIDR_BLOCK = $m[6];
        self::$SCHEMA_DIRECTION = $m[7];
        self::$SCHEMA_ACTION = $m[8];
        self::$SCHEMA_OWNER_ID = $m[9];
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
        if (isset($this->secondaryNetworkAclId)) {
            $serializer->serializeString(self::$SCHEMA_SECONDARY_NETWORK_ACL_ID, $this->secondaryNetworkAclId, 0);
        }
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 1);
        }
        if (isset($this->protocol)) {
            $serializer->serializeInteger(self::$SCHEMA_PROTOCOL, $this->protocol, 2);
        }
        if (isset($this->portRange)) {
            $serializer->serializeStruct(self::$SCHEMA_PORT_RANGE, $this->portRange, 3);
        }
        if (isset($this->icmpTypeCode)) {
            $serializer->serializeStruct(self::$SCHEMA_ICMP_TYPE_CODE, $this->icmpTypeCode, 4);
        }
        if (isset($this->ipv4CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV4_CIDR_BLOCK, $this->ipv4CidrBlock, 5);
        }
        if (isset($this->ipv6CidrBlock)) {
            $serializer->serializeString(self::$SCHEMA_IPV6_CIDR_BLOCK, $this->ipv6CidrBlock, 6);
        }
        if (isset($this->direction)) {
            $serializer->serializeString(self::$SCHEMA_DIRECTION, $this->direction->value, 7);
        }
        if (isset($this->action)) {
            $serializer->serializeString(self::$SCHEMA_ACTION, $this->action->value, 8);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->secondaryNetworkAclId,
            1 => $this->ruleNumber,
            2 => $this->protocol,
            3 => $this->portRange,
            4 => $this->icmpTypeCode,
            5 => $this->ipv4CidrBlock,
            6 => $this->ipv6CidrBlock,
            7 => $this->direction,
            8 => $this->action,
            9 => $this->ownerId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->secondaryNetworkAclId,
            $this->ruleNumber,
            $this->protocol,
            $this->portRange,
            $this->icmpTypeCode,
            $this->ipv4CidrBlock,
            $this->ipv6CidrBlock,
            $this->direction,
            $this->action,
            $this->ownerId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
