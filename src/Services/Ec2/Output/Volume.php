<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\MultiAvailabilityZoneVolumeConfiguration;
use Aws\Services\Ec2\Shape\OperatorResponse;
use Aws\Services\Ec2\Shape\SSEType;
use Aws\Services\Ec2\Shape\TrimOnAttach;
use Aws\Services\Ec2\Shape\VolumePlacementResponse;
use Aws\Services\Ec2\Shape\VolumeState;
use Aws\Services\Ec2\Shape\VolumeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Describes a volume.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class Volume implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Volume';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_SOURCE_VOLUME_ID;
    private static Schema $SCHEMA_IOPS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_VOLUME_TYPE;
    private static Schema $SCHEMA_FAST_RESTORED;
    private static Schema $SCHEMA_MULTI_ATTACH_ENABLED;
    private static Schema $SCHEMA_THROUGHPUT;
    private static Schema $SCHEMA_SSE_TYPE;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_VOLUME_INITIALIZATION_RATE;
    private static Schema $SCHEMA_VOLUME_PLACEMENT;
    private static Schema $SCHEMA_VOLUME_ARN;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION;
    private static Schema $SCHEMA_TRIM_ON_ATTACH;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_SIZE;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_CREATE_TIME;
    private static Schema $SCHEMA_ATTACHMENTS;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_KMS_KEY_ID;

    public readonly ?VolumeType $volumeType;
    public readonly ?SSEType $sseType;
    public readonly ?TrimOnAttach $trimOnAttach;
    public readonly ?VolumeState $state;

    /**
     * @param ?string $availabilityZoneId The ID of the Availability Zone for the volume.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost.
     * @param ?string $sourceVolumeId The ID of the source volume from which the volume copy was created. Only for volume
     *        copies.
     * @param ?int $iops The number of I/O operations per second (IOPS). For gp3, gp3a, io1, io2, and io2a volumes, this
     *        represents the number of IOPS that are provisioned for the volume. For gp2 volumes, this represents the
     * baseline
     *        performance of the volume and the rate at which the volume accumulates I/O credits for bursting.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?VolumeType $volumeType The volume type.
     * @param ?bool $fastRestored This parameter is not returned by CreateVolume. Indicates whether the volume was created
     *        using fast snapshot restore.
     * @param ?bool $multiAttachEnabled Indicates whether Amazon EBS Multi-Attach is enabled.
     * @param ?int $throughput The throughput that the volume supports, in MiB/s.
     * @param ?SSEType $sseType This parameter is not returned by CreateVolume. Reserved for future use.
     * @param ?OperatorResponse $operator The service provider that manages the volume.
     * @param ?int $volumeInitializationRate The Amazon EBS Provisioned Rate for Volume Initialization (volume
     *        initialization rate) specified for the volume during creation, in MiB/s. If no volume initialization rate was
     *        specified, the value is null.
     * @param ?VolumePlacementResponse $volumePlacement Reserved for future use.
     * @param ?string $volumeArn The Amazon Resource Name (ARN) of the volume.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the volume.
     * @param ?MultiAvailabilityZoneVolumeConfiguration $multiAvailabilityZoneConfiguration The Multi-Availability Zone
     *        configuration of the volume. Returned only for Multi-Availability Zone volumes.
     * @param ?TrimOnAttach $trimOnAttach Specifies whether the volume reports TRIM support to the operating system when the
     *        volume is attached to an EC2 instance. Amazon EBS applies this intent only when the volume attaches to an EC2
     *        instance, and TRIM support on the volume stays the same for the life of the attachment. To check whether an
     * attached
     *        volume is reporting TRIM support, use TrimState in the attachments of the volume. Volumes created from a
     * snapshot
     *        don't inherit the source volume's setting. For more information, see Amazon EBS TRIM in the Amazon EBS User
     * Guide.
     *        Valid values: enabled: The volume reports TRIM support to the operating system. disabled: The volume does not
     * report
     *        TRIM support to the operating system.
     * @param ?string $volumeId The ID of the volume.
     * @param ?int $size The size of the volume, in GiBs.
     * @param ?string $snapshotId The snapshot from which the volume was created, if applicable.
     * @param ?string $availabilityZone The Availability Zone for the volume.
     * @param ?VolumeState $state The volume state.
     * @param ?float $createTime The time stamp when volume creation was initiated.
     * @param list<\Aws\Services\Ec2\Output\VolumeAttachment>|null $attachments
     * @param ?bool $encrypted Indicates whether the volume is encrypted.
     * @param ?string $kmsKeyId The Amazon Resource Name (ARN) of the KMS key that was used to protect the volume encryption
     *        key for the volume.
     */
    public function __construct(
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $sourceVolumeId = null,
        public readonly ?int $iops = null,
        public readonly ?array $tags = null,
        VolumeType|string|null $volumeType = null,
        public readonly ?bool $fastRestored = null,
        public readonly ?bool $multiAttachEnabled = null,
        public readonly ?int $throughput = null,
        SSEType|string|null $sseType = null,
        public readonly ?OperatorResponse $operator = null,
        public readonly ?int $volumeInitializationRate = null,
        public readonly ?VolumePlacementResponse $volumePlacement = null,
        public readonly ?string $volumeArn = null,
        public readonly ?string $ownerId = null,
        public readonly ?MultiAvailabilityZoneVolumeConfiguration $multiAvailabilityZoneConfiguration = null,
        TrimOnAttach|string|null $trimOnAttach = null,
        public readonly ?string $volumeId = null,
        public readonly ?int $size = null,
        public readonly ?string $snapshotId = null,
        public readonly ?string $availabilityZone = null,
        VolumeState|string|null $state = null,
        public readonly ?float $createTime = null,
        public readonly ?array $attachments = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $kmsKeyId = null
    ) {
        $this->volumeType = $volumeType === null || $volumeType instanceof VolumeType ? $volumeType : VolumeType::fromValue($volumeType);
        $this->sseType = $sseType === null || $sseType instanceof SSEType ? $sseType : SSEType::fromValue($sseType);
        $this->trimOnAttach = $trimOnAttach === null || $trimOnAttach instanceof TrimOnAttach ? $trimOnAttach : TrimOnAttach::fromValue($trimOnAttach);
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
        $s = Schemas::volume();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[0];
        self::$SCHEMA_OUTPOST_ARN = $m[1];
        self::$SCHEMA_SOURCE_VOLUME_ID = $m[2];
        self::$SCHEMA_IOPS = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_VOLUME_TYPE = $m[5];
        self::$SCHEMA_FAST_RESTORED = $m[6];
        self::$SCHEMA_MULTI_ATTACH_ENABLED = $m[7];
        self::$SCHEMA_THROUGHPUT = $m[8];
        self::$SCHEMA_SSE_TYPE = $m[9];
        self::$SCHEMA_OPERATOR = $m[10];
        self::$SCHEMA_VOLUME_INITIALIZATION_RATE = $m[11];
        self::$SCHEMA_VOLUME_PLACEMENT = $m[12];
        self::$SCHEMA_VOLUME_ARN = $m[13];
        self::$SCHEMA_OWNER_ID = $m[14];
        self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION = $m[15];
        self::$SCHEMA_TRIM_ON_ATTACH = $m[16];
        self::$SCHEMA_VOLUME_ID = $m[17];
        self::$SCHEMA_SIZE = $m[18];
        self::$SCHEMA_SNAPSHOT_ID = $m[19];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[20];
        self::$SCHEMA_STATE = $m[21];
        self::$SCHEMA_CREATE_TIME = $m[22];
        self::$SCHEMA_ATTACHMENTS = $m[23];
        self::$SCHEMA_ENCRYPTED = $m[24];
        self::$SCHEMA_KMS_KEY_ID = $m[25];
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
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 1);
        }
        if (isset($this->sourceVolumeId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_VOLUME_ID, $this->sourceVolumeId, 2);
        }
        if (isset($this->iops)) {
            $serializer->serializeInteger(self::$SCHEMA_IOPS, $this->iops, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->volumeType)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_TYPE, $this->volumeType->value, 5);
        }
        if (isset($this->fastRestored)) {
            $serializer->serializeBoolean(self::$SCHEMA_FAST_RESTORED, $this->fastRestored, 6);
        }
        if (isset($this->multiAttachEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_MULTI_ATTACH_ENABLED, $this->multiAttachEnabled, 7);
        }
        if (isset($this->throughput)) {
            $serializer->serializeInteger(self::$SCHEMA_THROUGHPUT, $this->throughput, 8);
        }
        if (isset($this->sseType)) {
            $serializer->serializeString(self::$SCHEMA_SSE_TYPE, $this->sseType->value, 9);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 10);
        }
        if (isset($this->volumeInitializationRate)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_INITIALIZATION_RATE, $this->volumeInitializationRate, 11);
        }
        if (isset($this->volumePlacement)) {
            $serializer->serializeStruct(self::$SCHEMA_VOLUME_PLACEMENT, $this->volumePlacement, 12);
        }
        if (isset($this->volumeArn)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ARN, $this->volumeArn, 13);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 14);
        }
        if (isset($this->multiAvailabilityZoneConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION, $this->multiAvailabilityZoneConfiguration, 15);
        }
        if (isset($this->trimOnAttach)) {
            $serializer->serializeString(self::$SCHEMA_TRIM_ON_ATTACH, $this->trimOnAttach->value, 16);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 17);
        }
        if (isset($this->size)) {
            $serializer->serializeInteger(self::$SCHEMA_SIZE, $this->size, 18);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 19);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 20);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 21);
        }
        if (isset($this->createTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATE_TIME, $this->createTime, 22);
        }
        if (isset($this->attachments)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHMENTS, $this->attachments, 23);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 24);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 25);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZoneId,
            1 => $this->outpostArn,
            2 => $this->sourceVolumeId,
            3 => $this->iops,
            4 => $this->tags,
            5 => $this->volumeType,
            6 => $this->fastRestored,
            7 => $this->multiAttachEnabled,
            8 => $this->throughput,
            9 => $this->sseType,
            10 => $this->operator,
            11 => $this->volumeInitializationRate,
            12 => $this->volumePlacement,
            13 => $this->volumeArn,
            14 => $this->ownerId,
            15 => $this->multiAvailabilityZoneConfiguration,
            16 => $this->trimOnAttach,
            17 => $this->volumeId,
            18 => $this->size,
            19 => $this->snapshotId,
            20 => $this->availabilityZone,
            21 => $this->state,
            22 => $this->createTime,
            23 => $this->attachments,
            24 => $this->encrypted,
            25 => $this->kmsKeyId,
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
            $this->outpostArn,
            $this->sourceVolumeId,
            $this->iops,
            $this->tags,
            $this->volumeType,
            $this->fastRestored,
            $this->multiAttachEnabled,
            $this->throughput,
            $this->sseType,
            $this->operator,
            $this->volumeInitializationRate,
            $this->volumePlacement,
            $this->volumeArn,
            $this->ownerId,
            $this->multiAvailabilityZoneConfiguration,
            $this->trimOnAttach,
            $this->volumeId,
            $this->size,
            $this->snapshotId,
            $this->availabilityZone,
            $this->state,
            $this->createTime,
            $this->attachments,
            $this->encrypted,
            $this->kmsKeyId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
