<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Shape;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the details of a message movement task.
 */
final class ListMessageMoveTasksResultEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#ListMessageMoveTasksResultEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_APPROXIMATE_NUMBER_OF_MESSAGES_MOVED;
    private static Schema $SCHEMA_STARTED_TIMESTAMP;
    private static Schema $SCHEMA_TASK_HANDLE;
    private static Schema $SCHEMA_STATUS;
    private static Schema $SCHEMA_SOURCE_ARN;
    private static Schema $SCHEMA_DESTINATION_ARN;
    private static Schema $SCHEMA_MAX_NUMBER_OF_MESSAGES_PER_SECOND;
    private static Schema $SCHEMA_APPROXIMATE_NUMBER_OF_MESSAGES_TO_MOVE;
    private static Schema $SCHEMA_FAILURE_REASON;

    public readonly int $approximateNumberOfMessagesMoved;
    public readonly int $startedTimestamp;

    /**
     * @param ?int $approximateNumberOfMessagesMoved The approximate number of messages already moved to the destination
     *        queue.
     * @param ?int $startedTimestamp The timestamp of starting the message movement task.
     * @param ?string $taskHandle An identifier associated with a message movement task. When this field is returned in the
     *        response of the ListMessageMoveTasks action, it is only populated for tasks that are in RUNNING status.
     * @param ?string $status The status of the message movement task. Possible values are: RUNNING, COMPLETED, CANCELLING,
     *        CANCELLED, and FAILED.
     * @param ?string $sourceArn The ARN of the queue that contains the messages to be moved to another queue.
     * @param ?string $destinationArn The ARN of the destination queue if it has been specified in the StartMessageMoveTask
     *        request. If a DestinationArn has not been specified in the StartMessageMoveTask request, this field value will
     * be
     *        NULL.
     * @param ?int $maxNumberOfMessagesPerSecond The number of messages to be moved per second (the message movement rate),
     *        if it has been specified in the StartMessageMoveTask request. If a MaxNumberOfMessagesPerSecond has not been
     *        specified in the StartMessageMoveTask request, this field value will be NULL.
     * @param ?int $approximateNumberOfMessagesToMove The number of messages to be moved from the source queue. This number
     *        is obtained at the time of starting the message movement task and is only included after the message movement
     * task is
     *        selected to start.
     * @param ?string $failureReason The task failure reason (only included if the task status is FAILED).
     */
    public function __construct(
        ?int $approximateNumberOfMessagesMoved = null,
        ?int $startedTimestamp = null,
        public readonly ?string $taskHandle = null,
        public readonly ?string $status = null,
        public readonly ?string $sourceArn = null,
        public readonly ?string $destinationArn = null,
        public readonly ?int $maxNumberOfMessagesPerSecond = null,
        public readonly ?int $approximateNumberOfMessagesToMove = null,
        public readonly ?string $failureReason = null
    ) {
        $this->approximateNumberOfMessagesMoved = $approximateNumberOfMessagesMoved ?? 0;
        $this->startedTimestamp = $startedTimestamp ?? 0;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listMessageMoveTasksResultEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_APPROXIMATE_NUMBER_OF_MESSAGES_MOVED = $m[0];
        self::$SCHEMA_STARTED_TIMESTAMP = $m[1];
        self::$SCHEMA_TASK_HANDLE = $m[2];
        self::$SCHEMA_STATUS = $m[3];
        self::$SCHEMA_SOURCE_ARN = $m[4];
        self::$SCHEMA_DESTINATION_ARN = $m[5];
        self::$SCHEMA_MAX_NUMBER_OF_MESSAGES_PER_SECOND = $m[6];
        self::$SCHEMA_APPROXIMATE_NUMBER_OF_MESSAGES_TO_MOVE = $m[7];
        self::$SCHEMA_FAILURE_REASON = $m[8];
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
        $serializer->serializeInteger(self::$SCHEMA_APPROXIMATE_NUMBER_OF_MESSAGES_MOVED, $this->approximateNumberOfMessagesMoved, 0);
        $serializer->serializeInteger(self::$SCHEMA_STARTED_TIMESTAMP, $this->startedTimestamp, 1);
        if (isset($this->taskHandle)) {
            $serializer->serializeString(self::$SCHEMA_TASK_HANDLE, $this->taskHandle, 2);
        }
        if (isset($this->status)) {
            $serializer->serializeString(self::$SCHEMA_STATUS, $this->status, 3);
        }
        if (isset($this->sourceArn)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ARN, $this->sourceArn, 4);
        }
        if (isset($this->destinationArn)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_ARN, $this->destinationArn, 5);
        }
        if (isset($this->maxNumberOfMessagesPerSecond)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_NUMBER_OF_MESSAGES_PER_SECOND, $this->maxNumberOfMessagesPerSecond, 6);
        }
        if (isset($this->approximateNumberOfMessagesToMove)) {
            $serializer->serializeInteger(self::$SCHEMA_APPROXIMATE_NUMBER_OF_MESSAGES_TO_MOVE, $this->approximateNumberOfMessagesToMove, 7);
        }
        if (isset($this->failureReason)) {
            $serializer->serializeString(self::$SCHEMA_FAILURE_REASON, $this->failureReason, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->approximateNumberOfMessagesMoved,
            1 => $this->startedTimestamp,
            2 => $this->taskHandle,
            3 => $this->status,
            4 => $this->sourceArn,
            5 => $this->destinationArn,
            6 => $this->maxNumberOfMessagesPerSecond,
            7 => $this->approximateNumberOfMessagesToMove,
            8 => $this->failureReason,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->approximateNumberOfMessagesMoved,
            $this->startedTimestamp,
            $this->taskHandle,
            $this->status,
            $this->sourceArn,
            $this->destinationArn,
            $this->maxNumberOfMessagesPerSecond,
            $this->approximateNumberOfMessagesToMove,
            $this->failureReason
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
