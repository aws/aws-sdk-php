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
 * Provides information about a snapshot's storage tier.
 */
final class SnapshotTierStatus implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SnapshotTierStatus';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_STORAGE_TIER;
    private static Schema $SCHEMA_LAST_TIERING_START_TIME;
    private static Schema $SCHEMA_LAST_TIERING_PROGRESS;
    private static Schema $SCHEMA_LAST_TIERING_OPERATION_STATUS;
    private static Schema $SCHEMA_LAST_TIERING_OPERATION_STATUS_DETAIL;
    private static Schema $SCHEMA_ARCHIVAL_COMPLETE_TIME;
    private static Schema $SCHEMA_RESTORE_EXPIRY_TIME;

    public readonly ?SnapshotState $status;
    public readonly ?StorageTier $storageTier;
    public readonly ?TieringOperationStatus $lastTieringOperationStatus;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?string $volumeId The ID of the volume from which the snapshot was created.
     * @param ?SnapshotState $status The state of the snapshot.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the snapshot.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?StorageTier $storageTier The storage tier in which the snapshot is stored. standard indicates that the
     *        snapshot is stored in the standard snapshot storage tier and that it is ready for use. archive indicates that
     * the
     *        snapshot is currently archived and that it must be restored before it can be used.
     * @param ?float $lastTieringStartTime The date and time when the last archive or restore process was started.
     * @param ?int $lastTieringProgress The progress of the last archive or restore process, as a percentage.
     * @param ?TieringOperationStatus $lastTieringOperationStatus The status of the last archive or restore process.
     * @param ?string $lastTieringOperationStatusDetail A message describing the status of the last archive or restore
     *        process.
     * @param ?float $archivalCompleteTime The date and time when the last archive process was completed.
     * @param ?float $restoreExpiryTime Only for archived snapshots that are temporarily restored. Indicates the date and
     *        time when a temporarily restored snapshot will be automatically re-archived.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        public readonly ?string $volumeId = null,
        SnapshotState|string|null $status = null,
        public readonly ?string $ownerId = null,
        public readonly ?array $tags = null,
        StorageTier|string|null $storageTier = null,
        public readonly ?float $lastTieringStartTime = null,
        public readonly ?int $lastTieringProgress = null,
        TieringOperationStatus|string|null $lastTieringOperationStatus = null,
        public readonly ?string $lastTieringOperationStatusDetail = null,
        public readonly ?float $archivalCompleteTime = null,
        public readonly ?float $restoreExpiryTime = null
    ) {
        $this->status = $status === null || $status instanceof SnapshotState ? $status : SnapshotState::fromValue($status);
        $this->storageTier = $storageTier === null || $storageTier instanceof StorageTier ? $storageTier : StorageTier::fromValue($storageTier);
        $this->lastTieringOperationStatus = $lastTieringOperationStatus === null || $lastTieringOperationStatus instanceof TieringOperationStatus ? $lastTieringOperationStatus : TieringOperationStatus::fromValue($lastTieringOperationStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::snapshotTierStatus();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_VOLUME_ID = $m[1];
        self::$SCHEMA_STATUS = $m[2];
        self::$SCHEMA_OWNER_ID = $m[3];
        self::$SCHEMA_TAGS = $m[4];
        self::$SCHEMA_STORAGE_TIER = $m[5];
        self::$SCHEMA_LAST_TIERING_START_TIME = $m[6];
        self::$SCHEMA_LAST_TIERING_PROGRESS = $m[7];
        self::$SCHEMA_LAST_TIERING_OPERATION_STATUS = $m[8];
        self::$SCHEMA_LAST_TIERING_OPERATION_STATUS_DETAIL = $m[9];
        self::$SCHEMA_ARCHIVAL_COMPLETE_TIME = $m[10];
        self::$SCHEMA_RESTORE_EXPIRY_TIME = $m[11];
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
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 0);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 1);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 2);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 3);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 4);
        }
        if (isset($this->storageTier)) {
            $serializer->serializeString(self::$SCHEMA_STORAGE_TIER, $this->storageTier->value, 5);
        }
        if (isset($this->lastTieringStartTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_TIERING_START_TIME, $this->lastTieringStartTime, 6);
        }
        if (isset($this->lastTieringProgress)) {
            $serializer->serializeInteger(self::$SCHEMA_LAST_TIERING_PROGRESS, $this->lastTieringProgress, 7);
        }
        if (isset($this->lastTieringOperationStatus)) {
            $serializer->serializeString(self::$SCHEMA_LAST_TIERING_OPERATION_STATUS, $this->lastTieringOperationStatus->value, 8);
        }
        if (isset($this->lastTieringOperationStatusDetail)) {
            $serializer->serializeString(self::$SCHEMA_LAST_TIERING_OPERATION_STATUS_DETAIL, $this->lastTieringOperationStatusDetail, 9);
        }
        if (isset($this->archivalCompleteTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ARCHIVAL_COMPLETE_TIME, $this->archivalCompleteTime, 10);
        }
        if (isset($this->restoreExpiryTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESTORE_EXPIRY_TIME, $this->restoreExpiryTime, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->volumeId,
            2 => $this->status,
            3 => $this->ownerId,
            4 => $this->tags,
            5 => $this->storageTier,
            6 => $this->lastTieringStartTime,
            7 => $this->lastTieringProgress,
            8 => $this->lastTieringOperationStatus,
            9 => $this->lastTieringOperationStatusDetail,
            10 => $this->archivalCompleteTime,
            11 => $this->restoreExpiryTime,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->snapshotId,
            $this->volumeId,
            $this->status,
            $this->ownerId,
            $this->tags,
            $this->storageTier,
            $this->lastTieringStartTime,
            $this->lastTieringProgress,
            $this->lastTieringOperationStatus,
            $this->lastTieringOperationStatusDetail,
            $this->archivalCompleteTime,
            $this->restoreExpiryTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
