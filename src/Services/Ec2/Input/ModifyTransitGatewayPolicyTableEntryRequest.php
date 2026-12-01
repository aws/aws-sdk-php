<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TransitGatewayRequestPolicyRule;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyTransitGatewayPolicyTableEntryRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyTransitGatewayPolicyTableEntryRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID;
    private static Schema $SCHEMA_POLICY_RULE_NUMBER;
    private static Schema $SCHEMA_POLICY_RULE;
    private static Schema $SCHEMA_TARGET_ROUTE_TABLE_ID;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $transitGatewayPolicyTableId The ID of the transit gateway policy table.
     * @param ?string $policyRuleNumber The rule number of the policy table entry to modify.
     * @param ?TransitGatewayRequestPolicyRule $policyRule The updated matching criteria for the policy table entry.
     *        Unspecified fields retain their current values.
     * @param ?string $targetRouteTableId The ID of the transit gateway route table to use for traffic matching this rule.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $transitGatewayPolicyTableId = null,
        public readonly ?string $policyRuleNumber = null,
        public readonly ?TransitGatewayRequestPolicyRule $policyRule = null,
        public readonly ?string $targetRouteTableId = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyTransitGatewayPolicyTableEntryRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID = $m[0];
        self::$SCHEMA_POLICY_RULE_NUMBER = $m[1];
        self::$SCHEMA_POLICY_RULE = $m[2];
        self::$SCHEMA_TARGET_ROUTE_TABLE_ID = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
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
        if (isset($this->transitGatewayPolicyTableId)) {
            $serializer->serializeString(self::$SCHEMA_TRANSIT_GATEWAY_POLICY_TABLE_ID, $this->transitGatewayPolicyTableId, 0);
        }
        if (isset($this->policyRuleNumber)) {
            $serializer->serializeString(self::$SCHEMA_POLICY_RULE_NUMBER, $this->policyRuleNumber, 1);
        }
        if (isset($this->policyRule)) {
            $serializer->serializeStruct(self::$SCHEMA_POLICY_RULE, $this->policyRule, 2);
        }
        if (isset($this->targetRouteTableId)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ROUTE_TABLE_ID, $this->targetRouteTableId, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->transitGatewayPolicyTableId,
            1 => $this->policyRuleNumber,
            2 => $this->policyRule,
            3 => $this->targetRouteTableId,
            4 => $this->dryRun,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->transitGatewayPolicyTableId,
            $this->policyRuleNumber,
            $this->policyRule,
            $this->targetRouteTableId,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
