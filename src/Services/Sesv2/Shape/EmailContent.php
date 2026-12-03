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
 * An object that defines the entire content of the email, including the message headers, body content, and attachments.
 * For a simple email message, you specify the subject and provide both text and HTML versions of the message body. You
 * can also add attachments to simple and templated messages. For a raw message, you provide a complete MIME-formatted
 * message, which can include custom headers and attachments.
 */
final class EmailContent implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EmailContent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SIMPLE;
    private static Schema $SCHEMA_RAW;
    private static Schema $SCHEMA_TEMPLATE;

    /**
     * @param ?Message $simple The simple email message. The message consists of a subject, message body and attachments
     *        list.
     * @param ?RawMessage $raw The raw email message. The message has to meet the following criteria: The message has to
     *        contain a header and a body, separated by one blank line. All of the required header fields must be present in
     * the
     *        message. Each part of a multipart MIME message must be formatted properly. If you include attachments, they
     * must be
     *        in a file format that the Amazon SES API v2 supports. The raw data of the message needs to base64-encoded if
     * you are
     *        accessing Amazon SES directly through the HTTPS interface. If you are accessing Amazon SES using an Amazon Web
     *        Services SDK, the SDK takes care of the base 64-encoding for you. If any of the MIME parts in your message
     * contain
     *        content that is outside of the 7-bit ASCII character range, you should encode that content to ensure that
     * recipients'
     *        email clients render the message properly. The length of any single line of text in the message can't exceed
     * 1,000
     *        characters. This restriction is defined in RFC 5321.
     * @param ?Template $template The template to use for the email message.
     */
    public function __construct(
        public readonly ?Message $simple = null,
        public readonly ?RawMessage $raw = null,
        public readonly ?Template $template = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::emailContent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SIMPLE = $m[0];
        self::$SCHEMA_RAW = $m[1];
        self::$SCHEMA_TEMPLATE = $m[2];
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
        if (isset($this->simple)) {
            $serializer->serializeStruct(self::$SCHEMA_SIMPLE, $this->simple, 0);
        }
        if (isset($this->raw)) {
            $serializer->serializeStruct(self::$SCHEMA_RAW, $this->raw, 1);
        }
        if (isset($this->template)) {
            $serializer->serializeStruct(self::$SCHEMA_TEMPLATE, $this->template, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->simple,
            1 => $this->raw,
            2 => $this->template,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->simple,
            $this->raw,
            $this->template
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
