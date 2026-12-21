<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateContactListRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateContactListRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTACT_LIST_NAME;
    private static Schema $SCHEMA_TOPICS;
    private static Schema $SCHEMA_DESCRIPTION;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_ATTRIBUTES_SCHEMA;

    /**
     * @param ?string $contactListName The name of the contact list.
     * @param list<\Aws\Services\Sesv2\Shape\Topic>|null $topics
     * @param ?string $description A description of what the contact list is about.
     * @param list<\Aws\Services\Sesv2\Shape\Tag>|null $tags
     * @param array<string, \Aws\Services\Sesv2\Shape\ContactAttributeType>|null $attributesSchema
     */
    public function __construct(
        public readonly ?string $contactListName = null,
        public readonly ?array $topics = null,
        public readonly ?string $description = null,
        public readonly ?array $tags = null,
        public readonly ?array $attributesSchema = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createContactListRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTACT_LIST_NAME = $m[0];
        self::$SCHEMA_TOPICS = $m[1];
        self::$SCHEMA_DESCRIPTION = $m[2];
        self::$SCHEMA_TAGS = $m[3];
        self::$SCHEMA_ATTRIBUTES_SCHEMA = $m[4];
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
        if (isset($this->contactListName)) {
            $serializer->serializeString(self::$SCHEMA_CONTACT_LIST_NAME, $this->contactListName, 0);
        }
        if (isset($this->topics)) {
            $serializer->serializeList(self::$SCHEMA_TOPICS, $this->topics, 1);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 2);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 3);
        }
        if (isset($this->attributesSchema)) {
            $serializer->serializeMap(self::$SCHEMA_ATTRIBUTES_SCHEMA, $this->attributesSchema, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->contactListName,
            1 => $this->topics,
            2 => $this->description,
            3 => $this->tags,
            4 => $this->attributesSchema,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->contactListName,
            $this->topics,
            $this->description,
            $this->tags,
            $this->attributesSchema
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
