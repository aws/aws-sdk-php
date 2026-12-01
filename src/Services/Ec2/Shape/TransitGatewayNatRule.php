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
 * Contains information about a NAT gateway rule for a transit gateway attachment, including the rule number, the source
 * CIDR block, the translated CIDR block, and the state of the rule.
 */
final class TransitGatewayNatRule implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayNatRule';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RULE_NUMBER;
    private static Schema $SCHEMA_MATCH_SOURCE_CIDR;
    private static Schema $SCHEMA_NAT_CIDR;
    private static Schema $SCHEMA_STATE;

    public readonly ?TransitGatewayNatRuleState $state;

    /**
     * @param ?int $ruleNumber The rule number.
     * @param ?string $matchSourceCidr The IPv4 CIDR block of the source addresses to translate.
     * @param ?string $natCidr The IPv4 CIDR block that the transit gateway translates the source addresses to.
     * @param ?TransitGatewayNatRuleState $state The state of the NAT gateway rule. The possible values are: pending - The
     *        transit gateway is applying a change to the rule. activated - The rule is in effect because NAT gateway
     * support is
     *        enabled for the attachment. deactivated - The rule isn't in effect because NAT gateway support is disabled for
     * the
     *        attachment.
     */
    public function __construct(
        public readonly ?int $ruleNumber = null,
        public readonly ?string $matchSourceCidr = null,
        public readonly ?string $natCidr = null,
        TransitGatewayNatRuleState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayNatRuleState ? $state : TransitGatewayNatRuleState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayNatRule();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RULE_NUMBER = $m[0];
        self::$SCHEMA_MATCH_SOURCE_CIDR = $m[1];
        self::$SCHEMA_NAT_CIDR = $m[2];
        self::$SCHEMA_STATE = $m[3];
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
        if (isset($this->ruleNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_RULE_NUMBER, $this->ruleNumber, 0);
        }
        if (isset($this->matchSourceCidr)) {
            $serializer->serializeString(self::$SCHEMA_MATCH_SOURCE_CIDR, $this->matchSourceCidr, 1);
        }
        if (isset($this->natCidr)) {
            $serializer->serializeString(self::$SCHEMA_NAT_CIDR, $this->natCidr, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ruleNumber,
            1 => $this->matchSourceCidr,
            2 => $this->natCidr,
            3 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ruleNumber,
            $this->matchSourceCidr,
            $this->natCidr,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
