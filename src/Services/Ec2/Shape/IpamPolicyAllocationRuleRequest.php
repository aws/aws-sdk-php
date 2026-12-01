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
 * Information about a requested IPAM policy allocation rule. Allocation rules are optional configurations within an
 * IPAM policy that map Amazon Web Services resource types to specific IPAM pools. If no rules are defined, the resource
 * types default to using Amazon-provided IP addresses.
 */
final class IpamPolicyAllocationRuleRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#IpamPolicyAllocationRuleRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_IPAM_POOL_ID;

    /**
     * @param ?string $sourceIpamPoolId The ID of the source IPAM pool for the requested allocation rule. An IPAM pool is a
     *        collection of IP addresses in IPAM that can be allocated to Amazon Web Services resources.
     */
    public function __construct(
        public readonly ?string $sourceIpamPoolId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::ipamPolicyAllocationRuleRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_IPAM_POOL_ID = $m[0];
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
        if (isset($this->sourceIpamPoolId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_IPAM_POOL_ID, $this->sourceIpamPoolId, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceIpamPoolId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceIpamPoolId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
