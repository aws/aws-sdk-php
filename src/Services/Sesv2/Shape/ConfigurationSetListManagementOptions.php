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
 * An object that contains the contact list, and optionally the topic, that Amazon SES applies to emails that you send
 * using a configuration set. It has the same members as the ListManagementOptions of a send request.
 */
final class ConfigurationSetListManagementOptions implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ConfigurationSetListManagementOptions';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTACT_LIST_NAME;
    private static Schema $SCHEMA_TOPIC_NAME;

    /**
     * @param ?string $contactListName The name of the contact list.
     * @param ?string $topicName The name of the topic.
     */
    public function __construct(
        public readonly ?string $contactListName = null,
        public readonly ?string $topicName = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::configurationSetListManagementOptions();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTACT_LIST_NAME = $m[0];
        self::$SCHEMA_TOPIC_NAME = $m[1];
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
        if (isset($this->topicName)) {
            $serializer->serializeString(self::$SCHEMA_TOPIC_NAME, $this->topicName, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->contactListName,
            1 => $this->topicName,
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
            $this->topicName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
