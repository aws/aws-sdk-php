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
 * Describes an EBS volume for a Scheduled Instance.
 */
final class ScheduledInstancesEbs implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ScheduledInstancesEbs';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DELETE_ON_TERMINATION;
    private static Schema $SCHEMA_ENCRYPTED;
    private static Schema $SCHEMA_IOPS;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_VOLUME_SIZE;
    private static Schema $SCHEMA_VOLUME_TYPE;

    /**
     * @param ?bool $deleteOnTermination Indicates whether the volume is deleted on instance termination.
     * @param ?bool $encrypted Indicates whether the volume is encrypted. You can attached encrypted volumes only to
     *        instances that support them.
     * @param ?int $iops The number of I/O operations per second (IOPS) to provision for a gp3, io1, or io2 volume.
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?int $volumeSize The size of the volume, in GiB. Default: If you're creating the volume from a snapshot and
     *        don't specify a volume size, the default is the snapshot size.
     * @param ?string $volumeType The volume type. Default: gp2
     */
    public function __construct(
        public readonly ?bool $deleteOnTermination = null,
        public readonly ?bool $encrypted = null,
        public readonly ?int $iops = null,
        public readonly ?string $snapshotId = null,
        public readonly ?int $volumeSize = null,
        public readonly ?string $volumeType = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::scheduledInstancesEbs();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DELETE_ON_TERMINATION = $m[0];
        self::$SCHEMA_ENCRYPTED = $m[1];
        self::$SCHEMA_IOPS = $m[2];
        self::$SCHEMA_SNAPSHOT_ID = $m[3];
        self::$SCHEMA_VOLUME_SIZE = $m[4];
        self::$SCHEMA_VOLUME_TYPE = $m[5];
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
        if (isset($this->deleteOnTermination)) {
            $serializer->serializeBoolean(self::$SCHEMA_DELETE_ON_TERMINATION, $this->deleteOnTermination, 0);
        }
        if (isset($this->encrypted)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENCRYPTED, $this->encrypted, 1);
        }
        if (isset($this->iops)) {
            $serializer->serializeInteger(self::$SCHEMA_IOPS, $this->iops, 2);
        }
        if (isset($this->snapshotId)) {
            $serializer->serializeString(self::$SCHEMA_SNAPSHOT_ID, $this->snapshotId, 3);
        }
        if (isset($this->volumeSize)) {
            $serializer->serializeInteger(self::$SCHEMA_VOLUME_SIZE, $this->volumeSize, 4);
        }
        if (isset($this->volumeType)) {
            $serializer->serializeString(self::$SCHEMA_VOLUME_TYPE, $this->volumeType, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deleteOnTermination,
            1 => $this->encrypted,
            2 => $this->iops,
            3 => $this->snapshotId,
            4 => $this->volumeSize,
            5 => $this->volumeType,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deleteOnTermination,
            $this->encrypted,
            $this->iops,
            $this->snapshotId,
            $this->volumeSize,
            $this->volumeType
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
