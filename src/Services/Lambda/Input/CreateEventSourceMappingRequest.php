<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Input;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\AmazonManagedKafkaEventSourceConfig;
use Aws\Services\Lambda\Shape\DestinationConfig;
use Aws\Services\Lambda\Shape\DocumentDBEventSourceConfig;
use Aws\Services\Lambda\Shape\EventSourceMappingLoggingConfig;
use Aws\Services\Lambda\Shape\EventSourceMappingMetricsConfig;
use Aws\Services\Lambda\Shape\EventSourcePosition;
use Aws\Services\Lambda\Shape\FilterCriteria;
use Aws\Services\Lambda\Shape\ProvisionedPollerConfig;
use Aws\Services\Lambda\Shape\ScalingConfig;
use Aws\Services\Lambda\Shape\SelfManagedEventSource;
use Aws\Services\Lambda\Shape\SelfManagedKafkaEventSourceConfig;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;

final class CreateEventSourceMappingRequest implements SerializableStructInterface
{
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#CreateEventSourceMappingRequest';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_FUNCTION_NAME;
    private static Schema $SCHEMA_EVENT_SOURCE_ARN;
    private static Schema $SCHEMA_ENABLED;
    private static Schema $SCHEMA_BATCH_SIZE;
    private static Schema $SCHEMA_FILTER_CRITERIA;
    private static Schema $SCHEMA_KMS_KEY_ARN;
    private static Schema $SCHEMA_METRICS_CONFIG;
    private static Schema $SCHEMA_LOGGING_CONFIG;
    private static Schema $SCHEMA_SCALING_CONFIG;
    private static Schema $SCHEMA_MAXIMUM_BATCHING_WINDOW_IN_SECONDS;
    private static Schema $SCHEMA_PARALLELIZATION_FACTOR;
    private static Schema $SCHEMA_STARTING_POSITION;
    private static Schema $SCHEMA_STARTING_POSITION_TIMESTAMP;
    private static Schema $SCHEMA_DESTINATION_CONFIG;
    private static Schema $SCHEMA_MAXIMUM_RECORD_AGE_IN_SECONDS;
    private static Schema $SCHEMA_BISECT_BATCH_ON_FUNCTION_ERROR;
    private static Schema $SCHEMA_MAXIMUM_RETRY_ATTEMPTS;
    private static Schema $SCHEMA_TAGS;
    private static Schema $SCHEMA_TUMBLING_WINDOW_IN_SECONDS;
    private static Schema $SCHEMA_TOPICS;
    private static Schema $SCHEMA_QUEUES;
    private static Schema $SCHEMA_SOURCE_ACCESS_CONFIGURATIONS;
    private static Schema $SCHEMA_SELF_MANAGED_EVENT_SOURCE;
    private static Schema $SCHEMA_FUNCTION_RESPONSE_TYPES;
    private static Schema $SCHEMA_AMAZON_MANAGED_KAFKA_EVENT_SOURCE_CONFIG;
    private static Schema $SCHEMA_SELF_MANAGED_KAFKA_EVENT_SOURCE_CONFIG;
    private static Schema $SCHEMA_DOCUMENT_DB_EVENT_SOURCE_CONFIG;
    private static Schema $SCHEMA_PROVISIONED_POLLER_CONFIG;

    public readonly ?EventSourcePosition $startingPosition;

