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
 * Describes the DNS options for an endpoint.
 */
final class DnsOptionsSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DnsOptionsSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DNS_RECORD_IP_TYPE;
    private static Schema $SCHEMA_PRIVATE_DNS_ONLY_FOR_INBOUND_RESOLVER_ENDPOINT;
    private static Schema $SCHEMA_PRIVATE_DNS_PREFERENCE;
    private static Schema $SCHEMA_PRIVATE_DNS_SPECIFIED_DOMAINS;

    public readonly ?DnsRecordIpType $dnsRecordIpType;

    /**
     * @param ?DnsRecordIpType $dnsRecordIpType The DNS records created for the endpoint.
     * @param ?bool $privateDnsOnlyForInboundResolverEndpoint Indicates whether to enable private DNS only for inbound
     *        endpoints. This option is available only for services that support both gateway and interface endpoints. It
     * routes
     *        traffic that originates from the VPC to the gateway endpoint and traffic that originates from on-premises to
     * the
     *        interface endpoint.
     * @param ?string $privateDnsPreference The preference for which private domains have a private hosted zone created for
     *        and associated with the specified VPC. Only supported when private DNS is enabled and when the VPC endpoint
     * type is
     *        ServiceNetwork or Resource. ALL_DOMAINS - VPC Lattice provisions private hosted zones for all custom domain
     * names.
     *        VERIFIED_DOMAINS_ONLY - VPC Lattice provisions a private hosted zone only if custom domain name has been
     * verified by
     *        the provider. VERIFIED_DOMAINS_AND_SPECIFIED_DOMAINS - VPC Lattice provisions private hosted zones for all
     * verified
     *        custom domain names and other domain names that the resource consumer specifies. The resource consumer
     * specifies the
     *        domain names in the PrivateDnsSpecifiedDomains parameter. SPECIFIED_DOMAINS_ONLY - VPC Lattice provisions a
     * private
     *        hosted zone for domain names specified by the resource consumer. The resource consumer specifies the domain
     * names in
     *        the PrivateDnsSpecifiedDomains parameter.
     * @param list<string>|null $privateDnsSpecifiedDomains
     */
    public function __construct(
        DnsRecordIpType|string|null $dnsRecordIpType = null,
        public readonly ?bool $privateDnsOnlyForInboundResolverEndpoint = null,
        public readonly ?string $privateDnsPreference = null,
        public readonly ?array $privateDnsSpecifiedDomains = null
    ) {
        $this->dnsRecordIpType = $dnsRecordIpType === null || $dnsRecordIpType instanceof DnsRecordIpType ? $dnsRecordIpType : DnsRecordIpType::fromValue($dnsRecordIpType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::dnsOptionsSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DNS_RECORD_IP_TYPE = $m[0];
        self::$SCHEMA_PRIVATE_DNS_ONLY_FOR_INBOUND_RESOLVER_ENDPOINT = $m[1];
        self::$SCHEMA_PRIVATE_DNS_PREFERENCE = $m[2];
        self::$SCHEMA_PRIVATE_DNS_SPECIFIED_DOMAINS = $m[3];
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
        if (isset($this->dnsRecordIpType)) {
            $serializer->serializeString(self::$SCHEMA_DNS_RECORD_IP_TYPE, $this->dnsRecordIpType->value, 0);
        }
        if (isset($this->privateDnsOnlyForInboundResolverEndpoint)) {
            $serializer->serializeBoolean(self::$SCHEMA_PRIVATE_DNS_ONLY_FOR_INBOUND_RESOLVER_ENDPOINT, $this->privateDnsOnlyForInboundResolverEndpoint, 1);
        }
        if (isset($this->privateDnsPreference)) {
            $serializer->serializeString(self::$SCHEMA_PRIVATE_DNS_PREFERENCE, $this->privateDnsPreference, 2);
        }
        if (isset($this->privateDnsSpecifiedDomains)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_DNS_SPECIFIED_DOMAINS, $this->privateDnsSpecifiedDomains, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dnsRecordIpType,
            1 => $this->privateDnsOnlyForInboundResolverEndpoint,
            2 => $this->privateDnsPreference,
            3 => $this->privateDnsSpecifiedDomains,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dnsRecordIpType,
            $this->privateDnsOnlyForInboundResolverEndpoint,
            $this->privateDnsPreference,
            $this->privateDnsSpecifiedDomains
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
