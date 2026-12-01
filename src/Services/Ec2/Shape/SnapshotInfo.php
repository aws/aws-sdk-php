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
 * Information about a snapshot.
 */
final class SnapshotInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SnapshotInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_VOLUME_ID;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_VOLUME_SIZE;
    private static Schema $SCHEMA_START_TIME;
    private static Schema $SCHEMA_PROGRESS;
    private static Schema $SCHEMA_OWNER_ID;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_OUTPOST_ARN;
    private static Schema $SCHEMA_SSE_TYPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;

    public readonly ?SnapshotState $state;
    public readonly ?SSEType $sseType;

    /**
     * @param ?string $description Description specified by the CreateSnapshotRequest that has been applied to all
     *        snapshots.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?bool $encrypted Indicates whether the snapshot is encrypted.
     * @param ?string $volumeId Source volume from which this snapshot was created.
     * @param ?SnapshotState $state Current state of the snapshot.
     * @param ?int $volumeSize Size of the volume from which this snapshot was created.
     * @param ?float $startTime Time this snapshot was started. This is the same for all snapshots initiated by the same
     *        request.
     * @param ?string $progress Progress this snapshot has made towards completing.
     * @param ?string $ownerId Account id used when creating this snapshot.
     * @param ?string $snapshotId Snapshot id that can be used to describe this snapshot.
     * @param ?string $outpostArn The ARN of the Outpost on which the snapshot is stored. For more information, see Amazon
     *        EBS local snapshots on Outposts in the Amazon EBS User Guide.
     * @param ?SSEType $sseType Reserved for future use.
     * @param ?string $availabilityZone The Availability Zone or Local Zone of the snapshots. For example, us-west-1a
     *        (Availability Zone) or us-west-2-lax-1a (Local Zone).
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?array $tags = null,
        public readonly ?bool $encrypted = null,
        public readonly ?string $volumeId = null,
        SnapshotState|string|null $state = null,
        public readonly ?int $volumeSize = null,
        public readonly ?float $startTime = null,
        public readonly ?string $progress = null,
        public readonly ?string $ownerId = null,
        public readonly ?string $snapshotId = null,
        public readonly ?string $outpostArn = null,
        SSEType|string|null $sseType = null,
        public readonly ?string $availabilityZone = null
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
        $s = Schemas::snapshotInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_TAGS = $m[1];
        self::$SCHEMA_ENCRYPTED = $m[2];
        self::$SCHEMA_VOLUME_ID = $m[3];
        self::$SCHEMA_STATE = $m[4];
        self::$SCHEMA_VOLUME_SIZE = $m[5];
        self::$SCHEMA_START_TIME = $m[6];
        self::$SCHEMA_PROGRESS = $m[7];
        self::$SCHEMA_OWNER_ID = $m[8];
        self::$SCHEMA_SNAPSHOT_ID = $m[9];
        self::$SCHEMA_OUTPOST_ARN = $m[10];
        self::$SCHEMA_SSE_TYPE = $m[11];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[12];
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
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 0);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 1);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 2);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 3);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 4);
        }
        if (isset($this->volumeSize)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_SIZE, $this->volumeSize, 5);
        }
        if (isset($this->startTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIME, $this->startTime, 6);
        }
        if (isset($this->progress)) {
            $serializer->serializeString(self::$SCHEMA_PROGRESS, $this->progress, 7);
        }
        if (isset($this->ownerId)) {
            $serializer->serializeString(self::$SCHEMA_OWNER_ID, $this->ownerId, 8);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 9);
        }
        if (isset($this->outpostArn)) {
            $serializer->serializeString(self::$SCHEMA_OUTPOST_ARN, $this->outpostArn, 10);
        }
        if (isset($this->sseType)) {
            $serializer->serializeString(self::$SCHEMA_SSE_TYPE, $this->sseType->value, 11);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 12);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->tags,
            2 => $this->encrypted,
            3 => $this->volumeId,
            4 => $this->state,
            5 => $this->volumeSize,
            6 => $this->startTime,
            7 => $this->progress,
            8 => $this->ownerId,
            9 => $this->snapshotId,
            10 => $this->outpostArn,
            11 => $this->sseType,
            12 => $this->availabilityZone,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->description,
            $this->tags,
            $this->encrypted,
            $this->volumeId,
            $this->state,
            $this->volumeSize,
            $this->startTime,
            $this->progress,
            $this->ownerId,
            $this->snapshotId,
            $this->outpostArn,
            $this->sseType,
            $this->availabilityZone
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
