<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class AssignIpv6AddressesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssignIpv6AddressesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_IPV6_PREFIX_COUNT;
    private static Schema $SCHEMA_IPV6_PREFIXES;
    private static Schema $SCHEMA_IPV6_ADDRESSES;
    private static Schema $SCHEMA_IPV6_ADDRESS_COUNT;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param ?int $ipv6PrefixCount The number of IPv6 prefixes that Amazon Web Services automatically assigns to the
     *        network interface. You cannot use this option if you use the Ipv6Prefixes option.
     * @param list<string>|null $ipv6Prefixes
     * @param list<string>|null $ipv6Addresses
     * @param ?int $ipv6AddressCount The number of additional IPv6 addresses to assign to the network interface. The
     *        specified number of IPv6 addresses are assigned in addition to the existing IPv6 addresses that are already
     * assigned
     *        to the network interface. Amazon EC2 automatically selects the IPv6 addresses from the subnet range. You can't
     * use
     *        this option if specifying specific IPv6 addresses.
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?int $ipv6PrefixCount = null,
        public readonly ?array $ipv6Prefixes = null,
        public readonly ?array $ipv6Addresses = null,
        public readonly ?int $ipv6AddressCount = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::assignIpv6AddressesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_IPV6_PREFIX_COUNT = $m[1];
        self::$SCHEMA_IPV6_PREFIXES = $m[2];
        self::$SCHEMA_IPV6_ADDRESSES = $m[3];
        self::$SCHEMA_IPV6_ADDRESS_COUNT = $m[4];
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
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 0);
        }
        if (isset($this->ipv6PrefixCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_PREFIX_COUNT, $this->ipv6PrefixCount, 1);
        }
        if (isset($this->ipv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_PREFIXES, $this->ipv6Prefixes, 2);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 3);
        }
        if (isset($this->ipv6AddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV6_ADDRESS_COUNT, $this->ipv6AddressCount, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->ipv6PrefixCount,
            2 => $this->ipv6Prefixes,
            3 => $this->ipv6Addresses,
            4 => $this->ipv6AddressCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->networkInterfaceId,
            $this->ipv6PrefixCount,
            $this->ipv6Prefixes,
            $this->ipv6Addresses,
            $this->ipv6AddressCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
