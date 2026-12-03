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
 * The user-specified message attribute value. For string data types, the Value attribute has the same restrictions on
 * the content as the message body. For more information, see SendMessage. Name, type, value and the message body must
 * not be empty or null. All parts of the message attribute, including Name, Type, and Value, are part of the message
 * size restriction (1 MiB or 1,048,576 bytes).
 */
final class MessageAttributeValue implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sqs#MessageAttributeValue';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_DATA_TYPE;
    private static Schema $SCHEMA_STRING_VALUE;
    private static Schema $SCHEMA_BINARY_VALUE;
    private static Schema $SCHEMA_STRING_LIST_VALUES;
    private static Schema $SCHEMA_BINARY_LIST_VALUES;

    /**
     * @param ?string $dataType Amazon SQS supports the following logical data types: String, Number, and Binary. For the
     *        Number data type, you must use StringValue. You can also append custom labels. For more information, see
     * Amazon SQS
     *        Message Attributes in the Amazon SQS Developer Guide.
     * @param ?string $stringValue Strings are Unicode with UTF-8 binary encoding. For a list of code values, see ASCII
     *        Printable Characters.
     * @param ?string $binaryValue Binary type attributes can store any binary data, such as compressed data, encrypted
     *        data, or images.
     * @param list<string>|null $stringListValues
     * @param list<string>|null $binaryListValues
     */
    public function __construct(
        public readonly ?string $dataType = null,
        public readonly ?string $stringValue = null,
        public readonly ?string $binaryValue = null,
        public readonly ?array $stringListValues = null,
        public readonly ?array $binaryListValues = null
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
        self::$SCHEMA_STRING_LIST_VALUES = $m[3];
        self::$SCHEMA_BINARY_LIST_VALUES = $m[4];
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
        if (isset($this->stringListValues)) {
            $serializer->serializeList(self::$SCHEMA_STRING_LIST_VALUES, $this->stringListValues, 3);
        }
        if (isset($this->binaryListValues)) {
            $serializer->serializeList(self::$SCHEMA_BINARY_LIST_VALUES, $this->binaryListValues, 4);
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
            3 => $this->stringListValues,
            4 => $this->binaryListValues,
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
            $this->binaryValue,
            $this->stringListValues,
            $this->binaryListValues
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
