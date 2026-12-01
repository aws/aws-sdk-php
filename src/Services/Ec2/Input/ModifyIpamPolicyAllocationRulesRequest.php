<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\IpamPolicyResourceType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyIpamPolicyAllocationRulesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyIpamPolicyAllocationRulesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POLICY_ID;
    private static Schema $SCHEMA_LOCALE;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_ALLOCATION_RULES;

    public readonly ?IpamPolicyResourceType $resourceType;

    /**
     * @param ?string $ipamPolicyId The ID of the IPAM policy whose allocation rules you want to modify.
     * @param ?string $locale The locale for which to modify the allocation rules.
     * @param ?IpamPolicyResourceType $resourceType The resource type for which to modify the allocation rules. The Amazon
     *        Web Services service or resource type that can use IP addresses through IPAM policies. Supported services and
     *        resource types include: Elastic IP addresses Application Load Balancers Amazon RDS NAT gateways in regional
     *        availability mode Lambda Network Connector Automated Internet Firewall
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\IpamPolicyAllocationRuleRequest>|null $allocationRules
     */
    public function __construct(
        public readonly ?string $ipamPolicyId = null,
        public readonly ?string $locale = null,
        IpamPolicyResourceType|string|null $resourceType = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $allocationRules = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof IpamPolicyResourceType ? $resourceType : IpamPolicyResourceType::fromValue($resourceType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyIpamPolicyAllocationRulesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POLICY_ID = $m[0];
        self::$SCHEMA_LOCALE = $m[1];
        self::$SCHEMA_RESOURCE_TYPE = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_ALLOCATION_RULES = $m[4];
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
        if (isset($this->ipamPolicyId)) {
            $serializer->serializeString(self::$SCHEMA_IPAM_POLICY_ID, $this->ipamPolicyId, 0);
        }
        if (isset($this->locale)) {
            $serializer->serializeString(self::$SCHEMA_LOCALE, $this->locale, 1);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->allocationRules)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_RULES, $this->allocationRules, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPolicyId,
            1 => $this->locale,
            2 => $this->resourceType,
            3 => $this->dryRun,
            4 => $this->allocationRules,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamPolicyId,
            $this->locale,
            $this->resourceType,
            $this->dryRun,
            $this->allocationRules
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
