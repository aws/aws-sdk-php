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
 * For regional NAT gateways only: The configuration specifying which Elastic IP address (EIP) to use for handling
 * outbound NAT traffic from a specific Availability Zone. A regional NAT gateway is a single NAT Gateway that works
 * across multiple availability zones (AZs) in your VPC, providing redundancy, scalability and availability across all
 * the AZs in a Region. For more information, see Regional NAT gateways for automatic multi-AZ expansion in the Amazon
 * VPC User Guide.
 */
final class AvailabilityZoneAddress implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AvailabilityZoneAddress';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_ALLOCATION_IDS;

    /**
     * @param ?string $availabilityZone For regional NAT gateways only: The Availability Zone where this specific NAT
     *        gateway configuration will be active. Each AZ in a regional NAT gateway has its own configuration to handle
     * outbound
     *        NAT traffic from that AZ. A regional NAT gateway is a single NAT Gateway that works across multiple
     * availability
     *        zones (AZs) in your VPC, providing redundancy, scalability and availability across all the AZs in a Region.
     * @param ?string $availabilityZoneId For regional NAT gateways only: The ID of the Availability Zone where this
     *        specific NAT gateway configuration will be active. Each AZ in a regional NAT gateway has its own configuration
     * to
     *        handle outbound NAT traffic from that AZ. Use this instead of AvailabilityZone for consistent identification
     * of AZs
     *        across Amazon Web Services Regions. A regional NAT gateway is a single NAT Gateway that works across multiple
     *        availability zones (AZs) in your VPC, providing redundancy, scalability and availability across all the AZs in
     * a
     *        Region.
     * @param list<string>|null $allocationIds
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?array $allocationIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::availabilityZoneAddress();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_ALLOCATION_IDS = $m[2];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 0);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 1);
        }
        if (isset($this->allocationIds)) {
            $serializer->serializeList(self::$SCHEMA_ALLOCATION_IDS, $this->allocationIds, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->availabilityZoneId,
            2 => $this->allocationIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->allocationIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
