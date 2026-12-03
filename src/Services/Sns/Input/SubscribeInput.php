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
 * Input for Subscribe action.
 */
final class SubscribeInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#SubscribeInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOPIC_ARN;
    private static Schema $SCHEMA_PROTOCOL;
    private static Schema $SCHEMA_ENDPOINT;
    private static Schema $SCHEMA_ATTRIBUTES;
    private static Schema $SCHEMA_RETURN_SUBSCRIPTION_ARN;

    /**
     * @param ?string $topicArn The ARN of the topic you want to subscribe to.
     * @param ?string $protocol The protocol that you want to use. Supported protocols include: http – delivery of
     *        JSON-encoded message via HTTP POST https – delivery of JSON-encoded message via HTTPS POST email –
     * delivery of
     *        message via SMTP email-json – delivery of JSON-encoded message via SMTP sms – delivery of message via SMS
     * sqs –
     *        delivery of JSON-encoded message to an Amazon SQS queue application – delivery of JSON-encoded message to an
     *        EndpointArn for a mobile app and device lambda – delivery of JSON-encoded message to an Lambda function
     * firehose
     *        – delivery of JSON-encoded message to an Amazon Data Firehose delivery stream.
     * @param ?string $endpoint The endpoint that you want to receive notifications. Endpoints vary by protocol: For the
     *        http protocol, the (public) endpoint is a URL beginning with http://. For the https protocol, the (public)
     * endpoint
     *        is a URL beginning with https://. For the email protocol, the endpoint is an email address. For the email-json
     *        protocol, the endpoint is an email address. For the sms protocol, the endpoint is a phone number of an
     * SMS-enabled
     *        device. For the sqs protocol, the endpoint is the ARN of an Amazon SQS queue. For the application protocol,
     * the
     *        endpoint is the EndpointArn of a mobile app and device. For the lambda protocol, the endpoint is the ARN of an
     * Lambda
     *        function. For the firehose protocol, the endpoint is the ARN of an Amazon Data Firehose delivery stream.
     * @param array<string, string>|null $attributes
     * @param ?bool $returnSubscriptionArn Sets whether the response from the Subscribe request includes the subscription
     *        ARN, even if the subscription is not yet confirmed. If you set this parameter to true, the response includes
     * the ARN
     *        in all cases, even if the subscription is not yet confirmed. In addition to the ARN for confirmed
     * subscriptions, the
     *        response also includes the pending subscription ARN value for subscriptions that aren't yet confirmed. A
     * subscription
     *        becomes confirmed when the subscriber calls the ConfirmSubscription action with a confirmation token. The
     * default
     *        value is false.
     */
    public function __construct(
        public readonly ?string $topicArn = null,
        public readonly ?string $protocol = null,
        public readonly ?string $endpoint = null,
        public readonly ?array $attributes = null,
        public readonly ?bool $returnSubscriptionArn = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::subscribeInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOPIC_ARN = $m[0];
        self::$SCHEMA_PROTOCOL = $m[1];
        self::$SCHEMA_ENDPOINT = $m[2];
        self::$SCHEMA_ATTRIBUTES = $m[3];
        self::$SCHEMA_RETURN_SUBSCRIPTION_ARN = $m[4];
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
        if (isset($this->protocol)) {
            $serializer->serializeString(self::$SCHEMA_PROTOCOL, $this->protocol, 1);
        }
        if (isset($this->endpoint)) {
            $serializer->serializeString(self::$SCHEMA_ENDPOINT, $this->endpoint, 2);
        }
        if (isset($this->attributes)) {
            $serializer->serializeMap(self::$SCHEMA_ATTRIBUTES, $this->attributes, 3);
        }
        if (isset($this->returnSubscriptionArn)) {
            $serializer->serializeBoolean(self::$SCHEMA_RETURN_SUBSCRIPTION_ARN, $this->returnSubscriptionArn, 4);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->topicArn,
            1 => $this->protocol,
            2 => $this->endpoint,
            3 => $this->attributes,
            4 => $this->returnSubscriptionArn,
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
            $this->protocol,
            $this->endpoint,
            $this->attributes,
            $this->returnSubscriptionArn
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
