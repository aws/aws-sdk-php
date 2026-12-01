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
 * Describes the instances that were launched by the fleet.
 */
final class CreateFleetInstance implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateFleetInstance';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LAUNCH_TEMPLATE_AND_OVERRIDES;
    private static Schema $SCHEMA_LIFECYCLE;
    private static Schema $SCHEMA_INSTANCE_IDS;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_SUBNET_ID;

    public readonly ?InstanceLifecycle $lifecycle;
    public readonly ?InstanceType $instanceType;
    public readonly ?PlatformValues $platform;

    /**
     * @param ?LaunchTemplateAndOverridesResponse $launchTemplateAndOverrides The launch templates and overrides that were
     *        used for launching the instances. The values that you specify in the Overrides replace the values in the
     * launch
     *        template.
     * @param ?InstanceLifecycle $lifecycle Indicates if the instance that was launched is a Spot, On-Demand, Capacity Block
     *        for ML, or interruptible Capacity Reservation instance.
     * @param list<string>|null $instanceIds
     * @param ?InstanceType $instanceType The instance type.
     * @param ?PlatformValues $platform The value is windows for Windows instances in an EC2 Fleet. Otherwise, the value is
     *        blank.
     * @param ?string $availabilityZoneId The ID of the Availability Zone in which the instance was launched. For example,
     *        use2-az1. Supported only for fleets of type instant.
     * @param ?string $availabilityZone The name of the Availability Zone in which the instance was launched. For example,
     *        us-east-2a. Supported only for fleets of type instant.
     * @param ?string $subnetId The ID of the subnet in which the instance was launched. Supported only for fleets of type
     *        instant.
     */
    public function __construct(
        public readonly ?LaunchTemplateAndOverridesResponse $launchTemplateAndOverrides = null,
        InstanceLifecycle|string|null $lifecycle = null,
        public readonly ?array $instanceIds = null,
        InstanceType|string|null $instanceType = null,
        PlatformValues|string|null $platform = null,
        public readonly ?string $availabilityZoneId = null,
        public readonly ?string $availabilityZone = null,
        public readonly ?string $subnetId = null
    ) {
        $this->lifecycle = $lifecycle === null || $lifecycle instanceof InstanceLifecycle ? $lifecycle : InstanceLifecycle::fromValue($lifecycle);
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->platform = $platform === null || $platform instanceof PlatformValues ? $platform : PlatformValues::fromValue($platform);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createFleetInstance();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LAUNCH_TEMPLATE_AND_OVERRIDES = $m[0];
        self::$SCHEMA_LIFECYCLE = $m[1];
        self::$SCHEMA_INSTANCE_IDS = $m[2];
        self::$SCHEMA_INSTANCE_TYPE = $m[3];
        self::$SCHEMA_PLATFORM = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[5];
        self::$SCHEMA_AVAILABILITY_ZONE = $m[6];
        self::$SCHEMA_SUBNET_ID = $m[7];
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
        if (isset($this->launchTemplateAndOverrides)) {
            $serializer->serializeStruct(self::$SCHEMA_LAUNCH_TEMPLATE_AND_OVERRIDES, $this->launchTemplateAndOverrides, 0);
        }
        if (isset($this->lifecycle)) {
            $serializer->serializeString(self::$SCHEMA_LIFECYCLE, $this->lifecycle->value, 1);
        }
        if (isset($this->instanceIds)) {
            $serializer->serializeList(self::$SCHEMA_INSTANCE_IDS, $this->instanceIds, 2);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 3);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform->value, 4);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 5);
        }
        if (isset($this->availabilityZone)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE, $this->availabilityZone, 6);
        }
        if (isset($this->subnetId)) {
            $serializer->serializeString(self::$SCHEMA_SUBNET_ID, $this->subnetId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->launchTemplateAndOverrides,
            1 => $this->lifecycle,
            2 => $this->instanceIds,
            3 => $this->instanceType,
            4 => $this->platform,
            5 => $this->availabilityZoneId,
            6 => $this->availabilityZone,
            7 => $this->subnetId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->launchTemplateAndOverrides,
            $this->lifecycle,
            $this->instanceIds,
            $this->instanceType,
            $this->platform,
            $this->availabilityZoneId,
            $this->availabilityZone,
            $this->subnetId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
