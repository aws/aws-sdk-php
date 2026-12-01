<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class UnassignIpv6AddressesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#UnassignIpv6AddressesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_UNASSIGNED_IPV6_ADDRESSES;
    private static Schema $SCHEMA_UNASSIGNED_IPV6_PREFIXES;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param list<string>|null $unassignedIpv6Addresses
     * @param list<string>|null $unassignedIpv6Prefixes
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?array $unassignedIpv6Addresses = null,
        public readonly ?array $unassignedIpv6Prefixes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::unassignIpv6AddressesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_UNASSIGNED_IPV6_ADDRESSES = $m[1];
        self::$SCHEMA_UNASSIGNED_IPV6_PREFIXES = $m[2];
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
        if (isset($this->unassignedIpv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_UNASSIGNED_IPV6_ADDRESSES, $this->unassignedIpv6Addresses, 1);
        }
        if (isset($this->unassignedIpv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_UNASSIGNED_IPV6_PREFIXES, $this->unassignedIpv6Prefixes, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->unassignedIpv6Addresses,
            2 => $this->unassignedIpv6Prefixes,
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
            $this->unassignedIpv6Addresses,
            $this->unassignedIpv6Prefixes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
