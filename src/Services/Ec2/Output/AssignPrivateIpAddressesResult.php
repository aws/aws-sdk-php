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
final class AssignPrivateIpAddressesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssignPrivateIpAddressesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_ASSIGNED_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_ASSIGNED_IPV4_PREFIXES;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param list<\Aws\Services\Ec2\Shape\AssignedPrivateIpAddress>|null $assignedPrivateIpAddresses
     * @param list<\Aws\Services\Ec2\Shape\Ipv4PrefixSpecification>|null $assignedIpv4Prefixes
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?array $assignedPrivateIpAddresses = null,
        public readonly ?array $assignedIpv4Prefixes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::assignPrivateIpAddressesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_ASSIGNED_PRIVATE_IP_ADDRESSES = $m[1];
        self::$SCHEMA_ASSIGNED_IPV4_PREFIXES = $m[2];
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
        if (isset($this->assignedPrivateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_ASSIGNED_PRIVATE_IP_ADDRESSES, $this->assignedPrivateIpAddresses, 1);
        }
        if (isset($this->assignedIpv4Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_ASSIGNED_IPV4_PREFIXES, $this->assignedIpv4Prefixes, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->assignedPrivateIpAddresses,
            2 => $this->assignedIpv4Prefixes,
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
            $this->assignedPrivateIpAddresses,
            $this->assignedIpv4Prefixes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
