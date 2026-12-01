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
 * (Amazon MSK, and self-managed Apache Kafka only) The logging configuration for your event source. Use this
 * configuration object to define the level of logs for your event source mapping.
 */
final class EventSourceMappingLoggingConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#EventSourceMappingLoggingConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SYSTEM_LOG_LEVEL;

    public readonly ?EventSourceMappingSystemLogLevel $systemLogLevel;

    /**
     * @param ?EventSourceMappingSystemLogLevel $systemLogLevel The log level you want your event source mapping to use.
     *        Lambda event poller only sends system logs at the selected level of detail and lower, where DEBUG is the
     * highest
     *        level and WARN is the lowest. For more information about these metrics, see Event source mapping logging.
     */
    public function __construct(
        EventSourceMappingSystemLogLevel|string|null $systemLogLevel = null
    ) {
        $this->systemLogLevel = $systemLogLevel === null || $systemLogLevel instanceof EventSourceMappingSystemLogLevel ? $systemLogLevel : EventSourceMappingSystemLogLevel::fromValue($systemLogLevel);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::eventSourceMappingLoggingConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SYSTEM_LOG_LEVEL = $m[0];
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
        if (isset($this->systemLogLevel)) {
            $serializer->serializeString(self::$SCHEMA_SYSTEM_LOG_LEVEL, $this->systemLogLevel->value, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->systemLogLevel,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->systemLogLevel
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
