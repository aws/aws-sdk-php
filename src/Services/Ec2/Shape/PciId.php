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
 * Describes the data that identifies an Amazon FPGA image (AFI) on the PCI bus.
 */
final class PciId implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#PciId';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DEVICE_ID;
    private static Schema $SCHEMA_VENDOR_ID;
    private static Schema $SCHEMA_SUBSYSTEM_ID;
    private static Schema $SCHEMA_SUBSYSTEM_VENDOR_ID;

    /**
     * @param ?string $deviceId The ID of the device.
     * @param ?string $vendorId The ID of the vendor.
     * @param ?string $subsystemId The ID of the subsystem.
     * @param ?string $subsystemVendorId The ID of the vendor for the subsystem.
     */
    public function __construct(
        public readonly ?string $deviceId = null,
        public readonly ?string $vendorId = null,
        public readonly ?string $subsystemId = null,
        public readonly ?string $subsystemVendorId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::pciId();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DEVICE_ID = $m[0];
        self::$SCHEMA_VENDOR_ID = $m[1];
        self::$SCHEMA_SUBSYSTEM_ID = $m[2];
        self::$SCHEMA_SUBSYSTEM_VENDOR_ID = $m[3];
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
        if (isset($this->deviceId)) {
            $serializer->serializeString(self::$SCHEMA_DEVICE_ID, $this->deviceId, 0);
        }
        if (isset($this->vendorId)) {
            $serializer->serializeString(self::$SCHEMA_VENDOR_ID, $this->vendorId, 1);
        }
        if (isset($this->subsystemId)) {
            $serializer->serializeString(self::$SCHEMA_SUBSYSTEM_ID, $this->subsystemId, 2);
        }
        if (isset($this->subsystemVendorId)) {
            $serializer->serializeString(self::$SCHEMA_SUBSYSTEM_VENDOR_ID, $this->subsystemVendorId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->deviceId,
            1 => $this->vendorId,
            2 => $this->subsystemId,
            3 => $this->subsystemVendorId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->deviceId,
            $this->vendorId,
            $this->subsystemId,
            $this->subsystemVendorId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
