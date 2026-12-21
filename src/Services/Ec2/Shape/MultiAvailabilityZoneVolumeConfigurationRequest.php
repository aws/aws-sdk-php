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
 * The Multi-Availability Zone configuration to apply to a volume.
 */
final class MultiAvailabilityZoneVolumeConfigurationRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#MultiAvailabilityZoneVolumeConfigurationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONFIGURATION_TYPE;
    private static Schema $SCHEMA_STANDBY_AVAILABILITY_ZONES;

    public readonly ?MultiAzConfigurationType $configurationType;

    /**
     * @param ?MultiAzConfigurationType $configurationType The type of Multi-Availability Zone configuration for the volume.
     *        Valid values: multi-az-1. For this configuration, the volume is synchronously replicated to a standby replica
     * in a
     *        second Availability Zone.
     * @param list<\Aws\Services\Ec2\Shape\StandbyVolumeAvailabilityZoneRequest>|null $standbyAvailabilityZones
     */
    public function __construct(
        MultiAzConfigurationType|string|null $configurationType = null,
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
        $s = Schemas::multiAvailabilityZoneVolumeConfigurationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONFIGURATION_TYPE = $m[0];
        self::$SCHEMA_STANDBY_AVAILABILITY_ZONES = $m[1];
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
        if (isset($this->standbyAvailabilityZones)) {
            $serializer->serializeList(self::$SCHEMA_STANDBY_AVAILABILITY_ZONES, $this->standbyAvailabilityZones, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->configurationType,
            1 => $this->standbyAvailabilityZones,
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
            $this->standbyAvailabilityZones
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
