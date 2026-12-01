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
 * The instance details to specify which volumes should be snapshotted.
 */
final class InstanceSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INSTANCE_ID;
    private static Schema $SCHEMA_EXCLUDE_BOOT_VOLUME;
    private static Schema $SCHEMA_EXCLUDE_DATA_VOLUME_IDS;

    /**
     * @param ?string $instanceId The instance to specify which volumes should be snapshotted.
     * @param ?bool $excludeBootVolume Excludes the root volume from being snapshotted.
     * @param list<string>|null $excludeDataVolumeIds
     */
    public function __construct(
        public readonly ?string $instanceId = null,
        public readonly ?bool $excludeBootVolume = null,
        public readonly ?array $excludeDataVolumeIds = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::instanceSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INSTANCE_ID = $m[0];
        self::$SCHEMA_EXCLUDE_BOOT_VOLUME = $m[1];
        self::$SCHEMA_EXCLUDE_DATA_VOLUME_IDS = $m[2];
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
        if (isset($this->instanceId)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_ID, $this->instanceId, 0);
        }
        if (isset($this->excludeBootVolume)) {
            $serializer->serializeBoolean(self::$SCHEMA_EXCLUDE_BOOT_VOLUME, $this->excludeBootVolume, 1);
        }
        if (isset($this->excludeDataVolumeIds)) {
            $serializer->serializeList(self::$SCHEMA_EXCLUDE_DATA_VOLUME_IDS, $this->excludeDataVolumeIds, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->instanceId,
            1 => $this->excludeBootVolume,
            2 => $this->excludeDataVolumeIds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->instanceId,
            $this->excludeBootVolume,
            $this->excludeDataVolumeIds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
