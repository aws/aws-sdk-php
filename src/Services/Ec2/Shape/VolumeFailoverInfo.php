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
 * Describes a single volume that was failed over, including its active and standby Availability Zones before and after
 * the failover.
 */
final class VolumeFailoverInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeFailoverInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_SOURCE_STANDBY_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_TARGET_ACTIVE_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_TARGET_ACTIVE_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_TARGET_STANDBY_AVAILABILITY_ZONES;

    /**
     * @param ?string $volumeId The ID of the volume.
     * @param ?string $sourceActiveAvailabilityZone The name of the Availability Zone that was active before the failover.
     * @param ?string $sourceActiveAvailabilityZoneId The ID of the Availability Zone that was active before the failover.
     * @param list<\Aws\Services\Ec2\Shape\FailoverAvailabilityZone>|null $sourceStandbyAvailabilityZones
     * @param ?string $targetActiveAvailabilityZone The name of the Availability Zone that will become active after the
     *        failover.
     * @param ?string $targetActiveAvailabilityZoneId The ID of the Availability Zone that will become active after the
     *        failover.
     * @param list<\Aws\Services\Ec2\Shape\FailoverAvailabilityZone>|null $targetStandbyAvailabilityZones
     */
    public function __construct(
        public readonly ?string $volumeId = null,
        public readonly ?string $sourceActiveAvailabilityZone = null,
        public readonly ?string $sourceActiveAvailabilityZoneId = null,
        public readonly ?array $sourceStandbyAvailabilityZones = null,
        public readonly ?string $targetActiveAvailabilityZone = null,
        public readonly ?string $targetActiveAvailabilityZoneId = null,
        public readonly ?array $targetStandbyAvailabilityZones = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeFailoverInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_ID = $m[0];
        self::$SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE = $m[1];
        self::$SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE_ID = $m[2];
        self::$SCHEMA_SOURCE_STANDBY_AVAILABILITY_ZONES = $m[3];
        self::$SCHEMA_TARGET_ACTIVE_AVAILABILITY_ZONE = $m[4];
        self::$SCHEMA_TARGET_ACTIVE_AVAILABILITY_ZONE_ID = $m[5];
        self::$SCHEMA_TARGET_STANDBY_AVAILABILITY_ZONES = $m[6];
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
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 0);
        }
        if (isset($this->sourceActiveAvailabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE, $this->sourceActiveAvailabilityZone, 1);
        }
        if (isset($this->sourceActiveAvailabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ACTIVE_AVAILABILITY_ZONE_ID, $this->sourceActiveAvailabilityZoneId, 2);
        }
        if (isset($this->sourceStandbyAvailabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_SOURCE_STANDBY_AVAILABILITY_ZONES, $this->sourceStandbyAvailabilityZones, 3);
        }
        if (isset($this->targetActiveAvailabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ACTIVE_AVAILABILITY_ZONE, $this->targetActiveAvailabilityZone, 4);
        }
        if (isset($this->targetActiveAvailabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ACTIVE_AVAILABILITY_ZONE_ID, $this->targetActiveAvailabilityZoneId, 5);
        }
        if (isset($this->targetStandbyAvailabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_TARGET_STANDBY_AVAILABILITY_ZONES, $this->targetStandbyAvailabilityZones, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->volumeId,
            1 => $this->sourceActiveAvailabilityZone,
            2 => $this->sourceActiveAvailabilityZoneId,
            3 => $this->sourceStandbyAvailabilityZones,
            4 => $this->targetActiveAvailabilityZone,
            5 => $this->targetActiveAvailabilityZoneId,
            6 => $this->targetStandbyAvailabilityZones,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->volumeId,
            $this->sourceActiveAvailabilityZone,
            $this->sourceActiveAvailabilityZoneId,
            $this->sourceStandbyAvailabilityZones,
            $this->targetActiveAvailabilityZone,
            $this->targetActiveAvailabilityZoneId,
            $this->targetStandbyAvailabilityZones
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
