<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\LockMode;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class LockSnapshotRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#LockSnapshotRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_LOCK_MODE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_COOL_OFF_PERIOD;
    private static Schema $SCHEMA_LOCK_DURATION;
    private static Schema $SCHEMA_EXPIRATION_DATE;

    public readonly ?LockMode $lockMode;

    /**
     * @param ?string $snapshotId The ID of the snapshot to lock.
     * @param ?LockMode $lockMode The mode in which to lock the snapshot. Specify one of the following: governance - Locks
     *        the snapshot in governance mode. Snapshots locked in governance mode can't be deleted until one of the
     * following
     *        conditions are met: The lock duration expires. The snapshot is unlocked by a user with the appropriate
     * permissions.
     *        Users with the appropriate IAM permissions can unlock the snapshot, increase or decrease the lock duration,
     * and
     *        change the lock mode to compliance at any time. If you lock a snapshot in governance mode, omit CoolOffPeriod.
     *        compliance - Locks the snapshot in compliance mode. Snapshots locked in compliance mode can't be unlocked by
     * any
     *        user. They can be deleted only after the lock duration expires. Users can't decrease the lock duration or
     * change the
     *        lock mode to governance. However, users with appropriate IAM permissions can increase the lock duration at any
     * time.
     *        If you lock a snapshot in compliance mode, you can optionally specify CoolOffPeriod.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?int $coolOffPeriod The cooling-off period during which you can unlock the snapshot or modify the lock
     *        settings after locking the snapshot in compliance mode, in hours. After the cooling-off period expires, you
     * can't
     *        unlock or delete the snapshot, decrease the lock duration, or change the lock mode. You can increase the lock
     *        duration after the cooling-off period expires. The cooling-off period is optional when locking a snapshot in
     *        compliance mode. If you are locking the snapshot in governance mode, omit this parameter. To lock the snapshot
     * in
     *        compliance mode immediately without a cooling-off period, omit this parameter. If you are extending the lock
     * duration
     *        for a snapshot that is locked in compliance mode after the cooling-off period has expired, omit this
     * parameter. If
     *        you specify a cooling-period in a such a request, the request fails. Allowed values: Min 1, max 72.
     * @param ?int $lockDuration The period of time for which to lock the snapshot, in days. The snapshot lock will
     *        automatically expire after this period lapses. You must specify either this parameter or ExpirationDate, but
     * not
     *        both. Allowed values: Min: 1, max 36500
     * @param ?float $expirationDate The date and time at which the snapshot lock is to automatically expire, in the UTC
     *        time zone (YYYY-MM-DDThh:mm:ss.sssZ). You must specify either this parameter or LockDuration, but not both.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        LockMode|string|null $lockMode = null,
        public readonly ?bool $dryRun = null,
        public readonly ?int $coolOffPeriod = null,
        public readonly ?int $lockDuration = null,
        public readonly ?float $expirationDate = null
    ) {
        $this->lockMode = $lockMode === null || $lockMode instanceof LockMode ? $lockMode : LockMode::fromValue($lockMode);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::lockSnapshotRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_LOCK_MODE = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_COOL_OFF_PERIOD = $m[3];
        self::$SCHEMA_LOCK_DURATION = $m[4];
        self::$SCHEMA_EXPIRATION_DATE = $m[5];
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
        if (isset($this->lockMode)) {
            $serializer->serializeString(self::$SCHEMA_LOCK_MODE, $this->lockMode->value, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->coolOffPeriod)) {
            $serializer->serializeInteger(self::$SCHEMA_COOL_OFF_PERIOD, $this->coolOffPeriod, 3);
        }
        if (isset($this->lockDuration)) {
            $serializer->serializeInteger(self::$SCHEMA_LOCK_DURATION, $this->lockDuration, 4);
        }
        if (isset($this->expirationDate)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPIRATION_DATE, $this->expirationDate, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->lockMode,
            2 => $this->dryRun,
            3 => $this->coolOffPeriod,
            4 => $this->lockDuration,
            5 => $this->expirationDate,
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
            $this->lockMode,
            $this->dryRun,
            $this->coolOffPeriod,
            $this->lockDuration,
            $this->expirationDate
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
