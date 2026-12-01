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

final class GetIpamPolicyAllocationRulesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetIpamPolicyAllocationRulesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POLICY_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;
    private static Schema $SCHEMA_LOCALE;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_MAX_RESULTS;
    private static Schema $SCHEMA_NEXT_TOKEN;

    public readonly ?IpamPolicyResourceType $resourceType;

    /**
     * @param ?string $ipamPolicyId The ID of the IPAM policy for which to get allocation rules.
     * @param ?bool $dryRun A check for whether you have the required permissions for the action without actually making the
     *        request and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     * @param ?string $locale The locale for which to get the allocation rules.
     * @param ?IpamPolicyResourceType $resourceType The resource type for which to get the allocation rules. The Amazon Web
     *        Services service or resource type that can use IP addresses through IPAM policies. Supported services and
     * resource
     *        types include: Elastic IP addresses Application Load Balancers Amazon RDS NAT gateways in regional
     * availability mode
     *        Lambda Network Connector Automated Internet Firewall
     * @param ?int $maxResults The maximum number of results to return in a single call.
     * @param ?string $nextToken The token for the next page of results.
     */
    public function __construct(
        public readonly ?string $ipamPolicyId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $filters = null,
        public readonly ?string $locale = null,
        IpamPolicyResourceType|string|null $resourceType = null,
        public readonly ?int $maxResults = null,
        public readonly ?string $nextToken = null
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
        $s = Schemas::getIpamPolicyAllocationRulesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POLICY_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_FILTERS = $m[2];
        self::$SCHEMA_LOCALE = $m[3];
        self::$SCHEMA_RESOURCE_TYPE = $m[4];
        self::$SCHEMA_MAX_RESULTS = $m[5];
        self::$SCHEMA_NEXT_TOKEN = $m[6];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 2);
        }
        if (isset($this->locale)) {
            $serializer->serializeString(self::$SCHEMA_LOCALE, $this->locale, 3);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 4);
        }
        if (isset($this->maxResults)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_RESULTS, $this->maxResults, 5);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamPolicyId,
            1 => $this->dryRun,
            2 => $this->filters,
            3 => $this->locale,
            4 => $this->resourceType,
            5 => $this->maxResults,
            6 => $this->nextToken,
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
            $this->dryRun,
            $this->filters,
            $this->locale,
            $this->resourceType,
            $this->maxResults,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
