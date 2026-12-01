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
 * Describes an IPv4 address pool.
 */
final class PublicIpv4Pool implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PublicIpv4Pool';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_POOL_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_POOL_ADDRESS_RANGES;
    private static Schema $SCHEMA_TOTAL_ADDRESS_COUNT;
    private static Schema $SCHEMA_TOTAL_AVAILABLE_ADDRESS_COUNT;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $poolId The ID of the address pool.
     * @param ?string $description A description of the address pool.
     * @param list<\Aws\Services\Ec2\Shape\PublicIpv4PoolRange>|null $poolAddressRanges
     * @param ?int $totalAddressCount The total number of addresses.
     * @param ?int $totalAvailableAddressCount The total number of available addresses.
     * @param ?string $networkBorderGroup The name of the location from which the address pool is advertised. A network
     *        border group is a unique set of Availability Zones or Local Zones from where Amazon Web Services advertises
     * public IP
     *        addresses.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $poolId = null,
        public readonly ?string $description = null,
        public readonly ?array $poolAddressRanges = null,
        public readonly ?int $totalAddressCount = null,
        public readonly ?int $totalAvailableAddressCount = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publicIpv4Pool();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_POOL_ID = $m[0];
        self::$SCHEMA_DESCRIPTION = $m[1];
        self::$SCHEMA_POOL_ADDRESS_RANGES = $m[2];
        self::$SCHEMA_TOTAL_ADDRESS_COUNT = $m[3];
        self::$SCHEMA_TOTAL_AVAILABLE_ADDRESS_COUNT = $m[4];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[5];
        self::$SCHEMA_TAGS = $m[6];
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
        if (isset($this->poolId)) {
            $serializer->serializeString(self::$SCHEMA_POOL_ID, $this->poolId, 0);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 1);
        }
        if (isset($this->poolAddressRanges)) {
            $serializer->serializeList(self::$SCHEMA_POOL_ADDRESS_RANGES, $this->poolAddressRanges, 2);
        }
        if (isset($this->totalAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_ADDRESS_COUNT, $this->totalAddressCount, 3);
        }
        if (isset($this->totalAvailableAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_TOTAL_AVAILABLE_ADDRESS_COUNT, $this->totalAvailableAddressCount, 4);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 5);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->poolId,
            1 => $this->description,
            2 => $this->poolAddressRanges,
            3 => $this->totalAddressCount,
            4 => $this->totalAvailableAddressCount,
            5 => $this->networkBorderGroup,
            6 => $this->tags,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->poolId,
            $this->description,
            $this->poolAddressRanges,
            $this->totalAddressCount,
            $this->totalAvailableAddressCount,
            $this->networkBorderGroup,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
