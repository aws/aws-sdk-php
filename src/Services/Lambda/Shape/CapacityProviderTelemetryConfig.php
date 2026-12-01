<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Configuration that specifies the telemetry collection for the capacity provider.
 */
final class CapacityProviderTelemetryConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CapacityProviderTelemetryConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_LOGGING_CONFIG;

    /**
     * @param ?CapacityProviderLoggingConfig $loggingConfig The capacity provider's Amazon CloudWatch Logs configuration
     *        settings.
     */
    public function __construct(
        public readonly ?CapacityProviderLoggingConfig $loggingConfig = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityProviderTelemetryConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_LOGGING_CONFIG = $m[0];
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
        if (isset($this->loggingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_LOGGING_CONFIG, $this->loggingConfig, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->loggingConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->loggingConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
