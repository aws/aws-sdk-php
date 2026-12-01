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
 * Describes the configuration settings for the modified Reserved Instances.
 */
final class ReservedInstancesConfiguration implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ReservedInstancesConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_AVAILABILITY_ZONE;
    private static Schema $SCHEMA_INSTANCE_COUNT;
    private static Schema $SCHEMA_INSTANCE_TYPE;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_SCOPE;
    private static Schema $SCHEMA_AVAILABILITY_ZONE_ID;

    public readonly ?InstanceType $instanceType;
    public readonly ?scope $scope;

    /**
     * @param ?string $availabilityZone The Availability Zone for the modified Reserved Instances.
     * @param ?int $instanceCount The number of modified Reserved Instances. This is a required field for a request.
     * @param ?InstanceType $instanceType The instance type for the modified Reserved Instances.
     * @param ?string $platform The network platform of the modified Reserved Instances.
     * @param ?scope $scope Whether the Reserved Instance is applied to instances in a Region or instances in a specific
     *        Availability Zone.
     * @param ?string $availabilityZoneId The ID of the Availability Zone.
     */
    public function __construct(
        public readonly ?string $availabilityZone = null,
        public readonly ?int $instanceCount = null,
        InstanceType|string|null $instanceType = null,
        public readonly ?string $platform = null,
        scope|string|null $scope = null,
        public readonly ?string $availabilityZoneId = null
    ) {
        $this->instanceType = $instanceType === null || $instanceType instanceof InstanceType ? $instanceType : InstanceType::fromValue($instanceType);
        $this->scope = $scope === null || $scope instanceof scope ? $scope : scope::fromValue($scope);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::reservedInstancesConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_AVAILABILITY_ZONE = $m[0];
        self::$SCHEMA_INSTANCE_COUNT = $m[1];
        self::$SCHEMA_INSTANCE_TYPE = $m[2];
        self::$SCHEMA_PLATFORM = $m[3];
        self::$SCHEMA_SCOPE = $m[4];
        self::$SCHEMA_AVAILABILITY_ZONE_ID = $m[5];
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
        if (isset($this->instanceCount)) {
            $serializer->serializeInteger(self::$SCHEMA_INSTANCE_COUNT, $this->instanceCount, 1);
        }
        if (isset($this->instanceType)) {
            $serializer->serializeString(self::$SCHEMA_INSTANCE_TYPE, $this->instanceType->value, 2);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform, 3);
        }
        if (isset($this->scope)) {
            $serializer->serializeString(self::$SCHEMA_SCOPE, $this->scope->value, 4);
        }
        if (isset($this->availabilityZoneId)) {
            $serializer->serializeString(self::$SCHEMA_AVAILABILITY_ZONE_ID, $this->availabilityZoneId, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->availabilityZone,
            1 => $this->instanceCount,
            2 => $this->instanceType,
            3 => $this->platform,
            4 => $this->scope,
            5 => $this->availabilityZoneId,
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
            $this->instanceCount,
            $this->instanceType,
            $this->platform,
            $this->scope,
            $this->availabilityZoneId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
