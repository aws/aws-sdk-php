<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The VPC security groups and subnets that are attached to a Lambda function. For more information, see Configuring a
 * Lambda function to access resources in a VPC.
 */
final class VpcConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#VpcConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBNET_IDS;
    private static Schema $SCHEMA_SECURITY_GROUP_IDS;
    private static Schema $SCHEMA_IPV6_ALLOWED_FOR_DUAL_STACK;

    /**
     * @param list<string>|null $subnetIds
     * @param list<string>|null $securityGroupIds
     * @param ?bool $ipv6AllowedForDualStack Allows outbound IPv6 traffic on VPC functions that are connected to dual-stack
     *        subnets.
     */
    public function __construct(
        public readonly ?array $subnetIds = null,
        public readonly ?array $securityGroupIds = null,
        public readonly ?bool $ipv6AllowedForDualStack = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpcConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBNET_IDS = $m[0];
        self::$SCHEMA_SECURITY_GROUP_IDS = $m[1];
        self::$SCHEMA_IPV6_ALLOWED_FOR_DUAL_STACK = $m[2];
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
        if (isset($this->subnetIds)) {
            $serializer->serializeList(self::$SCHEMA_SUBNET_IDS, $this->subnetIds, 0);
        }
        if (isset($this->securityGroupIds)) {
            $serializer->serializeList(self::$SCHEMA_SECURITY_GROUP_IDS, $this->securityGroupIds, 1);
        }
        if (isset($this->ipv6AllowedForDualStack)) {
            $serializer->serializeBoolean(self::$SCHEMA_IPV6_ALLOWED_FOR_DUAL_STACK, $this->ipv6AllowedForDualStack, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subnetIds,
            1 => $this->securityGroupIds,
            2 => $this->ipv6AllowedForDualStack,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subnetIds,
            $this->securityGroupIds,
            $this->ipv6AllowedForDualStack
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
