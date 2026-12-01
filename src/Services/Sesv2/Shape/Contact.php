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
 * A contact is the end-user who is receiving the email.
 */
final class Contact implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Contact';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_UNSUBSCRIBE_ALL;
    private static Schema $SCHEMA_EMAIL_ADDRESS;
    private static Schema $SCHEMA_TOPIC_PREFERENCES;
    private static Schema $SCHEMA_TOPIC_DEFAULT_PREFERENCES;
    private static Schema $SCHEMA_LAST_UPDATED_TIMESTAMP;

    public readonly bool $unsubscribeAll;

    /**
     * @param ?bool $unsubscribeAll A boolean value status noting if the contact is unsubscribed from all contact list
     *        topics.
     * @param ?string $emailAddress The contact's email address.
     * @param list<\Aws\Services\Sesv2\Shape\TopicPreference>|null $topicPreferences
     * @param list<\Aws\Services\Sesv2\Shape\TopicPreference>|null $topicDefaultPreferences
     * @param ?float $lastUpdatedTimestamp A timestamp noting the last time the contact's information was updated.
     */
    public function __construct(
        ?bool $unsubscribeAll = null,
        public readonly ?string $emailAddress = null,
        public readonly ?array $topicPreferences = null,
        public readonly ?array $topicDefaultPreferences = null,
        public readonly ?float $lastUpdatedTimestamp = null
    ) {
        $this->unsubscribeAll = $unsubscribeAll ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::contact();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_UNSUBSCRIBE_ALL = $m[0];
        self::$SCHEMA_EMAIL_ADDRESS = $m[1];
        self::$SCHEMA_TOPIC_PREFERENCES = $m[2];
        self::$SCHEMA_TOPIC_DEFAULT_PREFERENCES = $m[3];
        self::$SCHEMA_LAST_UPDATED_TIMESTAMP = $m[4];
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
        $serializer->serializeBoolean(self::$SCHEMA_UNSUBSCRIBE_ALL, $this->unsubscribeAll, 0);
        if (isset($this->emailAddress)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_ADDRESS, $this->emailAddress, 1);
        }
        if (isset($this->topicPreferences)) {
            $serializer->serializeList(self::$SCHEMA_TOPIC_PREFERENCES, $this->topicPreferences, 2);
        }
        if (isset($this->topicDefaultPreferences)) {
            $serializer->serializeList(self::$SCHEMA_TOPIC_DEFAULT_PREFERENCES, $this->topicDefaultPreferences, 3);
        }
        if (isset($this->lastUpdatedTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_UPDATED_TIMESTAMP, $this->lastUpdatedTimestamp, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->unsubscribeAll,
            1 => $this->emailAddress,
            2 => $this->topicPreferences,
            3 => $this->topicDefaultPreferences,
            4 => $this->lastUpdatedTimestamp,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->unsubscribeAll,
            $this->emailAddress,
            $this->topicPreferences,
            $this->topicDefaultPreferences,
            $this->lastUpdatedTimestamp
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
