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
 * Describes a packet header statement.
 */
final class PacketHeaderStatementRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PacketHeaderStatementRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_ADDRESSES;
    private static Schema $SCHEMA_DESTINATION_ADDRESSES;
    private static Schema $SCHEMA_SOURCE_PORTS;
    private static Schema $SCHEMA_DESTINATION_PORTS;
    private static Schema $SCHEMA_SOURCE_PREFIX_LISTS;
    private static Schema $SCHEMA_DESTINATION_PREFIX_LISTS;
    private static Schema $SCHEMA_PROTOCOLS;

    /**
     * @param list<string>|null $sourceAddresses
     * @param list<string>|null $destinationAddresses
     * @param list<string>|null $sourcePorts
     * @param list<string>|null $destinationPorts
     * @param list<string>|null $sourcePrefixLists
     * @param list<string>|null $destinationPrefixLists
     * @param list<\Aws\Services\Ec2\Shape\Protocol>|null $protocols
     */
    public function __construct(
        public readonly ?array $sourceAddresses = null,
        public readonly ?array $destinationAddresses = null,
        public readonly ?array $sourcePorts = null,
        public readonly ?array $destinationPorts = null,
        public readonly ?array $sourcePrefixLists = null,
        public readonly ?array $destinationPrefixLists = null,
        public readonly ?array $protocols = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::packetHeaderStatementRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_ADDRESSES = $m[0];
        self::$SCHEMA_DESTINATION_ADDRESSES = $m[1];
        self::$SCHEMA_SOURCE_PORTS = $m[2];
        self::$SCHEMA_DESTINATION_PORTS = $m[3];
        self::$SCHEMA_SOURCE_PREFIX_LISTS = $m[4];
        self::$SCHEMA_DESTINATION_PREFIX_LISTS = $m[5];
        self::$SCHEMA_PROTOCOLS = $m[6];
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
        if (isset($this->sourceAddresses)) {
            $serializer->serializeList(self::$SCHEMA_SOURCE_ADDRESSES, $this->sourceAddresses, 0);
        }
        if (isset($this->destinationAddresses)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATION_ADDRESSES, $this->destinationAddresses, 1);
        }
        if (isset($this->sourcePorts)) {
            $serializer->serializeList(self::$SCHEMA_SOURCE_PORTS, $this->sourcePorts, 2);
        }
        if (isset($this->destinationPorts)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATION_PORTS, $this->destinationPorts, 3);
        }
        if (isset($this->sourcePrefixLists)) {
            $serializer->serializeList(self::$SCHEMA_SOURCE_PREFIX_LISTS, $this->sourcePrefixLists, 4);
        }
        if (isset($this->destinationPrefixLists)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATION_PREFIX_LISTS, $this->destinationPrefixLists, 5);
        }
        if (isset($this->protocols)) {
            $serializer->serializeList(self::$SCHEMA_PROTOCOLS, $this->protocols, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceAddresses,
            1 => $this->destinationAddresses,
            2 => $this->sourcePorts,
            3 => $this->destinationPorts,
            4 => $this->sourcePrefixLists,
            5 => $this->destinationPrefixLists,
            6 => $this->protocols,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceAddresses,
            $this->destinationAddresses,
            $this->sourcePorts,
            $this->destinationPorts,
            $this->sourcePrefixLists,
            $this->destinationPrefixLists,
            $this->protocols
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
