<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeBooleanValue;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class DescribeVpcAttributeResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeVpcAttributeResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENABLE_DNS_HOSTNAMES;
    private static Schema $SCHEMA_ENABLE_DNS_SUPPORT;
    private static Schema $SCHEMA_ENABLE_NETWORK_ADDRESS_USAGE_METRICS;
    private static Schema $SCHEMA_VPC_ID;

    /**
     * @param ?AttributeBooleanValue $enableDnsHostnames Indicates whether the instances launched in the VPC get DNS
     *        hostnames. If this attribute is true, instances in the VPC get DNS hostnames; otherwise, they do not.
     * @param ?AttributeBooleanValue $enableDnsSupport Indicates whether DNS resolution is enabled for the VPC. If this
     *        attribute is true, the Amazon DNS server resolves DNS hostnames for your instances to their corresponding IP
     *        addresses; otherwise, it does not.
     * @param ?AttributeBooleanValue $enableNetworkAddressUsageMetrics Indicates whether Network Address Usage metrics are
     *        enabled for your VPC.
     * @param ?string $vpcId The ID of the VPC.
     */
    public function __construct(
        public readonly ?AttributeBooleanValue $enableDnsHostnames = null,
        public readonly ?AttributeBooleanValue $enableDnsSupport = null,
        public readonly ?AttributeBooleanValue $enableNetworkAddressUsageMetrics = null,
        public readonly ?string $vpcId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeVpcAttributeResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENABLE_DNS_HOSTNAMES = $m[0];
        self::$SCHEMA_ENABLE_DNS_SUPPORT = $m[1];
        self::$SCHEMA_ENABLE_NETWORK_ADDRESS_USAGE_METRICS = $m[2];
        self::$SCHEMA_VPC_ID = $m[3];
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
        if (isset($this->enableDnsHostnames)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_DNS_HOSTNAMES, $this->enableDnsHostnames, 0);
        }
        if (isset($this->enableDnsSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_DNS_SUPPORT, $this->enableDnsSupport, 1);
        }
        if (isset($this->enableNetworkAddressUsageMetrics)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_NETWORK_ADDRESS_USAGE_METRICS, $this->enableNetworkAddressUsageMetrics, 2);
        }
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->enableDnsHostnames,
            1 => $this->enableDnsSupport,
            2 => $this->enableNetworkAddressUsageMetrics,
            3 => $this->vpcId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->enableDnsHostnames,
            $this->enableDnsSupport,
            $this->enableNetworkAddressUsageMetrics,
            $this->vpcId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
