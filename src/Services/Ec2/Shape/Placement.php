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
 * Describes the placement of an instance.
 */
final class Placement implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Placement';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AFFINITY;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_PARTITION_NUMBER;
    private static Schema $SCHEMA_HOST_ID;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_SPREAD_DOMAIN;
    private static Schema $SCHEMA_HOST_RESOURCE_GROUP_ARN;
    private static Schema $SCHEMA_GROUP_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;

    public readonly ?Tenancy $tenancy;

    /**
     * @param ?string $availabilityZoneId The ID of the Availability Zone of the instance. On input, you can specify
     *        AvailabilityZone or AvailabilityZoneId, but not both. If you specify neither one, Amazon EC2 automatically
     * selects an
     *        Availability Zone for you. This parameter is not supported for CreateFleet.
     * @param ?string $affinity The affinity setting for the instance on the Dedicated Host. This parameter is not supported
     *        for CreateFleet or ImportInstance.
     * @param ?string $groupName The name of the placement group that the instance is in. On input, you can specify GroupId
     *        or GroupName, but not both.
     * @param ?int $partitionNumber The number of the partition that the instance is in. Valid only if the placement group
     *        strategy is set to partition. This parameter is not supported for CreateFleet.
     * @param ?string $hostId The ID of the Dedicated Host on which the instance resides. This parameter is not supported
     *        for CreateFleet or ImportInstance.
     * @param ?Tenancy $tenancy The tenancy of the instance. An instance with a tenancy of dedicated runs on single-tenant
     *        hardware. This parameter is not supported for CreateFleet. The host tenancy is not supported for
     * ImportInstance or
     *        for T3 instances that are configured for the unlimited CPU credit option.
     * @param ?string $spreadDomain Reserved for future use.
     * @param ?string $hostResourceGroupArn The ARN of the host resource group in which to launch the instances. On input,
     *        if you specify this parameter, either omit the Tenancy parameter or set it to host. This parameter is not
     * supported
     *        for CreateFleet.
     * @param ?string $groupId The ID of the placement group that the instance is in. On input, you can specify GroupId or
     *        GroupName, but not both.
     * @param ?string $availabilityZone The Availability Zone of the instance. On input, you can specify AvailabilityZone or
     *        AvailabilityZoneId, but not both. If you specify neither one, Amazon EC2 automatically selects an Availability
     * Zone
     *        for you. This parameter is not supported for CreateFleet.
     */
    public function __construct(
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $affinity = null,
        public readonly ?string $groupName = null,
        public readonly ?int $partitionNumber = null,
        public readonly ?string $hostId = null,
        Tenancy|string|null $tenancy = null,
        public readonly ?string $spreadDomain = null,
        public readonly ?string $hostResourceGroupArn = null,
        public readonly ?string $groupId = null,
        public readonly ?string $availabilityZone = null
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
        $s = Schemas::placement();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[0];
        self::$SCHEMA_AFFINITY = $m[1];
        self::$SCHEMA_GROUP_NAME = $m[2];
        self::$SCHEMA_PARTITION_NUMBER = $m[3];
        self::$SCHEMA_HOST_ID = $m[4];
        self::$SCHEMA_TENANCY = $m[5];
        self::$SCHEMA_SPREAD_DOMAIN = $m[6];
        self::$SCHEMA_HOST_RESOURCE_GROUP_ARN = $m[7];
        self::$SCHEMA_GROUP_ID = $m[8];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[9];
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
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 0);
        }
        if (isset($this->affinity)) {
            $serializer->serializeString(self::$SCHEMA_AFFINITY, $this->affinity, 1);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 2);
        }
        if (isset($this->partitionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_PARTITION_NUMBER, $this->partitionNumber, 3);
        }
        if (isset($this->hostId)) {
            $serializer->serializeString(self::$SCHEMA_HOST_ID, $this->hostId, 4);
        }
        if (isset($this->tenancy)) {
            $serializer->serializeString(self::$SCHEMA_TENANCY, $this->tenancy->value, 5);
        }
        if (isset($this->spreadDomain)) {
            $serializer->serializeString(self::$SCHEMA_SPREAD_DOMAIN, $this->spreadDomain, 6);
        }
        if (isset($this->hostResourceGroupArn)) {
            $serializer->serializeString(self::$SCHEMA_HOST_RESOURCE_GROUP_ARN, $this->hostResourceGroupArn, 7);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 8);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 9);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZoneId,
            1 => $this->affinity,
            2 => $this->groupName,
            3 => $this->partitionNumber,
            4 => $this->hostId,
            5 => $this->tenancy,
            6 => $this->spreadDomain,
            7 => $this->hostResourceGroupArn,
            8 => $this->groupId,
            9 => $this->availabilityZone,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZoneId,
            $this->affinity,
            $this->groupName,
            $this->partitionNumber,
            $this->hostId,
            $this->tenancy,
            $this->spreadDomain,
            $this->hostResourceGroupArn,
            $this->groupId,
            $this->availabilityZone
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
