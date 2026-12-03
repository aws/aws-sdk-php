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
 * Represents the body of the email message.
 */
final class Body implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Body';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TEXT;
    private static Schema $SCHEMA_HTML;

    /**
     * @param ?Content $text An object that represents the version of the message that is displayed in email clients that
     *        don't support HTML, or clients where the recipient has disabled HTML rendering.
     * @param ?Content $html An object that represents the version of the message that is displayed in email clients that
     *        support HTML. HTML messages can include formatted text, hyperlinks, images, and more.
     */
    public function __construct(
        public readonly ?Content $text = null,
        public readonly ?Content $html = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::body();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TEXT = $m[0];
        self::$SCHEMA_HTML = $m[1];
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
        if (isset($this->text)) {
            $serializer->serializeStruct(self::$SCHEMA_TEXT, $this->text, 0);
        }
        if (isset($this->html)) {
            $serializer->serializeStruct(self::$SCHEMA_HTML, $this->html, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->text,
            1 => $this->html,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->text,
            $this->html
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
