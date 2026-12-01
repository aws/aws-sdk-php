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

/**
 * Contains the parameters for AssignPrivateIpAddresses.
 */
final class AssignPrivateIpAddressesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AssignPrivateIpAddressesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NETWORK_INTERFACE_ID;
    private static Schema $SCHEMA_IPV4_PREFIXES;
    private static Schema $SCHEMA_IPV4_PREFIX_COUNT;
    private static Schema $SCHEMA_PRIVATE_IP_ADDRESSES;
    private static Schema $SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT;
    private static Schema $SCHEMA_ALLOW_REASSIGNMENT;

    /**
     * @param ?string $networkInterfaceId The ID of the network interface.
     * @param list<string>|null $ipv4Prefixes
     * @param ?int $ipv4PrefixCount The number of IPv4 prefixes that Amazon Web Services automatically assigns to the
     *        network interface. You can't use this option if you use the Ipv4 Prefixes option.
     * @param list<string>|null $privateIpAddresses
     * @param ?int $secondaryPrivateIpAddressCount The number of secondary IP addresses to assign to the network interface.
     *        You can't specify this parameter when also specifying private IP addresses.
     * @param ?bool $allowReassignment Indicates whether to allow an IP address that is already assigned to another network
     *        interface or instance to be reassigned to the specified network interface.
     */
    public function __construct(
        public readonly ?string $networkInterfaceId = null,
        public readonly ?array $ipv4Prefixes = null,
        public readonly ?int $ipv4PrefixCount = null,
        public readonly ?array $privateIpAddresses = null,
        public readonly ?int $secondaryPrivateIpAddressCount = null,
        public readonly ?bool $allowReassignment = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::assignPrivateIpAddressesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NETWORK_INTERFACE_ID = $m[0];
        self::$SCHEMA_IPV4_PREFIXES = $m[1];
        self::$SCHEMA_IPV4_PREFIX_COUNT = $m[2];
        self::$SCHEMA_PRIVATE_IP_ADDRESSES = $m[3];
        self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT = $m[4];
        self::$SCHEMA_ALLOW_REASSIGNMENT = $m[5];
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
        if (isset($this->ipv4Prefixes)) {
            $serializer->serializeList(self::$SCHEMA_IPV4_PREFIXES, $this->ipv4Prefixes, 1);
        }
        if (isset($this->ipv4PrefixCount)) {
            $serializer->serializeInteger(self::$SCHEMA_IPV4_PREFIX_COUNT, $this->ipv4PrefixCount, 2);
        }
        if (isset($this->privateIpAddresses)) {
            $serializer->serializeList(self::$SCHEMA_PRIVATE_IP_ADDRESSES, $this->privateIpAddresses, 3);
        }
        if (isset($this->secondaryPrivateIpAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_SECONDARY_PRIVATE_IP_ADDRESS_COUNT, $this->secondaryPrivateIpAddressCount, 4);
        }
        if (isset($this->allowReassignment)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALLOW_REASSIGNMENT, $this->allowReassignment, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->networkInterfaceId,
            1 => $this->ipv4Prefixes,
            2 => $this->ipv4PrefixCount,
            3 => $this->privateIpAddresses,
            4 => $this->secondaryPrivateIpAddressCount,
            5 => $this->allowReassignment,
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
            $this->ipv4Prefixes,
            $this->ipv4PrefixCount,
            $this->privateIpAddresses,
            $this->secondaryPrivateIpAddressCount,
            $this->allowReassignment
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
