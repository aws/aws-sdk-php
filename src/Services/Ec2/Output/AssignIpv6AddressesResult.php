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
final class AssignIpv6AddressesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssignIpv6AddressesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ASSIGNED_IPV6_ADDRESSES;
    private static Schema $SCHEMA_ASSIGNED_IPV6_PREFIXES;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;

    /**
     * @param list<string>|null $assignedIpv6Addresses
     * @param list<string>|null $assignedIpv6Prefixes
     * @param ?string $networkInterfaceId The ID of the network interface.
     */
    public function __construct(
        public readonly ?array $assignedIpv6Addresses = null,
        public readonly ?array $assignedIpv6Prefixes = null,
        public readonly ?string $networkInterfaceId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::assignIpv6AddressesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ASSIGNED_IPV6_ADDRESSES = $m[0];
        self::$SCHEMA_ASSIGNED_IPV6_PREFIXES = $m[1];
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[2];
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
        if (isset($this->assignedIpv6Addresses)) {
            $serializer->serializeList(self::$SCHEMA_ASSIGNED_IPV6_ADDRESSES, $this->assignedIpv6Addresses, 0);
        }
        if (isset($this->assignedIpv6Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_ASSIGNED_IPV6_PREFIXES, $this->assignedIpv6Prefixes, 1);
        }
        if (isset($this->networkInterfaceId)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_INTERFACE_ID, $this->networkInterfaceId, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->assignedIpv6Addresses,
            1 => $this->assignedIpv6Prefixes,
            2 => $this->networkInterfaceId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->assignedIpv6Addresses,
            $this->assignedIpv6Prefixes,
            $this->networkInterfaceId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
