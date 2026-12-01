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
 * An object that contains error information.
 */
final class ErrorObject implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ErrorObject';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ERROR_MESSAGE;
    private static Schema $SCHEMA_ERROR_TYPE;
    private static Schema $SCHEMA_ERROR_DATA;
    private static Schema $SCHEMA_STACK_TRACE;

    /**
     * @param ?string $errorMessage A human-readable error message.
     * @param ?string $errorType The error type.
     * @param ?string $errorData Machine-readable error data.
     * @param list<string>|null $stackTrace
     */
    public function __construct(
        /** @sensitive */
        public readonly ?string $errorMessage = null,
        /** @sensitive */
        public readonly ?string $errorType = null,
        /** @sensitive */
        public readonly ?string $errorData = null,
        public readonly ?array $stackTrace = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::errorObject();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ERROR_MESSAGE = $m[0];
        self::$SCHEMA_ERROR_TYPE = $m[1];
        self::$SCHEMA_ERROR_DATA = $m[2];
        self::$SCHEMA_STACK_TRACE = $m[3];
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
        if (isset($this->errorMessage)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_MESSAGE, $this->errorMessage, 0);
        }
        if (isset($this->errorType)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_TYPE, $this->errorType, 1);
        }
        if (isset($this->errorData)) {
            $serializer->serializeString(self::$SCHEMA_ERROR_DATA, $this->errorData, 2);
        }
        if (isset($this->stackTrace)) {
            $serializer->serializeList(self::$SCHEMA_STACK_TRACE, $this->stackTrace, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->errorMessage,
            1 => $this->errorType,
            2 => $this->errorData,
            3 => $this->stackTrace,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->errorMessage,
            $this->errorType,
            $this->errorData,
            $this->stackTrace
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
