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
final class GetIpamDiscoveredPublicAddressesResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#GetIpamDiscoveredPublicAddressesResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IPAM_DISCOVERED_PUBLIC_ADDRESSES;
    private static Schema $SCHEMA_OLDEST_SAMPLE_TIME;
    private static Schema $SCHEMA_NEXT_TOKEN;

    /**
     * @param list<\Aws\Services\Ec2\Shape\IpamDiscoveredPublicAddress>|null $ipamDiscoveredPublicAddresses
     * @param ?float $oldestSampleTime The oldest successful resource discovery time.
     * @param ?string $nextToken The token to use to retrieve the next page of results. This value is null when there are no
     *        more results to return.
     */
    public function __construct(
        public readonly ?array $ipamDiscoveredPublicAddresses = null,
        public readonly ?float $oldestSampleTime = null,
        public readonly ?string $nextToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getIpamDiscoveredPublicAddressesResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IPAM_DISCOVERED_PUBLIC_ADDRESSES = $m[0];
        self::$SCHEMA_OLDEST_SAMPLE_TIME = $m[1];
        self::$SCHEMA_NEXT_TOKEN = $m[2];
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
        if (isset($this->ipamDiscoveredPublicAddresses)) {
            $serializer->serializeList(self::$SCHEMA_IPAM_DISCOVERED_PUBLIC_ADDRESSES, $this->ipamDiscoveredPublicAddresses, 0);
        }
        if (isset($this->oldestSampleTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_OLDEST_SAMPLE_TIME, $this->oldestSampleTime, 1);
        }
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ipamDiscoveredPublicAddresses,
            1 => $this->oldestSampleTime,
            2 => $this->nextToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ipamDiscoveredPublicAddresses,
            $this->oldestSampleTime,
            $this->nextToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
