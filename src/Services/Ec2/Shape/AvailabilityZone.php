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
 * Describes Availability Zones, Local Zones, and Wavelength Zones.
 */
final class AvailabilityZone implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#AvailabilityZone';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_OPT_IN_STATUS;
    private static Schema $SCHEMA_MESSAGES;
    private static Schema $SCHEMA_REGION_NAME;
    private static Schema $SCHEMA_ZONE_NAME;
    private static Schema $SCHEMA_ZONE_ID;
    private static Schema $SCHEMA_GROUP_NAME;
    private static Schema $SCHEMA_NETWORK_BORDER_GROUP;
    private static Schema $SCHEMA_ZONE_TYPE;
    private static Schema $SCHEMA_PARENT_ZONE_NAME;
    private static Schema $SCHEMA_PARENT_ZONE_ID;
    private static Schema $SCHEMA_GROUP_LONG_NAME;
    private static Schema $SCHEMA_GEOGRAPHY;
    private static Schema $SCHEMA_SUB_GEOGRAPHY;
    private static Schema $SCHEMA_STATE;

    public readonly ?AvailabilityZoneOptInStatus $optInStatus;
    public readonly ?AvailabilityZoneState $state;

    /**
     * @param ?AvailabilityZoneOptInStatus $optInStatus For Availability Zones, this parameter always has the value of
     *        opt-in-not-required. For Local Zones and Wavelength Zones, this parameter is the opt-in status. The possible
     * values
     *        are opted-in and not-opted-in.
     * @param list<\Aws\Services\Ec2\Shape\AvailabilityZoneMessage>|null $messages
     * @param ?string $regionName The name of the Region.
     * @param ?string $zoneName The name of the Availability Zone, Local Zone, or Wavelength Zone.
     * @param ?string $zoneId The ID of the Availability Zone, Local Zone, or Wavelength Zone.
     * @param ?string $groupName The name of the zone group. For example: Availability Zones - us-east-1-zg-1 Local Zones -
     *        us-west-2-lax-1 Wavelength Zones - us-east-1-wl1-bos-wlz-1
     * @param ?string $networkBorderGroup The name of the network border group.
     * @param ?string $zoneType The type of zone. Valid values: availability-zone | local-zone | wavelength-zone
     * @param ?string $parentZoneName The name of the zone that handles some of the Local Zone or Wavelength Zone control
     *        plane operations, such as API calls.
     * @param ?string $parentZoneId The ID of the zone that handles some of the Local Zone or Wavelength Zone control plane
     *        operations, such as API calls.
     * @param ?string $groupLongName The long name of the Availability Zone group, Local Zone group, or Wavelength Zone
     *        group.
     * @param list<\Aws\Services\Ec2\Shape\AvailabilityZoneGeography>|null $geography
     * @param list<\Aws\Services\Ec2\Shape\AvailabilityZoneSubGeography>|null $subGeography
     * @param ?AvailabilityZoneState $state The state of the Availability Zone, Local Zone, or Wavelength Zone. The possible
     *        values are available, unavailable, and constrained.
     */
    public function __construct(
        AvailabilityZoneOptInStatus|string|null $optInStatus = null,
        public readonly ?array $messages = null,
        public readonly ?string $regionName = null,
        public readonly ?string $zoneName = null,
        public readonly ?string $zoneId = null,
        public readonly ?string $groupName = null,
        public readonly ?string $networkBorderGroup = null,
        public readonly ?string $zoneType = null,
        public readonly ?string $parentZoneName = null,
        public readonly ?string $parentZoneId = null,
        public readonly ?string $groupLongName = null,
        public readonly ?array $geography = null,
        public readonly ?array $subGeography = null,
        AvailabilityZoneState|string|null $state = null
    ) {
        $this->optInStatus = $optInStatus === null || $optInStatus instanceof AvailabilityZoneOptInStatus ? $optInStatus : AvailabilityZoneOptInStatus::fromValue($optInStatus);
        $this->state = $state === null || $state instanceof AvailabilityZoneState ? $state : AvailabilityZoneState::fromValue($state);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::availabilityZone();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_OPT_IN_STATUS = $m[0];
        self::$SCHEMA_MESSAGES = $m[1];
        self::$SCHEMA_REGION_NAME = $m[2];
        self::$SCHEMA_ZONE_NAME = $m[3];
        self::$SCHEMA_ZONE_ID = $m[4];
        self::$SCHEMA_GROUP_NAME = $m[5];
        self::$SCHEMA_NETWORK_BORDER_GROUP = $m[6];
        self::$SCHEMA_ZONE_TYPE = $m[7];
        self::$SCHEMA_PARENT_ZONE_NAME = $m[8];
        self::$SCHEMA_PARENT_ZONE_ID = $m[9];
        self::$SCHEMA_GROUP_LONG_NAME = $m[10];
        self::$SCHEMA_GEOGRAPHY = $m[11];
        self::$SCHEMA_SUB_GEOGRAPHY = $m[12];
        self::$SCHEMA_STATE = $m[13];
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
        if (isset($this->optInStatus)) {
            $serializer->serializeString(self::$SCHEMA_OPT_IN_STATUS, $this->optInStatus->value, 0);
        }
        if (isset($this->messages)) {
            $serializer->serializeList(self::$SCHEMA_MESSAGES, $this->messages, 1);
        }
        if (isset($this->regionName)) {
            $serializer->serializeString(self::$SCHEMA_REGION_NAME, $this->regionName, 2);
        }
        if (isset($this->zoneName)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_NAME, $this->zoneName, 3);
        }
        if (isset($this->zoneId)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_ID, $this->zoneId, 4);
        }
        if (isset($this->groupName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_NAME, $this->groupName, 5);
        }
        if (isset($this->networkBorderGroup)) {
            $serializer->serializeString(self::$SCHEMA_NETWORK_BORDER_GROUP, $this->networkBorderGroup, 6);
        }
        if (isset($this->zoneType)) {
            $serializer->serializeString(self::$SCHEMA_ZONE_TYPE, $this->zoneType, 7);
        }
        if (isset($this->parentZoneName)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_ZONE_NAME, $this->parentZoneName, 8);
        }
        if (isset($this->parentZoneId)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_ZONE_ID, $this->parentZoneId, 9);
        }
        if (isset($this->groupLongName)) {
            $serializer->serializeString(self::$SCHEMA_GROUP_LONG_NAME, $this->groupLongName, 10);
        }
        if (isset($this->geography)) {
            $serializer->serializeList(self::$SCHEMA_GEOGRAPHY, $this->geography, 11);
        }
        if (isset($this->subGeography)) {
            $serializer->serializeList(self::$SCHEMA_SUB_GEOGRAPHY, $this->subGeography, 12);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state->value, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->optInStatus,
            1 => $this->messages,
            2 => $this->regionName,
            3 => $this->zoneName,
            4 => $this->zoneId,
            5 => $this->groupName,
            6 => $this->networkBorderGroup,
            7 => $this->zoneType,
            8 => $this->parentZoneName,
            9 => $this->parentZoneId,
            10 => $this->groupLongName,
            11 => $this->geography,
            12 => $this->subGeography,
            13 => $this->state,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->optInStatus,
            $this->messages,
            $this->regionName,
            $this->zoneName,
            $this->zoneId,
            $this->groupName,
            $this->networkBorderGroup,
            $this->zoneType,
            $this->parentZoneName,
            $this->parentZoneId,
            $this->groupLongName,
            $this->geography,
            $this->subGeography,
            $this->state
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
