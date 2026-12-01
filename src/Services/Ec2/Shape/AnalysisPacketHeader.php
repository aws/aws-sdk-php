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
 * Describes a header. Reflects any changes made by a component as traffic passes through. The fields of an inbound
 * header are null except for the first component of a path.
 */
final class AnalysisPacketHeader implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AnalysisPacketHeader';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION_ADDRESSES;
    private static Schema $SCHEMA_DESTINATION_PORT_RANGES;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_SOURCE_ADDRESSES;
    private static Schema $SCHEMA_SOURCE_PORT_RANGES;

    /**
     * @param list<string>|null $destinationAddresses
     * @param list<\Aws\Services\Ec2\Shape\PortRange>|null $destinationPortRanges
     * @param ?string $protocol The protocol.
     * @param list<string>|null $sourceAddresses
     * @param list<\Aws\Services\Ec2\Shape\PortRange>|null $sourcePortRanges
     */
    public function __construct(
        public readonly ?array $destinationAddresses = null,
        public readonly ?array $destinationPortRanges = null,
        public readonly ?string $protocol = null,
        public readonly ?array $sourceAddresses = null,
        public readonly ?array $sourcePortRanges = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::analysisPacketHeader();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION_ADDRESSES = $m[0];
        self::$SCHEMA_DESTINATION_PORT_RANGES = $m[1];
        self::$SCHEMA_PROTOCOL = $m[2];
        self::$SCHEMA_SOURCE_ADDRESSES = $m[3];
        self::$SCHEMA_SOURCE_PORT_RANGES = $m[4];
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
        if (isset($this->destinationAddresses)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATION_ADDRESSES, $this->destinationAddresses, 0);
        }
        if (isset($this->destinationPortRanges)) {
            $serializer->serializeList(self::$SCHEMA_DESTINATION_PORT_RANGES, $this->destinationPortRanges, 1);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 2);
        }
        if (isset($this->sourceAddresses)) {
            $serializer->serializeList(self::$SCHEMA_SOURCE_ADDRESSES, $this->sourceAddresses, 3);
        }
        if (isset($this->sourcePortRanges)) {
            $serializer->serializeList(self::$SCHEMA_SOURCE_PORT_RANGES, $this->sourcePortRanges, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destinationAddresses,
            1 => $this->destinationPortRanges,
            2 => $this->protocol,
            3 => $this->sourceAddresses,
            4 => $this->sourcePortRanges,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destinationAddresses,
            $this->destinationPortRanges,
            $this->protocol,
            $this->sourceAddresses,
            $this->sourcePortRanges
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
