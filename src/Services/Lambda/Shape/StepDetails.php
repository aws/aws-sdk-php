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
 * Details about a step operation.
 */
final class StepDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#StepDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ATTEMPT;
    private static Schema $SCHEMA_NEXT_ATTEMPT_TIMESTAMP;
    private static Schema $SCHEMA_RESULT;
    private static Schema $SCHEMA_ERROR;

    public readonly int $attempt;

    /**
     * @param ?int $attempt The current attempt number for this step.
     * @param ?float $nextAttemptTimestamp The date and time when the next attempt is scheduled, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD). Only populated when the step is in a pending state.
     * @param ?string $result The JSON response payload from the step operation.
     * @param ?ErrorObject $error Details about the step failure.
     */
    public function __construct(
        ?int $attempt = null,
        public readonly ?float $nextAttemptTimestamp = null,
        /** @sensitive */
        public readonly ?string $result = null,
        public readonly ?ErrorObject $error = null
    ) {
        $this->attempt = $attempt ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::stepDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ATTEMPT = $m[0];
        self::$SCHEMA_NEXT_ATTEMPT_TIMESTAMP = $m[1];
        self::$SCHEMA_RESULT = $m[2];
        self::$SCHEMA_ERROR = $m[3];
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
        $serializer->serializeInteger(self::$SCHEMA_ATTEMPT, $this->attempt, 0);
        if (isset($this->nextAttemptTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_NEXT_ATTEMPT_TIMESTAMP, $this->nextAttemptTimestamp, 1);
        }
        if (isset($this->result)) {
            $serializer->serializeString(self::$SCHEMA_RESULT, $this->result, 2);
        }
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->attempt,
            1 => $this->nextAttemptTimestamp,
            2 => $this->result,
            3 => $this->error,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->attempt,
            $this->nextAttemptTimestamp,
            $this->result,
            $this->error
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
