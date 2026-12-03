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
 * Represents the raw content of an email message.
 */
final class RawMessage implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#RawMessage';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DATA;

    /**
     * @param ?string $data The raw email message. The message has to meet the following criteria: The message has to
     *        contain a header and a body, separated by one blank line. All of the required header fields must be present in
     * the
     *        message. Each part of a multipart MIME message must be formatted properly. Attachments must be in a file
     * format that
     *        the Amazon SES supports. The raw data of the message needs to base64-encoded if you are accessing Amazon SES
     * directly
     *        through the HTTPS interface. If you are accessing Amazon SES using an Amazon Web Services SDK, the SDK takes
     * care of
     *        the base 64-encoding for you. If any of the MIME parts in your message contain content that is outside of the
     * 7-bit
     *        ASCII character range, you should encode that content to ensure that recipients' email clients render the
     * message
     *        properly. The length of any single line of text in the message can't exceed 1,000 characters. This restriction
     * is
     *        defined in RFC 5321.
     */
    public function __construct(
        public readonly ?string $data = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::rawMessage();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DATA = $m[0];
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
        if (isset($this->data)) {
            $serializer->serializeBlob(self::$SCHEMA_DATA, $this->data, 0);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->data,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->data
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