    /**
     * @param ?string $functionName The name or ARN of the Lambda function. Name formats Function name – MyFunction.
     *        Function ARN – arn:aws:lambda:us-west-2:123456789012:function:MyFunction. Version or Alias ARN –
     *        arn:aws:lambda:us-west-2:123456789012:function:MyFunction:PROD. Partial ARN –
     * 123456789012:function:MyFunction. The
     *        length constraint applies only to the full ARN. If you specify only the function name, it's limited to 64
     * characters
     *        in length.
     * @param ?string $eventSourceArn The Amazon Resource Name (ARN) of the event source. Amazon Kinesis – The ARN of the
     *        data stream or a stream consumer. Amazon DynamoDB Streams – The ARN of the stream. Amazon Simple Queue
     * Service –
     *        The ARN of the queue. Amazon Managed Streaming for Apache Kafka – The ARN of the cluster or the ARN of the
     * VPC
     *        connection (for cross-account event source mappings). Amazon MQ – The ARN of the broker. Amazon DocumentDB
     * – The
     *        ARN of the DocumentDB change stream.
     * @param ?bool $enabled When true, the event source mapping is active. When false, Lambda pauses polling and
     *        invocation. Default: True
     * @param ?int $batchSize The maximum number of records in each batch that Lambda pulls from your stream or queue and
     *        sends to your function. Lambda passes all of the records in the batch to the function in a single call, up to
     * the
     *        payload limit for synchronous invocation (6 MB). Amazon Kinesis – Default 100. Max 10,000. Amazon DynamoDB
     * Streams
     *        – Default 100. Max 10,000. Amazon Simple Queue Service – Default 10. For standard queues the max is
     * 10,000. For
     *        FIFO queues, the max is 10,000 if the event source mapping uses provisioned mode. Otherwise, the max is 10.
     * Amazon
     *        Managed Streaming for Apache Kafka – Default 100. Max 10,000. Self-managed Apache Kafka – Default 100. Max
     *        10,000. Amazon MQ (ActiveMQ and RabbitMQ) – Default 100. Max 10,000. DocumentDB – Default 100. Max 10,000.
     * @param ?FilterCriteria $filterCriteria An object that defines the filter criteria that determine whether Lambda
     *        should process an event. For more information, see Lambda event filtering.
     * @param ?string $kMSKeyArn The ARN of the Key Management Service (KMS) customer managed key that Lambda uses to
     *        encrypt your function's filter criteria. By default, Lambda does not encrypt your filter criteria object.
     * Specify
     *        this property to encrypt data using your own customer managed key.
     * @param ?EventSourceMappingMetricsConfig $metricsConfig The metrics configuration for your event source. For more
     *        information, see Event source mapping metrics.
     * @param ?EventSourceMappingLoggingConfig $loggingConfig (Amazon MSK, and self-managed Apache Kafka only) The logging
     *        configuration for your event source. For more information, see Event source mapping logging.
     * @param ?ScalingConfig $scalingConfig (Amazon SQS only) The scaling configuration for the event source. For more
     *        information, see Configuring maximum concurrency for Amazon SQS event sources.
     * @param ?int $maximumBatchingWindowInSeconds The maximum amount of time, in seconds, that Lambda spends gathering
     *        records before invoking the function. You can configure MaximumBatchingWindowInSeconds to any value from 0
     * seconds to
     *        300 seconds in increments of seconds. For Kinesis, DynamoDB, and Amazon SQS event sources, the default
     * batching
     *        window is 0 seconds. For Amazon MSK, Self-managed Apache Kafka, Amazon MQ, and DocumentDB event sources, the
     * default
     *        batching window is 500 ms. Note that because you can only change MaximumBatchingWindowInSeconds in increments
     * of
     *        seconds, you cannot revert back to the 500 ms default batching window after you have changed it. To restore
     * the
     *        default batching window, you must create a new event source mapping. Related setting: For Kinesis, DynamoDB,
     * and
     *        Amazon SQS event sources, when you set BatchSize to a value greater than 10, you must set
     *        MaximumBatchingWindowInSeconds to at least 1. For Amazon SQS FIFO queues, you can set a batching window
     * greater than
     *        0 seconds only if the event source mapping uses provisioned mode. Not supported for Kafka event source
     * mappings when
     *        ConsumptionMode is Queue.
     * @param ?int $parallelizationFactor (Kinesis and DynamoDB Streams only) The number of batches to process from each
     *        shard concurrently.
     * @param ?EventSourcePosition $startingPosition The position in a stream from which to start reading. Required for
     *        Amazon Kinesis and Amazon DynamoDB Stream event sources. AT_TIMESTAMP is supported only for Amazon Kinesis
     * streams,
     *        Amazon DocumentDB, Amazon MSK, and self-managed Apache Kafka. Not supported for Kafka event source mappings
     * when
     *        ConsumptionMode is Queue.
     * @param ?float $startingPositionTimestamp With StartingPosition set to AT_TIMESTAMP, the time from which to start
     *        reading. StartingPositionTimestamp cannot be in the future. Not supported for Kafka event source mappings when
     *        ConsumptionMode is Queue.
     * @param ?DestinationConfig $destinationConfig (Kinesis, DynamoDB Streams, Amazon MSK, and self-managed Apache Kafka) A
     *        configuration object that specifies the destination of an event after Lambda processes it.
     * @param ?int $maximumRecordAgeInSeconds (Kinesis, DynamoDB Streams, Amazon MSK, and self-managed Apache Kafka) Discard
     *        records older than the specified age. The default value is infinite (-1).
     * @param ?bool $bisectBatchOnFunctionError (Kinesis, DynamoDB Streams, Amazon MSK, and self-managed Apache Kafka) If
     *        the function returns an error, split the batch in two and retry.
     * @param ?int $maximumRetryAttempts (Kinesis, DynamoDB Streams, Amazon MSK, and self-managed Apache Kafka) Discard
     *        records after the specified number of retries. The default value is infinite (-1). When set to infinite (-1),
     * failed
     *        records are retried until the record expires. For Kafka event source mappings with ConsumptionMode set to
     * Queue, the
     *        value -1 (infinite retries) is not supported and the default is 0 (no retries). Lambda releases failed records
     * back
     *        to the broker, which redelivers them up to the share group's group.share.delivery.count.limit.
     * @param array<string, string>|null $tags
     * @param ?int $tumblingWindowInSeconds (Kinesis and DynamoDB Streams only) The duration in seconds of a processing
     *        window for DynamoDB and Kinesis Streams event sources. A value of 0 seconds indicates no tumbling window.
     * @param list<string>|null $topics
     * @param list<string>|null $queues
     * @param list<\Aws\Services\Lambda\Shape\SourceAccessConfiguration>|null $sourceAccessConfigurations
     * @param ?SelfManagedEventSource $selfManagedEventSource The self-managed Apache Kafka cluster to receive records from.
     * @param list<\Aws\Services\Lambda\Shape\FunctionResponseType>|null $functionResponseTypes
     * @param ?AmazonManagedKafkaEventSourceConfig $amazonManagedKafkaEventSourceConfig Specific configuration settings for
     *        an Amazon Managed Streaming for Apache Kafka (Amazon MSK) event source.
     * @param ?SelfManagedKafkaEventSourceConfig $selfManagedKafkaEventSourceConfig Specific configuration settings for a
     *        self-managed Apache Kafka event source.
     * @param ?DocumentDBEventSourceConfig $documentDBEventSourceConfig Specific configuration settings for a DocumentDB
     *        event source.
     * @param ?ProvisionedPollerConfig $provisionedPollerConfig (Amazon SQS, Amazon MSK, and self-managed Apache Kafka only)
     *        The provisioned mode configuration for the event source. For more information, see provisioned mode.
     */
    public function __construct(
        public readonly ?string $functionName = null,
        public readonly ?string $eventSourceArn = null,
        public readonly ?bool $enabled = null,
        public readonly ?int $batchSize = null,
        public readonly ?FilterCriteria $filterCriteria = null,
        public readonly ?string $kMSKeyArn = null,
        public readonly ?EventSourceMappingMetricsConfig $metricsConfig = null,
        public readonly ?EventSourceMappingLoggingConfig $loggingConfig = null,
        public readonly ?ScalingConfig $scalingConfig = null,
        public readonly ?int $maximumBatchingWindowInSeconds = null,
        public readonly ?int $parallelizationFactor = null,
        EventSourcePosition|string|null $startingPosition = null,
        public readonly ?float $startingPositionTimestamp = null,
        public readonly ?DestinationConfig $destinationConfig = null,
        public readonly ?int $maximumRecordAgeInSeconds = null,
        public readonly ?bool $bisectBatchOnFunctionError = null,
        public readonly ?int $maximumRetryAttempts = null,
        public readonly ?array $tags = null,
        public readonly ?int $tumblingWindowInSeconds = null,
        public readonly ?array $topics = null,
        public readonly ?array $queues = null,
        public readonly ?array $sourceAccessConfigurations = null,
        public readonly ?SelfManagedEventSource $selfManagedEventSource = null,
        public readonly ?array $functionResponseTypes = null,
        public readonly ?AmazonManagedKafkaEventSourceConfig $amazonManagedKafkaEventSourceConfig = null,
        public readonly ?SelfManagedKafkaEventSourceConfig $selfManagedKafkaEventSourceConfig = null,
        public readonly ?DocumentDBEventSourceConfig $documentDBEventSourceConfig = null,
        public readonly ?ProvisionedPollerConfig $provisionedPollerConfig = null
    ) {
        $this->startingPosition = $startingPosition === null || $startingPosition instanceof EventSourcePosition ? $startingPosition : EventSourcePosition::fromValue($startingPosition);
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        if (isset(self::$SCHEMA)) {
            return self::$SCHEMA;
        }
        $s = Schemas::createEventSourceMappingRequest();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_FUNCTION_NAME = $m[0];
        self::$SCHEMA_EVENT_SOURCE_ARN = $m[1];
        self::$SCHEMA_ENABLED = $m[2];
        self::$SCHEMA_BATCH_SIZE = $m[3];
        self::$SCHEMA_FILTER_CRITERIA = $m[4];
        self::$SCHEMA_KMS_KEY_ARN = $m[5];
        self::$SCHEMA_METRICS_CONFIG = $m[6];
        self::$SCHEMA_LOGGING_CONFIG = $m[7];
        self::$SCHEMA_SCALING_CONFIG = $m[8];
        self::$SCHEMA_MAXIMUM_BATCHING_WINDOW_IN_SECONDS = $m[9];
        self::$SCHEMA_PARALLELIZATION_FACTOR = $m[10];
        self::$SCHEMA_STARTING_POSITION = $m[11];
        self::$SCHEMA_STARTING_POSITION_TIMESTAMP = $m[12];
        self::$SCHEMA_DESTINATION_CONFIG = $m[13];
        self::$SCHEMA_MAXIMUM_RECORD_AGE_IN_SECONDS = $m[14];
        self::$SCHEMA_BISECT_BATCH_ON_FUNCTION_ERROR = $m[15];
        self::$SCHEMA_MAXIMUM_RETRY_ATTEMPTS = $m[16];
        self::$SCHEMA_TAGS = $m[17];
        self::$SCHEMA_TUMBLING_WINDOW_IN_SECONDS = $m[18];
        self::$SCHEMA_TOPICS = $m[19];
        self::$SCHEMA_QUEUES = $m[20];
        self::$SCHEMA_SOURCE_ACCESS_CONFIGURATIONS = $m[21];
        self::$SCHEMA_SELF_MANAGED_EVENT_SOURCE = $m[22];
        self::$SCHEMA_FUNCTION_RESPONSE_TYPES = $m[23];
        self::$SCHEMA_AMAZON_MANAGED_KAFKA_EVENT_SOURCE_CONFIG = $m[24];
        self::$SCHEMA_SELF_MANAGED_KAFKA_EVENT_SOURCE_CONFIG = $m[25];
        self::$SCHEMA_DOCUMENT_DB_EVENT_SOURCE_CONFIG = $m[26];
        self::$SCHEMA_PROVISIONED_POLLER_CONFIG = $m[27];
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
        if (isset($this->functionName)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_NAME, $this->functionName, 0);
        }
        if (isset($this->eventSourceArn)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_SOURCE_ARN, $this->eventSourceArn, 1);
        }
        if (isset($this->enabled)) {
            $serializer->serializeBoolean(self::$SCHEMA_ENABLED, $this->enabled, 2);
        }
        if (isset($this->batchSize)) {
            $serializer->serializeInteger(self::$SCHEMA_BATCH_SIZE, $this->batchSize, 3);
        }
        if (isset($this->filterCriteria)) {
            $serializer->serializeStruct(self::$SCHEMA_FILTER_CRITERIA, $this->filterCriteria, 4);
        }
        if (isset($this->kMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kMSKeyArn, 5);
        }
        if (isset($this->metricsConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_METRICS_CONFIG, $this->metricsConfig, 6);
        }
        if (isset($this->loggingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_LOGGING_CONFIG, $this->loggingConfig, 7);
        }
        if (isset($this->scalingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_SCALING_CONFIG, $this->scalingConfig, 8);
        }
        if (isset($this->maximumBatchingWindowInSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_BATCHING_WINDOW_IN_SECONDS, $this->maximumBatchingWindowInSeconds, 9);
        }
        if (isset($this->parallelizationFactor)) {
            $serializer->serializeInteger(self::$SCHEMA_PARALLELIZATION_FACTOR, $this->parallelizationFactor, 10);
        }
        if (isset($this->startingPosition)) {
            $serializer->serializeString(self::$SCHEMA_STARTING_POSITION, $this->startingPosition->value, 11);
        }
        if (isset($this->startingPositionTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STARTING_POSITION_TIMESTAMP, $this->startingPositionTimestamp, 12);
        }
        if (isset($this->destinationConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_CONFIG, $this->destinationConfig, 13);
        }
        if (isset($this->maximumRecordAgeInSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_RECORD_AGE_IN_SECONDS, $this->maximumRecordAgeInSeconds, 14);
        }
        if (isset($this->bisectBatchOnFunctionError)) {
            $serializer->serializeBoolean(self::$SCHEMA_BISECT_BATCH_ON_FUNCTION_ERROR, $this->bisectBatchOnFunctionError, 15);
        }
        if (isset($this->maximumRetryAttempts)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_RETRY_ATTEMPTS, $this->maximumRetryAttempts, 16);
        }
        if (isset($this->tags)) {
            $serializer->serializeMap(self::$SCHEMA_TAGS, $this->tags, 17);
        }
        if (isset($this->tumblingWindowInSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_TUMBLING_WINDOW_IN_SECONDS, $this->tumblingWindowInSeconds, 18);
        }
        if (isset($this->topics)) {
            $serializer->serializeList(self::$SCHEMA_TOPICS, $this->topics, 19);
        }
        if (isset($this->queues)) {
            $serializer->serializeList(self::$SCHEMA_QUEUES, $this->queues, 20);
        }
        if (isset($this->sourceAccessConfigurations)) {
            $serializer->serializeList(self::$SCHEMA_SOURCE_ACCESS_CONFIGURATIONS, $this->sourceAccessConfigurations, 21);
        }
        if (isset($this->selfManagedEventSource)) {
            $serializer->serializeStruct(self::$SCHEMA_SELF_MANAGED_EVENT_SOURCE, $this->selfManagedEventSource, 22);
        }
        if (isset($this->functionResponseTypes)) {
            $serializer->serializeList(self::$SCHEMA_FUNCTION_RESPONSE_TYPES, $this->functionResponseTypes, 23);
        }
        if (isset($this->amazonManagedKafkaEventSourceConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_AMAZON_MANAGED_KAFKA_EVENT_SOURCE_CONFIG, $this->amazonManagedKafkaEventSourceConfig, 24);
        }
        if (isset($this->selfManagedKafkaEventSourceConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_SELF_MANAGED_KAFKA_EVENT_SOURCE_CONFIG, $this->selfManagedKafkaEventSourceConfig, 25);
        }
        if (isset($this->documentDBEventSourceConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DOCUMENT_DB_EVENT_SOURCE_CONFIG, $this->documentDBEventSourceConfig, 26);
        }
        if (isset($this->provisionedPollerConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_PROVISIONED_POLLER_CONFIG, $this->provisionedPollerConfig, 27);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->functionName,
            1 => $this->eventSourceArn,
            2 => $this->enabled,
            3 => $this->batchSize,
            4 => $this->filterCriteria,
            5 => $this->kMSKeyArn,
            6 => $this->metricsConfig,
            7 => $this->loggingConfig,
            8 => $this->scalingConfig,
            9 => $this->maximumBatchingWindowInSeconds,
            10 => $this->parallelizationFactor,
            11 => $this->startingPosition,
            12 => $this->startingPositionTimestamp,
            13 => $this->destinationConfig,
            14 => $this->maximumRecordAgeInSeconds,
            15 => $this->bisectBatchOnFunctionError,
            16 => $this->maximumRetryAttempts,
            17 => $this->tags,
            18 => $this->tumblingWindowInSeconds,
            19 => $this->topics,
            20 => $this->queues,
            21 => $this->sourceAccessConfigurations,
            22 => $this->selfManagedEventSource,
            23 => $this->functionResponseTypes,
            24 => $this->amazonManagedKafkaEventSourceConfig,
            25 => $this->selfManagedKafkaEventSourceConfig,
            26 => $this->documentDBEventSourceConfig,
            27 => $this->provisionedPollerConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->functionName,
            $this->eventSourceArn,
            $this->enabled,
            $this->batchSize,
            $this->filterCriteria,
            $this->kMSKeyArn,
            $this->metricsConfig,
            $this->loggingConfig,
            $this->scalingConfig,
            $this->maximumBatchingWindowInSeconds,
            $this->parallelizationFactor,
            $this->startingPosition,
            $this->startingPositionTimestamp,
            $this->destinationConfig,
            $this->maximumRecordAgeInSeconds,
            $this->bisectBatchOnFunctionError,
            $this->maximumRetryAttempts,
            $this->tags,
            $this->tumblingWindowInSeconds,
            $this->topics,
            $this->queues,
            $this->sourceAccessConfigurations,
            $this->selfManagedEventSource,
            $this->functionResponseTypes,
            $this->amazonManagedKafkaEventSourceConfig,
            $this->selfManagedKafkaEventSourceConfig,
            $this->documentDBEventSourceConfig,
            $this->provisionedPollerConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
