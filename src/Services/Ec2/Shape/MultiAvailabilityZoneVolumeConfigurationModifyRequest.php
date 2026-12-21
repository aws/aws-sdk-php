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
 * The Multi-Availability Zone configuration to apply when modifying a volume.
 */
final class MultiAvailabilityZoneVolumeConfigurationModifyRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MultiAvailabilityZoneVolumeConfigurationModifyRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION_TYPE;
    private static Schema $SCHEMA_FORCE_DETACH_STANDBY;
    private static Schema $SCHEMA_STANDBY_AVAILABILITY_ZONES;

    public readonly ?MultiAzConfigurationType $configurationType;

    /**
     * @param ?MultiAzConfigurationType $configurationType The type of Multi-Availability Zone configuration for the volume.
     *        To change the standby Availability Zone, you do not need to specify this parameter, only
     * StandbyAvailabilityZones.
     *        Valid values: multi-az-1
     * @param ?bool $forceDetachStandby Specifies whether to force-detach the volume from any instance in the current
     *        standby Availability Zone as part of relocating the standby replica. Before EBS can relocate the standby
     * replica, the
     *        volume must be detached from the current standby Availability Zone. Set this parameter to true to have EBS
     * detach it
     *        for you instead of detaching it yourself first. If the volume is attached and you do not set this parameter,
     * the
     *        request fails. Setting it to true is highly recommended when the standby Availability Zone is unavailable,
     * because a
     *        normal detach might not complete.
     * @param list<\Aws\Services\Ec2\Shape\StandbyVolumeAvailabilityZoneRequest>|null $standbyAvailabilityZones
     */
    public function __construct(
        MultiAzConfigurationType|string|null $configurationType = null,
        public readonly ?bool $forceDetachStandby = null,
        public readonly ?array $standbyAvailabilityZones = null
    ) {
        $this->configurationType = $configurationType === null || $configurationType instanceof MultiAzConfigurationType ? $configurationType : MultiAzConfigurationType::fromValue($configurationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::multiAvailabilityZoneVolumeConfigurationModifyRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION_TYPE = $m[0];
        self::$SCHEMA_FORCE_DETACH_STANDBY = $m[1];
        self::$SCHEMA_STANDBY_AVAILABILITY_ZONES = $m[2];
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
        if (isset($this->configurationType)) {
            $serializer->serializeString(self::$SCHEMA_CONFIGURATION_TYPE, $this->configurationType->value, 0);
        }
        if (isset($this->forceDetachStandby)) {
            $serializer->serializeBoolean(self::$SCHEMA_FORCE_DETACH_STANDBY, $this->forceDetachStandby, 1);
        }
        if (isset($this->standbyAvailabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_STANDBY_AVAILABILITY_ZONES, $this->standbyAvailabilityZones, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configurationType,
            1 => $this->forceDetachStandby,
            2 => $this->standbyAvailabilityZones,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->configurationType,
            $this->forceDetachStandby,
            $this->standbyAvailabilityZones
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
