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
 * The parameters for a block device for an EBS volume.
 */
final class LaunchTemplateEbsBlockDeviceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LaunchTemplateEbsBlockDeviceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_IOPS;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_VOLUME_SIZE;
    private static Schema $SCHEMA_VOLUME_TYPE;
    private static Schema $SCHEMA_THROUGHPUT;
    private static Schema $SCHEMA_VOLUME_INITIALIZATION_RATE;
    private static Schema $SCHEMA_EBS_CARD_INDEX;
    private static Schema $SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION;

    public readonly ?VolumeType $volumeType;

    /**
     * @param ?bool $encrypted Indicates whether the EBS volume is encrypted. Encrypted volumes can only be attached to
     *        instances that support Amazon EBS encryption. If you are creating a volume from a snapshot, you can't specify
     * an
     *        encryption value.
     * @param ?bool $deleteOnTermination Indicates whether the EBS volume is deleted on instance termination.
     * @param ?int $iops The number of I/O operations per second (IOPS). For gp3, gp3a, io1, io2, and io2a volumes, this
     *        represents the number of IOPS that are provisioned for the volume. For gp2 volumes, this represents the
     * baseline
     *        performance of the volume and the rate at which the volume accumulates I/O credits for bursting. The following
     * are
     *        the supported values for each volume type: gp3: 3,000 - 80,000 IOPS gp3a: 1,000 - 80,000 IOPS io1: 100 -
     * 64,000 IOPS
     *        io2: 100 - 256,000 IOPS io2a: 100 - 256,000 IOPS For io2 and io2a volumes, you can achieve up to 256,000 IOPS
     * on
     *        instances built on the Nitro System. On other instances, you can achieve performance up to 32,000 IOPS. This
     *        parameter is supported for io1, io2, io2a, gp3, and gp3a volumes only.
     * @param ?string $kmsKeyId Identifier (key ID, key alias, key ARN, or alias ARN) of the customer managed KMS key to use
     *        for EBS encryption.
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?int $volumeSize The size of the volume, in GiBs. You must specify either a snapshot ID or a volume size. The
     *        following are the supported volumes sizes for each volume type: gp2: 1 - 16,384 GiB gp3: 1 - 65,536 GiB gp3a:
     * 1 -
     *        65,536 GiB io1: 4 - 16,384 GiB io2: 4 - 65,536 GiB io2a: 4 - 65,536 GiB st1 and sc1: 125 - 16,384 GiB
     * standard: 1 -
     *        1024 GiB
     * @param ?VolumeType $volumeType The volume type. For more information, see Amazon EBS volume types in the Amazon EBS
     *        User Guide.
     * @param ?int $throughput The throughput to provision for a gp3 or gp3a volume, with a maximum of 2,000 MiB/s. Valid
     *        Range: Minimum value of 125. Maximum value of 2,000.
     * @param ?int $volumeInitializationRate Specifies the Amazon EBS Provisioned Rate for Volume Initialization (volume
     *        initialization rate), in MiB/s, at which to download the snapshot blocks from Amazon S3 to the volume. This is
     * also
     *        known as volume initialization. Specifying a volume initialization rate ensures that the volume is initialized
     * at a
     *        predictable and consistent rate after creation. This parameter is supported only for volumes created from
     * snapshots.
     *        Omit this parameter if: You want to create the volume using fast snapshot restore. You must specify a snapshot
     * that
     *        is enabled for fast snapshot restore. In this case, the volume is fully initialized at creation. If you
     * specify a
     *        snapshot that is enabled for fast snapshot restore and a volume initialization rate, the volume will be
     * initialized
     *        at the specified rate instead of fast snapshot restore. You want to create a volume that is initialized at the
     *        default rate. For more information, see Initialize Amazon EBS volumes in the Amazon EC2 User Guide. Valid
     * range: 100
     *        - 300 MiB/s
     * @param ?int $ebsCardIndex The index of the EBS card. Some instance types support multiple EBS cards. The default EBS
     *        card index is 0.
     * @param ?MultiAvailabilityZoneVolumeConfigurationRequest $multiAvailabilityZoneConfiguration The Multi-Availability
     *        Zone configuration for the volume. To create a Multi-Availability Zone volume, specify the configuration type
     * and the
     *        standby Availability Zone.
     */
    public function __construct(
        public readonly ?bool $encrypted = null,
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?int $iops = null,
        public readonly ?string $kmsKeyId = null,
        public readonly ?string $snapshotId = null,
        public readonly ?int $volumeSize = null,
        VolumeType|string|null $volumeType = null,
        public readonly ?int $throughput = null,
        public readonly ?int $volumeInitializationRate = null,
        public readonly ?int $ebsCardIndex = null,
        public readonly ?MultiAvailabilityZoneVolumeConfigurationRequest $multiAvailabilityZoneConfiguration = null
    ) {
        $this->volumeType = $volumeType === null || $volumeType instanceof VolumeType ? $volumeType : VolumeType::fromValue($volumeType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::launchTemplateEbsBlockDeviceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENCRYPTED = $m[0];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[1];
        self::$SCHEMA_IOPS = $m[2];
        self::$SCHEMA_KMS_KEY_ID = $m[3];
        self::$SCHEMA_SNAPSHOT_ID = $m[4];
        self::$SCHEMA_VOLUME_SIZE = $m[5];
        self::$SCHEMA_VOLUME_TYPE = $m[6];
        self::$SCHEMA_THROUGHPUT = $m[7];
        self::$SCHEMA_VOLUME_INITIALIZATION_RATE = $m[8];
        self::$SCHEMA_EBS_CARD_INDEX = $m[9];
        self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION = $m[10];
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
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 0);
        }
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 1);
        }
        if (isset($this->iops)) {
            $serializer->serializeInteger(self::$SCHEMA_IOPS, $this->iops, 2);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 3);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 4);
        }
        if (isset($this->volumeSize)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_SIZE, $this->volumeSize, 5);
        }
        if (isset($this->volumeType)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_TYPE, $this->volumeType->value, 6);
        }
        if (isset($this->throughput)) {
            $serializer->serializeInteger(self::$SCHEMA_THROUGHPUT, $this->throughput, 7);
        }
        if (isset($this->volumeInitializationRate)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_INITIALIZATION_RATE, $this->volumeInitializationRate, 8);
        }
        if (isset($this->ebsCardIndex)) {
            $serializer->serializeInteger(self::$SCHEMA_EBS_CARD_INDEX, $this->ebsCardIndex, 9);
        }
        if (isset($this->multiAvailabilityZoneConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION, $this->multiAvailabilityZoneConfiguration, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->encrypted,
            1 => $this->deleteOnTermination,
            2 => $this->iops,
            3 => $this->kmsKeyId,
            4 => $this->snapshotId,
            5 => $this->volumeSize,
            6 => $this->volumeType,
            7 => $this->throughput,
            8 => $this->volumeInitializationRate,
            9 => $this->ebsCardIndex,
            10 => $this->multiAvailabilityZoneConfiguration,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->encrypted,
            $this->deleteOnTermination,
            $this->iops,
            $this->kmsKeyId,
            $this->snapshotId,
            $this->volumeSize,
            $this->volumeType,
            $this->throughput,
            $this->volumeInitializationRate,
            $this->ebsCardIndex,
            $this->multiAvailabilityZoneConfiguration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
