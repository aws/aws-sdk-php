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
 * Describes a block device for an EBS volume.
 */
final class FleetEbsBlockDeviceRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetEbsBlockDeviceRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_IOPS;
    private static Schema $SCHEMA_THROUGHPUT;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_VOLUME_SIZE;
    private static Schema $SCHEMA_VOLUME_TYPE;
    private static Schema $SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION;

    public readonly ?VolumeType $volumeType;

    /**
     * @param ?bool $encrypted Indicates whether the encryption state of an EBS volume is changed while being restored from
     *        a backing snapshot. The effect of setting the encryption state to true depends on the volume origin (new or
     * from a
     *        snapshot), starting encryption state, ownership, and whether encryption by default is enabled. For more
     * information,
     *        see Amazon EBS encryption in the Amazon EBS User Guide. In no case can you remove encryption from an encrypted
     *        volume. Encrypted volumes can only be attached to instances that support Amazon EBS encryption. For more
     * information,
     *        see Supported instance types. This parameter is not returned by DescribeImageAttribute. For CreateImage and
     *        RegisterImage, whether you can include this parameter, and the allowed values differ depending on the type of
     * block
     *        device mapping you are creating. If you are creating a block device mapping for a new (empty) volume, you can
     * include
     *        this parameter, and specify either true for an encrypted volume, or false for an unencrypted volume. If you
     * omit this
     *        parameter, it defaults to false (unencrypted). If you are creating a block device mapping from an existing
     * encrypted
     *        or unencrypted snapshot, you must omit this parameter. If you include this parameter, the request will fail,
     *        regardless of the value that you specify. If you are creating a block device mapping from an existing
     * unencrypted
     *        volume, you can include this parameter, but you must specify false. If you specify true, the request will
     * fail. In
     *        this case, we recommend that you omit the parameter. If you are creating a block device mapping from an
     * existing
     *        encrypted volume, you can include this parameter, and specify either true or false. However, if you specify
     * false,
     *        the parameter is ignored and the block device mapping is always encrypted. In this case, we recommend that you
     * omit
     *        the parameter.
     * @param ?bool $deleteOnTermination Indicates whether the EBS volume is deleted on instance termination. For more
     *        information, see Preserve data when an instance is terminated in the Amazon EC2 User Guide.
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
     *        parameter is required for io1, io2, and io2a volumes. The default for gp3 and gp3a volumes is 3,000 IOPS.
     * @param ?int $throughput The throughput that the volume supports, in MiB/s. This parameter is valid only for gp3 and
     *        gp3a volumes. Valid Range: Minimum value of 125. Maximum value of 2,000.
     * @param ?string $kmsKeyId Identifier (key ID, key alias, key ARN, or alias ARN) of the customer managed KMS key to use
     *        for EBS encryption. This parameter is only supported on BlockDeviceMapping objects called by CreateFleet,
     *        RequestSpotInstances, and RunInstances.
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?int $volumeSize The size of the volume, in GiBs. You must specify either a snapshot ID or a volume size. If
     *        you specify a snapshot, the default is the snapshot size. You can specify a volume size that is equal to or
     * larger
     *        than the snapshot size. The following are the supported sizes for each volume type: gp2: 1 - 16,384 GiB gp3: 1
     * -
     *        65,536 GiB gp3a: 1 - 65,536 GiB io1: 4 - 16,384 GiB io2: 4 - 65,536 GiB io2a: 4 - 65,536 GiB st1 and sc1: 125
     * -
     *        16,384 GiB standard: 1 - 1024 GiB
     * @param ?VolumeType $volumeType The volume type. For more information, see Amazon EBS volume types in the Amazon EBS
     *        User Guide.
     * @param ?MultiAvailabilityZoneVolumeConfigurationRequest $multiAvailabilityZoneConfiguration The Multi-Availability
     *        Zone configuration for the volume. To create a Multi-Availability Zone volume, specify the configuration type
     * and the
     *        standby Availability Zone.
     */
    public function __construct(
        public readonly ?bool $encrypted = null,
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?int $iops = null,
        public readonly ?int $throughput = null,
        public readonly ?string $kmsKeyId = null,
        public readonly ?string $snapshotId = null,
        public readonly ?int $volumeSize = null,
        VolumeType|string|null $volumeType = null,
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
        $s = Schemas::fleetEbsBlockDeviceRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ENCRYPTED = $m[0];
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[1];
        self::$SCHEMA_IOPS = $m[2];
        self::$SCHEMA_THROUGHPUT = $m[3];
        self::$SCHEMA_KMS_KEY_ID = $m[4];
        self::$SCHEMA_SNAPSHOT_ID = $m[5];
        self::$SCHEMA_VOLUME_SIZE = $m[6];
        self::$SCHEMA_VOLUME_TYPE = $m[7];
        self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION = $m[8];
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
        if (isset($this->throughput)) {
            $serializer->serializeInteger(self::$SCHEMA_THROUGHPUT, $this->throughput, 3);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 4);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 5);
        }
        if (isset($this->volumeSize)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_SIZE, $this->volumeSize, 6);
        }
        if (isset($this->volumeType)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_TYPE, $this->volumeType->value, 7);
        }
        if (isset($this->multiAvailabilityZoneConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION, $this->multiAvailabilityZoneConfiguration, 8);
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
            3 => $this->throughput,
            4 => $this->kmsKeyId,
            5 => $this->snapshotId,
            6 => $this->volumeSize,
            7 => $this->volumeType,
            8 => $this->multiAvailabilityZoneConfiguration,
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
            $this->throughput,
            $this->kmsKeyId,
            $this->snapshotId,
            $this->volumeSize,
            $this->volumeType,
            $this->multiAvailabilityZoneConfiguration
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
