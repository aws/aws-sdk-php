<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Output;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\SnapshotTaskDetail;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ImportSnapshotResult implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportSnapshotResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_IMPORT_TASK_ID;
    private static Schema $SCHEMA_SNAPSHOT_TASK_DETAIL;
    private static Schema $SCHEMA_TAGS;

    /**
     * @param ?string $description A description of the import snapshot task.
     * @param ?string $importTaskId The ID of the import snapshot task.
     * @param ?SnapshotTaskDetail $snapshotTaskDetail Information about the import snapshot task.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $importTaskId = null,
        public readonly ?SnapshotTaskDetail $snapshotTaskDetail = null,
        public readonly ?array $tags = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importSnapshotResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_IMPORT_TASK_ID = $m[1];
        self::$SCHEMA_SNAPSHOT_TASK_DETAIL = $m[2];
        self::$SCHEMA_TAGS = $m[3];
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
        if (isset($this->importTaskId)) {
            $serializer->serializeString(self::$SCHEMA_IMPORT_TASK_ID, $this->importTaskId, 1);
        }
        if (isset($this->snapshotTaskDetail)) {
            $serializer->serializeStruct(self::$SCHEMA_SNAPSHOT_TASK_DETAIL, $this->snapshotTaskDetail, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->importTaskId,
            2 => $this->snapshotTaskDetail,
            3 => $this->tags,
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
            $this->importTaskId,
            $this->snapshotTaskDetail,
            $this->tags
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
