<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\DomainType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class AllocateAddressResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AllocateAddressResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ALLOCATION_ID;
    private static Schema $SCHEMA_PUBLIC_IPV4_POOL;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_DOMAIN;
    private static Schema $SCHEMA_CUSTOMER_OWNED_IP;
    private static Schema $SCHEMA_CUSTOMER_OWNED_IPV4_POOL;
    private static Schema $SCHEMA_CARRIER_IP;
    private static Schema $SCHEMA_PUBLIC_IP;

    public readonly ?DomainType $domain;

    /**
     * @param ?string $allocationId The ID that represents the allocation of the Elastic IP address.
     * @param ?string $publicIpv4Pool The ID of an address pool that you own.
     * @param ?string $networkBorderGroup The set of Availability Zones, Local Zones, or Wavelength Zones from which Amazon
     *        Web Services advertises IP addresses.
     * @param ?DomainType $domain The network (vpc).
     * @param ?string $customerOwnedIp The customer-owned IP address.
     * @param ?string $customerOwnedIpv4Pool The ID of the customer-owned address pool.
     * @param ?string $carrierIp The carrier IP address. Available only for network interfaces that reside in a subnet in a
     *        Wavelength Zone.
     * @param ?string $publicIp The Amazon-owned IP address. Not available when using an address pool that you own.
     */
    public function __construct(
        public readonly ?string $allocationId = null,
        public readonly ?string $publicIpv4Pool = null,
        public readonly ?string $networkBorderGroup = null,
        DomainType|string|null $domain = null,
        public readonly ?string $customerOwnedIp = null,
        public readonly ?string $customerOwnedIpv4Pool = null,
        public readonly ?string $carrierIp = null,
        public readonly ?string $publicIp = null
    ) {
        $this->domain = $domain === null || $domain instanceof DomainType ? $domain : DomainType::fromValue($domain);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::allocateAddressResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ALLOCATION_ID = $m[0];
        self::$SCHEMA_PUBLIC_IPV4_POOL = $m[1];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[2];
        self::$SCHEMA_DOMAIN = $m[3];
        self::$SCHEMA_CUSTOMER_OWNED_IP = $m[4];
        self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL = $m[5];
        self::$SCHEMA_CARRIER_IP = $m[6];
        self::$SCHEMA_PUBLIC_IP = $m[7];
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
        if (isset($this->allocationId)) {
            $serializer->serializeString(self::$SCHEMA_ALLOCATION_ID, $this->allocationId, 0);
        }
        if (isset($this->publicIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IPV4_POOL, $this->publicIpv4Pool, 1);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 2);
        }
        if (isset($this->domain)) {
            $serializer->serializeString(self::$SCHEMA_DOMAIN, $this->domain->value, 3);
        }
        if (isset($this->customerOwnedIp)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_OWNED_IP, $this->customerOwnedIp, 4);
        }
        if (isset($this->customerOwnedIpv4Pool)) {
            $serializer->serializeString(self::$SCHEMA_CUSTOMER_OWNED_IPV4_POOL, $this->customerOwnedIpv4Pool, 5);
        }
        if (isset($this->carrierIp)) {
            $serializer->serializeString(self::$SCHEMA_CARRIER_IP, $this->carrierIp, 6);
        }
        if (isset($this->publicIp)) {
            $serializer->serializeString(self::$SCHEMA_PUBLIC_IP, $this->publicIp, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->allocationId,
            1 => $this->publicIpv4Pool,
            2 => $this->networkBorderGroup,
            3 => $this->domain,
            4 => $this->customerOwnedIp,
            5 => $this->customerOwnedIpv4Pool,
            6 => $this->carrierIp,
            7 => $this->publicIp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->allocationId,
            $this->publicIpv4Pool,
            $this->networkBorderGroup,
            $this->domain,
            $this->customerOwnedIp,
            $this->customerOwnedIpv4Pool,
            $this->carrierIp,
            $this->publicIp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
