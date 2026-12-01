<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Shape;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * The user-specified message attribute value. For string data types, the value attribute has the same restrictions on
 * the content as the message body. For more information, see Publish. Name, type, and value must not be empty or null.
 * In addition, the message body should not be empty or null. All parts of the message attribute, including name, type,
 * and value, are included in the message size restriction, which is 256 KiB (262,144 bytes) by default and is
 * determined by the topic's MaximumMessageSize attribute. For more information, see Large message payloads, Amazon SNS
 * message attributes and Publishing to a mobile phone in the Amazon SNS Developer Guide.
 */
final class MessageAttributeValue implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#MessageAttributeValue';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DATA_TYPE;
    private static Schema $SCHEMA_STRING_VALUE;
    private static Schema $SCHEMA_BINARY_VALUE;

    /**
     * @param ?string $dataType Amazon SNS supports the following logical data types: String, String.Array, Number, and
     *        Binary. For more information, see Message Attribute Data Types.
     * @param ?string $stringValue Strings are Unicode with UTF8 binary encoding. For a list of code values, see ASCII
     *        Printable Characters.
     * @param ?string $binaryValue Binary type attributes can store any binary data, for example, compressed data, encrypted
     *        data, or images.
     */
    public function __construct(
        public readonly ?string $dataType = null,
        public readonly ?string $stringValue = null,
        public readonly ?string $binaryValue = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::messageAttributeValue();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_DATA_TYPE = $m[0];
        self::$SCHEMA_STRING_VALUE = $m[1];
        self::$SCHEMA_BINARY_VALUE = $m[2];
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
        if (isset($this->dataType)) {
            $serializer->serializeString(self::$SCHEMA_DATA_TYPE, $this->dataType, 0);
        }
        if (isset($this->stringValue)) {
            $serializer->serializeString(self::$SCHEMA_STRING_VALUE, $this->stringValue, 1);
        }
        if (isset($this->binaryValue)) {
            $serializer->serializeBlob(self::$SCHEMA_BINARY_VALUE, $this->binaryValue, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->dataType,
            1 => $this->stringValue,
            2 => $this->binaryValue,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->dataType,
            $this->stringValue,
            $this->binaryValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
