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
 * Describes an entry in a transit gateway metering policy.
 */
final class TransitGatewayMeteringPolicyEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#TransitGatewayMeteringPolicyEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POLICY_RULE_NUMBER;
    private static Schema $SCHEMA_METERED_ACCOUNT;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_UPDATED_AT;
    private static Schema $SCHEMA_UPDATE_EFFECTIVE_AT;
    private static Schema $SCHEMA_METERING_POLICY_RULE;

    public readonly ?TransitGatewayMeteringPayerType $meteredAccount;
    public readonly ?TransitGatewayMeteringPolicyEntryState $state;

    /**
     * @param ?string $policyRuleNumber The rule number of the metering policy entry.
     * @param ?TransitGatewayMeteringPayerType $meteredAccount The Amazon Web Services account ID to which the metered
     *        traffic is attributed.
     * @param ?TransitGatewayMeteringPolicyEntryState $state The state of the metering policy entry.
     * @param ?float $updatedAt The date and time when the metering policy entry was last updated.
     * @param ?float $updateEffectiveAt The date and time when the metering policy entry update becomes effective.
     * @param ?TransitGatewayMeteringPolicyRule $meteringPolicyRule The metering policy rule that defines traffic matching
     *        criteria.
     */
    public function __construct(
        public readonly ?string $policyRuleNumber = null,
        TransitGatewayMeteringPayerType|string|null $meteredAccount = null,
        TransitGatewayMeteringPolicyEntryState|string|null $state = null,
        public readonly ?float $updatedAt = null,
        public readonly ?float $updateEffectiveAt = null,
        public readonly ?TransitGatewayMeteringPolicyRule $meteringPolicyRule = null
    ) {
        $this->meteredAccount = $meteredAccount === null || $meteredAccount instanceof TransitGatewayMeteringPayerType ? $meteredAccount : TransitGatewayMeteringPayerType::fromValue($meteredAccount);
        $this->state = $state === null || $state instanceof TransitGatewayMeteringPolicyEntryState ? $state : TransitGatewayMeteringPolicyEntryState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::transitGatewayMeteringPolicyEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POLICY_RULE_NUMBER = $m[0];
        self::$SCHEMA_METERED_ACCOUNT = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_UPDATED_AT = $m[3];
        self::$SCHEMA_UPDATE_EFFECTIVE_AT = $m[4];
        self::$SCHEMA_METERING_POLICY_RULE = $m[5];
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
        if (isset($this->meteredAccount)) {
            $serializer->serializeString(self::$SCHEMA_METERED_ACCOUNT, $this->meteredAccount->value, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->updatedAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATED_AT, $this->updatedAt, 3);
        }
        if (isset($this->updateEffectiveAt)) {
            $serializer->serializeTimestamp(self::$SCHEMA_UPDATE_EFFECTIVE_AT, $this->updateEffectiveAt, 4);
        }
        if (isset($this->meteringPolicyRule)) {
            $serializer->serializeStruct(self::$SCHEMA_METERING_POLICY_RULE, $this->meteringPolicyRule, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->policyRuleNumber,
            1 => $this->meteredAccount,
            2 => $this->state,
            3 => $this->updatedAt,
            4 => $this->updateEffectiveAt,
            5 => $this->meteringPolicyRule,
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
            $this->meteredAccount,
            $this->state,
            $this->updatedAt,
            $this->updateEffectiveAt,
            $this->meteringPolicyRule
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
