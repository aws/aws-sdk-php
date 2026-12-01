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
final class LaunchTemplatePlacementRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplatePlacementRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AFFINITY;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_HOST_ID;
    private static Schema $SCHEMA_TENANCY;
    private static Schema $SCHEMA_SPREAD_DOMAIN;
    private static Schema $SCHEMA_HOST_RESOURCE_GROUP_ARN;
    private static Schema $SCHEMA_PARTITION_NUMBER;
    private static Schema $SCHEMA_GROUP_ID;

    public readonly ?Tenancy $tenancy;

    /**
     * @param ?string $availabilityZone The Availability Zone for the instance. Either AvailabilityZone or
     *        AvailabilityZoneId can be specified, but not both
     * @param ?string $availabilityZoneId The ID of the Availability Zone for the instance. Either AvailabilityZone or
     *        AvailabilityZoneId can be specified, but not both
     * @param ?string $affinity The affinity setting for an instance on a Dedicated Host.
     * @param ?string $groupName The name of the placement group for the instance.
     * @param ?string $hostId The ID of the Dedicated Host for the instance.
     * @param ?Tenancy $tenancy The tenancy of the instance. An instance with a tenancy of dedicated runs on single-tenant
     *        hardware.
     * @param ?string $spreadDomain Reserved for future use.
     * @param ?string $hostResourceGroupArn The ARN of the host resource group in which to launch the instances. If you
     *        specify a host resource group ARN, omit the Tenancy parameter or set it to host.
     * @param ?int $partitionNumber The number of the partition the instance should launch in. Valid only if the placement
     *        group strategy is set to partition.
     * @param ?string $groupId The Group Id of a placement group. You must specify the Placement Group Group Id to launch an
     *        instance in a shared placement group.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $affinity = null,
        public readonly ?string $groupName = null,
        public readonly ?string $hostId = null,
        Tenancy|string|null $tenancy = null,
        public readonly ?string $spreadDomain = null,
        public readonly ?string $hostResourceGroupArn = null,
        public readonly ?int $partitionNumber = null,
        public readonly ?string $groupId = null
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
        $s = Schemas::launchTemplatePlacementRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_AFFINITY = $m[2];
        self::$SCHEMA_GROUP_NAME = $m[3];
        self::$SCHEMA_HOST_ID = $m[4];
        self::$SCHEMA_TENANCY = $m[5];
        self::$SCHEMA_SPREAD_DOMAIN = $m[6];
        self::$SCHEMA_HOST_RESOURCE_GROUP_ARN = $m[7];
        self::$SCHEMA_PARTITION_NUMBER = $m[8];
        self::$SCHEMA_GROUP_ID = $m[9];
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
        if (isset($this->affinity)) {
            $serializer->serializeString(self::$SCHEMA_AFFINITY, $this->affinity, 2);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 3);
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
        if (isset($this->partitionNumber)) {
            $serializer->serializeInteger(self::$SCHEMA_PARTITION_NUMBER, $this->partitionNumber, 8);
        }
        if (isset($this->groupId)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_ID, $this->groupId, 9);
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
            2 => $this->affinity,
            3 => $this->groupName,
            4 => $this->hostId,
            5 => $this->tenancy,
            6 => $this->spreadDomain,
            7 => $this->hostResourceGroupArn,
            8 => $this->partitionNumber,
            9 => $this->groupId,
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
            $this->affinity,
            $this->groupName,
            $this->hostId,
            $this->tenancy,
            $this->spreadDomain,
            $this->hostResourceGroupArn,
            $this->partitionNumber,
            $this->groupId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
