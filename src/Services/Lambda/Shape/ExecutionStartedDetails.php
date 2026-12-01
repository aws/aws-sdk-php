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
 * Details about a durable execution that started.
 */
final class ExecutionStartedDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ExecutionStartedDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_INPUT;
    private static Schema $SCHEMA_EXECUTION_TIMEOUT;

    /**
     * @param ?EventInput $input The input payload provided for the durable execution.
     * @param ?int $executionTimeout The maximum amount of time that the durable execution is allowed to run, in seconds.
     */
    public function __construct(
        public readonly ?EventInput $input = null,
        public readonly ?int $executionTimeout = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::executionStartedDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_INPUT = $m[0];
        self::$SCHEMA_EXECUTION_TIMEOUT = $m[1];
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
        if (isset($this->input)) {
            $serializer->serializeStruct(self::$SCHEMA_INPUT, $this->input, 0);
        }
        if (isset($this->executionTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_EXECUTION_TIMEOUT, $this->executionTimeout, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->input,
            1 => $this->executionTimeout,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->input,
            $this->executionTimeout
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
