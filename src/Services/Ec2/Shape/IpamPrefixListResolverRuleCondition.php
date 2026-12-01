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
 * Describes a condition within a CIDR selection rule. Conditions define the criteria for selecting CIDRs from IPAM's
 * database based on resource attributes. CIDR selection rules define the business logic for selecting CIDRs from IPAM.
 * If a CIDR matches any of the rules, it will be included. If a rule has multiple conditions, the CIDR has to match
 * every condition of that rule. You can create a prefix list resolver without any CIDR selection rules, but it will
 * generate empty versions (containing no CIDRs) until you add rules. There are three rule types. Only 2 of the 3 rule
 * types support conditions - IPAM pool CIDR and Scope resource CIDR. Static CIDR rules cannot have conditions. Static
 * CIDR: A fixed list of CIDRs that do not change (like a manual list replicated across Regions) IPAM pool CIDR: CIDRs
 * from specific IPAM pools (like all CIDRs from your IPAM production pool) If you choose this option, choose the
 * following: IPAM scope: Select the IPAM scope to search for resources Conditions: Property IPAM pool ID: Select an
 * IPAM pool that contains the resources CIDR (like 10.24.34.0/23) Operation: Equals/Not equals Value: The value on
 * which to match the condition Scope resource CIDR: CIDRs from Amazon Web Services resources like VPCs, subnets, EIPs
 * within an IPAM scope If you choose this option, choose the following: IPAM scope: Select the IPAM scope to search for
 * resources Resource type: Select a resource, like a VPC or subnet. Conditions: Property: Resource ID: The unique ID of
 * a resource (like vpc-1234567890abcdef0) Resource owner (like 111122223333) Resource region (like us-east-1) Resource
 * tag (like key: name, value: dev-vpc-1) CIDR (like 10.24.34.0/23) Operation: Equals/Not equals Value: The value on
 * which to match the condition
 */
final class IpamPrefixListResolverRuleCondition implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPrefixListResolverRuleCondition';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPERATION;
    private static Schema $SCHEMA_IPAM_POOL_ID;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_RESOURCE_OWNER;
    private static Schema $SCHEMA_RESOURCE_REGION;
    private static Schema $SCHEMA_RESOURCE_TAG;
    private static Schema $SCHEMA_CIDR;

    public readonly ?IpamPrefixListResolverRuleConditionOperation $operation;

    /**
     * @param ?IpamPrefixListResolverRuleConditionOperation $operation The operation to perform when evaluating this
     *        condition. Valid values include equals, not-equals, contains, and not-contains.
     * @param ?string $ipamPoolId The ID of the IPAM pool to match against. This condition selects CIDRs that belong to the
     *        specified IPAM pool.
     * @param ?string $resourceId The ID of the Amazon Web Services resource to match against. This condition selects CIDRs
     *        associated with the specified resource.
     * @param ?string $resourceOwner The Amazon Web Services account ID that owns the resources to match against. This
     *        condition selects CIDRs from resources owned by the specified account.
     * @param ?string $resourceRegion The Amazon Web Services Region where the resources are located. This condition selects
     *        CIDRs from resources in the specified Region.
     * @param ?IpamResourceTag $resourceTag A tag key-value pair to match against. This condition selects CIDRs from
     *        resources that have the specified tag.
     * @param ?string $cidr A CIDR block to match against. This condition selects CIDRs that fall within or match the
     *        specified CIDR range.
     */
    public function __construct(
        IpamPrefixListResolverRuleConditionOperation|string|null $operation = null,
        public readonly ?string $ipamPoolId = null,
        public readonly ?string $resourceId = null,
        public readonly ?string $resourceOwner = null,
        public readonly ?string $resourceRegion = null,
        public readonly ?IpamResourceTag $resourceTag = null,
        public readonly ?string $cidr = null
    ) {
        $this->operation = $operation === null || $operation instanceof IpamPrefixListResolverRuleConditionOperation ? $operation : IpamPrefixListResolverRuleConditionOperation::fromValue($operation);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPrefixListResolverRuleCondition();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPERATION = $m[0];
        self::$SCHEMA_IPAM_POOL_ID = $m[1];
        self::$SCHEMA_RESOURCE_ID = $m[2];
        self::$SCHEMA_RESOURCE_OWNER = $m[3];
        self::$SCHEMA_RESOURCE_REGION = $m[4];
        self::$SCHEMA_RESOURCE_TAG = $m[5];
        self::$SCHEMA_CIDR = $m[6];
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
        if (isset($this->operation)) {
            $serializer->serializeString(self::$SCHEMA_OPERATION, $this->operation->value, 0);
        }
        if (isset($this->ipamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POOL_ID, $this->ipamPoolId, 1);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 2);
        }
        if (isset($this->resourceOwner)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_OWNER, $this->resourceOwner, 3);
        }
        if (isset($this->resourceRegion)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_REGION, $this->resourceRegion, 4);
        }
        if (isset($this->resourceTag)) {
            $serializer->serializeStruct(self::$SCHEMA_RESOURCE_TAG, $this->resourceTag, 5);
        }
        if (isset($this->cidr)) {
            $serializer->serializeString(self::$SCHEMA_CIDR, $this->cidr, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->operation,
            1 => $this->ipamPoolId,
            2 => $this->resourceId,
            3 => $this->resourceOwner,
            4 => $this->resourceRegion,
            5 => $this->resourceTag,
            6 => $this->cidr,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->operation,
            $this->ipamPoolId,
            $this->resourceId,
            $this->resourceOwner,
            $this->resourceRegion,
            $this->resourceTag,
            $this->cidr
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
