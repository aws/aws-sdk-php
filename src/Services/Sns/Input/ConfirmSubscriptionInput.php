<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Input;

use Aws\Services\Sns\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Input for ConfirmSubscription action.
 */
final class ConfirmSubscriptionInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#ConfirmSubscriptionInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOPIC_ARN;
    private static Schema $SCHEMA_TOKEN;
    private static Schema $SCHEMA_AUTHENTICATE_ON_UNSUBSCRIBE;

    /**
     * @param ?string $topicArn The ARN of the topic for which you wish to confirm a subscription.
     * @param ?string $token Short-lived token sent to an endpoint during the Subscribe action.
     * @param ?string $authenticateOnUnsubscribe Disallows unauthenticated unsubscribes of the subscription. If the value of
     *        this parameter is true and the request has an Amazon Web Services signature, then only the topic owner and the
     *        subscription owner can unsubscribe the endpoint. The unsubscribe action requires Amazon Web Services
     * authentication.
     */
    public function __construct(
        public readonly ?string $topicArn = null,
        public readonly ?string $token = null,
        public readonly ?string $authenticateOnUnsubscribe = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::confirmSubscriptionInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOPIC_ARN = $m[0];
        self::$SCHEMA_TOKEN = $m[1];
        self::$SCHEMA_AUTHENTICATE_ON_UNSUBSCRIBE = $m[2];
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
        if (isset($this->topicArn)) {
            $serializer->serializeString(self::$SCHEMA_TOPIC_ARN, $this->topicArn, 0);
        }
        if (isset($this->token)) {
            $serializer->serializeString(self::$SCHEMA_TOKEN, $this->token, 1);
        }
        if (isset($this->authenticateOnUnsubscribe)) {
            $serializer->serializeString(self::$SCHEMA_AUTHENTICATE_ON_UNSUBSCRIBE, $this->authenticateOnUnsubscribe, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->topicArn,
            1 => $this->token,
            2 => $this->authenticateOnUnsubscribe,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->topicArn,
            $this->token,
            $this->authenticateOnUnsubscribe
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
