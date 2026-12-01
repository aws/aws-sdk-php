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
 * Information about a snapshot that is currently in the Recycle Bin.
 */
final class SnapshotRecycleBinInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#SnapshotRecycleBinInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_RECYCLE_BIN_ENTER_TIME;
    private static Schema $SCHEMA_RECYCLE_BIN_EXIT_TIME;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_VOLUME_ID;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?float $recycleBinEnterTime The date and time when the snapshot entered the Recycle Bin.
     * @param ?float $recycleBinExitTime The date and time when the snapshot is to be permanently deleted from the Recycle
     *        Bin.
     * @param ?string $description The description for the snapshot.
     * @param ?string $volumeId The ID of the volume from which the snapshot was created.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        public readonly ?float $recycleBinEnterTime = null,
        public readonly ?float $recycleBinExitTime = null,
        public readonly ?string $description = null,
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
        $s = Schemas::snapshotRecycleBinInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_RECYCLE_BIN_ENTER_TIME = $m[1];
        self::$SCHEMA_RECYCLE_BIN_EXIT_TIME = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_VOLUME_ID = $m[4];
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
        if (isset($this->recycleBinEnterTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RECYCLE_BIN_ENTER_TIME, $this->recycleBinEnterTime, 1);
        }
        if (isset($this->recycleBinExitTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_RECYCLE_BIN_EXIT_TIME, $this->recycleBinExitTime, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->volumeId)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_ID, $this->volumeId, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->recycleBinEnterTime,
            2 => $this->recycleBinExitTime,
            3 => $this->description,
            4 => $this->volumeId,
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
            $this->recycleBinEnterTime,
            $this->recycleBinExitTime,
            $this->description,
            $this->volumeId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
