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
 * In the Amazon SES API v2, events include message sends, deliveries, opens, clicks, bounces, complaints and delivery
 * delays. Event destinations are places that you can send information about these events to. For example, you can send
 * event data to Amazon SNS to receive notifications when you receive bounces or complaints, or you can use Amazon
 * Kinesis Data Firehose to stream data to Amazon S3 for long-term storage.
 */
final class EventDestination implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.sesv2#EventDestination';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_NAME;
    private static Schema $SCHEMA_MATCHING_EVENT_TYPES;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_KINESIS_FIREHOSE_DESTINATION;
    private static Schema $SCHEMA_CLOUD_WATCH_DESTINATION;
    private static Schema $SCHEMA_SNS_DESTINATION;
    private static Schema $SCHEMA_EVENT_BRIDGE_DESTINATION;
    private static Schema $SCHEMA_PINPOINT_DESTINATION;

    public readonly bool $enabled;

    /**
     * @param ?string $name A name that identifies the event destination.
     * @param list<\Aws\Services\Sesv2\Shape\EventType>|null $matchingEventTypes
     * @param ?bool $enabled If true, the event destination is enabled. When the event destination is enabled, the specified
     *        event types are sent to the destinations in this EventDestinationDefinition. If false, the event destination
     * is
     *        disabled. When the event destination is disabled, events aren't sent to the specified destinations.
     * @param ?KinesisFirehoseDestination $kinesisFirehoseDestination An object that defines an Amazon Kinesis Data Firehose
     *        destination for email events. You can use Amazon Kinesis Data Firehose to stream data to other services, such
     * as
     *        Amazon S3 and Amazon Redshift.
     * @param ?CloudWatchDestination $cloudWatchDestination An object that defines an Amazon CloudWatch destination for
     *        email events. You can use Amazon CloudWatch to monitor and gain insights on your email sending metrics.
     * @param ?SnsDestination $snsDestination An object that defines an Amazon SNS destination for email events. You can use
     *        Amazon SNS to send notifications when certain email events occur.
     * @param ?EventBridgeDestination $eventBridgeDestination An object that defines an Amazon EventBridge destination for
     *        email events. You can use Amazon EventBridge to send notifications when certain email events occur.
     * @param ?PinpointDestination $pinpointDestination An object that defines an Amazon Pinpoint project destination for
     *        email events. You can send email event data to a Amazon Pinpoint project to view metrics using the
     * Transactional
     *        Messaging dashboards that are built in to Amazon Pinpoint. For more information, see Transactional Messaging
     * Charts
     *        in the Amazon Pinpoint User Guide.
     */
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?array $matchingEventTypes = null,
        ?bool $enabled = null,
        public readonly ?KinesisFirehoseDestination $kinesisFirehoseDestination = null,
        public readonly ?CloudWatchDestination $cloudWatchDestination = null,
        public readonly ?SnsDestination $snsDestination = null,
        public readonly ?EventBridgeDestination $eventBridgeDestination = null,
        public readonly ?PinpointDestination $pinpointDestination = null
    ) {
        $this->enabled = $enabled ?? false;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::eventDestination();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_NAME = $m[0];
        self::$SCHEMA_MATCHING_EVENT_TYPES = $m[1];
        self::$SCHEMA_ENABLED = $m[2];
        self::$SCHEMA_KINESIS_FIREHOSE_DESTINATION = $m[3];
        self::$SCHEMA_CLOUD_WATCH_DESTINATION = $m[4];
        self::$SCHEMA_SNS_DESTINATION = $m[5];
        self::$SCHEMA_EVENT_BRIDGE_DESTINATION = $m[6];
        self::$SCHEMA_PINPOINT_DESTINATION = $m[7];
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
        if (isset($this->name)) {
            $serializer->serializeString(self::$SCHEMA_NAME, $this->name, 0);
        }
        if (isset($this->matchingEventTypes)) {
            $serializer->serializeList(self::$SCHEMA_MATCHING_EVENT_TYPES, $this->matchingEventTypes, 1);
        }
        $serializer->serializeBoolean(self::$SCHEMA_ENABLED, $this->enabled, 2);
        if (isset($this->kinesisFirehoseDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_KINESIS_FIREHOSE_DESTINATION, $this->kinesisFirehoseDestination, 3);
        }
        if (isset($this->cloudWatchDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_CLOUD_WATCH_DESTINATION, $this->cloudWatchDestination, 4);
        }
        if (isset($this->snsDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_SNS_DESTINATION, $this->snsDestination, 5);
        }
        if (isset($this->eventBridgeDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_EVENT_BRIDGE_DESTINATION, $this->eventBridgeDestination, 6);
        }
        if (isset($this->pinpointDestination)) {
            $serializer->serializeStruct(self::$SCHEMA_PINPOINT_DESTINATION, $this->pinpointDestination, 7);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->name,
            1 => $this->matchingEventTypes,
            2 => $this->enabled,
            3 => $this->kinesisFirehoseDestination,
            4 => $this->cloudWatchDestination,
            5 => $this->snsDestination,
            6 => $this->eventBridgeDestination,
            7 => $this->pinpointDestination,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->name,
            $this->matchingEventTypes,
            $this->enabled,
            $this->kinesisFirehoseDestination,
            $this->cloudWatchDestination,
            $this->snsDestination,
            $this->eventBridgeDestination,
            $this->pinpointDestination
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
