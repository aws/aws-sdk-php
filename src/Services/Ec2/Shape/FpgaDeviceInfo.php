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
 * Describes the FPGA accelerator for the instance type.
 */
final class FpgaDeviceInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FpgaDeviceInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_MANUFACTURER;
    private static Schema $SCHEMA_COUNT;
    private static Schema $SCHEMA_MEMORY_INFO;

    /**
     * @param ?string $name The name of the FPGA accelerator.
     * @param ?string $manufacturer The manufacturer of the FPGA accelerator.
     * @param ?int $count The count of FPGA accelerators for the instance type.
     * @param ?FpgaDeviceMemoryInfo $memoryInfo Describes the memory for the FPGA accelerator for the instance type.
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $manufacturer = null,
        public readonly ?int $count = null,
        public readonly ?FpgaDeviceMemoryInfo $memoryInfo = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::fpgaDeviceInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_MANUFACTURER = $m[1];
        self::$SCHEMA_COUNT = $m[2];
        self::$SCHEMA_MEMORY_INFO = $m[3];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->manufacturer)) {
            $serializer->serializeString(self::$SCHEMA_MANUFACTURER, $this->manufacturer, 1);
        }
        if (isset($this->count)) {
            $serializer->serializeInteger(self::$SCHEMA_COUNT, $this->count, 2);
        }
        if (isset($this->memoryInfo)) {
            $serializer->serializeStruct(self::$SCHEMA_MEMORY_INFO, $this->memoryInfo, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->manufacturer,
            2 => $this->count,
            3 => $this->memoryInfo,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->name,
            $this->manufacturer,
            $this->count,
            $this->memoryInfo
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
