<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * Input for Publish action.
 */
final class PublishInput implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#PublishInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE;
    private static Schema $SCHEMA_TOPIC_ARN;
    private static Schema $SCHEMA_TARGET_ARN;
    private static Schema $SCHEMA_PHONE_NUMBER;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_MESSAGE_STRUCTURE;
    private static Schema $SCHEMA_MESSAGE_ATTRIBUTES;
    private static Schema $SCHEMA_MESSAGE_DEDUPLICATION_ID;
    private static Schema $SCHEMA_MESSAGE_GROUP_ID;

    /**
     * @param ?string $message The message you want to send. If you are publishing to a topic and you want to send the same
     *        message to all transport protocols, include the text of the message as a String value. If you want to send
     * different
     *        messages for each transport protocol, set the value of the MessageStructure parameter to json and use a JSON
     * object
     *        for the Message parameter. Constraints: With the exception of SMS, messages must be UTF-8 encoded strings. By
     *        default, a message can be at most 256 KiB in size (262,144 bytes, not 262,144 characters). When you publish to
     * a
     *        topic, the maximum size is determined by the topic's MaximumMessageSize attribute, which supports values up to
     * 1 MiB
     *        (1,048,576 bytes). Amazon SNS validates the combined size of the message body and message attributes against
     * this
     *        value and returns an InvalidParameter error if the limit is exceeded. For more information, see Large message
     *        payloads in the Amazon SNS Developer Guide. For SMS, each message can contain up to 140 characters. This
     * character
     *        limit depends on the encoding schema. For example, an SMS message can contain 160 GSM characters, 140 ASCII
     *        characters, or 70 UCS-2 characters. If you publish a message that exceeds this size limit, Amazon SNS sends
     * the
     *        message as multiple messages, each fitting within the size limit. Messages aren't truncated mid-word but are
     * cut off
     *        at whole-word boundaries. The total size limit for a single SMS Publish action is 1,600 characters.
     * JSON-specific
     *        constraints: Keys in the JSON object that correspond to supported transport protocols must have simple JSON
     * string
     *        values. The values will be parsed (unescaped) before they are used in outgoing messages. Outbound
     * notifications are
     *        JSON encoded (meaning that the characters will be reescaped for sending). Values have a minimum length of 0
     * (the
     *        empty string, &quot;&quot;, is allowed). Values have a maximum length bounded by the overall message size (so,
     * including
     *        multiple protocols may limit message sizes). Non-string values will cause the key to be ignored. Keys that do
     * not
     *        correspond to supported transport protocols are ignored. Duplicate keys are not allowed. Failure to parse or
     * validate
     *        any key or value in the message will cause the Publish call to return an error (no partial delivery).
     * @param ?string $topicArn The topic you want to publish to. If you don't specify a value for the TopicArn parameter,
     *        you must specify a value for the PhoneNumber or TargetArn parameters.
     * @param ?string $targetArn If you don't specify a value for the TargetArn parameter, you must specify a value for the
     *        PhoneNumber or TopicArn parameters.
     * @param ?string $phoneNumber The phone number to which you want to deliver an SMS message. Use E.164 format. If you
     *        don't specify a value for the PhoneNumber parameter, you must specify a value for the TargetArn or TopicArn
     *        parameters.
     * @param ?string $subject Optional parameter to be used as the &quot;Subject&quot; line when the message is delivered
     * to email
     *        endpoints. This field will also be included, if present, in the standard JSON messages delivered to other
     * endpoints.
     *        Constraints: Subjects must be UTF-8 text with no line breaks or control characters, and less than 100
     * characters
     *        long.
     * @param ?string $messageStructure Set MessageStructure to json if you want to send a different message for each
     *        protocol. For example, using one publish action, you can send a short message to your SMS subscribers and a
     * longer
     *        message to your email subscribers. If you set MessageStructure to json, the value of the Message parameter
     * must: be a
     *        syntactically valid JSON object; and contain at least a top-level JSON key of &quot;default&quot; with a value
     * that is a
     *        string. You can define other top-level keys that define the message you want to send to a specific transport
     * protocol
     *        (e.g., &quot;http&quot;). Valid value: json
     * @param array<string, \Aws\Services\Sns\Shape\MessageAttributeValue>|null $messageAttributes
     * @param ?string $messageDeduplicationId This parameter applies only to FIFO (first-in-first-out) topics. The
     *        MessageDeduplicationId can contain up to 128 alphanumeric characters (a-z, A-Z, 0-9) and punctuation
     *        (!&quot;#$%&'()*+,-./:;?@[\]^_`{|}~). Every message must have a unique MessageDeduplicationId, which is a
     * token used for
     *        deduplication of sent messages within the 5 minute minimum deduplication interval. The scope of deduplication
     * depends
     *        on the FifoThroughputScope attribute, when set to Topic the message deduplication scope is across the entire
     * topic,
     *        when set to MessageGroup the message deduplication scope is within each individual message group. If a message
     * with a
     *        particular MessageDeduplicationId is sent successfully, subsequent messages within the deduplication scope and
     *        interval, with the same MessageDeduplicationId, are accepted successfully but aren't delivered. Every message
     * must
     *        have a unique MessageDeduplicationId: You may provide a MessageDeduplicationId explicitly. If you aren't able
     * to
     *        provide a MessageDeduplicationId and you enable ContentBasedDeduplication for your topic, Amazon SNS uses a
     * SHA-256
     *        hash to generate the MessageDeduplicationId using the body of the message (but not the attributes of the
     * message). If
     *        you don't provide a MessageDeduplicationId and the topic doesn't have ContentBasedDeduplication set, the
     * action fails
     *        with an error. If the topic has a ContentBasedDeduplication set, your MessageDeduplicationId overrides the
     * generated
     *        one. When ContentBasedDeduplication is in effect, messages with identical content sent within the
     * deduplication scope
     *        and interval are treated as duplicates and only one copy of the message is delivered. If you send one message
     * with
     *        ContentBasedDeduplication enabled, and then another message with a MessageDeduplicationId that is the same as
     * the one
     *        generated for the first MessageDeduplicationId, the two messages are treated as duplicates, within the
     * deduplication
     *        scope and interval, and only one copy of the message is delivered.
     * @param ?string $messageGroupId The MessageGroupId can contain up to 128 alphanumeric characters (a-z, A-Z, 0-9) and
     *        punctuation (!&quot;#$%&'()*+,-./:;?@[\]^_`{|}~). For FIFO topics: The MessageGroupId is a tag that specifies
     * that a
     *        message belongs to a specific message group. Messages that belong to the same message group are processed in a
     * FIFO
     *        manner (however, messages in different message groups might be processed out of order). Every message must
     * include a
     *        MessageGroupId. For standard topics: The MessageGroupId is optional and is forwarded only to Amazon SQS
     * standard
     *        subscriptions to activate fair queues. The MessageGroupId is not used for, or sent to, any other endpoint
     * types. When
     *        provided, the same validation rules apply as for FIFO topics.
     */
    public function __construct(
        public readonly ?string $message = null,
        public readonly ?string $topicArn = null,
        public readonly ?string $targetArn = null,
        /** @sensitive */
        public readonly ?string $phoneNumber = null,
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
        $s = Schemas::publishInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE = $m[0];
        self::$SCHEMA_TOPIC_ARN = $m[1];
        self::$SCHEMA_TARGET_ARN = $m[2];
        self::$SCHEMA_PHONE_NUMBER = $m[3];
        self::$SCHEMA_SUBJECT = $m[4];
        self::$SCHEMA_MESSAGE_STRUCTURE = $m[5];
        self::$SCHEMA_MESSAGE_ATTRIBUTES = $m[6];
        self::$SCHEMA_MESSAGE_DEDUPLICATION_ID = $m[7];
        self::$SCHEMA_MESSAGE_GROUP_ID = $m[8];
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
        if (isset($this->message)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE, $this->message, 0);
        }
        if (isset($this->topicArn)) {
            $serializer->serializeString(self::$SCHEMA_TOPIC_ARN, $this->topicArn, 1);
        }
        if (isset($this->targetArn)) {
            $serializer->serializeString(self::$SCHEMA_TARGET_ARN, $this->targetArn, 2);
        }
        if (isset($this->phoneNumber)) {
            $serializer->serializeString(self::$SCHEMA_PHONE_NUMBER, $this->phoneNumber, 3);
        }
        if (isset($this->subject)) {
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 4);
        }
        if (isset($this->messageStructure)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_STRUCTURE, $this->messageStructure, 5);
        }
        if (isset($this->messageAttributes)) {
            $serializer->serializeMap(self::$SCHEMA_MESSAGE_ATTRIBUTES, $this->messageAttributes, 6);
        }
        if (isset($this->messageDeduplicationId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_DEDUPLICATION_ID, $this->messageDeduplicationId, 7);
        }
        if (isset($this->messageGroupId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_GROUP_ID, $this->messageGroupId, 8);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->message,
            1 => $this->topicArn,
            2 => $this->targetArn,
            3 => $this->phoneNumber,
            4 => $this->subject,
            5 => $this->messageStructure,
            6 => $this->messageAttributes,
            7 => $this->messageDeduplicationId,
            8 => $this->messageGroupId,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->message,
            $this->topicArn,
            $this->targetArn,
            $this->phoneNumber,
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
