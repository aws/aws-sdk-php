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
 * Contains details about a chained function invocation that has started execution, including start time and execution
 * context.
 */
final class ChainedInvokeStartedDetails implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#ChainedInvokeStartedDetails';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_TENANT_ID;
    private static Schema $SCHEMA_INPUT;
    private static Schema $SCHEMA_EXECUTED_VERSION;
    private static Schema $SCHEMA_DURABLE_EXECUTION_ARN;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function being invoked.
     * @param ?string $tenantId The tenant identifier for the chained invocation.
     * @param ?EventInput $input The JSON input payload provided to the chained invocation.
     * @param ?string $executedVersion The version of the function that was executed.
     * @param ?string $durableExecutionArn The Amazon Resource Name (ARN) that identifies the durable execution.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $tenantId = null,
        public readonly ?EventInput $input = null,
        public readonly ?string $executedVersion = null,
        public readonly ?string $durableExecutionArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::chainedInvokeStartedDetails();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_TENANT_ID = $m[1];
        self::$SCHEMA_INPUT = $m[2];
        self::$SCHEMA_EXECUTED_VERSION = $m[3];
        self::$SCHEMA_DURABLE_EXECUTION_ARN = $m[4];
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
        if (isset($this->input)) {
            $serializer->serializeStruct(self::$SCHEMA_INPUT, $this->input, 2);
        }
        if (isset($this->executedVersion)) {
            $serializer->serializeString(self::$SCHEMA_EXECUTED_VERSION, $this->executedVersion, 3);
        }
        if (isset($this->durableExecutionArn)) {
            $serializer->serializeString(self::$SCHEMA_DURABLE_EXECUTION_ARN, $this->durableExecutionArn, 4);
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
            2 => $this->input,
            3 => $this->executedVersion,
            4 => $this->durableExecutionArn,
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
            $this->input,
            $this->executedVersion,
            $this->durableExecutionArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
