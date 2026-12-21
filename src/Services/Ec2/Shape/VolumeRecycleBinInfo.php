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
 * Information about a volume that is currently in the Recycle Bin.
 */
final class VolumeRecycleBinInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeRecycleBinInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_VOLUME_TYPE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_SIZE;
    private static Schema $SCHEMA_IOPS;
    private static Schema $SCHEMA_THROUGHPUT;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_SOURCE_VOLUME_ID;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_RECYCLE_BIN_ENTER_TIME;
    private static Schema $SCHEMA_RECYCLE_BIN_EXIT_TIME;
    private static Schema $SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION;

    public readonly ?VolumeType $volumeType;
    public readonly ?VolumeState $state;

    /**
     * @param ?string $volumeId The ID of the volume.
     * @param ?VolumeType $volumeType The volume type.
     * @param ?VolumeState $state The state of the volume.
     * @param ?int $size The size of the volume, in GiB.
     * @param ?int $iops The number of I/O operations per second (IOPS) for the volume.
     * @param ?int $throughput The throughput that the volume supports, in MiB/s.
     * @param ?string $outpostArn The ARN of the Outpost on which the volume is stored. For more information, see Amazon EBS
     *        volumes on Outposts in the Amazon EBS User Guide.
     * @param ?string $availabilityZone The Availability Zone for the volume.
     * @param ?string $availabilityZoneId The ID of the Availability Zone for the volume.
     * @param ?string $sourceVolumeId The ID of the source volume.
     * @param ?string $snapshotId The snapshot from which the volume was created, if applicable.
     * @param ?OperatorResponse $operator The service provider that manages the volume.
     * @param ?float $createTime The time stamp when volume creation was initiated.
     * @param ?float $recycleBinEnterTime The date and time when the volume entered the Recycle Bin.
     * @param ?float $recycleBinExitTime The date and time when the volume is to be permanently deleted from the Recycle
     *        Bin.
     * @param ?MultiAvailabilityZoneVolumeConfiguration $multiAvailabilityZoneConfiguration The Multi-Availability Zone
     *        configuration of the volume when it was sent to the Recycle Bin. Returned only for Multi-Availability Zone
     * volumes.
     */
    public function __construct(
        public readonly ?string $volumeId = null,
        VolumeType|string|null $volumeType = null,
        VolumeState|string|null $state = null,
        public readonly ?int $size = null,
        public readonly ?int $iops = null,
        public readonly ?int $throughput = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $sourceVolumeId = null,
        public readonly ?string $snapshotId = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?float $createTime = null,
        public readonly ?float $recycleBinEnterTime = null,
        public readonly ?float $recycleBinExitTime = null,
        public readonly ?MultiAvailabilityZoneVolumeConfiguration $multiAvailabilityZoneConfiguration = null
    ) {
        $this->volumeType = $volumeType === null || $volumeType instanceof VolumeType ? $volumeType : VolumeType::fromValue($volumeType);
        $this->state = $state === null || $state instanceof VolumeState ? $state : VolumeState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeRecycleBinInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_ID = $m[0];
        self::$SCHEMA_VOLUME_TYPE = $m[1];
        self::$SCHEMA_STATE = $m[2];
        self::$SCHEMA_SIZE = $m[3];
        self::$SCHEMA_IOPS = $m[4];
        self::$SCHEMA_THROUGHPUT = $m[5];
        self::$SCHEMA_OUTPOST_ARN = $m[6];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[7];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[8];
        self::$SCHEMA_SOURCE_VOLUME_ID = $m[9];
        self::$SCHEMA_SNAPSHOT_ID = $m[10];
        self::$SCHEMA_OPERATOR = $m[11];
        self::$SCHEMA_CREATE_TIME = $m[12];
        self::$SCHEMA_RECYCLE_BIN_ENTER_TIME = $m[13];
        self::$SCHEMA_RECYCLE_BIN_EXIT_TIME = $m[14];
        self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION = $m[15];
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
        if (isset($this->volumeType)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_TYPE, $this->volumeType->value, 1);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 2);
        }
        if (isset($this->size)) {
            $serializer->serializeInteger(self::$SCHEMA_SIZE, $this->size, 3);
        }
        if (isset($this->iops)) {
            $serializer->serializeInteger(self::$SCHEMA_IOPS, $this->iops, 4);
        }
        if (isset($this->throughput)) {
            $serializer->serializeInteger(self::$SCHEMA_THROUGHPUT, $this->throughput, 5);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 6);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 7);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 8);
        }
        if (isset($this->sourceVolumeId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_VOLUME_ID, $this->sourceVolumeId, 9);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 10);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 11);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 12);
        }
        if (isset($this->recycleBinEnterTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RECYCLE_BIN_ENTER_TIME, $this->recycleBinEnterTime, 13);
        }
        if (isset($this->recycleBinExitTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RECYCLE_BIN_EXIT_TIME, $this->recycleBinExitTime, 14);
        }
        if (isset($this->multiAvailabilityZoneConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION, $this->multiAvailabilityZoneConfiguration, 15);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->volumeId,
            1 => $this->volumeType,
            2 => $this->state,
            3 => $this->size,
            4 => $this->iops,
            5 => $this->throughput,
            6 => $this->outpostArn,
            7 => $this->availabilityZone,
            8 => $this->availabilityZoneId,
            9 => $this->sourceVolumeId,
            10 => $this->snapshotId,
            11 => $this->operator,
            12 => $this->createTime,
            13 => $this->recycleBinEnterTime,
            14 => $this->recycleBinExitTime,
            15 => $this->multiAvailabilityZoneConfiguration,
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
            $this->volumeType,
            $this->state,
            $this->size,
            $this->iops,
            $this->throughput,
            $this->outpostArn,
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->sourceVolumeId,
            $this->snapshotId,
            $this->operator,
            $this->createTime,
            $this->recycleBinEnterTime,
            $this->recycleBinExitTime,
            $this->multiAvailabilityZoneConfiguration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
