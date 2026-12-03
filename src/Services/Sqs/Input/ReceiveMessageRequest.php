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

/**
 * Retrieves one or more messages from a specified queue.
 */
final class ReceiveMessageRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#ReceiveMessageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_QUEUE_URL;
    private static Schema $SCHEMA_ATTRIBUTE_NAMES;
    private static Schema $SCHEMA_MESSAGE_SYSTEM_ATTRIBUTE_NAMES;
    private static Schema $SCHEMA_MESSAGE_ATTRIBUTE_NAMES;
    private static Schema $SCHEMA_MAX_NUMBER_OF_MESSAGES;
    private static Schema $SCHEMA_VISIBILITY_TIMEOUT;
    private static Schema $SCHEMA_WAIT_TIME_SECONDS;
    private static Schema $SCHEMA_RECEIVE_REQUEST_ATTEMPT_ID;

    /**
     * @param ?string $queueUrl The URL of the Amazon SQS queue from which messages are received. Queue URLs and names are
     *        case-sensitive.
     * @param list<\Aws\Services\Sqs\Shape\QueueAttributeName>|null $attributeNames
     * @param list<\Aws\Services\Sqs\Shape\MessageSystemAttributeName>|null $messageSystemAttributeNames
     * @param list<string>|null $messageAttributeNames
     * @param ?int $maxNumberOfMessages The maximum number of messages to return. Amazon SQS never returns more messages
     *        than this value (however, fewer messages might be returned). Valid values: 1 to 10. Default: 1.
     * @param ?int $visibilityTimeout The duration (in seconds) that the received messages are hidden from subsequent
     *        retrieve requests after being retrieved by a ReceiveMessage request. If not specified, the default visibility
     * timeout
     *        for the queue is used, which is 30 seconds. Understanding VisibilityTimeout: When a message is received from a
     * queue,
     *        it becomes temporarily invisible to other consumers for the duration of the visibility timeout. This prevents
     *        multiple consumers from processing the same message simultaneously. If the message is not deleted or its
     * visibility
     *        timeout is not extended before the timeout expires, it becomes visible again and can be retrieved by other
     * consumers.
     *        Setting an appropriate visibility timeout is crucial. If it's too short, the message might become visible
     * again
     *        before processing is complete, leading to duplicate processing. If it's too long, it delays the reprocessing
     * of
     *        messages if the initial processing fails. You can adjust the visibility timeout using the --visibility-timeout
     *        parameter in the receive-message command to match the processing time required by your application. A message
     * that
     *        isn't deleted or a message whose visibility isn't extended before the visibility timeout expires counts as a
     * failed
     *        receive. Depending on the configuration of the queue, the message might be sent to the dead-letter queue. For
     * more
     *        information, see Visibility Timeout in the Amazon SQS Developer Guide.
     * @param ?int $waitTimeSeconds The duration (in seconds) for which the call waits for a message to arrive in the queue
     *        before returning. If a message is available, the call returns sooner than WaitTimeSeconds. If no messages are
     *        available and the wait time expires, the call does not return a message list. If you are using the Java SDK,
     * it
     *        returns a ReceiveMessageResponse object, which has a empty list instead of a Null object. To avoid HTTP
     * errors,
     *        ensure that the HTTP response timeout for ReceiveMessage requests is longer than the WaitTimeSeconds
     * parameter. For
     *        example, with the Java SDK, you can set HTTP transport settings using the NettyNioAsyncHttpClient for
     * asynchronous
     *        clients, or the ApacheHttpClient for synchronous clients.
     * @param ?string $receiveRequestAttemptId This parameter applies only to FIFO (first-in-first-out) queues. The token
     *        used for deduplication of ReceiveMessage calls. If a networking issue occurs after a ReceiveMessage action,
     * and
     *        instead of a response you receive a generic error, it is possible to retry the same action with an identical
     *        ReceiveRequestAttemptId to retrieve the same set of messages, even if their visibility timeout has not yet
     * expired.
     *        You can use ReceiveRequestAttemptId only for 5 minutes after a ReceiveMessage action. When you set FifoQueue,
     * a
     *        caller of the ReceiveMessage action can provide a ReceiveRequestAttemptId explicitly. It is possible to retry
     * the
     *        ReceiveMessage action with the same ReceiveRequestAttemptId if none of the messages have been modified
     * (deleted or
     *        had their visibility changes). During a visibility timeout, subsequent calls with the same
     * ReceiveRequestAttemptId
     *        return the same messages and receipt handles. If a retry occurs within the deduplication interval, it resets
     * the
     *        visibility timeout. For more information, see Visibility Timeout in the Amazon SQS Developer Guide. If a
     * caller of
     *        the ReceiveMessage action still processes messages when the visibility timeout expires and messages become
     * visible,
     *        another worker consuming from the same queue can receive the same messages and therefore process duplicates.
     * Also, if
     *        a consumer whose message processing time is longer than the visibility timeout tries to delete the processed
     *        messages, the action fails with an error. To mitigate this effect, ensure that your application observes a
     * safe
     *        threshold before the visibility timeout expires and extend the visibility timeout as necessary. While messages
     * with a
     *        particular MessageGroupId are invisible, no more messages belonging to the same MessageGroupId are returned
     * until the
     *        visibility timeout expires. You can still receive messages with another MessageGroupId from your FIFO queue as
     * long
     *        as they are visible. If a caller of ReceiveMessage can't track the ReceiveRequestAttemptId, no retries work
     * until the
     *        original visibility timeout expires. As a result, delays might occur but the messages in the queue remain in a
     * strict
     *        order. The maximum length of ReceiveRequestAttemptId is 128 characters. ReceiveRequestAttemptId can contain
     *        alphanumeric characters (a-z, A-Z, 0-9) and punctuation (!"#$%&'()*+,-./:;?@[\]^_`{|}~). For best practices of
     * using
     *        ReceiveRequestAttemptId, see Using the ReceiveRequestAttemptId Request Parameter in the Amazon SQS Developer
     * Guide.
     */
    public function __construct(
        public readonly ?string $queueUrl = null,
        /** @deprecated */
        public readonly ?array $attributeNames = null,
        public readonly ?array $messageSystemAttributeNames = null,
        public readonly ?array $messageAttributeNames = null,
        public readonly ?int $maxNumberOfMessages = null,
        public readonly ?int $visibilityTimeout = null,
        public readonly ?int $waitTimeSeconds = null,
        public readonly ?string $receiveRequestAttemptId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::receiveMessageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_QUEUE_URL = $m[0];
        self::$SCHEMA_ATTRIBUTE_NAMES = $m[1];
        self::$SCHEMA_MESSAGE_SYSTEM_ATTRIBUTE_NAMES = $m[2];
        self::$SCHEMA_MESSAGE_ATTRIBUTE_NAMES = $m[3];
        self::$SCHEMA_MAX_NUMBER_OF_MESSAGES = $m[4];
        self::$SCHEMA_VISIBILITY_TIMEOUT = $m[5];
        self::$SCHEMA_WAIT_TIME_SECONDS = $m[6];
        self::$SCHEMA_RECEIVE_REQUEST_ATTEMPT_ID = $m[7];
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
        if (isset($this->queueUrl)) {
            $serializer->serializeString(self::$SCHEMA_QUEUE_URL, $this->queueUrl, 0);
        }
        if (isset($this->attributeNames)) {
            $serializer->serializeList(self::$SCHEMA_ATTRIBUTE_NAMES, $this->attributeNames, 1);
        }
        if (isset($this->messageSystemAttributeNames)) {
            $serializer->serializeList(self::$SCHEMA_MESSAGE_SYSTEM_ATTRIBUTE_NAMES, $this->messageSystemAttributeNames, 2);
        }
        if (isset($this->messageAttributeNames)) {
            $serializer->serializeList(self::$SCHEMA_MESSAGE_ATTRIBUTE_NAMES, $this->messageAttributeNames, 3);
        }
        if (isset($this->maxNumberOfMessages)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_NUMBER_OF_MESSAGES, $this->maxNumberOfMessages, 4);
        }
        if (isset($this->visibilityTimeout)) {
            $serializer->serializeInteger(self::$SCHEMA_VISIBILITY_TIMEOUT, $this->visibilityTimeout, 5);
        }
        if (isset($this->waitTimeSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_WAIT_TIME_SECONDS, $this->waitTimeSeconds, 6);
        }
        if (isset($this->receiveRequestAttemptId)) {
            $serializer->serializeString(self::$SCHEMA_RECEIVE_REQUEST_ATTEMPT_ID, $this->receiveRequestAttemptId, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->queueUrl,
            1 => $this->attributeNames,
            2 => $this->messageSystemAttributeNames,
            3 => $this->messageAttributeNames,
            4 => $this->maxNumberOfMessages,
            5 => $this->visibilityTimeout,
            6 => $this->waitTimeSeconds,
            7 => $this->receiveRequestAttemptId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->queueUrl,
            $this->attributeNames,
            $this->messageSystemAttributeNames,
            $this->messageAttributeNames,
            $this->maxNumberOfMessages,
            $this->visibilityTimeout,
            $this->waitTimeSeconds,
            $this->receiveRequestAttemptId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
