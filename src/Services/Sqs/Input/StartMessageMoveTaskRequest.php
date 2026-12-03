<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Input;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class StartMessageMoveTaskRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#StartMessageMoveTaskRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SOURCE_ARN;
    private static Schema $SCHEMA_DESTINATION_ARN;
    private static Schema $SCHEMA_MAX_NUMBER_OF_MESSAGES_PER_SECOND;

    /**
     * @param ?string $sourceArn The ARN of the queue that contains the messages to be moved to another queue. Currently,
     *        only ARNs of dead-letter queues (DLQs) whose sources are other Amazon SQS queues are accepted. DLQs whose
     * sources are
     *        non-SQS queues, such as Lambda or Amazon SNS topics, are not currently supported.
     * @param ?string $destinationArn The ARN of the queue that receives the moved messages. You can use this field to
     *        specify the destination queue where you would like to redrive messages. If this field is left blank, the
     * messages
     *        will be redriven back to their respective original source queues.
     * @param ?int $maxNumberOfMessagesPerSecond The number of messages to be moved per second (the message movement rate).
     *        You can use this field to define a fixed message movement rate. The maximum value for messages per second is
     * 500. If
     *        this field is left blank, the system will optimize the rate based on the queue message backlog size, which may
     * vary
     *        throughout the duration of the message movement task.
     */
    public function __construct(
        public readonly ?string $sourceArn = null,
        public readonly ?string $destinationArn = null,
        public readonly ?int $maxNumberOfMessagesPerSecond = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::startMessageMoveTaskRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SOURCE_ARN = $m[0];
        self::$SCHEMA_DESTINATION_ARN = $m[1];
        self::$SCHEMA_MAX_NUMBER_OF_MESSAGES_PER_SECOND = $m[2];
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
        if (isset($this->sourceArn)) {
            $serializer->serializeString(self::$SCHEMA_SOURCE_ARN, $this->sourceArn, 0);
        }
        if (isset($this->destinationArn)) {
            $serializer->serializeString(self::$SCHEMA_DESTINATION_ARN, $this->destinationArn, 1);
        }
        if (isset($this->maxNumberOfMessagesPerSecond)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_NUMBER_OF_MESSAGES_PER_SECOND, $this->maxNumberOfMessagesPerSecond, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->sourceArn,
            1 => $this->destinationArn,
            2 => $this->maxNumberOfMessagesPerSecond,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->sourceArn,
            $this->destinationArn,
            $this->maxNumberOfMessagesPerSecond
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
