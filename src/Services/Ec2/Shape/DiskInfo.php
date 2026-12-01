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
 * Describes a disk.
 */
final class DiskInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DiskInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SIZE_IN_GB;
    private static Schema $SCHEMA_COUNT;
    private static Schema $SCHEMA_TYPE;

    public readonly ?DiskType $type;

    /**
     * @param ?int $sizeInGB The size of the disk in GB.
     * @param ?int $count The number of disks with this configuration.
     * @param ?DiskType $type The type of disk.
     */
    public function __construct(
        public readonly ?int $sizeInGB = null,
        public readonly ?int $count = null,
        DiskType|string|null $type = null
    ) {
        $this->type = $type === null || $type instanceof DiskType ? $type : DiskType::fromValue($type);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::diskInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SIZE_IN_GB = $m[0];
        self::$SCHEMA_COUNT = $m[1];
        self::$SCHEMA_TYPE = $m[2];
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
        if (isset($this->sizeInGB)) {
            $serializer->serializeInteger(self::$SCHEMA_SIZE_IN_GB, $this->sizeInGB, 0);
        }
        if (isset($this->count)) {
            $serializer->serializeInteger(self::$SCHEMA_COUNT, $this->count, 1);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sizeInGB,
            1 => $this->count,
            2 => $this->type,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sizeInGB,
            $this->count,
            $this->type
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
