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
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class RestoreSnapshotFromRecycleBinResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RestoreSnapshotFromRecycleBinResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_VOLUME_SIZE;
    private static Schema $SCHEMA_SSE_TYPE;

    public readonly ?SnapshotState $state;
    public readonly ?SSEType $sseType;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?string $outpostArn The ARN of the Outpost on which the snapshot is stored. For more information, see Amazon
     *        EBS local snapshots on Outposts in the Amazon EBS User Guide.
     * @param ?string $description The description for the snapshot.
     * @param ?bool $encrypted Indicates whether the snapshot is encrypted.
     * @param ?string $ownerId The ID of the Amazon Web Services account that owns the EBS snapshot.
     * @param ?string $progress The progress of the snapshot, as a percentage.
     * @param ?float $startTime The time stamp when the snapshot was initiated.
     * @param ?SnapshotState $state The state of the snapshot.
     * @param ?string $volumeId The ID of the volume that was used to create the snapshot.
     * @param ?int $volumeSize The size of the volume, in GiB.
     * @param ?SSEType $sseType Reserved for future use.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        public readonly ?string $outpostArn = null,
        public readonly ?string $description = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $progress = null,
        public readonly ?float $startTime = null,
        SnapshotState|string|null $state = null,
        public readonly ?string $volumeId = null,
        public readonly ?int $volumeSize = null,
        SSEType|string|null $sseType = null
    ) {
        $this->state = $state === null || $state instanceof SnapshotState ? $state : SnapshotState::fromValue($state);
        $this->sseType = $sseType === null || $sseType instanceof SSEType ? $sseType : SSEType::fromValue($sseType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::restoreSnapshotFromRecycleBinResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_OUTPOST_ARN = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_ENCRYPTED = $m[3];
        self::$SCHEMA_OWNER_ID = $m[4];
        self::$SCHEMA_PROGRESS = $m[5];
        self::$SCHEMA_START_TIME = $m[6];
        self::$SCHEMA_STATE = $m[7];
        self::$SCHEMA_VOLUME_ID = $m[8];
        self::$SCHEMA_VOLUME_SIZE = $m[9];
        self::$SCHEMA_SSE_TYPE = $m[10];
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
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 3);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 4);
        }
        if (isset($this->progress)) {
            $serializer->serializeString(self::$SCHEMA_PROGRESS, $this->progress, 5);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 6);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 7);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 8);
        }
        if (isset($this->volumeSize)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_SIZE, $this->volumeSize, 9);
        }
        if (isset($this->sseType)) {
            $serializer->serializeString(self::$SCHEMA_SSE_TYPE, $this->sseType->value, 10);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->outpostArn,
            2 => $this->description,
            3 => $this->encrypted,
            4 => $this->ownerId,
            5 => $this->progress,
            6 => $this->startTime,
            7 => $this->state,
            8 => $this->volumeId,
            9 => $this->volumeSize,
            10 => $this->sseType,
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
            $this->outpostArn,
            $this->description,
            $this->encrypted,
            $this->ownerId,
            $this->progress,
            $this->startTime,
            $this->state,
            $this->volumeId,
            $this->volumeSize,
            $this->sseType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
