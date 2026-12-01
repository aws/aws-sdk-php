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

final class DescribeAvailabilityZonesRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#DescribeAvailabilityZonesRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ZONE_NAMES;
    private static Schema $SCHEMA_ZONE_IDS;
    private static Schema $SCHEMA_ALL_AVAILABILITY_ZONES;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_FILTERS;

    /**
     * @param list<string>|null $zoneNames
     * @param list<string>|null $zoneIds
     * @param ?bool $allAvailabilityZones Include all Availability Zones, Local Zones, and Wavelength Zones regardless of
     *        your opt-in status. If you do not use this parameter, the results include only the zones for the Regions where
     * you
     *        have chosen the option to opt in.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param list<\Aws\Services\Ec2\Shape\Filter>|null $filters
     */
    public function __construct(
        public readonly ?array $zoneNames = null,
        public readonly ?array $zoneIds = null,
        public readonly ?bool $allAvailabilityZones = null,
        public readonly ?bool $dryRun = null,
        public readonly ?array $filters = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::describeAvailabilityZonesRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ZONE_NAMES = $m[0];
        self::$SCHEMA_ZONE_IDS = $m[1];
        self::$SCHEMA_ALL_AVAILABILITY_ZONES = $m[2];
        self::$SCHEMA_DRY_RUN = $m[3];
        self::$SCHEMA_FILTERS = $m[4];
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
        if (isset($this->zoneNames)) {
            $serializer->serializeList(self::$SCHEMA_ZONE_NAMES, $this->zoneNames, 0);
        }
        if (isset($this->zoneIds)) {
            $serializer->serializeList(self::$SCHEMA_ZONE_IDS, $this->zoneIds, 1);
        }
        if (isset($this->allAvailabilityZones)) {
            $serializer->serializeBoolean(self::$SCHEMA_ALL_AVAILABILITY_ZONES, $this->allAvailabilityZones, 2);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 3);
        }
        if (isset($this->filters)) {
            $serializer->serializeList(self::$SCHEMA_FILTERS, $this->filters, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->zoneNames,
            1 => $this->zoneIds,
            2 => $this->allAvailabilityZones,
            3 => $this->dryRun,
            4 => $this->filters,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->zoneNames,
            $this->zoneIds,
            $this->allAvailabilityZones,
            $this->dryRun,
            $this->filters
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
