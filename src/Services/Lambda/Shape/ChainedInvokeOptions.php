<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Shape;

use Aws\Services\Lambda\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Configuration options for chained function invocations in durable executions, including retry settings and timeout
 * configuration.
 */
final class ChainedInvokeOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ChainedInvokeOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_TENANT_ID;
    private static Schema $SCHEMA_CLIENT_CONTEXT;
    private static Schema $SCHEMA_X_AMZN_TRACE_ID;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function to invoke.
     * @param ?string $tenantId The tenant identifier for the chained invocation.
     * @param ?string $clientContext Up to 3,583 bytes of base64-encoded data about the invoking durable function to pass to
     *        the invoked function in the context object.
     * @param ?string $xAmznTraceId The X-Ray trace header to use when starting the chained invocation. This parameter is
     *        optional. If you omit this value, the child invocation inherits the parent durable execution's trace header.
     * Specify
     *        this value on the START update for the chained invocation operation. For more information about the header
     * format,
     *        see Tracing header in the X-Ray Developer Guide.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $tenantId = null,
        public readonly ?string $clientContext = null,
        public readonly ?string $xAmznTraceId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::chainedInvokeOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_TENANT_ID = $m[1];
        self::$SCHEMA_CLIENT_CONTEXT = $m[2];
        self::$SCHEMA_X_AMZN_TRACE_ID = $m[3];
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
        if (isset($this->tenantId)) {
            $serializer->serializeString(self::$SCHEMA_TENANT_ID, $this->tenantId, 1);
        }
        if (isset($this->clientContext)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_CONTEXT, $this->clientContext, 2);
        }
        if (isset($this->xAmznTraceId)) {
            $serializer->serializeString(self::$SCHEMA_X_AMZN_TRACE_ID, $this->xAmznTraceId, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->tenantId,
            2 => $this->clientContext,
            3 => $this->xAmznTraceId,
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
            $this->tenantId,
            $this->clientContext,
            $this->xAmznTraceId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
