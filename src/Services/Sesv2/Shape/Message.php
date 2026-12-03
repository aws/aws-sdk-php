<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Represents the email message that you're sending. The Message object consists of a subject line and a message body.
 */
final class Message implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Message';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_BODY;
    private static Schema $SCHEMA_HEADERS;
    private static Schema $SCHEMA_ATTACHMENTS;

    /**
     * @param ?Content $subject The subject line of the email. The subject line can only contain 7-bit ASCII characters.
     *        However, you can specify non-ASCII characters in the subject line by using encoded-word syntax, as described
     * in RFC
     *        2047.
     * @param ?Body $body The body of the message. You can specify an HTML version of the message, a text-only version of
     *        the message, or both.
     * @param list<\Aws\Services\Sesv2\Shape\MessageHeader>|null $headers
     * @param list<\Aws\Services\Sesv2\Shape\Attachment>|null $attachments
     */
    public function __construct(
        public readonly ?Content $subject = null,
        public readonly ?Body $body = null,
        public readonly ?array $headers = null,
        public readonly ?array $attachments = null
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
        self::$SCHEMA_SUBJECT = $m[0];
        self::$SCHEMA_BODY = $m[1];
        self::$SCHEMA_HEADERS = $m[2];
        self::$SCHEMA_ATTACHMENTS = $m[3];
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
        if (isset($this->subject)) {
            $serializer->serializeStruct(self::$SCHEMA_SUBJECT, $this->subject, 0);
        }
        if (isset($this->body)) {
            $serializer->serializeStruct(self::$SCHEMA_BODY, $this->body, 1);
        }
        if (isset($this->headers)) {
            $serializer->serializeList(self::$SCHEMA_HEADERS, $this->headers, 2);
        }
        if (isset($this->attachments)) {
            $serializer->serializeList(self::$SCHEMA_ATTACHMENTS, $this->attachments, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subject,
            1 => $this->body,
            2 => $this->headers,
            3 => $this->attachments,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subject,
            $this->body,
            $this->headers,
            $this->attachments
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
