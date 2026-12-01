<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\DiskImageDetail;
use Aws\Services\Ec2\Shape\VolumeDetail;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class ImportVolumeRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ImportVolumeRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_IMAGE;
    private static Schema $SCHEMA_VOLUME;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_DESCRIPTION;

    /**
     * @param ?DiskImageDetail $image The disk image.
     * @param ?VolumeDetail $volume The volume size.
     * @param ?string $availabilityZoneId The ID of the Availability Zone for the resulting EBS volume. Either
     *        AvailabilityZone or AvailabilityZoneId must be specified, but not both.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $availabilityZone The Availability Zone for the resulting EBS volume. Either AvailabilityZone or
     *        AvailabilityZoneId must be specified, but not both.
     * @param ?string $description A description of the volume.
     */
    public function __construct(
        public readonly ?DiskImageDetail $image = null,
        public readonly ?VolumeDetail $volume = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $description = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::importVolumeRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_IMAGE = $m[0];
        self::$SCHEMA_VOLUME = $m[1];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[4];
        self::$SCHEMA_DESCRIPTION = $m[5];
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
        if (isset($this->image)) {
            $serializer->serializeStruct(self::$SCHEMA_IMAGE, $this->image, 0);
        }
        if (isset($this->volume)) {
            $serializer->serializeStruct(self::$SCHEMA_VOLUME, $this->volume, 1);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 4);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->image,
            1 => $this->volume,
            2 => $this->availabilityZoneId,
            3 => $this->dryRun,
            4 => $this->availabilityZone,
            5 => $this->description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->image,
            $this->volume,
            $this->availabilityZoneId,
            $this->dryRun,
            $this->availabilityZone,
            $this->description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
