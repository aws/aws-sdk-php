<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\CapacityProviderScalingConfig;
use Aws\Services\Lambda\Shape\CapacityProviderTelemetryConfig;
use Aws\Services\Lambda\Shape\PropagateTags;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class UpdateCapacityProviderRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#UpdateCapacityProviderRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_NAME;
    private static Schema $SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG;
    private static Schema $SCHEMA_PROPAGATE_TAGS;
    private static Schema $SCHEMA_TELEMETRY_CONFIG;

    /**
     * @param ?string $capacityProviderName The name of the capacity provider to update.
     * @param ?CapacityProviderScalingConfig $capacityProviderScalingConfig The updated scaling configuration for the
     *        capacity provider.
     * @param ?CapacityProviderTelemetryConfig $telemetryConfig The updated telemetry configuration for the capacity
     *        provider.
     */
    public function __construct(
        public readonly ?string $capacityProviderName = null,
        public readonly ?CapacityProviderScalingConfig $capacityProviderScalingConfig = null,
        public readonly ?PropagateTags $propagateTags = null,
        public readonly ?CapacityProviderTelemetryConfig $telemetryConfig = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::updateCapacityProviderRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CAPACITY_PROVIDER_NAME = $m[0];
        self::$SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG = $m[1];
        self::$SCHEMA_PROPAGATE_TAGS = $m[2];
        self::$SCHEMA_TELEMETRY_CONFIG = $m[3];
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
        if (isset($this->capacityProviderName)) {
            $serializer->serializeString(self::$SCHEMA_CAPACITY_PROVIDER_NAME, $this->capacityProviderName, 0);
        }
        if (isset($this->capacityProviderScalingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_CAPACITY_PROVIDER_SCALING_CONFIG, $this->capacityProviderScalingConfig, 1);
        }
        if (isset($this->propagateTags)) {
            $serializer->serializeStruct(self::$SCHEMA_PROPAGATE_TAGS, $this->propagateTags, 2);
        }
        if (isset($this->telemetryConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_TELEMETRY_CONFIG, $this->telemetryConfig, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->capacityProviderName,
            1 => $this->capacityProviderScalingConfig,
            2 => $this->propagateTags,
            3 => $this->telemetryConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->capacityProviderName,
            $this->capacityProviderScalingConfig,
            $this->propagateTags,
            $this->telemetryConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
