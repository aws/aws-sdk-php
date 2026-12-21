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
 * The status information related to a Multi-Availability Zone volume.
 */
final class MultiAvailabilityZoneStatusDetails implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MultiAvailabilityZoneStatusDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPLICATION_DATA_STATE;
    private static Schema $SCHEMA_FAILOVER_READINESS;
    private static Schema $SCHEMA_CATCHUP_PROGRESS;
    private static Schema $SCHEMA_CATCHUP_TOTAL_BYTES;

    public readonly ?ReplicationDataState $replicationDataState;
    public readonly ?FailoverReadiness $failoverReadiness;

    /**
     * @param ?ReplicationDataState $replicationDataState The state of data replication between the active and standby
     *        replicas of the volume. Valid values: in-sync: The standby replica maintains the same data as the active
     * replica.
     *        catching-up: Replication has resumed and is catching up on data that was written to the active replica while
     * the
     *        volume was out-of-sync. out-of-sync: Replication has stopped and the volume was out-of-sync.
     * insufficient-data: There
     *        is not enough data to determine the replication data state.
     * @param ?FailoverReadiness $failoverReadiness The readiness of the volume to fail over to its standby Availability
     *        Zone. Failover readiness reflects both the health of the standby Availability Zone infrastructure and the data
     *        replication state. This value is based on the most recent metric view and might not reflect the real-time
     * state. If
     *        you need to fail over, call FailoverVolumes, which performs a real-time readiness check. Valid values: ready:
     * The
     *        volume can fail over to its standby Availability Zone. not-ready: The volume cannot fail over at this time.
     *        insufficient-data: There is not enough data to determine failover readiness.
     * @param ?int $catchupProgress When replicationDataState is catching-up, the data that was written to the active
     *        replica while the volume was out-of-sync is being replicated to the standby replica. This value is the
     * percentage of
     *        that data that has been replicated, from 0 to 100.
     * @param ?int $catchupTotalBytes When replicationDataState is catching-up, the total number of bytes that were written
     *        to the active replica while the volume was out-of-sync and must be replicated to the standby replica. This
     * value does
     *        not change during the catch-up. Use catchupProgress to monitor how much has been replicated.
     */
    public function __construct(
        ReplicationDataState|string|null $replicationDataState = null,
        FailoverReadiness|string|null $failoverReadiness = null,
        public readonly ?int $catchupProgress = null,
        public readonly ?int $catchupTotalBytes = null
    ) {
        $this->replicationDataState = $replicationDataState === null || $replicationDataState instanceof ReplicationDataState ? $replicationDataState : ReplicationDataState::fromValue($replicationDataState);
        $this->failoverReadiness = $failoverReadiness === null || $failoverReadiness instanceof FailoverReadiness ? $failoverReadiness : FailoverReadiness::fromValue($failoverReadiness);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::multiAvailabilityZoneStatusDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPLICATION_DATA_STATE = $m[0];
        self::$SCHEMA_FAILOVER_READINESS = $m[1];
        self::$SCHEMA_CATCHUP_PROGRESS = $m[2];
        self::$SCHEMA_CATCHUP_TOTAL_BYTES = $m[3];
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
        if (isset($this->replicationDataState)) {
            $serializer->serializeString(self::$SCHEMA_REPLICATION_DATA_STATE, $this->replicationDataState->value, 0);
        }
        if (isset($this->failoverReadiness)) {
            $serializer->serializeString(self::$SCHEMA_FAILOVER_READINESS, $this->failoverReadiness->value, 1);
        }
        if (isset($this->catchupProgress)) {
            $serializer->serializeInteger(self::$SCHEMA_CATCHUP_PROGRESS, $this->catchupProgress, 2);
        }
        if (isset($this->catchupTotalBytes)) {
            $serializer->serializeInteger(self::$SCHEMA_CATCHUP_TOTAL_BYTES, $this->catchupTotalBytes, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->replicationDataState,
            1 => $this->failoverReadiness,
            2 => $this->catchupProgress,
            3 => $this->catchupTotalBytes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->replicationDataState,
            $this->failoverReadiness,
            $this->catchupProgress,
            $this->catchupTotalBytes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
