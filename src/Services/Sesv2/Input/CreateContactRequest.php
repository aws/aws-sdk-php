<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Input;

use Aws\Services\Sesv2\Schemas;
use Aws\Services\Sesv2\Shape\DefaultContactSubscriptionStatus;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

final class CreateContactRequest implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#CreateContactRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CONTACT_LIST_NAME;
    private static Schema $SCHEMA_EMAIL_ADDRESS;
    private static Schema $SCHEMA_TOPIC_PREFERENCES;
    private static Schema $SCHEMA_UNSUBSCRIBE_ALL;
    private static Schema $SCHEMA_ATTRIBUTES_DATA;
    private static Schema $SCHEMA_DEFAULT_SUBSCRIPTION_STATUS;

    public readonly ?DefaultContactSubscriptionStatus $defaultSubscriptionStatus;

    /**
     * @param ?string $contactListName The name of the contact list to which the contact should be added.
     * @param ?string $emailAddress The contact's email address.
     * @param list<\Aws\Services\Sesv2\Shape\TopicPreference>|null $topicPreferences
     * @param ?bool $unsubscribeAll A boolean value status noting if the contact is unsubscribed from all contact list
     *        topics.
     * @param ?string $attributesData The attribute data attached to a contact. The value can have a maximum of 1,000
     *        characters. If the contact list has a non-empty contact attributes schema, Amazon SES API v2 rejects the
     * request with
     *        a BadRequestException and doesn't create the contact in any of the following cases: The attribute data isn't a
     * single
     *        JSON object. Amazon SES API v2 rejects duplicate keys. The attribute data has a key, at any nesting level,
     * that isn't
     *        in the schema. A schema attribute's value isn't of its declared type. Attribute values can't be arrays. To
     * store
     *        several values, use separate attributes. A nested schema attribute is sent as one dotted key, such as
     *        {"address.city": "Seattle"} instead of {"address": {"city": "Seattle"}}. Schema attributes are optional, and a
     * null
     *        value counts as an absent attribute.
     * @param ?DefaultContactSubscriptionStatus $defaultSubscriptionStatus The default subscription status of the contact.
     *        If you don't specify a value, the contact uses INHERIT.
     */
    public function __construct(
        public readonly ?string $contactListName = null,
        public readonly ?string $emailAddress = null,
        public readonly ?array $topicPreferences = null,
        public readonly ?bool $unsubscribeAll = null,
        /** @sensitive */
        public readonly ?string $attributesData = null,
        DefaultContactSubscriptionStatus|string|null $defaultSubscriptionStatus = null
    ) {
        $this->defaultSubscriptionStatus = $defaultSubscriptionStatus === null || $defaultSubscriptionStatus instanceof DefaultContactSubscriptionStatus ? $defaultSubscriptionStatus : DefaultContactSubscriptionStatus::fromValue($defaultSubscriptionStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createContactRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CONTACT_LIST_NAME = $m[0];
        self::$SCHEMA_EMAIL_ADDRESS = $m[1];
        self::$SCHEMA_TOPIC_PREFERENCES = $m[2];
        self::$SCHEMA_UNSUBSCRIBE_ALL = $m[3];
        self::$SCHEMA_ATTRIBUTES_DATA = $m[4];
        self::$SCHEMA_DEFAULT_SUBSCRIPTION_STATUS = $m[5];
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
        if (isset($this->emailAddress)) {
            $serializer->serializeString(self::$SCHEMA_EMAIL_ADDRESS, $this->emailAddress, 1);
        }
        if (isset($this->topicPreferences)) {
            $serializer->serializeList(self::$SCHEMA_TOPIC_PREFERENCES, $this->topicPreferences, 2);
        }
        if (isset($this->unsubscribeAll)) {
            $serializer->serializeBoolean(self::$SCHEMA_UNSUBSCRIBE_ALL, $this->unsubscribeAll, 3);
        }
        if (isset($this->attributesData)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTES_DATA, $this->attributesData, 4);
        }
        if (isset($this->defaultSubscriptionStatus)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_SUBSCRIPTION_STATUS, $this->defaultSubscriptionStatus->value, 5);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->contactListName,
            1 => $this->emailAddress,
            2 => $this->topicPreferences,
            3 => $this->unsubscribeAll,
            4 => $this->attributesData,
            5 => $this->defaultSubscriptionStatus,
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
            $this->emailAddress,
            $this->topicPreferences,
            $this->unsubscribeAll,
            $this->attributesData,
            $this->defaultSubscriptionStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
