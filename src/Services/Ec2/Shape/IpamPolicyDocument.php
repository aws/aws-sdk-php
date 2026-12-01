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
 * Information about an IPAM policy.
 */
final class IpamPolicyDocument implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPolicyDocument';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_POLICY_ID;
    private static Schema $SCHEMA_LOCALE;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_ALLOCATION_RULES;

    public readonly ?IpamPolicyResourceType $resourceType;

    /**
     * @param ?string $ipamPolicyId The ID of the IPAM policy.
     * @param ?string $locale The locale of the IPAM policy document.
     * @param ?IpamPolicyResourceType $resourceType The resource type of the IPAM policy document. The Amazon Web Services
     *        service or resource type that can use IP addresses through IPAM policies. Supported services and resource
     * types
     *        include: Elastic IP addresses Application Load Balancers Amazon RDS NAT gateways in regional availability mode
     * Lambda
     *        Network Connector Automated Internet Firewall
     * @param list<\Aws\Services\Ec2\Shape\IpamPolicyAllocationRule>|null $allocationRules
     */
    public function __construct(
        public readonly ?string $ipamPolicyId = null,
        public readonly ?string $locale = null,
        IpamPolicyResourceType|string|null $resourceType = null,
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
        $s = Schemas::ipamPolicyDocument();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_POLICY_ID = $m[0];
        self::$SCHEMA_LOCALE = $m[1];
        self::$SCHEMA_RESOURCE_TYPE = $m[2];
        self::$SCHEMA_ALLOCATION_RULES = $m[3];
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
        if (isset($this->allocationRules)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_RULES, $this->allocationRules, 3);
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
            3 => $this->allocationRules,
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
            $this->allocationRules
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
