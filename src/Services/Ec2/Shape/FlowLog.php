<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Shape;

use Aws\Services\Ec2\Schemas;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

/**
 * Describes a flow log.
 */
final class FlowLog implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#FlowLog';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_CREATION_TIME;
    private static Schema $SCHEMA_DELIVER_LOGS_ERROR_MESSAGE;
    private static Schema $SCHEMA_DELIVER_LOGS_PERMISSION_ARN;
    private static Schema $SCHEMA_DELIVER_CROSS_ACCOUNT_ROLE;
    private static Schema $SCHEMA_DELIVER_LOGS_STATUS;
    private static Schema $SCHEMA_FLOW_LOG_ID;
    private static Schema $SCHEMA_FLOW_LOG_STATUS;
    private static Schema $SCHEMA_LOG_GROUP_NAME;
    private static Schema $SCHEMA_RESOURCE_ID;
    private static Schema $SCHEMA_TRAFFIC_TYPE;
    private static Schema $SCHEMA_LOG_DESTINATION_TYPE;
    private static Schema $SCHEMA_LOG_DESTINATION;
    private static Schema $SCHEMA_LOG_FORMAT;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_MAX_AGGREGATION_INTERVAL;
    private static Schema $SCHEMA_DESTINATION_OPTIONS;
    private static Schema $SCHEMA_TAG_FIELD_SPECIFICATIONS;

    public readonly ?TrafficType $trafficType;
    public readonly ?LogDestinationType $logDestinationType;

    /**
     * @param ?float $creationTime The date and time the flow log was created.
     * @param ?string $deliverLogsErrorMessage Information about the error that occurred. Rate limited indicates that
     *        CloudWatch Logs throttling has been applied for one or more network interfaces, or that you've reached the
     * limit on
     *        the number of log groups that you can create. Access error indicates that the IAM role associated with the
     * flow log
     *        does not have sufficient permissions to publish to CloudWatch Logs. Unknown error indicates an internal error.
     * @param ?string $deliverLogsPermissionArn The ARN of the IAM role allows the service to publish logs to CloudWatch
     *        Logs.
     * @param ?string $deliverCrossAccountRole The ARN of the IAM role that allows the service to publish flow logs across
     *        accounts.
     * @param ?string $deliverLogsStatus The status of the logs delivery (SUCCESS | FAILED).
     * @param ?string $flowLogId The ID of the flow log.
     * @param ?string $flowLogStatus The status of the flow log (ACTIVE).
     * @param ?string $logGroupName The name of the flow log group.
     * @param ?string $resourceId The ID of the resource being monitored.
     * @param ?TrafficType $trafficType The type of traffic captured for the flow log.
     * @param ?LogDestinationType $logDestinationType The type of destination for the flow log data.
     * @param ?string $logDestination The Amazon Resource Name (ARN) of the destination for the flow log data.
     * @param ?string $logFormat The format of the flow log record.
     * @param list<\Aws\Services\Ec2\Shape\Tag>|null $tags
     * @param ?int $maxAggregationInterval The maximum interval of time, in seconds, during which a flow of packets is
     *        captured and aggregated into a flow log record. When a network interface is attached to a Nitro-based
     * instance, the
     *        aggregation interval is always 60 seconds (1 minute) or less, regardless of the specified value. Valid Values:
     * 60 |
     *        600
     * @param ?DestinationOptionsResponse $destinationOptions The destination options.
     * @param list<\Aws\Services\Ec2\Shape\TagFieldSpecificationResponse>|null $tagFieldSpecifications
     */
    public function __construct(
        public readonly ?float $creationTime = null,
        public readonly ?string $deliverLogsErrorMessage = null,
        public readonly ?string $deliverLogsPermissionArn = null,
        public readonly ?string $deliverCrossAccountRole = null,
        public readonly ?string $deliverLogsStatus = null,
        public readonly ?string $flowLogId = null,
        public readonly ?string $flowLogStatus = null,
        public readonly ?string $logGroupName = null,
        public readonly ?string $resourceId = null,
        TrafficType|string|null $trafficType = null,
        LogDestinationType|string|null $logDestinationType = null,
        public readonly ?string $logDestination = null,
        public readonly ?string $logFormat = null,
        public readonly ?array $tags = null,
        public readonly ?int $maxAggregationInterval = null,
        public readonly ?DestinationOptionsResponse $destinationOptions = null,
        public readonly ?array $tagFieldSpecifications = null
    ) {
        $this->trafficType = $trafficType === null || $trafficType instanceof TrafficType ? $trafficType : TrafficType::fromValue($trafficType);
        $this->logDestinationType = $logDestinationType === null || $logDestinationType instanceof LogDestinationType ? $logDestinationType : LogDestinationType::fromValue($logDestinationType);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::flowLog();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_CREATION_TIME = $m[0];
        self::$SCHEMA_DELIVER_LOGS_ERROR_MESSAGE = $m[1];
        self::$SCHEMA_DELIVER_LOGS_PERMISSION_ARN = $m[2];
        self::$SCHEMA_DELIVER_CROSS_ACCOUNT_ROLE = $m[3];
        self::$SCHEMA_DELIVER_LOGS_STATUS = $m[4];
        self::$SCHEMA_FLOW_LOG_ID = $m[5];
        self::$SCHEMA_FLOW_LOG_STATUS = $m[6];
        self::$SCHEMA_LOG_GROUP_NAME = $m[7];
        self::$SCHEMA_RESOURCE_ID = $m[8];
        self::$SCHEMA_TRAFFIC_TYPE = $m[9];
        self::$SCHEMA_LOG_DESTINATION_TYPE = $m[10];
        self::$SCHEMA_LOG_DESTINATION = $m[11];
        self::$SCHEMA_LOG_FORMAT = $m[12];
        self::$SCHEMA_TAGS = $m[13];
        self::$SCHEMA_MAX_AGGREGATION_INTERVAL = $m[14];
        self::$SCHEMA_DESTINATION_OPTIONS = $m[15];
        self::$SCHEMA_TAG_FIELD_SPECIFICATIONS = $m[16];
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
        if (isset($this->creationTime)) {
            $serializer->serializeTimestamp(self::$SCHEMA_CREATION_TIME, $this->creationTime, 0);
        }
        if (isset($this->deliverLogsErrorMessage)) {
            $serializer->serializeString(self::$SCHEMA_DELIVER_LOGS_ERROR_MESSAGE, $this->deliverLogsErrorMessage, 1);
        }
        if (isset($this->deliverLogsPermissionArn)) {
            $serializer->serializeString(self::$SCHEMA_DELIVER_LOGS_PERMISSION_ARN, $this->deliverLogsPermissionArn, 2);
        }
        if (isset($this->deliverCrossAccountRole)) {
            $serializer->serializeString(self::$SCHEMA_DELIVER_CROSS_ACCOUNT_ROLE, $this->deliverCrossAccountRole, 3);
        }
        if (isset($this->deliverLogsStatus)) {
            $serializer->serializeString(self::$SCHEMA_DELIVER_LOGS_STATUS, $this->deliverLogsStatus, 4);
        }
        if (isset($this->flowLogId)) {
            $serializer->serializeString(self::$SCHEMA_FLOW_LOG_ID, $this->flowLogId, 5);
        }
        if (isset($this->flowLogStatus)) {
            $serializer->serializeString(self::$SCHEMA_FLOW_LOG_STATUS, $this->flowLogStatus, 6);
        }
        if (isset($this->logGroupName)) {
            $serializer->serializeString(self::$SCHEMA_LOG_GROUP_NAME, $this->logGroupName, 7);
        }
        if (isset($this->resourceId)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_ID, $this->resourceId, 8);
        }
        if (isset($this->trafficType)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_TYPE, $this->trafficType->value, 9);
        }
        if (isset($this->logDestinationType)) {
            $serializer->serializeString(self::$SCHEMA_LOG_DESTINATION_TYPE, $this->logDestinationType->value, 10);
        }
        if (isset($this->logDestination)) {
            $serializer->serializeString(self::$SCHEMA_LOG_DESTINATION, $this->logDestination, 11);
        }
        if (isset($this->logFormat)) {
            $serializer->serializeString(self::$SCHEMA_LOG_FORMAT, $this->logFormat, 12);
        }
        if (isset($this->tags)) {
            $serializer->serializeList(self::$SCHEMA_TAGS, $this->tags, 13);
        }
        if (isset($this->maxAggregationInterval)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_AGGREGATION_INTERVAL, $this->maxAggregationInterval, 14);
        }
        if (isset($this->destinationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_OPTIONS, $this->destinationOptions, 15);
        }
        if (isset($this->tagFieldSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_FIELD_SPECIFICATIONS, $this->tagFieldSpecifications, 16);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->creationTime,
            1 => $this->deliverLogsErrorMessage,
            2 => $this->deliverLogsPermissionArn,
            3 => $this->deliverCrossAccountRole,
            4 => $this->deliverLogsStatus,
            5 => $this->flowLogId,
            6 => $this->flowLogStatus,
            7 => $this->logGroupName,
            8 => $this->resourceId,
            9 => $this->trafficType,
            10 => $this->logDestinationType,
            11 => $this->logDestination,
            12 => $this->logFormat,
            13 => $this->tags,
            14 => $this->maxAggregationInterval,
            15 => $this->destinationOptions,
            16 => $this->tagFieldSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->creationTime,
            $this->deliverLogsErrorMessage,
            $this->deliverLogsPermissionArn,
            $this->deliverCrossAccountRole,
            $this->deliverLogsStatus,
            $this->flowLogId,
            $this->flowLogStatus,
            $this->logGroupName,
            $this->resourceId,
            $this->trafficType,
            $this->logDestinationType,
            $this->logDestination,
            $this->logFormat,
            $this->tags,
            $this->maxAggregationInterval,
            $this->destinationOptions,
            $this->tagFieldSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
