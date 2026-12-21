<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\MultiAvailabilityZoneVolumeConfigurationRequest;
use Aws\Services\Ec2\Shape\OperatorRequest;
use Aws\Services\Ec2\Shape\TrimOnAttach;
use Aws\Services\Ec2\Shape\VolumePlacement;
use Aws\Services\Ec2\Shape\VolumeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateVolumeRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateVolumeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_IOPS;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_SIZE;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_VOLUME_TYPE;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_MULTI_ATTACH_ENABLED;
    private static Schema $SCHEMA_THROUGHPUT;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_VOLUME_PLACEMENT;
    private static Schema $SCHEMA_VOLUME_INITIALIZATION_RATE;
    private static Schema $SCHEMA_OPERATOR;
    private static Schema $SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION;
    private static Schema $SCHEMA_TRIM_ON_ATTACH;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?VolumeType $volumeType;
    public readonly ?TrimOnAttach $trimOnAttach;

    /**
     * @param ?string $availabilityZone The name of the Availability Zone in which to create the volume. For example,
     *        us-east-1a. Either AvailabilityZone or AvailabilityZoneId must be specified, but not both.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which to create the volume. For example,
     *        use1-az1. Either AvailabilityZone or AvailabilityZoneId must be specified, but not both.
     * @param ?bool $encrypted Indicates whether the volume should be encrypted. The effect of setting the encryption state
     *        to true depends on the volume origin (new or from a snapshot), starting encryption state, ownership, and
     * whether
     *        encryption by default is enabled. For more information, see Encryption by default in the Amazon EBS User
     * Guide.
     *        Encrypted Amazon EBS volumes must be attached to instances that support Amazon EBS encryption. For more
     * information,
     *        see Supported instance types.
     * @param ?int $iops The number of I/O operations per second (IOPS) to provision for the volume. Required for io1, io2,
     *        and io2a volumes. Optional for gp3 and gp3a volumes. Omit for all other volume types. Valid ranges: gp3: 3,000
     *        (default) - 80,000 IOPS gp3a: 1,000 - 80,000 IOPS. Default: 3,000 io1: 100 - 64,000 IOPS io2: 100 - 256,000
     * IOPS
     *        io2a: 100 - 256,000 IOPS Instances built on the Nitro System can support up to 256,000 IOPS. Other instances
     * can
     *        support up to 32,000 IOPS.
     * @param ?string $kmsKeyId The identifier of the KMS key to use for Amazon EBS encryption. If this parameter is not
     *        specified, your KMS key for Amazon EBS is used. If KmsKeyId is specified, the encrypted state must be true.
     * You can
     *        specify the KMS key using any of the following: Key ID. For example, 1234abcd-12ab-34cd-56ef-1234567890ab. Key
     * alias.
     *        For example, alias/ExampleAlias. Key ARN. For example,
     *        arn:aws:kms:us-east-1:012345678910:key/1234abcd-12ab-34cd-56ef-1234567890ab. Alias ARN. For example,
     *        arn:aws:kms:us-east-1:012345678910:alias/ExampleAlias. Amazon Web Services authenticates the KMS key
     * asynchronously.
     *        Therefore, if you specify an ID, alias, or ARN that is not valid, the action can appear to complete, but
     * eventually
     *        fails.
     * @param ?string $outpostArn The Amazon Resource Name (ARN) of the Outpost on which to create the volume. If you intend
     *        to use a volume with an instance running on an outpost, then you must create the volume on the same outpost as
     * the
     *        instance. You can't use a volume created in an Amazon Web Services Region with an instance on an Amazon Web
     * Services
     *        outpost, or the other way around.
     * @param ?int $size The size of the volume, in GiBs. You must specify either a snapshot ID or a volume size. If you
     *        specify a snapshot, the default is the snapshot size, and you can specify a volume size that is equal to or
     * larger
     *        than the snapshot size. Valid sizes: gp2: 1 - 16,384 GiB gp3: 1 - 65,536 GiB gp3a: 1 - 65,536 GiB io1: 4 -
     * 16,384 GiB
     *        io2: 4 - 65,536 GiB io2a: 4 - 65,536 GiB st1 and sc1: 125 - 16,384 GiB standard: 1 - 1024 GiB
     * @param ?string $snapshotId The snapshot from which to create the volume. You must specify either a snapshot ID or a
     *        volume size.
     * @param ?VolumeType $volumeType The volume type. This parameter can be one of the following values: General Purpose
     *        SSD: gp2 | gp3 General Purpose Adaptive SSD: gp3a Provisioned IOPS SSD: io1 | io2 Provisioned IOPS Adaptive
     * SSD: io2a
     *        Throughput Optimized HDD: st1 Cold HDD: sc1 Magnetic: standard Throughput Optimized HDD (st1) and Cold HDD
     * (sc1)
     *        volumes can't be used as boot volumes. For more information, see Amazon EBS volume types in the Amazon EBS
     * User
     *        Guide. Default: gp2
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $multiAttachEnabled Indicates whether to enable Amazon EBS Multi-Attach. If you enable Multi-Attach, you
     *        can attach the volume to up to 16 Instances built on the Nitro System in the same Availability Zone. This
     * parameter
     *        is supported with io1, io2, and io2a volumes only. For more information, see Amazon EBS Multi-Attach in the
     * Amazon
     *        EBS User Guide.
     * @param ?int $throughput The throughput to provision for the volume, in MiB/s. Supported for gp3 and gp3a volumes
     *        only. Omit for all other volume types. Valid Range: 125 - 2000 MiB/s
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?VolumePlacement $volumePlacement Reserved for future use.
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
     * @param ?OperatorRequest $operator Reserved for internal use.
     * @param ?MultiAvailabilityZoneVolumeConfigurationRequest $multiAvailabilityZoneConfiguration The Multi-Availability
     *        Zone configuration for the volume. To create a Multi-Availability Zone volume, specify the configuration type
     * and the
     *        standby Availability Zone.
     * @param ?TrimOnAttach $trimOnAttach Specifies whether the volume reports TRIM support to the operating system when the
     *        volume is attached to an EC2 instance. Amazon EBS applies this intent only when the volume attaches to an EC2
     *        instance, and TRIM support on the volume stays the same for the life of the attachment. To check whether an
     * attached
     *        volume is reporting TRIM support, use TrimState in the attachments of the volume using DescribeVolumes.
     * Volumes
     *        created from a snapshot don't inherit the source volume's setting. For more information, see Amazon EBS TRIM
     * in the
     *        Amazon EBS User Guide. If you omit this parameter, the default is enabled for gp3a and io2a volumes, and
     * disabled for
     *        gp2, gp3, io1, io2, sc1, and st1 volumes. Valid values: enabled: The volume reports TRIM support to the
     * operating
     *        system. disabled: The volume does not report TRIM support to the operating system.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?bool $encrypted = null,
        public readonly ?int $iops = null,
        public readonly ?string $kmsKeyId = null,
        public readonly ?string $outpostArn = null,
        public readonly ?int $size = null,
        public readonly ?string $snapshotId = null,
        VolumeType|string|null $volumeType = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $multiAttachEnabled = null,
        public readonly ?int $throughput = null,
        public readonly ?string $clientToken = null,
        public readonly ?VolumePlacement $volumePlacement = null,
        public readonly ?int $volumeInitializationRate = null,
        public readonly ?OperatorRequest $operator = null,
        public readonly ?MultiAvailabilityZoneVolumeConfigurationRequest $multiAvailabilityZoneConfiguration = null,
        TrimOnAttach|string|null $trimOnAttach = null,
        public readonly ?bool $dryRun = null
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
        $s = Schemas::createVolumeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_ENCRYPTED = $m[2];
        self::$SCHEMA_IOPS = $m[3];
        self::$SCHEMA_KMS_KEY_ID = $m[4];
        self::$SCHEMA_OUTPOST_ARN = $m[5];
        self::$SCHEMA_SIZE = $m[6];
        self::$SCHEMA_SNAPSHOT_ID = $m[7];
        self::$SCHEMA_VOLUME_TYPE = $m[8];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[9];
        self::$SCHEMA_MULTI_ATTACH_ENABLED = $m[10];
        self::$SCHEMA_THROUGHPUT = $m[11];
        self::$SCHEMA_CLIENT_TOKEN = $m[12];
        self::$SCHEMA_VOLUME_PLACEMENT = $m[13];
        self::$SCHEMA_VOLUME_INITIALIZATION_RATE = $m[14];
        self::$SCHEMA_OPERATOR = $m[15];
        self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION = $m[16];
        self::$SCHEMA_TRIM_ON_ATTACH = $m[17];
        self::$SCHEMA_DRY_RUN = $m[18];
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
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 2);
        }
        if (isset($this->iops)) {
            $serializer->serializeInteger(self::$SCHEMA_IOPS, $this->iops, 3);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 4);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 5);
        }
        if (isset($this->size)) {
            $serializer->serializeInteger(self::$SCHEMA_SIZE, $this->size, 6);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 7);
        }
        if (isset($this->volumeType)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_TYPE, $this->volumeType->value, 8);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 9);
        }
        if (isset($this->multiAttachEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_MULTI_ATTACH_ENABLED, $this->multiAttachEnabled, 10);
        }
        if (isset($this->throughput)) {
            $serializer->serializeInteger(self::$SCHEMA_THROUGHPUT, $this->throughput, 11);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 12);
        }
        if (isset($this->volumePlacement)) {
            $serializer->serializeStruct(self::$SCHEMA_VOLUME_PLACEMENT, $this->volumePlacement, 13);
        }
        if (isset($this->volumeInitializationRate)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_INITIALIZATION_RATE, $this->volumeInitializationRate, 14);
        }
        if (isset($this->operator)) {
            $serializer->serializeStruct(self::$SCHEMA_OPERATOR, $this->operator, 15);
        }
        if (isset($this->multiAvailabilityZoneConfiguration)) {
            $serializer->serializeStruct(self::$SCHEMA_MULTI_AVAILABILITY_ZONE_CONFIGURATION, $this->multiAvailabilityZoneConfiguration, 16);
        }
        if (isset($this->trimOnAttach)) {
            $serializer->serializeString(self::$SCHEMA_TRIM_ON_ATTACH, $this->trimOnAttach->value, 17);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 18);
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
            2 => $this->encrypted,
            3 => $this->iops,
            4 => $this->kmsKeyId,
            5 => $this->outpostArn,
            6 => $this->size,
            7 => $this->snapshotId,
            8 => $this->volumeType,
            9 => $this->tagSpecifications,
            10 => $this->multiAttachEnabled,
            11 => $this->throughput,
            12 => $this->clientToken,
            13 => $this->volumePlacement,
            14 => $this->volumeInitializationRate,
            15 => $this->operator,
            16 => $this->multiAvailabilityZoneConfiguration,
            17 => $this->trimOnAttach,
            18 => $this->dryRun,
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
            $this->encrypted,
            $this->iops,
            $this->kmsKeyId,
            $this->outpostArn,
            $this->size,
            $this->snapshotId,
            $this->volumeType,
            $this->tagSpecifications,
            $this->multiAttachEnabled,
            $this->throughput,
            $this->clientToken,
            $this->volumePlacement,
            $this->volumeInitializationRate,
            $this->operator,
            $this->multiAvailabilityZoneConfiguration,
            $this->trimOnAttach,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
