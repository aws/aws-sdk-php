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

final class BulkEmailEntry implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#BulkEmailEntry';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DESTINATION;
    private static Schema $SCHEMA_REPLACEMENT_TAGS;
    private static Schema $SCHEMA_REPLACEMENT_EMAIL_CONTENT;
    private static Schema $SCHEMA_REPLACEMENT_HEADERS;

    /**
     * @param ?Destination $destination Represents the destination of the message, consisting of To:, CC:, and BCC: fields.
     *        Amazon SES does not support the SMTPUTF8 extension, as described in RFC6531. For this reason, the local part
     * of a
     *        destination email address (the part of the email address that precedes the @ sign) may only contain 7-bit
     * ASCII
     *        characters. If the domain part of an address (the part after the @ sign) contains non-ASCII characters, they
     * must be
     *        encoded using Punycode, as described in RFC3492.
     * @param list<\Aws\Services\Sesv2\Shape\MessageTag>|null $replacementTags
     * @param ?ReplacementEmailContent $replacementEmailContent The ReplacementEmailContent associated with a
     *        BulkEmailEntry.
     * @param list<\Aws\Services\Sesv2\Shape\MessageHeader>|null $replacementHeaders
     */
    public function __construct(
        public readonly ?Destination $destination = null,
        public readonly ?array $replacementTags = null,
        public readonly ?ReplacementEmailContent $replacementEmailContent = null,
        public readonly ?array $replacementHeaders = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::bulkEmailEntry();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DESTINATION = $m[0];
        self::$SCHEMA_REPLACEMENT_TAGS = $m[1];
        self::$SCHEMA_REPLACEMENT_EMAIL_CONTENT = $m[2];
        self::$SCHEMA_REPLACEMENT_HEADERS = $m[3];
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
        if (isset($this->destination)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION, $this->destination, 0);
        }
        if (isset($this->replacementTags)) {
            $serializer->serializeList(self::$SCHEMA_REPLACEMENT_TAGS, $this->replacementTags, 1);
        }
        if (isset($this->replacementEmailContent)) {
            $serializer->serializeStruct(self::$SCHEMA_REPLACEMENT_EMAIL_CONTENT, $this->replacementEmailContent, 2);
        }
        if (isset($this->replacementHeaders)) {
            $serializer->serializeList(self::$SCHEMA_REPLACEMENT_HEADERS, $this->replacementHeaders, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->destination,
            1 => $this->replacementTags,
            2 => $this->replacementEmailContent,
            3 => $this->replacementHeaders,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->destination,
            $this->replacementTags,
            $this->replacementEmailContent,
            $this->replacementHeaders
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
