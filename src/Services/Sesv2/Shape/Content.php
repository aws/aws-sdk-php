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
 * An object that represents the content of the email, and optionally a character set specification.
 */
final class Content implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Content';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DATA;
    private static Schema $SCHEMA_CHARSET;

    /**
     * @param ?string $data The content of the message itself.
     * @param ?string $charset The character set for the content. Because of the constraints of the SMTP protocol, Amazon
     *        SES uses 7-bit ASCII by default. If the text includes characters outside of the ASCII range, you have to
     * specify a
     *        character set. For example, you could specify UTF-8, ISO-8859-1, or Shift_JIS.
     */
    public function __construct(
        public readonly ?string $data = null,
        public readonly ?string $charset = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::content();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DATA = $m[0];
        self::$SCHEMA_CHARSET = $m[1];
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
            $serializer->serializeString(self::$SCHEMA_DATA, $this->data, 0);
        }
        if (isset($this->charset)) {
            $serializer->serializeString(self::$SCHEMA_CHARSET, $this->charset, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->data,
            1 => $this->charset,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->data,
            $this->charset
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
