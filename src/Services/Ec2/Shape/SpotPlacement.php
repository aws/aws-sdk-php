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
 * Describes Spot Instance placement.
 */
final class SpotPlacement implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SpotPlacement';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?Tenancy $tenancy;

    /**
     * @param ?string $availabilityZone The Availability Zone. For example, us-east-2a. [Spot Fleet only] To specify
     *        multiple Availability Zones, separate them using commas; for example, &quot;us-east-2a, us-east-2b&quot;.
     * Either
     *        AvailabilityZone or AvailabilityZoneId must be specified in the request, but not both.
     * @param ?string $groupName The name of the placement group.
     * @param ?Tenancy $tenancy The tenancy of the instance (if the instance is running in a VPC). An instance with a
     *        tenancy of dedicated runs on single-tenant hardware. The host tenancy is not supported for Spot Instances.
     * @param ?string $availabilityZoneId The ID of the Availability Zone. For example, use2-az1. [Spot Fleet only] To
     *        specify multiple Availability Zones, separate them using commas; for example, &quot;use2-az1, use2-bz1&quot;.
     * Either
     *        AvailabilityZone or AvailabilityZoneId must be specified in the request, but not both.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?string $groupName = null,
        Tenancy|string|null $tenancy = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->tenancy = $tenancy === null || $tenancy instanceof Tenancy ? $tenancy : Tenancy::fromValue($tenancy);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::spotPlacement();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_GROUP_NAME = $m[1];
        self::$SCHEMA_TENANCY = $m[2];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[3];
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
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 1);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 2);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->groupName,
            2 => $this->tenancy,
            3 => $this->availabilityZoneId,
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
            $this->groupName,
            $this->tenancy,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
