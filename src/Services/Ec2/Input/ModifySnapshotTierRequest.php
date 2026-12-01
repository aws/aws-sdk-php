<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\TargetStorageTier;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class ModifySnapshotTierRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ModifySnapshotTierRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SNAPSHOT_ID;
    private static Schema $SCHEMA_STORAGE_TIER;
    private static Schema $SCHEMA_DRY_RUN;

    public readonly ?TargetStorageTier $storageTier;

    /**
     * @param ?string $snapshotId The ID of the snapshot.
     * @param ?TargetStorageTier $storageTier The name of the storage tier. You must specify archive.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     */
    public function __construct(
        public readonly ?string $snapshotId = null,
        TargetStorageTier|string|null $storageTier = null,
        public readonly ?bool $dryRun = null
    ) {
        $this->storageTier = $storageTier === null || $storageTier instanceof TargetStorageTier ? $storageTier : TargetStorageTier::fromValue($storageTier);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::modifySnapshotTierRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SNAPSHOT_ID = $m[0];
        self::$SCHEMA_STORAGE_TIER = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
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
        if (isset($this->storageTier)) {
            $serializer->serializeString(self::$SCHEMA_STORAGE_TIER, $this->storageTier->value, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->snapshotId,
            1 => $this->storageTier,
            2 => $this->dryRun,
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
            $this->storageTier,
            $this->dryRun
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
