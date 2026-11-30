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
 * Information about an operation within a durable execution.
 */
final class Operation implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#Operation';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_START_TIMESTAMP;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_PARENT_ID;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_SUB_TYPE;
    private static Schema $SCHEMA_END_TIMESTAMP;
    private static Schema $SCHEMA_EXECUTION_DETAILS;
    private static Schema $SCHEMA_CONTEXT_DETAILS;
    private static Schema $SCHEMA_STEP_DETAILS;
    private static Schema $SCHEMA_WAIT_DETAILS;
    private static Schema $SCHEMA_CALLBACK_DETAILS;
    private static Schema $SCHEMA_CHAINED_INVOKE_DETAILS;

    public readonly ?OperationType $type;
    public readonly ?OperationStatus $status;

    /**
     * @param ?string $id The unique identifier for this operation.
     * @param ?OperationType $type The type of operation.
     * @param ?float $startTimestamp The date and time when the operation started, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?OperationStatus $status The current status of the operation.
     * @param ?string $parentId The unique identifier of the parent operation, if this operation is running within a child
     *        context.
     * @param ?string $name The customer-provided name for this operation.
     * @param ?string $subType The subtype of the operation, providing additional categorization.
     * @param ?float $endTimestamp The date and time when the operation ended, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?ExecutionDetails $executionDetails Details about the execution, if this operation represents an execution.
     * @param ?ContextDetails $contextDetails Details about the context, if this operation represents a context.
     * @param ?StepDetails $stepDetails Details about the step, if this operation represents a step.
     * @param ?WaitDetails $waitDetails Details about the wait operation, if this operation represents a wait.
     */
    public function __construct(
        public readonly ?string $id = null,
        OperationType|string|null $type = null,
        public readonly ?float $startTimestamp = null,
        OperationStatus|string|null $status = null,
        public readonly ?string $parentId = null,
        public readonly ?string $name = null,
        public readonly ?string $subType = null,
        public readonly ?float $endTimestamp = null,
        public readonly ?ExecutionDetails $executionDetails = null,
        public readonly ?ContextDetails $contextDetails = null,
        public readonly ?StepDetails $stepDetails = null,
        public readonly ?WaitDetails $waitDetails = null,
        public readonly ?CallbackDetails $callbackDetails = null,
        public readonly ?ChainedInvokeDetails $chainedInvokeDetails = null
    ) {
        $this->type = $type === null || $type instanceof OperationType ? $type : OperationType::fromValue($type);
        $this->status = $status === null || $status instanceof OperationStatus ? $status : OperationStatus::fromValue($status);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::operation();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_START_TIMESTAMP = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_PARENT_ID = $m[4];
        self::$SCHEMA_NAME = $m[5];
        self::$SCHEMA_SUB_TYPE = $m[6];
        self::$SCHEMA_END_TIMESTAMP = $m[7];
        self::$SCHEMA_EXECUTION_DETAILS = $m[8];
        self::$SCHEMA_CONTEXT_DETAILS = $m[9];
        self::$SCHEMA_STEP_DETAILS = $m[10];
        self::$SCHEMA_WAIT_DETAILS = $m[11];
        self::$SCHEMA_CALLBACK_DETAILS = $m[12];
        self::$SCHEMA_CHAINED_INVOKE_DETAILS = $m[13];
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
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 0);
        }
        if (isset($this->type)) {
            $serializer->serializeString(self::$SCHEMA_TYPE, $this->type->value, 1);
        }
        if (isset($this->startTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_START_TIMESTAMP, $this->startTimestamp, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status->value, 3);
        }
        if (isset($this->parentId)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_ID, $this->parentId, 4);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 5);
        }
        if (isset($this->subType)) {
            $serializer->serializeString(self::$SCHEMA_SUB_TYPE, $this->subType, 6);
        }
        if (isset($this->endTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_END_TIMESTAMP, $this->endTimestamp, 7);
        }
        if (isset($this->executionDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_EXECUTION_DETAILS, $this->executionDetails, 8);
        }
        if (isset($this->contextDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_DETAILS, $this->contextDetails, 9);
        }
        if (isset($this->stepDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_STEP_DETAILS, $this->stepDetails, 10);
        }
        if (isset($this->waitDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_WAIT_DETAILS, $this->waitDetails, 11);
        }
        if (isset($this->callbackDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CALLBACK_DETAILS, $this->callbackDetails, 12);
        }
        if (isset($this->chainedInvokeDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CHAINED_INVOKE_DETAILS, $this->chainedInvokeDetails, 13);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->type,
            2 => $this->startTimestamp,
            3 => $this->status,
            4 => $this->parentId,
            5 => $this->name,
            6 => $this->subType,
            7 => $this->endTimestamp,
            8 => $this->executionDetails,
            9 => $this->contextDetails,
            10 => $this->stepDetails,
            11 => $this->waitDetails,
            12 => $this->callbackDetails,
            13 => $this->chainedInvokeDetails,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->id,
            $this->type,
            $this->startTimestamp,
            $this->status,
            $this->parentId,
            $this->name,
            $this->subType,
            $this->endTimestamp,
            $this->executionDetails,
            $this->contextDetails,
            $this->stepDetails,
            $this->waitDetails,
            $this->callbackDetails,
            $this->chainedInvokeDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
