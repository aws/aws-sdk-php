<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Input;

use Aws\Services\Ec2\Schemas;
use Aws\Services\Ec2\Shape\DestinationOptionsRequest;
use Aws\Services\Ec2\Shape\FlowLogsResourceType;
use Aws\Services\Ec2\Shape\LogDestinationType;
use Aws\Services\Ec2\Shape\TrafficType;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateFlowLogsRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.ec2#CreateFlowLogsRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_RESOURCE_IDS;
    private static Schema $SCHEMA_RESOURCE_TYPE;
    private static Schema $SCHEMA_DRY_RUN;
    private static Schema $SCHEMA_CLIENT_TOKEN;
    private static Schema $SCHEMA_DELIVER_LOGS_PERMISSION_ARN;
    private static Schema $SCHEMA_DELIVER_CROSS_ACCOUNT_ROLE;
    private static Schema $SCHEMA_LOG_GROUP_NAME;
    private static Schema $SCHEMA_TRAFFIC_TYPE;
    private static Schema $SCHEMA_LOG_DESTINATION_TYPE;
    private static Schema $SCHEMA_LOG_DESTINATION;
    private static Schema $SCHEMA_LOG_FORMAT;
    private static Schema $SCHEMA_TAG_SPECIFICATIONS;
    private static Schema $SCHEMA_MAX_AGGREGATION_INTERVAL;
    private static Schema $SCHEMA_DESTINATION_OPTIONS;
    private static Schema $SCHEMA_TAG_FIELD_SPECIFICATIONS;

    public readonly ?FlowLogsResourceType $resourceType;
    public readonly ?TrafficType $trafficType;
    public readonly ?LogDestinationType $logDestinationType;

    /**
     * @param list<string>|null $resourceIds
     * @param ?FlowLogsResourceType $resourceType The type of resource to monitor.
     * @param ?bool $dryRun Checks whether you have the required permissions for the action, without actually making the
     *        request, and provides an error response. If you have the required permissions, the error response is
     * DryRunOperation.
     *        Otherwise, it is UnauthorizedOperation.
     * @param ?string $clientToken Unique, case-sensitive identifier that you provide to ensure the idempotency of the
     *        request. For more information, see How to ensure idempotency.
     * @param ?string $deliverLogsPermissionArn The ARN of the IAM role that allows Amazon EC2 to publish flow logs to the
     *        log destination. This parameter is required if the destination type is cloud-watch-logs, or if the destination
     * type
     *        is kinesis-data-firehose and the delivery stream and the resources to monitor are in different accounts.
     * @param ?string $deliverCrossAccountRole The ARN of the IAM role that allows Amazon EC2 to publish flow logs across
     *        accounts.
     * @param ?string $logGroupName The name of a new or existing CloudWatch Logs log group where Amazon EC2 publishes your
     *        flow logs. This parameter is valid only if the destination type is cloud-watch-logs.
     * @param ?TrafficType $trafficType The type of traffic to monitor (accepted traffic, rejected traffic, or all traffic).
     *        This parameter is not supported for transit gateway or Cloud WAN resource types. It is required for the other
     *        resource types.
     * @param ?LogDestinationType $logDestinationType The type of destination for the flow log data. Default:
     *        cloud-watch-logs
     * @param ?string $logDestination The destination for the flow log data. The meaning of this parameter depends on the
     *        destination type. If the destination type is cloud-watch-logs, specify the ARN of a CloudWatch Logs log group.
     * For
     *        example: arn:aws:logs:region:account_id:log-group:my_group Alternatively, use the LogGroupName parameter. If
     * the
     *        destination type is s3, specify the ARN of an S3 bucket. For example: arn:aws:s3:::my_bucket/my_subfolder/ The
     *        subfolder is optional. Note that you can't use AWSLogs as a subfolder name. If the destination type is
     *        kinesis-data-firehose, specify the ARN of a Kinesis Data Firehose delivery stream. For example:
     *        arn:aws:firehose:region:account_id:deliverystream:my_stream
     * @param ?string $logFormat The fields to include in the flow log record. List the fields in the order in which they
     *        should appear. If you omit this parameter, the flow log is created using the default format. If you specify
     * this
     *        parameter, you must include at least one field. For more information about the available fields, see Flow log
     * records
     *        in the Amazon VPC User Guide, Transit Gateway Flow Log records in the Amazon Web Services Transit Gateway
     * Guide, or
     *        Cloud WAN Flow Log records in the Amazon Web Services Cloud WAN User Guide. Specify the fields using the
     * ${field-id}
     *        format, separated by spaces.
     * @param list<\Aws\Services\Ec2\Shape\TagSpecification>|null $tagSpecifications
     * @param ?int $maxAggregationInterval The maximum interval of time during which a flow of packets is captured and
     *        aggregated into a flow log record. The possible values are 60 seconds (1 minute) or 600 seconds (10 minutes).
     * This
     *        parameter must be 60 seconds for transit gateway and Cloud WAN resource types. When a network interface is
     * attached
     *        to a Nitro-based instance, the aggregation interval is always 60 seconds or less, regardless of the value that
     * you
     *        specify. Default: 600
     * @param ?DestinationOptionsRequest $destinationOptions The destination options.
     * @param list<\Aws\Services\Ec2\Shape\TagFieldSpecificationRequest>|null $tagFieldSpecifications
     */
    public function __construct(
        public readonly ?array $resourceIds = null,
        FlowLogsResourceType|string|null $resourceType = null,
        public readonly ?bool $dryRun = null,
        public readonly ?string $clientToken = null,
        public readonly ?string $deliverLogsPermissionArn = null,
        public readonly ?string $deliverCrossAccountRole = null,
        public readonly ?string $logGroupName = null,
        TrafficType|string|null $trafficType = null,
        LogDestinationType|string|null $logDestinationType = null,
        public readonly ?string $logDestination = null,
        public readonly ?string $logFormat = null,
        public readonly ?array $tagSpecifications = null,
        public readonly ?int $maxAggregationInterval = null,
        public readonly ?DestinationOptionsRequest $destinationOptions = null,
        public readonly ?array $tagFieldSpecifications = null
    ) {
        $this->resourceType = $resourceType === null || $resourceType instanceof FlowLogsResourceType ? $resourceType : FlowLogsResourceType::fromValue($resourceType);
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
        $s = Schemas::createFlowLogsRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_RESOURCE_IDS = $m[0];
        self::$SCHEMA_RESOURCE_TYPE = $m[1];
        self::$SCHEMA_DRY_RUN = $m[2];
        self::$SCHEMA_CLIENT_TOKEN = $m[3];
        self::$SCHEMA_DELIVER_LOGS_PERMISSION_ARN = $m[4];
        self::$SCHEMA_DELIVER_CROSS_ACCOUNT_ROLE = $m[5];
        self::$SCHEMA_LOG_GROUP_NAME = $m[6];
        self::$SCHEMA_TRAFFIC_TYPE = $m[7];
        self::$SCHEMA_LOG_DESTINATION_TYPE = $m[8];
        self::$SCHEMA_LOG_DESTINATION = $m[9];
        self::$SCHEMA_LOG_FORMAT = $m[10];
        self::$SCHEMA_TAG_SPECIFICATIONS = $m[11];
        self::$SCHEMA_MAX_AGGREGATION_INTERVAL = $m[12];
        self::$SCHEMA_DESTINATION_OPTIONS = $m[13];
        self::$SCHEMA_TAG_FIELD_SPECIFICATIONS = $m[14];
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
        if (isset($this->resourceIds)) {
            $serializer->serializeList(self::$SCHEMA_RESOURCE_IDS, $this->resourceIds, 0);
        }
        if (isset($this->resourceType)) {
            $serializer->serializeString(self::$SCHEMA_RESOURCE_TYPE, $this->resourceType->value, 1);
        }
        if (isset($this->dryRun)) {
            $serializer->serializeBoolean(self::$SCHEMA_DRY_RUN, $this->dryRun, 2);
        }
        if (isset($this->clientToken)) {
            $serializer->serializeString(self::$SCHEMA_CLIENT_TOKEN, $this->clientToken, 3);
        }
        if (isset($this->deliverLogsPermissionArn)) {
            $serializer->serializeString(self::$SCHEMA_DELIVER_LOGS_PERMISSION_ARN, $this->deliverLogsPermissionArn, 4);
        }
        if (isset($this->deliverCrossAccountRole)) {
            $serializer->serializeString(self::$SCHEMA_DELIVER_CROSS_ACCOUNT_ROLE, $this->deliverCrossAccountRole, 5);
        }
        if (isset($this->logGroupName)) {
            $serializer->serializeString(self::$SCHEMA_LOG_GROUP_NAME, $this->logGroupName, 6);
        }
        if (isset($this->trafficType)) {
            $serializer->serializeString(self::$SCHEMA_TRAFFIC_TYPE, $this->trafficType->value, 7);
        }
        if (isset($this->logDestinationType)) {
            $serializer->serializeString(self::$SCHEMA_LOG_DESTINATION_TYPE, $this->logDestinationType->value, 8);
        }
        if (isset($this->logDestination)) {
            $serializer->serializeString(self::$SCHEMA_LOG_DESTINATION, $this->logDestination, 9);
        }
        if (isset($this->logFormat)) {
            $serializer->serializeString(self::$SCHEMA_LOG_FORMAT, $this->logFormat, 10);
        }
        if (isset($this->tagSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_SPECIFICATIONS, $this->tagSpecifications, 11);
        }
        if (isset($this->maxAggregationInterval)) {
            $serializer->serializeInteger(self::$SCHEMA_MAX_AGGREGATION_INTERVAL, $this->maxAggregationInterval, 12);
        }
        if (isset($this->destinationOptions)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_OPTIONS, $this->destinationOptions, 13);
        }
        if (isset($this->tagFieldSpecifications)) {
            $serializer->serializeList(self::$SCHEMA_TAG_FIELD_SPECIFICATIONS, $this->tagFieldSpecifications, 14);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->resourceIds,
            1 => $this->resourceType,
            2 => $this->dryRun,
            3 => $this->clientToken,
            4 => $this->deliverLogsPermissionArn,
            5 => $this->deliverCrossAccountRole,
            6 => $this->logGroupName,
            7 => $this->trafficType,
            8 => $this->logDestinationType,
            9 => $this->logDestination,
            10 => $this->logFormat,
            11 => $this->tagSpecifications,
            12 => $this->maxAggregationInterval,
            13 => $this->destinationOptions,
            14 => $this->tagFieldSpecifications,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->resourceIds,
            $this->resourceType,
            $this->dryRun,
            $this->clientToken,
            $this->deliverLogsPermissionArn,
            $this->deliverCrossAccountRole,
            $this->logGroupName,
            $this->trafficType,
            $this->logDestinationType,
            $this->logDestination,
            $this->logFormat,
            $this->tagSpecifications,
            $this->maxAggregationInterval,
            $this->destinationOptions,
            $this->tagFieldSpecifications
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
