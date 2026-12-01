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

final class UnassignIpv6AddressesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UnassignIpv6AddressesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_IPV6_PREFIXES;
    private static Schema $SCHEMA_IPV6_ADDRESSES;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param list<string>|null $ipv6Prefixes
     * @param list<string>|null $ipv6Addresses
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?array $ipv6Prefixes = null,
        public readonly ?array $ipv6Addresses = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::unassignIpv6AddressesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_IPV6_PREFIXES = $m[1];
        self::$SCHEMA_IPV6_ADDRESSES = $m[2];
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
        if (isset($this->ipv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_PREFIXES, $this->ipv6Prefixes, 1);
        }
        if (isset($this->ipv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_IPV6_ADDRESSES, $this->ipv6Addresses, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->ipv6Prefixes,
            2 => $this->ipv6Addresses,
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
            $this->ipv6Prefixes,
            $this->ipv6Addresses
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
