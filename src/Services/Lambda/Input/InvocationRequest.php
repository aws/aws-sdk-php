<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\InvocationType;
use Aws\Services\Lambda\Shape\LogType;
use JsonSerializable;
use Psr\Http\Message\StreamInterface;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class InvocationRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#InvocationRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_INVOCATION_TYPE;
    private static Schema $SCHEMA_LOG_TYPE;
    private static Schema $SCHEMA_CLIENT_CONTEXT;
    private static Schema $SCHEMA_DURABLE_EXECUTION_NAME;
    private static Schema $SCHEMA_PAYLOAD;
    private static Schema $SCHEMA_QUALIFIER;
    private static Schema $SCHEMA_TENANT_ID;

    public readonly ?InvocationType $invocationType;
    public readonly ?LogType $logType;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function, version, or alias. Name formats Function name
     *        – my-function (name-only), my-function:v1 (with alias). Function ARN –
     *        arn:aws:lambda:us-west-2:123456789012:function:my-function. Partial ARN – 123456789012:function:my-function.
     * You
     *        can append a version number or alias to any of the formats. The length constraint applies only to the full
     * ARN. If
     *        you specify only the function name, it is limited to 64 characters in length.
     * @param ?InvocationType $invocationType Choose from the following options. RequestResponse (default) – Invoke the
     *        function synchronously. Keep the connection open until the function returns a response or times out. The API
     * response
     *        includes the function response and additional data. Event – Invoke the function asynchronously. Send events
     * that
     *        fail multiple times to the function's dead-letter queue (if one is configured). The API response only includes
     * a
     *        status code. DryRun – Validate parameter values and verify that the user or role has permission to invoke
     * the
     *        function.
     * @param ?LogType $logType Set to Tail to include the execution log in the response. Applies to synchronously invoked
     *        functions only.
     * @param ?string $clientContext Up to 3,583 bytes of base64-encoded data about the invoking client to pass to the
     *        function in the context object. Lambda passes the ClientContext object to your function for synchronous
     * invocations
     *        only. ClientContext is logged to CloudTrail if you turn on data events.
     * @param ?string $durableExecutionName A unique name for the durable execution. If you invoke a durable function using
     *        a name that already exists with the same payload, Lambda returns the existing execution instead of creating a
     *        duplicate. If the payload differs, Lambda returns a DurableExecutionAlreadyStartedException error. If not
     * specified,
     *        Lambda generates a unique identifier automatically. For more information, see Execution names.
     * @param string|StreamInterface|null $payload The JSON that you want to provide to your Lambda function as input. The
     *        maximum payload size is 6 MB for synchronous invocations and 1 MB for asynchronous invocations. You can enter
     * the
     *        JSON directly. For example, --payload '{ "key": "value" }'. You can also specify a file path. For example,
     * --payload
     *        file://payload.json.
     * @param ?string $qualifier Specify a version or alias to invoke a published version of the function.
     * @param ?string $tenantId The identifier of the tenant in a multi-tenant Lambda function.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        InvocationType|string|null $invocationType = null,
        LogType|string|null $logType = null,
        public readonly ?string $clientContext = null,
        public readonly ?string $durableExecutionName = null,
        /** @sensitive */
        public readonly string|StreamInterface|null $payload = null,
        public readonly ?string $qualifier = null,
        public readonly ?string $tenantId = null
    ) {
        $this->invocationType = $invocationType === null || $invocationType instanceof InvocationType ? $invocationType : InvocationType::fromValue($invocationType);
        $this->logType = $logType === null || $logType instanceof LogType ? $logType : LogType::fromValue($logType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::invocationRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_INVOCATION_TYPE = $m[1];
        self::$SCHEMA_LOG_TYPE = $m[2];
        self::$SCHEMA_CLIENT_CONTEXT = $m[3];
        self::$SCHEMA_DURABLE_EXECUTION_NAME = $m[4];
        self::$SCHEMA_PAYLOAD = $m[5];
        self::$SCHEMA_QUALIFIER = $m[6];
        self::$SCHEMA_TENANT_ID = $m[7];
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
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 0);
        }
        if (isset($this->invocationType)) {
            $serializer->serializeString(self::$SCHEMA_INVOCATION_TYPE, $this->invocationType->value, 1);
        }
        if (isset($this->logType)) {
            $serializer->serializeString(self::$SCHEMA_LOG_TYPE, $this->logType->value, 2);
        }
        if (isset($this->clientContext)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_CONTEXT, $this->clientContext, 3);
        }
        if (isset($this->durableExecutionName)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_NAME, $this->durableExecutionName, 4);
        }
        if (isset($this->payload)) {
            $serializer->serializeBlob(self::$SCHEMA_PAYLOAD, $this->payload, 5);
        }
        if (isset($this->qualifier)) {
            $serializer->serializeString(self::$SCHEMA_QUALIFIER, $this->qualifier, 6);
        }
        if (isset($this->tenantId)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_ID, $this->tenantId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->invocationType,
            2 => $this->logType,
            3 => $this->clientContext,
            4 => $this->durableExecutionName,
            5 => $this->payload,
            6 => $this->qualifier,
            7 => $this->tenantId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionName,
            $this->invocationType,
            $this->logType,
            $this->clientContext,
            $this->durableExecutionName,
            $this->payload,
            $this->qualifier,
            $this->tenantId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
