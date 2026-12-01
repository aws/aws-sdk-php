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
 * Contains information about the errors that occurred when disabling fast snapshot restores.
 */
final class DisableFastSnapshotRestoreErrorItem implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DisableFastSnapshotRestoreErrorItem';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_FAST_SNAPSHOT_RESTORE_STATE_ERRORS;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param list<\Aws\Services\Ec2\Shape\DisableFastSnapshotRestoreStateErrorItem>|null $fastSnapshotRestoreStateErrors
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        public readonly ?array $fastSnapshotRestoreStateErrors = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::disableFastSnapshotRestoreErrorItem();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_FAST_SNAPSHOT_RESTORE_STATE_ERRORS = $m[1];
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
        if (isset($this->fastSnapshotRestoreStateErrors)) {
            $serializer->serializeList(self::$SCHEMA_FAST_SNAPSHOT_RESTORE_STATE_ERRORS, $this->fastSnapshotRestoreStateErrors, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->fastSnapshotRestoreStateErrors,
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
            $this->fastSnapshotRestoreStateErrors
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
