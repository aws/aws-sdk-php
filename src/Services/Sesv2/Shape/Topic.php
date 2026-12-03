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
 * An interest group, theme, or label within a list. Lists can have multiple topics.
 */
final class Topic implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#Topic';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOPIC_NAME;
    private static Schema $SCHEMA_DISPLAY_NAME;
    private static Schema $SCHEMA_DEFAULT_SUBSCRIPTION_STATUS;
    private static Schema $SCHEMA_DESCRIPTION;

    public readonly ?SubscriptionStatus $defaultSubscriptionStatus;

    /**
     * @param ?string $topicName The name of the topic.
     * @param ?string $displayName The name of the topic the contact will see.
     * @param ?SubscriptionStatus $defaultSubscriptionStatus The default subscription status to be applied to a contact if
     *        the contact has not noted their preference for subscribing to a topic.
     * @param ?string $description A description of what the topic is about, which the contact will see.
     */
    public function __construct(
        public readonly ?string $topicName = null,
        public readonly ?string $displayName = null,
        SubscriptionStatus|string|null $defaultSubscriptionStatus = null,
        public readonly ?string $description = null
    ) {
        $this->defaultSubscriptionStatus = $defaultSubscriptionStatus === null || $defaultSubscriptionStatus instanceof SubscriptionStatus ? $defaultSubscriptionStatus : SubscriptionStatus::fromValue($defaultSubscriptionStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::topic();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOPIC_NAME = $m[0];
        self::$SCHEMA_DISPLAY_NAME = $m[1];
        self::$SCHEMA_DEFAULT_SUBSCRIPTION_STATUS = $m[2];
        self::$SCHEMA_DESCRIPTION = $m[3];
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
        if (isset($this->topicName)) {
            $serializer->serializeString(self::$SCHEMA_TOPIC_NAME, $this->topicName, 0);
        }
        if (isset($this->displayName)) {
            $serializer->serializeString(self::$SCHEMA_DISPLAY_NAME, $this->displayName, 1);
        }
        if (isset($this->defaultSubscriptionStatus)) {
            $serializer->serializeString(self::$SCHEMA_DEFAULT_SUBSCRIPTION_STATUS, $this->defaultSubscriptionStatus->value, 2);
        }
        if (isset($this->description)) {
            $serializer->serializeString(self::$SCHEMA_DESCRIPTION, $this->description, 3);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->topicName,
            1 => $this->displayName,
            2 => $this->defaultSubscriptionStatus,
            3 => $this->description,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->topicName,
            $this->displayName,
            $this->defaultSubscriptionStatus,
            $this->description
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
