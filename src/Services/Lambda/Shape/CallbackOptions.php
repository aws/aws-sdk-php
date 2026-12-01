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
 * Configuration options for callback operations in durable executions, including timeout settings and retry behavior.
 */
final class CallbackOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CallbackOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TIMEOUT_SECONDS;
    private static Schema $SCHEMA_HEARTBEAT_TIMEOUT_SECONDS;

    public readonly int $timeoutSeconds;
    public readonly int $heartbeatTimeoutSeconds;

    /**
     * @param ?int $timeoutSeconds The timeout for the callback operation in seconds. If not specified or set to 0, the
     *        callback has no timeout.
     * @param ?int $heartbeatTimeoutSeconds The heartbeat timeout for the callback operation, in seconds. If not specified
     *        or set to 0, heartbeat timeout is disabled.
     */
    public function __construct(
        ?int $timeoutSeconds = null,
        ?int $heartbeatTimeoutSeconds = null
    ) {
        $this->timeoutSeconds = $timeoutSeconds ?? 0;
        $this->heartbeatTimeoutSeconds = $heartbeatTimeoutSeconds ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::callbackOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TIMEOUT_SECONDS = $m[0];
        self::$SCHEMA_HEARTBEAT_TIMEOUT_SECONDS = $m[1];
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
        $serializer->serializeInteger(self::$SCHEMA_TIMEOUT_SECONDS, $this->timeoutSeconds, 0);
        $serializer->serializeInteger(self::$SCHEMA_HEARTBEAT_TIMEOUT_SECONDS, $this->heartbeatTimeoutSeconds, 1);
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->timeoutSeconds,
            1 => $this->heartbeatTimeoutSeconds,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->timeoutSeconds,
            $this->heartbeatTimeoutSeconds
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
