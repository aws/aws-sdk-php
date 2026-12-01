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
 * An update to be applied to an operation during checkpointing.
 */
final class OperationUpdate implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#OperationUpdate';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_TYPE;
    private static Schema $SCHEMA_ACTION;
    private static Schema $SCHEMA_PARENT_ID;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_SUB_TYPE;
    private static Schema $SCHEMA_PAYLOAD;
    private static Schema $SCHEMA_ERROR;
    private static Schema $SCHEMA_CONTEXT_OPTIONS;
    private static Schema $SCHEMA_STEP_OPTIONS;
    private static Schema $SCHEMA_WAIT_OPTIONS;
    private static Schema $SCHEMA_CALLBACK_OPTIONS;
    private static Schema $SCHEMA_CHAINED_INVOKE_OPTIONS;

    public readonly ?OperationType $type;
    public readonly ?OperationAction $action;

    /**
     * @param ?string $id The unique identifier for this operation.
     * @param ?OperationType $type The type of operation to update.
     * @param ?OperationAction $action The action to take on the operation.
     * @param ?string $parentId The unique identifier of the parent operation, if this operation is running within a child
     *        context.
     * @param ?string $name The customer-provided name for this operation.
     * @param ?string $subType The subtype of the operation, providing additional categorization.
     * @param ?string $payload The payload for successful operations. The maximum payload size is 6 MB for synchronous
     *        EXECUTION operations (RequestResponse invocationType), and 1 MB for asynchronous EXECUTION (Event
     * invocationType),
     *        CHAINED_INVOKE, CONTEXT, STEP, WAIT, and CALLBACK operations.
     * @param ?ErrorObject $error The error information for failed operations. The combined size of all error fields is
     *        limited to 1 MB.
     * @param ?ContextOptions $contextOptions Options for context operations.
     * @param ?StepOptions $stepOptions Options for step operations.
     * @param ?WaitOptions $waitOptions Options for wait operations.
     */
    public function __construct(
        public readonly ?string $id = null,
        OperationType|string|null $type = null,
        OperationAction|string|null $action = null,
        public readonly ?string $parentId = null,
        public readonly ?string $name = null,
        public readonly ?string $subType = null,
        /** @sensitive */
        public readonly ?string $payload = null,
        public readonly ?ErrorObject $error = null,
        public readonly ?ContextOptions $contextOptions = null,
        public readonly ?StepOptions $stepOptions = null,
        public readonly ?WaitOptions $waitOptions = null,
        public readonly ?CallbackOptions $callbackOptions = null,
        public readonly ?ChainedInvokeOptions $chainedInvokeOptions = null
    ) {
        $this->type = $type === null || $type instanceof OperationType ? $type : OperationType::fromValue($type);
        $this->action = $action === null || $action instanceof OperationAction ? $action : OperationAction::fromValue($action);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::operationUpdate();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_TYPE = $m[1];
        self::$SCHEMA_ACTION = $m[2];
        self::$SCHEMA_PARENT_ID = $m[3];
        self::$SCHEMA_NAME = $m[4];
        self::$SCHEMA_SUB_TYPE = $m[5];
        self::$SCHEMA_PAYLOAD = $m[6];
        self::$SCHEMA_ERROR = $m[7];
        self::$SCHEMA_CONTEXT_OPTIONS = $m[8];
        self::$SCHEMA_STEP_OPTIONS = $m[9];
        self::$SCHEMA_WAIT_OPTIONS = $m[10];
        self::$SCHEMA_CALLBACK_OPTIONS = $m[11];
        self::$SCHEMA_CHAINED_INVOKE_OPTIONS = $m[12];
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
        if (isset($this->action)) {
            $serializer->serializeString(self::$SCHEMA_ACTION, $this->action->value, 2);
        }
        if (isset($this->parentId)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_ID, $this->parentId, 3);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 4);
        }
        if (isset($this->subType)) {
            $serializer->serializeString(self::$SCHEMA_SUB_TYPE, $this->subType, 5);
        }
        if (isset($this->payload)) {
            $serializer->serializeString(self::$SCHEMA_PAYLOAD, $this->payload, 6);
        }
        if (isset($this->error)) {
            $serializer->serializeStruct(self::$SCHEMA_ERROR, $this->error, 7);
        }
        if (isset($this->contextOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_OPTIONS, $this->contextOptions, 8);
        }
        if (isset($this->stepOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_STEP_OPTIONS, $this->stepOptions, 9);
        }
        if (isset($this->waitOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_WAIT_OPTIONS, $this->waitOptions, 10);
        }
        if (isset($this->callbackOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CALLBACK_OPTIONS, $this->callbackOptions, 11);
        }
        if (isset($this->chainedInvokeOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_CHAINED_INVOKE_OPTIONS, $this->chainedInvokeOptions, 12);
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
            2 => $this->action,
            3 => $this->parentId,
            4 => $this->name,
            5 => $this->subType,
            6 => $this->payload,
            7 => $this->error,
            8 => $this->contextOptions,
            9 => $this->stepOptions,
            10 => $this->waitOptions,
            11 => $this->callbackOptions,
            12 => $this->chainedInvokeOptions,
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
            $this->action,
            $this->parentId,
            $this->name,
            $this->subType,
            $this->payload,
            $this->error,
            $this->contextOptions,
            $this->stepOptions,
            $this->waitOptions,
            $this->callbackOptions,
            $this->chainedInvokeOptions
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
