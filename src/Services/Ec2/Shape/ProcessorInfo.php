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
 * Describes the processor used by the instance type.
 */
final class ProcessorInfo implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#ProcessorInfo';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUPPORTED_ARCHITECTURES;
    private static Schema $SCHEMA_SUSTAINED_CLOCK_SPEED_IN_GHZ;
    private static Schema $SCHEMA_SUPPORTED_FEATURES;
    private static Schema $SCHEMA_MANUFACTURER;

    /**
     * @param list<\Aws\Services\Ec2\Shape\ArchitectureType>|null $supportedArchitectures
     * @param ?float $sustainedClockSpeedInGhz The speed of the processor, in GHz.
     * @param list<\Aws\Services\Ec2\Shape\SupportedAdditionalProcessorFeature>|null $supportedFeatures
     * @param ?string $manufacturer The manufacturer of the processor.
     */
    public function __construct(
        public readonly ?array $supportedArchitectures = null,
        public readonly ?float $sustainedClockSpeedInGhz = null,
        public readonly ?array $supportedFeatures = null,
        public readonly ?string $manufacturer = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::processorInfo();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUPPORTED_ARCHITECTURES = $m[0];
        self::$SCHEMA_SUSTAINED_CLOCK_SPEED_IN_GHZ = $m[1];
        self::$SCHEMA_SUPPORTED_FEATURES = $m[2];
        self::$SCHEMA_MANUFACTURER = $m[3];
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
        if (isset($this->supportedArchitectures)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_ARCHITECTURES, $this->supportedArchitectures, 0);
        }
        if (isset($this->sustainedClockSpeedInGhz)) {
            $serializer->serializeFloat(self::$SCHEMA_SUSTAINED_CLOCK_SPEED_IN_GHZ, $this->sustainedClockSpeedInGhz, 1);
        }
        if (isset($this->supportedFeatures)) {
            $serializer->serializeList(self::$SCHEMA_SUPPORTED_FEATURES, $this->supportedFeatures, 2);
        }
        if (isset($this->manufacturer)) {
            $serializer->serializeString(self::$SCHEMA_MANUFACTURER, $this->manufacturer, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->supportedArchitectures,
            1 => $this->sustainedClockSpeedInGhz,
            2 => $this->supportedFeatures,
            3 => $this->manufacturer,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->supportedArchitectures,
            $this->sustainedClockSpeedInGhz,
            $this->supportedFeatures,
            $this->manufacturer
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
