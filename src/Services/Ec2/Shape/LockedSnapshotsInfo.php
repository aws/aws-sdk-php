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
 * Information about a locked snapshot.
 */
final class LockedSnapshotsInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LockedSnapshotsInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_LOCK_STATE;
    private static Schema $SCHEMA_LOCK_DURATION;
    private static Schema $SCHEMA_COOL_OFF_PERIOD;
    private static Schema $SCHEMA_COOL_OFF_PERIOD_EXPIRES_ON;
    private static Schema $SCHEMA_LOCK_CREATED_ON;
    private static Schema $SCHEMA_LOCK_DURATION_START_TIME;
    private static Schema $SCHEMA_LOCK_EXPIRES_ON;

    public readonly ?LockState $lockState;

    /**
     * @param ?string $ownerId The account ID of the Amazon Web Services account that owns the snapshot.
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?LockState $lockState The state of the snapshot lock. Valid states include: compliance-cooloff - The snapshot
     *        has been locked in compliance mode but it is still within the cooling-off period. The snapshot can't be
     * deleted, but
     *        it can be unlocked and the lock settings can be modified by users with appropriate permissions. governance -
     * The
     *        snapshot is locked in governance mode. The snapshot can't be deleted, but it can be unlocked and the lock
     * settings
     *        can be modified by users with appropriate permissions. compliance - The snapshot is locked in compliance mode
     * and the
     *        cooling-off period has expired. The snapshot can't be unlocked or deleted. The lock duration can only be
     * increased by
     *        users with appropriate permissions. expired - The snapshot was locked in compliance or governance mode but the
     * lock
     *        duration has expired. The snapshot is not locked and can be deleted.
     * @param ?int $lockDuration The period of time for which the snapshot is locked, in days.
     * @param ?int $coolOffPeriod The compliance mode cooling-off period, in hours.
     * @param ?float $coolOffPeriodExpiresOn The date and time at which the compliance mode cooling-off period expires, in
     *        the UTC time zone (YYYY-MM-DDThh:mm:ss.sssZ).
     * @param ?float $lockCreatedOn The date and time at which the snapshot was locked, in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ).
     * @param ?float $lockDurationStartTime The date and time at which the lock duration started, in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ). If you lock a snapshot that is in the pending state, the lock duration starts only
     * once
     *        the snapshot enters the completed state.
     * @param ?float $lockExpiresOn The date and time at which the lock will expire, in the UTC time zone
     *        (YYYY-MM-DDThh:mm:ss.sssZ).
     */
    public function __construct(
        public readonly ?string $ownerId = null,
        public readonly ?string $snapshotId = null,
        LockState|string|null $lockState = null,
        public readonly ?int $lockDuration = null,
        public readonly ?int $coolOffPeriod = null,
        public readonly ?float $coolOffPeriodExpiresOn = null,
        public readonly ?float $lockCreatedOn = null,
        public readonly ?float $lockDurationStartTime = null,
        public readonly ?float $lockExpiresOn = null
    ) {
        $this->lockState = $lockState === null || $lockState instanceof LockState ? $lockState : LockState::fromValue($lockState);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::lockedSnapshotsInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OWNER_ID = $m[0];
        self::$SCHEMA_SNAPSHOT_ID = $m[1];
        self::$SCHEMA_LOCK_STATE = $m[2];
        self::$SCHEMA_LOCK_DURATION = $m[3];
        self::$SCHEMA_COOL_OFF_PERIOD = $m[4];
        self::$SCHEMA_COOL_OFF_PERIOD_EXPIRES_ON = $m[5];
        self::$SCHEMA_LOCK_CREATED_ON = $m[6];
        self::$SCHEMA_LOCK_DURATION_START_TIME = $m[7];
        self::$SCHEMA_LOCK_EXPIRES_ON = $m[8];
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
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 0);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 1);
        }
        if (isset($this->lockState)) {
            $serializer->serializeString(self::$SCHEMA_LOCK_STATE, $this->lockState->value, 2);
        }
        if (isset($this->lockDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_LOCK_DURATION, $this->lockDuration, 3);
        }
        if (isset($this->coolOffPeriod)) {
            $serializer->serializeInteger(self::$SCHEMA_COOL_OFF_PERIOD, $this->coolOffPeriod, 4);
        }
        if (isset($this->coolOffPeriodExpiresOn)) {
            $serializer->serializeTimestamp(self::$SCHEMA_COOL_OFF_PERIOD_EXPIRES_ON, $this->coolOffPeriodExpiresOn, 5);
        }
        if (isset($this->lockCreatedOn)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LOCK_CREATED_ON, $this->lockCreatedOn, 6);
        }
        if (isset($this->lockDurationStartTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LOCK_DURATION_START_TIME, $this->lockDurationStartTime, 7);
        }
        if (isset($this->lockExpiresOn)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LOCK_EXPIRES_ON, $this->lockExpiresOn, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->ownerId,
            1 => $this->snapshotId,
            2 => $this->lockState,
            3 => $this->lockDuration,
            4 => $this->coolOffPeriod,
            5 => $this->coolOffPeriodExpiresOn,
            6 => $this->lockCreatedOn,
            7 => $this->lockDurationStartTime,
            8 => $this->lockExpiresOn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->ownerId,
            $this->snapshotId,
            $this->lockState,
            $this->lockDuration,
            $this->coolOffPeriod,
            $this->coolOffPeriodExpiresOn,
            $this->lockCreatedOn,
            $this->lockDurationStartTime,
            $this->lockExpiresOn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
