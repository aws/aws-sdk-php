<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Describes a disk image.
 */
final class DiskImage implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DiskImage';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_IMAGE;
    private static Schema $SCHEMA_VOLUME;

    /**
     * @param ?string $description A description of the disk image.
     * @param ?DiskImageDetail $image Information about the disk image.
     * @param ?VolumeDetail $volume Information about the volume.
     */
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?DiskImageDetail $image = null,
        public readonly ?VolumeDetail $volume = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::diskImage();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESCRIPTION = $m[0];
        self::$SCHEMA_IMAGE = $m[1];
        self::$SCHEMA_VOLUME = $m[2];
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
        if (isset($this->image)) {
            $serializer->serializeStruct(self::$SCHEMA_IMAGE, $this->image, 1);
        }
        if (isset($this->volume)) {
            $serializer->serializeStruct(self::$SCHEMA_VOLUME, $this->volume, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->description,
            1 => $this->image,
            2 => $this->volume,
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
            $this->image,
            $this->volume
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
