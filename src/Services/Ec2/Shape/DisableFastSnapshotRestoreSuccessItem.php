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
 * Describes fast snapshot restores that were successfully disabled.
 */
final class DisableFastSnapshotRestoreSuccessItem implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisableFastSnapshotRestoreSuccessItem';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_TRANSITION_REASON;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_OWNER_ALIAS;
    private static Schema $SCHEMA_ENABLING_TIME;
    private static Schema $SCHEMA_OPTIMIZING_TIME;
    private static Schema $SCHEMA_ENABLED_TIME;
    private static Schema $SCHEMA_DISABLING_TIME;
    private static Schema $SCHEMA_DISABLED_TIME;

    public readonly ?FastSnapshotRestoreStateCode $state;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?string $availabilityZone The Availability Zone.
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     * @param ?FastSnapshotRestoreStateCode $state The state of fast snapshot restores for the snapshot.
     * @param ?string $stateTransitionReason The reason for the state transition. The possible values are as follows:
     *        Client.UserInitiated - The state successfully transitioned to enabling or disabling. Client.UserInitiated -
     * Lifecycle
     *        state transition - The state successfully transitioned to optimizing, enabled, or disabled.
     * @param ?string $ownerId The ID of the Amazon Web Services account that enabled fast snapshot restores on the
     *        snapshot.
     * @param ?string $ownerAlias The Amazon Web Services owner alias that enabled fast snapshot restores on the snapshot.
     *        This is intended for future use.
     * @param ?float $enablingTime The time at which fast snapshot restores entered the enabling state.
     * @param ?float $optimizingTime The time at which fast snapshot restores entered the optimizing state.
     * @param ?float $enabledTime The time at which fast snapshot restores entered the enabled state.
     * @param ?float $disablingTime The time at which fast snapshot restores entered the disabling state.
     * @param ?float $disabledTime The time at which fast snapshot restores entered the disabled state.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        FastSnapshotRestoreStateCode|string|null $state = null,
        public readonly ?string $stateTransitionReason = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $ownerAlias = null,
        public readonly ?float $enablingTime = null,
        public readonly ?float $optimizingTime = null,
        public readonly ?float $enabledTime = null,
        public readonly ?float $disablingTime = null,
        public readonly ?float $disabledTime = null
    ) {
        $this->state = $state === null || $state instanceof FastSnapshotRestoreStateCode ? $state : FastSnapshotRestoreStateCode::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disableFastSnapshotRestoreSuccessItem();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[2];
        self::$SCHEMA_STATE = $m[3];
        self::$SCHEMA_STATE_TRANSITION_REASON = $m[4];
        self::$SCHEMA_OWNER_ID = $m[5];
        self::$SCHEMA_OWNER_ALIAS = $m[6];
        self::$SCHEMA_ENABLING_TIME = $m[7];
        self::$SCHEMA_OPTIMIZING_TIME = $m[8];
        self::$SCHEMA_ENABLED_TIME = $m[9];
        self::$SCHEMA_DISABLING_TIME = $m[10];
        self::$SCHEMA_DISABLED_TIME = $m[11];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 1);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 2);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 3);
        }
        if (isset($this->stateTransitionReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_TRANSITION_REASON, $this->stateTransitionReason, 4);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 5);
        }
        if (isset($this->ownerAlias)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ALIAS, $this->ownerAlias, 6);
        }
        if (isset($this->enablingTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ENABLING_TIME, $this->enablingTime, 7);
        }
        if (isset($this->optimizingTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_OPTIMIZING_TIME, $this->optimizingTime, 8);
        }
        if (isset($this->enabledTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_ENABLED_TIME, $this->enabledTime, 9);
        }
        if (isset($this->disablingTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_DISABLING_TIME, $this->disablingTime, 10);
        }
        if (isset($this->disabledTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_DISABLED_TIME, $this->disabledTime, 11);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->availabilityZone,
            2 => $this->availabilityZoneId,
            3 => $this->state,
            4 => $this->stateTransitionReason,
            5 => $this->ownerId,
            6 => $this->ownerAlias,
            7 => $this->enablingTime,
            8 => $this->optimizingTime,
            9 => $this->enabledTime,
            10 => $this->disablingTime,
            11 => $this->disabledTime,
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
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->state,
            $this->stateTransitionReason,
            $this->ownerId,
            $this->ownerAlias,
            $this->enablingTime,
            $this->optimizingTime,
            $this->enabledTime,
            $this->disablingTime,
            $this->disabledTime
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
