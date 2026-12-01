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
 * Describes a block device mapping, which defines the EBS volumes and instance store volumes to attach to an instance
 * at launch. To override a block device mapping specified in the launch template: Specify the exact same DeviceName
 * here as specified in the launch template. Only specify the parameters you want to change. Any parameters you don't
 * specify here will keep their original launch template values. To add a new block device mapping: Specify a DeviceName
 * that doesn't exist in the launch template. Specify all desired parameters here.
 */
final class FleetBlockDeviceMappingRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FleetBlockDeviceMappingRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEVICE_NAME;
    private static Schema $SCHEMA_VIRTUAL_NAME;
    private static Schema $SCHEMA_EBS;
    private static Schema $SCHEMA_NO_DEVICE;

    /**
     * @param ?string $deviceName The device name (for example, /dev/sdh or xvdh).
     * @param ?string $virtualName The virtual device name (ephemeralN). Instance store volumes are numbered starting from
     *        0. An instance type with 2 available instance store volumes can specify mappings for ephemeral0 and
     * ephemeral1. The
     *        number of available instance store volumes depends on the instance type. After you connect to the instance,
     * you must
     *        mount the volume. NVMe instance store volumes are automatically enumerated and assigned a device name.
     * Including them
     *        in your block device mapping has no effect. Constraints: For M3 instances, you must specify instance store
     * volumes in
     *        the block device mapping for the instance. When you launch an M3 instance, we ignore any instance store
     * volumes
     *        specified in the block device mapping for the AMI.
     * @param ?FleetEbsBlockDeviceRequest $ebs Parameters used to automatically set up EBS volumes when the instance is
     *        launched.
     * @param ?string $noDevice To omit the device from the block device mapping, specify an empty string. When this
     *        property is specified, the device is removed from the block device mapping regardless of the assigned value.
     */
    public function __construct(
        public readonly ?string $deviceName = null,
        public readonly ?string $virtualName = null,
        public readonly ?FleetEbsBlockDeviceRequest $ebs = null,
        public readonly ?string $noDevice = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fleetBlockDeviceMappingRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEVICE_NAME = $m[0];
        self::$SCHEMA_VIRTUAL_NAME = $m[1];
        self::$SCHEMA_EBS = $m[2];
        self::$SCHEMA_NO_DEVICE = $m[3];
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
        if (isset($this->deviceName)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_NAME, $this->deviceName, 0);
        }
        if (isset($this->virtualName)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_NAME, $this->virtualName, 1);
        }
        if (isset($this->ebs)) {
            $serializer->serializeStruct(self::$SCHEMA_EBS, $this->ebs, 2);
        }
        if (isset($this->noDevice)) {
            $serializer->serializeString(self::$SCHEMA_NO_DEVICE, $this->noDevice, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deviceName,
            1 => $this->virtualName,
            2 => $this->ebs,
            3 => $this->noDevice,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deviceName,
            $this->virtualName,
            $this->ebs,
            $this->noDevice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
