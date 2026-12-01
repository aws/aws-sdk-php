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
 * The content of the email, composed of a subject line, an HTML part, and a text-only part.
 */
final class EmailTemplateContent implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EmailTemplateContent';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBJECT;
    private static Schema $SCHEMA_TEXT;
    private static Schema $SCHEMA_HTML;

    /**
     * @param ?string $subject The subject line of the email.
     * @param ?string $text The email body that will be visible to recipients whose email clients do not display HTML.
     * @param ?string $html The HTML body of the email.
     */
    public function __construct(
        public readonly ?string $subject = null,
        public readonly ?string $text = null,
        public readonly ?string $html = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::emailTemplateContent();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBJECT = $m[0];
        self::$SCHEMA_TEXT = $m[1];
        self::$SCHEMA_HTML = $m[2];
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
            $serializer->serializeString(self::$SCHEMA_SUBJECT, $this->subject, 0);
        }
        if (isset($this->text)) {
            $serializer->serializeString(self::$SCHEMA_TEXT, $this->text, 1);
        }
        if (isset($this->html)) {
            $serializer->serializeString(self::$SCHEMA_HTML, $this->html, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subject,
            1 => $this->text,
            2 => $this->html,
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
            $this->text,
            $this->html
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
