<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\AttributeBooleanValue;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVpcAttributeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVpcAttributeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPC_ID;
    private static Schema $SCHEMA_ENABLE_DNS_HOSTNAMES;
    private static Schema $SCHEMA_ENABLE_DNS_SUPPORT;
    private static Schema $SCHEMA_ENABLE_NETWORK_ADDRESS_USAGE_METRICS;

    /**
     * @param ?string $vpcId The ID of the VPC.
     * @param ?AttributeBooleanValue $enableDnsHostnames Indicates whether the instances launched in the VPC get DNS
     *        hostnames. If enabled, instances in the VPC get DNS hostnames; otherwise, they do not. You cannot modify the
     * DNS
     *        resolution and DNS hostnames attributes in the same request. Use separate requests for each attribute. You can
     * only
     *        enable DNS hostnames if you've enabled DNS support.
     * @param ?AttributeBooleanValue $enableDnsSupport Indicates whether the DNS resolution is supported for the VPC. If
     *        enabled, queries to the Amazon provided DNS server at the 169.254.169.253 IP address, or the reserved IP
     * address at
     *        the base of the VPC network range "plus two" succeed. If disabled, the Amazon provided DNS service in the VPC
     * that
     *        resolves public DNS hostnames to IP addresses is not enabled. You cannot modify the DNS resolution and DNS
     * hostnames
     *        attributes in the same request. Use separate requests for each attribute.
     * @param ?AttributeBooleanValue $enableNetworkAddressUsageMetrics Indicates whether Network Address Usage metrics are
     *        enabled for your VPC.
     */
    public function __construct(
        public readonly ?string $vpcId = null,
        public readonly ?AttributeBooleanValue $enableDnsHostnames = null,
        public readonly ?AttributeBooleanValue $enableDnsSupport = null,
        public readonly ?AttributeBooleanValue $enableNetworkAddressUsageMetrics = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVpcAttributeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPC_ID = $m[0];
        self::$SCHEMA_ENABLE_DNS_HOSTNAMES = $m[1];
        self::$SCHEMA_ENABLE_DNS_SUPPORT = $m[2];
        self::$SCHEMA_ENABLE_NETWORK_ADDRESS_USAGE_METRICS = $m[3];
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
        if (isset($this->vpcId)) {
            $serializer->serializeString(self::$SCHEMA_VPC_ID, $this->vpcId, 0);
        }
        if (isset($this->enableDnsHostnames)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_DNS_HOSTNAMES, $this->enableDnsHostnames, 1);
        }
        if (isset($this->enableDnsSupport)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_DNS_SUPPORT, $this->enableDnsSupport, 2);
        }
        if (isset($this->enableNetworkAddressUsageMetrics)) {
            $serializer->serializeStruct(self::$SCHEMA_ENABLE_NETWORK_ADDRESS_USAGE_METRICS, $this->enableNetworkAddressUsageMetrics, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpcId,
            1 => $this->enableDnsHostnames,
            2 => $this->enableDnsSupport,
            3 => $this->enableNetworkAddressUsageMetrics,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpcId,
            $this->enableDnsHostnames,
            $this->enableDnsSupport,
            $this->enableNetworkAddressUsageMetrics
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
