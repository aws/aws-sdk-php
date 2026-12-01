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
 * Describes a block device mapping entry.
 */
final class InstanceBlockDeviceMappingSpecification implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InstanceBlockDeviceMappingSpecification';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEVICE_NAME;
    private static Schema $SCHEMA_EBS;
    private static Schema $SCHEMA_VIRTUAL_NAME;
    private static Schema $SCHEMA_NO_DEVICE;

    /**
     * @param ?string $deviceName The device name. For available device names, see Device names for volumes.
     * @param ?EbsInstanceBlockDeviceSpecification $ebs Parameters used to automatically set up EBS volumes when the
     *        instance is launched.
     * @param ?string $virtualName The virtual device name.
     * @param ?string $noDevice Suppresses the specified device included in the block device mapping.
     */
    public function __construct(
        public readonly ?string $deviceName = null,
        public readonly ?EbsInstanceBlockDeviceSpecification $ebs = null,
        public readonly ?string $virtualName = null,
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
        $s = Schemas::instanceBlockDeviceMappingSpecification();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEVICE_NAME = $m[0];
        self::$SCHEMA_EBS = $m[1];
        self::$SCHEMA_VIRTUAL_NAME = $m[2];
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
        if (isset($this->ebs)) {
            $serializer->serializeStruct(self::$SCHEMA_EBS, $this->ebs, 1);
        }
        if (isset($this->virtualName)) {
            $serializer->serializeString(self::$SCHEMA_VIRTUAL_NAME, $this->virtualName, 2);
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
            1 => $this->ebs,
            2 => $this->virtualName,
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
            $this->ebs,
            $this->virtualName,
            $this->noDevice
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
