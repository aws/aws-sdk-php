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
 * List of customer gateway devices that have a sample configuration file available for use. You can also see the list
 * of device types with sample configuration files available under Your customer gateway device in the Amazon Web
 * Services Site-to-Site VPN User Guide.
 */
final class VpnConnectionDeviceType implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#VpnConnectionDeviceType';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_VPN_CONNECTION_DEVICE_TYPE_ID;
    private static Schema $SCHEMA_VENDOR;
    private static Schema $SCHEMA_PLATFORM;
    private static Schema $SCHEMA_SOFTWARE;

    /**
     * @param ?string $vpnConnectionDeviceTypeId Customer gateway device identifier.
     * @param ?string $vendor Customer gateway device vendor.
     * @param ?string $platform Customer gateway device platform.
     * @param ?string $software Customer gateway device software version.
     */
    public function __construct(
        public readonly ?string $vpnConnectionDeviceTypeId = null,
        public readonly ?string $vendor = null,
        public readonly ?string $platform = null,
        public readonly ?string $software = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::vpnConnectionDeviceType();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_VPN_CONNECTION_DEVICE_TYPE_ID = $m[0];
        self::$SCHEMA_VENDOR = $m[1];
        self::$SCHEMA_PLATFORM = $m[2];
        self::$SCHEMA_SOFTWARE = $m[3];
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
        if (isset($this->vpnConnectionDeviceTypeId)) {
            $serializer->serializeString(self::$SCHEMA_VPN_CONNECTION_DEVICE_TYPE_ID, $this->vpnConnectionDeviceTypeId, 0);
        }
        if (isset($this->vendor)) {
            $serializer->serializeString(self::$SCHEMA_VENDOR, $this->vendor, 1);
        }
        if (isset($this->platform)) {
            $serializer->serializeString(self::$SCHEMA_PLATFORM, $this->platform, 2);
        }
        if (isset($this->software)) {
            $serializer->serializeString(self::$SCHEMA_SOFTWARE, $this->software, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->vpnConnectionDeviceTypeId,
            1 => $this->vendor,
            2 => $this->platform,
            3 => $this->software,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->vpnConnectionDeviceTypeId,
            $this->vendor,
            $this->platform,
            $this->software
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
