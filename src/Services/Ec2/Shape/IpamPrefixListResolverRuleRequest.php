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
 * Describes a CIDR selection rule to include in a request. This is used when creating or modifying resolver rules. CIDR
 * selection rules define the business logic for selecting CIDRs from IPAM. If a CIDR matches any of the rules, it will
 * be included. If a rule has multiple conditions, the CIDR has to match every condition of that rule. You can create a
 * prefix list resolver without any CIDR selection rules, but it will generate empty versions (containing no CIDRs)
 * until you add rules. There are three rule types. Only 2 of the 3 rule types support conditions - IPAM pool CIDR and
 * Scope resource CIDR. Static CIDR rules cannot have conditions. Static CIDR: A fixed list of CIDRs that do not change
 * (like a manual list replicated across Regions) IPAM pool CIDR: CIDRs from specific IPAM pools (like all CIDRs from
 * your IPAM production pool) If you choose this option, choose the following: IPAM scope: Select the IPAM scope to
 * search for resources Conditions: Property IPAM pool ID: Select an IPAM pool that contains the resources CIDR (like
 * 10.24.34.0/23) Operation: Equals/Not equals Value: The value on which to match the condition Scope resource CIDR:
 * CIDRs from Amazon Web Services resources like VPCs, subnets, EIPs within an IPAM scope If you choose this option,
 * choose the following: IPAM scope: Select the IPAM scope to search for resources Resource type: Select a resource,
 * like a VPC or subnet. Conditions: Property: Resource ID: The unique ID of a resource (like vpc-1234567890abcdef0)
 * Resource owner (like 111122223333) Resource region (like us-east-1) Resource tag (like key: name, value: dev-vpc-1)
 * CIDR (like 10.24.34.0/23) Operation: Equals/Not equals Value: The value on which to match the condition
 */
final class IpamPrefixListResolverRuleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPrefixListResolverRuleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RULE_TYPE;
    private static Schema $SCHEMA_STATIC_CIDR;
    private static Schema $SCHEMA_IPAM_SCOPE_ID;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_CONDITIONS;

    public readonly ?IpamPrefixListResolverRuleType $ruleType;
    public readonly ?IpamResourceType $resourceType;

    /**
     * @param ?IpamPrefixListResolverRuleType $ruleType The type of CIDR selection rule. Valid values include include for
     *        selecting CIDRs that match the conditions, and exclude for excluding CIDRs that match the conditions.
     * @param ?string $staticCidr A fixed list of CIDRs that do not change (like a manual list replicated across Regions).
     * @param ?string $ipamScopeId The ID of the IPAM scope from which to select CIDRs. This determines whether to select
     *        from public or private IP address space.
     * @param ?IpamResourceType $resourceType For rules of type ipam-resource-cidr, this is the resource type.
     * @param list<\Aws\Services\Ec2\Shape\IpamPrefixListResolverRuleConditionRequest>|null $conditions
     */
    public function __construct(
        IpamPrefixListResolverRuleType|string|null $ruleType = null,
        public readonly ?string $staticCidr = null,
        public readonly ?string $ipamScopeId = null,
        IpamResourceType|string|null $resourceType = null,
        public readonly ?array $conditions = null
    ) {
        $this->ruleType = $ruleType === null || $ruleType instanceof IpamPrefixListResolverRuleType ? $ruleType : IpamPrefixListResolverRuleType::fromValue($ruleType);
        $this->resourceType = $resourceType === null || $resourceType instanceof IpamResourceType ? $resourceType : IpamResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPrefixListResolverRuleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RULE_TYPE = $m[0];
        self::$SCHEMA_STATIC_CIDR = $m[1];
        self::$SCHEMA_IPAM_SCOPE_ID = $m[2];
        self::$SCHEMA_RESOURCE_TYPE = $m[3];
        self::$SCHEMA_CONDITIONS = $m[4];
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
        if (isset($this->ruleType)) {
            $serializer->serializeString(self::$SCHEMA_RULE_TYPE, $this->ruleType->value, 0);
        }
        if (isset($this->staticCidr)) {
            $serializer->serializeString(self::$SCHEMA_STATIC_CIDR, $this->staticCidr, 1);
        }
        if (isset($this->ipamScopeId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_SCOPE_ID, $this->ipamScopeId, 2);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 3);
        }
        if (isset($this->conditions)) {
            $serializer->serializeList(self::$SCHEMA_CONDITIONS, $this->conditions, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ruleType,
            1 => $this->staticCidr,
            2 => $this->ipamScopeId,
            3 => $this->resourceType,
            4 => $this->conditions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ruleType,
            $this->staticCidr,
            $this->ipamScopeId,
            $this->resourceType,
            $this->conditions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
