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
 * The capacity provider's Amazon CloudWatch Logs configuration settings.
 */
final class CapacityProviderLoggingConfig implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CapacityProviderLoggingConfig';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SYSTEM_LOG_LEVEL;
    private static Schema $SCHEMA_LOG_GROUP;

    public readonly ?SystemLogLevel $systemLogLevel;

    /**
     * @param ?SystemLogLevel $systemLogLevel Set this property to filter the system logs for your capacity provider that
     *        Lambda sends to CloudWatch. Lambda only sends system logs at the selected level of detail and lower, where
     * DEBUG is
     *        the highest level and WARN is the lowest.
     * @param ?string $logGroup The name of the Amazon CloudWatch log group the capacity provider sends logs to. By default,
     *        Lambda capacity providers send logs to a default log group named /aws/lambda/capacity-provider/&lt;capacity
     * provider
     *        name&gt;. To use a different log group, enter an existing log group or enter a new log group name.
     */
    public function __construct(
        SystemLogLevel|string|null $systemLogLevel = null,
        public readonly ?string $logGroup = null
    ) {
        $this->systemLogLevel = $systemLogLevel === null || $systemLogLevel instanceof SystemLogLevel ? $systemLogLevel : SystemLogLevel::fromValue($systemLogLevel);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::capacityProviderLoggingConfig();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SYSTEM_LOG_LEVEL = $m[0];
        self::$SCHEMA_LOG_GROUP = $m[1];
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
        if (isset($this->logGroup)) {
            $serializer->serializeString(self::$SCHEMA_LOG_GROUP, $this->logGroup, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->systemLogLevel,
            1 => $this->logGroup,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->systemLogLevel,
            $this->logGroup
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
