<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Output;

use Aws\Services\Sqs\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * The MD5OfMessageBody and MessageId elements.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class SendMessageResult implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#SendMessageResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MD5_OF_MESSAGE_BODY;
    private static Schema $SCHEMA_MD5_OF_MESSAGE_ATTRIBUTES;
    private static Schema $SCHEMA_MD5_OF_MESSAGE_SYSTEM_ATTRIBUTES;
    private static Schema $SCHEMA_MESSAGE_ID;
    private static Schema $SCHEMA_SEQUENCE_NUMBER;

    /**
     * @param ?string $mD5OfMessageBody An MD5 digest of the non-URL-encoded message body string. You can use this attribute
     *        to verify that Amazon SQS received the message correctly. Amazon SQS URL-decodes the message before creating
     * the MD5
     *        digest. For information about MD5, see RFC1321.
     * @param ?string $mD5OfMessageAttributes An MD5 digest of the non-URL-encoded message attribute string. You can use
     *        this attribute to verify that Amazon SQS received the message correctly. Amazon SQS URL-decodes the message
     * before
     *        creating the MD5 digest. For information about MD5, see RFC1321.
     * @param ?string $mD5OfMessageSystemAttributes An MD5 digest of the non-URL-encoded message system attribute string.
     *        You can use this attribute to verify that Amazon SQS received the message correctly. Amazon SQS URL-decodes
     * the
     *        message before creating the MD5 digest.
     * @param ?string $messageId An attribute containing the MessageId of the message sent to the queue. For more
     *        information, see Queue and Message Identifiers in the Amazon SQS Developer Guide.
     * @param ?string $sequenceNumber This parameter applies only to FIFO (first-in-first-out) queues. The large,
     *        non-consecutive number that Amazon SQS assigns to each message. The length of SequenceNumber is 128 bits.
     *        SequenceNumber continues to increase for a particular MessageGroupId.
     */
    public function __construct(
        public readonly ?string $mD5OfMessageBody = null,
        public readonly ?string $mD5OfMessageAttributes = null,
        public readonly ?string $mD5OfMessageSystemAttributes = null,
        public readonly ?string $messageId = null,
        public readonly ?string $sequenceNumber = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::sendMessageResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MD5_OF_MESSAGE_BODY = $m[0];
        self::$SCHEMA_MD5_OF_MESSAGE_ATTRIBUTES = $m[1];
        self::$SCHEMA_MD5_OF_MESSAGE_SYSTEM_ATTRIBUTES = $m[2];
        self::$SCHEMA_MESSAGE_ID = $m[3];
        self::$SCHEMA_SEQUENCE_NUMBER = $m[4];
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
        if (isset($this->mD5OfMessageBody)) {
            $serializer->serializeString(self::$SCHEMA_MD5_OF_MESSAGE_BODY, $this->mD5OfMessageBody, 0);
        }
        if (isset($this->mD5OfMessageAttributes)) {
            $serializer->serializeString(self::$SCHEMA_MD5_OF_MESSAGE_ATTRIBUTES, $this->mD5OfMessageAttributes, 1);
        }
        if (isset($this->mD5OfMessageSystemAttributes)) {
            $serializer->serializeString(self::$SCHEMA_MD5_OF_MESSAGE_SYSTEM_ATTRIBUTES, $this->mD5OfMessageSystemAttributes, 2);
        }
        if (isset($this->messageId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_ID, $this->messageId, 3);
        }
        if (isset($this->sequenceNumber)) {
            $serializer->serializeString(self::$SCHEMA_SEQUENCE_NUMBER, $this->sequenceNumber, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->mD5OfMessageBody,
            1 => $this->mD5OfMessageAttributes,
            2 => $this->mD5OfMessageSystemAttributes,
            3 => $this->messageId,
            4 => $this->sequenceNumber,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->mD5OfMessageBody,
            $this->mD5OfMessageAttributes,
            $this->mD5OfMessageSystemAttributes,
            $this->messageId,
            $this->sequenceNumber
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
