<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda\Output;

use Aws\Services\Lambda\Schemas;
use Aws\Services\Lambda\Shape\AmazonManagedKafkaEventSourceConfig;
use Aws\Services\Lambda\Shape\DestinationConfig;
use Aws\Services\Lambda\Shape\DocumentDBEventSourceConfig;
use Aws\Services\Lambda\Shape\EventSourceMappingLoggingConfig;
use Aws\Services\Lambda\Shape\EventSourceMappingMetricsConfig;
use Aws\Services\Lambda\Shape\EventSourcePosition;
use Aws\Services\Lambda\Shape\FilterCriteria;
use Aws\Services\Lambda\Shape\FilterCriteriaError;
use Aws\Services\Lambda\Shape\ProvisionedPollerConfig;
use Aws\Services\Lambda\Shape\ScalingConfig;
use Aws\Services\Lambda\Shape\SelfManagedEventSource;
use Aws\Services\Lambda\Shape\SelfManagedKafkaEventSourceConfig;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Serde\ShapeSerializerInterface;
use Smithy\Core\Shape\ArraySerializableTrait;
use Smithy\Core\Shape\FromMembersTrait;
use Smithy\Core\Shape\ReadonlyArrayAccessTrait;

/**
 * A mapping between an Amazon Web Services resource and a Lambda function. For details, see CreateEventSourceMapping.
 *
 * @implements \ArrayAccess<string, mixed>
 */
final class EventSourceMappingConfiguration implements SerializableStructInterface, \ArrayAccess
{
    use ReadonlyArrayAccessTrait;
    use ArraySerializableTrait;
    use FromMembersTrait;

    public const SHAPE_ID = 'com.amazonaws.lambda#EventSourceMappingConfiguration';

    private static Schema $SCHEMA;
    private static Schema $SCHEMA_UUID;
    private static Schema $SCHEMA_STARTING_POSITION;
    private static Schema $SCHEMA_STARTING_POSITION_TIMESTAMP;
    private static Schema $SCHEMA_BATCH_SIZE;
    private static Schema $SCHEMA_MAXIMUM_BATCHING_WINDOW_IN_SECONDS;
    private static Schema $SCHEMA_PARALLELIZATION_FACTOR;
    private static Schema $SCHEMA_EVENT_SOURCE_ARN;
    private static Schema $SCHEMA_FILTER_CRITERIA;
    private static Schema $SCHEMA_FILTER_CRITERIA_ERROR;
    private static Schema $SCHEMA_KMS_KEY_ARN;
    private static Schema $SCHEMA_METRICS_CONFIG;
    private static Schema $SCHEMA_LOGGING_CONFIG;
    private static Schema $SCHEMA_SCALING_CONFIG;
    private static Schema $SCHEMA_FUNCTION_ARN;
    private static Schema $SCHEMA_LAST_MODIFIED;
    private static Schema $SCHEMA_LAST_PROCESSING_RESULT;
    private static Schema $SCHEMA_STATE;
    private static Schema $SCHEMA_STATE_TRANSITION_REASON;
    private static Schema $SCHEMA_DESTINATION_CONFIG;
    private static Schema $SCHEMA_TOPICS;
    private static Schema $SCHEMA_QUEUES;
    private static Schema $SCHEMA_SOURCE_ACCESS_CONFIGURATIONS;
    private static Schema $SCHEMA_SELF_MANAGED_EVENT_SOURCE;
    private static Schema $SCHEMA_MAXIMUM_RECORD_AGE_IN_SECONDS;
    private static Schema $SCHEMA_BISECT_BATCH_ON_FUNCTION_ERROR;
    private static Schema $SCHEMA_MAXIMUM_RETRY_ATTEMPTS;
    private static Schema $SCHEMA_TUMBLING_WINDOW_IN_SECONDS;
    private static Schema $SCHEMA_FUNCTION_RESPONSE_TYPES;
    private static Schema $SCHEMA_AMAZON_MANAGED_KAFKA_EVENT_SOURCE_CONFIG;
    private static Schema $SCHEMA_SELF_MANAGED_KAFKA_EVENT_SOURCE_CONFIG;
    private static Schema $SCHEMA_DOCUMENT_DB_EVENT_SOURCE_CONFIG;
    private static Schema $SCHEMA_EVENT_SOURCE_MAPPING_ARN;
    private static Schema $SCHEMA_PROVISIONED_POLLER_CONFIG;

