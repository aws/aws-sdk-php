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
 * Describes the properties of the Dedicated Host.
 */
final class Host implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Host';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AUTO_PLACEMENT;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABLE_CAPACITY;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_HOST_ID;
    private static Schema $SCHEMA_HOST_PROPERTIES;
    private static Schema $SCHEMA_HOST_RESERVATION_ID;
    private static Schema $SCHEMA_INSTANCES;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_ALLOCATION_TIME;
    private static Schema $SCHEMA_RELEASE_TIME;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_HOST_RECOVERY;
    private static Schema $SCHEMA_ALLOWS_MULTIPLE_INSTANCE_TYPES;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_MEMBER_OF_SERVICE_LINKED_RESOURCE_GROUP;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_HOST_MAINTENANCE;
    private static Schema $SCHEMA_ASSET_ID;
    private static Schema $SCHEMA_CPU_OPTIONS;

    public readonly ?AutoPlacement $autoPlacement;
    public readonly ?AllocationState $state;
    public readonly ?HostRecovery $hostRecovery;
    public readonly ?AllowsMultipleInstanceTypes $allowsMultipleInstanceTypes;
    public readonly ?HostMaintenance $hostMaintenance;

    /**
     * @param ?AutoPlacement $autoPlacement Whether auto-placement is on or off.
     * @param ?string $availabilityZone The Availability Zone of the Dedicated Host.
     * @param ?AvailableCapacity $availableCapacity Information about the instances running on the Dedicated Host.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensuring Idempotency.
     * @param ?string $hostId The ID of the Dedicated Host.
     * @param ?HostProperties $hostProperties The hardware specifications of the Dedicated Host.
     * @param ?string $hostReservationId The reservation ID of the Dedicated Host. This returns a null response if the
     *        Dedicated Host doesn't have an associated reservation.
     * @param list<\Aws\Services\Ec2\Shape\HostInstance>|null $instances
     * @param ?AllocationState $state The Dedicated Host's state.
     * @param ?float $allocationTime The time that the Dedicated Host was allocated.
     * @param ?float $releaseTime The time that the Dedicated Host was released.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?HostRecovery $hostRecovery Indicates whether host recovery is enabled or disabled for the Dedicated Host.
     * @param ?AllowsMultipleInstanceTypes $allowsMultipleInstanceTypes Indicates whether the Dedicated Host supports
     *        multiple instance types of the same instance family. If the value is on, the Dedicated Host supports multiple
     *        instance types in the instance family. If the value is off, the Dedicated Host supports a single instance type
     * only.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the Dedicated Host.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which the Dedicated Host is allocated.
     * @param ?bool $memberOfServiceLinkedResourceGroup Indicates whether the Dedicated Host is in a host resource group. If
     *        memberOfServiceLinkedResourceGroup is true, the host is in a host resource group; otherwise, it is not.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Amazon Web Services Outpost on which the Dedicated
     *        Host is allocated.
     * @param ?HostMaintenance $hostMaintenance Indicates whether host maintenance is enabled or disabled for the Dedicated
     *        Host.
     * @param ?string $assetId The ID of the Outpost hardware asset on which the Dedicated Host is allocated.
     * @param ?HostCpuOptions $cpuOptions The CPU options for the Dedicated Host, including AMD Secure Encrypted
     *        Virtualization-Secure Nested Paging (AMD SEV-SNP) settings.
     */
    public function __construct(
        AutoPlacement|string|null $autoPlacement = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?AvailableCapacity $availableCapacity = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $hostId = null,
        public readonly ?HostProperties $hostProperties = null,
        public readonly ?string $hostReservationId = null,
        public readonly ?array $instances = null,
        AllocationState|string|null $state = null,
        public readonly ?float $allocationTime = null,
        public readonly ?float $releaseTime = null,
        public readonly ?array $tags = null,
        HostRecovery|string|null $hostRecovery = null,
        AllowsMultipleInstanceTypes|string|null $allowsMultipleInstanceTypes = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?bool $memberOfServiceLinkedResourceGroup = null,
        public readonly ?string $outpostArn = null,
        HostMaintenance|string|null $hostMaintenance = null,
        public readonly ?string $assetId = null,
        public readonly ?HostCpuOptions $cpuOptions = null
    ) {
        $this->autoPlacement = $autoPlacement === null || $autoPlacement instanceof AutoPlacement ? $autoPlacement : AutoPlacement::fromValue($autoPlacement);
        $this->state = $state === null || $state instanceof AllocationState ? $state : AllocationState::fromValue($state);
        $this->hostRecovery = $hostRecovery === null || $hostRecovery instanceof HostRecovery ? $hostRecovery : HostRecovery::fromValue($hostRecovery);
        $this->allowsMultipleInstanceTypes = $allowsMultipleInstanceTypes === null || $allowsMultipleInstanceTypes instanceof AllowsMultipleInstanceTypes ? $allowsMultipleInstanceTypes : AllowsMultipleInstanceTypes::fromValue($allowsMultipleInstanceTypes);
        $this->hostMaintenance = $hostMaintenance === null || $hostMaintenance instanceof HostMaintenance ? $hostMaintenance : HostMaintenance::fromValue($hostMaintenance);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::host();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AUTO_PLACEMENT = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[1];
        self::$SCHEMA_AVAILABLE_CAPACITY = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_HOST_ID = $m[4];
        self::$SCHEMA_HOST_PROPERTIES = $m[5];
        self::$SCHEMA_HOST_RESERVATION_ID = $m[6];
        self::$SCHEMA_INSTANCES = $m[7];
        self::$SCHEMA_STATE = $m[8];
        self::$SCHEMA_ALLOCATION_TIME = $m[9];
        self::$SCHEMA_RELEASE_TIME = $m[10];
        self::$SCHEMA_TAGS = $m[11];
        self::$SCHEMA_HOST_RECOVERY = $m[12];
        self::$SCHEMA_ALLOWS_MULTIPLE_INSTANCE_TYPES = $m[13];
        self::$SCHEMA_OWNER_ID = $m[14];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[15];
        self::$SCHEMA_MEMBER_OF_SERVICE_LINKED_RESOURCE_GROUP = $m[16];
        self::$SCHEMA_OUTPOST_ARN = $m[17];
        self::$SCHEMA_HOST_MAINTENANCE = $m[18];
        self::$SCHEMA_ASSET_ID = $m[19];
        self::$SCHEMA_CPU_OPTIONS = $m[20];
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
        if (isset($this->autoPlacement)) {
            $serializer->serializeString(self::$SCHEMA_AUTO_PLACEMENT, $this->autoPlacement->value, 0);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 1);
        }
        if (isset($this->availableCapacity)) {
            $serializer->serializeStruct(self::$SCHEMA_AVAILABLE_CAPACITY, $this->availableCapacity, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->hostId)) {
            $serializer->serializeString(self::$SCHEMA_HOST_ID, $this->hostId, 4);
        }
        if (isset($this->hostProperties)) {
            $serializer->serializeStruct(self::$SCHEMA_HOST_PROPERTIES, $this->hostProperties, 5);
        }
        if (isset($this->hostReservationId)) {
            $serializer->serializeString(self::$SCHEMA_HOST_RESERVATION_ID, $this->hostReservationId, 6);
        }
        if (isset($this->instances)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCES, $this->instances, 7);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 8);
        }
        if (isset($this->allocationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ALLOCATION_TIME, $this->allocationTime, 9);
        }
        if (isset($this->releaseTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RELEASE_TIME, $this->releaseTime, 10);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 11);
        }
        if (isset($this->hostRecovery)) {
            $serializer->serializeString(self::$SCHEMA_HOST_RECOVERY, $this->hostRecovery->value, 12);
        }
        if (isset($this->allowsMultipleInstanceTypes)) {
            $serializer->serializeString(self::$SCHEMA_ALLOWS_MULTIPLE_INSTANCE_TYPES, $this->allowsMultipleInstanceTypes->value, 13);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 14);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 15);
        }
        if (isset($this->memberOfServiceLinkedResourceGroup)) {
            $serializer->serializeBoolean(self::$SCHEMA_MEMBER_OF_SERVICE_LINKED_RESOURCE_GROUP, $this->memberOfServiceLinkedResourceGroup, 16);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 17);
        }
        if (isset($this->hostMaintenance)) {
            $serializer->serializeString(self::$SCHEMA_HOST_MAINTENANCE, $this->hostMaintenance->value, 18);
        }
        if (isset($this->assetId)) {
            $serializer->serializeString(self::$SCHEMA_ASSET_ID, $this->assetId, 19);
        }
        if (isset($this->cpuOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CPU_OPTIONS, $this->cpuOptions, 20);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->autoPlacement,
            1 => $this->availabilityZone,
            2 => $this->availableCapacity,
            3 => $this->clientToken,
            4 => $this->hostId,
            5 => $this->hostProperties,
            6 => $this->hostReservationId,
            7 => $this->instances,
            8 => $this->state,
            9 => $this->allocationTime,
            10 => $this->releaseTime,
            11 => $this->tags,
            12 => $this->hostRecovery,
            13 => $this->allowsMultipleInstanceTypes,
            14 => $this->ownerId,
            15 => $this->availabilityZoneId,
            16 => $this->memberOfServiceLinkedResourceGroup,
            17 => $this->outpostArn,
            18 => $this->hostMaintenance,
            19 => $this->assetId,
            20 => $this->cpuOptions,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->autoPlacement,
            $this->availabilityZone,
            $this->availableCapacity,
            $this->clientToken,
            $this->hostId,
            $this->hostProperties,
            $this->hostReservationId,
            $this->instances,
            $this->state,
            $this->allocationTime,
            $this->releaseTime,
            $this->tags,
            $this->hostRecovery,
            $this->allowsMultipleInstanceTypes,
            $this->ownerId,
            $this->availabilityZoneId,
            $this->memberOfServiceLinkedResourceGroup,
            $this->outpostArn,
            $this->hostMaintenance,
            $this->assetId,
            $this->cpuOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
