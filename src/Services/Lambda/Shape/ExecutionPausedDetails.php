<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Details about a durable execution that paused. The event timestamp is when the execution paused.
 */
final class ExecutionPausedDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ExecutionPausedDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_PAUSE_REQUEST_TIMESTAMP;
    private static Schema $SCHEMA_EXECUTION_TIMEOUT_PAUSED;
    private static Schema $SCHEMA_REASON;

    /**
     * @param ?float $pauseRequestTimestamp The date and time when you requested the pause, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?bool $executionTimeoutPaused Specifies whether the pause also paused the execution timeout.
     * @param ?EventPauseReason $reason The reason that you provided when you paused the execution.
     */
    public function __construct(
        public readonly ?float $pauseRequestTimestamp = null,
        public readonly ?bool $executionTimeoutPaused = null,
        public readonly ?EventPauseReason $reason = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::executionPausedDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_PAUSE_REQUEST_TIMESTAMP = $m[0];
        self::$SCHEMA_EXECUTION_TIMEOUT_PAUSED = $m[1];
        self::$SCHEMA_REASON = $m[2];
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
        if (isset($this->pauseRequestTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_PAUSE_REQUEST_TIMESTAMP, $this->pauseRequestTimestamp, 0);
        }
        if (isset($this->executionTimeoutPaused)) {
            $serializer->serializeBoolean(self::$SCHEMA_EXECUTION_TIMEOUT_PAUSED, $this->executionTimeoutPaused, 1);
        }
        if (isset($this->reason)) {
            $serializer->serializeStruct(self::$SCHEMA_REASON, $this->reason, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->pauseRequestTimestamp,
            1 => $this->executionTimeoutPaused,
            2 => $this->reason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->pauseRequestTimestamp,
            $this->executionTimeoutPaused,
            $this->reason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
