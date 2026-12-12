<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Shape;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Contains the details of a single Amazon SNS message along with an Id that identifies a message within the batch.
 */
final class PublishBatchRequestEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#PublishBatchRequestEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_ID;
    private static Schema $SCHEMA_MESSAGE;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_MESSAGE_STRUCTURE;
    private static Schema $SCHEMA_MESSAGE_ATTRIBUTES;
    private static Schema $SCHEMA_MESSAGE_DEDUPLICATION_ID;
    private static Schema $SCHEMA_MESSAGE_GROUP_ID;

    /**
     * @param ?string $id An identifier for the message in this batch. The Ids of a batch request must be unique within a
     *        request. This identifier can have up to 80 characters. The following characters are accepted: alphanumeric
     *        characters, hyphens(-), and underscores (_).
     * @param ?string $message The body of the message.
     * @param ?string $subject The subject of the batch message.
     * @param ?string $messageStructure Set MessageStructure to json if you want to send a different message for each
     *        protocol. For example, using one publish action, you can send a short message to your SMS subscribers and a
     * longer
     *        message to your email subscribers. If you set MessageStructure to json, the value of the Message parameter
     * must: be a
     *        syntactically valid JSON object; and contain at least a top-level JSON key of &quot;default&quot; with a value
     * that is a
     *        string. You can define other top-level keys that define the message you want to send to a specific transport
     * protocol
     *        (for example, http).
     * @param array<string, \Aws\Services\Sns\Shape\MessageAttributeValue>|null $messageAttributes
     * @param ?string $messageDeduplicationId This parameter applies only to FIFO (first-in-first-out) topics. This
     *        parameter applies only to FIFO (first-in-first-out) topics. The MessageDeduplicationId can contain up to 128
     *        alphanumeric characters (a-z, A-Z, 0-9) and punctuation (!&quot;#$%&'()*+,-./:;?@[\]^_`{|}~). Every message
     * must have a
     *        unique MessageDeduplicationId, which is a token used for deduplication of sent messages within the 5 minute
     * minimum
     *        deduplication interval. The scope of deduplication depends on the FifoThroughputScope attribute, when set to
     * Topic
     *        the message deduplication scope is across the entire topic, when set to MessageGroup the message deduplication
     * scope
     *        is within each individual message group. If a message with a particular MessageDeduplicationId is sent
     * successfully,
     *        subsequent messages within the deduplication scope and interval, with the same MessageDeduplicationId, are
     * accepted
     *        successfully but aren't delivered. Every message must have a unique MessageDeduplicationId. You may provide a
     *        MessageDeduplicationId explicitly. If you aren't able to provide a MessageDeduplicationId and you enable
     *        ContentBasedDeduplication for your topic, Amazon SNS uses a SHA-256 hash to generate the
     * MessageDeduplicationId using
     *        the body of the message (but not the attributes of the message). If you don't provide a MessageDeduplicationId
     * and
     *        the topic doesn't have ContentBasedDeduplication set, the action fails with an error. If the topic has a
     *        ContentBasedDeduplication set, your MessageDeduplicationId overrides the generated one. When
     *        ContentBasedDeduplication is in effect, messages with identical content sent within the deduplication scope
     * and
     *        interval are treated as duplicates and only one copy of the message is delivered. If you send one message with
     *        ContentBasedDeduplication enabled, and then another message with a MessageDeduplicationId that is the same as
     * the one
     *        generated for the first MessageDeduplicationId, the two messages are treated as duplicates, within the
     * deduplication
     *        scope and interval, and only one copy of the message is delivered. The MessageDeduplicationId is available to
     * the
     *        consumer of the message (this can be useful for troubleshooting delivery issues). If a message is sent
     * successfully
     *        but the acknowledgement is lost and the message is resent with the same MessageDeduplicationId after the
     *        deduplication interval, Amazon SNS can't detect duplicate messages. Amazon SNS continues to keep track of the
     * message
     *        deduplication ID even after the message is received and deleted.
     * @param ?string $messageGroupId FIFO topics: The tag that specifies that a message belongs to a specific message
     *        group. Messages that belong to the same message group are processed in a FIFO manner (however, messages in
     * different
     *        message groups might be processed out of order). To interleave multiple ordered streams within a single topic,
     * use
     *        MessageGroupId values (for example, session data for multiple users). In this scenario, multiple consumers can
     *        process the topic, but the session data of each user is processed in a FIFO fashion. You must associate a
     * non-empty
     *        MessageGroupId with a message. If you do not provide a MessageGroupId, the action fails. Standard topics: The
     *        MessageGroupId is optional and is forwarded only to Amazon SQS standard subscriptions to activate fair queues.
     * The
     *        MessageGroupId is not used for, or sent to, any other endpoint types. The length of MessageGroupId is 128
     * characters.
     *        MessageGroupId can contain alphanumeric characters (a-z, A-Z, 0-9) and punctuation
     * (!&quot;#$%&'()*+,-./:;?@[\]^_`{|}~).
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $message = null,
        public readonly ?string $subject = null,
        public readonly ?string $messageStructure = null,
        public readonly ?array $messageAttributes = null,
        public readonly ?string $messageDeduplicationId = null,
        public readonly ?string $messageGroupId = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::publishBatchRequestEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_ID = $m[0];
        self::$SCHEMA_MESSAGE = $m[1];
        self::$SCHEMA_SUBJECT = $m[2];
        self::$SCHEMA_MESSAGE_STRUCTURE = $m[3];
        self::$SCHEMA_MESSAGE_ATTRIBUTES = $m[4];
        self::$SCHEMA_MESSAGE_DEDUPLICATION_ID = $m[5];
        self::$SCHEMA_MESSAGE_GROUP_ID = $m[6];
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
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 1);
        }
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 2);
        }
        if (isset($this->messageStructure)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_STRUCTURE, $this->messageStructure, 3);
        }
        if (isset($this->messageAttributes)) {
            $serializer->serializeMap(self::$SCHEMA_MESSAGE_ATTRIBUTES, $this->messageAttributes, 4);
        }
        if (isset($this->messageDeduplicationId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_DEDUPLICATION_ID, $this->messageDeduplicationId, 5);
        }
        if (isset($this->messageGroupId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_GROUP_ID, $this->messageGroupId, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->id,
            1 => $this->message,
            2 => $this->subject,
            3 => $this->messageStructure,
            4 => $this->messageAttributes,
            5 => $this->messageDeduplicationId,
            6 => $this->messageGroupId,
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
            $this->message,
            $this->subject,
            $this->messageStructure,
            $this->messageAttributes,
            $this->messageDeduplicationId,
            $this->messageGroupId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
