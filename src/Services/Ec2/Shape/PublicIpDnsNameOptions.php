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
 * Public hostname type options. For more information, see EC2 instance hostnames, DNS names, and domains in the Amazon
 * EC2 User Guide.
 */
final class PublicIpDnsNameOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PublicIpDnsNameOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DNS_HOSTNAME_TYPE;
    private static Schema $SCHEMA_PUBLIC_IPV4_DNS_NAME;
    private static Schema $SCHEMA_PUBLIC_IPV6_DNS_NAME;
    private static Schema $SCHEMA_PUBLIC_DUAL_STACK_DNS_NAME;

    /**
     * @param ?string $dnsHostnameType The public hostname type. For more information, see EC2 instance hostnames, DNS
     *        names, and domains in the Amazon EC2 User Guide.
     * @param ?string $publicIpv4DnsName An IPv4-enabled public hostname for a network interface. Requests from within the
     *        VPC resolve to the private primary IPv4 address of the network interface. Requests from the internet resolve
     * to the
     *        public IPv4 address of the network interface.
     * @param ?string $publicIpv6DnsName An IPv6-enabled public hostname for a network interface. Requests from within the
     *        VPC or from the internet resolve to the IPv6 GUA of the network interface.
     * @param ?string $publicDualStackDnsName A dual-stack public hostname for a network interface. Requests from within the
     *        VPC resolve to both the private IPv4 address and the IPv6 Global Unicast Address of the network interface.
     * Requests
     *        from the internet resolve to both the public IPv4 and the IPv6 GUA address of the network interface.
     */
    public function __construct(
        public readonly ?string $dnsHostnameType = null,
        public readonly ?string $publicIpv4DnsName = null,
        public readonly ?string $publicIpv6DnsName = null,
        public readonly ?string $publicDualStackDnsName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publicIpDnsNameOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DNS_HOSTNAME_TYPE = $m[0];
        self::$SCHEMA_PUBLIC_IPV4_DNS_NAME = $m[1];
        self::$SCHEMA_PUBLIC_IPV6_DNS_NAME = $m[2];
        self::$SCHEMA_PUBLIC_DUAL_STACK_DNS_NAME = $m[3];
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
        if (isset($this->dnsHostnameType)) {
            $serializer->serializeString(self::$SCHEMA_DNS_HOSTNAME_TYPE, $this->dnsHostnameType, 0);
        }
        if (isset($this->publicIpv4DnsName)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IPV4_DNS_NAME, $this->publicIpv4DnsName, 1);
        }
        if (isset($this->publicIpv6DnsName)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IPV6_DNS_NAME, $this->publicIpv6DnsName, 2);
        }
        if (isset($this->publicDualStackDnsName)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_DUAL_STACK_DNS_NAME, $this->publicDualStackDnsName, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dnsHostnameType,
            1 => $this->publicIpv4DnsName,
            2 => $this->publicIpv6DnsName,
            3 => $this->publicDualStackDnsName,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dnsHostnameType,
            $this->publicIpv4DnsName,
            $this->publicIpv6DnsName,
            $this->publicDualStackDnsName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