    public readonly ?EventSourcePosition $startingPosition;

    /**
     * @param ?string $uUID The identifier of the event source mapping.
     * @param ?EventSourcePosition $startingPosition The position in a stream from which to start reading. Required for
     *        Amazon Kinesis and Amazon DynamoDB Stream event sources. AT_TIMESTAMP is supported only for Amazon Kinesis
     * streams,
     *        Amazon DocumentDB, Amazon MSK, and self-managed Apache Kafka.
     * @param ?float $startingPositionTimestamp With StartingPosition set to AT_TIMESTAMP, the time from which to start
     *        reading. StartingPositionTimestamp cannot be in the future.
     * @param ?int $batchSize The maximum number of records in each batch that Lambda pulls from your stream or queue and
     *        sends to your function. Lambda passes all of the records in the batch to the function in a single call, up to
     * the
     *        payload limit for synchronous invocation (6 MB). Default value: Varies by service. For Amazon SQS, the default
     * is 10.
     *        For all other services, the default is 100. Related setting: When you set BatchSize to a value greater than
     * 10, you
     *        must set MaximumBatchingWindowInSeconds to at least 1.
     * @param ?int $maximumBatchingWindowInSeconds The maximum amount of time, in seconds, that Lambda spends gathering
     *        records before invoking the function. You can configure MaximumBatchingWindowInSeconds to any value from 0
     * seconds to
     *        300 seconds in increments of seconds. For streams and Amazon SQS event sources, the default batching window is
     * 0
     *        seconds. For Amazon MSK, Self-managed Apache Kafka, Amazon MQ, and DocumentDB event sources, the default
     * batching
     *        window is 500 ms. Note that because you can only change MaximumBatchingWindowInSeconds in increments of
     * seconds, you
     *        cannot revert back to the 500 ms default batching window after you have changed it. To restore the default
     * batching
     *        window, you must create a new event source mapping. Related setting: For streams and Amazon SQS event sources,
     * when
     *        you set BatchSize to a value greater than 10, you must set MaximumBatchingWindowInSeconds to at least 1. For
     * Amazon
     *        SQS FIFO queues, you can set a batching window greater than 0 seconds only if the event source mapping uses
     *        provisioned mode.
     * @param ?int $parallelizationFactor (Kinesis and DynamoDB Streams only) The number of batches to process concurrently
     *        from each shard. The default value is 1.
     * @param ?string $eventSourceArn The Amazon Resource Name (ARN) of the event source.
     * @param ?FilterCriteria $filterCriteria An object that defines the filter criteria that determine whether Lambda
     *        should process an event. For more information, see Lambda event filtering. If filter criteria is encrypted,
     * this
     *        field shows up as null in the response of ListEventSourceMapping API calls. You can view this field in
     * plaintext in
     *        the response of GetEventSourceMapping and DeleteEventSourceMapping calls if you have kms:Decrypt permissions
     * for the
     *        correct KMS key.
     * @param ?FilterCriteriaError $filterCriteriaError An object that contains details about an error related to filter
     *        criteria encryption.
     * @param ?string $kMSKeyArn The ARN of the Key Management Service (KMS) customer managed key that Lambda uses to
     *        encrypt your function's filter criteria.
     * @param ?EventSourceMappingMetricsConfig $metricsConfig The metrics configuration for your event source. For more
     *        information, see Event source mapping metrics.
     * @param ?EventSourceMappingLoggingConfig $loggingConfig (Amazon MSK, and self-managed Apache Kafka only) The logging
     *        configuration for your event source. For more information, see Event source mapping logging.
     * @param ?ScalingConfig $scalingConfig (Amazon SQS only) The scaling configuration for the event source. For more
     *        information, see Configuring maximum concurrency for Amazon SQS event sources.
     * @param ?string $functionArn The ARN of the Lambda function.
     * @param ?float $lastModified The date that the event source mapping was last updated or that its state changed.
     * @param ?string $lastProcessingResult The result of the event source mapping's last processing attempt.
     * @param ?string $state The state of the event source mapping. It can be one of the following: Creating, Enabling,
     *        Enabled, Disabling, Disabled, Updating, or Deleting.
     * @param ?string $stateTransitionReason Indicates whether a user or Lambda made the last change to the event source
     *        mapping.
     * @param ?DestinationConfig $destinationConfig (Kinesis, DynamoDB Streams, Amazon MSK, and self-managed Apache Kafka) A
     *        configuration object that specifies the destination of an event after Lambda processes it.
     * @param list<string>|null $topics
     * @param list<string>|null $queues
     * @param list<\Aws\Services\Lambda\Shape\SourceAccessConfiguration>|null $sourceAccessConfigurations
     * @param ?SelfManagedEventSource $selfManagedEventSource The self-managed Apache Kafka cluster for your event source.
     * @param ?int $maximumRecordAgeInSeconds (Kinesis, DynamoDB Streams, Amazon MSK, and self-managed Apache Kafka) Discard
     *        records older than the specified age. The default value is -1, which sets the maximum age to infinite. When
     * the value
     *        is set to infinite, Lambda never discards old records. The minimum valid value for maximum record age is 60s.
     *        Although values less than 60 and greater than -1 fall within the parameter's absolute range, they are not
     * allowed
     * @param ?bool $bisectBatchOnFunctionError (Kinesis, DynamoDB Streams, Amazon MSK, and self-managed Apache Kafka) If
     *        the function returns an error, split the batch in two and retry. The default value is false.
     * @param ?int $maximumRetryAttempts (Kinesis, DynamoDB Streams, Amazon MSK, and self-managed Apache Kafka) Discard
     *        records after the specified number of retries. The default value is -1, which sets the maximum number of
     * retries to
     *        infinite. When MaximumRetryAttempts is infinite, Lambda retries failed records until the record expires in the
     * event
     *        source.
     * @param ?int $tumblingWindowInSeconds (Kinesis and DynamoDB Streams only) The duration in seconds of a processing
     *        window for DynamoDB and Kinesis Streams event sources. A value of 0 seconds indicates no tumbling window.
     * @param list<\Aws\Services\Lambda\Shape\FunctionResponseType>|null $functionResponseTypes
     * @param ?AmazonManagedKafkaEventSourceConfig $amazonManagedKafkaEventSourceConfig Specific configuration settings for
     *        an Amazon Managed Streaming for Apache Kafka (Amazon MSK) event source.
     * @param ?SelfManagedKafkaEventSourceConfig $selfManagedKafkaEventSourceConfig Specific configuration settings for a
     *        self-managed Apache Kafka event source.
     * @param ?DocumentDBEventSourceConfig $documentDBEventSourceConfig Specific configuration settings for a DocumentDB
     *        event source.
     * @param ?string $eventSourceMappingArn The Amazon Resource Name (ARN) of the event source mapping.
     * @param ?ProvisionedPollerConfig $provisionedPollerConfig (Amazon SQS, Amazon MSK, and self-managed Apache Kafka only)
     *        The provisioned mode configuration for the event source. For more information, see provisioned mode.
     */
    public function __construct(
        public readonly ?string $uUID = null,
        EventSourcePosition|string|null $startingPosition = null,
        public readonly ?float $startingPositionTimestamp = null,
        public readonly ?int $batchSize = null,
        public readonly ?int $maximumBatchingWindowInSeconds = null,
        public readonly ?int $parallelizationFactor = null,
        public readonly ?string $eventSourceArn = null,
        public readonly ?FilterCriteria $filterCriteria = null,
        public readonly ?FilterCriteriaError $filterCriteriaError = null,
        public readonly ?string $kMSKeyArn = null,
        public readonly ?EventSourceMappingMetricsConfig $metricsConfig = null,
        public readonly ?EventSourceMappingLoggingConfig $loggingConfig = null,
        public readonly ?ScalingConfig $scalingConfig = null,
        public readonly ?string $functionArn = null,
        public readonly ?float $lastModified = null,
        public readonly ?string $lastProcessingResult = null,
        public readonly ?string $state = null,
        public readonly ?string $stateTransitionReason = null,
        public readonly ?DestinationConfig $destinationConfig = null,
        public readonly ?array $topics = null,
        public readonly ?array $queues = null,
        public readonly ?array $sourceAccessConfigurations = null,
        public readonly ?SelfManagedEventSource $selfManagedEventSource = null,
        public readonly ?int $maximumRecordAgeInSeconds = null,
        public readonly ?bool $bisectBatchOnFunctionError = null,
        public readonly ?int $maximumRetryAttempts = null,
        public readonly ?int $tumblingWindowInSeconds = null,
        public readonly ?array $functionResponseTypes = null,
        public readonly ?AmazonManagedKafkaEventSourceConfig $amazonManagedKafkaEventSourceConfig = null,
        public readonly ?SelfManagedKafkaEventSourceConfig $selfManagedKafkaEventSourceConfig = null,
        public readonly ?DocumentDBEventSourceConfig $documentDBEventSourceConfig = null,
        public readonly ?string $eventSourceMappingArn = null,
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
        $s = Schemas::eventSourceMappingConfiguration();
        $m = $s->getMembersByIndex();
        self::$SCHEMA_UUID = $m[0];
        self::$SCHEMA_STARTING_POSITION = $m[1];
        self::$SCHEMA_STARTING_POSITION_TIMESTAMP = $m[2];
        self::$SCHEMA_BATCH_SIZE = $m[3];
        self::$SCHEMA_MAXIMUM_BATCHING_WINDOW_IN_SECONDS = $m[4];
        self::$SCHEMA_PARALLELIZATION_FACTOR = $m[5];
        self::$SCHEMA_EVENT_SOURCE_ARN = $m[6];
        self::$SCHEMA_FILTER_CRITERIA = $m[7];
        self::$SCHEMA_FILTER_CRITERIA_ERROR = $m[8];
        self::$SCHEMA_KMS_KEY_ARN = $m[9];
        self::$SCHEMA_METRICS_CONFIG = $m[10];
        self::$SCHEMA_LOGGING_CONFIG = $m[11];
        self::$SCHEMA_SCALING_CONFIG = $m[12];
        self::$SCHEMA_FUNCTION_ARN = $m[13];
        self::$SCHEMA_LAST_MODIFIED = $m[14];
        self::$SCHEMA_LAST_PROCESSING_RESULT = $m[15];
        self::$SCHEMA_STATE = $m[16];
        self::$SCHEMA_STATE_TRANSITION_REASON = $m[17];
        self::$SCHEMA_DESTINATION_CONFIG = $m[18];
        self::$SCHEMA_TOPICS = $m[19];
        self::$SCHEMA_QUEUES = $m[20];
        self::$SCHEMA_SOURCE_ACCESS_CONFIGURATIONS = $m[21];
        self::$SCHEMA_SELF_MANAGED_EVENT_SOURCE = $m[22];
        self::$SCHEMA_MAXIMUM_RECORD_AGE_IN_SECONDS = $m[23];
        self::$SCHEMA_BISECT_BATCH_ON_FUNCTION_ERROR = $m[24];
        self::$SCHEMA_MAXIMUM_RETRY_ATTEMPTS = $m[25];
        self::$SCHEMA_TUMBLING_WINDOW_IN_SECONDS = $m[26];
        self::$SCHEMA_FUNCTION_RESPONSE_TYPES = $m[27];
        self::$SCHEMA_AMAZON_MANAGED_KAFKA_EVENT_SOURCE_CONFIG = $m[28];
        self::$SCHEMA_SELF_MANAGED_KAFKA_EVENT_SOURCE_CONFIG = $m[29];
        self::$SCHEMA_DOCUMENT_DB_EVENT_SOURCE_CONFIG = $m[30];
        self::$SCHEMA_EVENT_SOURCE_MAPPING_ARN = $m[31];
        self::$SCHEMA_PROVISIONED_POLLER_CONFIG = $m[32];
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
        if (isset($this->uUID)) {
            $serializer->serializeString(self::$SCHEMA_UUID, $this->uUID, 0);
        }
        if (isset($this->startingPosition)) {
            $serializer->serializeString(self::$SCHEMA_STARTING_POSITION, $this->startingPosition->value, 1);
        }
        if (isset($this->startingPositionTimestamp)) {
            $serializer->serializeTimestamp(self::$SCHEMA_STARTING_POSITION_TIMESTAMP, $this->startingPositionTimestamp, 2);
        }
        if (isset($this->batchSize)) {
            $serializer->serializeInteger(self::$SCHEMA_BATCH_SIZE, $this->batchSize, 3);
        }
        if (isset($this->maximumBatchingWindowInSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_BATCHING_WINDOW_IN_SECONDS, $this->maximumBatchingWindowInSeconds, 4);
        }
        if (isset($this->parallelizationFactor)) {
            $serializer->serializeInteger(self::$SCHEMA_PARALLELIZATION_FACTOR, $this->parallelizationFactor, 5);
        }
        if (isset($this->eventSourceArn)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_SOURCE_ARN, $this->eventSourceArn, 6);
        }
        if (isset($this->filterCriteria)) {
            $serializer->serializeStruct(self::$SCHEMA_FILTER_CRITERIA, $this->filterCriteria, 7);
        }
        if (isset($this->filterCriteriaError)) {
            $serializer->serializeStruct(self::$SCHEMA_FILTER_CRITERIA_ERROR, $this->filterCriteriaError, 8);
        }
        if (isset($this->kMSKeyArn)) {
            $serializer->serializeString(self::$SCHEMA_KMS_KEY_ARN, $this->kMSKeyArn, 9);
        }
        if (isset($this->metricsConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_METRICS_CONFIG, $this->metricsConfig, 10);
        }
        if (isset($this->loggingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_LOGGING_CONFIG, $this->loggingConfig, 11);
        }
        if (isset($this->scalingConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_SCALING_CONFIG, $this->scalingConfig, 12);
        }
        if (isset($this->functionArn)) {
            $serializer->serializeString(self::$SCHEMA_FUNCTION_ARN, $this->functionArn, 13);
        }
        if (isset($this->lastModified)) {
            $serializer->serializeTimestamp(self::$SCHEMA_LAST_MODIFIED, $this->lastModified, 14);
        }
        if (isset($this->lastProcessingResult)) {
            $serializer->serializeString(self::$SCHEMA_LAST_PROCESSING_RESULT, $this->lastProcessingResult, 15);
        }
        if (isset($this->state)) {
            $serializer->serializeString(self::$SCHEMA_STATE, $this->state, 16);
        }
        if (isset($this->stateTransitionReason)) {
            $serializer->serializeString(self::$SCHEMA_STATE_TRANSITION_REASON, $this->stateTransitionReason, 17);
        }
        if (isset($this->destinationConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DESTINATION_CONFIG, $this->destinationConfig, 18);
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
        if (isset($this->maximumRecordAgeInSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_RECORD_AGE_IN_SECONDS, $this->maximumRecordAgeInSeconds, 23);
        }
        if (isset($this->bisectBatchOnFunctionError)) {
            $serializer->serializeBoolean(self::$SCHEMA_BISECT_BATCH_ON_FUNCTION_ERROR, $this->bisectBatchOnFunctionError, 24);
        }
        if (isset($this->maximumRetryAttempts)) {
            $serializer->serializeInteger(self::$SCHEMA_MAXIMUM_RETRY_ATTEMPTS, $this->maximumRetryAttempts, 25);
        }
        if (isset($this->tumblingWindowInSeconds)) {
            $serializer->serializeInteger(self::$SCHEMA_TUMBLING_WINDOW_IN_SECONDS, $this->tumblingWindowInSeconds, 26);
        }
        if (isset($this->functionResponseTypes)) {
            $serializer->serializeList(self::$SCHEMA_FUNCTION_RESPONSE_TYPES, $this->functionResponseTypes, 27);
        }
        if (isset($this->amazonManagedKafkaEventSourceConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_AMAZON_MANAGED_KAFKA_EVENT_SOURCE_CONFIG, $this->amazonManagedKafkaEventSourceConfig, 28);
        }
        if (isset($this->selfManagedKafkaEventSourceConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_SELF_MANAGED_KAFKA_EVENT_SOURCE_CONFIG, $this->selfManagedKafkaEventSourceConfig, 29);
        }
        if (isset($this->documentDBEventSourceConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_DOCUMENT_DB_EVENT_SOURCE_CONFIG, $this->documentDBEventSourceConfig, 30);
        }
        if (isset($this->eventSourceMappingArn)) {
            $serializer->serializeString(self::$SCHEMA_EVENT_SOURCE_MAPPING_ARN, $this->eventSourceMappingArn, 31);
        }
        if (isset($this->provisionedPollerConfig)) {
            $serializer->serializeStruct(self::$SCHEMA_PROVISIONED_POLLER_CONFIG, $this->provisionedPollerConfig, 32);
        }
    }

