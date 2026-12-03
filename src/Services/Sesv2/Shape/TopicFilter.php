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
 * Used for filtering by a specific topic preference.
 */
final class TopicFilter implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#TopicFilter';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_USE_DEFAULT_IF_PREFERENCE_UNAVAILABLE;
    private static Schema $SCHEMA_TOPIC_NAME;

    public readonly bool $useDefaultIfPreferenceUnavailable;

    /**
     * @param ?bool $useDefaultIfPreferenceUnavailable Notes that the default subscription status should be applied to a
     *        contact because the contact has not noted their preference for subscribing to a topic.
     * @param ?string $topicName The name of a topic on which you wish to apply the filter.
     */
    public function __construct(
        ?bool $useDefaultIfPreferenceUnavailable = null,
        public readonly ?string $topicName = null
    ) {
        $this->useDefaultIfPreferenceUnavailable = $useDefaultIfPreferenceUnavailable ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::topicFilter();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_USE_DEFAULT_IF_PREFERENCE_UNAVAILABLE = $m[0];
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
        $serializer->serializeBoolean(self::$SCHEMA_USE_DEFAULT_IF_PREFERENCE_UNAVAILABLE, $this->useDefaultIfPreferenceUnavailable, 0);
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
            0 => $this->useDefaultIfPreferenceUnavailable,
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
            $this->useDefaultIfPreferenceUnavailable,
            $this->topicName
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
