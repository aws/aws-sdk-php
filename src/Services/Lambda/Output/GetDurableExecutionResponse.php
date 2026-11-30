<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\DurableConfig;
use Aws\Services\Lambda\Shape\ErrorObject;
use Aws\Services\Lambda\Shape\ExecutionStatus;
use Aws\Services\Lambda\Shape\PauseDetails;
use Aws\Services\Lambda\Shape\TraceHeader;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * The response from the GetDurableExecution operation, containing detailed information about the durable execution.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class GetDurableExecutionResponse implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#GetDurableExecutionResponse';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DURABLE_EXECUTION_ARN;
    private static Schema $SCHEMA_DURABLE_EXECUTION_NAME;
    private static Schema $SCHEMA_FUNCTION_ARN;
    private static Schema $SCHEMA_START_TIMESTAMP;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_INPUT_PAYLOAD;
    private static Schema $SCHEMA_RESULT;
    private static Schema $SCHEMA_ERROR;
    private static Schema $SCHEMA_END_TIMESTAMP;
    private static Schema $SCHEMA_VERSION;
    private static Schema $SCHEMA_TRACE_HEADER;
    private static Schema $SCHEMA_EXECUTION_DATA_INCLUDED;
    private static Schema $SCHEMA_DURABLE_CONFIG;
    private static Schema $SCHEMA_PAUSE_DETAILS;
    private static Schema $SCHEMA_EXPECTED_EXECUTION_TIMEOUT_TIMESTAMP;

    public readonly ?ExecutionStatus $status;

    /**
     * @param ?string $durableExecutionArn The Amazon Resource Name (ARN) of the durable execution.
     * @param ?string $durableExecutionName The name of the durable execution. This is either the name you provided when
     *        invoking the function, or a system-generated unique identifier if no name was provided.
     * @param ?string $functionArn The Amazon Resource Name (ARN) of the Lambda function that was invoked to start this
     *        durable execution.
     * @param ?float $startTimestamp The date and time when the durable execution started, in Unix timestamp format.
     * @param ?ExecutionStatus $status The durable execution has one of the following statuses: RUNNING – The execution is
     *        running or waiting for pending operations to complete. PAUSING – The execution is waiting for an in-progress
     *        invocation to reach its next checkpoint before it pauses. PAUSED – The execution is paused, and Lambda
     * doesn't
     *        invoke your function. SUCCEEDED – The execution completed successfully. FAILED – The execution completed
     * with an
     *        error. TIMED_OUT – The execution exceeded its execution timeout. STOPPED – A StopDurableExecution request
     * stopped
     *        the execution. DELETING – A DeleteDurableExecution request is deleting the execution and its data.
     * @param ?string $inputPayload The JSON input payload that you provided when you started the durable execution.
     *        Asynchronous invocations support up to 1 MB, and synchronous invocations support up to 6 MB.
     * @param ?string $result The JSON result returned by the durable execution if it completed successfully. This field is
     *        only present when the execution status is SUCCEEDED. Asynchronous invocations support up to 1 MB, and
     * synchronous
     *        invocations support up to 6 MB.
     * @param ?ErrorObject $error Error information if the durable execution failed. This field is only present when the
     *        execution status is FAILED, TIMED_OUT, or STOPPED. The combined size of all error fields is limited to 1 MB.
     * @param ?float $endTimestamp The date and time when the durable execution ended, in Unix timestamp format. This field
     *        is only present if the execution has completed (status is SUCCEEDED, FAILED, TIMED_OUT, or STOPPED).
     * @param ?string $version The version of the Lambda function that was invoked for this durable execution. This ensures
     *        that all replays during the execution use the same function version.
     * @param ?TraceHeader $traceHeader The trace headers associated with the durable execution.
     * @param ?bool $executionDataIncluded Indicates whether execution data is included in this response. Returns false when
     *        IncludeExecutionData is set to false in the request.
     * @param ?DurableConfig $durableConfig Configuration settings for the durable execution, including execution timeout,
     *        retention period for execution history, and an optional ARN of the Key Management Service (KMS) customer
     * managed key
     *        that is used to encrypt your durable execution's payload data, including input, output, and error payloads.
     * @param ?PauseDetails $pauseDetails The details of the pause, including when you requested it and whether it pauses
     *        the execution timeout. This field is only present when the execution status is PAUSING or PAUSED.
     * @param ?float $expectedExecutionTimeoutTimestamp The date and time when the durable execution will time out, in Unix
     *        timestamp format. This value includes any extension from time the execution spent paused. While the execution
     * is
     *        paused with its execution timeout paused, this value is 366 days after the start time. This field isn't
     * present for
     *        completed executions.
     */
    public function __construct(
        public readonly ?string $durableExecutionArn = null,
        public readonly ?string $durableExecutionName = null,
        public readonly ?string $functionArn = null,
        public readonly ?float $startTimestamp = null,
        ExecutionStatus|string|null $status = null,
        /** @sensitive */
        public readonly ?string $inputPayload = null,
        /** @sensitive */
        public readonly ?string $result = null,
        public readonly ?ErrorObject $error = null,
        public readonly ?float $endTimestamp = null,
        public readonly ?string $version = null,
        public readonly ?TraceHeader $traceHeader = null,
        public readonly ?bool $executionDataIncluded = null,
        public readonly ?DurableConfig $durableConfig = null,
        public readonly ?PauseDetails $pauseDetails = null,
        public readonly ?float $expectedExecutionTimeoutTimestamp = null
    ) {
        $this->status = $status === null || $status instanceof ExecutionStatus ? $status : ExecutionStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::getDurableExecutionResponse();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DURABLE_EXECUTION_ARN = $m[0];
        self::$SCHEMA_DURABLE_EXECUTION_NAME = $m[1];
        self::$SCHEMA_FUNCTION_ARN = $m[2];
        self::$SCHEMA_START_TIMESTAMP = $m[3];
        self::$SCHEMA_STATUS = $m[4];
        self::$SCHEMA_INPUT_PAYLOAD = $m[5];
        self::$SCHEMA_RESULT = $m[6];
        self::$SCHEMA_ERROR = $m[7];
        self::$SCHEMA_END_TIMESTAMP = $m[8];
        self::$SCHEMA_VERSION = $m[9];
        self::$SCHEMA_TRACE_HEADER = $m[10];
        self::$SCHEMA_EXECUTION_DATA_INCLUDED = $m[11];
        self::$SCHEMA_DURABLE_CONFIG = $m[12];
        self::$SCHEMA_PAUSE_DETAILS = $m[13];
        self::$SCHEMA_EXPECTED_EXECUTION_TIMEOUT_TIMESTAMP = $m[14];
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
        if (isset($this->durableExecutionName)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_NAME, $this->durableExecutionName, 1);
        }
        if (isset($this->functionArn)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ARN, $this->functionArn, 2);
        }
        if (isset($this->startTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIMESTAMP, $this->startTimestamp, 3);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 4);
        }
        if (isset($this->inputPayload)) {
            $serializer->serializeString(self::$SCHEMA_INPUT_PAYLOAD, $this->inputPayload, 5);
        }
        if (isset($this->result)) {
            $serializer->serializeString(self::$SCHEMA_RESULT, $this->result, 6);
        }
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 7);
        }
        if (isset($this->endTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIMESTAMP, $this->endTimestamp, 8);
        }
        if (isset($this->version)) {
            $serializer->serializeString(self::$SCHEMA_VERSION, $this->version, 9);
        }
        if (isset($this->traceHeader)) {
            $serializer->serializeStruct(self::$SCHEMA_TRACE_HEADER, $this->traceHeader, 10);
        }
        if (isset($this->executionDataIncluded)) {
            $serializer->serializeBoolean(self::$SCHEMA_EXECUTION_DATA_INCLUDED, $this->executionDataIncluded, 11);
        }
        if (isset($this->durableConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DURABLE_CONFIG, $this->durableConfig, 12);
        }
        if (isset($this->pauseDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_PAUSE_DETAILS, $this->pauseDetails, 13);
        }
        if (isset($this->expectedExecutionTimeoutTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EXPECTED_EXECUTION_TIMEOUT_TIMESTAMP, $this->expectedExecutionTimeoutTimestamp, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->durableExecutionArn,
            1 => $this->durableExecutionName,
            2 => $this->functionArn,
            3 => $this->startTimestamp,
            4 => $this->status,
            5 => $this->inputPayload,
            6 => $this->result,
            7 => $this->error,
            8 => $this->endTimestamp,
            9 => $this->version,
            10 => $this->traceHeader,
            11 => $this->executionDataIncluded,
            12 => $this->durableConfig,
            13 => $this->pauseDetails,
            14 => $this->expectedExecutionTimeoutTimestamp,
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
            $this->durableExecutionName,
            $this->functionArn,
            $this->startTimestamp,
            $this->status,
            $this->inputPayload,
            $this->result,
            $this->error,
            $this->endTimestamp,
            $this->version,
            $this->traceHeader,
            $this->executionDataIncluded,
            $this->durableConfig,
            $this->pauseDetails,
            $this->expectedExecutionTimeoutTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
