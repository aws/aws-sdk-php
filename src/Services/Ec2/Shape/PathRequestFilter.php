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
 * Describes a set of filters for a path analysis. Use path filters to scope the analysis when there can be multiple
 * resulting paths.
 */
final class PathRequestFilter implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PathRequestFilter';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_ADDRESS;
    private static Schema $SCHEMA_SOURCE_PORT_RANGE;
    private static Schema $SCHEMA_DESTINATION_ADDRESS;
    private static Schema $SCHEMA_DESTINATION_PORT_RANGE;

    /**
     * @param ?string $sourceAddress The source IPv4 address.
     * @param ?RequestFilterPortRange $sourcePortRange The source port range.
     * @param ?string $destinationAddress The destination IPv4 address.
     * @param ?RequestFilterPortRange $destinationPortRange The destination port range.
     */
    public function __construct(
        public readonly ?string $sourceAddress = null,
        public readonly ?RequestFilterPortRange $sourcePortRange = null,
        public readonly ?string $destinationAddress = null,
        public readonly ?RequestFilterPortRange $destinationPortRange = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::pathRequestFilter();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_ADDRESS = $m[0];
        self::$SCHEMA_SOURCE_PORT_RANGE = $m[1];
        self::$SCHEMA_DESTINATION_ADDRESS = $m[2];
        self::$SCHEMA_DESTINATION_PORT_RANGE = $m[3];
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
        if (isset($this->sourceAddress)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ADDRESS, $this->sourceAddress, 0);
        }
        if (isset($this->sourcePortRange)) {
            $serializer->serializeStruct(self::$SCHEMA_SOURCE_PORT_RANGE, $this->sourcePortRange, 1);
        }
        if (isset($this->destinationAddress)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_ADDRESS, $this->destinationAddress, 2);
        }
        if (isset($this->destinationPortRange)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_PORT_RANGE, $this->destinationPortRange, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceAddress,
            1 => $this->sourcePortRange,
            2 => $this->destinationAddress,
            3 => $this->destinationPortRange,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceAddress,
            $this->sourcePortRange,
            $this->destinationAddress,
            $this->destinationPortRange
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
