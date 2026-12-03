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
 * Input for SetTopicAttributes action.
 */
final class SetTopicAttributesInput implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sns#SetTopicAttributesInput';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_TOPIC_ARN;
    private static Schema $SCHEMA_ATTRIBUTE_NAME;
    private static Schema $SCHEMA_ATTRIBUTE_VALUE;

    /**
     * @param ?string $topicArn The ARN of the topic to modify.
     * @param ?string $attributeName A map of attributes with their corresponding values. The following lists the names,
     *        descriptions, and values of the special request parameters that the SetTopicAttributes action uses:
     * DeliveryPolicy
     *        – The policy that defines how Amazon SNS retries failed deliveries to HTTP/S endpoints. DisplayName – The
     * display
     *        name to use for a topic with SMS, email, and email-json subscriptions. For email and email-json subscriptions,
     * the
     *        display name is used as the sender name for regular notification messages. Subscription confirmation and
     * unsubscribe
     *        confirmation emails always use "Amazon Web Services Notifications" as the sender name. MaximumMessageSize –
     * The
     *        maximum size, in bytes, of a message that can be published to the topic. Valid values are 1024 to 1048576 (1
     * MiB).
     *        The default is 262144 (256 KiB). A topic with a MaximumMessageSize above 256 KiB must have 100 or fewer
     *        subscriptions, and each subscription must be an Amazon SQS, Amazon Data Firehose, or Lambda subscription. You
     * can
     *        increase or decrease this value at any time. If the topic doesn't meet these requirements when you set a value
     * above
     *        256 KiB, Amazon SNS returns an InvalidParameter error. For more information, see Large message payloads in the
     * Amazon
     *        SNS Developer Guide. Policy – The policy that defines who can access your topic. By default, only the topic
     * owner
     *        can publish or subscribe to the topic. TracingConfig – Tracing mode of an Amazon SNS topic. By default
     *        TracingConfig is set to PassThrough, and the topic passes through the tracing header it receives from an
     * Amazon SNS
     *        publisher to its subscriptions. If set to Active, Amazon SNS will vend X-Ray segment data to topic owner
     * account if
     *        the sampled flag in the tracing header is true. This is only supported on standard topics. HTTP
     *        HTTPSuccessFeedbackRoleArn – Indicates successful message delivery status for an Amazon SNS topic that is
     *        subscribed to an HTTP endpoint. HTTPSuccessFeedbackSampleRate – Indicates percentage of successful messages
     * to
     *        sample for an Amazon SNS topic that is subscribed to an HTTP endpoint. HTTPFailureFeedbackRoleArn –
     * Indicates
     *        failed message delivery status for an Amazon SNS topic that is subscribed to an HTTP endpoint. Amazon Data
     * Firehose
     *        FirehoseSuccessFeedbackRoleArn – Indicates successful message delivery status for an Amazon SNS topic that
     * is
     *        subscribed to an Amazon Data Firehose endpoint. FirehoseSuccessFeedbackSampleRate – Indicates percentage of
     *        successful messages to sample for an Amazon SNS topic that is subscribed to an Amazon Data Firehose endpoint.
     *        FirehoseFailureFeedbackRoleArn – Indicates failed message delivery status for an Amazon SNS topic that is
     *        subscribed to an Amazon Data Firehose endpoint. Lambda LambdaSuccessFeedbackRoleArn – Indicates successful
     * message
     *        delivery status for an Amazon SNS topic that is subscribed to an Lambda endpoint.
     * LambdaSuccessFeedbackSampleRate –
     *        Indicates percentage of successful messages to sample for an Amazon SNS topic that is subscribed to an Lambda
     *        endpoint. LambdaFailureFeedbackRoleArn – Indicates failed message delivery status for an Amazon SNS topic
     * that is
     *        subscribed to an Lambda endpoint. Platform application endpoint ApplicationSuccessFeedbackRoleArn –
     * Indicates
     *        successful message delivery status for an Amazon SNS topic that is subscribed to an platform application
     * endpoint.
     *        ApplicationSuccessFeedbackSampleRate – Indicates percentage of successful messages to sample for an Amazon
     * SNS
     *        topic that is subscribed to an platform application endpoint. ApplicationFailureFeedbackRoleArn – Indicates
     * failed
     *        message delivery status for an Amazon SNS topic that is subscribed to an platform application endpoint. In
     * addition
     *        to being able to configure topic attributes for message delivery status of notification messages sent to
     * Amazon SNS
     *        application endpoints, you can also configure application attributes for the delivery status of push
     * notification
     *        messages sent to push notification services. For example, For more information, see Using Amazon SNS
     * Application
     *        Attributes for Message Delivery Status. Amazon SQS SQSSuccessFeedbackRoleArn – Indicates successful message
     *        delivery status for an Amazon SNS topic that is subscribed to an Amazon SQS endpoint.
     * SQSSuccessFeedbackSampleRate
     *        – Indicates percentage of successful messages to sample for an Amazon SNS topic that is subscribed to an
     * Amazon SQS
     *        endpoint. SQSFailureFeedbackRoleArn – Indicates failed message delivery status for an Amazon SNS topic that
     * is
     *        subscribed to an Amazon SQS endpoint. The SuccessFeedbackRoleArn and FailureFeedbackRoleArn attributes are
     * used to
     *        give Amazon SNS write access to use CloudWatch Logs on your behalf. The SuccessFeedbackSampleRate attribute is
     * for
     *        specifying the sample rate percentage (0-100) of successfully delivered messages. After you configure the
     *        FailureFeedbackRoleArn attribute, then all failed message deliveries generate CloudWatch Logs. The following
     *        attribute applies only to server-side-encryption: KmsMasterKeyId – The ID of an Amazon Web Services managed
     *        customer master key (CMK) for Amazon SNS or a custom CMK. For more information, see Key Terms. For more
     * examples, see
     *        KeyId in the Key Management Service API Reference. SignatureVersion – The signature version corresponds to
     * the
     *        hashing algorithm used while creating the signature of the notifications, subscription confirmations, or
     * unsubscribe
     *        confirmation messages sent by Amazon SNS. By default, SignatureVersion is set to 1. The following attribute
     * applies
     *        only to FIFO topics: ArchivePolicy – The policy that sets the retention period for messages stored in the
     * message
     *        archive of an Amazon SNS FIFO topic. ContentBasedDeduplication – Enables content-based deduplication for
     * FIFO
     *        topics. By default, ContentBasedDeduplication is set to false. If you create a FIFO topic and this attribute
     * is
     *        false, you must specify a value for the MessageDeduplicationId parameter for the Publish action. When you set
     *        ContentBasedDeduplication to true, Amazon SNS uses a SHA-256 hash to generate the MessageDeduplicationId using
     * the
     *        body of the message (but not the attributes of the message). (Optional) To override the generated value, you
     * can
     *        specify a value for the MessageDeduplicationId parameter for the Publish action. FifoThroughputScope –
     * Enables
     *        higher throughput for your FIFO topic by adjusting the scope of deduplication. This attribute has two possible
     *        values: Topic – The scope of message deduplication is across the entire topic. This is the default value and
     *        maintains existing behavior, with a maximum throughput of 3000 messages per second or 20MB per second,
     * whichever
     *        comes first. MessageGroup – The scope of deduplication is within each individual message group, which
     * enables
     *        higher throughput per topic subject to regional quotas. For more information on quotas or to request an
     * increase, see
     *        Amazon SNS service quotas in the Amazon Web Services General Reference.
     * @param ?string $attributeValue The new value for the attribute.
     */
    public function __construct(
        public readonly ?string $topicArn = null,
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
        $s = Schemas::setTopicAttributesInput();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_TOPIC_ARN = $m[0];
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
        if (isset($this->topicArn)) {
            $serializer->serializeString(self::$SCHEMA_TOPIC_ARN, $this->topicArn, 0);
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
            0 => $this->topicArn,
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
            $this->topicArn,
            $this->attributeName,
            $this->attributeValue
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
