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
 * Describes an import volume task.
 */
final class ImportVolumeTaskDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportVolumeTaskDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_BYTES_CONVERTED;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_IMAGE;
    private static Schema $SCHEMA_VOLUME;

    /**
     * @param ?string $availabilityZone The Availability Zone where the resulting volume will reside.
     * @param ?string $availabilityZoneId The ID of the Availability Zone where the resulting volume will reside.
     * @param ?int $bytesConverted The number of bytes converted so far.
     * @param ?string $description The description you provided when starting the import volume task.
     * @param ?DiskImageDescription $image The image.
     * @param ?DiskImageVolumeDescription $volume The volume.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?int $bytesConverted = null,
        public readonly ?string $description = null,
        public readonly ?DiskImageDescription $image = null,
        public readonly ?DiskImageVolumeDescription $volume = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importVolumeTaskDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[1];
        self::$SCHEMA_BYTES_CONVERTED = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
        self::$SCHEMA_IMAGE = $m[4];
        self::$SCHEMA_VOLUME = $m[5];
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
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 0);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 1);
        }
        if (isset($this->bytesConverted)) {
            $serializer->serializeInteger(self::$SCHEMA_BYTES_CONVERTED, $this->bytesConverted, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
        if (isset($this->image)) {
            $serializer->serializeStruct(self::$SCHEMA_IMAGE, $this->image, 4);
        }
        if (isset($this->volume)) {
            $serializer->serializeStruct(self::$SCHEMA_VOLUME, $this->volume, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->availabilityZoneId,
            2 => $this->bytesConverted,
            3 => $this->description,
            4 => $this->image,
            5 => $this->volume,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->availabilityZone,
            $this->availabilityZoneId,
            $this->bytesConverted,
            $this->description,
            $this->image,
            $this->volume
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
