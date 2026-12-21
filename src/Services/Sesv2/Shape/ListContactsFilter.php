<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Shape;

use Aws\Services\Sesv2\Schemas;
use JsonSerializable;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\SensitiveStringableTrait;

/**
 * A filter that can be applied to a list of contacts.
 */
final class ListContactsFilter implements SerializableStructInterface, JsonSerializable
{
    use ArraySerializableTrait;
    use SensitiveStringableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#ListContactsFilter';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FILTERED_STATUS;
    private static Schema $SCHEMA_TOPIC_FILTER;
    private static Schema $SCHEMA_ATTRIBUTE_FILTER;

    public readonly ?SubscriptionStatus $filteredStatus;

    /**
     * @param ?SubscriptionStatus $filteredStatus The status by which you are filtering: OPT_IN or OPT_OUT.
     * @param ?TopicFilter $topicFilter Used for filtering by a specific topic preference.
     * @param ?ContactAttributeFilter $attributeFilter The filter that selects contacts by the values of their contact
     *        attributes. You can't use this filter together with FilteredStatus or TopicFilter. If you do, Amazon SES API
     * v2
     *        rejects the request with a BadRequestException. This filter selects contacts by their attribute values, so the
     *        contacts that it returns reveal those values. A ListContacts request that contains this filter therefore also
     *        requires permission for ses:GetContact on the contact list, in addition to ses:ListContacts. Without that
     * permission,
     *        the request fails with an AccessDeniedException. This filter doesn't return attribute data. To return
     * attributes, use
     *        AttributesToGet.
     */
    public function __construct(
        SubscriptionStatus|string|null $filteredStatus = null,
        public readonly ?TopicFilter $topicFilter = null,
        public readonly ?ContactAttributeFilter $attributeFilter = null
    ) {
        $this->filteredStatus = $filteredStatus === null || $filteredStatus instanceof SubscriptionStatus ? $filteredStatus : SubscriptionStatus::fromValue($filteredStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::listContactsFilter();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FILTERED_STATUS = $m[0];
        self::$SCHEMA_TOPIC_FILTER = $m[1];
        self::$SCHEMA_ATTRIBUTE_FILTER = $m[2];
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
        if (isset($this->filteredStatus)) {
            $serializer->serializeString(self::$SCHEMA_FILTERED_STATUS, $this->filteredStatus->value, 0);
        }
        if (isset($this->topicFilter)) {
            $serializer->serializeStruct(self::$SCHEMA_TOPIC_FILTER, $this->topicFilter, 1);
        }
        if (isset($this->attributeFilter)) {
            $serializer->serializeStruct(self::$SCHEMA_ATTRIBUTE_FILTER, $this->attributeFilter, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->filteredStatus,
            1 => $this->topicFilter,
            2 => $this->attributeFilter,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->filteredStatus,
            $this->topicFilter,
            $this->attributeFilter
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