    /**
     * Get a modeled member value.
     */
    public function getMemberValue(Schema $member): mixed
    {
        return match ($member->memberIndex) {
            0 => $this->uUID,
            1 => $this->startingPosition,
            2 => $this->startingPositionTimestamp,
            3 => $this->batchSize,
            4 => $this->maximumBatchingWindowInSeconds,
            5 => $this->parallelizationFactor,
            6 => $this->eventSourceArn,
            7 => $this->filterCriteria,
            8 => $this->filterCriteriaError,
            9 => $this->kMSKeyArn,
            10 => $this->metricsConfig,
            11 => $this->loggingConfig,
            12 => $this->scalingConfig,
            13 => $this->functionArn,
            14 => $this->lastModified,
            15 => $this->lastProcessingResult,
            16 => $this->state,
            17 => $this->stateTransitionReason,
            18 => $this->destinationConfig,
            19 => $this->topics,
            20 => $this->queues,
            21 => $this->sourceAccessConfigurations,
            22 => $this->selfManagedEventSource,
            23 => $this->maximumRecordAgeInSeconds,
            24 => $this->bisectBatchOnFunctionError,
            25 => $this->maximumRetryAttempts,
            26 => $this->tumblingWindowInSeconds,
            27 => $this->functionResponseTypes,
            28 => $this->amazonManagedKafkaEventSourceConfig,
            29 => $this->selfManagedKafkaEventSourceConfig,
            30 => $this->documentDBEventSourceConfig,
            31 => $this->eventSourceMappingArn,
            32 => $this->provisionedPollerConfig,
            default => null,
        };
    }

