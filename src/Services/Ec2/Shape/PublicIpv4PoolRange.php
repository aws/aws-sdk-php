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
 * Describes an address range of an IPv4 address pool.
 */
final class PublicIpv4PoolRange implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PublicIpv4PoolRange';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FIRST_ADDRESS;
    private static Schema $SCHEMA_LAST_ADDRESS;
    private static Schema $SCHEMA_ADDRESS_COUNT;
    private static Schema $SCHEMA_AVAILABLE_ADDRESS_COUNT;

    /**
     * @param ?string $firstAddress The first IP address in the range.
     * @param ?string $lastAddress The last IP address in the range.
     * @param ?int $addressCount The number of addresses in the range.
     * @param ?int $availableAddressCount The number of available addresses in the range.
     */
    public function __construct(
        public readonly ?string $firstAddress = null,
        public readonly ?string $lastAddress = null,
        public readonly ?int $addressCount = null,
        public readonly ?int $availableAddressCount = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publicIpv4PoolRange();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FIRST_ADDRESS = $m[0];
        self::$SCHEMA_LAST_ADDRESS = $m[1];
        self::$SCHEMA_ADDRESS_COUNT = $m[2];
        self::$SCHEMA_AVAILABLE_ADDRESS_COUNT = $m[3];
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
        if (isset($this->firstAddress)) {
            $serializer->serializeString(self::$SCHEMA_FIRST_ADDRESS, $this->firstAddress, 0);
        }
        if (isset($this->lastAddress)) {
            $serializer->serializeString(self::$SCHEMA_LAST_ADDRESS, $this->lastAddress, 1);
        }
        if (isset($this->addressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_ADDRESS_COUNT, $this->addressCount, 2);
        }
        if (isset($this->availableAddressCount)) {
            $serializer->serializeInteger(self::$SCHEMA_AVAILABLE_ADDRESS_COUNT, $this->availableAddressCount, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->firstAddress,
            1 => $this->lastAddress,
            2 => $this->addressCount,
            3 => $this->availableAddressCount,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->firstAddress,
            $this->lastAddress,
            $this->addressCount,
            $this->availableAddressCount
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
