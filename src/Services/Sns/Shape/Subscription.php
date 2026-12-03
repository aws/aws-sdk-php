<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Shape;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * A wrapper type for the attributes of an Amazon SNS subscription.
 */
final class Subscription implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#Subscription';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBSCRIPTION_ARN;
    private static Schema $SCHEMA_OWNER;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_ENDPOINT;
    private static Schema $SCHEMA_TOPIC_ARN;

    /**
     * @param ?string $subscriptionArn The subscription's ARN.
     * @param ?string $owner The subscription's owner.
     * @param ?string $protocol The subscription's protocol.
     * @param ?string $endpoint The subscription's endpoint (format depends on the protocol).
     * @param ?string $topicArn The ARN of the subscription's topic.
     */
    public function __construct(
        public readonly ?string $subscriptionArn = null,
        public readonly ?string $owner = null,
        public readonly ?string $protocol = null,
        public readonly ?string $endpoint = null,
        public readonly ?string $topicArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::subscription();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBSCRIPTION_ARN = $m[0];
        self::$SCHEMA_OWNER = $m[1];
        self::$SCHEMA_PROTOCOL = $m[2];
        self::$SCHEMA_ENDPOINT = $m[3];
        self::$SCHEMA_TOPIC_ARN = $m[4];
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
        if (isset($this->subscriptionArn)) {
            $serializer->serializeString(self::$SCHEMA_SUBSCRIPTION_ARN, $this->subscriptionArn, 0);
        }
        if (isset($this->owner)) {
            $serializer->serializeString(self::$SCHEMA_OWNER, $this->owner, 1);
        }
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 2);
        }
        if (isset($this->endpoint)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT, $this->endpoint, 3);
        }
        if (isset($this->topicArn)) {
            $serializer->serializeString(self::$SCHEMA_TOPIC_ARN, $this->topicArn, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subscriptionArn,
            1 => $this->owner,
            2 => $this->protocol,
            3 => $this->endpoint,
            4 => $this->topicArn,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->subscriptionArn,
            $this->owner,
            $this->protocol,
            $this->endpoint,
            $this->topicArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
