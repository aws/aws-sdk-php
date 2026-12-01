<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class RestoreSnapshotTierRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#RestoreSnapshotTierRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_TEMPORARY_RESTORE_DAYS;
    private static Schema $SCHEMA_PERMANENT_RESTORE;
    private static Schema $SCHEMA_DRY_RUN;

    /**
     * @param ?string $snapshotId The ID of the snapshot to restore.
     * @param ?int $temporaryRestoreDays Specifies the number of days for which to temporarily restore an archived snapshot.
     *        Required for temporary restores only. The snapshot will be automatically re-archived after this period. To
     *        temporarily restore an archived snapshot, specify the number of days and omit the PermanentRestore parameter
     * or set
     *        it to false.
     * @param ?bool $permanentRestore Indicates whether to permanently restore an archived snapshot. To permanently restore
     *        an archived snapshot, specify true and omit the RestoreSnapshotTierRequest$TemporaryRestoreDays parameter.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        public readonly ?int $temporaryRestoreDays = null,
        public readonly ?bool $permanentRestore = null,
        public readonly ?bool $dryRun = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::restoreSnapshotTierRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_TEMPORARY_RESTORE_DAYS = $m[1];
        self::$SCHEMA_PERMANENT_RESTORE = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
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
        if (isset($this->temporaryRestoreDays)) {
            $serializer->serializeInteger(self::$SCHEMA_TEMPORARY_RESTORE_DAYS, $this->temporaryRestoreDays, 1);
        }
        if (isset($this->permanentRestore)) {
            $serializer->serializeBoolean(self::$SCHEMA_PERMANENT_RESTORE, $this->permanentRestore, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->temporaryRestoreDays,
            2 => $this->permanentRestore,
            3 => $this->dryRun,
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
            $this->temporaryRestoreDays,
            $this->permanentRestore,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
