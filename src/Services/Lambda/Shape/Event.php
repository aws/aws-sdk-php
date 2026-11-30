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
 * An event that occurred during the execution of a durable function.
 */
final class Event implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#Event';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_EVENT_ID;
    private static Schema $SCHEMA_EVENT_TYPE;
    private static Schema $SCHEMA_SUB_TYPE;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_EVENT_TIMESTAMP;
    private static Schema $SCHEMA_PARENT_ID;
    private static Schema $SCHEMA_EXECUTION_STARTED_DETAILS;
    private static Schema $SCHEMA_EXECUTION_SUCCEEDED_DETAILS;
    private static Schema $SCHEMA_EXECUTION_FAILED_DETAILS;
    private static Schema $SCHEMA_EXECUTION_TIMED_OUT_DETAILS;
    private static Schema $SCHEMA_EXECUTION_STOPPED_DETAILS;
    private static Schema $SCHEMA_CONTEXT_STARTED_DETAILS;
    private static Schema $SCHEMA_CONTEXT_SUCCEEDED_DETAILS;
    private static Schema $SCHEMA_CONTEXT_FAILED_DETAILS;
    private static Schema $SCHEMA_WAIT_STARTED_DETAILS;
    private static Schema $SCHEMA_WAIT_SUCCEEDED_DETAILS;
    private static Schema $SCHEMA_WAIT_CANCELLED_DETAILS;
    private static Schema $SCHEMA_STEP_STARTED_DETAILS;
    private static Schema $SCHEMA_STEP_SUCCEEDED_DETAILS;
    private static Schema $SCHEMA_STEP_FAILED_DETAILS;
    private static Schema $SCHEMA_CHAINED_INVOKE_STARTED_DETAILS;
    private static Schema $SCHEMA_CHAINED_INVOKE_SUCCEEDED_DETAILS;
    private static Schema $SCHEMA_CHAINED_INVOKE_FAILED_DETAILS;
    private static Schema $SCHEMA_CHAINED_INVOKE_TIMED_OUT_DETAILS;
    private static Schema $SCHEMA_CHAINED_INVOKE_STOPPED_DETAILS;
    private static Schema $SCHEMA_CALLBACK_STARTED_DETAILS;
    private static Schema $SCHEMA_CALLBACK_SUCCEEDED_DETAILS;
    private static Schema $SCHEMA_CALLBACK_FAILED_DETAILS;
    private static Schema $SCHEMA_CALLBACK_TIMED_OUT_DETAILS;
    private static Schema $SCHEMA_INVOCATION_COMPLETED_DETAILS;
    private static Schema $SCHEMA_EXECUTION_PAUSED_DETAILS;
    private static Schema $SCHEMA_EXECUTION_RESUMED_DETAILS;

    public readonly int $eventId;
    public readonly ?EventType $eventType;

    /**
     * @param ?int $eventId The unique identifier for this event. Event IDs increment sequentially.
     * @param ?EventType $eventType The type of event that occurred.
     * @param ?string $subType The subtype of the event, providing additional categorization.
     * @param ?string $id The unique identifier for this operation.
     * @param ?string $name The customer-provided name for this operation.
     * @param ?float $eventTimestamp The date and time when this event occurred, in ISO-8601 format
     *        (YYYY-MM-DDThh:mm:ss.sTZD).
     * @param ?string $parentId The unique identifier of the parent operation, if this operation is running within a child
     *        context.
     * @param ?ExecutionStartedDetails $executionStartedDetails Details about an execution that started.
     * @param ?ExecutionSucceededDetails $executionSucceededDetails Details about an execution that succeeded.
     * @param ?ExecutionFailedDetails $executionFailedDetails Details about an execution that failed.
     * @param ?ExecutionTimedOutDetails $executionTimedOutDetails Details about an execution that timed out.
     * @param ?ExecutionStoppedDetails $executionStoppedDetails Details about an execution that was stopped.
     * @param ?ContextStartedDetails $contextStartedDetails Details about a context that started.
     * @param ?ContextSucceededDetails $contextSucceededDetails Details about a context that succeeded.
     * @param ?ContextFailedDetails $contextFailedDetails Details about a context that failed.
     * @param ?WaitStartedDetails $waitStartedDetails Details about a wait operation that started.
     * @param ?WaitSucceededDetails $waitSucceededDetails Details about a wait operation that succeeded.
     * @param ?WaitCancelledDetails $waitCancelledDetails Details about a wait operation that was cancelled.
     * @param ?StepStartedDetails $stepStartedDetails Details about a step that started.
     * @param ?StepSucceededDetails $stepSucceededDetails Details about a step that succeeded.
     * @param ?StepFailedDetails $stepFailedDetails Details about a step that failed.
     * @param ?ChainedInvokeSucceededDetails $chainedInvokeSucceededDetails Details about a chained invocation that
     *        succeeded.
     * @param ?ChainedInvokeTimedOutDetails $chainedInvokeTimedOutDetails Details about a chained invocation that timed out.
     * @param ?ChainedInvokeStoppedDetails $chainedInvokeStoppedDetails Details about a chained invocation that was stopped.
     * @param ?InvocationCompletedDetails $invocationCompletedDetails Details about a function invocation that completed.
     * @param ?ExecutionPausedDetails $executionPausedDetails The details of an ExecutionPaused event.
     * @param ?ExecutionResumedDetails $executionResumedDetails The details of an ExecutionResumed event.
     */
    public function __construct(
        ?int $eventId = null,
        EventType|string|null $eventType = null,
        public readonly ?string $subType = null,
        public readonly ?string $id = null,
        public readonly ?string $name = null,
        public readonly ?float $eventTimestamp = null,
        public readonly ?string $parentId = null,
        public readonly ?ExecutionStartedDetails $executionStartedDetails = null,
        public readonly ?ExecutionSucceededDetails $executionSucceededDetails = null,
        public readonly ?ExecutionFailedDetails $executionFailedDetails = null,
        public readonly ?ExecutionTimedOutDetails $executionTimedOutDetails = null,
        public readonly ?ExecutionStoppedDetails $executionStoppedDetails = null,
        public readonly ?ContextStartedDetails $contextStartedDetails = null,
        public readonly ?ContextSucceededDetails $contextSucceededDetails = null,
        public readonly ?ContextFailedDetails $contextFailedDetails = null,
        public readonly ?WaitStartedDetails $waitStartedDetails = null,
        public readonly ?WaitSucceededDetails $waitSucceededDetails = null,
        public readonly ?WaitCancelledDetails $waitCancelledDetails = null,
        public readonly ?StepStartedDetails $stepStartedDetails = null,
        public readonly ?StepSucceededDetails $stepSucceededDetails = null,
        public readonly ?StepFailedDetails $stepFailedDetails = null,
        public readonly ?ChainedInvokeStartedDetails $chainedInvokeStartedDetails = null,
        public readonly ?ChainedInvokeSucceededDetails $chainedInvokeSucceededDetails = null,
        public readonly ?ChainedInvokeFailedDetails $chainedInvokeFailedDetails = null,
        public readonly ?ChainedInvokeTimedOutDetails $chainedInvokeTimedOutDetails = null,
        public readonly ?ChainedInvokeStoppedDetails $chainedInvokeStoppedDetails = null,
        public readonly ?CallbackStartedDetails $callbackStartedDetails = null,
        public readonly ?CallbackSucceededDetails $callbackSucceededDetails = null,
        public readonly ?CallbackFailedDetails $callbackFailedDetails = null,
        public readonly ?CallbackTimedOutDetails $callbackTimedOutDetails = null,
        public readonly ?InvocationCompletedDetails $invocationCompletedDetails = null,
        public readonly ?ExecutionPausedDetails $executionPausedDetails = null,
        public readonly ?ExecutionResumedDetails $executionResumedDetails = null
    ) {
        $this->eventId = $eventId ?? 1;
        $this->eventType = $eventType === null || $eventType instanceof EventType ? $eventType : EventType::fromValue($eventType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::event();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_EVENT_ID = $m[0];
        self::$SCHEMA_EVENT_TYPE = $m[1];
        self::$SCHEMA_SUB_TYPE = $m[2];
        self::$SCHEMA_ID = $m[3];
        self::$SCHEMA_NAME = $m[4];
        self::$SCHEMA_EVENT_TIMESTAMP = $m[5];
        self::$SCHEMA_PARENT_ID = $m[6];
        self::$SCHEMA_EXECUTION_STARTED_DETAILS = $m[7];
        self::$SCHEMA_EXECUTION_SUCCEEDED_DETAILS = $m[8];
        self::$SCHEMA_EXECUTION_FAILED_DETAILS = $m[9];
        self::$SCHEMA_EXECUTION_TIMED_OUT_DETAILS = $m[10];
        self::$SCHEMA_EXECUTION_STOPPED_DETAILS = $m[11];
        self::$SCHEMA_CONTEXT_STARTED_DETAILS = $m[12];
        self::$SCHEMA_CONTEXT_SUCCEEDED_DETAILS = $m[13];
        self::$SCHEMA_CONTEXT_FAILED_DETAILS = $m[14];
        self::$SCHEMA_WAIT_STARTED_DETAILS = $m[15];
        self::$SCHEMA_WAIT_SUCCEEDED_DETAILS = $m[16];
        self::$SCHEMA_WAIT_CANCELLED_DETAILS = $m[17];
        self::$SCHEMA_STEP_STARTED_DETAILS = $m[18];
        self::$SCHEMA_STEP_SUCCEEDED_DETAILS = $m[19];
        self::$SCHEMA_STEP_FAILED_DETAILS = $m[20];
        self::$SCHEMA_CHAINED_INVOKE_STARTED_DETAILS = $m[21];
        self::$SCHEMA_CHAINED_INVOKE_SUCCEEDED_DETAILS = $m[22];
        self::$SCHEMA_CHAINED_INVOKE_FAILED_DETAILS = $m[23];
        self::$SCHEMA_CHAINED_INVOKE_TIMED_OUT_DETAILS = $m[24];
        self::$SCHEMA_CHAINED_INVOKE_STOPPED_DETAILS = $m[25];
        self::$SCHEMA_CALLBACK_STARTED_DETAILS = $m[26];
        self::$SCHEMA_CALLBACK_SUCCEEDED_DETAILS = $m[27];
        self::$SCHEMA_CALLBACK_FAILED_DETAILS = $m[28];
        self::$SCHEMA_CALLBACK_TIMED_OUT_DETAILS = $m[29];
        self::$SCHEMA_INVOCATION_COMPLETED_DETAILS = $m[30];
        self::$SCHEMA_EXECUTION_PAUSED_DETAILS = $m[31];
        self::$SCHEMA_EXECUTION_RESUMED_DETAILS = $m[32];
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
        $serializer->serializeInteger(self::$SCHEMA_EVENT_ID, $this->eventId, 0);
        if (isset($this->eventType)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_TYPE, $this->eventType->value, 1);
        }
        if (isset($this->subType)) {
            $serializer->serializeString(self::$SCHEMA_SUB_TYPE, $this->subType, 2);
        }
        if (isset($this->id)) {
            $serializer->serializeString(self::$SCHEMA_ID, $this->id, 3);
        }
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 4);
        }
        if (isset($this->eventTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_EVENT_TIMESTAMP, $this->eventTimestamp, 5);
        }
        if (isset($this->parentId)) {
            $serializer->serializeString(self::$SCHEMA_PARENT_ID, $this->parentId, 6);
        }
        if (isset($this->executionStartedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_EXECUTION_STARTED_DETAILS, $this->executionStartedDetails, 7);
        }
        if (isset($this->executionSucceededDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_EXECUTION_SUCCEEDED_DETAILS, $this->executionSucceededDetails, 8);
        }
        if (isset($this->executionFailedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_EXECUTION_FAILED_DETAILS, $this->executionFailedDetails, 9);
        }
        if (isset($this->executionTimedOutDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_EXECUTION_TIMED_OUT_DETAILS, $this->executionTimedOutDetails, 10);
        }
        if (isset($this->executionStoppedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_EXECUTION_STOPPED_DETAILS, $this->executionStoppedDetails, 11);
        }
        if (isset($this->contextStartedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_STARTED_DETAILS, $this->contextStartedDetails, 12);
        }
        if (isset($this->contextSucceededDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_SUCCEEDED_DETAILS, $this->contextSucceededDetails, 13);
        }
        if (isset($this->contextFailedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CONTEXT_FAILED_DETAILS, $this->contextFailedDetails, 14);
        }
        if (isset($this->waitStartedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_WAIT_STARTED_DETAILS, $this->waitStartedDetails, 15);
        }
        if (isset($this->waitSucceededDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_WAIT_SUCCEEDED_DETAILS, $this->waitSucceededDetails, 16);
        }
        if (isset($this->waitCancelledDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_WAIT_CANCELLED_DETAILS, $this->waitCancelledDetails, 17);
        }
        if (isset($this->stepStartedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_STEP_STARTED_DETAILS, $this->stepStartedDetails, 18);
        }
        if (isset($this->stepSucceededDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_STEP_SUCCEEDED_DETAILS, $this->stepSucceededDetails, 19);
        }
        if (isset($this->stepFailedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_STEP_FAILED_DETAILS, $this->stepFailedDetails, 20);
        }
        if (isset($this->chainedInvokeStartedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CHAINED_INVOKE_STARTED_DETAILS, $this->chainedInvokeStartedDetails, 21);
        }
        if (isset($this->chainedInvokeSucceededDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CHAINED_INVOKE_SUCCEEDED_DETAILS, $this->chainedInvokeSucceededDetails, 22);
        }
        if (isset($this->chainedInvokeFailedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CHAINED_INVOKE_FAILED_DETAILS, $this->chainedInvokeFailedDetails, 23);
        }
        if (isset($this->chainedInvokeTimedOutDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CHAINED_INVOKE_TIMED_OUT_DETAILS, $this->chainedInvokeTimedOutDetails, 24);
        }
        if (isset($this->chainedInvokeStoppedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CHAINED_INVOKE_STOPPED_DETAILS, $this->chainedInvokeStoppedDetails, 25);
        }
        if (isset($this->callbackStartedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CALLBACK_STARTED_DETAILS, $this->callbackStartedDetails, 26);
        }
        if (isset($this->callbackSucceededDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CALLBACK_SUCCEEDED_DETAILS, $this->callbackSucceededDetails, 27);
        }
        if (isset($this->callbackFailedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CALLBACK_FAILED_DETAILS, $this->callbackFailedDetails, 28);
        }
        if (isset($this->callbackTimedOutDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_CALLBACK_TIMED_OUT_DETAILS, $this->callbackTimedOutDetails, 29);
        }
        if (isset($this->invocationCompletedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_INVOCATION_COMPLETED_DETAILS, $this->invocationCompletedDetails, 30);
        }
        if (isset($this->executionPausedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_EXECUTION_PAUSED_DETAILS, $this->executionPausedDetails, 31);
        }
        if (isset($this->executionResumedDetails)) {
            $serializer->serializeStruct(self::$SCHEMA_EXECUTION_RESUMED_DETAILS, $this->executionResumedDetails, 32);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->eventId,
            1 => $this->eventType,
            2 => $this->subType,
            3 => $this->id,
            4 => $this->name,
            5 => $this->eventTimestamp,
            6 => $this->parentId,
            7 => $this->executionStartedDetails,
            8 => $this->executionSucceededDetails,
            9 => $this->executionFailedDetails,
            10 => $this->executionTimedOutDetails,
            11 => $this->executionStoppedDetails,
            12 => $this->contextStartedDetails,
            13 => $this->contextSucceededDetails,
            14 => $this->contextFailedDetails,
            15 => $this->waitStartedDetails,
            16 => $this->waitSucceededDetails,
            17 => $this->waitCancelledDetails,
            18 => $this->stepStartedDetails,
            19 => $this->stepSucceededDetails,
            20 => $this->stepFailedDetails,
            21 => $this->chainedInvokeStartedDetails,
            22 => $this->chainedInvokeSucceededDetails,
            23 => $this->chainedInvokeFailedDetails,
            24 => $this->chainedInvokeTimedOutDetails,
            25 => $this->chainedInvokeStoppedDetails,
            26 => $this->callbackStartedDetails,
            27 => $this->callbackSucceededDetails,
            28 => $this->callbackFailedDetails,
            29 => $this->callbackTimedOutDetails,
            30 => $this->invocationCompletedDetails,
            31 => $this->executionPausedDetails,
            32 => $this->executionResumedDetails,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->eventId,
            $this->eventType,
            $this->subType,
            $this->id,
            $this->name,
            $this->eventTimestamp,
            $this->parentId,
            $this->executionStartedDetails,
            $this->executionSucceededDetails,
            $this->executionFailedDetails,
            $this->executionTimedOutDetails,
            $this->executionStoppedDetails,
            $this->contextStartedDetails,
            $this->contextSucceededDetails,
            $this->contextFailedDetails,
            $this->waitStartedDetails,
            $this->waitSucceededDetails,
            $this->waitCancelledDetails,
            $this->stepStartedDetails,
            $this->stepSucceededDetails,
            $this->stepFailedDetails,
            $this->chainedInvokeStartedDetails,
            $this->chainedInvokeSucceededDetails,
            $this->chainedInvokeFailedDetails,
            $this->chainedInvokeTimedOutDetails,
            $this->chainedInvokeStoppedDetails,
            $this->callbackStartedDetails,
            $this->callbackSucceededDetails,
            $this->callbackFailedDetails,
            $this->callbackTimedOutDetails,
            $this->invocationCompletedDetails,
            $this->executionPausedDetails,
            $this->executionResumedDetails
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
