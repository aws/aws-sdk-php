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
 * Amazon Elastic Inference is no longer available. Describes the Inference accelerators for the instance type.
 */
final class InferenceDeviceInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#InferenceDeviceInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_COUNT;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_MANUFACTURER;
    private static Schema $SCHEMA_MEMORY_INFO;

    /**
     * @param ?int $count The number of Inference accelerators for the instance type.
     * @param ?string $name The name of the Inference accelerator.
     * @param ?string $manufacturer The manufacturer of the Inference accelerator.
     * @param ?InferenceDeviceMemoryInfo $memoryInfo Describes the memory available to the inference accelerator.
     */
    public function __construct(
        public readonly ?int $count = null,
        public readonly ?string $name = null,
        public readonly ?string $manufacturer = null,
        public readonly ?InferenceDeviceMemoryInfo $memoryInfo = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::inferenceDeviceInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_COUNT = $m[0];
        self::$SCHEMA_NAME = $m[1];
        self::$SCHEMA_MANUFACTURER = $m[2];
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
        if (isset($this->count)) {
            $serializer->serializeInteger(self::$SCHEMA_COUNT, $this->count, 0);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 1);
        }
        if (isset($this->manufacturer)) {
            $serializer->serializeString(self::$SCHEMA_MANUFACTURER, $this->manufacturer, 2);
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
            0 => $this->count,
            1 => $this->name,
            2 => $this->manufacturer,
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
            $this->count,
            $this->name,
            $this->manufacturer,
            $this->memoryInfo
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
