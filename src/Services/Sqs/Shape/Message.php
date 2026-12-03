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
 * An Amazon SQS message.
 */
final class Message implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#Message';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_MESSAGE_ID;
    private static Schema $SCHEMA_RECEIPT_HANDLE;
    private static Schema $SCHEMA_MD5_OF_BODY;
    private static Schema $SCHEMA_BODY;
    private static Schema $SCHEMA_ATTRIBUTES;
    private static Schema $SCHEMA_MD5_OF_MESSAGE_ATTRIBUTES;
    private static Schema $SCHEMA_MESSAGE_ATTRIBUTES;

    /**
     * @param ?string $messageId A unique identifier for the message. A MessageIdis considered unique across all Amazon Web
     *        Services accounts for an extended period of time.
     * @param ?string $receiptHandle An identifier associated with the act of receiving the message. A new receipt handle is
     *        returned every time you receive a message. When deleting a message, you provide the last received receipt
     * handle to
     *        delete the message.
     * @param ?string $mD5OfBody An MD5 digest of the non-URL-encoded message body string.
     * @param ?string $body The message's contents (not URL-encoded).
     * @param array<\Aws\Services\Sqs\Shape\MessageSystemAttributeName, string>|null $attributes
     * @param ?string $mD5OfMessageAttributes An MD5 digest of the non-URL-encoded message attribute string. You can use
     *        this attribute to verify that Amazon SQS received the message correctly. Amazon SQS URL-decodes the message
     * before
     *        creating the MD5 digest. For information about MD5, see RFC1321.
     * @param array<string, \Aws\Services\Sqs\Shape\MessageAttributeValue>|null $messageAttributes
     */
    public function __construct(
        public readonly ?string $messageId = null,
        public readonly ?string $receiptHandle = null,
        public readonly ?string $mD5OfBody = null,
        public readonly ?string $body = null,
        public readonly ?array $attributes = null,
        public readonly ?string $mD5OfMessageAttributes = null,
        public readonly ?array $messageAttributes = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::message();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_MESSAGE_ID = $m[0];
        self::$SCHEMA_RECEIPT_HANDLE = $m[1];
        self::$SCHEMA_MD5_OF_BODY = $m[2];
        self::$SCHEMA_BODY = $m[3];
        self::$SCHEMA_ATTRIBUTES = $m[4];
        self::$SCHEMA_MD5_OF_MESSAGE_ATTRIBUTES = $m[5];
        self::$SCHEMA_MESSAGE_ATTRIBUTES = $m[6];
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
        if (isset($this->messageId)) {
            $serializer->serializeString(self::$SCHEMA_MESSAGE_ID, $this->messageId, 0);
        }
        if (isset($this->receiptHandle)) {
            $serializer->serializeString(self::$SCHEMA_RECEIPT_HANDLE, $this->receiptHandle, 1);
        }
        if (isset($this->mD5OfBody)) {
            $serializer->serializeString(self::$SCHEMA_MD5_OF_BODY, $this->mD5OfBody, 2);
        }
        if (isset($this->body)) {
            $serializer->serializeString(self::$SCHEMA_BODY, $this->body, 3);
        }
        if (isset($this->attributes)) {
            $serializer->serializeMap(self::$SCHEMA_ATTRIBUTES, $this->attributes, 4);
        }
        if (isset($this->mD5OfMessageAttributes)) {
            $serializer->serializeString(self::$SCHEMA_MD5_OF_MESSAGE_ATTRIBUTES, $this->mD5OfMessageAttributes, 5);
        }
        if (isset($this->messageAttributes)) {
            $serializer->serializeMap(self::$SCHEMA_MESSAGE_ATTRIBUTES, $this->messageAttributes, 6);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->messageId,
            1 => $this->receiptHandle,
            2 => $this->mD5OfBody,
            3 => $this->body,
            4 => $this->attributes,
            5 => $this->mD5OfMessageAttributes,
            6 => $this->messageAttributes,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->messageId,
            $this->receiptHandle,
            $this->mD5OfBody,
            $this->body,
            $this->attributes,
            $this->mD5OfMessageAttributes,
            $this->messageAttributes
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
