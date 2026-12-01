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
 * A security group rule removed with RevokeSecurityGroupEgress or RevokeSecurityGroupIngress.
 */
final class RevokedSecurityGroupRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RevokedSecurityGroupRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SECURITY_GROUP_RULE_ID;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_IS_EGRESS;
    private static Schema $SCHEMA_IP_PROTOCOL;
    private static Schema $SCHEMA_FROM_PORT;
    private static Schema $SCHEMA_TO_PORT;
    private static Schema $SCHEMA_CIDR_IPV4;
    private static Schema $SCHEMA_CIDR_IPV6;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_REFERENCED_GROUP_ID;
    private static Schema $SCHEMA_DESCRIPTION;

    /**
     * @param ?string $securityGroupRuleId A security group rule ID.
     * @param ?string $groupId A security group ID.
     * @param ?bool $isEgress Defines if a security group rule is an outbound rule.
     * @param ?string $ipProtocol The security group rule's protocol.
     * @param ?int $fromPort The 'from' port number of the security group rule.
     * @param ?int $toPort The 'to' port number of the security group rule.
     * @param ?string $cidrIpv4 The IPv4 CIDR of the traffic source.
     * @param ?string $cidrIpv6 The IPv6 CIDR of the traffic source.
     * @param ?string $prefixListId The ID of a prefix list that's the traffic source.
     * @param ?string $referencedGroupId The ID of a referenced security group.
     * @param ?string $description A description of the revoked security group rule.
     */
    public function __construct(
        public readonly ?string $securityGroupRuleId = null,
        public readonly ?string $groupId = null,
        public readonly ?bool $isEgress = null,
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
        $s = Schemas::revokedSecurityGroupRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SECURITY_GROUP_RULE_ID = $m[0];
        self::$SCHEMA_GROUP_ID = $m[1];
        self::$SCHEMA_IS_EGRESS = $m[2];
        self::$SCHEMA_IP_PROTOCOL = $m[3];
        self::$SCHEMA_FROM_PORT = $m[4];
        self::$SCHEMA_TO_PORT = $m[5];
        self::$SCHEMA_CIDR_IPV4 = $m[6];
        self::$SCHEMA_CIDR_IPV6 = $m[7];
        self::$SCHEMA_PREFIX_LIST_ID = $m[8];
        self::$SCHEMA_REFERENCED_GROUP_ID = $m[9];
        self::$SCHEMA_DESCRIPTION = $m[10];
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
        if (isset($this->isEgress)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_EGRESS, $this->isEgress, 2);
        }
        if (isset($this->ipProtocol)) {
            $serializer->serializeString(self::$SCHEMA_IP_PROTOCOL, $this->ipProtocol, 3);
        }
        if (isset($this->fromPort)) {
            $serializer->serializeInteger(self::$SCHEMA_FROM_PORT, $this->fromPort, 4);
        }
        if (isset($this->toPort)) {
            $serializer->serializeInteger(self::$SCHEMA_TO_PORT, $this->toPort, 5);
        }
        if (isset($this->cidrIpv4)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_IPV4, $this->cidrIpv4, 6);
        }
        if (isset($this->cidrIpv6)) {
            $serializer->serializeString(self::$SCHEMA_CIDR_IPV6, $this->cidrIpv6, 7);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 8);
        }
        if (isset($this->referencedGroupId)) {
            $serializer->serializeString(self::$SCHEMA_REFERENCED_GROUP_ID, $this->referencedGroupId, 9);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 10);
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
            2 => $this->isEgress,
            3 => $this->ipProtocol,
            4 => $this->fromPort,
            5 => $this->toPort,
            6 => $this->cidrIpv4,
            7 => $this->cidrIpv6,
            8 => $this->prefixListId,
            9 => $this->referencedGroupId,
            10 => $this->description,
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
            $this->isEgress,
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
