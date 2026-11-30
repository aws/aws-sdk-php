<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class PauseDurableExecutionRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#PauseDurableExecutionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DURABLE_EXECUTION_ARN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_REASON;
    private static Schema $SCHEMA_EXECUTION_TIMEOUT_PAUSED;

    /**
     * @param ?string $durableExecutionArn The Amazon Resource Name (ARN) of the durable execution.
     * @param ?string $clientToken A unique, case-sensitive identifier that you provide so that the request completes no
     *        more than one time. If you repeat a request with the same client token and parameters within 15 minutes,
     * Lambda
     *        doesn't pause the execution again and returns a successful response instead of an error.
     * @param ?string $reason A description of why you're pausing the execution. Lambda records the reason in the execution
     *        history.
     * @param ?bool $executionTimeoutPaused Specifies whether to pause the execution timeout while the execution is paused.
     *        If true, Lambda extends the execution timeout by the time the execution spends paused. An execution with a
     * paused
     *        timeout still times out 366 days after it started. The default value is true.
     */
    public function __construct(
        public readonly ?string $durableExecutionArn = null,
        public readonly ?string $clientToken = null,
        /** @sensitive */
        public readonly ?string $reason = null,
        public readonly ?bool $executionTimeoutPaused = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::pauseDurableExecutionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DURABLE_EXECUTION_ARN = $m[0];
        self::$SCHEMA_CLIENT_TOKEN = $m[1];
        self::$SCHEMA_REASON = $m[2];
        self::$SCHEMA_EXECUTION_TIMEOUT_PAUSED = $m[3];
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
        if (isset($this->durableExecutionArn)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_ARN, $this->durableExecutionArn, 0);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 1);
        }
        if (isset($this->reason)) {
            $serializer->serializeString(self::$SCHEMA_REASON, $this->reason, 2);
        }
        if (isset($this->executionTimeoutPaused)) {
            $serializer->serializeBoolean(self::$SCHEMA_EXECUTION_TIMEOUT_PAUSED, $this->executionTimeoutPaused, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->durableExecutionArn,
            1 => $this->clientToken,
            2 => $this->reason,
            3 => $this->executionTimeoutPaused,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->durableExecutionArn,
            $this->clientToken,
            $this->reason,
            $this->executionTimeoutPaused
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
