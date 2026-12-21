<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\MultiAvailabilityZoneVolumeConfigurationModifyRequest;
use Aws\Services\Ec2\Shape\TrimOnAttach;
use Aws\Services\Ec2\Shape\VolumeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifyVolumeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifyVolumeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_SIZE;
    private static Schema $SCHEMA_VOLUME_TYPE;
    private static Schema $SCHEMA_IOPS;
    private static Schema $SCHEMA_THROUGHPUT;
    private static Schema $SCHEMA_MULTI_ATTACH_ENABLED;
    private static Schema $SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION;
    private static Schema $SCHEMA_TRIM_ON_ATTACH;

    public readonly ?VolumeType $volumeType;
    public readonly ?TrimOnAttach $trimOnAttach;

    /**
     * @param ?string $volumeId The ID of the volume.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $size The target size of the volume, in GiB. The target volume size must be greater than or equal to the
     *        existing size of the volume. The following are the supported volumes sizes for each volume type: gp2: 1 -
     * 16,384 GiB
     *        gp3: 1 - 65,536 GiB gp3a: 1 - 65,536 GiB io1: 4 - 16,384 GiB io2: 4 - 65,536 GiB io2a: 4 - 65,536 GiB st1 and
     * sc1:
     *        125 - 16,384 GiB standard: 1 - 1024 GiB Default: The existing size is retained.
     * @param ?VolumeType $volumeType The target EBS volume type of the volume. For more information, see Amazon EBS volume
     *        types in the Amazon EBS User Guide. Default: The existing type is retained.
     * @param ?int $iops The target IOPS rate of the volume. This parameter is valid only for gp3, gp3a, io1, io2, and io2a
     *        volumes. The following are the supported values for each volume type: gp3: 3,000 - 80,000 IOPS gp3a: 1,000 -
     * 80,000
     *        IOPS io1: 100 - 64,000 IOPS io2: 100 - 256,000 IOPS io2a: 100 - 256,000 IOPS Instances built on the Nitro
     * System can
     *        support up to 256,000 IOPS. Other instances can support up to 32,000 IOPS. Default: The existing value is
     * retained if
     *        you keep the same volume type. If you change the volume type to io1, io2, io2a, gp3, or gp3a, the default is
     * 3,000.
     * @param ?int $throughput The target throughput of the volume, in MiB/s. This parameter is valid only for gp3 and gp3a
     *        volumes. The maximum value is 2,000. Default: The existing value is retained if the source and target volume
     * type is
     *        gp3 or gp3a. Otherwise, the default value is 125. Valid Range: Minimum value of 125. Maximum value of 2,000.
     * @param ?bool $multiAttachEnabled Specifies whether to enable Amazon EBS Multi-Attach. If you enable Multi-Attach, you
     *        can attach the volume to up to 16 Nitro-based instances in the same Availability Zone. This parameter is
     * supported
     *        with io1, io2, and io2a volumes only. For more information, see Amazon EBS Multi-Attach in the Amazon EBS User
     * Guide.
     * @param ?MultiAvailabilityZoneVolumeConfigurationModifyRequest $multiAvailabilityZoneConfiguration The
     *        Multi-Availability Zone configuration for the volume. To move the standby replica to a different Availability
     * Zone,
     *        specify the new standby Availability Zone in StandbyAvailabilityZones.
     * @param ?TrimOnAttach $trimOnAttach Specifies whether the volume reports TRIM support to the operating system when the
     *        volume is attached to an EC2 instance. Amazon EBS applies this intent only when the volume attaches to an EC2
     *        instance, and TRIM support on the volume stays the same for the life of the attachment. To check whether an
     * attached
     *        volume is reporting TRIM support, use TrimState in the attachments of the volume using DescribeVolumes.
     * Volumes
     *        created from a snapshot don't inherit the source volume's setting. For more information, see Amazon EBS TRIM
     * in the
     *        Amazon EBS User Guide. If you use ModifyVolume to change this setting, you must detach and reattach the volume
     * to the
     *        EC2 instance. Valid values: enabled: The volume reports TRIM support to the operating system. disabled: The
     * volume
     *        does not report TRIM support to the operating system.
     */
    public function __construct(
        public readonly ?string $volumeId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $size = null,
        VolumeType|string|null $volumeType = null,
        public readonly ?int $iops = null,
        public readonly ?int $throughput = null,
        public readonly ?bool $multiAttachEnabled = null,
        public readonly ?MultiAvailabilityZoneVolumeConfigurationModifyRequest $multiAvailabilityZoneConfiguration = null,
        TrimOnAttach|string|null $trimOnAttach = null
    ) {
        $this->volumeType = $volumeType === null || $volumeType instanceof VolumeType ? $volumeType : VolumeType::fromValue($volumeType);
        $this->trimOnAttach = $trimOnAttach === null || $trimOnAttach instanceof TrimOnAttach ? $trimOnAttach : TrimOnAttach::fromValue($trimOnAttach);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifyVolumeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VOLUME_ID = $m[0];
        self::$SCHEMA_DRY_RUN = $m[1];
        self::$SCHEMA_SIZE = $m[2];
        self::$SCHEMA_VOLUME_TYPE = $m[3];
        self::$SCHEMA_IOPS = $m[4];
        self::$SCHEMA_THROUGHPUT = $m[5];
        self::$SCHEMA_MULTI_ATTACH_ENABLED = $m[6];
        self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION = $m[7];
        self::$SCHEMA_TRIM_ON_ATTACH = $m[8];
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
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 1);
        }
        if (isset($this->size)) {
            $serializer->serializeInteger(self::$SCHEMA_SIZE, $this->size, 2);
        }
        if (isset($this->volumeType)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_TYPE, $this->volumeType->value, 3);
        }
        if (isset($this->iops)) {
            $serializer->serializeInteger(self::$SCHEMA_IOPS, $this->iops, 4);
        }
        if (isset($this->throughput)) {
            $serializer->serializeInteger(self::$SCHEMA_THROUGHPUT, $this->throughput, 5);
        }
        if (isset($this->multiAttachEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_MULTI_ATTACH_ENABLED, $this->multiAttachEnabled, 6);
        }
        if (isset($this->multiAvailabilityZoneConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION, $this->multiAvailabilityZoneConfiguration, 7);
        }
        if (isset($this->trimOnAttach)) {
            $serializer->serializeString(self::$SCHEMA_TRIM_ON_ATTACH, $this->trimOnAttach->value, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->volumeId,
            1 => $this->dryRun,
            2 => $this->size,
            3 => $this->volumeType,
            4 => $this->iops,
            5 => $this->throughput,
            6 => $this->multiAttachEnabled,
            7 => $this->multiAvailabilityZoneConfiguration,
            8 => $this->trimOnAttach,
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
            $this->dryRun,
            $this->size,
            $this->volumeType,
            $this->iops,
            $this->throughput,
            $this->multiAttachEnabled,
            $this->multiAvailabilityZoneConfiguration,
            $this->trimOnAttach
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
