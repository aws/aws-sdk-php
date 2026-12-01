<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\SSEType;
use Aws\Services\Ec2\Shape\SnapshotState;
use Aws\Services\Ec2\Shape\StorageTier;
use Aws\Services\Ec2\Shape\TransferType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * Describes a snapshot.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class Snapshot implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#Snapshot';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ALIAS;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_STORAGE_TIER;
    private static Schema $SCHEMA_RESTORE_EXPIRY_TIME;
    private static Schema $SCHEMA_SSE_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_TRANSFER_TYPE;
    private static Schema $SCHEMA_COMPLETION_DURATION_MINUTES;
    private static Schema $SCHEMA_COMPLETION_TIME;
    private static Schema $SCHEMA_FULL_SNAPSHOT_SIZE_IN_BYTES;
    private static Schema $SCHEMA_ASSOCIATED_KMS_KEYS;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_MESSAGE;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_VOLUME_SIZE;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_KMS_KEY_ID;
    private static Schema $SCHEMA_DATA_ENCRYPTION_KEY_ID;

    public readonly ?StorageTier $storageTier;
    public readonly ?SSEType $sseType;
    public readonly ?TransferType $transferType;
    public readonly ?SnapshotState $state;

    /**
     * @param ?string $ownerAlias The Amazon Web Services owner alias, from an Amazon-maintained list (amazon). This is not
     *        the user-configured Amazon Web Services account alias set using the IAM console.
     * @param ?string $outpostArn The ARN of the Outpost on which the snapshot is stored. For more information, see Amazon
     *        EBS local snapshots on Outposts in the Amazon EBS User Guide.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?StorageTier $storageTier The storage tier in which the snapshot is stored. standard indicates that the
     *        snapshot is stored in the standard snapshot storage tier and that it is ready for use. archive indicates that
     * the
     *        snapshot is currently archived and that it must be restored before it can be used.
     * @param ?float $restoreExpiryTime Only for archived snapshots that are temporarily restored. Indicates the date and
     *        time when a temporarily restored snapshot will be automatically re-archived.
     * @param ?SSEType $sseType Reserved for future use.
     * @param ?string $availabilityZone The Availability Zone or Local Zone of the snapshot. For example, us-west-1a
     *        (Availability Zone) or us-west-2-lax-1a (Local Zone).
     * @param ?TransferType $transferType Only for snapshot copies. Indicates whether the snapshot copy was created with a
     *        standard or time-based snapshot copy operation. Time-based snapshot copy operations complete within the
     * completion
     *        duration specified in the request. Standard snapshot copy operations are completed on a best-effort basis.
     * standard -
     *        The snapshot copy was created with a standard snapshot copy operation. time-based - The snapshot copy was
     * created
     *        with a time-based snapshot copy operation.
     * @param ?int $completionDurationMinutes Only for snapshot copies created with time-based snapshot copy operations. The
     *        completion duration requested for the time-based snapshot copy operation.
     * @param ?float $completionTime The time stamp when the snapshot was completed.
     * @param ?int $fullSnapshotSizeInBytes The full size of the snapshot, in bytes. This is not the incremental size of the
     *        snapshot. This is the full snapshot size and represents the size of all the blocks that were written to the
     * source
     *        volume at the time the snapshot was created.
     * @param list<\Aws\Services\Ec2\Shape\AssociatedKmsKey>|null $associatedKmsKeys
     * @param ?string $snapshotId The ID of the snapshot. Each snapshot receives a unique identifier when it is created.
     * @param ?string $volumeId The ID of the volume that was used to create the snapshot. Snapshots created by a copy
     *        snapshot operation have an arbitrary volume ID that you should not use for any purpose.
     * @param ?SnapshotState $state The snapshot state.
     * @param ?string $stateMessage Encrypted Amazon EBS snapshots are copied asynchronously. If a snapshot copy operation
     *        fails (for example, if the proper KMS permissions are not obtained) this field displays error state details to
     * help
     *        you diagnose why the error occurred. This parameter is only returned by DescribeSnapshots.
     * @param ?float $startTime The time stamp when the snapshot was initiated.
     * @param ?string $progress The progress of the snapshot, as a percentage.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the EBS snapshot.
     * @param ?string $description The description for the snapshot.
     * @param ?int $volumeSize The size of the volume, in GiB.
     * @param ?bool $encrypted Indicates whether the snapshot is encrypted.
     * @param ?string $kmsKeyId The Amazon Resource Name (ARN) of the KMS key that was used to protect the volume encryption
     *        key for the parent volume.
     * @param ?string $dataEncryptionKeyId The data encryption key identifier for the snapshot. This value is a unique
     *        identifier that corresponds to the data encryption key that was used to encrypt the original volume or
     * snapshot copy.
     *        Because data encryption keys are inherited by volumes created from snapshots, and vice versa, if snapshots
     * share the
     *        same data encryption key identifier, then they belong to the same volume/snapshot lineage. This parameter is
     * only
     *        returned by DescribeSnapshots.
     */
    public function __construct(
        public readonly ?string $ownerAlias = null,
        public readonly ?string $outpostArn = null,
        public readonly ?array $tags = null,
        StorageTier|string|null $storageTier = null,
        public readonly ?float $restoreExpiryTime = null,
        SSEType|string|null $sseType = null,
        public readonly ?string $availabilityZone = null,
        TransferType|string|null $transferType = null,
        public readonly ?int $completionDurationMinutes = null,
        public readonly ?float $completionTime = null,
        public readonly ?int $fullSnapshotSizeInBytes = null,
        public readonly ?array $associatedKmsKeys = null,
        public readonly ?string $snapshotId = null,
        public readonly ?string $volumeId = null,
        SnapshotState|string|null $state = null,
        public readonly ?string $stateMessage = null,
        public readonly ?float $startTime = null,
        public readonly ?string $progress = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $description = null,
        public readonly ?int $volumeSize = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $kmsKeyId = null,
        public readonly ?string $dataEncryptionKeyId = null
    ) {
        $this->storageTier = $storageTier === null || $storageTier instanceof StorageTier ? $storageTier : StorageTier::fromValue($storageTier);
        $this->sseType = $sseType === null || $sseType instanceof SSEType ? $sseType : SSEType::fromValue($sseType);
        $this->transferType = $transferType === null || $transferType instanceof TransferType ? $transferType : TransferType::fromValue($transferType);
        $this->state = $state === null || $state instanceof SnapshotState ? $state : SnapshotState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::snapshot();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ALIAS = $m[0];
        self::$SCHEMA_OUTPOST_ARN = $m[1];
        self::$SCHEMA_TAGS = $m[2];
        self::$SCHEMA_STORAGE_TIER = $m[3];
        self::$SCHEMA_RESTORE_EXPIRY_TIME = $m[4];
        self::$SCHEMA_SSE_TYPE = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[6];
        self::$SCHEMA_TRANSFER_TYPE = $m[7];
        self::$SCHEMA_COMPLETION_DURATION_MINUTES = $m[8];
        self::$SCHEMA_COMPLETION_TIME = $m[9];
        self::$SCHEMA_FULL_SNAPSHOT_SIZE_IN_BYTES = $m[10];
        self::$SCHEMA_ASSOCIATED_KMS_KEYS = $m[11];
        self::$SCHEMA_SNAPSHOT_ID = $m[12];
        self::$SCHEMA_VOLUME_ID = $m[13];
        self::$SCHEMA_STATE = $m[14];
        self::$SCHEMA_STATE_MESSAGE = $m[15];
        self::$SCHEMA_START_TIME = $m[16];
        self::$SCHEMA_PROGRESS = $m[17];
        self::$SCHEMA_OWNER_ID = $m[18];
        self::$SCHEMA_DESCRIPTION = $m[19];
        self::$SCHEMA_VOLUME_SIZE = $m[20];
        self::$SCHEMA_ENCRYPTED = $m[21];
        self::$SCHEMA_KMS_KEY_ID = $m[22];
        self::$SCHEMA_DATA_ENCRYPTION_KEY_ID = $m[23];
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
        if (isset($this->ownerAlias)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ALIAS, $this->ownerAlias, 0);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 1);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 2);
        }
        if (isset($this->storageTier)) {
            $serializer->serializeString(self::$SCHEMA_STORAGE_TIER, $this->storageTier->value, 3);
        }
        if (isset($this->restoreExpiryTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESTORE_EXPIRY_TIME, $this->restoreExpiryTime, 4);
        }
        if (isset($this->sseType)) {
            $serializer->serializeString(self::$SCHEMA_SSE_TYPE, $this->sseType->value, 5);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 6);
        }
        if (isset($this->transferType)) {
            $serializer->serializeString(self::$SCHEMA_TRANSFER_TYPE, $this->transferType->value, 7);
        }
        if (isset($this->completionDurationMinutes)) {
            $serializer->serializeInteger(self::$SCHEMA_COMPLETION_DURATION_MINUTES, $this->completionDurationMinutes, 8);
        }
        if (isset($this->completionTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_COMPLETION_TIME, $this->completionTime, 9);
        }
        if (isset($this->fullSnapshotSizeInBytes)) {
            $serializer->serializeInteger(self::$SCHEMA_FULL_SNAPSHOT_SIZE_IN_BYTES, $this->fullSnapshotSizeInBytes, 10);
        }
        if (isset($this->associatedKmsKeys)) {
            $serializer->serializeList(self::$SCHEMA_ASSOCIATED_KMS_KEYS, $this->associatedKmsKeys, 11);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 12);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 13);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 14);
        }
        if (isset($this->stateMessage)) {
            $serializer->serializeString(self::$SCHEMA_STATE_MESSAGE, $this->stateMessage, 15);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 16);
        }
        if (isset($this->progress)) {
            $serializer->serializeString(self::$SCHEMA_PROGRESS, $this->progress, 17);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 18);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 19);
        }
        if (isset($this->volumeSize)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_SIZE, $this->volumeSize, 20);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 21);
        }
        if (isset($this->kmsKeyId)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ID, $this->kmsKeyId, 22);
        }
        if (isset($this->dataEncryptionKeyId)) {
            $serializer->serializeString(self::$SCHEMA_DATA_ENCRYPTION_KEY_ID, $this->dataEncryptionKeyId, 23);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerAlias,
            1 => $this->outpostArn,
            2 => $this->tags,
            3 => $this->storageTier,
            4 => $this->restoreExpiryTime,
            5 => $this->sseType,
            6 => $this->availabilityZone,
            7 => $this->transferType,
            8 => $this->completionDurationMinutes,
            9 => $this->completionTime,
            10 => $this->fullSnapshotSizeInBytes,
            11 => $this->associatedKmsKeys,
            12 => $this->snapshotId,
            13 => $this->volumeId,
            14 => $this->state,
            15 => $this->stateMessage,
            16 => $this->startTime,
            17 => $this->progress,
            18 => $this->ownerId,
            19 => $this->description,
            20 => $this->volumeSize,
            21 => $this->encrypted,
            22 => $this->kmsKeyId,
            23 => $this->dataEncryptionKeyId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerAlias,
            $this->outpostArn,
            $this->tags,
            $this->storageTier,
            $this->restoreExpiryTime,
            $this->sseType,
            $this->availabilityZone,
            $this->transferType,
            $this->completionDurationMinutes,
            $this->completionTime,
            $this->fullSnapshotSizeInBytes,
            $this->associatedKmsKeys,
            $this->snapshotId,
            $this->volumeId,
            $this->state,
            $this->stateMessage,
            $this->startTime,
            $this->progress,
            $this->ownerId,
            $this->description,
            $this->volumeSize,
            $this->encrypted,
            $this->kmsKeyId,
            $this->dataEncryptionKeyId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
