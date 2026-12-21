<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\VolumeType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CopyVolumesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CopyVolumesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_VOLUME_ID;
    private static Schema $SCHEMA_IOPS;
    private static Schema $SCHEMA_SIZE;
    private static Schema $SCHEMA_VOLUME_TYPE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_MULTI_ATTACH_ENABLED;
    private static Schema $SCHEMA_THROUGHPUT;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_KMS_KEY_ID;

    public readonly ?VolumeType $volumeType;

    /**
     * @param ?string $sourceVolumeId The ID of the source EBS volume to copy.
     * @param ?int $iops The number of I/O operations per second (IOPS) to provision for the volume copy. Required for io1,
     *        io2, and io2a volumes. Optional for gp3 and gp3a volumes. Omit for all other volume types. Full provisioned
     * IOPS
     *        performance can be achieved only once the volume copy is fully initialized. Valid ranges: gp3: 3,000 (default)
     * -
     *        80,000 IOPS gp3a: 1,000 - 80,000 IOPS. Default: 3,000 io1: 100 - 64,000 IOPS io2: 100 - 256,000 IOPS io2a: 100
     * -
     *        256,000 IOPS Instances built on the Nitro System can support up to 256,000 IOPS. Other instances can support
     * up to
     *        32,000 IOPS.
     * @param ?int $size The size of the volume copy, in GiBs. The size must be equal to or greater than the size of the
     *        source volume. If not specified, the size defaults to the size of the source volume. Maximum supported sizes:
     * gp2:
     *        16,384 GiB gp3: 65,536 GiB gp3a: 65,536 GiB io1: 16,384 GiB io2: 65,536 GiB io2a: 65,536 GiB st1 and sc1:
     * 16,384 GiB
     *        standard: 1024 GiB
     * @param ?VolumeType $volumeType The volume type for the volume copy. If not specified, the volume type defaults to
     *        gp2.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?bool $multiAttachEnabled Indicates whether to enable Amazon EBS Multi-Attach for the volume copy. If you
     *        enable Multi-Attach, you can attach the volume to up to 16 Nitro instances in the same Availability Zone
     *        simultaneously. Supported with io1, io2, and io2a volumes only. For more information, see Amazon EBS
     * Multi-Attach.
     * @param ?int $throughput The throughput to provision for the volume copy, in MiB/s. Supported for gp3 and gp3a volumes
     *        only. Omit for all other volume types. Full provisioned throughput performance can be achieved only once the
     * volume
     *        copy is fully initialized. Valid Range: 125 - 2000 MiB/s
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see Ensure Idempotency.
     * @param ?bool $encrypted Indicates whether to encrypt the volume copy. If the source volume is encrypted, the service
     *        always encrypts the copy regardless of this value. Set to true to encrypt a copy of an unencrypted source
     * volume
     *        during the copy operation. If you set Encrypted to true but do not specify KmsKeyId, the service uses the
     * default KMS
     *        key for EBS encryption in your account.
     * @param ?string $kmsKeyId The identifier of the KMS key to use for encryption of the volume copy. Specify a symmetric
     *        encryption KMS key. You can specify a KMS key using the key ID, key ARN, alias name, or alias ARN. If you set
     *        Encrypted to true but do not specify this parameter, the service uses the default KMS key for EBS encryption
     * in your
     *        account. For cross-account volume copies, this must be a KMS key in the calling account.
     */
    public function __construct(
        public readonly ?string $sourceVolumeId = null,
        public readonly ?int $iops = null,
        public readonly ?int $size = null,
        VolumeType|string|null $volumeType = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?bool $multiAttachEnabled = null,
        public readonly ?int $throughput = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $kmsKeyId = null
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
        $s = Schemas::copyVolumesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_VOLUME_ID = $m[0];
        self::$SCHEMA_IOPS = $m[1];
        self::$SCHEMA_SIZE = $m[2];
        self::$SCHEMA_VOLUME_TYPE = $m[3];
        self::$SCHEMA_DRY_RUN = $m[4];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[5];
        self::$SCHEMA_MULTI_ATTACH_ENABLED = $m[6];
        self::$SCHEMA_THROUGHPUT = $m[7];
        self::$SCHEMA_CLIENT_TOKEN = $m[8];
        self::$SCHEMA_ENCRYPTED = $m[9];
        self::$SCHEMA_KMS_KEY_ID = $m[10];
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
        if (isset($this->sourceVolumeId)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_VOLUME_ID, $this->sourceVolumeId, 0);
        }
        if (isset($this->iops)) {
            $serializer->serializeInteger(self::$SCHEMA_IOPS, $this->iops, 1);
        }
        if (isset($this->size)) {
            $serializer->serializeInteger(self::$SCHEMA_SIZE, $this->size, 2);
        }
        if (isset($this->volumeType)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_TYPE, $this->volumeType->value, 3);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 4);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 5);
        }
        if (isset($this->multiAttachEnabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_MULTI_ATTACH_ENABLED, $this->multiAttachEnabled, 6);
        }
        if (isset($this->throughput)) {
            $serializer->serializeInteger(self::$SCHEMA_THROUGHPUT, $this->throughput, 7);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 8);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 9);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceVolumeId,
            1 => $this->iops,
            2 => $this->size,
            3 => $this->volumeType,
            4 => $this->dryRun,
            5 => $this->tagSpecifications,
            6 => $this->multiAttachEnabled,
            7 => $this->throughput,
            8 => $this->clientToken,
            9 => $this->encrypted,
            10 => $this->kmsKeyId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceVolumeId,
            $this->iops,
            $this->size,
            $this->volumeType,
            $this->dryRun,
            $this->tagSpecifications,
            $this->multiAttachEnabled,
            $this->throughput,
            $this->clientToken,
            $this->encrypted,
            $this->kmsKeyId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
