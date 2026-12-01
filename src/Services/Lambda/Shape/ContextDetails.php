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
 * Details about a durable execution context.
 */
final class ContextDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ContextDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_REPLAY_CHILDREN;
    private static Schema $SCHEMA_RESULT;
    private static Schema $SCHEMA_ERROR;

    /**
     * @param ?bool $replayChildren Whether the state data of child operations of this completed context should be included
     *        in the invoke payload and GetDurableExecutionState response.
     * @param ?string $result The response payload from the context.
     * @param ?ErrorObject $error Details about the context failure.
     */
    public function __construct(
        public readonly ?bool $replayChildren = null,
        /** @sensitive */
        public readonly ?string $result = null,
        public readonly ?ErrorObject $error = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contextDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_REPLAY_CHILDREN = $m[0];
        self::$SCHEMA_RESULT = $m[1];
        self::$SCHEMA_ERROR = $m[2];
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
        if (isset($this->replayChildren)) {
            $serializer->serializeBoolean(self::$SCHEMA_REPLAY_CHILDREN, $this->replayChildren, 0);
        }
        if (isset($this->result)) {
            $serializer->serializeString(self::$SCHEMA_RESULT, $this->result, 1);
        }
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->replayChildren,
            1 => $this->result,
            2 => $this->error,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->replayChildren,
            $this->result,
            $this->error
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
