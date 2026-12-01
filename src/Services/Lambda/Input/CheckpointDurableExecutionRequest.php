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

final class CheckpointDurableExecutionRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CheckpointDurableExecutionRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DURABLE_EXECUTION_ARN;
    private static Schema $SCHEMA_CHECKPOINT_TOKEN;
    private static Schema $SCHEMA_UPDATES;
    private static Schema $SCHEMA_CLIENT_TOKEN;

    /**
     * @param ?string $durableExecutionArn The Amazon Resource Name (ARN) of the durable execution.
     * @param ?string $checkpointToken A unique token that identifies the current checkpoint state. This token is provided
     *        by the Lambda runtime and must be used to ensure checkpoints are applied in the correct order. Each checkpoint
     *        operation consumes this token and returns a new one.
     * @param list<\Aws\Services\Lambda\Shape\OperationUpdate>|null $updates
     * @param ?string $clientToken An optional idempotency token to ensure that duplicate checkpoint requests are handled
     *        correctly. If provided, Lambda uses this token to detect and handle duplicate requests within a 15-minute
     * window.
     */
    public function __construct(
        public readonly ?string $durableExecutionArn = null,
        public readonly ?string $checkpointToken = null,
        public readonly ?array $updates = null,
        public readonly ?string $clientToken = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::checkpointDurableExecutionRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DURABLE_EXECUTION_ARN = $m[0];
        self::$SCHEMA_CHECKPOINT_TOKEN = $m[1];
        self::$SCHEMA_UPDATES = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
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
        if (isset($this->checkpointToken)) {
            $serializer->serializeString(self::$SCHEMA_CHECKPOINT_TOKEN, $this->checkpointToken, 1);
        }
        if (isset($this->updates)) {
            $serializer->serializeList(self::$SCHEMA_UPDATES, $this->updates, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->durableExecutionArn,
            1 => $this->checkpointToken,
            2 => $this->updates,
            3 => $this->clientToken,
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
            $this->checkpointToken,
            $this->updates,
            $this->clientToken
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
