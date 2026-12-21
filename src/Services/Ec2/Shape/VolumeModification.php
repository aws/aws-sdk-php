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
 * Describes the modification status of an EBS volume.
 */
final class VolumeModification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VolumeModification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_MODIFICATION_STATE;
    private static Schema $SCHEMA_STATUS_MESSAGE;
    private static Schema $SCHEMA_TARGET_SIZE;
    private static Schema $SCHEMA_TARGET_IOPS;
    private static Schema $SCHEMA_TARGET_VOLUME_TYPE;
    private static Schema $SCHEMA_TARGET_THROUGHPUT;
    private static Schema $SCHEMA_TARGET_MULTI_ATTACH_ENABLED;
    private static Schema $SCHEMA_ORIGINAL_SIZE;
    private static Schema $SCHEMA_ORIGINAL_IOPS;
    private static Schema $SCHEMA_ORIGINAL_VOLUME_TYPE;
    private static Schema $SCHEMA_ORIGINAL_THROUGHPUT;
    private static Schema $SCHEMA_ORIGINAL_MULTI_ATTACH_ENABLED;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_END_TIME;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_ORIGINAL_MULTI_AVAILABILITY_ZONE_CONFIGURATION;
    private static Schema $SCHEMA_TARGET_MULTI_AVAILABILITY_ZONE_CONFIGURATION;
    private static Schema $SCHEMA_TARGET_TRIM_ON_ATTACH;
    private static Schema $SCHEMA_ORIGINAL_TRIM_ON_ATTACH;

    public readonly ?VolumeModificationState $modificationState;
    public readonly ?VolumeType $targetVolumeType;
    public readonly ?VolumeType $originalVolumeType;
    public readonly ?TrimOnAttach $targetTrimOnAttach;
    public readonly ?TrimOnAttach $originalTrimOnAttach;

    /**
     * @param ?string $volumeId The ID of the volume.
     * @param ?VolumeModificationState $modificationState The current modification state.
     * @param ?string $statusMessage A status message about the modification progress or failure.
     * @param ?int $targetSize The target size of the volume, in GiB.
     * @param ?int $targetIops The target IOPS rate of the volume.
     * @param ?VolumeType $targetVolumeType The target EBS volume type of the volume.
     * @param ?int $targetThroughput The target throughput of the volume, in MiB/s.
     * @param ?bool $targetMultiAttachEnabled The target setting for Amazon EBS Multi-Attach.
     * @param ?int $originalSize The original size of the volume, in GiB.
     * @param ?int $originalIops The original IOPS rate of the volume.
     * @param ?VolumeType $originalVolumeType The original EBS volume type of the volume.
     * @param ?int $originalThroughput The original throughput of the volume, in MiB/s.
     * @param ?bool $originalMultiAttachEnabled The original setting for Amazon EBS Multi-Attach.
     * @param ?int $progress The modification progress, from 0 to 100 percent complete.
     * @param ?float $startTime The modification start time.
     * @param ?float $endTime The modification completion or failure time.
     * @param ?OperatorResponse $operator The service provider that manages the resource.
     * @param ?MultiAvailabilityZoneVolumeConfiguration $originalMultiAvailabilityZoneConfiguration The Multi-Availability
     *        Zone configuration of the volume before the modification.
     * @param ?MultiAvailabilityZoneVolumeConfiguration $targetMultiAvailabilityZoneConfiguration The Multi-Availability
     *        Zone configuration that the volume is being modified to.
     * @param ?TrimOnAttach $targetTrimOnAttach The TrimOnAttach setting that the volume is being modified to.
     * @param ?TrimOnAttach $originalTrimOnAttach The TrimOnAttach setting of the volume before the modification.
     */
    public function __construct(
        public readonly ?string $volumeId = null,
        VolumeModificationState|string|null $modificationState = null,
        public readonly ?string $statusMessage = null,
        public readonly ?int $targetSize = null,
        public readonly ?int $targetIops = null,
        VolumeType|string|null $targetVolumeType = null,
        public readonly ?int $targetThroughput = null,
        public readonly ?bool $targetMultiAttachEnabled = null,
        public readonly ?int $originalSize = null,
        public readonly ?int $originalIops = null,
        VolumeType|string|null $originalVolumeType = null,
        public readonly ?int $originalThroughput = null,
        public readonly ?bool $originalMultiAttachEnabled = null,
        public readonly ?int $progress = null,
        public readonly ?float $startTime = null,
        public readonly ?float $endTime = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?MultiAvailabilityZoneVolumeConfiguration $originalMultiAvailabilityZoneConfiguration = null,
        public readonly ?MultiAvailabilityZoneVolumeConfiguration $targetMultiAvailabilityZoneConfiguration = null,
        TrimOnAttach|string|null $targetTrimOnAttach = null,
        TrimOnAttach|string|null $originalTrimOnAttach = null
    ) {
        $this->modificationState = $modificationState === null || $modificationState instanceof VolumeModificationState ? $modificationState : VolumeModificationState::fromValue($modificationState);
        $this->targetVolumeType = $targetVolumeType === null || $targetVolumeType instanceof VolumeType ? $targetVolumeType : VolumeType::fromValue($targetVolumeType);
        $this->originalVolumeType = $originalVolumeType === null || $originalVolumeType instanceof VolumeType ? $originalVolumeType : VolumeType::fromValue($originalVolumeType);
        $this->targetTrimOnAttach = $targetTrimOnAttach === null || $targetTrimOnAttach instanceof TrimOnAttach ? $targetTrimOnAttach : TrimOnAttach::fromValue($targetTrimOnAttach);
        $this->originalTrimOnAttach = $originalTrimOnAttach === null || $originalTrimOnAttach instanceof TrimOnAttach ? $originalTrimOnAttach : TrimOnAttach::fromValue($originalTrimOnAttach);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::volumeModification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_ID = $m[0];
        self::$SCHEMA_MODIFICATION_STATE = $m[1];
        self::$SCHEMA_STATUS_MESSAGE = $m[2];
        self::$SCHEMA_TARGET_SIZE = $m[3];
        self::$SCHEMA_TARGET_IOPS = $m[4];
        self::$SCHEMA_TARGET_VOLUME_TYPE = $m[5];
        self::$SCHEMA_TARGET_THROUGHPUT = $m[6];
        self::$SCHEMA_TARGET_MULTI_ATTACH_ENABLED = $m[7];
        self::$SCHEMA_ORIGINAL_SIZE = $m[8];
        self::$SCHEMA_ORIGINAL_IOPS = $m[9];
        self::$SCHEMA_ORIGINAL_VOLUME_TYPE = $m[10];
        self::$SCHEMA_ORIGINAL_THROUGHPUT = $m[11];
        self::$SCHEMA_ORIGINAL_MULTI_ATTACH_ENABLED = $m[12];
        self::$SCHEMA_PROGRESS = $m[13];
        self::$SCHEMA_START_TIME = $m[14];
        self::$SCHEMA_END_TIME = $m[15];
        self::$SCHEMA_OPERATOR = $m[16];
        self::$SCHEMA_ORIGINAL_MULTI_AVAILABILITY_ZONE_CONFIGURATION = $m[17];
        self::$SCHEMA_TARGET_MULTI_AVAILABILITY_ZONE_CONFIGURATION = $m[18];
        self::$SCHEMA_TARGET_TRIM_ON_ATTACH = $m[19];
        self::$SCHEMA_ORIGINAL_TRIM_ON_ATTACH = $m[20];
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
        if (isset($this->modificationState)) {
            $serializer->serializeString(self::$SCHEMA_MODIFICATION_STATE, $this->modificationState->value, 1);
        }
        if (isset($this->statusMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATUS_MESSAGE, $this->statusMessage, 2);
        }
        if (isset($this->targetSize)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_SIZE, $this->targetSize, 3);
        }
        if (isset($this->targetIops)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_IOPS, $this->targetIops, 4);
        }
        if (isset($this->targetVolumeType)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_VOLUME_TYPE, $this->targetVolumeType->value, 5);
        }
        if (isset($this->targetThroughput)) {
            $serializer->serializeInteger(self::$SCHEMA_TARGET_THROUGHPUT, $this->targetThroughput, 6);
        }
        if (isset($this->targetMultiAttachEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_TARGET_MULTI_ATTACH_ENABLED, $this->targetMultiAttachEnabled, 7);
        }
        if (isset($this->originalSize)) {
            $serializer->serializeInteger(self::$SCHEMA_ORIGINAL_SIZE, $this->originalSize, 8);
        }
        if (isset($this->originalIops)) {
            $serializer->serializeInteger(self::$SCHEMA_ORIGINAL_IOPS, $this->originalIops, 9);
        }
        if (isset($this->originalVolumeType)) {
            $serializer->serializeString(self::$SCHEMA_ORIGINAL_VOLUME_TYPE, $this->originalVolumeType->value, 10);
        }
        if (isset($this->originalThroughput)) {
            $serializer->serializeInteger(self::$SCHEMA_ORIGINAL_THROUGHPUT, $this->originalThroughput, 11);
        }
        if (isset($this->originalMultiAttachEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ORIGINAL_MULTI_ATTACH_ENABLED, $this->originalMultiAttachEnabled, 12);
        }
        if (isset($this->progress)) {
            $serializer->serializeInteger(self::$SCHEMA_PROGRESS, $this->progress, 13);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 14);
        }
        if (isset($this->endTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIME, $this->endTime, 15);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 16);
        }
        if (isset($this->originalMultiAvailabilityZoneConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_ORIGINAL_MULTI_AVAILABILITY_ZONE_CONFIGURATION, $this->originalMultiAvailabilityZoneConfiguration, 17);
        }
        if (isset($this->targetMultiAvailabilityZoneConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_TARGET_MULTI_AVAILABILITY_ZONE_CONFIGURATION, $this->targetMultiAvailabilityZoneConfiguration, 18);
        }
        if (isset($this->targetTrimOnAttach)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_TRIM_ON_ATTACH, $this->targetTrimOnAttach->value, 19);
        }
        if (isset($this->originalTrimOnAttach)) {
            $serializer->serializeString(self::$SCHEMA_ORIGINAL_TRIM_ON_ATTACH, $this->originalTrimOnAttach->value, 20);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->volumeId,
            1 => $this->modificationState,
            2 => $this->statusMessage,
            3 => $this->targetSize,
            4 => $this->targetIops,
            5 => $this->targetVolumeType,
            6 => $this->targetThroughput,
            7 => $this->targetMultiAttachEnabled,
            8 => $this->originalSize,
            9 => $this->originalIops,
            10 => $this->originalVolumeType,
            11 => $this->originalThroughput,
            12 => $this->originalMultiAttachEnabled,
            13 => $this->progress,
            14 => $this->startTime,
            15 => $this->endTime,
            16 => $this->operator,
            17 => $this->originalMultiAvailabilityZoneConfiguration,
            18 => $this->targetMultiAvailabilityZoneConfiguration,
            19 => $this->targetTrimOnAttach,
            20 => $this->originalTrimOnAttach,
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
            $this->modificationState,
            $this->statusMessage,
            $this->targetSize,
            $this->targetIops,
            $this->targetVolumeType,
            $this->targetThroughput,
            $this->targetMultiAttachEnabled,
            $this->originalSize,
            $this->originalIops,
            $this->originalVolumeType,
            $this->originalThroughput,
            $this->originalMultiAttachEnabled,
            $this->progress,
            $this->startTime,
            $this->endTime,
            $this->operator,
            $this->originalMultiAvailabilityZoneConfiguration,
            $this->targetMultiAvailabilityZoneConfiguration,
            $this->targetTrimOnAttach,
            $this->originalTrimOnAttach
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
