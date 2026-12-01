<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use JsonSerializable;
use Psr\Http\Message\StreamInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class InvocationResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#InvocationResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_STATUS_CODE;
    private static Schema $SCHEMA_FUNCTION_ERROR;
    private static Schema $SCHEMA_LOG_RESULT;
    private static Schema $SCHEMA_PAYLOAD;
    private static Schema $SCHEMA_EXECUTED_VERSION;
    private static Schema $SCHEMA_DURABLE_EXECUTION_ARN;

    public readonly int $statusCode;

    /**
     * @param ?int $statusCode The HTTP status code is in the 200 range for a successful request. For the RequestResponse
     *        invocation type, this status code is 200. For the Event invocation type, this status code is 202. For the
     * DryRun
     *        invocation type, the status code is 204.
     * @param ?string $functionError If present, indicates that an error occurred during function execution. Details about
     *        the error are included in the response payload.
     * @param ?string $logResult The last 4 KB of the execution log, which is base64-encoded.
     * @param string|StreamInterface|null $payload The response from the function, or an error object.
     * @param ?string $executedVersion The version of the function that executed. When you invoke a function with an alias,
     *        this indicates which version the alias resolved to.
     * @param ?string $durableExecutionArn The ARN of the durable execution that was started. This is returned when invoking
     *        a durable function and provides a unique identifier for tracking the execution.
     */
    public function __construct(
        ?int $statusCode = null,
        public readonly ?string $functionError = null,
        public readonly ?string $logResult = null,
        /** @sensitive */
        public readonly string|StreamInterface|null $payload = null,
        public readonly ?string $executedVersion = null,
        public readonly ?string $durableExecutionArn = null
    ) {
        $this->statusCode = $statusCode ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invocationResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_STATUS_CODE = $m[0];
        self::$SCHEMA_FUNCTION_ERROR = $m[1];
        self::$SCHEMA_LOG_RESULT = $m[2];
        self::$SCHEMA_PAYLOAD = $m[3];
        self::$SCHEMA_EXECUTED_VERSION = $m[4];
        self::$SCHEMA_DURABLE_EXECUTION_ARN = $m[5];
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
        $serializer->serializeInteger(self::$SCHEMA_STATUS_CODE, $this->statusCode, 0);
        if (isset($this->functionError)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ERROR, $this->functionError, 1);
        }
        if (isset($this->logResult)) {
            $serializer->serializeString(self::$SCHEMA_LOG_RESULT, $this->logResult, 2);
        }
        if (isset($this->payload)) {
            $serializer->serializeBlob(self::$SCHEMA_PAYLOAD, $this->payload, 3);
        }
        if (isset($this->executedVersion)) {
            $serializer->serializeString(self::$SCHEMA_EXECUTED_VERSION, $this->executedVersion, 4);
        }
        if (isset($this->durableExecutionArn)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_ARN, $this->durableExecutionArn, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->statusCode,
            1 => $this->functionError,
            2 => $this->logResult,
            3 => $this->payload,
            4 => $this->executedVersion,
            5 => $this->durableExecutionArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->statusCode,
            $this->functionError,
            $this->logResult,
            $this->payload,
            $this->executedVersion,
            $this->durableExecutionArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
