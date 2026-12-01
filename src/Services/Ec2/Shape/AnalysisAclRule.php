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
 * Describes a network access control (ACL) rule.
 */
final class AnalysisAclRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AnalysisAclRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CIDR;
    private static Schema $SCHEMA_EGRESS;
    private static Schema $SCHEMA_PORT_RANGE;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_RULE_ACTION;
    private static Schema $SCHEMA_RULE_NUMBER;

    /**
     * @param ?string $cidr The IPv4 address range, in CIDR notation.
     * @param ?bool $egress Indicates whether the rule is an outbound rule.
     * @param ?PortRange $portRange The range of ports.
     * @param ?string $protocol The protocol.
     * @param ?string $ruleAction Indicates whether to allow or deny traffic that matches the rule.
     * @param ?int $ruleNumber The rule number.
     */
    public function __construct(
        public readonly ?string $cidr = null,
        public readonly ?bool $egress = null,
        public readonly ?PortRange $portRange = null,
        public readonly ?string $protocol = null,
        public readonly ?string $ruleAction = null,
        public readonly ?int $ruleNumber = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::analysisAclRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CIDR = $m[0];
        self::$SCHEMA_EGRESS = $m[1];
        self::$SCHEMA_PORT_RANGE = $m[2];
        self::$SCHEMA_PROTOCOL = $m[3];
        self::$SCHEMA_RULE_ACTION = $m[4];
        self::$SCHEMA_RULE_NUMBER = $m[5];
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
        if (isset($this->egress)) {
            $serializer->serializeBoolean(self::$SCHEMA_EGRESS, $this->egress, 1);
        }
        if (isset($this->portRange)) {
            $serializer->serializeStruct(self::$SCHEMA_PORT_RANGE, $this->portRange, 2);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 3);
        }
        if (isset($this->ruleAction)) {
            $serializer->serializeString(self::$SCHEMA_RULE_ACTION, $this->ruleAction, 4);
        }
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->cidr,
            1 => $this->egress,
            2 => $this->portRange,
            3 => $this->protocol,
            4 => $this->ruleAction,
            5 => $this->ruleNumber,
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
            $this->egress,
            $this->portRange,
            $this->protocol,
            $this->ruleAction,
            $this->ruleNumber
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
