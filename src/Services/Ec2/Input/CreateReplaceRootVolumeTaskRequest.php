<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateReplaceRootVolumeTaskRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateReplaceRootVolumeTaskRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_IMAGE_ID;
    private static Schema $SCHEMA_DELETE_REPLACED_ROOT_VOLUME;
    private static Schema $SCHEMA_VOLUME_INITIALIZATION_RATE;
    private static Schema $SCHEMA_VOLUME_ID;

    /**
     * @param ?string $instanceId The ID of the instance for which to replace the root volume.
     * @param ?string $snapshotId The ID of the snapshot from which to restore the replacement root volume. The specified
     *        snapshot must be a snapshot that you previously created from the original root volume. If you want to restore
     * the
     *        replacement root volume to the initial launch state, if you want to restore the replacement root volume from
     * an AMI,
     *        or if you want to replace the root volume with a specified volume, omit this parameter.
     * @param ?string $clientToken Unique, case-sensitive identifier you provide to ensure the idempotency of the request.
     *        If you do not specify a client token, a randomly generated token is used for the request to ensure
     * idempotency. For
     *        more information, see Ensuring idempotency.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?string $imageId The ID of the AMI to use to restore the root volume. The specified AMI must have the same
     *        product code, billing information, architecture type, and virtualization type as that of the instance. If you
     * want to
     *        restore the replacement volume from a specific snapshot, if you want to restore it to its launch state, or if
     * you
     *        want to replace the root volume with a specified volume, omit this parameter.
     * @param ?bool $deleteReplacedRootVolume Indicates whether to automatically delete the original root volume after the
     *        root volume replacement task completes. To delete the original root volume, specify true. If you choose to
     * keep the
     *        original root volume after the replacement task completes, you must manually delete it when you no longer need
     * it.
     * @param ?int $volumeInitializationRate Specifies the Amazon EBS Provisioned Rate for Volume Initialization (volume
     *        initialization rate), in MiB/s, at which to download the snapshot blocks from Amazon S3 to the replacement
     * root
     *        volume. This is also known as volume initialization. Specifying a volume initialization rate ensures that the
     * volume
     *        is initialized at a predictable and consistent rate after creation. Omit this parameter if: You want to create
     * the
     *        volume using fast snapshot restore. You must specify a snapshot that is enabled for fast snapshot restore. In
     * this
     *        case, the volume is fully initialized at creation. If you specify a snapshot that is enabled for fast snapshot
     *        restore and a volume initialization rate, the volume will be initialized at the specified rate instead of fast
     *        snapshot restore. You want to create a volume that is initialized at the default rate. For more information,
     * see
     *        Initialize Amazon EBS volumes in the Amazon EC2 User Guide. Valid range: 100 - 300 MiB/s
     * @param ?string $volumeId The ID of the volume to use as the replacement root volume. The specified volume must be in
     *        the same Availability Zone as the instance, must be in the available state, and must not be attached to an
     * instance.
     *        If the original root volume is encrypted, the specified volume must also be encrypted. If you want to restore
     * the
     *        replacement root volume from a specific snapshot, an AMI, or to its launch state, omit this parameter.
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?string $snapshotId = null,
        public readonly ?string $clientToken = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?string $imageId = null,
        public readonly ?bool $deleteReplacedRootVolume = null,
        public readonly ?int $volumeInitializationRate = null,
        public readonly ?string $volumeId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createReplaceRootVolumeTaskRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_SNAPSHOT_ID = $m[1];
        self::$SCHEMA_CLIENT_TOKEN = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[4];
        self::$SCHEMA_IMAGE_ID = $m[5];
        self::$SCHEMA_DELETE_REPLACED_ROOT_VOLUME = $m[6];
        self::$SCHEMA_VOLUME_INITIALIZATION_RATE = $m[7];
        self::$SCHEMA_VOLUME_ID = $m[8];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 1);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 4);
        }
        if (isset($this->imageId)) {
            $serializer->serializeString(self::$SCHEMA_IMAGE_ID, $this->imageId, 5);
        }
        if (isset($this->deleteReplacedRootVolume)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_REPLACED_ROOT_VOLUME, $this->deleteReplacedRootVolume, 6);
        }
        if (isset($this->volumeInitializationRate)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_INITIALIZATION_RATE, $this->volumeInitializationRate, 7);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->snapshotId,
            2 => $this->clientToken,
            3 => $this->dryRun,
            4 => $this->tagSpecifications,
            5 => $this->imageId,
            6 => $this->deleteReplacedRootVolume,
            7 => $this->volumeInitializationRate,
            8 => $this->volumeId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->snapshotId,
            $this->clientToken,
            $this->dryRun,
            $this->tagSpecifications,
            $this->imageId,
            $this->deleteReplacedRootVolume,
            $this->volumeInitializationRate,
            $this->volumeId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