    /**
     * Return a copy with one member replaced.
     */
    public function withMemberValue(Schema $member, mixed $value): static
    {
        $members = [
            $this->uUID,
            $this->startingPosition,
            $this->startingPositionTimestamp,
            $this->batchSize,
            $this->maximumBatchingWindowInSeconds,
            $this->parallelizationFactor,
            $this->eventSourceArn,
            $this->filterCriteria,
            $this->filterCriteriaError,
            $this->kMSKeyArn,
            $this->metricsConfig,
            $this->loggingConfig,
            $this->scalingConfig,
            $this->functionArn,
            $this->lastModified,
            $this->lastProcessingResult,
            $this->state,
            $this->stateTransitionReason,
            $this->destinationConfig,
            $this->topics,
            $this->queues,
            $this->sourceAccessConfigurations,
            $this->selfManagedEventSource,
            $this->maximumRecordAgeInSeconds,
            $this->bisectBatchOnFunctionError,
            $this->maximumRetryAttempts,
            $this->tumblingWindowInSeconds,
            $this->functionResponseTypes,
            $this->amazonManagedKafkaEventSourceConfig,
            $this->selfManagedKafkaEventSourceConfig,
            $this->documentDBEventSourceConfig,
            $this->eventSourceMappingArn,
            $this->provisionedPollerConfig
        ];
        $members[$member->memberIndex] = $value;

        return new self(...$members);
    }

}
