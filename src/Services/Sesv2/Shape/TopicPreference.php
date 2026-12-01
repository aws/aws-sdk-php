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
 * The contact's preference for being opted-in to or opted-out of a topic.
 */
final class TopicPreference implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#TopicPreference';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOPIC_NAME;
    private static Schema $SCHEMA_SUBSCRIPTION_STATUS;

    public readonly ?SubscriptionStatus $subscriptionStatus;

    /**
     * @param ?string $topicName The name of the topic.
     * @param ?SubscriptionStatus $subscriptionStatus The contact's subscription status to a topic which is either OPT_IN or
     *        OPT_OUT.
     */
    public function __construct(
        public readonly ?string $topicName = null,
        SubscriptionStatus|string|null $subscriptionStatus = null
    ) {
        $this->subscriptionStatus = $subscriptionStatus === null || $subscriptionStatus instanceof SubscriptionStatus ? $subscriptionStatus : SubscriptionStatus::fromValue($subscriptionStatus);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::topicPreference();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOPIC_NAME = $m[0];
        self::$SCHEMA_SUBSCRIPTION_STATUS = $m[1];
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
        if (isset($this->subscriptionStatus)) {
            $serializer->serializeString(self::$SCHEMA_SUBSCRIPTION_STATUS, $this->subscriptionStatus->value, 1);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->topicName,
            1 => $this->subscriptionStatus,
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
            $this->subscriptionStatus
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
