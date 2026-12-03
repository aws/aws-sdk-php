<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Output;

use Aws\Services\Sns\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * @implements \ArrayAccess<string, mixed>
 */
final class ListOriginationNumbersResult implements SerializableStructInterface, \ArrayAccess, JsonSerializable
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#ListOriginationNumbersResult';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NEXT_TOKEN;
    private static Schema $SCHEMA_PHONE_NUMBERS;

    /**
     * @param ?string $nextToken A NextToken string is returned when you call the ListOriginationNumbers operation if
     *        additional pages of records are available.
     * @param list<\Aws\Services\Sns\Shape\PhoneNumberInformation>|null $phoneNumbers
     */
    public function __construct(
        public readonly ?string $nextToken = null,
        public readonly ?array $phoneNumbers = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listOriginationNumbersResult();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NEXT_TOKEN = $m[0];
        self::$SCHEMA_PHONE_NUMBERS = $m[1];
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
        if (isset($this->nextToken)) {
            $serializer->serializeString(self::$SCHEMA_NEXT_TOKEN, $this->nextToken, 0);
        }
        if (isset($this->phoneNumbers)) {
            $serializer->serializeList(self::$SCHEMA_PHONE_NUMBERS, $this->phoneNumbers, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->nextToken,
            1 => $this->phoneNumbers,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->nextToken,
            $this->phoneNumbers
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
