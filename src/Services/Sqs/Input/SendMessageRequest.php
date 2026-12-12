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
 *
 */
final class SendMessageRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#SendMessageRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_QUEUE_URL;
    private static Schema $SCHEMA_MESSAGE_BODY;
    private static Schema $SCHEMA_DELAY_SECONDS;
    private static Schema $SCHEMA_MESSAGE_ATTRIBUTES;
    private static Schema $SCHEMA_MESSAGE_SYSTEM_ATTRIBUTES;
    private static Schema $SCHEMA_MESSAGE_DEDUPLICATION_ID;
    private static Schema $SCHEMA_MESSAGE_GROUP_ID;

    /**
     * @param ?string $queueUrl The URL of the Amazon SQS queue to which a message is sent. Queue URLs and names are
     *        case-sensitive.
     * @param ?string $messageBody The message to send. The minimum size is one character. The maximum size is 1 MiB or
     *        1,048,576 bytes A message can include only XML, JSON, and unformatted text. The following Unicode characters
     * are
     *        allowed. For more information, see the W3C specification for characters. #x9 | #xA | #xD | #x20 to #xD7FF |
     * #xE000 to
     *        #xFFFD | #x10000 to #x10FFFF If a message contains characters outside the allowed set, Amazon SQS rejects the
     * message
     *        and returns an InvalidMessageContents error. Ensure that your message body includes only valid characters to
     * avoid
     *        this exception.
     * @param ?int $delaySeconds The length of time, in seconds, for which to delay a specific message. Valid values: 0 to
     *        900. Maximum: 15 minutes. Messages with a positive DelaySeconds value become available for processing after
     * the delay
     *        period is finished. If you don't specify a value, the default value for the queue applies. When you set
     * FifoQueue,
     *        you can't set DelaySeconds per message. You can set this parameter only on a queue level.
     * @param array<string, \Aws\Services\Sqs\Shape\MessageAttributeValue>|null $messageAttributes
     * @param array<\Aws\Services\Sqs\Shape\MessageSystemAttributeNameForSends, \Aws\Services\Sqs\Shape\MessageSystemAttributeValue>|null $messageSystemAttributes
     * @param ?string $messageDeduplicationId This parameter applies only to FIFO (first-in-first-out) queues. The token
     *        used for deduplication of sent messages. If a message with a particular MessageDeduplicationId is sent
     * successfully,
     *        any messages sent with the same MessageDeduplicationId are accepted successfully but aren't delivered during
     * the
     *        5-minute deduplication interval. For more information, see Exactly-once processing in the Amazon SQS Developer
     * Guide.
     *        Every message must have a unique MessageDeduplicationId, You may provide a MessageDeduplicationId explicitly.
     * If you
     *        aren't able to provide a MessageDeduplicationId and you enable ContentBasedDeduplication for your queue,
     * Amazon SQS
     *        uses a SHA-256 hash to generate the MessageDeduplicationId using the body of the message (but not the
     * attributes of
     *        the message). If you don't provide a MessageDeduplicationId and the queue doesn't have
     * ContentBasedDeduplication set,
     *        the action fails with an error. If the queue has ContentBasedDeduplication set, your MessageDeduplicationId
     * overrides
     *        the generated one. When ContentBasedDeduplication is in effect, messages with identical content sent within
     * the
     *        deduplication interval are treated as duplicates and only one copy of the message is delivered. If you send
     * one
     *        message with ContentBasedDeduplication enabled and then another message with a MessageDeduplicationId that is
     * the
     *        same as the one generated for the first MessageDeduplicationId, the two messages are treated as duplicates and
     * only
     *        one copy of the message is delivered. The MessageDeduplicationId is available to the consumer of the message
     * (this
     *        can be useful for troubleshooting delivery issues). If a message is sent successfully but the acknowledgement
     * is lost
     *        and the message is resent with the same MessageDeduplicationId after the deduplication interval, Amazon SQS
     * can't
     *        detect duplicate messages. Amazon SQS continues to keep track of the message deduplication ID even after the
     * message
     *        is received and deleted. The maximum length of MessageDeduplicationId is 128 characters.
     * MessageDeduplicationId can
     *        contain alphanumeric characters (a-z, A-Z, 0-9) and punctuation (!&quot;#$%&'()*+,-./:;?@[\]^_`{|}~). For best
     * practices
     *        of using MessageDeduplicationId, see Using the MessageDeduplicationId Property in the Amazon SQS Developer
     * Guide.
     * @param ?string $messageGroupId MessageGroupId is an attribute used in Amazon SQS FIFO (First-In-First-Out) and
     *        standard queues. In FIFO queues, MessageGroupId organizes messages into distinct groups. Messages within the
     * same
     *        message group are always processed one at a time, in strict order, ensuring that no two messages from the same
     * group
     *        are processed simultaneously. In standard queues, using MessageGroupId enables fair queues. It is used to
     * identify
     *        the tenant a message belongs to, helping maintain consistent message dwell time across all tenants during
     * noisy
     *        neighbor events. Unlike FIFO queues, messages with the same MessageGroupId can be processed in parallel,
     * maintaining
     *        the high throughput of standard queues. FIFO queues: MessageGroupId acts as the tag that specifies that a
     * message
     *        belongs to a specific message group. Messages that belong to the same message group are processed in a FIFO
     * manner
     *        (however, messages in different message groups might be processed out of order). To interleave multiple
     * ordered
     *        streams within a single queue, use MessageGroupId values (for example, session data for multiple users). In
     * this
     *        scenario, multiple consumers can process the queue, but the session data of each user is processed in a FIFO
     * fashion.
     *        If you do not provide a MessageGroupId when sending a message to a FIFO queue, the action fails.
     * ReceiveMessage might
     *        return messages with multiple MessageGroupId values. For each MessageGroupId, the messages are sorted by time
     * sent.
     *        Standard queues:Use MessageGroupId in standard queues to enable fair queues. The MessageGroupId identifies the
     * tenant
     *        a message belongs to. A tenant can be any entity that shares a queue with others, such as your customer, a
     * client
     *        application, or a request type. When one tenant sends a disproportionately large volume of messages or has
     * messages
     *        that require longer processing time, fair queues ensure other tenants' messages maintain low dwell time. This
     *        preserves quality of service for all tenants while maintaining the scalability and throughput of standard
     * queues. We
     *        recommend that you include a MessageGroupId in all messages when using fair queues. The length of
     * MessageGroupId is
     *        128 characters. Valid values: alphanumeric characters and punctuation (!&quot;#$%&'()*+,-./:;?@[\]^_`{|}~).
     * For best
     *        practices of using MessageGroupId, see Using the MessageGroupId Property in the Amazon SQS Developer Guide.
     */
    public function __construct(
        public readonly ?string $queueUrl = null,
        public readonly ?string $messageBody = null,
        public readonly ?int $delaySeconds = null,
        public readonly ?array $messageAttributes = null,
        public readonly ?array $messageSystemAttributes = null,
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
        $s = Schemas::sendMessageRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_QUEUE_URL = $m[0];
        self::$SCHEMA_MESSAGE_BODY = $m[1];
        self::$SCHEMA_DELAY_SECONDS = $m[2];
        self::$SCHEMA_MESSAGE_ATTRIBUTES = $m[3];
        self::$SCHEMA_MESSAGE_SYSTEM_ATTRIBUTES = $m[4];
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
        if (isset($this->queueUrl)) {
            $serializer->serializeString(self::$SCHEMA_QUEUE_URL, $this->queueUrl, 0);
        }
        if (isset($this->messageBody)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_BODY, $this->messageBody, 1);
        }
        if (isset($this->delaySeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_DELAY_SECONDS, $this->delaySeconds, 2);
        }
        if (isset($this->messageAttributes)) {
            $serializer->serializeMap(self::$SCHEMA_MESSAGE_ATTRIBUTES, $this->messageAttributes, 3);
        }
        if (isset($this->messageSystemAttributes)) {
            $serializer->serializeMap(self::$SCHEMA_MESSAGE_SYSTEM_ATTRIBUTES, $this->messageSystemAttributes, 4);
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
            0 => $this->queueUrl,
            1 => $this->messageBody,
            2 => $this->delaySeconds,
            3 => $this->messageAttributes,
            4 => $this->messageSystemAttributes,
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
            $this->queueUrl,
            $this->messageBody,
            $this->delaySeconds,
            $this->messageAttributes,
            $this->messageSystemAttributes,
            $this->messageDeduplicationId,
            $this->messageGroupId
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
