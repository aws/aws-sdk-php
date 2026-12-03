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
 * Input for SetSubscriptionAttributes action.
 */
final class SetSubscriptionAttributesInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#SetSubscriptionAttributesInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_SUBSCRIPTION_ARN;
    private static Schema $SCHEMA_ATTRIBUTE_NAME;
    private static Schema $SCHEMA_ATTRIBUTE_VALUE;

    /**
     * @param ?string $subscriptionArn The ARN of the subscription to modify.
     * @param ?string $attributeName A map of attributes with their corresponding values. The following lists the names,
     *        descriptions, and values of the special request parameters that this action uses: DeliveryPolicy – The
     * policy that
     *        defines how Amazon SNS retries failed deliveries to HTTP/S endpoints. FilterPolicy – The simple JSON object
     * that
     *        lets your subscriber receive only a subset of messages, rather than receiving every message published to the
     * topic.
     *        FilterPolicyScope – This attribute lets you choose the filtering scope by using one of the following string
     * value
     *        types: MessageAttributes (default) – The filter is applied on the message attributes. MessageBody – The
     * filter is
     *        applied on the message body. RawMessageDelivery – When set to true, enables raw message delivery to Amazon
     * SQS or
     *        HTTP/S endpoints. This eliminates the need for the endpoints to process JSON formatting, which is otherwise
     * created
     *        for Amazon SNS metadata. RedrivePolicy – When specified, sends undeliverable messages to the specified
     * Amazon SQS
     *        dead-letter queue. Messages that can't be delivered due to client errors (for example, when the subscribed
     * endpoint
     *        is unreachable) or server errors (for example, when the service that powers the subscribed endpoint becomes
     *        unavailable) are held in the dead-letter queue for further analysis or reprocessing. The following attribute
     * applies
     *        only to Amazon Data Firehose delivery stream subscriptions: SubscriptionRoleArn – The ARN of the IAM role
     * that has
     *        the following: Permission to write to the Firehose delivery stream Amazon SNS listed as a trusted entity
     * Specifying a
     *        valid ARN for this attribute is required for Firehose delivery stream subscriptions. For more information, see
     * Fanout
     *        to Firehose delivery streams in the Amazon SNS Developer Guide.
     * @param ?string $attributeValue The new value for the attribute in JSON format.
     */
    public function __construct(
        public readonly ?string $subscriptionArn = null,
        public readonly ?string $attributeName = null,
        public readonly ?string $attributeValue = null
    ) {}

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::setSubscriptionAttributesInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_SUBSCRIPTION_ARN = $m[0];
        self::$SCHEMA_ATTRIBUTE_NAME = $m[1];
        self::$SCHEMA_ATTRIBUTE_VALUE = $m[2];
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
        if (isset($this->attributeName)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE_NAME, $this->attributeName, 1);
        }
        if (isset($this->attributeValue)) {
            $serializer->serializeString(self::$SCHEMA_ATTRIBUTE_VALUE, $this->attributeValue, 2);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->subscriptionArn,
            1 => $this->attributeName,
            2 => $this->attributeValue,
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
            $this->attributeName,
            $this->attributeValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
