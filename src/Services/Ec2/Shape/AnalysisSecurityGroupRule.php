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
final class AnalysisSecurityGroupRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AnalysisSecurityGroupRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_DIRECTION;
    private static Schema $SCHEMA_SECURITY_GROUP_ID;
    private static Schema $SCHEMA_PORT_RANGE;
    private static Schema $SCHEMA_PREFIX_LIST_ID;
    private static Schema $SCHEMA_PROTOCOL;

    /**
     * @param ?string $cidr The IPv4 address range, in CIDR notation.
     * @param ?string $direction The direction. The following are the possible values: egress ingress
     * @param ?string $securityGroupId The security group ID.
     * @param ?PortRange $portRange The port range.
     * @param ?string $prefixListId The prefix list ID.
     * @param ?string $protocol The protocol name.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?string $direction = null,
        public readonly ?string $securityGroupId = null,
        public readonly ?PortRange $portRange = null,
        public readonly ?string $prefixListId = null,
        public readonly ?string $protocol = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::analysisSecurityGroupRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_DIRECTION = $m[1];
        self::$SCHEMA_SECURITY_GROUP_ID = $m[2];
        self::$SCHEMA_PORT_RANGE = $m[3];
        self::$SCHEMA_PREFIX_LIST_ID = $m[4];
        self::$SCHEMA_PROTOCOL = $m[5];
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
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 0);
        }
        if (isset($this->direction)) {
            $serializer->serializeString(self::$SCHEMA_DIRECTION, $this->direction, 1);
        }
        if (isset($this->securityGroupId)) {
            $serializer->serializeString(self::$SCHEMA_SECURITY_GROUP_ID, $this->securityGroupId, 2);
        }
        if (isset($this->portRange)) {
            $serializer->serializeStruct(self::$SCHEMA_PORT_RANGE, $this->portRange, 3);
        }
        if (isset($this->prefixListId)) {
            $serializer->serializeString(self::$SCHEMA_PREFIX_LIST_ID, $this->prefixListId, 4);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->direction,
            2 => $this->securityGroupId,
            3 => $this->portRange,
            4 => $this->prefixListId,
            5 => $this->protocol,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->cidr,
            $this->direction,
            $this->securityGroupId,
            $this->portRange,
            $this->prefixListId,
            $this->protocol
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
