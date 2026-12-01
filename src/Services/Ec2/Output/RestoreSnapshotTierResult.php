<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class RestoreSnapshotTierResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RestoreSnapshotTierResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_RESTORE_START_TIME;
    private static Schema $SCHEMA_RESTORE_DURATION;
    private static Schema $SCHEMA_IS_PERMANENT_RESTORE;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?float $restoreStartTime The date and time when the snapshot restore process started.
     * @param ?int $restoreDuration For temporary restores only. The number of days for which the archived snapshot is
     *        temporarily restored.
     * @param ?bool $isPermanentRestore Indicates whether the snapshot is permanently restored. true indicates a permanent
     *        restore. false indicates a temporary restore.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        public readonly ?float $restoreStartTime = null,
        public readonly ?int $restoreDuration = null,
        public readonly ?bool $isPermanentRestore = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::restoreSnapshotTierResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_RESTORE_START_TIME = $m[1];
        self::$SCHEMA_RESTORE_DURATION = $m[2];
        self::$SCHEMA_IS_PERMANENT_RESTORE = $m[3];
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
        if (isset($this->restoreStartTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RESTORE_START_TIME, $this->restoreStartTime, 1);
        }
        if (isset($this->restoreDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_RESTORE_DURATION, $this->restoreDuration, 2);
        }
        if (isset($this->isPermanentRestore)) {
            $serializer->serializeBoolean(self::$SCHEMA_IS_PERMANENT_RESTORE, $this->isPermanentRestore, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->restoreStartTime,
            2 => $this->restoreDuration,
            3 => $this->isPermanentRestore,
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
            $this->restoreStartTime,
            $this->restoreDuration,
            $this->isPermanentRestore
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
