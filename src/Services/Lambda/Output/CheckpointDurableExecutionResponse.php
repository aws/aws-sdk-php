<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\CheckpointUpdatedExecutionState;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The response from the CheckpointDurableExecution operation.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class CheckpointDurableExecutionResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CheckpointDurableExecutionResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEW_EXECUTION_STATE;
    private static Schema $SCHEMA_CHECKPOINT_TOKEN;

    /**
     * @param ?CheckpointUpdatedExecutionState $newExecutionState Updated execution state information that includes any
     *        changes that occurred since the last checkpoint, such as completed callbacks or expired timers. This allows
     * the SDK
     *        to update its internal state during replay.
     * @param ?string $checkpointToken A new checkpoint token to use for the next checkpoint operation. This token replaces
     *        the one provided in the request and must be used for subsequent checkpoints to maintain proper ordering.
     */
    public function __construct(
        public readonly ?CheckpointUpdatedExecutionState $newExecutionState = null,
        public readonly ?string $checkpointToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::checkpointDurableExecutionResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEW_EXECUTION_STATE = $m[0];
        self::$SCHEMA_CHECKPOINT_TOKEN = $m[1];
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
        if (isset($this->newExecutionState)) {
            $serializer->serializeStruct(self::$SCHEMA_NEW_EXECUTION_STATE, $this->newExecutionState, 0);
        }
        if (isset($this->checkpointToken)) {
            $serializer->serializeString(self::$SCHEMA_CHECKPOINT_TOKEN, $this->checkpointToken, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->newExecutionState,
            1 => $this->checkpointToken,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->newExecutionState,
            $this->checkpointToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
