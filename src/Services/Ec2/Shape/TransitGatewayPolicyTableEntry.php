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
 * Describes a transit gateway policy table entry
 */
final class TransitGatewayPolicyTableEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayPolicyTableEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_RULE_NUMBER;
    private static Schema $SCHEMA_POLICY_RULE;
    private static Schema $SCHEMA_TARGET_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_STATE;

    public readonly ?TransitGatewayPolicyTableEntryState $state;

    /**
     * @param ?string $policyRuleNumber The rule number for the transit gateway policy table entry.
     * @param ?TransitGatewayPolicyRule $policyRule The policy rule associated with the transit gateway policy table.
     * @param ?string $targetRouteTableId The ID of the target route table.
     * @param ?TransitGatewayPolicyTableEntryState $state The state of the transit gateway policy table entry.
     */
    public function __construct(
        public readonly ?string $policyRuleNumber = null,
        public readonly ?TransitGatewayPolicyRule $policyRule = null,
        public readonly ?string $targetRouteTableId = null,
        TransitGatewayPolicyTableEntryState|string|null $state = null
    ) {
        $this->state = $state === null || $state instanceof TransitGatewayPolicyTableEntryState ? $state : TransitGatewayPolicyTableEntryState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayPolicyTableEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_RULE_NUMBER = $m[0];
        self::$SCHEMA_POLICY_RULE = $m[1];
        self::$SCHEMA_TARGET_ROUTE_TABLE_ID = $m[2];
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
        if (isset($this->policyRuleNumber)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_RULE_NUMBER, $this->policyRuleNumber, 0);
        }
        if (isset($this->policyRule)) {
            $serializer->serializeStruct(self::$SCHEMA_POLICY_RULE, $this->policyRule, 1);
        }
        if (isset($this->targetRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ROUTE_TABLE_ID, $this->targetRouteTableId, 2);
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
            0 => $this->policyRuleNumber,
            1 => $this->policyRule,
            2 => $this->targetRouteTableId,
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
            $this->policyRuleNumber,
            $this->policyRule,
            $this->targetRouteTableId,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
