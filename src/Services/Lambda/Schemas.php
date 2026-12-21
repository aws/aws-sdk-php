<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda;

use Aws\Services\Lambda\Exception\AliasLimitExceededException;
use Aws\Services\Lambda\Exception\CallbackTimeoutException;
use Aws\Services\Lambda\Exception\CapacityProviderLimitExceededException;
use Aws\Services\Lambda\Exception\CodeArtifactUserDeletedException;
use Aws\Services\Lambda\Exception\CodeArtifactUserFailedException;
use Aws\Services\Lambda\Exception\CodeArtifactUserPendingException;
use Aws\Services\Lambda\Exception\CodeSigningConfigNotFoundException;
use Aws\Services\Lambda\Exception\CodeStorageExceededException;
use Aws\Services\Lambda\Exception\CodeVerificationFailedException;
use Aws\Services\Lambda\Exception\DurableExecutionAlreadyStartedException;
use Aws\Services\Lambda\Exception\EC2AccessDeniedException;
use Aws\Services\Lambda\Exception\EC2ThrottledException;
use Aws\Services\Lambda\Exception\EC2UnexpectedException;
use Aws\Services\Lambda\Exception\EFSIOException;
use Aws\Services\Lambda\Exception\EFSMountConnectivityException;
use Aws\Services\Lambda\Exception\EFSMountFailureException;
use Aws\Services\Lambda\Exception\EFSMountTimeoutException;
use Aws\Services\Lambda\Exception\ENILimitReachedException;
use Aws\Services\Lambda\Exception\ENINotReadyException;
use Aws\Services\Lambda\Exception\FunctionVersionsPerCapacityProviderLimitExceededException;
use Aws\Services\Lambda\Exception\InvalidCodeSignatureException;
use Aws\Services\Lambda\Exception\InvalidParameterValueException;
use Aws\Services\Lambda\Exception\InvalidRequestContentException;
use Aws\Services\Lambda\Exception\InvalidRuntimeException;
use Aws\Services\Lambda\Exception\InvalidSecurityGroupIDException;
use Aws\Services\Lambda\Exception\InvalidSubnetIDException;
use Aws\Services\Lambda\Exception\InvalidZipFileException;
use Aws\Services\Lambda\Exception\KMSAccessDeniedException;
use Aws\Services\Lambda\Exception\KMSDisabledException;
use Aws\Services\Lambda\Exception\KMSInvalidStateException;
use Aws\Services\Lambda\Exception\KMSNotFoundException;
use Aws\Services\Lambda\Exception\ModeNotSupportedException;
use Aws\Services\Lambda\Exception\NoPublishedVersionException;
use Aws\Services\Lambda\Exception\PolicyLengthExceededException;
use Aws\Services\Lambda\Exception\PreconditionFailedException;
use Aws\Services\Lambda\Exception\ProvisionedConcurrencyConfigNotFoundException;
use Aws\Services\Lambda\Exception\PublicPolicyException;
use Aws\Services\Lambda\Exception\RecursiveInvocationException;
use Aws\Services\Lambda\Exception\RequestTooLargeException;
use Aws\Services\Lambda\Exception\ResourceConflictException;
use Aws\Services\Lambda\Exception\ResourceInUseException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Exception\ResourceNotReadyException;
use Aws\Services\Lambda\Exception\RuntimeAliasDeletedException;
use Aws\Services\Lambda\Exception\RuntimeVersionDeletedException;
use Aws\Services\Lambda\Exception\S3FilesMountConnectivityException;
use Aws\Services\Lambda\Exception\S3FilesMountFailureException;
use Aws\Services\Lambda\Exception\S3FilesMountTimeoutException;
use Aws\Services\Lambda\Exception\SerializedRequestEntityTooLargeException;
use Aws\Services\Lambda\Exception\ServiceException;
use Aws\Services\Lambda\Exception\ServiceQuotaExceededException;
use Aws\Services\Lambda\Exception\SnapStartException;
use Aws\Services\Lambda\Exception\SnapStartNotReadyException;
use Aws\Services\Lambda\Exception\SnapStartRegenerationFailureException;
use Aws\Services\Lambda\Exception\SnapStartTimeoutException;
use Aws\Services\Lambda\Exception\SubnetIPAddressLimitReachedException;
use Aws\Services\Lambda\Exception\TooManyRequestsException;
use Aws\Services\Lambda\Exception\UnsupportedMediaTypeException;
use Aws\Services\Lambda\Input\AddLayerVersionPermissionRequest;
use Aws\Services\Lambda\Input\AddPermissionRequest;
use Aws\Services\Lambda\Input\CancelDurableExecutionJobRequest;
use Aws\Services\Lambda\Input\CheckpointDurableExecutionRequest;
use Aws\Services\Lambda\Input\CreateAliasRequest;
use Aws\Services\Lambda\Input\CreateCapacityProviderRequest;
use Aws\Services\Lambda\Input\CreateCodeSigningConfigRequest;
use Aws\Services\Lambda\Input\CreateEventSourceMappingRequest;
use Aws\Services\Lambda\Input\CreateFunctionRequest;
use Aws\Services\Lambda\Input\CreateFunctionUrlConfigRequest;
use Aws\Services\Lambda\Input\CreateLayerRequest;
use Aws\Services\Lambda\Input\DeleteAliasRequest;
use Aws\Services\Lambda\Input\DeleteCapacityProviderRequest;
use Aws\Services\Lambda\Input\DeleteCodeSigningConfigRequest;
use Aws\Services\Lambda\Input\DeleteDurableExecutionRequest;
use Aws\Services\Lambda\Input\DeleteEventSourceMappingRequest;
use Aws\Services\Lambda\Input\DeleteFunctionCodeSigningConfigRequest;
use Aws\Services\Lambda\Input\DeleteFunctionConcurrencyRequest;
use Aws\Services\Lambda\Input\DeleteFunctionEventInvokeConfigRequest;
use Aws\Services\Lambda\Input\DeleteFunctionRequest;
use Aws\Services\Lambda\Input\DeleteFunctionUrlConfigRequest;
use Aws\Services\Lambda\Input\DeleteLayerRequest;
use Aws\Services\Lambda\Input\DeleteLayerVersionRequest;
use Aws\Services\Lambda\Input\DeleteProvisionedConcurrencyConfigRequest;
use Aws\Services\Lambda\Input\DeleteResourcePolicyRequest;
use Aws\Services\Lambda\Input\GetAccountSettingsRequest;
use Aws\Services\Lambda\Input\GetAliasRequest;
use Aws\Services\Lambda\Input\GetCapacityProviderRequest;
use Aws\Services\Lambda\Input\GetCodeSigningConfigRequest;
use Aws\Services\Lambda\Input\GetDurableExecutionHistoryRequest;
use Aws\Services\Lambda\Input\GetDurableExecutionJobRequest;
use Aws\Services\Lambda\Input\GetDurableExecutionRequest;
use Aws\Services\Lambda\Input\GetDurableExecutionStateRequest;
use Aws\Services\Lambda\Input\GetEventSourceMappingRequest;
use Aws\Services\Lambda\Input\GetFunctionCodeSigningConfigRequest;
use Aws\Services\Lambda\Input\GetFunctionConcurrencyRequest;
use Aws\Services\Lambda\Input\GetFunctionConfigurationRequest;
use Aws\Services\Lambda\Input\GetFunctionEventInvokeConfigRequest;
use Aws\Services\Lambda\Input\GetFunctionRecursionConfigRequest;
use Aws\Services\Lambda\Input\GetFunctionRequest;
use Aws\Services\Lambda\Input\GetFunctionScalingConfigRequest;
use Aws\Services\Lambda\Input\GetFunctionUrlConfigRequest;
use Aws\Services\Lambda\Input\GetLayerRequest;
use Aws\Services\Lambda\Input\GetLayerVersionByArnRequest;
use Aws\Services\Lambda\Input\GetLayerVersionPolicyRequest;
use Aws\Services\Lambda\Input\GetLayerVersionRequest;
use Aws\Services\Lambda\Input\GetPolicyRequest;
use Aws\Services\Lambda\Input\GetProvisionedConcurrencyConfigRequest;
use Aws\Services\Lambda\Input\GetResourcePolicyRequest;
use Aws\Services\Lambda\Input\GetRuntimeManagementConfigRequest;
use Aws\Services\Lambda\Input\InvocationRequest;
use Aws\Services\Lambda\Input\InvokeAsyncRequest;
use Aws\Services\Lambda\Input\InvokeWithResponseStreamRequest;
use Aws\Services\Lambda\Input\ListAliasesRequest;
use Aws\Services\Lambda\Input\ListCapacityProvidersRequest;
use Aws\Services\Lambda\Input\ListCodeSigningConfigsRequest;
use Aws\Services\Lambda\Input\ListDurableExecutionJobsRequest;
use Aws\Services\Lambda\Input\ListDurableExecutionsByFunctionRequest;
use Aws\Services\Lambda\Input\ListEventSourceMappingsRequest;
use Aws\Services\Lambda\Input\ListFunctionEventInvokeConfigsRequest;
use Aws\Services\Lambda\Input\ListFunctionUrlConfigsRequest;
use Aws\Services\Lambda\Input\ListFunctionVersionsByCapacityProviderRequest;
use Aws\Services\Lambda\Input\ListFunctionsByCodeSigningConfigRequest;
use Aws\Services\Lambda\Input\ListFunctionsRequest;
use Aws\Services\Lambda\Input\ListLayerVersionsRequest;
use Aws\Services\Lambda\Input\ListLayersRequest;
use Aws\Services\Lambda\Input\ListProvisionedConcurrencyConfigsRequest;
use Aws\Services\Lambda\Input\ListTagsRequest;
use Aws\Services\Lambda\Input\ListVersionsByFunctionRequest;
use Aws\Services\Lambda\Input\PauseDurableExecutionRequest;
use Aws\Services\Lambda\Input\PublishLayerVersionRequest;
use Aws\Services\Lambda\Input\PublishVersionRequest;
use Aws\Services\Lambda\Input\PutFunctionCodeSigningConfigRequest;
use Aws\Services\Lambda\Input\PutFunctionConcurrencyRequest;
use Aws\Services\Lambda\Input\PutFunctionEventInvokeConfigRequest;
use Aws\Services\Lambda\Input\PutFunctionRecursionConfigRequest;
use Aws\Services\Lambda\Input\PutFunctionScalingConfigRequest;
use Aws\Services\Lambda\Input\PutProvisionedConcurrencyConfigRequest;
use Aws\Services\Lambda\Input\PutResourcePolicyRequest;
use Aws\Services\Lambda\Input\PutRuntimeManagementConfigRequest;
use Aws\Services\Lambda\Input\RemoveLayerVersionPermissionRequest;
use Aws\Services\Lambda\Input\RemovePermissionRequest;
use Aws\Services\Lambda\Input\ResumeDurableExecutionRequest;
use Aws\Services\Lambda\Input\SendDurableExecutionCallbackFailureRequest;
use Aws\Services\Lambda\Input\SendDurableExecutionCallbackHeartbeatRequest;
use Aws\Services\Lambda\Input\SendDurableExecutionCallbackSuccessRequest;
use Aws\Services\Lambda\Input\StopDurableExecutionRequest;
use Aws\Services\Lambda\Input\StopDurableExecutionsByFunctionRequest;
use Aws\Services\Lambda\Input\TagResourceRequest;
use Aws\Services\Lambda\Input\UntagResourceRequest;
use Aws\Services\Lambda\Input\UpdateAliasRequest;
use Aws\Services\Lambda\Input\UpdateCapacityProviderRequest;
use Aws\Services\Lambda\Input\UpdateCodeSigningConfigRequest;
use Aws\Services\Lambda\Input\UpdateEventSourceMappingRequest;
use Aws\Services\Lambda\Input\UpdateFunctionCodeRequest;
use Aws\Services\Lambda\Input\UpdateFunctionConfigurationRequest;
use Aws\Services\Lambda\Input\UpdateFunctionEventInvokeConfigRequest;
use Aws\Services\Lambda\Input\UpdateFunctionUrlConfigRequest;
use Aws\Services\Lambda\Input\UpdateLayerRequest;
use Aws\Services\Lambda\Output\AddLayerVersionPermissionResponse;
use Aws\Services\Lambda\Output\AddPermissionResponse;
use Aws\Services\Lambda\Output\AliasConfiguration;
use Aws\Services\Lambda\Output\CancelDurableExecutionJobResponse;
use Aws\Services\Lambda\Output\CheckpointDurableExecutionResponse;
use Aws\Services\Lambda\Output\Concurrency;
use Aws\Services\Lambda\Output\CreateCapacityProviderResponse;
use Aws\Services\Lambda\Output\CreateCodeSigningConfigResponse;
use Aws\Services\Lambda\Output\CreateFunctionUrlConfigResponse;
use Aws\Services\Lambda\Output\CreateLayerResponse;
use Aws\Services\Lambda\Output\DeleteCapacityProviderResponse;
use Aws\Services\Lambda\Output\DeleteCodeSigningConfigResponse;
use Aws\Services\Lambda\Output\DeleteDurableExecutionResponse;
use Aws\Services\Lambda\Output\DeleteFunctionResponse;
use Aws\Services\Lambda\Output\DeleteLayerResponse;
use Aws\Services\Lambda\Output\EventSourceMappingConfiguration;
use Aws\Services\Lambda\Output\FunctionConfiguration;
use Aws\Services\Lambda\Output\FunctionEventInvokeConfig;
use Aws\Services\Lambda\Output\GetAccountSettingsResponse;
use Aws\Services\Lambda\Output\GetCapacityProviderResponse;
use Aws\Services\Lambda\Output\GetCodeSigningConfigResponse;
use Aws\Services\Lambda\Output\GetDurableExecutionHistoryResponse;
use Aws\Services\Lambda\Output\GetDurableExecutionJobResponse;
use Aws\Services\Lambda\Output\GetDurableExecutionResponse;
use Aws\Services\Lambda\Output\GetDurableExecutionStateResponse;
use Aws\Services\Lambda\Output\GetFunctionCodeSigningConfigResponse;
use Aws\Services\Lambda\Output\GetFunctionConcurrencyResponse;
use Aws\Services\Lambda\Output\GetFunctionRecursionConfigResponse;
use Aws\Services\Lambda\Output\GetFunctionResponse;
use Aws\Services\Lambda\Output\GetFunctionScalingConfigResponse;
use Aws\Services\Lambda\Output\GetFunctionUrlConfigResponse;
use Aws\Services\Lambda\Output\GetLayerResponse;
use Aws\Services\Lambda\Output\GetLayerVersionPolicyResponse;
use Aws\Services\Lambda\Output\GetLayerVersionResponse;
use Aws\Services\Lambda\Output\GetPolicyResponse;
use Aws\Services\Lambda\Output\GetProvisionedConcurrencyConfigResponse;
use Aws\Services\Lambda\Output\GetResourcePolicyResponse;
use Aws\Services\Lambda\Output\GetRuntimeManagementConfigResponse;
use Aws\Services\Lambda\Output\InvocationResponse;
use Aws\Services\Lambda\Output\InvokeAsyncResponse;
use Aws\Services\Lambda\Output\InvokeWithResponseStreamResponse;
use Aws\Services\Lambda\Output\ListAliasesResponse;
use Aws\Services\Lambda\Output\ListCapacityProvidersResponse;
use Aws\Services\Lambda\Output\ListCodeSigningConfigsResponse;
use Aws\Services\Lambda\Output\ListDurableExecutionJobsResponse;
use Aws\Services\Lambda\Output\ListDurableExecutionsByFunctionResponse;
use Aws\Services\Lambda\Output\ListEventSourceMappingsResponse;
use Aws\Services\Lambda\Output\ListFunctionEventInvokeConfigsResponse;
use Aws\Services\Lambda\Output\ListFunctionUrlConfigsResponse;
use Aws\Services\Lambda\Output\ListFunctionVersionsByCapacityProviderResponse;
use Aws\Services\Lambda\Output\ListFunctionsByCodeSigningConfigResponse;
use Aws\Services\Lambda\Output\ListFunctionsResponse;
use Aws\Services\Lambda\Output\ListLayerVersionsResponse;
use Aws\Services\Lambda\Output\ListLayersResponse;
use Aws\Services\Lambda\Output\ListProvisionedConcurrencyConfigsResponse;
use Aws\Services\Lambda\Output\ListTagsResponse;
use Aws\Services\Lambda\Output\ListVersionsByFunctionResponse;
use Aws\Services\Lambda\Output\PauseDurableExecutionResponse;
use Aws\Services\Lambda\Output\PublishLayerVersionResponse;
use Aws\Services\Lambda\Output\PutFunctionCodeSigningConfigResponse;
use Aws\Services\Lambda\Output\PutFunctionRecursionConfigResponse;
use Aws\Services\Lambda\Output\PutFunctionScalingConfigResponse;
use Aws\Services\Lambda\Output\PutProvisionedConcurrencyConfigResponse;
use Aws\Services\Lambda\Output\PutResourcePolicyResponse;
use Aws\Services\Lambda\Output\PutRuntimeManagementConfigResponse;
use Aws\Services\Lambda\Output\ResumeDurableExecutionResponse;
use Aws\Services\Lambda\Output\SendDurableExecutionCallbackFailureResponse;
use Aws\Services\Lambda\Output\SendDurableExecutionCallbackHeartbeatResponse;
use Aws\Services\Lambda\Output\SendDurableExecutionCallbackSuccessResponse;
use Aws\Services\Lambda\Output\StopDurableExecutionResponse;
use Aws\Services\Lambda\Output\StopDurableExecutionsByFunctionResponse;
use Aws\Services\Lambda\Output\UpdateCapacityProviderResponse;
use Aws\Services\Lambda\Output\UpdateCodeSigningConfigResponse;
use Aws\Services\Lambda\Output\UpdateFunctionUrlConfigResponse;
use Aws\Services\Lambda\Output\UpdateLayerResponse;
use Aws\Services\Lambda\Shape\AcceleratorConfig;
use Aws\Services\Lambda\Shape\AcceleratorMemoryGB;
use Aws\Services\Lambda\Shape\AccountLimit;
use Aws\Services\Lambda\Shape\AccountUsage;
use Aws\Services\Lambda\Shape\AliasRoutingConfiguration;
use Aws\Services\Lambda\Shape\AllowedPublishers;
use Aws\Services\Lambda\Shape\AmazonManagedKafkaEventSourceConfig;
use Aws\Services\Lambda\Shape\ApplicationLogLevel;
use Aws\Services\Lambda\Shape\Architecture;
use Aws\Services\Lambda\Shape\CallbackDetails;
use Aws\Services\Lambda\Shape\CallbackFailedDetails;
use Aws\Services\Lambda\Shape\CallbackOptions;
use Aws\Services\Lambda\Shape\CallbackStartedDetails;
use Aws\Services\Lambda\Shape\CallbackSucceededDetails;
use Aws\Services\Lambda\Shape\CallbackTimedOutDetails;
use Aws\Services\Lambda\Shape\CapacityProvider;
use Aws\Services\Lambda\Shape\CapacityProviderConfig;
use Aws\Services\Lambda\Shape\CapacityProviderLoggingConfig;
use Aws\Services\Lambda\Shape\CapacityProviderPermissionsConfig;
use Aws\Services\Lambda\Shape\CapacityProviderPredefinedMetricType;
use Aws\Services\Lambda\Shape\CapacityProviderScalingConfig;
use Aws\Services\Lambda\Shape\CapacityProviderScalingMode;
use Aws\Services\Lambda\Shape\CapacityProviderState;
use Aws\Services\Lambda\Shape\CapacityProviderTelemetryConfig;
use Aws\Services\Lambda\Shape\CapacityProviderVpcConfig;
use Aws\Services\Lambda\Shape\ChainedInvokeDetails;
use Aws\Services\Lambda\Shape\ChainedInvokeFailedDetails;
use Aws\Services\Lambda\Shape\ChainedInvokeOptions;
use Aws\Services\Lambda\Shape\ChainedInvokeStartedDetails;
use Aws\Services\Lambda\Shape\ChainedInvokeStoppedDetails;
use Aws\Services\Lambda\Shape\ChainedInvokeSucceededDetails;
use Aws\Services\Lambda\Shape\ChainedInvokeTimedOutDetails;
use Aws\Services\Lambda\Shape\CheckpointUpdatedExecutionState;
use Aws\Services\Lambda\Shape\CodeSigningConfig;
use Aws\Services\Lambda\Shape\CodeSigningPolicies;
use Aws\Services\Lambda\Shape\CodeSigningPolicy;
use Aws\Services\Lambda\Shape\ContextDetails;
use Aws\Services\Lambda\Shape\ContextFailedDetails;
use Aws\Services\Lambda\Shape\ContextOptions;
use Aws\Services\Lambda\Shape\ContextStartedDetails;
use Aws\Services\Lambda\Shape\ContextSucceededDetails;
use Aws\Services\Lambda\Shape\Cors;
use Aws\Services\Lambda\Shape\DeadLetterConfig;
use Aws\Services\Lambda\Shape\DestinationConfig;
use Aws\Services\Lambda\Shape\DirectS3Read;
use Aws\Services\Lambda\Shape\DocumentDBEventSourceConfig;
use Aws\Services\Lambda\Shape\DurableConfig;
use Aws\Services\Lambda\Shape\DurableExecutionJob;
use Aws\Services\Lambda\Shape\DurableExecutionJobStatus;
use Aws\Services\Lambda\Shape\DurableExecutionJobType;
use Aws\Services\Lambda\Shape\EndPointType;
use Aws\Services\Lambda\Shape\Environment;
use Aws\Services\Lambda\Shape\EnvironmentError;
use Aws\Services\Lambda\Shape\EnvironmentResponse;
use Aws\Services\Lambda\Shape\EphemeralStorage;
use Aws\Services\Lambda\Shape\ErrorObject;
use Aws\Services\Lambda\Shape\Event;
use Aws\Services\Lambda\Shape\EventError;
use Aws\Services\Lambda\Shape\EventInput;
use Aws\Services\Lambda\Shape\EventPauseReason;
use Aws\Services\Lambda\Shape\EventResult;
use Aws\Services\Lambda\Shape\EventResumeReason;
use Aws\Services\Lambda\Shape\EventSourceMappingLoggingConfig;
use Aws\Services\Lambda\Shape\EventSourceMappingMetric;
use Aws\Services\Lambda\Shape\EventSourceMappingMetricsConfig;
use Aws\Services\Lambda\Shape\EventSourceMappingSystemLogLevel;
use Aws\Services\Lambda\Shape\EventSourcePosition;
use Aws\Services\Lambda\Shape\EventType;
use Aws\Services\Lambda\Shape\Execution;
use Aws\Services\Lambda\Shape\ExecutionDetails;
use Aws\Services\Lambda\Shape\ExecutionFailedDetails;
use Aws\Services\Lambda\Shape\ExecutionPausedDetails;
use Aws\Services\Lambda\Shape\ExecutionResumedDetails;
use Aws\Services\Lambda\Shape\ExecutionStartedDetails;
use Aws\Services\Lambda\Shape\ExecutionStatus;
use Aws\Services\Lambda\Shape\ExecutionStoppedDetails;
use Aws\Services\Lambda\Shape\ExecutionSucceededDetails;
use Aws\Services\Lambda\Shape\ExecutionTimedOutDetails;
use Aws\Services\Lambda\Shape\FileSystemConfig;
use Aws\Services\Lambda\Shape\Filter;
use Aws\Services\Lambda\Shape\FilterCriteria;
use Aws\Services\Lambda\Shape\FilterCriteriaError;
use Aws\Services\Lambda\Shape\FullDocument;
use Aws\Services\Lambda\Shape\FunctionCode;
use Aws\Services\Lambda\Shape\FunctionCodeLocation;
use Aws\Services\Lambda\Shape\FunctionCodeLocationError;
use Aws\Services\Lambda\Shape\FunctionResponseType;
use Aws\Services\Lambda\Shape\FunctionRuntimeConfig;
use Aws\Services\Lambda\Shape\FunctionScalingConfig;
use Aws\Services\Lambda\Shape\FunctionUrlAuthType;
use Aws\Services\Lambda\Shape\FunctionUrlConfig;
use Aws\Services\Lambda\Shape\FunctionVersion;
use Aws\Services\Lambda\Shape\FunctionVersionLatestPublished;
use Aws\Services\Lambda\Shape\FunctionVersionsByCapacityProviderListItem;
use Aws\Services\Lambda\Shape\ImageConfig;
use Aws\Services\Lambda\Shape\ImageConfigError;
use Aws\Services\Lambda\Shape\ImageConfigResponse;
use Aws\Services\Lambda\Shape\InstanceRequirements;
use Aws\Services\Lambda\Shape\InvocationCompletedDetails;
use Aws\Services\Lambda\Shape\InvocationType;
use Aws\Services\Lambda\Shape\InvokeMode;
use Aws\Services\Lambda\Shape\InvokeResponseStreamUpdate;
use Aws\Services\Lambda\Shape\InvokeWithResponseStreamCompleteEvent;
use Aws\Services\Lambda\Shape\InvokeWithResponseStreamResponseEvent;
use Aws\Services\Lambda\Shape\KafkaEventSourceMappingConsumptionMode;
use Aws\Services\Lambda\Shape\KafkaSchemaRegistryAccessConfig;
use Aws\Services\Lambda\Shape\KafkaSchemaRegistryAuthType;
use Aws\Services\Lambda\Shape\KafkaSchemaRegistryConfig;
use Aws\Services\Lambda\Shape\KafkaSchemaValidationAttribute;
use Aws\Services\Lambda\Shape\KafkaSchemaValidationConfig;
use Aws\Services\Lambda\Shape\LambdaManagedInstancesCapacityProviderConfig;
use Aws\Services\Lambda\Shape\LastUpdateStatus;
use Aws\Services\Lambda\Shape\LastUpdateStatusReasonCode;
use Aws\Services\Lambda\Shape\Layer;
use Aws\Services\Lambda\Shape\LayerLastUpdateStatusReasonCode;
use Aws\Services\Lambda\Shape\LayerState;
use Aws\Services\Lambda\Shape\LayerStateFilter;
use Aws\Services\Lambda\Shape\LayerStateReasonCode;
use Aws\Services\Lambda\Shape\LayerVersionContentInput;
use Aws\Services\Lambda\Shape\LayerVersionContentOutput;
use Aws\Services\Lambda\Shape\LayerVersionsListItem;
use Aws\Services\Lambda\Shape\LayersListItem;
use Aws\Services\Lambda\Shape\LogFormat;
use Aws\Services\Lambda\Shape\LogType;
use Aws\Services\Lambda\Shape\LoggingConfig;
use Aws\Services\Lambda\Shape\OnFailure;
use Aws\Services\Lambda\Shape\OnSuccess;
use Aws\Services\Lambda\Shape\Operation;
use Aws\Services\Lambda\Shape\OperationAction;
use Aws\Services\Lambda\Shape\OperationStatus;
use Aws\Services\Lambda\Shape\OperationType;
use Aws\Services\Lambda\Shape\OperationUpdate;
use Aws\Services\Lambda\Shape\PackageType;
use Aws\Services\Lambda\Shape\PauseDetails;
use Aws\Services\Lambda\Shape\PropagateTags;
use Aws\Services\Lambda\Shape\PropagateTagsMode;
use Aws\Services\Lambda\Shape\ProvisionedConcurrencyConfigListItem;
use Aws\Services\Lambda\Shape\ProvisionedConcurrencyStatusEnum;
use Aws\Services\Lambda\Shape\ProvisionedPollerConfig;
use Aws\Services\Lambda\Shape\RecursiveLoop;
use Aws\Services\Lambda\Shape\ResolvedS3Object;
use Aws\Services\Lambda\Shape\ResponseStreamingInvocationType;
use Aws\Services\Lambda\Shape\RetryDetails;
use Aws\Services\Lambda\Shape\Runtime;
use Aws\Services\Lambda\Shape\RuntimeVersionConfig;
use Aws\Services\Lambda\Shape\RuntimeVersionError;
use Aws\Services\Lambda\Shape\S3FilesConfig;
use Aws\Services\Lambda\Shape\S3ObjectStorageMode;
use Aws\Services\Lambda\Shape\ScalingConfig;
use Aws\Services\Lambda\Shape\SchemaRegistryEventRecordFormat;
use Aws\Services\Lambda\Shape\SelfManagedEventSource;
use Aws\Services\Lambda\Shape\SelfManagedKafkaEventSourceConfig;
use Aws\Services\Lambda\Shape\SnapStart;
use Aws\Services\Lambda\Shape\SnapStartApplyOn;
use Aws\Services\Lambda\Shape\SnapStartOptimizationStatus;
use Aws\Services\Lambda\Shape\SnapStartResponse;
use Aws\Services\Lambda\Shape\SourceAccessConfiguration;
use Aws\Services\Lambda\Shape\SourceAccessType;
use Aws\Services\Lambda\Shape\State;
use Aws\Services\Lambda\Shape\StateReasonCode;
use Aws\Services\Lambda\Shape\StepDetails;
use Aws\Services\Lambda\Shape\StepFailedDetails;
use Aws\Services\Lambda\Shape\StepOptions;
use Aws\Services\Lambda\Shape\StepStartedDetails;
use Aws\Services\Lambda\Shape\StepSucceededDetails;
use Aws\Services\Lambda\Shape\StopDurableExecutionsByFunctionDetails;
use Aws\Services\Lambda\Shape\StopDurableExecutionsByFunctionStatusFilter;
use Aws\Services\Lambda\Shape\SystemLogLevel;
use Aws\Services\Lambda\Shape\TagsError;
use Aws\Services\Lambda\Shape\TargetTrackingScalingPolicy;
use Aws\Services\Lambda\Shape\TenancyConfig;
use Aws\Services\Lambda\Shape\TenantIsolationMode;
use Aws\Services\Lambda\Shape\ThrottleReason;
use Aws\Services\Lambda\Shape\TraceHeader;
use Aws\Services\Lambda\Shape\TracingConfig;
use Aws\Services\Lambda\Shape\TracingConfigResponse;
use Aws\Services\Lambda\Shape\TracingMode;
use Aws\Services\Lambda\Shape\UpdateRuntimeOn;
use Aws\Services\Lambda\Shape\VpcConfig;
use Aws\Services\Lambda\Shape\VpcConfigResponse;
use Aws\Services\Lambda\Shape\WaitCancelledDetails;
use Aws\Services\Lambda\Shape\WaitDetails;
use Aws\Services\Lambda\Shape\WaitOptions;
use Aws\Services\Lambda\Shape\WaitStartedDetails;
use Aws\Services\Lambda\Shape\WaitSucceededDetails;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\ShapeType;

/**
 * Centralized schema registry for all shapes in this service.
 *
 * Stores Schema objects as lazy public static properties.
 * Each structure has a dedicated member initializer.
 */
final class Schemas
{
    public static Schema $AcceleratorConfig;
    public static Schema $AccountLimit;
    public static Schema $AccountUsage;
    public static Schema $AddLayerVersionPermissionRequest;
    public static Schema $AddLayerVersionPermissionResponse;
    public static Schema $AddPermissionRequest;
    public static Schema $AddPermissionResponse;
    public static Schema $AliasConfiguration;
    public static Schema $AliasLimitExceededException;
    public static Schema $AliasRoutingConfiguration;
    public static Schema $AllowedPublishers;
    public static Schema $AmazonManagedKafkaEventSourceConfig;
    public static Schema $CallbackDetails;
    public static Schema $CallbackFailedDetails;
    public static Schema $CallbackOptions;
    public static Schema $CallbackStartedDetails;
    public static Schema $CallbackSucceededDetails;
    public static Schema $CallbackTimedOutDetails;
    public static Schema $CallbackTimeoutException;
    public static Schema $CancelDurableExecutionJobRequest;
    public static Schema $CancelDurableExecutionJobResponse;
    public static Schema $CapacityProvider;
    public static Schema $CapacityProviderConfig;
    public static Schema $CapacityProviderLimitExceededException;
    public static Schema $CapacityProviderLoggingConfig;
    public static Schema $CapacityProviderPermissionsConfig;
    public static Schema $CapacityProviderScalingConfig;
    public static Schema $CapacityProviderTelemetryConfig;
    public static Schema $CapacityProviderVpcConfig;
    public static Schema $ChainedInvokeDetails;
    public static Schema $ChainedInvokeFailedDetails;
    public static Schema $ChainedInvokeOptions;
    public static Schema $ChainedInvokeStartedDetails;
    public static Schema $ChainedInvokeStoppedDetails;
    public static Schema $ChainedInvokeSucceededDetails;
    public static Schema $ChainedInvokeTimedOutDetails;
    public static Schema $CheckpointDurableExecutionRequest;
    public static Schema $CheckpointDurableExecutionResponse;
    public static Schema $CheckpointUpdatedExecutionState;
    public static Schema $CodeArtifactUserDeletedException;
    public static Schema $CodeArtifactUserFailedException;
    public static Schema $CodeArtifactUserPendingException;
    public static Schema $CodeSigningConfig;
    public static Schema $CodeSigningConfigNotFoundException;
    public static Schema $CodeSigningPolicies;
    public static Schema $CodeStorageExceededException;
    public static Schema $CodeVerificationFailedException;
    public static Schema $Concurrency;
    public static Schema $ContextDetails;
    public static Schema $ContextFailedDetails;
    public static Schema $ContextOptions;
    public static Schema $ContextStartedDetails;
    public static Schema $ContextSucceededDetails;
    public static Schema $Cors;
    public static Schema $CreateAliasRequest;
    public static Schema $CreateCapacityProviderRequest;
    public static Schema $CreateCapacityProviderResponse;
    public static Schema $CreateCodeSigningConfigRequest;
    public static Schema $CreateCodeSigningConfigResponse;
    public static Schema $CreateEventSourceMappingRequest;
    public static Schema $CreateFunctionRequest;
    public static Schema $CreateFunctionUrlConfigRequest;
    public static Schema $CreateFunctionUrlConfigResponse;
    public static Schema $CreateLayerRequest;
    public static Schema $CreateLayerResponse;
    public static Schema $DeadLetterConfig;
    public static Schema $DeleteAliasRequest;
    public static Schema $DeleteCapacityProviderRequest;
    public static Schema $DeleteCapacityProviderResponse;
    public static Schema $DeleteCodeSigningConfigRequest;
    public static Schema $DeleteCodeSigningConfigResponse;
    public static Schema $DeleteDurableExecutionRequest;
    public static Schema $DeleteDurableExecutionResponse;
    public static Schema $DeleteEventSourceMappingRequest;
    public static Schema $DeleteFunctionCodeSigningConfigRequest;
    public static Schema $DeleteFunctionConcurrencyRequest;
    public static Schema $DeleteFunctionEventInvokeConfigRequest;
    public static Schema $DeleteFunctionRequest;
    public static Schema $DeleteFunctionResponse;
    public static Schema $DeleteFunctionUrlConfigRequest;
    public static Schema $DeleteLayerRequest;
    public static Schema $DeleteLayerResponse;
    public static Schema $DeleteLayerVersionRequest;
    public static Schema $DeleteProvisionedConcurrencyConfigRequest;
    public static Schema $DeleteResourcePolicyRequest;
    public static Schema $DestinationConfig;
    public static Schema $DocumentDBEventSourceConfig;
    public static Schema $DurableConfig;
    public static Schema $DurableExecutionAlreadyStartedException;
    public static Schema $DurableExecutionJob;
    public static Schema $EC2AccessDeniedException;
    public static Schema $EC2ThrottledException;
    public static Schema $EC2UnexpectedException;
    public static Schema $EFSIOException;
    public static Schema $EFSMountConnectivityException;
    public static Schema $EFSMountFailureException;
    public static Schema $EFSMountTimeoutException;
    public static Schema $ENILimitReachedException;
    public static Schema $ENINotReadyException;
    public static Schema $Environment;
    public static Schema $EnvironmentError;
    public static Schema $EnvironmentResponse;
    public static Schema $EphemeralStorage;
    public static Schema $ErrorObject;
    public static Schema $Event;
    public static Schema $EventError;
    public static Schema $EventInput;
    public static Schema $EventPauseReason;
    public static Schema $EventResult;
    public static Schema $EventResumeReason;
    public static Schema $EventSourceMappingConfiguration;
    public static Schema $EventSourceMappingLoggingConfig;
    public static Schema $EventSourceMappingMetricsConfig;
    public static Schema $Execution;
    public static Schema $ExecutionDetails;
    public static Schema $ExecutionFailedDetails;
    public static Schema $ExecutionPausedDetails;
    public static Schema $ExecutionResumedDetails;
    public static Schema $ExecutionStartedDetails;
    public static Schema $ExecutionStoppedDetails;
    public static Schema $ExecutionSucceededDetails;
    public static Schema $ExecutionTimedOutDetails;
    public static Schema $FileSystemConfig;
    public static Schema $Filter;
    public static Schema $FilterCriteria;
    public static Schema $FilterCriteriaError;
    public static Schema $FunctionCode;
    public static Schema $FunctionCodeLocation;
    public static Schema $FunctionCodeLocationError;
    public static Schema $FunctionConfiguration;
    public static Schema $FunctionEventInvokeConfig;
    public static Schema $FunctionRuntimeConfig;
    public static Schema $FunctionScalingConfig;
    public static Schema $FunctionUrlConfig;
    public static Schema $FunctionVersionsByCapacityProviderListItem;
    public static Schema $FunctionVersionsPerCapacityProviderLimitExceededException;
    public static Schema $GetAccountSettingsRequest;
    public static Schema $GetAccountSettingsResponse;
    public static Schema $GetAliasRequest;
    public static Schema $GetCapacityProviderRequest;
    public static Schema $GetCapacityProviderResponse;
    public static Schema $GetCodeSigningConfigRequest;
    public static Schema $GetCodeSigningConfigResponse;
    public static Schema $GetDurableExecutionHistoryRequest;
    public static Schema $GetDurableExecutionHistoryResponse;
    public static Schema $GetDurableExecutionJobRequest;
    public static Schema $GetDurableExecutionJobResponse;
    public static Schema $GetDurableExecutionRequest;
    public static Schema $GetDurableExecutionResponse;
    public static Schema $GetDurableExecutionStateRequest;
    public static Schema $GetDurableExecutionStateResponse;
    public static Schema $GetEventSourceMappingRequest;
    public static Schema $GetFunctionCodeSigningConfigRequest;
    public static Schema $GetFunctionCodeSigningConfigResponse;
    public static Schema $GetFunctionConcurrencyRequest;
    public static Schema $GetFunctionConcurrencyResponse;
    public static Schema $GetFunctionConfigurationRequest;
    public static Schema $GetFunctionEventInvokeConfigRequest;
    public static Schema $GetFunctionRecursionConfigRequest;
    public static Schema $GetFunctionRecursionConfigResponse;
    public static Schema $GetFunctionRequest;
    public static Schema $GetFunctionResponse;
    public static Schema $GetFunctionScalingConfigRequest;
    public static Schema $GetFunctionScalingConfigResponse;
    public static Schema $GetFunctionUrlConfigRequest;
    public static Schema $GetFunctionUrlConfigResponse;
    public static Schema $GetLayerRequest;
    public static Schema $GetLayerResponse;
    public static Schema $GetLayerVersionByArnRequest;
    public static Schema $GetLayerVersionPolicyRequest;
    public static Schema $GetLayerVersionPolicyResponse;
    public static Schema $GetLayerVersionRequest;
    public static Schema $GetLayerVersionResponse;
    public static Schema $GetPolicyRequest;
    public static Schema $GetPolicyResponse;
    public static Schema $GetProvisionedConcurrencyConfigRequest;
    public static Schema $GetProvisionedConcurrencyConfigResponse;
    public static Schema $GetResourcePolicyRequest;
    public static Schema $GetResourcePolicyResponse;
    public static Schema $GetRuntimeManagementConfigRequest;
    public static Schema $GetRuntimeManagementConfigResponse;
    public static Schema $ImageConfig;
    public static Schema $ImageConfigError;
    public static Schema $ImageConfigResponse;
    public static Schema $InstanceRequirements;
    public static Schema $InvalidCodeSignatureException;
    public static Schema $InvalidParameterValueException;
    public static Schema $InvalidRequestContentException;
    public static Schema $InvalidRuntimeException;
    public static Schema $InvalidSecurityGroupIDException;
    public static Schema $InvalidSubnetIDException;
    public static Schema $InvalidZipFileException;
    public static Schema $InvocationCompletedDetails;
    public static Schema $InvocationRequest;
    public static Schema $InvocationResponse;
    public static Schema $InvokeAsyncRequest;
    public static Schema $InvokeAsyncResponse;
    public static Schema $InvokeResponseStreamUpdate;
    public static Schema $InvokeWithResponseStreamCompleteEvent;
    public static Schema $InvokeWithResponseStreamRequest;
    public static Schema $InvokeWithResponseStreamResponse;
    public static Schema $KMSAccessDeniedException;
    public static Schema $KMSDisabledException;
    public static Schema $KMSInvalidStateException;
    public static Schema $KMSNotFoundException;
    public static Schema $KafkaSchemaRegistryAccessConfig;
    public static Schema $KafkaSchemaRegistryConfig;
    public static Schema $KafkaSchemaValidationConfig;
    public static Schema $LambdaManagedInstancesCapacityProviderConfig;
    public static Schema $Layer;
    public static Schema $LayerVersionContentInput;
    public static Schema $LayerVersionContentOutput;
    public static Schema $LayerVersionsListItem;
    public static Schema $LayersListItem;
    public static Schema $ListAliasesRequest;
    public static Schema $ListAliasesResponse;
    public static Schema $ListCapacityProvidersRequest;
    public static Schema $ListCapacityProvidersResponse;
    public static Schema $ListCodeSigningConfigsRequest;
    public static Schema $ListCodeSigningConfigsResponse;
    public static Schema $ListDurableExecutionJobsRequest;
    public static Schema $ListDurableExecutionJobsResponse;
    public static Schema $ListDurableExecutionsByFunctionRequest;
    public static Schema $ListDurableExecutionsByFunctionResponse;
    public static Schema $ListEventSourceMappingsRequest;
    public static Schema $ListEventSourceMappingsResponse;
    public static Schema $ListFunctionEventInvokeConfigsRequest;
    public static Schema $ListFunctionEventInvokeConfigsResponse;
    public static Schema $ListFunctionUrlConfigsRequest;
    public static Schema $ListFunctionUrlConfigsResponse;
    public static Schema $ListFunctionVersionsByCapacityProviderRequest;
    public static Schema $ListFunctionVersionsByCapacityProviderResponse;
    public static Schema $ListFunctionsByCodeSigningConfigRequest;
    public static Schema $ListFunctionsByCodeSigningConfigResponse;
    public static Schema $ListFunctionsRequest;
    public static Schema $ListFunctionsResponse;
    public static Schema $ListLayerVersionsRequest;
    public static Schema $ListLayerVersionsResponse;
    public static Schema $ListLayersRequest;
    public static Schema $ListLayersResponse;
    public static Schema $ListProvisionedConcurrencyConfigsRequest;
    public static Schema $ListProvisionedConcurrencyConfigsResponse;
    public static Schema $ListTagsRequest;
    public static Schema $ListTagsResponse;
    public static Schema $ListVersionsByFunctionRequest;
    public static Schema $ListVersionsByFunctionResponse;
    public static Schema $LoggingConfig;
    public static Schema $ModeNotSupportedException;
    public static Schema $NoPublishedVersionException;
    public static Schema $OnFailure;
    public static Schema $OnSuccess;
    public static Schema $Operation;
    public static Schema $OperationUpdate;
    public static Schema $PauseDetails;
    public static Schema $PauseDurableExecutionRequest;
    public static Schema $PauseDurableExecutionResponse;
    public static Schema $PolicyLengthExceededException;
    public static Schema $PreconditionFailedException;
    public static Schema $PropagateTags;
    public static Schema $ProvisionedConcurrencyConfigListItem;
    public static Schema $ProvisionedConcurrencyConfigNotFoundException;
    public static Schema $ProvisionedPollerConfig;
    public static Schema $PublicPolicyException;
    public static Schema $PublishLayerVersionRequest;
    public static Schema $PublishLayerVersionResponse;
    public static Schema $PublishVersionRequest;
    public static Schema $PutFunctionCodeSigningConfigRequest;
    public static Schema $PutFunctionCodeSigningConfigResponse;
    public static Schema $PutFunctionConcurrencyRequest;
    public static Schema $PutFunctionEventInvokeConfigRequest;
    public static Schema $PutFunctionRecursionConfigRequest;
    public static Schema $PutFunctionRecursionConfigResponse;
    public static Schema $PutFunctionScalingConfigRequest;
    public static Schema $PutFunctionScalingConfigResponse;
    public static Schema $PutProvisionedConcurrencyConfigRequest;
    public static Schema $PutProvisionedConcurrencyConfigResponse;
    public static Schema $PutResourcePolicyRequest;
    public static Schema $PutResourcePolicyResponse;
    public static Schema $PutRuntimeManagementConfigRequest;
    public static Schema $PutRuntimeManagementConfigResponse;
    public static Schema $RecursiveInvocationException;
    public static Schema $RemoveLayerVersionPermissionRequest;
    public static Schema $RemovePermissionRequest;
    public static Schema $RequestTooLargeException;
    public static Schema $ResolvedS3Object;
    public static Schema $ResourceConflictException;
    public static Schema $ResourceInUseException;
    public static Schema $ResourceNotFoundException;
    public static Schema $ResourceNotReadyException;
    public static Schema $ResumeDurableExecutionRequest;
    public static Schema $ResumeDurableExecutionResponse;
    public static Schema $RetryDetails;
    public static Schema $RuntimeAliasDeletedException;
    public static Schema $RuntimeVersionConfig;
    public static Schema $RuntimeVersionDeletedException;
    public static Schema $RuntimeVersionError;
    public static Schema $S3FilesConfig;
    public static Schema $S3FilesMountConnectivityException;
    public static Schema $S3FilesMountFailureException;
    public static Schema $S3FilesMountTimeoutException;
    public static Schema $ScalingConfig;
    public static Schema $SelfManagedEventSource;
    public static Schema $SelfManagedKafkaEventSourceConfig;
    public static Schema $SendDurableExecutionCallbackFailureRequest;
    public static Schema $SendDurableExecutionCallbackFailureResponse;
    public static Schema $SendDurableExecutionCallbackHeartbeatRequest;
    public static Schema $SendDurableExecutionCallbackHeartbeatResponse;
    public static Schema $SendDurableExecutionCallbackSuccessRequest;
    public static Schema $SendDurableExecutionCallbackSuccessResponse;
    public static Schema $SerializedRequestEntityTooLargeException;
    public static Schema $ServiceException;
    public static Schema $ServiceQuotaExceededException;
    public static Schema $SnapStart;
    public static Schema $SnapStartException;
    public static Schema $SnapStartNotReadyException;
    public static Schema $SnapStartRegenerationFailureException;
    public static Schema $SnapStartResponse;
    public static Schema $SnapStartTimeoutException;
    public static Schema $SourceAccessConfiguration;
    public static Schema $StepDetails;
    public static Schema $StepFailedDetails;
    public static Schema $StepOptions;
    public static Schema $StepStartedDetails;
    public static Schema $StepSucceededDetails;
    public static Schema $StopDurableExecutionRequest;
    public static Schema $StopDurableExecutionResponse;
    public static Schema $StopDurableExecutionsByFunctionDetails;
    public static Schema $StopDurableExecutionsByFunctionRequest;
    public static Schema $StopDurableExecutionsByFunctionResponse;
    public static Schema $SubnetIPAddressLimitReachedException;
    public static Schema $TagResourceRequest;
    public static Schema $TagsError;
    public static Schema $TargetTrackingScalingPolicy;
    public static Schema $TenancyConfig;
    public static Schema $TooManyRequestsException;
    public static Schema $TraceHeader;
    public static Schema $TracingConfig;
    public static Schema $TracingConfigResponse;
    public static Schema $UnsupportedMediaTypeException;
    public static Schema $UntagResourceRequest;
    public static Schema $UpdateAliasRequest;
    public static Schema $UpdateCapacityProviderRequest;
    public static Schema $UpdateCapacityProviderResponse;
    public static Schema $UpdateCodeSigningConfigRequest;
    public static Schema $UpdateCodeSigningConfigResponse;
    public static Schema $UpdateEventSourceMappingRequest;
    public static Schema $UpdateFunctionCodeRequest;
    public static Schema $UpdateFunctionConfigurationRequest;
    public static Schema $UpdateFunctionEventInvokeConfigRequest;
    public static Schema $UpdateFunctionUrlConfigRequest;
    public static Schema $UpdateFunctionUrlConfigResponse;
    public static Schema $UpdateLayerRequest;
    public static Schema $UpdateLayerResponse;
    public static Schema $VpcConfig;
    public static Schema $VpcConfigResponse;
    public static Schema $WaitCancelledDetails;
    public static Schema $WaitDetails;
    public static Schema $WaitOptions;
    public static Schema $WaitStartedDetails;
    public static Schema $WaitSucceededDetails;
    public static Schema $InvokeWithResponseStreamResponseEvent;
    public static Schema $AcceleratorMemoryGB;
    public static Schema $ApplicationLogLevel;
    public static Schema $Architecture;
    public static Schema $CapacityProviderPredefinedMetricType;
    public static Schema $CapacityProviderScalingMode;
    public static Schema $CapacityProviderState;
    public static Schema $CodeSigningPolicy;
    public static Schema $DirectS3Read;
    public static Schema $DurableExecutionJobStatus;
    public static Schema $DurableExecutionJobType;
    public static Schema $EndPointType;
    public static Schema $EventSourceMappingMetric;
    public static Schema $EventSourceMappingSystemLogLevel;
    public static Schema $EventSourcePosition;
    public static Schema $EventType;
    public static Schema $ExecutionStatus;
    public static Schema $FullDocument;
    public static Schema $FunctionResponseType;
    public static Schema $FunctionUrlAuthType;
    public static Schema $FunctionVersion;
    public static Schema $FunctionVersionLatestPublished;
    public static Schema $InvocationType;
    public static Schema $InvokeMode;
    public static Schema $KafkaEventSourceMappingConsumptionMode;
    public static Schema $KafkaSchemaRegistryAuthType;
    public static Schema $KafkaSchemaValidationAttribute;
    public static Schema $LastUpdateStatus;
    public static Schema $LastUpdateStatusReasonCode;
    public static Schema $LayerLastUpdateStatusReasonCode;
    public static Schema $LayerState;
    public static Schema $LayerStateFilter;
    public static Schema $LayerStateReasonCode;
    public static Schema $LogFormat;
    public static Schema $LogType;
    public static Schema $OperationAction;
    public static Schema $OperationStatus;
    public static Schema $OperationType;
    public static Schema $PackageType;
    public static Schema $PropagateTagsMode;
    public static Schema $ProvisionedConcurrencyStatusEnum;
    public static Schema $RecursiveLoop;
    public static Schema $ResponseStreamingInvocationType;
    public static Schema $Runtime;
    public static Schema $S3ObjectStorageMode;
    public static Schema $SchemaRegistryEventRecordFormat;
    public static Schema $SnapStartApplyOn;
    public static Schema $SnapStartOptimizationStatus;
    public static Schema $SourceAccessType;
    public static Schema $State;
    public static Schema $StateReasonCode;
    public static Schema $StopDurableExecutionsByFunctionStatusFilter;
    public static Schema $SystemLogLevel;
    public static Schema $TenantIsolationMode;
    public static Schema $ThrottleReason;
    public static Schema $TracingMode;
    public static Schema $UpdateRuntimeOn;

    public static function acceleratorConfig(): Schema
    {
        if (isset(self::$AcceleratorConfig)) {
            return self::$AcceleratorConfig;
        }

        return self::$AcceleratorConfig = new Schema(
            id: 'com.amazonaws.lambda#AcceleratorConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AcceleratorConfig$AcceleratorMemorySize', type: ShapeType::IntEnum, memberName: 'AcceleratorMemorySize', memberIndex: 0, traits: [14 => true], targetClass: AcceleratorMemoryGB::class)
            ],
            targetClass: AcceleratorConfig::class
        );
    }

    public static function accountLimit(): Schema
    {
        if (isset(self::$AccountLimit)) {
            return self::$AccountLimit;
        }

        return self::$AccountLimit = new Schema(
            id: 'com.amazonaws.lambda#AccountLimit',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AccountLimit$TotalCodeSize', type: ShapeType::Long, memberName: 'TotalCodeSize', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#AccountLimit$CodeSizeUnzipped', type: ShapeType::Long, memberName: 'CodeSizeUnzipped', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#AccountLimit$CodeSizeZipped', type: ShapeType::Long, memberName: 'CodeSizeZipped', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#AccountLimit$ConcurrentExecutions', type: ShapeType::Integer, memberName: 'ConcurrentExecutions', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#AccountLimit$UnreservedConcurrentExecutions', type: ShapeType::Integer, memberName: 'UnreservedConcurrentExecutions', memberIndex: 4)
            ],
            targetClass: AccountLimit::class
        );
    }

    public static function accountUsage(): Schema
    {
        if (isset(self::$AccountUsage)) {
            return self::$AccountUsage;
        }

        return self::$AccountUsage = new Schema(
            id: 'com.amazonaws.lambda#AccountUsage',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AccountUsage$TotalCodeSize', type: ShapeType::Long, memberName: 'TotalCodeSize', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#AccountUsage$FunctionCount', type: ShapeType::Long, memberName: 'FunctionCount', memberIndex: 1)
            ],
            targetClass: AccountUsage::class
        );
    }

    public static function addLayerVersionPermissionRequest(): Schema
    {
        if (isset(self::$AddLayerVersionPermissionRequest)) {
            return self::$AddLayerVersionPermissionRequest;
        }

        return self::$AddLayerVersionPermissionRequest = new Schema(
            id: 'com.amazonaws.lambda#AddLayerVersionPermissionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionRequest$VersionNumber', type: ShapeType::Long, memberName: 'VersionNumber', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionRequest$StatementId', type: ShapeType::String_, memberName: 'StatementId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionRequest$Action', type: ShapeType::String_, memberName: 'Action', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionRequest$Principal', type: ShapeType::String_, memberName: 'Principal', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionRequest$OrganizationId', type: ShapeType::String_, memberName: 'OrganizationId', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 6, traits: [9 => 'RevisionId'])
            ],
            targetClass: AddLayerVersionPermissionRequest::class
        );
    }

    public static function addLayerVersionPermissionResponse(): Schema
    {
        if (isset(self::$AddLayerVersionPermissionResponse)) {
            return self::$AddLayerVersionPermissionResponse;
        }

        return self::$AddLayerVersionPermissionResponse = new Schema(
            id: 'com.amazonaws.lambda#AddLayerVersionPermissionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionResponse$Statement', type: ShapeType::String_, memberName: 'Statement', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#AddLayerVersionPermissionResponse$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 1)
            ],
            targetClass: AddLayerVersionPermissionResponse::class
        );
    }

    public static function addPermissionRequest(): Schema
    {
        if (isset(self::$AddPermissionRequest)) {
            return self::$AddPermissionRequest;
        }

        return self::$AddPermissionRequest = new Schema(
            id: 'com.amazonaws.lambda#AddPermissionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$StatementId', type: ShapeType::String_, memberName: 'StatementId', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$Action', type: ShapeType::String_, memberName: 'Action', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$Principal', type: ShapeType::String_, memberName: 'Principal', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$SourceArn', type: ShapeType::String_, memberName: 'SourceArn', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$FunctionUrlAuthType', type: ShapeType::Enum, memberName: 'FunctionUrlAuthType', memberIndex: 5, targetClass: FunctionUrlAuthType::class),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$InvokedViaFunctionUrl', type: ShapeType::Boolean, memberName: 'InvokedViaFunctionUrl', memberIndex: 6),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$SourceAccount', type: ShapeType::String_, memberName: 'SourceAccount', memberIndex: 7),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$EventSourceToken', type: ShapeType::String_, memberName: 'EventSourceToken', memberIndex: 8),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 9, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 10),
                new Schema(id: 'com.amazonaws.lambda#AddPermissionRequest$PrincipalOrgID', type: ShapeType::String_, memberName: 'PrincipalOrgID', memberIndex: 11)
            ],
            targetClass: AddPermissionRequest::class
        );
    }

    public static function addPermissionResponse(): Schema
    {
        if (isset(self::$AddPermissionResponse)) {
            return self::$AddPermissionResponse;
        }

        return self::$AddPermissionResponse = new Schema(
            id: 'com.amazonaws.lambda#AddPermissionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AddPermissionResponse$Statement', type: ShapeType::String_, memberName: 'Statement', memberIndex: 0)
            ],
            targetClass: AddPermissionResponse::class
        );
    }

    public static function aliasConfiguration(): Schema
    {
        if (isset(self::$AliasConfiguration)) {
            return self::$AliasConfiguration;
        }

        return self::$AliasConfiguration = new Schema(
            id: 'com.amazonaws.lambda#AliasConfiguration',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AliasConfiguration$AliasArn', type: ShapeType::String_, memberName: 'AliasArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#AliasConfiguration$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#AliasConfiguration$FunctionVersion', type: ShapeType::String_, memberName: 'FunctionVersion', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#AliasConfiguration$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#AliasConfiguration$RoutingConfig', type: ShapeType::Structure, memberName: 'RoutingConfig', memberIndex: 4, members: self::aliasRoutingConfiguration()->getMembers(), targetClass: AliasRoutingConfiguration::class),
                new Schema(id: 'com.amazonaws.lambda#AliasConfiguration$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 5)
            ],
            targetClass: AliasConfiguration::class
        );
    }

    public static function aliasLimitExceededException(): Schema
    {
        if (isset(self::$AliasLimitExceededException)) {
            return self::$AliasLimitExceededException;
        }

        return self::$AliasLimitExceededException = new Schema(
            id: 'com.amazonaws.lambda#AliasLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AliasLimitExceededException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#AliasLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: AliasLimitExceededException::class
        );
    }

    public static function aliasRoutingConfiguration(): Schema
    {
        if (isset(self::$AliasRoutingConfiguration)) {
            return self::$AliasRoutingConfiguration;
        }

        return self::$AliasRoutingConfiguration = new Schema(
            id: 'com.amazonaws.lambda#AliasRoutingConfiguration',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AliasRoutingConfiguration$AdditionalVersionWeights', type: ShapeType::Map, memberName: 'AdditionalVersionWeights', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#AdditionalVersionWeights$key'] ??= new Schema(id: 'com.amazonaws.lambda#AdditionalVersionWeights$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#AdditionalVersionWeights$value'] ??= new Schema(id: 'com.amazonaws.lambda#AdditionalVersionWeights$value', type: ShapeType::Double, memberName: 'value', memberIndex: 1))
            ],
            targetClass: AliasRoutingConfiguration::class
        );
    }

    public static function allowedPublishers(): Schema
    {
        if (isset(self::$AllowedPublishers)) {
            return self::$AllowedPublishers;
        }

        return self::$AllowedPublishers = new Schema(
            id: 'com.amazonaws.lambda#AllowedPublishers',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AllowedPublishers$SigningProfileVersionArns', type: ShapeType::List_, memberName: 'SigningProfileVersionArns', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#SigningProfileVersionArns$member'] ??= new Schema(id: 'com.amazonaws.lambda#SigningProfileVersionArns$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: AllowedPublishers::class
        );
    }

    public static function amazonManagedKafkaEventSourceConfig(): Schema
    {
        if (isset(self::$AmazonManagedKafkaEventSourceConfig)) {
            return self::$AmazonManagedKafkaEventSourceConfig;
        }

        return self::$AmazonManagedKafkaEventSourceConfig = new Schema(
            id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig$ConsumerGroupId', type: ShapeType::String_, memberName: 'ConsumerGroupId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig$SchemaRegistryConfig', type: ShapeType::Structure, memberName: 'SchemaRegistryConfig', memberIndex: 1, members: self::kafkaSchemaRegistryConfig()->getMembers(), targetClass: KafkaSchemaRegistryConfig::class)
            ],
            targetClass: AmazonManagedKafkaEventSourceConfig::class
        );
    }

    public static function callbackDetails(): Schema
    {
        if (isset(self::$CallbackDetails)) {
            return self::$CallbackDetails;
        }

        return self::$CallbackDetails = new Schema(
            id: 'com.amazonaws.lambda#CallbackDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CallbackDetails$CallbackId', type: ShapeType::String_, memberName: 'CallbackId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CallbackDetails$Result', type: ShapeType::String_, memberName: 'Result', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#CallbackDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 2, members: self::errorObject()->getMembers(), targetClass: ErrorObject::class)
            ],
            targetClass: CallbackDetails::class
        );
    }

    public static function callbackFailedDetails(): Schema
    {
        if (isset(self::$CallbackFailedDetails)) {
            return self::$CallbackFailedDetails;
        }

        return self::$CallbackFailedDetails = new Schema(
            id: 'com.amazonaws.lambda#CallbackFailedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CallbackFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class)
            ],
            targetClass: CallbackFailedDetails::class
        );
    }

    public static function callbackOptions(): Schema
    {
        if (isset(self::$CallbackOptions)) {
            return self::$CallbackOptions;
        }

        return self::$CallbackOptions = new Schema(
            id: 'com.amazonaws.lambda#CallbackOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CallbackOptions$TimeoutSeconds', type: ShapeType::Integer, memberName: 'TimeoutSeconds', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CallbackOptions$HeartbeatTimeoutSeconds', type: ShapeType::Integer, memberName: 'HeartbeatTimeoutSeconds', memberIndex: 1)
            ],
            targetClass: CallbackOptions::class
        );
    }

    public static function callbackStartedDetails(): Schema
    {
        if (isset(self::$CallbackStartedDetails)) {
            return self::$CallbackStartedDetails;
        }

        return self::$CallbackStartedDetails = new Schema(
            id: 'com.amazonaws.lambda#CallbackStartedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CallbackStartedDetails$CallbackId', type: ShapeType::String_, memberName: 'CallbackId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CallbackStartedDetails$HeartbeatTimeout', type: ShapeType::Integer, memberName: 'HeartbeatTimeout', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#CallbackStartedDetails$Timeout', type: ShapeType::Integer, memberName: 'Timeout', memberIndex: 2)
            ],
            targetClass: CallbackStartedDetails::class
        );
    }

    public static function callbackSucceededDetails(): Schema
    {
        if (isset(self::$CallbackSucceededDetails)) {
            return self::$CallbackSucceededDetails;
        }

        return self::$CallbackSucceededDetails = new Schema(
            id: 'com.amazonaws.lambda#CallbackSucceededDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CallbackSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, members: self::eventResult()->getMembers(), traits: [14 => true], targetClass: EventResult::class)
            ],
            targetClass: CallbackSucceededDetails::class
        );
    }

    public static function callbackTimedOutDetails(): Schema
    {
        if (isset(self::$CallbackTimedOutDetails)) {
            return self::$CallbackTimedOutDetails;
        }

        return self::$CallbackTimedOutDetails = new Schema(
            id: 'com.amazonaws.lambda#CallbackTimedOutDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CallbackTimedOutDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class)
            ],
            targetClass: CallbackTimedOutDetails::class
        );
    }

    public static function callbackTimeoutException(): Schema
    {
        if (isset(self::$CallbackTimeoutException)) {
            return self::$CallbackTimeoutException;
        }

        return self::$CallbackTimeoutException = new Schema(
            id: 'com.amazonaws.lambda#CallbackTimeoutException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CallbackTimeoutException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CallbackTimeoutException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: CallbackTimeoutException::class
        );
    }

    public static function cancelDurableExecutionJobRequest(): Schema
    {
        if (isset(self::$CancelDurableExecutionJobRequest)) {
            return self::$CancelDurableExecutionJobRequest;
        }

        return self::$CancelDurableExecutionJobRequest = new Schema(
            id: 'com.amazonaws.lambda#CancelDurableExecutionJobRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CancelDurableExecutionJobRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CancelDurableExecutionJobRequest$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 1, traits: [9 => 'JobId', 14 => true])
            ],
            targetClass: CancelDurableExecutionJobRequest::class
        );
    }

    public static function cancelDurableExecutionJobResponse(): Schema
    {
        if (isset(self::$CancelDurableExecutionJobResponse)) {
            return self::$CancelDurableExecutionJobResponse;
        }

        return self::$CancelDurableExecutionJobResponse = new Schema(
            id: 'com.amazonaws.lambda#CancelDurableExecutionJobResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CancelDurableExecutionJobResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CancelDurableExecutionJobResponse$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 1, traits: [14 => true], targetClass: DurableExecutionJobStatus::class),
                new Schema(id: 'com.amazonaws.lambda#CancelDurableExecutionJobResponse$JobType', type: ShapeType::Enum, memberName: 'JobType', memberIndex: 2, traits: [14 => true], targetClass: DurableExecutionJobType::class)
            ],
            targetClass: CancelDurableExecutionJobResponse::class
        );
    }

    public static function capacityProvider(): Schema
    {
        if (isset(self::$CapacityProvider)) {
            return self::$CapacityProvider;
        }

        return self::$CapacityProvider = new Schema(
            id: 'com.amazonaws.lambda#CapacityProvider',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$CapacityProviderArn', type: ShapeType::String_, memberName: 'CapacityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 1, traits: [14 => true], targetClass: CapacityProviderState::class),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$VpcConfig', type: ShapeType::Structure, memberName: 'VpcConfig', memberIndex: 2, members: self::capacityProviderVpcConfig()->getMembers(), traits: [14 => true], targetClass: CapacityProviderVpcConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$PermissionsConfig', type: ShapeType::Structure, memberName: 'PermissionsConfig', memberIndex: 3, members: self::capacityProviderPermissionsConfig()->getMembers(), traits: [14 => true], targetClass: CapacityProviderPermissionsConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$InstanceRequirements', type: ShapeType::Structure, memberName: 'InstanceRequirements', memberIndex: 4, members: self::instanceRequirements()->getMembers(), targetClass: InstanceRequirements::class),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$CapacityProviderScalingConfig', type: ShapeType::Structure, memberName: 'CapacityProviderScalingConfig', memberIndex: 5, members: self::capacityProviderScalingConfig()->getMembers(), targetClass: CapacityProviderScalingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$KmsKeyArn', type: ShapeType::String_, memberName: 'KmsKeyArn', memberIndex: 6),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 7),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$PropagateTags', type: ShapeType::Structure, memberName: 'PropagateTags', memberIndex: 8, members: self::propagateTags()->getMembers(), targetClass: PropagateTags::class),
                new Schema(id: 'com.amazonaws.lambda#CapacityProvider$TelemetryConfig', type: ShapeType::Structure, memberName: 'TelemetryConfig', memberIndex: 9, members: [new Schema(id: 'com.amazonaws.lambda#CapacityProviderTelemetryConfig$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 0, targetClass: CapacityProviderLoggingConfig::class)], targetClass: CapacityProviderTelemetryConfig::class)
            ],
            targetClass: CapacityProvider::class
        );
    }

    public static function capacityProviderConfig(): Schema
    {
        if (isset(self::$CapacityProviderConfig)) {
            return self::$CapacityProviderConfig;
        }

        return self::$CapacityProviderConfig = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderConfig$LambdaManagedInstancesCapacityProviderConfig', type: ShapeType::Structure, memberName: 'LambdaManagedInstancesCapacityProviderConfig', memberIndex: 0, members: self::lambdaManagedInstancesCapacityProviderConfig()->getMembers(), traits: [14 => true], targetClass: LambdaManagedInstancesCapacityProviderConfig::class)
            ],
            targetClass: CapacityProviderConfig::class
        );
    }

    public static function capacityProviderLimitExceededException(): Schema
    {
        if (isset(self::$CapacityProviderLimitExceededException)) {
            return self::$CapacityProviderLimitExceededException;
        }

        return self::$CapacityProviderLimitExceededException = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderLimitExceededException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: CapacityProviderLimitExceededException::class
        );
    }

    public static function capacityProviderLoggingConfig(): Schema
    {
        if (isset(self::$CapacityProviderLoggingConfig)) {
            return self::$CapacityProviderLoggingConfig;
        }

        return self::$CapacityProviderLoggingConfig = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderLoggingConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderLoggingConfig$SystemLogLevel', type: ShapeType::Enum, memberName: 'SystemLogLevel', memberIndex: 0, targetClass: SystemLogLevel::class),
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderLoggingConfig$LogGroup', type: ShapeType::String_, memberName: 'LogGroup', memberIndex: 1)
            ],
            targetClass: CapacityProviderLoggingConfig::class
        );
    }

    public static function capacityProviderPermissionsConfig(): Schema
    {
        if (isset(self::$CapacityProviderPermissionsConfig)) {
            return self::$CapacityProviderPermissionsConfig;
        }

        return self::$CapacityProviderPermissionsConfig = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderPermissionsConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderPermissionsConfig$CapacityProviderOperatorRoleArn', type: ShapeType::String_, memberName: 'CapacityProviderOperatorRoleArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: CapacityProviderPermissionsConfig::class
        );
    }

    public static function capacityProviderScalingConfig(): Schema
    {
        if (isset(self::$CapacityProviderScalingConfig)) {
            return self::$CapacityProviderScalingConfig;
        }

        return self::$CapacityProviderScalingConfig = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderScalingConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderScalingConfig$MaxVCpuCount', type: ShapeType::Integer, memberName: 'MaxVCpuCount', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderScalingConfig$ScalingMode', type: ShapeType::Enum, memberName: 'ScalingMode', memberIndex: 1, targetClass: CapacityProviderScalingMode::class),
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderScalingConfig$ScalingPolicies', type: ShapeType::List_, memberName: 'ScalingPolicies', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CapacityProviderScalingPoliciesList$member'] ??= new Schema(id: 'com.amazonaws.lambda#CapacityProviderScalingPoliciesList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::targetTrackingScalingPolicy()->getMembers(), targetClass: TargetTrackingScalingPolicy::class))
            ],
            targetClass: CapacityProviderScalingConfig::class
        );
    }

    public static function capacityProviderTelemetryConfig(): Schema
    {
        if (isset(self::$CapacityProviderTelemetryConfig)) {
            return self::$CapacityProviderTelemetryConfig;
        }

        return self::$CapacityProviderTelemetryConfig = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderTelemetryConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderTelemetryConfig$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 0, members: self::capacityProviderLoggingConfig()->getMembers(), targetClass: CapacityProviderLoggingConfig::class)
            ],
            targetClass: CapacityProviderTelemetryConfig::class
        );
    }

    public static function capacityProviderVpcConfig(): Schema
    {
        if (isset(self::$CapacityProviderVpcConfig)) {
            return self::$CapacityProviderVpcConfig;
        }

        return self::$CapacityProviderVpcConfig = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderVpcConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderVpcConfig$SubnetIds', type: ShapeType::List_, memberName: 'SubnetIds', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CapacityProviderSubnetIds$member'] ??= new Schema(id: 'com.amazonaws.lambda#CapacityProviderSubnetIds$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CapacityProviderVpcConfig$SecurityGroupIds', type: ShapeType::List_, memberName: 'SecurityGroupIds', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CapacityProviderSecurityGroupIds$member'] ??= new Schema(id: 'com.amazonaws.lambda#CapacityProviderSecurityGroupIds$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: CapacityProviderVpcConfig::class
        );
    }

    public static function chainedInvokeDetails(): Schema
    {
        if (isset(self::$ChainedInvokeDetails)) {
            return self::$ChainedInvokeDetails;
        }

        return self::$ChainedInvokeDetails = new Schema(
            id: 'com.amazonaws.lambda#ChainedInvokeDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeDetails$Result', type: ShapeType::String_, memberName: 'Result', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 1, members: self::errorObject()->getMembers(), targetClass: ErrorObject::class)
            ],
            targetClass: ChainedInvokeDetails::class
        );
    }

    public static function chainedInvokeFailedDetails(): Schema
    {
        if (isset(self::$ChainedInvokeFailedDetails)) {
            return self::$ChainedInvokeFailedDetails;
        }

        return self::$ChainedInvokeFailedDetails = new Schema(
            id: 'com.amazonaws.lambda#ChainedInvokeFailedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class)
            ],
            targetClass: ChainedInvokeFailedDetails::class
        );
    }

    public static function chainedInvokeOptions(): Schema
    {
        if (isset(self::$ChainedInvokeOptions)) {
            return self::$ChainedInvokeOptions;
        }

        return self::$ChainedInvokeOptions = new Schema(
            id: 'com.amazonaws.lambda#ChainedInvokeOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeOptions$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeOptions$TenantId', type: ShapeType::String_, memberName: 'TenantId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeOptions$ClientContext', type: ShapeType::String_, memberName: 'ClientContext', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeOptions$XAmznTraceId', type: ShapeType::String_, memberName: 'XAmznTraceId', memberIndex: 3)
            ],
            targetClass: ChainedInvokeOptions::class
        );
    }

    public static function chainedInvokeStartedDetails(): Schema
    {
        if (isset(self::$ChainedInvokeStartedDetails)) {
            return self::$ChainedInvokeStartedDetails;
        }

        return self::$ChainedInvokeStartedDetails = new Schema(
            id: 'com.amazonaws.lambda#ChainedInvokeStartedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeStartedDetails$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeStartedDetails$TenantId', type: ShapeType::String_, memberName: 'TenantId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeStartedDetails$Input', type: ShapeType::Structure, memberName: 'Input', memberIndex: 2, members: self::eventInput()->getMembers(), targetClass: EventInput::class),
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeStartedDetails$ExecutedVersion', type: ShapeType::String_, memberName: 'ExecutedVersion', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeStartedDetails$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 4)
            ],
            targetClass: ChainedInvokeStartedDetails::class
        );
    }

    public static function chainedInvokeStoppedDetails(): Schema
    {
        if (isset(self::$ChainedInvokeStoppedDetails)) {
            return self::$ChainedInvokeStoppedDetails;
        }

        return self::$ChainedInvokeStoppedDetails = new Schema(
            id: 'com.amazonaws.lambda#ChainedInvokeStoppedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeStoppedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class)
            ],
            targetClass: ChainedInvokeStoppedDetails::class
        );
    }

    public static function chainedInvokeSucceededDetails(): Schema
    {
        if (isset(self::$ChainedInvokeSucceededDetails)) {
            return self::$ChainedInvokeSucceededDetails;
        }

        return self::$ChainedInvokeSucceededDetails = new Schema(
            id: 'com.amazonaws.lambda#ChainedInvokeSucceededDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, members: self::eventResult()->getMembers(), traits: [14 => true], targetClass: EventResult::class)
            ],
            targetClass: ChainedInvokeSucceededDetails::class
        );
    }

    public static function chainedInvokeTimedOutDetails(): Schema
    {
        if (isset(self::$ChainedInvokeTimedOutDetails)) {
            return self::$ChainedInvokeTimedOutDetails;
        }

        return self::$ChainedInvokeTimedOutDetails = new Schema(
            id: 'com.amazonaws.lambda#ChainedInvokeTimedOutDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ChainedInvokeTimedOutDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class)
            ],
            targetClass: ChainedInvokeTimedOutDetails::class
        );
    }

    public static function checkpointDurableExecutionRequest(): Schema
    {
        if (isset(self::$CheckpointDurableExecutionRequest)) {
            return self::$CheckpointDurableExecutionRequest;
        }

        return self::$CheckpointDurableExecutionRequest = new Schema(
            id: 'com.amazonaws.lambda#CheckpointDurableExecutionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CheckpointDurableExecutionRequest$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CheckpointDurableExecutionRequest$CheckpointToken', type: ShapeType::String_, memberName: 'CheckpointToken', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CheckpointDurableExecutionRequest$Updates', type: ShapeType::List_, memberName: 'Updates', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.lambda#OperationUpdates$member'] ??= new Schema(id: 'com.amazonaws.lambda#OperationUpdates$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::operationUpdate()->getMembers(), targetClass: OperationUpdate::class)),
                new Schema(id: 'com.amazonaws.lambda#CheckpointDurableExecutionRequest$ClientToken', type: ShapeType::String_, memberName: 'ClientToken', memberIndex: 3, traits: [19 => true])
            ],
            targetClass: CheckpointDurableExecutionRequest::class
        );
    }

    public static function checkpointDurableExecutionResponse(): Schema
    {
        if (isset(self::$CheckpointDurableExecutionResponse)) {
            return self::$CheckpointDurableExecutionResponse;
        }

        return self::$CheckpointDurableExecutionResponse = new Schema(
            id: 'com.amazonaws.lambda#CheckpointDurableExecutionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CheckpointDurableExecutionResponse$NewExecutionState', type: ShapeType::Structure, memberName: 'NewExecutionState', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.lambda#CheckpointUpdatedExecutionState$Operations', type: ShapeType::List_, memberName: 'Operations', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#Operations$member'] ??= new Schema(id: 'com.amazonaws.lambda#Operations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::operation()->getMembers(), targetClass: Operation::class)), new Schema(id: 'com.amazonaws.lambda#CheckpointUpdatedExecutionState$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)], traits: [14 => true], targetClass: CheckpointUpdatedExecutionState::class),
                new Schema(id: 'com.amazonaws.lambda#CheckpointDurableExecutionResponse$CheckpointToken', type: ShapeType::String_, memberName: 'CheckpointToken', memberIndex: 1)
            ],
            targetClass: CheckpointDurableExecutionResponse::class
        );
    }

    public static function checkpointUpdatedExecutionState(): Schema
    {
        if (isset(self::$CheckpointUpdatedExecutionState)) {
            return self::$CheckpointUpdatedExecutionState;
        }

        return self::$CheckpointUpdatedExecutionState = new Schema(
            id: 'com.amazonaws.lambda#CheckpointUpdatedExecutionState',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CheckpointUpdatedExecutionState$Operations', type: ShapeType::List_, memberName: 'Operations', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#Operations$member'] ??= new Schema(id: 'com.amazonaws.lambda#Operations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::operation()->getMembers(), targetClass: Operation::class)),
                new Schema(id: 'com.amazonaws.lambda#CheckpointUpdatedExecutionState$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: CheckpointUpdatedExecutionState::class
        );
    }

    public static function codeArtifactUserDeletedException(): Schema
    {
        if (isset(self::$CodeArtifactUserDeletedException)) {
            return self::$CodeArtifactUserDeletedException;
        }

        return self::$CodeArtifactUserDeletedException = new Schema(
            id: 'com.amazonaws.lambda#CodeArtifactUserDeletedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CodeArtifactUserDeletedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CodeArtifactUserDeletedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: CodeArtifactUserDeletedException::class
        );
    }

    public static function codeArtifactUserFailedException(): Schema
    {
        if (isset(self::$CodeArtifactUserFailedException)) {
            return self::$CodeArtifactUserFailedException;
        }

        return self::$CodeArtifactUserFailedException = new Schema(
            id: 'com.amazonaws.lambda#CodeArtifactUserFailedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CodeArtifactUserFailedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CodeArtifactUserFailedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: CodeArtifactUserFailedException::class
        );
    }

    public static function codeArtifactUserPendingException(): Schema
    {
        if (isset(self::$CodeArtifactUserPendingException)) {
            return self::$CodeArtifactUserPendingException;
        }

        return self::$CodeArtifactUserPendingException = new Schema(
            id: 'com.amazonaws.lambda#CodeArtifactUserPendingException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CodeArtifactUserPendingException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CodeArtifactUserPendingException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: CodeArtifactUserPendingException::class
        );
    }

    public static function codeSigningConfig(): Schema
    {
        if (isset(self::$CodeSigningConfig)) {
            return self::$CodeSigningConfig;
        }

        return self::$CodeSigningConfig = new Schema(
            id: 'com.amazonaws.lambda#CodeSigningConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CodeSigningConfig$CodeSigningConfigId', type: ShapeType::String_, memberName: 'CodeSigningConfigId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CodeSigningConfig$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CodeSigningConfig$AllowedPublishers', type: ShapeType::Structure, memberName: 'AllowedPublishers', memberIndex: 2, members: self::allowedPublishers()->getMembers(), traits: [14 => true], targetClass: AllowedPublishers::class),
                new Schema(id: 'com.amazonaws.lambda#CodeSigningConfig$CodeSigningPolicies', type: ShapeType::Structure, memberName: 'CodeSigningPolicies', memberIndex: 3, members: self::codeSigningPolicies()->getMembers(), traits: [14 => true], targetClass: CodeSigningPolicies::class),
                new Schema(id: 'com.amazonaws.lambda#CodeSigningConfig$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CodeSigningConfig$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 5)
            ],
            targetClass: CodeSigningConfig::class
        );
    }

    public static function codeSigningConfigNotFoundException(): Schema
    {
        if (isset(self::$CodeSigningConfigNotFoundException)) {
            return self::$CodeSigningConfigNotFoundException;
        }

        return self::$CodeSigningConfigNotFoundException = new Schema(
            id: 'com.amazonaws.lambda#CodeSigningConfigNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CodeSigningConfigNotFoundException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CodeSigningConfigNotFoundException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: CodeSigningConfigNotFoundException::class
        );
    }

    public static function codeSigningPolicies(): Schema
    {
        if (isset(self::$CodeSigningPolicies)) {
            return self::$CodeSigningPolicies;
        }

        return self::$CodeSigningPolicies = new Schema(
            id: 'com.amazonaws.lambda#CodeSigningPolicies',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CodeSigningPolicies$UntrustedArtifactOnDeployment', type: ShapeType::Enum, memberName: 'UntrustedArtifactOnDeployment', memberIndex: 0, targetClass: CodeSigningPolicy::class)
            ],
            targetClass: CodeSigningPolicies::class
        );
    }

    public static function codeStorageExceededException(): Schema
    {
        if (isset(self::$CodeStorageExceededException)) {
            return self::$CodeStorageExceededException;
        }

        return self::$CodeStorageExceededException = new Schema(
            id: 'com.amazonaws.lambda#CodeStorageExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CodeStorageExceededException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CodeStorageExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: CodeStorageExceededException::class
        );
    }

    public static function codeVerificationFailedException(): Schema
    {
        if (isset(self::$CodeVerificationFailedException)) {
            return self::$CodeVerificationFailedException;
        }

        return self::$CodeVerificationFailedException = new Schema(
            id: 'com.amazonaws.lambda#CodeVerificationFailedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CodeVerificationFailedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CodeVerificationFailedException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: CodeVerificationFailedException::class
        );
    }

    public static function concurrency(): Schema
    {
        if (isset(self::$Concurrency)) {
            return self::$Concurrency;
        }

        return self::$Concurrency = new Schema(
            id: 'com.amazonaws.lambda#Concurrency',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#Concurrency$ReservedConcurrentExecutions', type: ShapeType::Integer, memberName: 'ReservedConcurrentExecutions', memberIndex: 0)
            ],
            targetClass: Concurrency::class
        );
    }

    public static function contextDetails(): Schema
    {
        if (isset(self::$ContextDetails)) {
            return self::$ContextDetails;
        }

        return self::$ContextDetails = new Schema(
            id: 'com.amazonaws.lambda#ContextDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ContextDetails$ReplayChildren', type: ShapeType::Boolean, memberName: 'ReplayChildren', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ContextDetails$Result', type: ShapeType::String_, memberName: 'Result', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#ContextDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 2, members: self::errorObject()->getMembers(), targetClass: ErrorObject::class)
            ],
            targetClass: ContextDetails::class
        );
    }

    public static function contextFailedDetails(): Schema
    {
        if (isset(self::$ContextFailedDetails)) {
            return self::$ContextFailedDetails;
        }

        return self::$ContextFailedDetails = new Schema(
            id: 'com.amazonaws.lambda#ContextFailedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ContextFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class)
            ],
            targetClass: ContextFailedDetails::class
        );
    }

    public static function contextOptions(): Schema
    {
        if (isset(self::$ContextOptions)) {
            return self::$ContextOptions;
        }

        return self::$ContextOptions = new Schema(
            id: 'com.amazonaws.lambda#ContextOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ContextOptions$ReplayChildren', type: ShapeType::Boolean, memberName: 'ReplayChildren', memberIndex: 0)
            ],
            targetClass: ContextOptions::class
        );
    }

    public static function contextStartedDetails(): Schema
    {
        if (isset(self::$ContextStartedDetails)) {
            return self::$ContextStartedDetails;
        }

        return self::$ContextStartedDetails = new Schema(
            id: 'com.amazonaws.lambda#ContextStartedDetails',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: ContextStartedDetails::class
        );
    }

    public static function contextSucceededDetails(): Schema
    {
        if (isset(self::$ContextSucceededDetails)) {
            return self::$ContextSucceededDetails;
        }

        return self::$ContextSucceededDetails = new Schema(
            id: 'com.amazonaws.lambda#ContextSucceededDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ContextSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, members: self::eventResult()->getMembers(), traits: [14 => true], targetClass: EventResult::class)
            ],
            targetClass: ContextSucceededDetails::class
        );
    }

    public static function cors(): Schema
    {
        if (isset(self::$Cors)) {
            return self::$Cors;
        }

        return self::$Cors = new Schema(
            id: 'com.amazonaws.lambda#Cors',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#Cors$AllowCredentials', type: ShapeType::Boolean, memberName: 'AllowCredentials', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#Cors$AllowHeaders', type: ShapeType::List_, memberName: 'AllowHeaders', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#HeadersList$member'] ??= new Schema(id: 'com.amazonaws.lambda#HeadersList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#Cors$AllowMethods', type: ShapeType::List_, memberName: 'AllowMethods', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.lambda#AllowMethodsList$member'] ??= new Schema(id: 'com.amazonaws.lambda#AllowMethodsList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#Cors$AllowOrigins', type: ShapeType::List_, memberName: 'AllowOrigins', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.lambda#AllowOriginsList$member'] ??= new Schema(id: 'com.amazonaws.lambda#AllowOriginsList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#Cors$ExposeHeaders', type: ShapeType::List_, memberName: 'ExposeHeaders', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.lambda#HeadersList$member']),
                new Schema(id: 'com.amazonaws.lambda#Cors$MaxAge', type: ShapeType::Integer, memberName: 'MaxAge', memberIndex: 5)
            ],
            targetClass: Cors::class
        );
    }

    public static function createAliasRequest(): Schema
    {
        if (isset(self::$CreateAliasRequest)) {
            return self::$CreateAliasRequest;
        }

        return self::$CreateAliasRequest = new Schema(
            id: 'com.amazonaws.lambda#CreateAliasRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateAliasRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateAliasRequest$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateAliasRequest$FunctionVersion', type: ShapeType::String_, memberName: 'FunctionVersion', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateAliasRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#CreateAliasRequest$RoutingConfig', type: ShapeType::Structure, memberName: 'RoutingConfig', memberIndex: 4, members: self::aliasRoutingConfiguration()->getMembers(), targetClass: AliasRoutingConfiguration::class)
            ],
            targetClass: CreateAliasRequest::class
        );
    }

    public static function createCapacityProviderRequest(): Schema
    {
        if (isset(self::$CreateCapacityProviderRequest)) {
            return self::$CreateCapacityProviderRequest;
        }

        return self::$CreateCapacityProviderRequest = new Schema(
            id: 'com.amazonaws.lambda#CreateCapacityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$CapacityProviderName', type: ShapeType::String_, memberName: 'CapacityProviderName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$VpcConfig', type: ShapeType::Structure, memberName: 'VpcConfig', memberIndex: 1, members: self::capacityProviderVpcConfig()->getMembers(), traits: [14 => true], targetClass: CapacityProviderVpcConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$PermissionsConfig', type: ShapeType::Structure, memberName: 'PermissionsConfig', memberIndex: 2, members: self::capacityProviderPermissionsConfig()->getMembers(), traits: [14 => true], targetClass: CapacityProviderPermissionsConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$InstanceRequirements', type: ShapeType::Structure, memberName: 'InstanceRequirements', memberIndex: 3, members: self::instanceRequirements()->getMembers(), targetClass: InstanceRequirements::class),
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$CapacityProviderScalingConfig', type: ShapeType::Structure, memberName: 'CapacityProviderScalingConfig', memberIndex: 4, members: self::capacityProviderScalingConfig()->getMembers(), targetClass: CapacityProviderScalingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$KmsKeyArn', type: ShapeType::String_, memberName: 'KmsKeyArn', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 6, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$PropagateTags', type: ShapeType::Structure, memberName: 'PropagateTags', memberIndex: 7, members: self::propagateTags()->getMembers(), targetClass: PropagateTags::class),
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderRequest$TelemetryConfig', type: ShapeType::Structure, memberName: 'TelemetryConfig', memberIndex: 8, members: [new Schema(id: 'com.amazonaws.lambda#CapacityProviderTelemetryConfig$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 0, targetClass: CapacityProviderLoggingConfig::class)], targetClass: CapacityProviderTelemetryConfig::class)
            ],
            targetClass: CreateCapacityProviderRequest::class
        );
    }

    public static function createCapacityProviderResponse(): Schema
    {
        if (isset(self::$CreateCapacityProviderResponse)) {
            return self::$CreateCapacityProviderResponse;
        }

        return self::$CreateCapacityProviderResponse = new Schema(
            id: 'com.amazonaws.lambda#CreateCapacityProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateCapacityProviderResponse$CapacityProvider', type: ShapeType::Structure, memberName: 'CapacityProvider', memberIndex: 0, members: self::capacityProvider()->getMembers(), traits: [14 => true], targetClass: CapacityProvider::class)
            ],
            targetClass: CreateCapacityProviderResponse::class
        );
    }

    public static function createCodeSigningConfigRequest(): Schema
    {
        if (isset(self::$CreateCodeSigningConfigRequest)) {
            return self::$CreateCodeSigningConfigRequest;
        }

        return self::$CreateCodeSigningConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#CreateCodeSigningConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateCodeSigningConfigRequest$AllowedPublishers', type: ShapeType::Structure, memberName: 'AllowedPublishers', memberIndex: 0, members: self::allowedPublishers()->getMembers(), traits: [14 => true], targetClass: AllowedPublishers::class),
                new Schema(id: 'com.amazonaws.lambda#CreateCodeSigningConfigRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#CreateCodeSigningConfigRequest$CodeSigningPolicies', type: ShapeType::Structure, memberName: 'CodeSigningPolicies', memberIndex: 2, members: self::codeSigningPolicies()->getMembers(), targetClass: CodeSigningPolicies::class),
                new Schema(id: 'com.amazonaws.lambda#CreateCodeSigningConfigRequest$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 3, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: CreateCodeSigningConfigRequest::class
        );
    }

    public static function createCodeSigningConfigResponse(): Schema
    {
        if (isset(self::$CreateCodeSigningConfigResponse)) {
            return self::$CreateCodeSigningConfigResponse;
        }

        return self::$CreateCodeSigningConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#CreateCodeSigningConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateCodeSigningConfigResponse$CodeSigningConfig', type: ShapeType::Structure, memberName: 'CodeSigningConfig', memberIndex: 0, members: self::codeSigningConfig()->getMembers(), traits: [14 => true], targetClass: CodeSigningConfig::class)
            ],
            targetClass: CreateCodeSigningConfigResponse::class
        );
    }

    public static function createEventSourceMappingRequest(): Schema
    {
        if (isset(self::$CreateEventSourceMappingRequest)) {
            return self::$CreateEventSourceMappingRequest;
        }

        return self::$CreateEventSourceMappingRequest = new Schema(
            id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$EventSourceArn', type: ShapeType::String_, memberName: 'EventSourceArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$Enabled', type: ShapeType::Boolean, memberName: 'Enabled', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$BatchSize', type: ShapeType::Integer, memberName: 'BatchSize', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$FilterCriteria', type: ShapeType::Structure, memberName: 'FilterCriteria', memberIndex: 4, members: [new Schema(id: 'com.amazonaws.lambda#FilterCriteria$Filters', type: ShapeType::List_, memberName: 'Filters', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FilterList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FilterList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::filter()->getMembers(), targetClass: Filter::class))], targetClass: FilterCriteria::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$KMSKeyArn', type: ShapeType::String_, memberName: 'KMSKeyArn', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$MetricsConfig', type: ShapeType::Structure, memberName: 'MetricsConfig', memberIndex: 6, members: self::eventSourceMappingMetricsConfig()->getMembers(), targetClass: EventSourceMappingMetricsConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 7, members: self::eventSourceMappingLoggingConfig()->getMembers(), targetClass: EventSourceMappingLoggingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$ScalingConfig', type: ShapeType::Structure, memberName: 'ScalingConfig', memberIndex: 8, members: self::scalingConfig()->getMembers(), targetClass: ScalingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$MaximumBatchingWindowInSeconds', type: ShapeType::Integer, memberName: 'MaximumBatchingWindowInSeconds', memberIndex: 9),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$ParallelizationFactor', type: ShapeType::Integer, memberName: 'ParallelizationFactor', memberIndex: 10),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$StartingPosition', type: ShapeType::Enum, memberName: 'StartingPosition', memberIndex: 11, targetClass: EventSourcePosition::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$StartingPositionTimestamp', type: ShapeType::Timestamp, memberName: 'StartingPositionTimestamp', memberIndex: 12),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$DestinationConfig', type: ShapeType::Structure, memberName: 'DestinationConfig', memberIndex: 13, members: [new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnSuccess', type: ShapeType::Structure, memberName: 'OnSuccess', memberIndex: 0, targetClass: OnSuccess::class), new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnFailure', type: ShapeType::Structure, memberName: 'OnFailure', memberIndex: 1, targetClass: OnFailure::class)], targetClass: DestinationConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$MaximumRecordAgeInSeconds', type: ShapeType::Integer, memberName: 'MaximumRecordAgeInSeconds', memberIndex: 14),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$BisectBatchOnFunctionError', type: ShapeType::Boolean, memberName: 'BisectBatchOnFunctionError', memberIndex: 15),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$MaximumRetryAttempts', type: ShapeType::Integer, memberName: 'MaximumRetryAttempts', memberIndex: 16),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 17, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$TumblingWindowInSeconds', type: ShapeType::Integer, memberName: 'TumblingWindowInSeconds', memberIndex: 18),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$Topics', type: ShapeType::List_, memberName: 'Topics', memberIndex: 19, listMember: SchemasMembers::$shared['com.amazonaws.lambda#Topics$member'] ??= new Schema(id: 'com.amazonaws.lambda#Topics$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$Queues', type: ShapeType::List_, memberName: 'Queues', memberIndex: 20, listMember: SchemasMembers::$shared['com.amazonaws.lambda#Queues$member'] ??= new Schema(id: 'com.amazonaws.lambda#Queues$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$SourceAccessConfigurations', type: ShapeType::List_, memberName: 'SourceAccessConfigurations', memberIndex: 21, listMember: SchemasMembers::$shared['com.amazonaws.lambda#SourceAccessConfigurations$member'] ??= new Schema(id: 'com.amazonaws.lambda#SourceAccessConfigurations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sourceAccessConfiguration()->getMembers(), targetClass: SourceAccessConfiguration::class)),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$SelfManagedEventSource', type: ShapeType::Structure, memberName: 'SelfManagedEventSource', memberIndex: 22, members: self::selfManagedEventSource()->getMembers(), targetClass: SelfManagedEventSource::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$FunctionResponseTypes', type: ShapeType::List_, memberName: 'FunctionResponseTypes', memberIndex: 23, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionResponseTypeList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionResponseTypeList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FunctionResponseType::class)),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$AmazonManagedKafkaEventSourceConfig', type: ShapeType::Structure, memberName: 'AmazonManagedKafkaEventSourceConfig', memberIndex: 24, members: [new Schema(id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig$ConsumerGroupId', type: ShapeType::String_, memberName: 'ConsumerGroupId', memberIndex: 0), new Schema(id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig$SchemaRegistryConfig', type: ShapeType::Structure, memberName: 'SchemaRegistryConfig', memberIndex: 1, targetClass: KafkaSchemaRegistryConfig::class)], targetClass: AmazonManagedKafkaEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$SelfManagedKafkaEventSourceConfig', type: ShapeType::Structure, memberName: 'SelfManagedKafkaEventSourceConfig', memberIndex: 25, members: [new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$ConsumerGroupId', type: ShapeType::String_, memberName: 'ConsumerGroupId', memberIndex: 0), new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$SchemaRegistryConfig', type: ShapeType::Structure, memberName: 'SchemaRegistryConfig', memberIndex: 1, targetClass: KafkaSchemaRegistryConfig::class), new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$ConsumptionMode', type: ShapeType::Enum, memberName: 'ConsumptionMode', memberIndex: 2, targetClass: KafkaEventSourceMappingConsumptionMode::class)], targetClass: SelfManagedKafkaEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$DocumentDBEventSourceConfig', type: ShapeType::Structure, memberName: 'DocumentDBEventSourceConfig', memberIndex: 26, members: self::documentDBEventSourceConfig()->getMembers(), targetClass: DocumentDBEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateEventSourceMappingRequest$ProvisionedPollerConfig', type: ShapeType::Structure, memberName: 'ProvisionedPollerConfig', memberIndex: 27, members: self::provisionedPollerConfig()->getMembers(), targetClass: ProvisionedPollerConfig::class)
            ],
            targetClass: CreateEventSourceMappingRequest::class
        );
    }

    public static function createFunctionRequest(): Schema
    {
        if (isset(self::$CreateFunctionRequest)) {
            return self::$CreateFunctionRequest;
        }

        return self::$CreateFunctionRequest = new Schema(
            id: 'com.amazonaws.lambda#CreateFunctionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Role', type: ShapeType::String_, memberName: 'Role', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Code', type: ShapeType::Structure, memberName: 'Code', memberIndex: 2, members: self::functionCode()->getMembers(), traits: [14 => true], targetClass: FunctionCode::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Runtime', type: ShapeType::Enum, memberName: 'Runtime', memberIndex: 3, targetClass: Runtime::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Handler', type: ShapeType::String_, memberName: 'Handler', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Timeout', type: ShapeType::Integer, memberName: 'Timeout', memberIndex: 6),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$MemorySize', type: ShapeType::Integer, memberName: 'MemorySize', memberIndex: 7),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Publish', type: ShapeType::Boolean, memberName: 'Publish', memberIndex: 8),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$PublishTo', type: ShapeType::Enum, memberName: 'PublishTo', memberIndex: 9, targetClass: FunctionVersionLatestPublished::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$VpcConfig', type: ShapeType::Structure, memberName: 'VpcConfig', memberIndex: 10, members: self::vpcConfig()->getMembers(), targetClass: VpcConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$PackageType', type: ShapeType::Enum, memberName: 'PackageType', memberIndex: 11, targetClass: PackageType::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$DeadLetterConfig', type: ShapeType::Structure, memberName: 'DeadLetterConfig', memberIndex: 12, members: self::deadLetterConfig()->getMembers(), targetClass: DeadLetterConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Environment', type: ShapeType::Structure, memberName: 'Environment', memberIndex: 13, members: self::environment()->getMembers(), targetClass: Environment::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$KMSKeyArn', type: ShapeType::String_, memberName: 'KMSKeyArn', memberIndex: 14),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$TracingConfig', type: ShapeType::Structure, memberName: 'TracingConfig', memberIndex: 15, members: self::tracingConfig()->getMembers(), targetClass: TracingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 16, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Layers', type: ShapeType::List_, memberName: 'Layers', memberIndex: 17, listMember: SchemasMembers::$shared['com.amazonaws.lambda#LayerList$member'] ??= new Schema(id: 'com.amazonaws.lambda#LayerList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$FileSystemConfigs', type: ShapeType::List_, memberName: 'FileSystemConfigs', memberIndex: 18, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FileSystemConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FileSystemConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::fileSystemConfig()->getMembers(), targetClass: FileSystemConfig::class)),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 19),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$ImageConfig', type: ShapeType::Structure, memberName: 'ImageConfig', memberIndex: 20, members: self::imageConfig()->getMembers(), targetClass: ImageConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$Architectures', type: ShapeType::List_, memberName: 'Architectures', memberIndex: 21, listMember: SchemasMembers::$shared['com.amazonaws.lambda#ArchitecturesList$member'] ??= new Schema(id: 'com.amazonaws.lambda#ArchitecturesList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Architecture::class)),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$EphemeralStorage', type: ShapeType::Structure, memberName: 'EphemeralStorage', memberIndex: 22, members: self::ephemeralStorage()->getMembers(), targetClass: EphemeralStorage::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$SnapStart', type: ShapeType::Structure, memberName: 'SnapStart', memberIndex: 23, members: self::snapStart()->getMembers(), targetClass: SnapStart::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 24, members: self::loggingConfig()->getMembers(), targetClass: LoggingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$TenancyConfig', type: ShapeType::Structure, memberName: 'TenancyConfig', memberIndex: 25, members: self::tenancyConfig()->getMembers(), targetClass: TenancyConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$CapacityProviderConfig', type: ShapeType::Structure, memberName: 'CapacityProviderConfig', memberIndex: 26, members: [new Schema(id: 'com.amazonaws.lambda#CapacityProviderConfig$LambdaManagedInstancesCapacityProviderConfig', type: ShapeType::Structure, memberName: 'LambdaManagedInstancesCapacityProviderConfig', memberIndex: 0, traits: [14 => true], targetClass: LambdaManagedInstancesCapacityProviderConfig::class)], targetClass: CapacityProviderConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$DurableConfig', type: ShapeType::Structure, memberName: 'DurableConfig', memberIndex: 27, members: self::durableConfig()->getMembers(), targetClass: DurableConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$RuntimeConfig', type: ShapeType::Structure, memberName: 'RuntimeConfig', memberIndex: 28, members: self::functionRuntimeConfig()->getMembers(), targetClass: FunctionRuntimeConfig::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionRequest$AcceleratorConfig', type: ShapeType::Structure, memberName: 'AcceleratorConfig', memberIndex: 29, members: self::acceleratorConfig()->getMembers(), targetClass: AcceleratorConfig::class)
            ],
            targetClass: CreateFunctionRequest::class
        );
    }

    public static function createFunctionUrlConfigRequest(): Schema
    {
        if (isset(self::$CreateFunctionUrlConfigRequest)) {
            return self::$CreateFunctionUrlConfigRequest;
        }

        return self::$CreateFunctionUrlConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#CreateFunctionUrlConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigRequest$AuthType', type: ShapeType::Enum, memberName: 'AuthType', memberIndex: 1, traits: [14 => true], targetClass: FunctionUrlAuthType::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 2, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigRequest$Cors', type: ShapeType::Structure, memberName: 'Cors', memberIndex: 3, members: self::cors()->getMembers(), targetClass: Cors::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigRequest$InvokeMode', type: ShapeType::Enum, memberName: 'InvokeMode', memberIndex: 4, targetClass: InvokeMode::class)
            ],
            targetClass: CreateFunctionUrlConfigRequest::class
        );
    }

    public static function createFunctionUrlConfigResponse(): Schema
    {
        if (isset(self::$CreateFunctionUrlConfigResponse)) {
            return self::$CreateFunctionUrlConfigResponse;
        }

        return self::$CreateFunctionUrlConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#CreateFunctionUrlConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigResponse$FunctionUrl', type: ShapeType::String_, memberName: 'FunctionUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigResponse$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigResponse$AuthType', type: ShapeType::Enum, memberName: 'AuthType', memberIndex: 2, traits: [14 => true], targetClass: FunctionUrlAuthType::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigResponse$CreationTime', type: ShapeType::String_, memberName: 'CreationTime', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigResponse$Cors', type: ShapeType::Structure, memberName: 'Cors', memberIndex: 4, members: self::cors()->getMembers(), targetClass: Cors::class),
                new Schema(id: 'com.amazonaws.lambda#CreateFunctionUrlConfigResponse$InvokeMode', type: ShapeType::Enum, memberName: 'InvokeMode', memberIndex: 5, targetClass: InvokeMode::class)
            ],
            targetClass: CreateFunctionUrlConfigResponse::class
        );
    }

    public static function createLayerRequest(): Schema
    {
        if (isset(self::$CreateLayerRequest)) {
            return self::$CreateLayerRequest;
        }

        return self::$CreateLayerRequest = new Schema(
            id: 'com.amazonaws.lambda#CreateLayerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateLayerRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerRequest$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 2, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: CreateLayerRequest::class
        );
    }

    public static function createLayerResponse(): Schema
    {
        if (isset(self::$CreateLayerResponse)) {
            return self::$CreateLayerResponse;
        }

        return self::$CreateLayerResponse = new Schema(
            id: 'com.amazonaws.lambda#CreateLayerResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$LayerArn', type: ShapeType::String_, memberName: 'LayerArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 3, targetClass: LayerState::class),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$StateReason', type: ShapeType::String_, memberName: 'StateReason', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$StateReasonCode', type: ShapeType::Enum, memberName: 'StateReasonCode', memberIndex: 6, targetClass: LayerStateReasonCode::class),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$LastUpdateStatus', type: ShapeType::Enum, memberName: 'LastUpdateStatus', memberIndex: 7, targetClass: LastUpdateStatus::class),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$LastUpdateStatusReason', type: ShapeType::String_, memberName: 'LastUpdateStatusReason', memberIndex: 8),
                new Schema(id: 'com.amazonaws.lambda#CreateLayerResponse$LastUpdateStatusReasonCode', type: ShapeType::Enum, memberName: 'LastUpdateStatusReasonCode', memberIndex: 9, targetClass: LayerLastUpdateStatusReasonCode::class)
            ],
            targetClass: CreateLayerResponse::class
        );
    }

    public static function deadLetterConfig(): Schema
    {
        if (isset(self::$DeadLetterConfig)) {
            return self::$DeadLetterConfig;
        }

        return self::$DeadLetterConfig = new Schema(
            id: 'com.amazonaws.lambda#DeadLetterConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeadLetterConfig$TargetArn', type: ShapeType::String_, memberName: 'TargetArn', memberIndex: 0)
            ],
            targetClass: DeadLetterConfig::class
        );
    }

    public static function deleteAliasRequest(): Schema
    {
        if (isset(self::$DeleteAliasRequest)) {
            return self::$DeleteAliasRequest;
        }

        return self::$DeleteAliasRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteAliasRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteAliasRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DeleteAliasRequest$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteAliasRequest::class
        );
    }

    public static function deleteCapacityProviderRequest(): Schema
    {
        if (isset(self::$DeleteCapacityProviderRequest)) {
            return self::$DeleteCapacityProviderRequest;
        }

        return self::$DeleteCapacityProviderRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteCapacityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteCapacityProviderRequest$CapacityProviderName', type: ShapeType::String_, memberName: 'CapacityProviderName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteCapacityProviderRequest::class
        );
    }

    public static function deleteCapacityProviderResponse(): Schema
    {
        if (isset(self::$DeleteCapacityProviderResponse)) {
            return self::$DeleteCapacityProviderResponse;
        }

        return self::$DeleteCapacityProviderResponse = new Schema(
            id: 'com.amazonaws.lambda#DeleteCapacityProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteCapacityProviderResponse$CapacityProvider', type: ShapeType::Structure, memberName: 'CapacityProvider', memberIndex: 0, members: self::capacityProvider()->getMembers(), traits: [14 => true], targetClass: CapacityProvider::class)
            ],
            targetClass: DeleteCapacityProviderResponse::class
        );
    }

    public static function deleteCodeSigningConfigRequest(): Schema
    {
        if (isset(self::$DeleteCodeSigningConfigRequest)) {
            return self::$DeleteCodeSigningConfigRequest;
        }

        return self::$DeleteCodeSigningConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteCodeSigningConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteCodeSigningConfigRequest$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteCodeSigningConfigRequest::class
        );
    }

    public static function deleteCodeSigningConfigResponse(): Schema
    {
        if (isset(self::$DeleteCodeSigningConfigResponse)) {
            return self::$DeleteCodeSigningConfigResponse;
        }

        return self::$DeleteCodeSigningConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#DeleteCodeSigningConfigResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteCodeSigningConfigResponse::class
        );
    }

    public static function deleteDurableExecutionRequest(): Schema
    {
        if (isset(self::$DeleteDurableExecutionRequest)) {
            return self::$DeleteDurableExecutionRequest;
        }

        return self::$DeleteDurableExecutionRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteDurableExecutionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteDurableExecutionRequest$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteDurableExecutionRequest::class
        );
    }

    public static function deleteDurableExecutionResponse(): Schema
    {
        if (isset(self::$DeleteDurableExecutionResponse)) {
            return self::$DeleteDurableExecutionResponse;
        }

        return self::$DeleteDurableExecutionResponse = new Schema(
            id: 'com.amazonaws.lambda#DeleteDurableExecutionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteDurableExecutionResponse$DeletionRequestTimestamp', type: ShapeType::Timestamp, memberName: 'DeletionRequestTimestamp', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteDurableExecutionResponse::class
        );
    }

    public static function deleteEventSourceMappingRequest(): Schema
    {
        if (isset(self::$DeleteEventSourceMappingRequest)) {
            return self::$DeleteEventSourceMappingRequest;
        }

        return self::$DeleteEventSourceMappingRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteEventSourceMappingRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteEventSourceMappingRequest$UUID', type: ShapeType::String_, memberName: 'UUID', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteEventSourceMappingRequest::class
        );
    }

    public static function deleteFunctionCodeSigningConfigRequest(): Schema
    {
        if (isset(self::$DeleteFunctionCodeSigningConfigRequest)) {
            return self::$DeleteFunctionCodeSigningConfigRequest;
        }

        return self::$DeleteFunctionCodeSigningConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteFunctionCodeSigningConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionCodeSigningConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteFunctionCodeSigningConfigRequest::class
        );
    }

    public static function deleteFunctionConcurrencyRequest(): Schema
    {
        if (isset(self::$DeleteFunctionConcurrencyRequest)) {
            return self::$DeleteFunctionConcurrencyRequest;
        }

        return self::$DeleteFunctionConcurrencyRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteFunctionConcurrencyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionConcurrencyRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteFunctionConcurrencyRequest::class
        );
    }

    public static function deleteFunctionEventInvokeConfigRequest(): Schema
    {
        if (isset(self::$DeleteFunctionEventInvokeConfigRequest)) {
            return self::$DeleteFunctionEventInvokeConfigRequest;
        }

        return self::$DeleteFunctionEventInvokeConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteFunctionEventInvokeConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionEventInvokeConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionEventInvokeConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: DeleteFunctionEventInvokeConfigRequest::class
        );
    }

    public static function deleteFunctionRequest(): Schema
    {
        if (isset(self::$DeleteFunctionRequest)) {
            return self::$DeleteFunctionRequest;
        }

        return self::$DeleteFunctionRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteFunctionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: DeleteFunctionRequest::class
        );
    }

    public static function deleteFunctionResponse(): Schema
    {
        if (isset(self::$DeleteFunctionResponse)) {
            return self::$DeleteFunctionResponse;
        }

        return self::$DeleteFunctionResponse = new Schema(
            id: 'com.amazonaws.lambda#DeleteFunctionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionResponse$StatusCode', type: ShapeType::Integer, memberName: 'StatusCode', memberIndex: 0, traits: [11 => true])
            ],
            targetClass: DeleteFunctionResponse::class
        );
    }

    public static function deleteFunctionUrlConfigRequest(): Schema
    {
        if (isset(self::$DeleteFunctionUrlConfigRequest)) {
            return self::$DeleteFunctionUrlConfigRequest;
        }

        return self::$DeleteFunctionUrlConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteFunctionUrlConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionUrlConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DeleteFunctionUrlConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: DeleteFunctionUrlConfigRequest::class
        );
    }

    public static function deleteLayerRequest(): Schema
    {
        if (isset(self::$DeleteLayerRequest)) {
            return self::$DeleteLayerRequest;
        }

        return self::$DeleteLayerRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteLayerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteLayerRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteLayerRequest::class
        );
    }

    public static function deleteLayerResponse(): Schema
    {
        if (isset(self::$DeleteLayerResponse)) {
            return self::$DeleteLayerResponse;
        }

        return self::$DeleteLayerResponse = new Schema(
            id: 'com.amazonaws.lambda#DeleteLayerResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteLayerResponse$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#DeleteLayerResponse$LayerArn', type: ShapeType::String_, memberName: 'LayerArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#DeleteLayerResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#DeleteLayerResponse$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 3, targetClass: LayerState::class),
                new Schema(id: 'com.amazonaws.lambda#DeleteLayerResponse$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 4)
            ],
            targetClass: DeleteLayerResponse::class
        );
    }

    public static function deleteLayerVersionRequest(): Schema
    {
        if (isset(self::$DeleteLayerVersionRequest)) {
            return self::$DeleteLayerVersionRequest;
        }

        return self::$DeleteLayerVersionRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteLayerVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteLayerVersionRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DeleteLayerVersionRequest$VersionNumber', type: ShapeType::Long, memberName: 'VersionNumber', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteLayerVersionRequest::class
        );
    }

    public static function deleteProvisionedConcurrencyConfigRequest(): Schema
    {
        if (isset(self::$DeleteProvisionedConcurrencyConfigRequest)) {
            return self::$DeleteProvisionedConcurrencyConfigRequest;
        }

        return self::$DeleteProvisionedConcurrencyConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteProvisionedConcurrencyConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteProvisionedConcurrencyConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DeleteProvisionedConcurrencyConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier', 14 => true])
            ],
            targetClass: DeleteProvisionedConcurrencyConfigRequest::class
        );
    }

    public static function deleteResourcePolicyRequest(): Schema
    {
        if (isset(self::$DeleteResourcePolicyRequest)) {
            return self::$DeleteResourcePolicyRequest;
        }

        return self::$DeleteResourcePolicyRequest = new Schema(
            id: 'com.amazonaws.lambda#DeleteResourcePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DeleteResourcePolicyRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DeleteResourcePolicyRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 1, traits: [9 => 'RevisionId'])
            ],
            targetClass: DeleteResourcePolicyRequest::class
        );
    }

    public static function destinationConfig(): Schema
    {
        if (isset(self::$DestinationConfig)) {
            return self::$DestinationConfig;
        }

        return self::$DestinationConfig = new Schema(
            id: 'com.amazonaws.lambda#DestinationConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnSuccess', type: ShapeType::Structure, memberName: 'OnSuccess', memberIndex: 0, members: self::onSuccess()->getMembers(), targetClass: OnSuccess::class),
                new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnFailure', type: ShapeType::Structure, memberName: 'OnFailure', memberIndex: 1, members: self::onFailure()->getMembers(), targetClass: OnFailure::class)
            ],
            targetClass: DestinationConfig::class
        );
    }

    public static function documentDBEventSourceConfig(): Schema
    {
        if (isset(self::$DocumentDBEventSourceConfig)) {
            return self::$DocumentDBEventSourceConfig;
        }

        return self::$DocumentDBEventSourceConfig = new Schema(
            id: 'com.amazonaws.lambda#DocumentDBEventSourceConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DocumentDBEventSourceConfig$DatabaseName', type: ShapeType::String_, memberName: 'DatabaseName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#DocumentDBEventSourceConfig$CollectionName', type: ShapeType::String_, memberName: 'CollectionName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#DocumentDBEventSourceConfig$FullDocument', type: ShapeType::Enum, memberName: 'FullDocument', memberIndex: 2, targetClass: FullDocument::class)
            ],
            targetClass: DocumentDBEventSourceConfig::class
        );
    }

    public static function durableConfig(): Schema
    {
        if (isset(self::$DurableConfig)) {
            return self::$DurableConfig;
        }

        return self::$DurableConfig = new Schema(
            id: 'com.amazonaws.lambda#DurableConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DurableConfig$KMSKeyArn', type: ShapeType::String_, memberName: 'KMSKeyArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#DurableConfig$RetentionPeriodInDays', type: ShapeType::Integer, memberName: 'RetentionPeriodInDays', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#DurableConfig$ExecutionTimeout', type: ShapeType::Integer, memberName: 'ExecutionTimeout', memberIndex: 2)
            ],
            targetClass: DurableConfig::class
        );
    }

    public static function durableExecutionAlreadyStartedException(): Schema
    {
        if (isset(self::$DurableExecutionAlreadyStartedException)) {
            return self::$DurableExecutionAlreadyStartedException;
        }

        return self::$DurableExecutionAlreadyStartedException = new Schema(
            id: 'com.amazonaws.lambda#DurableExecutionAlreadyStartedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionAlreadyStartedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionAlreadyStartedException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: DurableExecutionAlreadyStartedException::class
        );
    }

    public static function durableExecutionJob(): Schema
    {
        if (isset(self::$DurableExecutionJob)) {
            return self::$DurableExecutionJob;
        }

        return self::$DurableExecutionJob = new Schema(
            id: 'com.amazonaws.lambda#DurableExecutionJob',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionJob$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionJob$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 1, traits: [14 => true], targetClass: DurableExecutionJobStatus::class),
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionJob$JobType', type: ShapeType::Enum, memberName: 'JobType', memberIndex: 2, traits: [14 => true], targetClass: DurableExecutionJobType::class),
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionJob$StartTimestamp', type: ShapeType::Timestamp, memberName: 'StartTimestamp', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionJob$DryRun', type: ShapeType::Boolean, memberName: 'DryRun', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionJob$EndTimestamp', type: ShapeType::Timestamp, memberName: 'EndTimestamp', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#DurableExecutionJob$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 6)
            ],
            targetClass: DurableExecutionJob::class
        );
    }

    public static function eC2AccessDeniedException(): Schema
    {
        if (isset(self::$EC2AccessDeniedException)) {
            return self::$EC2AccessDeniedException;
        }

        return self::$EC2AccessDeniedException = new Schema(
            id: 'com.amazonaws.lambda#EC2AccessDeniedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EC2AccessDeniedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EC2AccessDeniedException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: EC2AccessDeniedException::class
        );
    }

    public static function eC2ThrottledException(): Schema
    {
        if (isset(self::$EC2ThrottledException)) {
            return self::$EC2ThrottledException;
        }

        return self::$EC2ThrottledException = new Schema(
            id: 'com.amazonaws.lambda#EC2ThrottledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EC2ThrottledException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EC2ThrottledException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: EC2ThrottledException::class
        );
    }

    public static function eC2UnexpectedException(): Schema
    {
        if (isset(self::$EC2UnexpectedException)) {
            return self::$EC2UnexpectedException;
        }

        return self::$EC2UnexpectedException = new Schema(
            id: 'com.amazonaws.lambda#EC2UnexpectedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EC2UnexpectedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EC2UnexpectedException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#EC2UnexpectedException$EC2ErrorCode', type: ShapeType::String_, memberName: 'EC2ErrorCode', memberIndex: 2)
            ], traits: [23 => 'server'],
            targetClass: EC2UnexpectedException::class
        );
    }

    public static function eFSIOException(): Schema
    {
        if (isset(self::$EFSIOException)) {
            return self::$EFSIOException;
        }

        return self::$EFSIOException = new Schema(
            id: 'com.amazonaws.lambda#EFSIOException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EFSIOException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EFSIOException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: EFSIOException::class
        );
    }

    public static function eFSMountConnectivityException(): Schema
    {
        if (isset(self::$EFSMountConnectivityException)) {
            return self::$EFSMountConnectivityException;
        }

        return self::$EFSMountConnectivityException = new Schema(
            id: 'com.amazonaws.lambda#EFSMountConnectivityException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EFSMountConnectivityException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EFSMountConnectivityException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: EFSMountConnectivityException::class
        );
    }

    public static function eFSMountFailureException(): Schema
    {
        if (isset(self::$EFSMountFailureException)) {
            return self::$EFSMountFailureException;
        }

        return self::$EFSMountFailureException = new Schema(
            id: 'com.amazonaws.lambda#EFSMountFailureException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EFSMountFailureException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EFSMountFailureException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: EFSMountFailureException::class
        );
    }

    public static function eFSMountTimeoutException(): Schema
    {
        if (isset(self::$EFSMountTimeoutException)) {
            return self::$EFSMountTimeoutException;
        }

        return self::$EFSMountTimeoutException = new Schema(
            id: 'com.amazonaws.lambda#EFSMountTimeoutException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EFSMountTimeoutException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EFSMountTimeoutException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: EFSMountTimeoutException::class
        );
    }

    public static function eNILimitReachedException(): Schema
    {
        if (isset(self::$ENILimitReachedException)) {
            return self::$ENILimitReachedException;
        }

        return self::$ENILimitReachedException = new Schema(
            id: 'com.amazonaws.lambda#ENILimitReachedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ENILimitReachedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ENILimitReachedException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: ENILimitReachedException::class
        );
    }

    public static function eNINotReadyException(): Schema
    {
        if (isset(self::$ENINotReadyException)) {
            return self::$ENINotReadyException;
        }

        return self::$ENINotReadyException = new Schema(
            id: 'com.amazonaws.lambda#ENINotReadyException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ENINotReadyException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ENINotReadyException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: ENINotReadyException::class
        );
    }

    public static function environment(): Schema
    {
        if (isset(self::$Environment)) {
            return self::$Environment;
        }

        return self::$Environment = new Schema(
            id: 'com.amazonaws.lambda#Environment',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#Environment$Variables', type: ShapeType::Map, memberName: 'Variables', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#EnvironmentVariables$key'] ??= new Schema(id: 'com.amazonaws.lambda#EnvironmentVariables$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [20 => true]), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#EnvironmentVariables$value'] ??= new Schema(id: 'com.amazonaws.lambda#EnvironmentVariables$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [20 => true]), traits: [20 => true])
            ],
            targetClass: Environment::class
        );
    }

    public static function environmentError(): Schema
    {
        if (isset(self::$EnvironmentError)) {
            return self::$EnvironmentError;
        }

        return self::$EnvironmentError = new Schema(
            id: 'com.amazonaws.lambda#EnvironmentError',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EnvironmentError$ErrorCode', type: ShapeType::String_, memberName: 'ErrorCode', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EnvironmentError$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1, traits: [20 => true])
            ],
            targetClass: EnvironmentError::class
        );
    }

    public static function environmentResponse(): Schema
    {
        if (isset(self::$EnvironmentResponse)) {
            return self::$EnvironmentResponse;
        }

        return self::$EnvironmentResponse = new Schema(
            id: 'com.amazonaws.lambda#EnvironmentResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EnvironmentResponse$Variables', type: ShapeType::Map, memberName: 'Variables', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#EnvironmentVariables$key'] ??= new Schema(id: 'com.amazonaws.lambda#EnvironmentVariables$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [20 => true]), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#EnvironmentVariables$value'] ??= new Schema(id: 'com.amazonaws.lambda#EnvironmentVariables$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1, traits: [20 => true]), traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#EnvironmentResponse$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 1, members: self::environmentError()->getMembers(), targetClass: EnvironmentError::class)
            ],
            targetClass: EnvironmentResponse::class
        );
    }

    public static function ephemeralStorage(): Schema
    {
        if (isset(self::$EphemeralStorage)) {
            return self::$EphemeralStorage;
        }

        return self::$EphemeralStorage = new Schema(
            id: 'com.amazonaws.lambda#EphemeralStorage',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EphemeralStorage$Size', type: ShapeType::Integer, memberName: 'Size', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: EphemeralStorage::class
        );
    }

    public static function errorObject(): Schema
    {
        if (isset(self::$ErrorObject)) {
            return self::$ErrorObject;
        }

        return self::$ErrorObject = new Schema(
            id: 'com.amazonaws.lambda#ErrorObject',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ErrorObject$ErrorMessage', type: ShapeType::String_, memberName: 'ErrorMessage', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#ErrorObject$ErrorType', type: ShapeType::String_, memberName: 'ErrorType', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#ErrorObject$ErrorData', type: ShapeType::String_, memberName: 'ErrorData', memberIndex: 2, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#ErrorObject$StackTrace', type: ShapeType::List_, memberName: 'StackTrace', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.lambda#StackTraceEntries$member'] ??= new Schema(id: 'com.amazonaws.lambda#StackTraceEntries$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [20 => true]))
            ],
            targetClass: ErrorObject::class
        );
    }

    public static function event(): Schema
    {
        if (isset(self::$Event)) {
            return self::$Event;
        }

        return self::$Event = new Schema(
            id: 'com.amazonaws.lambda#Event',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#Event$EventId', type: ShapeType::Integer, memberName: 'EventId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#Event$EventType', type: ShapeType::Enum, memberName: 'EventType', memberIndex: 1, targetClass: EventType::class),
                new Schema(id: 'com.amazonaws.lambda#Event$SubType', type: ShapeType::String_, memberName: 'SubType', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#Event$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#Event$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#Event$EventTimestamp', type: ShapeType::Timestamp, memberName: 'EventTimestamp', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#Event$ParentId', type: ShapeType::String_, memberName: 'ParentId', memberIndex: 6),
                new Schema(id: 'com.amazonaws.lambda#Event$ExecutionStartedDetails', type: ShapeType::Structure, memberName: 'ExecutionStartedDetails', memberIndex: 7, members: self::executionStartedDetails()->getMembers(), targetClass: ExecutionStartedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ExecutionSucceededDetails', type: ShapeType::Structure, memberName: 'ExecutionSucceededDetails', memberIndex: 8, members: [new Schema(id: 'com.amazonaws.lambda#ExecutionSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, traits: [14 => true], targetClass: EventResult::class)], targetClass: ExecutionSucceededDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ExecutionFailedDetails', type: ShapeType::Structure, memberName: 'ExecutionFailedDetails', memberIndex: 9, members: [new Schema(id: 'com.amazonaws.lambda#ExecutionFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class)], targetClass: ExecutionFailedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ExecutionTimedOutDetails', type: ShapeType::Structure, memberName: 'ExecutionTimedOutDetails', memberIndex: 10, members: [new Schema(id: 'com.amazonaws.lambda#ExecutionTimedOutDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, targetClass: EventError::class)], targetClass: ExecutionTimedOutDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ExecutionStoppedDetails', type: ShapeType::Structure, memberName: 'ExecutionStoppedDetails', memberIndex: 11, members: [new Schema(id: 'com.amazonaws.lambda#ExecutionStoppedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class)], targetClass: ExecutionStoppedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ContextStartedDetails', type: ShapeType::Structure, memberName: 'ContextStartedDetails', memberIndex: 12, targetClass: ContextStartedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ContextSucceededDetails', type: ShapeType::Structure, memberName: 'ContextSucceededDetails', memberIndex: 13, members: [new Schema(id: 'com.amazonaws.lambda#ContextSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, traits: [14 => true], targetClass: EventResult::class)], targetClass: ContextSucceededDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ContextFailedDetails', type: ShapeType::Structure, memberName: 'ContextFailedDetails', memberIndex: 14, members: [new Schema(id: 'com.amazonaws.lambda#ContextFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class)], targetClass: ContextFailedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$WaitStartedDetails', type: ShapeType::Structure, memberName: 'WaitStartedDetails', memberIndex: 15, members: self::waitStartedDetails()->getMembers(), targetClass: WaitStartedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$WaitSucceededDetails', type: ShapeType::Structure, memberName: 'WaitSucceededDetails', memberIndex: 16, members: self::waitSucceededDetails()->getMembers(), targetClass: WaitSucceededDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$WaitCancelledDetails', type: ShapeType::Structure, memberName: 'WaitCancelledDetails', memberIndex: 17, members: [new Schema(id: 'com.amazonaws.lambda#WaitCancelledDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, targetClass: EventError::class)], targetClass: WaitCancelledDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$StepStartedDetails', type: ShapeType::Structure, memberName: 'StepStartedDetails', memberIndex: 18, targetClass: StepStartedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$StepSucceededDetails', type: ShapeType::Structure, memberName: 'StepSucceededDetails', memberIndex: 19, members: [new Schema(id: 'com.amazonaws.lambda#StepSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, traits: [14 => true], targetClass: EventResult::class), new Schema(id: 'com.amazonaws.lambda#StepSucceededDetails$RetryDetails', type: ShapeType::Structure, memberName: 'RetryDetails', memberIndex: 1, traits: [14 => true], targetClass: RetryDetails::class)], targetClass: StepSucceededDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$StepFailedDetails', type: ShapeType::Structure, memberName: 'StepFailedDetails', memberIndex: 20, members: [new Schema(id: 'com.amazonaws.lambda#StepFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class), new Schema(id: 'com.amazonaws.lambda#StepFailedDetails$RetryDetails', type: ShapeType::Structure, memberName: 'RetryDetails', memberIndex: 1, traits: [14 => true], targetClass: RetryDetails::class)], targetClass: StepFailedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeStartedDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeStartedDetails', memberIndex: 21, members: self::chainedInvokeStartedDetails()->getMembers(), targetClass: ChainedInvokeStartedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeSucceededDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeSucceededDetails', memberIndex: 22, members: [new Schema(id: 'com.amazonaws.lambda#ChainedInvokeSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, traits: [14 => true], targetClass: EventResult::class)], targetClass: ChainedInvokeSucceededDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeFailedDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeFailedDetails', memberIndex: 23, members: [new Schema(id: 'com.amazonaws.lambda#ChainedInvokeFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class)], targetClass: ChainedInvokeFailedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeTimedOutDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeTimedOutDetails', memberIndex: 24, members: [new Schema(id: 'com.amazonaws.lambda#ChainedInvokeTimedOutDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class)], targetClass: ChainedInvokeTimedOutDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeStoppedDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeStoppedDetails', memberIndex: 25, members: [new Schema(id: 'com.amazonaws.lambda#ChainedInvokeStoppedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class)], targetClass: ChainedInvokeStoppedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$CallbackStartedDetails', type: ShapeType::Structure, memberName: 'CallbackStartedDetails', memberIndex: 26, members: self::callbackStartedDetails()->getMembers(), targetClass: CallbackStartedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$CallbackSucceededDetails', type: ShapeType::Structure, memberName: 'CallbackSucceededDetails', memberIndex: 27, members: [new Schema(id: 'com.amazonaws.lambda#CallbackSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, traits: [14 => true], targetClass: EventResult::class)], targetClass: CallbackSucceededDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$CallbackFailedDetails', type: ShapeType::Structure, memberName: 'CallbackFailedDetails', memberIndex: 28, members: [new Schema(id: 'com.amazonaws.lambda#CallbackFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class)], targetClass: CallbackFailedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$CallbackTimedOutDetails', type: ShapeType::Structure, memberName: 'CallbackTimedOutDetails', memberIndex: 29, members: [new Schema(id: 'com.amazonaws.lambda#CallbackTimedOutDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, traits: [14 => true], targetClass: EventError::class)], targetClass: CallbackTimedOutDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$InvocationCompletedDetails', type: ShapeType::Structure, memberName: 'InvocationCompletedDetails', memberIndex: 30, members: self::invocationCompletedDetails()->getMembers(), targetClass: InvocationCompletedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ExecutionPausedDetails', type: ShapeType::Structure, memberName: 'ExecutionPausedDetails', memberIndex: 31, members: self::executionPausedDetails()->getMembers(), targetClass: ExecutionPausedDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Event$ExecutionResumedDetails', type: ShapeType::Structure, memberName: 'ExecutionResumedDetails', memberIndex: 32, members: self::executionResumedDetails()->getMembers(), targetClass: ExecutionResumedDetails::class)
            ],
            targetClass: Event::class
        );
    }

    public static function eventError(): Schema
    {
        if (isset(self::$EventError)) {
            return self::$EventError;
        }

        return self::$EventError = new Schema(
            id: 'com.amazonaws.lambda#EventError',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EventError$Payload', type: ShapeType::Structure, memberName: 'Payload', memberIndex: 0, members: self::errorObject()->getMembers(), targetClass: ErrorObject::class),
                new Schema(id: 'com.amazonaws.lambda#EventError$Truncated', type: ShapeType::Boolean, memberName: 'Truncated', memberIndex: 1)
            ],
            targetClass: EventError::class
        );
    }

    public static function eventInput(): Schema
    {
        if (isset(self::$EventInput)) {
            return self::$EventInput;
        }

        return self::$EventInput = new Schema(
            id: 'com.amazonaws.lambda#EventInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EventInput$Payload', type: ShapeType::String_, memberName: 'Payload', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#EventInput$Truncated', type: ShapeType::Boolean, memberName: 'Truncated', memberIndex: 1)
            ],
            targetClass: EventInput::class
        );
    }

    public static function eventPauseReason(): Schema
    {
        if (isset(self::$EventPauseReason)) {
            return self::$EventPauseReason;
        }

        return self::$EventPauseReason = new Schema(
            id: 'com.amazonaws.lambda#EventPauseReason',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EventPauseReason$Payload', type: ShapeType::String_, memberName: 'Payload', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#EventPauseReason$Truncated', type: ShapeType::Boolean, memberName: 'Truncated', memberIndex: 1)
            ],
            targetClass: EventPauseReason::class
        );
    }

    public static function eventResult(): Schema
    {
        if (isset(self::$EventResult)) {
            return self::$EventResult;
        }

        return self::$EventResult = new Schema(
            id: 'com.amazonaws.lambda#EventResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EventResult$Payload', type: ShapeType::String_, memberName: 'Payload', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#EventResult$Truncated', type: ShapeType::Boolean, memberName: 'Truncated', memberIndex: 1)
            ],
            targetClass: EventResult::class
        );
    }

    public static function eventResumeReason(): Schema
    {
        if (isset(self::$EventResumeReason)) {
            return self::$EventResumeReason;
        }

        return self::$EventResumeReason = new Schema(
            id: 'com.amazonaws.lambda#EventResumeReason',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EventResumeReason$Payload', type: ShapeType::String_, memberName: 'Payload', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#EventResumeReason$Truncated', type: ShapeType::Boolean, memberName: 'Truncated', memberIndex: 1)
            ],
            targetClass: EventResumeReason::class
        );
    }

    public static function eventSourceMappingConfiguration(): Schema
    {
        if (isset(self::$EventSourceMappingConfiguration)) {
            return self::$EventSourceMappingConfiguration;
        }

        return self::$EventSourceMappingConfiguration = new Schema(
            id: 'com.amazonaws.lambda#EventSourceMappingConfiguration',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$UUID', type: ShapeType::String_, memberName: 'UUID', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$StartingPosition', type: ShapeType::Enum, memberName: 'StartingPosition', memberIndex: 1, targetClass: EventSourcePosition::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$StartingPositionTimestamp', type: ShapeType::Timestamp, memberName: 'StartingPositionTimestamp', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$BatchSize', type: ShapeType::Integer, memberName: 'BatchSize', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$MaximumBatchingWindowInSeconds', type: ShapeType::Integer, memberName: 'MaximumBatchingWindowInSeconds', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$ParallelizationFactor', type: ShapeType::Integer, memberName: 'ParallelizationFactor', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$EventSourceArn', type: ShapeType::String_, memberName: 'EventSourceArn', memberIndex: 6),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$FilterCriteria', type: ShapeType::Structure, memberName: 'FilterCriteria', memberIndex: 7, members: [new Schema(id: 'com.amazonaws.lambda#FilterCriteria$Filters', type: ShapeType::List_, memberName: 'Filters', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FilterList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FilterList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::filter()->getMembers(), targetClass: Filter::class))], targetClass: FilterCriteria::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$FilterCriteriaError', type: ShapeType::Structure, memberName: 'FilterCriteriaError', memberIndex: 8, members: self::filterCriteriaError()->getMembers(), targetClass: FilterCriteriaError::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$KMSKeyArn', type: ShapeType::String_, memberName: 'KMSKeyArn', memberIndex: 9),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$MetricsConfig', type: ShapeType::Structure, memberName: 'MetricsConfig', memberIndex: 10, members: self::eventSourceMappingMetricsConfig()->getMembers(), targetClass: EventSourceMappingMetricsConfig::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 11, members: self::eventSourceMappingLoggingConfig()->getMembers(), targetClass: EventSourceMappingLoggingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$ScalingConfig', type: ShapeType::Structure, memberName: 'ScalingConfig', memberIndex: 12, members: self::scalingConfig()->getMembers(), targetClass: ScalingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 13),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$LastModified', type: ShapeType::Timestamp, memberName: 'LastModified', memberIndex: 14),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$LastProcessingResult', type: ShapeType::String_, memberName: 'LastProcessingResult', memberIndex: 15),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$State', type: ShapeType::String_, memberName: 'State', memberIndex: 16),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$StateTransitionReason', type: ShapeType::String_, memberName: 'StateTransitionReason', memberIndex: 17),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$DestinationConfig', type: ShapeType::Structure, memberName: 'DestinationConfig', memberIndex: 18, members: [new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnSuccess', type: ShapeType::Structure, memberName: 'OnSuccess', memberIndex: 0, targetClass: OnSuccess::class), new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnFailure', type: ShapeType::Structure, memberName: 'OnFailure', memberIndex: 1, targetClass: OnFailure::class)], targetClass: DestinationConfig::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$Topics', type: ShapeType::List_, memberName: 'Topics', memberIndex: 19, listMember: SchemasMembers::$shared['com.amazonaws.lambda#Topics$member'] ??= new Schema(id: 'com.amazonaws.lambda#Topics$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$Queues', type: ShapeType::List_, memberName: 'Queues', memberIndex: 20, listMember: SchemasMembers::$shared['com.amazonaws.lambda#Queues$member'] ??= new Schema(id: 'com.amazonaws.lambda#Queues$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$SourceAccessConfigurations', type: ShapeType::List_, memberName: 'SourceAccessConfigurations', memberIndex: 21, listMember: SchemasMembers::$shared['com.amazonaws.lambda#SourceAccessConfigurations$member'] ??= new Schema(id: 'com.amazonaws.lambda#SourceAccessConfigurations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sourceAccessConfiguration()->getMembers(), targetClass: SourceAccessConfiguration::class)),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$SelfManagedEventSource', type: ShapeType::Structure, memberName: 'SelfManagedEventSource', memberIndex: 22, members: self::selfManagedEventSource()->getMembers(), targetClass: SelfManagedEventSource::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$MaximumRecordAgeInSeconds', type: ShapeType::Integer, memberName: 'MaximumRecordAgeInSeconds', memberIndex: 23),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$BisectBatchOnFunctionError', type: ShapeType::Boolean, memberName: 'BisectBatchOnFunctionError', memberIndex: 24),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$MaximumRetryAttempts', type: ShapeType::Integer, memberName: 'MaximumRetryAttempts', memberIndex: 25),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$TumblingWindowInSeconds', type: ShapeType::Integer, memberName: 'TumblingWindowInSeconds', memberIndex: 26),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$FunctionResponseTypes', type: ShapeType::List_, memberName: 'FunctionResponseTypes', memberIndex: 27, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionResponseTypeList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionResponseTypeList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FunctionResponseType::class)),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$AmazonManagedKafkaEventSourceConfig', type: ShapeType::Structure, memberName: 'AmazonManagedKafkaEventSourceConfig', memberIndex: 28, members: [new Schema(id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig$ConsumerGroupId', type: ShapeType::String_, memberName: 'ConsumerGroupId', memberIndex: 0), new Schema(id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig$SchemaRegistryConfig', type: ShapeType::Structure, memberName: 'SchemaRegistryConfig', memberIndex: 1, targetClass: KafkaSchemaRegistryConfig::class)], targetClass: AmazonManagedKafkaEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$SelfManagedKafkaEventSourceConfig', type: ShapeType::Structure, memberName: 'SelfManagedKafkaEventSourceConfig', memberIndex: 29, members: [new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$ConsumerGroupId', type: ShapeType::String_, memberName: 'ConsumerGroupId', memberIndex: 0), new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$SchemaRegistryConfig', type: ShapeType::Structure, memberName: 'SchemaRegistryConfig', memberIndex: 1, targetClass: KafkaSchemaRegistryConfig::class), new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$ConsumptionMode', type: ShapeType::Enum, memberName: 'ConsumptionMode', memberIndex: 2, targetClass: KafkaEventSourceMappingConsumptionMode::class)], targetClass: SelfManagedKafkaEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$DocumentDBEventSourceConfig', type: ShapeType::Structure, memberName: 'DocumentDBEventSourceConfig', memberIndex: 30, members: self::documentDBEventSourceConfig()->getMembers(), targetClass: DocumentDBEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$EventSourceMappingArn', type: ShapeType::String_, memberName: 'EventSourceMappingArn', memberIndex: 31),
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingConfiguration$ProvisionedPollerConfig', type: ShapeType::Structure, memberName: 'ProvisionedPollerConfig', memberIndex: 32, members: self::provisionedPollerConfig()->getMembers(), targetClass: ProvisionedPollerConfig::class)
            ],
            targetClass: EventSourceMappingConfiguration::class
        );
    }

    public static function eventSourceMappingLoggingConfig(): Schema
    {
        if (isset(self::$EventSourceMappingLoggingConfig)) {
            return self::$EventSourceMappingLoggingConfig;
        }

        return self::$EventSourceMappingLoggingConfig = new Schema(
            id: 'com.amazonaws.lambda#EventSourceMappingLoggingConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingLoggingConfig$SystemLogLevel', type: ShapeType::Enum, memberName: 'SystemLogLevel', memberIndex: 0, targetClass: EventSourceMappingSystemLogLevel::class)
            ],
            targetClass: EventSourceMappingLoggingConfig::class
        );
    }

    public static function eventSourceMappingMetricsConfig(): Schema
    {
        if (isset(self::$EventSourceMappingMetricsConfig)) {
            return self::$EventSourceMappingMetricsConfig;
        }

        return self::$EventSourceMappingMetricsConfig = new Schema(
            id: 'com.amazonaws.lambda#EventSourceMappingMetricsConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#EventSourceMappingMetricsConfig$Metrics', type: ShapeType::List_, memberName: 'Metrics', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#EventSourceMappingMetricList$member'] ??= new Schema(id: 'com.amazonaws.lambda#EventSourceMappingMetricList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: EventSourceMappingMetric::class))
            ],
            targetClass: EventSourceMappingMetricsConfig::class
        );
    }

    public static function execution(): Schema
    {
        if (isset(self::$Execution)) {
            return self::$Execution;
        }

        return self::$Execution = new Schema(
            id: 'com.amazonaws.lambda#Execution',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#Execution$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#Execution$DurableExecutionName', type: ShapeType::String_, memberName: 'DurableExecutionName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#Execution$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#Execution$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 3, traits: [14 => true], targetClass: ExecutionStatus::class),
                new Schema(id: 'com.amazonaws.lambda#Execution$StartTimestamp', type: ShapeType::Timestamp, memberName: 'StartTimestamp', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#Execution$EndTimestamp', type: ShapeType::Timestamp, memberName: 'EndTimestamp', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#Execution$KMSKeyArn', type: ShapeType::String_, memberName: 'KMSKeyArn', memberIndex: 6)
            ],
            targetClass: Execution::class
        );
    }

    public static function executionDetails(): Schema
    {
        if (isset(self::$ExecutionDetails)) {
            return self::$ExecutionDetails;
        }

        return self::$ExecutionDetails = new Schema(
            id: 'com.amazonaws.lambda#ExecutionDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ExecutionDetails$InputPayload', type: ShapeType::String_, memberName: 'InputPayload', memberIndex: 0, traits: [20 => true])
            ],
            targetClass: ExecutionDetails::class
        );
    }

    public static function executionFailedDetails(): Schema
    {
        if (isset(self::$ExecutionFailedDetails)) {
            return self::$ExecutionFailedDetails;
        }

        return self::$ExecutionFailedDetails = new Schema(
            id: 'com.amazonaws.lambda#ExecutionFailedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ExecutionFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class)
            ],
            targetClass: ExecutionFailedDetails::class
        );
    }

    public static function executionPausedDetails(): Schema
    {
        if (isset(self::$ExecutionPausedDetails)) {
            return self::$ExecutionPausedDetails;
        }

        return self::$ExecutionPausedDetails = new Schema(
            id: 'com.amazonaws.lambda#ExecutionPausedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ExecutionPausedDetails$PauseRequestTimestamp', type: ShapeType::Timestamp, memberName: 'PauseRequestTimestamp', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ExecutionPausedDetails$ExecutionTimeoutPaused', type: ShapeType::Boolean, memberName: 'ExecutionTimeoutPaused', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ExecutionPausedDetails$Reason', type: ShapeType::Structure, memberName: 'Reason', memberIndex: 2, members: self::eventPauseReason()->getMembers(), targetClass: EventPauseReason::class)
            ],
            targetClass: ExecutionPausedDetails::class
        );
    }

    public static function executionResumedDetails(): Schema
    {
        if (isset(self::$ExecutionResumedDetails)) {
            return self::$ExecutionResumedDetails;
        }

        return self::$ExecutionResumedDetails = new Schema(
            id: 'com.amazonaws.lambda#ExecutionResumedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ExecutionResumedDetails$ResumeRequestTimestamp', type: ShapeType::Timestamp, memberName: 'ResumeRequestTimestamp', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ExecutionResumedDetails$Reason', type: ShapeType::Structure, memberName: 'Reason', memberIndex: 1, members: self::eventResumeReason()->getMembers(), targetClass: EventResumeReason::class)
            ],
            targetClass: ExecutionResumedDetails::class
        );
    }

    public static function executionStartedDetails(): Schema
    {
        if (isset(self::$ExecutionStartedDetails)) {
            return self::$ExecutionStartedDetails;
        }

        return self::$ExecutionStartedDetails = new Schema(
            id: 'com.amazonaws.lambda#ExecutionStartedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ExecutionStartedDetails$Input', type: ShapeType::Structure, memberName: 'Input', memberIndex: 0, members: self::eventInput()->getMembers(), traits: [14 => true], targetClass: EventInput::class),
                new Schema(id: 'com.amazonaws.lambda#ExecutionStartedDetails$ExecutionTimeout', type: ShapeType::Integer, memberName: 'ExecutionTimeout', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: ExecutionStartedDetails::class
        );
    }

    public static function executionStoppedDetails(): Schema
    {
        if (isset(self::$ExecutionStoppedDetails)) {
            return self::$ExecutionStoppedDetails;
        }

        return self::$ExecutionStoppedDetails = new Schema(
            id: 'com.amazonaws.lambda#ExecutionStoppedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ExecutionStoppedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class)
            ],
            targetClass: ExecutionStoppedDetails::class
        );
    }

    public static function executionSucceededDetails(): Schema
    {
        if (isset(self::$ExecutionSucceededDetails)) {
            return self::$ExecutionSucceededDetails;
        }

        return self::$ExecutionSucceededDetails = new Schema(
            id: 'com.amazonaws.lambda#ExecutionSucceededDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ExecutionSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, members: self::eventResult()->getMembers(), traits: [14 => true], targetClass: EventResult::class)
            ],
            targetClass: ExecutionSucceededDetails::class
        );
    }

    public static function executionTimedOutDetails(): Schema
    {
        if (isset(self::$ExecutionTimedOutDetails)) {
            return self::$ExecutionTimedOutDetails;
        }

        return self::$ExecutionTimedOutDetails = new Schema(
            id: 'com.amazonaws.lambda#ExecutionTimedOutDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ExecutionTimedOutDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), targetClass: EventError::class)
            ],
            targetClass: ExecutionTimedOutDetails::class
        );
    }

    public static function fileSystemConfig(): Schema
    {
        if (isset(self::$FileSystemConfig)) {
            return self::$FileSystemConfig;
        }

        return self::$FileSystemConfig = new Schema(
            id: 'com.amazonaws.lambda#FileSystemConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FileSystemConfig$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#FileSystemConfig$LocalMountPath', type: ShapeType::String_, memberName: 'LocalMountPath', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#FileSystemConfig$S3FilesConfig', type: ShapeType::Structure, memberName: 'S3FilesConfig', memberIndex: 2, members: self::s3FilesConfig()->getMembers(), targetClass: S3FilesConfig::class)
            ],
            targetClass: FileSystemConfig::class
        );
    }

    public static function filter(): Schema
    {
        if (isset(self::$Filter)) {
            return self::$Filter;
        }

        return self::$Filter = new Schema(
            id: 'com.amazonaws.lambda#Filter',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#Filter$Pattern', type: ShapeType::String_, memberName: 'Pattern', memberIndex: 0)
            ],
            targetClass: Filter::class
        );
    }

    public static function filterCriteria(): Schema
    {
        if (isset(self::$FilterCriteria)) {
            return self::$FilterCriteria;
        }

        return self::$FilterCriteria = new Schema(
            id: 'com.amazonaws.lambda#FilterCriteria',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FilterCriteria$Filters', type: ShapeType::List_, memberName: 'Filters', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FilterList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FilterList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::filter()->getMembers(), targetClass: Filter::class))
            ],
            targetClass: FilterCriteria::class
        );
    }

    public static function filterCriteriaError(): Schema
    {
        if (isset(self::$FilterCriteriaError)) {
            return self::$FilterCriteriaError;
        }

        return self::$FilterCriteriaError = new Schema(
            id: 'com.amazonaws.lambda#FilterCriteriaError',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FilterCriteriaError$ErrorCode', type: ShapeType::String_, memberName: 'ErrorCode', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#FilterCriteriaError$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ],
            targetClass: FilterCriteriaError::class
        );
    }

    public static function functionCode(): Schema
    {
        if (isset(self::$FunctionCode)) {
            return self::$FunctionCode;
        }

        return self::$FunctionCode = new Schema(
            id: 'com.amazonaws.lambda#FunctionCode',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionCode$ZipFile', type: ShapeType::Blob, memberName: 'ZipFile', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#FunctionCode$S3Bucket', type: ShapeType::String_, memberName: 'S3Bucket', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#FunctionCode$S3Key', type: ShapeType::String_, memberName: 'S3Key', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#FunctionCode$S3ObjectVersion', type: ShapeType::String_, memberName: 'S3ObjectVersion', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#FunctionCode$S3ObjectStorageMode', type: ShapeType::Enum, memberName: 'S3ObjectStorageMode', memberIndex: 4, targetClass: S3ObjectStorageMode::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionCode$ImageUri', type: ShapeType::String_, memberName: 'ImageUri', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#FunctionCode$SourceKMSKeyArn', type: ShapeType::String_, memberName: 'SourceKMSKeyArn', memberIndex: 6)
            ],
            targetClass: FunctionCode::class
        );
    }

    public static function functionCodeLocation(): Schema
    {
        if (isset(self::$FunctionCodeLocation)) {
            return self::$FunctionCodeLocation;
        }

        return self::$FunctionCodeLocation = new Schema(
            id: 'com.amazonaws.lambda#FunctionCodeLocation',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocation$RepositoryType', type: ShapeType::String_, memberName: 'RepositoryType', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocation$Location', type: ShapeType::String_, memberName: 'Location', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocation$ImageUri', type: ShapeType::String_, memberName: 'ImageUri', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocation$ResolvedImageUri', type: ShapeType::String_, memberName: 'ResolvedImageUri', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocation$ResolvedS3Object', type: ShapeType::Structure, memberName: 'ResolvedS3Object', memberIndex: 4, members: self::resolvedS3Object()->getMembers(), targetClass: ResolvedS3Object::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocation$SourceKMSKeyArn', type: ShapeType::String_, memberName: 'SourceKMSKeyArn', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocation$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 6, members: self::functionCodeLocationError()->getMembers(), targetClass: FunctionCodeLocationError::class)
            ],
            targetClass: FunctionCodeLocation::class
        );
    }

    public static function functionCodeLocationError(): Schema
    {
        if (isset(self::$FunctionCodeLocationError)) {
            return self::$FunctionCodeLocationError;
        }

        return self::$FunctionCodeLocationError = new Schema(
            id: 'com.amazonaws.lambda#FunctionCodeLocationError',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocationError$ErrorCode', type: ShapeType::String_, memberName: 'ErrorCode', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#FunctionCodeLocationError$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1, traits: [20 => true])
            ],
            targetClass: FunctionCodeLocationError::class
        );
    }

    public static function functionConfiguration(): Schema
    {
        if (isset(self::$FunctionConfiguration)) {
            return self::$FunctionConfiguration;
        }

        return self::$FunctionConfiguration = new Schema(
            id: 'com.amazonaws.lambda#FunctionConfiguration',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$CodeSize', type: ShapeType::Long, memberName: 'CodeSize', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Runtime', type: ShapeType::Enum, memberName: 'Runtime', memberIndex: 3, targetClass: Runtime::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Role', type: ShapeType::String_, memberName: 'Role', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Handler', type: ShapeType::String_, memberName: 'Handler', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 6),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Timeout', type: ShapeType::Integer, memberName: 'Timeout', memberIndex: 7),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$MemorySize', type: ShapeType::Integer, memberName: 'MemorySize', memberIndex: 8),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 9),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$CodeSha256', type: ShapeType::String_, memberName: 'CodeSha256', memberIndex: 10),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Version', type: ShapeType::String_, memberName: 'Version', memberIndex: 11),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$VpcConfig', type: ShapeType::Structure, memberName: 'VpcConfig', memberIndex: 12, members: self::vpcConfigResponse()->getMembers(), targetClass: VpcConfigResponse::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$DeadLetterConfig', type: ShapeType::Structure, memberName: 'DeadLetterConfig', memberIndex: 13, members: self::deadLetterConfig()->getMembers(), targetClass: DeadLetterConfig::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Environment', type: ShapeType::Structure, memberName: 'Environment', memberIndex: 14, members: self::environmentResponse()->getMembers(), targetClass: EnvironmentResponse::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$KMSKeyArn', type: ShapeType::String_, memberName: 'KMSKeyArn', memberIndex: 15),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$TracingConfig', type: ShapeType::Structure, memberName: 'TracingConfig', memberIndex: 16, members: self::tracingConfigResponse()->getMembers(), targetClass: TracingConfigResponse::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$MasterArn', type: ShapeType::String_, memberName: 'MasterArn', memberIndex: 17),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 18),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Layers', type: ShapeType::List_, memberName: 'Layers', memberIndex: 19, listMember: SchemasMembers::$shared['com.amazonaws.lambda#LayersReferenceList$member'] ??= new Schema(id: 'com.amazonaws.lambda#LayersReferenceList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::layer()->getMembers(), targetClass: Layer::class)),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 20, targetClass: State::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$StateReason', type: ShapeType::String_, memberName: 'StateReason', memberIndex: 21),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$StateReasonCode', type: ShapeType::Enum, memberName: 'StateReasonCode', memberIndex: 22, targetClass: StateReasonCode::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$LastUpdateStatus', type: ShapeType::Enum, memberName: 'LastUpdateStatus', memberIndex: 23, targetClass: LastUpdateStatus::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$LastUpdateStatusReason', type: ShapeType::String_, memberName: 'LastUpdateStatusReason', memberIndex: 24),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$LastUpdateStatusReasonCode', type: ShapeType::Enum, memberName: 'LastUpdateStatusReasonCode', memberIndex: 25, targetClass: LastUpdateStatusReasonCode::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$FileSystemConfigs', type: ShapeType::List_, memberName: 'FileSystemConfigs', memberIndex: 26, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FileSystemConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FileSystemConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::fileSystemConfig()->getMembers(), targetClass: FileSystemConfig::class)),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$SigningProfileVersionArn', type: ShapeType::String_, memberName: 'SigningProfileVersionArn', memberIndex: 27),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$SigningJobArn', type: ShapeType::String_, memberName: 'SigningJobArn', memberIndex: 28),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$PackageType', type: ShapeType::Enum, memberName: 'PackageType', memberIndex: 29, targetClass: PackageType::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$ImageConfigResponse', type: ShapeType::Structure, memberName: 'ImageConfigResponse', memberIndex: 30, members: [new Schema(id: 'com.amazonaws.lambda#ImageConfigResponse$ImageConfig', type: ShapeType::Structure, memberName: 'ImageConfig', memberIndex: 0, targetClass: ImageConfig::class), new Schema(id: 'com.amazonaws.lambda#ImageConfigResponse$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 1, targetClass: ImageConfigError::class)], targetClass: ImageConfigResponse::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$Architectures', type: ShapeType::List_, memberName: 'Architectures', memberIndex: 31, listMember: SchemasMembers::$shared['com.amazonaws.lambda#ArchitecturesList$member'] ??= new Schema(id: 'com.amazonaws.lambda#ArchitecturesList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Architecture::class)),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$EphemeralStorage', type: ShapeType::Structure, memberName: 'EphemeralStorage', memberIndex: 32, members: self::ephemeralStorage()->getMembers(), targetClass: EphemeralStorage::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$SnapStart', type: ShapeType::Structure, memberName: 'SnapStart', memberIndex: 33, members: self::snapStartResponse()->getMembers(), targetClass: SnapStartResponse::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$RuntimeVersionConfig', type: ShapeType::Structure, memberName: 'RuntimeVersionConfig', memberIndex: 34, members: self::runtimeVersionConfig()->getMembers(), targetClass: RuntimeVersionConfig::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 35, members: self::loggingConfig()->getMembers(), targetClass: LoggingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$TenancyConfig', type: ShapeType::Structure, memberName: 'TenancyConfig', memberIndex: 36, members: self::tenancyConfig()->getMembers(), targetClass: TenancyConfig::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$CapacityProviderConfig', type: ShapeType::Structure, memberName: 'CapacityProviderConfig', memberIndex: 37, members: [new Schema(id: 'com.amazonaws.lambda#CapacityProviderConfig$LambdaManagedInstancesCapacityProviderConfig', type: ShapeType::Structure, memberName: 'LambdaManagedInstancesCapacityProviderConfig', memberIndex: 0, traits: [14 => true], targetClass: LambdaManagedInstancesCapacityProviderConfig::class)], targetClass: CapacityProviderConfig::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$ConfigSha256', type: ShapeType::String_, memberName: 'ConfigSha256', memberIndex: 38),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$DurableConfig', type: ShapeType::Structure, memberName: 'DurableConfig', memberIndex: 39, members: self::durableConfig()->getMembers(), targetClass: DurableConfig::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$RuntimeConfig', type: ShapeType::Structure, memberName: 'RuntimeConfig', memberIndex: 40, members: self::functionRuntimeConfig()->getMembers(), targetClass: FunctionRuntimeConfig::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionConfiguration$AcceleratorConfig', type: ShapeType::Structure, memberName: 'AcceleratorConfig', memberIndex: 41, members: self::acceleratorConfig()->getMembers(), targetClass: AcceleratorConfig::class)
            ],
            targetClass: FunctionConfiguration::class
        );
    }

    public static function functionEventInvokeConfig(): Schema
    {
        if (isset(self::$FunctionEventInvokeConfig)) {
            return self::$FunctionEventInvokeConfig;
        }

        return self::$FunctionEventInvokeConfig = new Schema(
            id: 'com.amazonaws.lambda#FunctionEventInvokeConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionEventInvokeConfig$LastModified', type: ShapeType::Timestamp, memberName: 'LastModified', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#FunctionEventInvokeConfig$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#FunctionEventInvokeConfig$MaximumRetryAttempts', type: ShapeType::Integer, memberName: 'MaximumRetryAttempts', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#FunctionEventInvokeConfig$MaximumEventAgeInSeconds', type: ShapeType::Integer, memberName: 'MaximumEventAgeInSeconds', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#FunctionEventInvokeConfig$DestinationConfig', type: ShapeType::Structure, memberName: 'DestinationConfig', memberIndex: 4, members: [new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnSuccess', type: ShapeType::Structure, memberName: 'OnSuccess', memberIndex: 0, targetClass: OnSuccess::class), new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnFailure', type: ShapeType::Structure, memberName: 'OnFailure', memberIndex: 1, targetClass: OnFailure::class)], targetClass: DestinationConfig::class)
            ],
            targetClass: FunctionEventInvokeConfig::class
        );
    }

    public static function functionRuntimeConfig(): Schema
    {
        if (isset(self::$FunctionRuntimeConfig)) {
            return self::$FunctionRuntimeConfig;
        }

        return self::$FunctionRuntimeConfig = new Schema(
            id: 'com.amazonaws.lambda#FunctionRuntimeConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionRuntimeConfig$RuntimeArn', type: ShapeType::String_, memberName: 'RuntimeArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#FunctionRuntimeConfig$RuntimeAlias', type: ShapeType::String_, memberName: 'RuntimeAlias', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: FunctionRuntimeConfig::class
        );
    }

    public static function functionScalingConfig(): Schema
    {
        if (isset(self::$FunctionScalingConfig)) {
            return self::$FunctionScalingConfig;
        }

        return self::$FunctionScalingConfig = new Schema(
            id: 'com.amazonaws.lambda#FunctionScalingConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionScalingConfig$MinExecutionEnvironments', type: ShapeType::Integer, memberName: 'MinExecutionEnvironments', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#FunctionScalingConfig$MaxExecutionEnvironments', type: ShapeType::Integer, memberName: 'MaxExecutionEnvironments', memberIndex: 1)
            ],
            targetClass: FunctionScalingConfig::class
        );
    }

    public static function functionUrlConfig(): Schema
    {
        if (isset(self::$FunctionUrlConfig)) {
            return self::$FunctionUrlConfig;
        }

        return self::$FunctionUrlConfig = new Schema(
            id: 'com.amazonaws.lambda#FunctionUrlConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionUrlConfig$FunctionUrl', type: ShapeType::String_, memberName: 'FunctionUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#FunctionUrlConfig$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#FunctionUrlConfig$CreationTime', type: ShapeType::String_, memberName: 'CreationTime', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#FunctionUrlConfig$LastModifiedTime', type: ShapeType::String_, memberName: 'LastModifiedTime', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#FunctionUrlConfig$AuthType', type: ShapeType::Enum, memberName: 'AuthType', memberIndex: 4, traits: [14 => true], targetClass: FunctionUrlAuthType::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionUrlConfig$Cors', type: ShapeType::Structure, memberName: 'Cors', memberIndex: 5, members: self::cors()->getMembers(), targetClass: Cors::class),
                new Schema(id: 'com.amazonaws.lambda#FunctionUrlConfig$InvokeMode', type: ShapeType::Enum, memberName: 'InvokeMode', memberIndex: 6, targetClass: InvokeMode::class)
            ],
            targetClass: FunctionUrlConfig::class
        );
    }

    public static function functionVersionsByCapacityProviderListItem(): Schema
    {
        if (isset(self::$FunctionVersionsByCapacityProviderListItem)) {
            return self::$FunctionVersionsByCapacityProviderListItem;
        }

        return self::$FunctionVersionsByCapacityProviderListItem = new Schema(
            id: 'com.amazonaws.lambda#FunctionVersionsByCapacityProviderListItem',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionVersionsByCapacityProviderListItem$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#FunctionVersionsByCapacityProviderListItem$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 1, traits: [14 => true], targetClass: State::class)
            ],
            targetClass: FunctionVersionsByCapacityProviderListItem::class
        );
    }

    public static function functionVersionsPerCapacityProviderLimitExceededException(): Schema
    {
        if (isset(self::$FunctionVersionsPerCapacityProviderLimitExceededException)) {
            return self::$FunctionVersionsPerCapacityProviderLimitExceededException;
        }

        return self::$FunctionVersionsPerCapacityProviderLimitExceededException = new Schema(
            id: 'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#FunctionVersionsPerCapacityProviderLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: FunctionVersionsPerCapacityProviderLimitExceededException::class
        );
    }

    public static function getAccountSettingsRequest(): Schema
    {
        if (isset(self::$GetAccountSettingsRequest)) {
            return self::$GetAccountSettingsRequest;
        }

        return self::$GetAccountSettingsRequest = new Schema(
            id: 'com.amazonaws.lambda#GetAccountSettingsRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: GetAccountSettingsRequest::class
        );
    }

    public static function getAccountSettingsResponse(): Schema
    {
        if (isset(self::$GetAccountSettingsResponse)) {
            return self::$GetAccountSettingsResponse;
        }

        return self::$GetAccountSettingsResponse = new Schema(
            id: 'com.amazonaws.lambda#GetAccountSettingsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetAccountSettingsResponse$AccountLimit', type: ShapeType::Structure, memberName: 'AccountLimit', memberIndex: 0, members: self::accountLimit()->getMembers(), targetClass: AccountLimit::class),
                new Schema(id: 'com.amazonaws.lambda#GetAccountSettingsResponse$AccountUsage', type: ShapeType::Structure, memberName: 'AccountUsage', memberIndex: 1, members: self::accountUsage()->getMembers(), targetClass: AccountUsage::class)
            ],
            targetClass: GetAccountSettingsResponse::class
        );
    }

    public static function getAliasRequest(): Schema
    {
        if (isset(self::$GetAliasRequest)) {
            return self::$GetAliasRequest;
        }

        return self::$GetAliasRequest = new Schema(
            id: 'com.amazonaws.lambda#GetAliasRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetAliasRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetAliasRequest$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: GetAliasRequest::class
        );
    }

    public static function getCapacityProviderRequest(): Schema
    {
        if (isset(self::$GetCapacityProviderRequest)) {
            return self::$GetCapacityProviderRequest;
        }

        return self::$GetCapacityProviderRequest = new Schema(
            id: 'com.amazonaws.lambda#GetCapacityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetCapacityProviderRequest$CapacityProviderName', type: ShapeType::String_, memberName: 'CapacityProviderName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetCapacityProviderRequest::class
        );
    }

    public static function getCapacityProviderResponse(): Schema
    {
        if (isset(self::$GetCapacityProviderResponse)) {
            return self::$GetCapacityProviderResponse;
        }

        return self::$GetCapacityProviderResponse = new Schema(
            id: 'com.amazonaws.lambda#GetCapacityProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetCapacityProviderResponse$CapacityProvider', type: ShapeType::Structure, memberName: 'CapacityProvider', memberIndex: 0, members: self::capacityProvider()->getMembers(), traits: [14 => true], targetClass: CapacityProvider::class)
            ],
            targetClass: GetCapacityProviderResponse::class
        );
    }

    public static function getCodeSigningConfigRequest(): Schema
    {
        if (isset(self::$GetCodeSigningConfigRequest)) {
            return self::$GetCodeSigningConfigRequest;
        }

        return self::$GetCodeSigningConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#GetCodeSigningConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetCodeSigningConfigRequest$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetCodeSigningConfigRequest::class
        );
    }

    public static function getCodeSigningConfigResponse(): Schema
    {
        if (isset(self::$GetCodeSigningConfigResponse)) {
            return self::$GetCodeSigningConfigResponse;
        }

        return self::$GetCodeSigningConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#GetCodeSigningConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetCodeSigningConfigResponse$CodeSigningConfig', type: ShapeType::Structure, memberName: 'CodeSigningConfig', memberIndex: 0, members: self::codeSigningConfig()->getMembers(), traits: [14 => true], targetClass: CodeSigningConfig::class)
            ],
            targetClass: GetCodeSigningConfigResponse::class
        );
    }

    public static function getDurableExecutionHistoryRequest(): Schema
    {
        if (isset(self::$GetDurableExecutionHistoryRequest)) {
            return self::$GetDurableExecutionHistoryRequest;
        }

        return self::$GetDurableExecutionHistoryRequest = new Schema(
            id: 'com.amazonaws.lambda#GetDurableExecutionHistoryRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionHistoryRequest$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionHistoryRequest$IncludeExecutionData', type: ShapeType::Boolean, memberName: 'IncludeExecutionData', memberIndex: 1, traits: [9 => 'IncludeExecutionData']),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionHistoryRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2, traits: [9 => 'MaxItems']),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionHistoryRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 3, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionHistoryRequest$ReverseOrder', type: ShapeType::Boolean, memberName: 'ReverseOrder', memberIndex: 4, traits: [9 => 'ReverseOrder'])
            ],
            targetClass: GetDurableExecutionHistoryRequest::class
        );
    }

    public static function getDurableExecutionHistoryResponse(): Schema
    {
        if (isset(self::$GetDurableExecutionHistoryResponse)) {
            return self::$GetDurableExecutionHistoryResponse;
        }

        return self::$GetDurableExecutionHistoryResponse = new Schema(
            id: 'com.amazonaws.lambda#GetDurableExecutionHistoryResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionHistoryResponse$Events', type: ShapeType::List_, memberName: 'Events', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#Events$member'] ??= new Schema(id: 'com.amazonaws.lambda#Events$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.lambda#Event$EventId', type: ShapeType::Integer, memberName: 'EventId', memberIndex: 0), new Schema(id: 'com.amazonaws.lambda#Event$EventType', type: ShapeType::Enum, memberName: 'EventType', memberIndex: 1, targetClass: EventType::class), new Schema(id: 'com.amazonaws.lambda#Event$SubType', type: ShapeType::String_, memberName: 'SubType', memberIndex: 2), new Schema(id: 'com.amazonaws.lambda#Event$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 3), new Schema(id: 'com.amazonaws.lambda#Event$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 4), new Schema(id: 'com.amazonaws.lambda#Event$EventTimestamp', type: ShapeType::Timestamp, memberName: 'EventTimestamp', memberIndex: 5), new Schema(id: 'com.amazonaws.lambda#Event$ParentId', type: ShapeType::String_, memberName: 'ParentId', memberIndex: 6), new Schema(id: 'com.amazonaws.lambda#Event$ExecutionStartedDetails', type: ShapeType::Structure, memberName: 'ExecutionStartedDetails', memberIndex: 7, targetClass: ExecutionStartedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ExecutionSucceededDetails', type: ShapeType::Structure, memberName: 'ExecutionSucceededDetails', memberIndex: 8, targetClass: ExecutionSucceededDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ExecutionFailedDetails', type: ShapeType::Structure, memberName: 'ExecutionFailedDetails', memberIndex: 9, targetClass: ExecutionFailedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ExecutionTimedOutDetails', type: ShapeType::Structure, memberName: 'ExecutionTimedOutDetails', memberIndex: 10, targetClass: ExecutionTimedOutDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ExecutionStoppedDetails', type: ShapeType::Structure, memberName: 'ExecutionStoppedDetails', memberIndex: 11, targetClass: ExecutionStoppedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ContextStartedDetails', type: ShapeType::Structure, memberName: 'ContextStartedDetails', memberIndex: 12, targetClass: ContextStartedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ContextSucceededDetails', type: ShapeType::Structure, memberName: 'ContextSucceededDetails', memberIndex: 13, targetClass: ContextSucceededDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ContextFailedDetails', type: ShapeType::Structure, memberName: 'ContextFailedDetails', memberIndex: 14, targetClass: ContextFailedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$WaitStartedDetails', type: ShapeType::Structure, memberName: 'WaitStartedDetails', memberIndex: 15, targetClass: WaitStartedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$WaitSucceededDetails', type: ShapeType::Structure, memberName: 'WaitSucceededDetails', memberIndex: 16, targetClass: WaitSucceededDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$WaitCancelledDetails', type: ShapeType::Structure, memberName: 'WaitCancelledDetails', memberIndex: 17, targetClass: WaitCancelledDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$StepStartedDetails', type: ShapeType::Structure, memberName: 'StepStartedDetails', memberIndex: 18, targetClass: StepStartedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$StepSucceededDetails', type: ShapeType::Structure, memberName: 'StepSucceededDetails', memberIndex: 19, targetClass: StepSucceededDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$StepFailedDetails', type: ShapeType::Structure, memberName: 'StepFailedDetails', memberIndex: 20, targetClass: StepFailedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeStartedDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeStartedDetails', memberIndex: 21, targetClass: ChainedInvokeStartedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeSucceededDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeSucceededDetails', memberIndex: 22, targetClass: ChainedInvokeSucceededDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeFailedDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeFailedDetails', memberIndex: 23, targetClass: ChainedInvokeFailedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeTimedOutDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeTimedOutDetails', memberIndex: 24, targetClass: ChainedInvokeTimedOutDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ChainedInvokeStoppedDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeStoppedDetails', memberIndex: 25, targetClass: ChainedInvokeStoppedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$CallbackStartedDetails', type: ShapeType::Structure, memberName: 'CallbackStartedDetails', memberIndex: 26, targetClass: CallbackStartedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$CallbackSucceededDetails', type: ShapeType::Structure, memberName: 'CallbackSucceededDetails', memberIndex: 27, targetClass: CallbackSucceededDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$CallbackFailedDetails', type: ShapeType::Structure, memberName: 'CallbackFailedDetails', memberIndex: 28, targetClass: CallbackFailedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$CallbackTimedOutDetails', type: ShapeType::Structure, memberName: 'CallbackTimedOutDetails', memberIndex: 29, targetClass: CallbackTimedOutDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$InvocationCompletedDetails', type: ShapeType::Structure, memberName: 'InvocationCompletedDetails', memberIndex: 30, targetClass: InvocationCompletedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ExecutionPausedDetails', type: ShapeType::Structure, memberName: 'ExecutionPausedDetails', memberIndex: 31, targetClass: ExecutionPausedDetails::class), new Schema(id: 'com.amazonaws.lambda#Event$ExecutionResumedDetails', type: ShapeType::Structure, memberName: 'ExecutionResumedDetails', memberIndex: 32, targetClass: ExecutionResumedDetails::class)], targetClass: Event::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionHistoryResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: GetDurableExecutionHistoryResponse::class
        );
    }

    public static function getDurableExecutionJobRequest(): Schema
    {
        if (isset(self::$GetDurableExecutionJobRequest)) {
            return self::$GetDurableExecutionJobRequest;
        }

        return self::$GetDurableExecutionJobRequest = new Schema(
            id: 'com.amazonaws.lambda#GetDurableExecutionJobRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobRequest$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 1, traits: [9 => 'JobId', 14 => true])
            ],
            targetClass: GetDurableExecutionJobRequest::class
        );
    }

    public static function getDurableExecutionJobResponse(): Schema
    {
        if (isset(self::$GetDurableExecutionJobResponse)) {
            return self::$GetDurableExecutionJobResponse;
        }

        return self::$GetDurableExecutionJobResponse = new Schema(
            id: 'com.amazonaws.lambda#GetDurableExecutionJobResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobResponse$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 1, traits: [14 => true], targetClass: DurableExecutionJobStatus::class),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobResponse$JobType', type: ShapeType::Enum, memberName: 'JobType', memberIndex: 2, traits: [14 => true], targetClass: DurableExecutionJobType::class),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobResponse$StartTimestamp', type: ShapeType::Timestamp, memberName: 'StartTimestamp', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobResponse$EndTimestamp', type: ShapeType::Timestamp, memberName: 'EndTimestamp', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobResponse$FailureReason', type: ShapeType::String_, memberName: 'FailureReason', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionJobResponse$StopDurableExecutionsByFunctionDetails', type: ShapeType::Structure, memberName: 'StopDurableExecutionsByFunctionDetails', memberIndex: 6, members: self::stopDurableExecutionsByFunctionDetails()->getMembers(), targetClass: StopDurableExecutionsByFunctionDetails::class)
            ],
            targetClass: GetDurableExecutionJobResponse::class
        );
    }

    public static function getDurableExecutionRequest(): Schema
    {
        if (isset(self::$GetDurableExecutionRequest)) {
            return self::$GetDurableExecutionRequest;
        }

        return self::$GetDurableExecutionRequest = new Schema(
            id: 'com.amazonaws.lambda#GetDurableExecutionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionRequest$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionRequest$IncludeExecutionData', type: ShapeType::Boolean, memberName: 'IncludeExecutionData', memberIndex: 1, traits: [9 => 'IncludeExecutionData'])
            ],
            targetClass: GetDurableExecutionRequest::class
        );
    }

    public static function getDurableExecutionResponse(): Schema
    {
        if (isset(self::$GetDurableExecutionResponse)) {
            return self::$GetDurableExecutionResponse;
        }

        return self::$GetDurableExecutionResponse = new Schema(
            id: 'com.amazonaws.lambda#GetDurableExecutionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$DurableExecutionName', type: ShapeType::String_, memberName: 'DurableExecutionName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$StartTimestamp', type: ShapeType::Timestamp, memberName: 'StartTimestamp', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 4, traits: [14 => true], targetClass: ExecutionStatus::class),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$InputPayload', type: ShapeType::String_, memberName: 'InputPayload', memberIndex: 5, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$Result', type: ShapeType::String_, memberName: 'Result', memberIndex: 6, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 7, members: self::errorObject()->getMembers(), targetClass: ErrorObject::class),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$EndTimestamp', type: ShapeType::Timestamp, memberName: 'EndTimestamp', memberIndex: 8),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$Version', type: ShapeType::String_, memberName: 'Version', memberIndex: 9),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$TraceHeader', type: ShapeType::Structure, memberName: 'TraceHeader', memberIndex: 10, members: self::traceHeader()->getMembers(), targetClass: TraceHeader::class),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$ExecutionDataIncluded', type: ShapeType::Boolean, memberName: 'ExecutionDataIncluded', memberIndex: 11),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$DurableConfig', type: ShapeType::Structure, memberName: 'DurableConfig', memberIndex: 12, members: self::durableConfig()->getMembers(), targetClass: DurableConfig::class),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$PauseDetails', type: ShapeType::Structure, memberName: 'PauseDetails', memberIndex: 13, members: self::pauseDetails()->getMembers(), targetClass: PauseDetails::class),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionResponse$ExpectedExecutionTimeoutTimestamp', type: ShapeType::Timestamp, memberName: 'ExpectedExecutionTimeoutTimestamp', memberIndex: 14)
            ],
            targetClass: GetDurableExecutionResponse::class
        );
    }

    public static function getDurableExecutionStateRequest(): Schema
    {
        if (isset(self::$GetDurableExecutionStateRequest)) {
            return self::$GetDurableExecutionStateRequest;
        }

        return self::$GetDurableExecutionStateRequest = new Schema(
            id: 'com.amazonaws.lambda#GetDurableExecutionStateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionStateRequest$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionStateRequest$CheckpointToken', type: ShapeType::String_, memberName: 'CheckpointToken', memberIndex: 1, traits: [9 => 'CheckpointToken', 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionStateRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionStateRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3, traits: [9 => 'MaxItems'])
            ],
            targetClass: GetDurableExecutionStateRequest::class
        );
    }

    public static function getDurableExecutionStateResponse(): Schema
    {
        if (isset(self::$GetDurableExecutionStateResponse)) {
            return self::$GetDurableExecutionStateResponse;
        }

        return self::$GetDurableExecutionStateResponse = new Schema(
            id: 'com.amazonaws.lambda#GetDurableExecutionStateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionStateResponse$Operations', type: ShapeType::List_, memberName: 'Operations', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#Operations$member'] ??= new Schema(id: 'com.amazonaws.lambda#Operations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::operation()->getMembers(), targetClass: Operation::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetDurableExecutionStateResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: GetDurableExecutionStateResponse::class
        );
    }

    public static function getEventSourceMappingRequest(): Schema
    {
        if (isset(self::$GetEventSourceMappingRequest)) {
            return self::$GetEventSourceMappingRequest;
        }

        return self::$GetEventSourceMappingRequest = new Schema(
            id: 'com.amazonaws.lambda#GetEventSourceMappingRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetEventSourceMappingRequest$UUID', type: ShapeType::String_, memberName: 'UUID', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetEventSourceMappingRequest::class
        );
    }

    public static function getFunctionCodeSigningConfigRequest(): Schema
    {
        if (isset(self::$GetFunctionCodeSigningConfigRequest)) {
            return self::$GetFunctionCodeSigningConfigRequest;
        }

        return self::$GetFunctionCodeSigningConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionCodeSigningConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionCodeSigningConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetFunctionCodeSigningConfigRequest::class
        );
    }

    public static function getFunctionCodeSigningConfigResponse(): Schema
    {
        if (isset(self::$GetFunctionCodeSigningConfigResponse)) {
            return self::$GetFunctionCodeSigningConfigResponse;
        }

        return self::$GetFunctionCodeSigningConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionCodeSigningConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionCodeSigningConfigResponse$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionCodeSigningConfigResponse$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: GetFunctionCodeSigningConfigResponse::class
        );
    }

    public static function getFunctionConcurrencyRequest(): Schema
    {
        if (isset(self::$GetFunctionConcurrencyRequest)) {
            return self::$GetFunctionConcurrencyRequest;
        }

        return self::$GetFunctionConcurrencyRequest = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionConcurrencyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionConcurrencyRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetFunctionConcurrencyRequest::class
        );
    }

    public static function getFunctionConcurrencyResponse(): Schema
    {
        if (isset(self::$GetFunctionConcurrencyResponse)) {
            return self::$GetFunctionConcurrencyResponse;
        }

        return self::$GetFunctionConcurrencyResponse = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionConcurrencyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionConcurrencyResponse$ReservedConcurrentExecutions', type: ShapeType::Integer, memberName: 'ReservedConcurrentExecutions', memberIndex: 0)
            ],
            targetClass: GetFunctionConcurrencyResponse::class
        );
    }

    public static function getFunctionConfigurationRequest(): Schema
    {
        if (isset(self::$GetFunctionConfigurationRequest)) {
            return self::$GetFunctionConfigurationRequest;
        }

        return self::$GetFunctionConfigurationRequest = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionConfigurationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionConfigurationRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionConfigurationRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: GetFunctionConfigurationRequest::class
        );
    }

    public static function getFunctionEventInvokeConfigRequest(): Schema
    {
        if (isset(self::$GetFunctionEventInvokeConfigRequest)) {
            return self::$GetFunctionEventInvokeConfigRequest;
        }

        return self::$GetFunctionEventInvokeConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionEventInvokeConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionEventInvokeConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionEventInvokeConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: GetFunctionEventInvokeConfigRequest::class
        );
    }

    public static function getFunctionRecursionConfigRequest(): Schema
    {
        if (isset(self::$GetFunctionRecursionConfigRequest)) {
            return self::$GetFunctionRecursionConfigRequest;
        }

        return self::$GetFunctionRecursionConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionRecursionConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionRecursionConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetFunctionRecursionConfigRequest::class
        );
    }

    public static function getFunctionRecursionConfigResponse(): Schema
    {
        if (isset(self::$GetFunctionRecursionConfigResponse)) {
            return self::$GetFunctionRecursionConfigResponse;
        }

        return self::$GetFunctionRecursionConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionRecursionConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionRecursionConfigResponse$RecursiveLoop', type: ShapeType::Enum, memberName: 'RecursiveLoop', memberIndex: 0, targetClass: RecursiveLoop::class)
            ],
            targetClass: GetFunctionRecursionConfigResponse::class
        );
    }

    public static function getFunctionRequest(): Schema
    {
        if (isset(self::$GetFunctionRequest)) {
            return self::$GetFunctionRequest;
        }

        return self::$GetFunctionRequest = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: GetFunctionRequest::class
        );
    }

    public static function getFunctionResponse(): Schema
    {
        if (isset(self::$GetFunctionResponse)) {
            return self::$GetFunctionResponse;
        }

        return self::$GetFunctionResponse = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionResponse$Configuration', type: ShapeType::Structure, memberName: 'Configuration', memberIndex: 0, members: self::functionConfiguration()->getMembers(), targetClass: FunctionConfiguration::class),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionResponse$Code', type: ShapeType::Structure, memberName: 'Code', memberIndex: 1, members: self::functionCodeLocation()->getMembers(), targetClass: FunctionCodeLocation::class),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionResponse$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 2, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionResponse$TagsError', type: ShapeType::Structure, memberName: 'TagsError', memberIndex: 3, members: self::tagsError()->getMembers(), targetClass: TagsError::class),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionResponse$Concurrency', type: ShapeType::Structure, memberName: 'Concurrency', memberIndex: 4, members: self::concurrency()->getMembers(), targetClass: Concurrency::class)
            ],
            targetClass: GetFunctionResponse::class
        );
    }

    public static function getFunctionScalingConfigRequest(): Schema
    {
        if (isset(self::$GetFunctionScalingConfigRequest)) {
            return self::$GetFunctionScalingConfigRequest;
        }

        return self::$GetFunctionScalingConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionScalingConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionScalingConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionScalingConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier', 14 => true])
            ],
            targetClass: GetFunctionScalingConfigRequest::class
        );
    }

    public static function getFunctionScalingConfigResponse(): Schema
    {
        if (isset(self::$GetFunctionScalingConfigResponse)) {
            return self::$GetFunctionScalingConfigResponse;
        }

        return self::$GetFunctionScalingConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionScalingConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionScalingConfigResponse$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionScalingConfigResponse$AppliedFunctionScalingConfig', type: ShapeType::Structure, memberName: 'AppliedFunctionScalingConfig', memberIndex: 1, members: self::functionScalingConfig()->getMembers(), targetClass: FunctionScalingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionScalingConfigResponse$RequestedFunctionScalingConfig', type: ShapeType::Structure, memberName: 'RequestedFunctionScalingConfig', memberIndex: 2, members: self::functionScalingConfig()->getMembers(), targetClass: FunctionScalingConfig::class)
            ],
            targetClass: GetFunctionScalingConfigResponse::class
        );
    }

    public static function getFunctionUrlConfigRequest(): Schema
    {
        if (isset(self::$GetFunctionUrlConfigRequest)) {
            return self::$GetFunctionUrlConfigRequest;
        }

        return self::$GetFunctionUrlConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionUrlConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: GetFunctionUrlConfigRequest::class
        );
    }

    public static function getFunctionUrlConfigResponse(): Schema
    {
        if (isset(self::$GetFunctionUrlConfigResponse)) {
            return self::$GetFunctionUrlConfigResponse;
        }

        return self::$GetFunctionUrlConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#GetFunctionUrlConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigResponse$FunctionUrl', type: ShapeType::String_, memberName: 'FunctionUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigResponse$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigResponse$AuthType', type: ShapeType::Enum, memberName: 'AuthType', memberIndex: 2, traits: [14 => true], targetClass: FunctionUrlAuthType::class),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigResponse$CreationTime', type: ShapeType::String_, memberName: 'CreationTime', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigResponse$LastModifiedTime', type: ShapeType::String_, memberName: 'LastModifiedTime', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigResponse$Cors', type: ShapeType::Structure, memberName: 'Cors', memberIndex: 5, members: self::cors()->getMembers(), targetClass: Cors::class),
                new Schema(id: 'com.amazonaws.lambda#GetFunctionUrlConfigResponse$InvokeMode', type: ShapeType::Enum, memberName: 'InvokeMode', memberIndex: 6, targetClass: InvokeMode::class)
            ],
            targetClass: GetFunctionUrlConfigResponse::class
        );
    }

    public static function getLayerRequest(): Schema
    {
        if (isset(self::$GetLayerRequest)) {
            return self::$GetLayerRequest;
        }

        return self::$GetLayerRequest = new Schema(
            id: 'com.amazonaws.lambda#GetLayerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetLayerRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetLayerRequest::class
        );
    }

    public static function getLayerResponse(): Schema
    {
        if (isset(self::$GetLayerResponse)) {
            return self::$GetLayerResponse;
        }

        return self::$GetLayerResponse = new Schema(
            id: 'com.amazonaws.lambda#GetLayerResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$LayerArn', type: ShapeType::String_, memberName: 'LayerArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 3, targetClass: LayerState::class),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$StateReason', type: ShapeType::String_, memberName: 'StateReason', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$StateReasonCode', type: ShapeType::Enum, memberName: 'StateReasonCode', memberIndex: 6, targetClass: LayerStateReasonCode::class),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$LastUpdateStatus', type: ShapeType::Enum, memberName: 'LastUpdateStatus', memberIndex: 7, targetClass: LastUpdateStatus::class),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$LastUpdateStatusReason', type: ShapeType::String_, memberName: 'LastUpdateStatusReason', memberIndex: 8),
                new Schema(id: 'com.amazonaws.lambda#GetLayerResponse$LastUpdateStatusReasonCode', type: ShapeType::Enum, memberName: 'LastUpdateStatusReasonCode', memberIndex: 9, targetClass: LayerLastUpdateStatusReasonCode::class)
            ],
            targetClass: GetLayerResponse::class
        );
    }

    public static function getLayerVersionByArnRequest(): Schema
    {
        if (isset(self::$GetLayerVersionByArnRequest)) {
            return self::$GetLayerVersionByArnRequest;
        }

        return self::$GetLayerVersionByArnRequest = new Schema(
            id: 'com.amazonaws.lambda#GetLayerVersionByArnRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionByArnRequest$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 0, traits: [9 => 'Arn', 14 => true])
            ],
            targetClass: GetLayerVersionByArnRequest::class
        );
    }

    public static function getLayerVersionPolicyRequest(): Schema
    {
        if (isset(self::$GetLayerVersionPolicyRequest)) {
            return self::$GetLayerVersionPolicyRequest;
        }

        return self::$GetLayerVersionPolicyRequest = new Schema(
            id: 'com.amazonaws.lambda#GetLayerVersionPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionPolicyRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionPolicyRequest$VersionNumber', type: ShapeType::Long, memberName: 'VersionNumber', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: GetLayerVersionPolicyRequest::class
        );
    }

    public static function getLayerVersionPolicyResponse(): Schema
    {
        if (isset(self::$GetLayerVersionPolicyResponse)) {
            return self::$GetLayerVersionPolicyResponse;
        }

        return self::$GetLayerVersionPolicyResponse = new Schema(
            id: 'com.amazonaws.lambda#GetLayerVersionPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionPolicyResponse$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionPolicyResponse$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 1)
            ],
            targetClass: GetLayerVersionPolicyResponse::class
        );
    }

    public static function getLayerVersionRequest(): Schema
    {
        if (isset(self::$GetLayerVersionRequest)) {
            return self::$GetLayerVersionRequest;
        }

        return self::$GetLayerVersionRequest = new Schema(
            id: 'com.amazonaws.lambda#GetLayerVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionRequest$VersionNumber', type: ShapeType::Long, memberName: 'VersionNumber', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: GetLayerVersionRequest::class
        );
    }

    public static function getLayerVersionResponse(): Schema
    {
        if (isset(self::$GetLayerVersionResponse)) {
            return self::$GetLayerVersionResponse;
        }

        return self::$GetLayerVersionResponse = new Schema(
            id: 'com.amazonaws.lambda#GetLayerVersionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$Version', type: ShapeType::Long, memberName: 'Version', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$Content', type: ShapeType::Structure, memberName: 'Content', memberIndex: 1, members: self::layerVersionContentOutput()->getMembers(), targetClass: LayerVersionContentOutput::class),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$LayerArn', type: ShapeType::String_, memberName: 'LayerArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$LayerVersionArn', type: ShapeType::String_, memberName: 'LayerVersionArn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$CreatedDate', type: ShapeType::String_, memberName: 'CreatedDate', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$CompatibleArchitectures', type: ShapeType::List_, memberName: 'CompatibleArchitectures', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CompatibleArchitectures$member'] ??= new Schema(id: 'com.amazonaws.lambda#CompatibleArchitectures$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Architecture::class)),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$CompatibleRuntimes', type: ShapeType::List_, memberName: 'CompatibleRuntimes', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CompatibleRuntimes$member'] ??= new Schema(id: 'com.amazonaws.lambda#CompatibleRuntimes$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Runtime::class)),
                new Schema(id: 'com.amazonaws.lambda#GetLayerVersionResponse$LicenseInfo', type: ShapeType::String_, memberName: 'LicenseInfo', memberIndex: 8)
            ],
            targetClass: GetLayerVersionResponse::class
        );
    }

    public static function getPolicyRequest(): Schema
    {
        if (isset(self::$GetPolicyRequest)) {
            return self::$GetPolicyRequest;
        }

        return self::$GetPolicyRequest = new Schema(
            id: 'com.amazonaws.lambda#GetPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetPolicyRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetPolicyRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: GetPolicyRequest::class
        );
    }

    public static function getPolicyResponse(): Schema
    {
        if (isset(self::$GetPolicyResponse)) {
            return self::$GetPolicyResponse;
        }

        return self::$GetPolicyResponse = new Schema(
            id: 'com.amazonaws.lambda#GetPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetPolicyResponse$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#GetPolicyResponse$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 1)
            ],
            targetClass: GetPolicyResponse::class
        );
    }

    public static function getProvisionedConcurrencyConfigRequest(): Schema
    {
        if (isset(self::$GetProvisionedConcurrencyConfigRequest)) {
            return self::$GetProvisionedConcurrencyConfigRequest;
        }

        return self::$GetProvisionedConcurrencyConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier', 14 => true])
            ],
            targetClass: GetProvisionedConcurrencyConfigRequest::class
        );
    }

    public static function getProvisionedConcurrencyConfigResponse(): Schema
    {
        if (isset(self::$GetProvisionedConcurrencyConfigResponse)) {
            return self::$GetProvisionedConcurrencyConfigResponse;
        }

        return self::$GetProvisionedConcurrencyConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigResponse$RequestedProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'RequestedProvisionedConcurrentExecutions', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigResponse$AvailableProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'AvailableProvisionedConcurrentExecutions', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigResponse$AllocatedProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'AllocatedProvisionedConcurrentExecutions', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 3, targetClass: ProvisionedConcurrencyStatusEnum::class),
                new Schema(id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigResponse$StatusReason', type: ShapeType::String_, memberName: 'StatusReason', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#GetProvisionedConcurrencyConfigResponse$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 5)
            ],
            targetClass: GetProvisionedConcurrencyConfigResponse::class
        );
    }

    public static function getResourcePolicyRequest(): Schema
    {
        if (isset(self::$GetResourcePolicyRequest)) {
            return self::$GetResourcePolicyRequest;
        }

        return self::$GetResourcePolicyRequest = new Schema(
            id: 'com.amazonaws.lambda#GetResourcePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetResourcePolicyRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetResourcePolicyRequest::class
        );
    }

    public static function getResourcePolicyResponse(): Schema
    {
        if (isset(self::$GetResourcePolicyResponse)) {
            return self::$GetResourcePolicyResponse;
        }

        return self::$GetResourcePolicyResponse = new Schema(
            id: 'com.amazonaws.lambda#GetResourcePolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetResourcePolicyResponse$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#GetResourcePolicyResponse$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 1)
            ],
            targetClass: GetResourcePolicyResponse::class
        );
    }

    public static function getRuntimeManagementConfigRequest(): Schema
    {
        if (isset(self::$GetRuntimeManagementConfigRequest)) {
            return self::$GetRuntimeManagementConfigRequest;
        }

        return self::$GetRuntimeManagementConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#GetRuntimeManagementConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetRuntimeManagementConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#GetRuntimeManagementConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier'])
            ],
            targetClass: GetRuntimeManagementConfigRequest::class
        );
    }

    public static function getRuntimeManagementConfigResponse(): Schema
    {
        if (isset(self::$GetRuntimeManagementConfigResponse)) {
            return self::$GetRuntimeManagementConfigResponse;
        }

        return self::$GetRuntimeManagementConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#GetRuntimeManagementConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#GetRuntimeManagementConfigResponse$UpdateRuntimeOn', type: ShapeType::Enum, memberName: 'UpdateRuntimeOn', memberIndex: 0, targetClass: UpdateRuntimeOn::class),
                new Schema(id: 'com.amazonaws.lambda#GetRuntimeManagementConfigResponse$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#GetRuntimeManagementConfigResponse$RuntimeVersionArn', type: ShapeType::String_, memberName: 'RuntimeVersionArn', memberIndex: 2)
            ],
            targetClass: GetRuntimeManagementConfigResponse::class
        );
    }

    public static function imageConfig(): Schema
    {
        if (isset(self::$ImageConfig)) {
            return self::$ImageConfig;
        }

        return self::$ImageConfig = new Schema(
            id: 'com.amazonaws.lambda#ImageConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ImageConfig$EntryPoint', type: ShapeType::List_, memberName: 'EntryPoint', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#StringList$member'] ??= new Schema(id: 'com.amazonaws.lambda#StringList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#ImageConfig$Command', type: ShapeType::List_, memberName: 'Command', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#StringList$member']),
                new Schema(id: 'com.amazonaws.lambda#ImageConfig$WorkingDirectory', type: ShapeType::String_, memberName: 'WorkingDirectory', memberIndex: 2)
            ],
            targetClass: ImageConfig::class
        );
    }

    public static function imageConfigError(): Schema
    {
        if (isset(self::$ImageConfigError)) {
            return self::$ImageConfigError;
        }

        return self::$ImageConfigError = new Schema(
            id: 'com.amazonaws.lambda#ImageConfigError',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ImageConfigError$ErrorCode', type: ShapeType::String_, memberName: 'ErrorCode', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ImageConfigError$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1, traits: [20 => true])
            ],
            targetClass: ImageConfigError::class
        );
    }

    public static function imageConfigResponse(): Schema
    {
        if (isset(self::$ImageConfigResponse)) {
            return self::$ImageConfigResponse;
        }

        return self::$ImageConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#ImageConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ImageConfigResponse$ImageConfig', type: ShapeType::Structure, memberName: 'ImageConfig', memberIndex: 0, members: self::imageConfig()->getMembers(), targetClass: ImageConfig::class),
                new Schema(id: 'com.amazonaws.lambda#ImageConfigResponse$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 1, members: self::imageConfigError()->getMembers(), targetClass: ImageConfigError::class)
            ],
            targetClass: ImageConfigResponse::class
        );
    }

    public static function instanceRequirements(): Schema
    {
        if (isset(self::$InstanceRequirements)) {
            return self::$InstanceRequirements;
        }

        return self::$InstanceRequirements = new Schema(
            id: 'com.amazonaws.lambda#InstanceRequirements',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InstanceRequirements$Architectures', type: ShapeType::List_, memberName: 'Architectures', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#ArchitecturesList$member'] ??= new Schema(id: 'com.amazonaws.lambda#ArchitecturesList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Architecture::class)),
                new Schema(id: 'com.amazonaws.lambda#InstanceRequirements$AllowedInstanceTypes', type: ShapeType::List_, memberName: 'AllowedInstanceTypes', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#InstanceTypeSet$member'] ??= new Schema(id: 'com.amazonaws.lambda#InstanceTypeSet$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#InstanceRequirements$ExcludedInstanceTypes', type: ShapeType::List_, memberName: 'ExcludedInstanceTypes', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.lambda#InstanceTypeSet$member'])
            ],
            targetClass: InstanceRequirements::class
        );
    }

    public static function invalidCodeSignatureException(): Schema
    {
        if (isset(self::$InvalidCodeSignatureException)) {
            return self::$InvalidCodeSignatureException;
        }

        return self::$InvalidCodeSignatureException = new Schema(
            id: 'com.amazonaws.lambda#InvalidCodeSignatureException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvalidCodeSignatureException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#InvalidCodeSignatureException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: InvalidCodeSignatureException::class
        );
    }

    public static function invalidParameterValueException(): Schema
    {
        if (isset(self::$InvalidParameterValueException)) {
            return self::$InvalidParameterValueException;
        }

        return self::$InvalidParameterValueException = new Schema(
            id: 'com.amazonaws.lambda#InvalidParameterValueException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvalidParameterValueException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#InvalidParameterValueException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: InvalidParameterValueException::class
        );
    }

    public static function invalidRequestContentException(): Schema
    {
        if (isset(self::$InvalidRequestContentException)) {
            return self::$InvalidRequestContentException;
        }

        return self::$InvalidRequestContentException = new Schema(
            id: 'com.amazonaws.lambda#InvalidRequestContentException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvalidRequestContentException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#InvalidRequestContentException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: InvalidRequestContentException::class
        );
    }

    public static function invalidRuntimeException(): Schema
    {
        if (isset(self::$InvalidRuntimeException)) {
            return self::$InvalidRuntimeException;
        }

        return self::$InvalidRuntimeException = new Schema(
            id: 'com.amazonaws.lambda#InvalidRuntimeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvalidRuntimeException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#InvalidRuntimeException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: InvalidRuntimeException::class
        );
    }

    public static function invalidSecurityGroupIDException(): Schema
    {
        if (isset(self::$InvalidSecurityGroupIDException)) {
            return self::$InvalidSecurityGroupIDException;
        }

        return self::$InvalidSecurityGroupIDException = new Schema(
            id: 'com.amazonaws.lambda#InvalidSecurityGroupIDException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvalidSecurityGroupIDException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#InvalidSecurityGroupIDException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: InvalidSecurityGroupIDException::class
        );
    }

    public static function invalidSubnetIDException(): Schema
    {
        if (isset(self::$InvalidSubnetIDException)) {
            return self::$InvalidSubnetIDException;
        }

        return self::$InvalidSubnetIDException = new Schema(
            id: 'com.amazonaws.lambda#InvalidSubnetIDException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvalidSubnetIDException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#InvalidSubnetIDException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: InvalidSubnetIDException::class
        );
    }

    public static function invalidZipFileException(): Schema
    {
        if (isset(self::$InvalidZipFileException)) {
            return self::$InvalidZipFileException;
        }

        return self::$InvalidZipFileException = new Schema(
            id: 'com.amazonaws.lambda#InvalidZipFileException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvalidZipFileException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#InvalidZipFileException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: InvalidZipFileException::class
        );
    }

    public static function invocationCompletedDetails(): Schema
    {
        if (isset(self::$InvocationCompletedDetails)) {
            return self::$InvocationCompletedDetails;
        }

        return self::$InvocationCompletedDetails = new Schema(
            id: 'com.amazonaws.lambda#InvocationCompletedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvocationCompletedDetails$StartTimestamp', type: ShapeType::Timestamp, memberName: 'StartTimestamp', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvocationCompletedDetails$EndTimestamp', type: ShapeType::Timestamp, memberName: 'EndTimestamp', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvocationCompletedDetails$RequestId', type: ShapeType::String_, memberName: 'RequestId', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvocationCompletedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 3, members: self::eventError()->getMembers(), targetClass: EventError::class)
            ],
            targetClass: InvocationCompletedDetails::class
        );
    }

    public static function invocationRequest(): Schema
    {
        if (isset(self::$InvocationRequest)) {
            return self::$InvocationRequest;
        }

        return self::$InvocationRequest = new Schema(
            id: 'com.amazonaws.lambda#InvocationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvocationRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvocationRequest$InvocationType', type: ShapeType::Enum, memberName: 'InvocationType', memberIndex: 1, traits: [5 => 'X-Amz-Invocation-Type'], targetClass: InvocationType::class),
                new Schema(id: 'com.amazonaws.lambda#InvocationRequest$LogType', type: ShapeType::Enum, memberName: 'LogType', memberIndex: 2, traits: [5 => 'X-Amz-Log-Type'], targetClass: LogType::class),
                new Schema(id: 'com.amazonaws.lambda#InvocationRequest$ClientContext', type: ShapeType::String_, memberName: 'ClientContext', memberIndex: 3, traits: [5 => 'X-Amz-Client-Context']),
                new Schema(id: 'com.amazonaws.lambda#InvocationRequest$DurableExecutionName', type: ShapeType::String_, memberName: 'DurableExecutionName', memberIndex: 4, traits: [5 => 'X-Amz-Durable-Execution-Name']),
                new Schema(id: 'com.amazonaws.lambda#InvocationRequest$Payload', type: ShapeType::Blob, memberName: 'Payload', memberIndex: 5, traits: [7 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvocationRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 6, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#InvocationRequest$TenantId', type: ShapeType::String_, memberName: 'TenantId', memberIndex: 7, traits: [5 => 'X-Amz-Tenant-Id'])
            ],
            targetClass: InvocationRequest::class
        );
    }

    public static function invocationResponse(): Schema
    {
        if (isset(self::$InvocationResponse)) {
            return self::$InvocationResponse;
        }

        return self::$InvocationResponse = new Schema(
            id: 'com.amazonaws.lambda#InvocationResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvocationResponse$StatusCode', type: ShapeType::Integer, memberName: 'StatusCode', memberIndex: 0, traits: [11 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvocationResponse$FunctionError', type: ShapeType::String_, memberName: 'FunctionError', memberIndex: 1, traits: [5 => 'X-Amz-Function-Error']),
                new Schema(id: 'com.amazonaws.lambda#InvocationResponse$LogResult', type: ShapeType::String_, memberName: 'LogResult', memberIndex: 2, traits: [5 => 'X-Amz-Log-Result']),
                new Schema(id: 'com.amazonaws.lambda#InvocationResponse$Payload', type: ShapeType::Blob, memberName: 'Payload', memberIndex: 3, traits: [7 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvocationResponse$ExecutedVersion', type: ShapeType::String_, memberName: 'ExecutedVersion', memberIndex: 4, traits: [5 => 'X-Amz-Executed-Version']),
                new Schema(id: 'com.amazonaws.lambda#InvocationResponse$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 5, traits: [5 => 'X-Amz-Durable-Execution-Arn'])
            ],
            targetClass: InvocationResponse::class
        );
    }

    public static function invokeAsyncRequest(): Schema
    {
        if (isset(self::$InvokeAsyncRequest)) {
            return self::$InvokeAsyncRequest;
        }

        return self::$InvokeAsyncRequest = new Schema(
            id: 'com.amazonaws.lambda#InvokeAsyncRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvokeAsyncRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvokeAsyncRequest$InvokeArgs', type: ShapeType::Blob, memberName: 'InvokeArgs', memberIndex: 1, traits: [7 => true, 14 => true, 16 => true])
            ],
            targetClass: InvokeAsyncRequest::class
        );
    }

    public static function invokeAsyncResponse(): Schema
    {
        if (isset(self::$InvokeAsyncResponse)) {
            return self::$InvokeAsyncResponse;
        }

        return self::$InvokeAsyncResponse = new Schema(
            id: 'com.amazonaws.lambda#InvokeAsyncResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvokeAsyncResponse$Status', type: ShapeType::Integer, memberName: 'Status', memberIndex: 0, traits: [11 => true])
            ],
            targetClass: InvokeAsyncResponse::class
        );
    }

    public static function invokeResponseStreamUpdate(): Schema
    {
        if (isset(self::$InvokeResponseStreamUpdate)) {
            return self::$InvokeResponseStreamUpdate;
        }

        return self::$InvokeResponseStreamUpdate = new Schema(
            id: 'com.amazonaws.lambda#InvokeResponseStreamUpdate',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvokeResponseStreamUpdate$Payload', type: ShapeType::Blob, memberName: 'Payload', memberIndex: 0, traits: [20 => true])
            ],
            targetClass: InvokeResponseStreamUpdate::class
        );
    }

    public static function invokeWithResponseStreamCompleteEvent(): Schema
    {
        if (isset(self::$InvokeWithResponseStreamCompleteEvent)) {
            return self::$InvokeWithResponseStreamCompleteEvent;
        }

        return self::$InvokeWithResponseStreamCompleteEvent = new Schema(
            id: 'com.amazonaws.lambda#InvokeWithResponseStreamCompleteEvent',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamCompleteEvent$ErrorCode', type: ShapeType::String_, memberName: 'ErrorCode', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamCompleteEvent$ErrorDetails', type: ShapeType::String_, memberName: 'ErrorDetails', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamCompleteEvent$LogResult', type: ShapeType::String_, memberName: 'LogResult', memberIndex: 2)
            ],
            targetClass: InvokeWithResponseStreamCompleteEvent::class
        );
    }

    public static function invokeWithResponseStreamRequest(): Schema
    {
        if (isset(self::$InvokeWithResponseStreamRequest)) {
            return self::$InvokeWithResponseStreamRequest;
        }

        return self::$InvokeWithResponseStreamRequest = new Schema(
            id: 'com.amazonaws.lambda#InvokeWithResponseStreamRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamRequest$LogType', type: ShapeType::Enum, memberName: 'LogType', memberIndex: 1, traits: [5 => 'X-Amz-Log-Type'], targetClass: LogType::class),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamRequest$ClientContext', type: ShapeType::String_, memberName: 'ClientContext', memberIndex: 2, traits: [5 => 'X-Amz-Client-Context']),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 3, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamRequest$Payload', type: ShapeType::Blob, memberName: 'Payload', memberIndex: 4, traits: [7 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamRequest$TenantId', type: ShapeType::String_, memberName: 'TenantId', memberIndex: 5, traits: [5 => 'X-Amz-Tenant-Id']),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamRequest$InvocationType', type: ShapeType::Enum, memberName: 'InvocationType', memberIndex: 6, traits: [5 => 'X-Amz-Invocation-Type'], targetClass: ResponseStreamingInvocationType::class)
            ],
            targetClass: InvokeWithResponseStreamRequest::class
        );
    }

    public static function invokeWithResponseStreamResponse(): Schema
    {
        if (isset(self::$InvokeWithResponseStreamResponse)) {
            return self::$InvokeWithResponseStreamResponse;
        }

        return self::$InvokeWithResponseStreamResponse = new Schema(
            id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponse$StatusCode', type: ShapeType::Integer, memberName: 'StatusCode', memberIndex: 0, traits: [11 => true]),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponse$ExecutedVersion', type: ShapeType::String_, memberName: 'ExecutedVersion', memberIndex: 1, traits: [5 => 'X-Amz-Executed-Version']),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponse$EventStream', type: ShapeType::Union, memberName: 'EventStream', memberIndex: 2, members: [new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponseEvent$PayloadChunk', type: ShapeType::Structure, memberName: 'PayloadChunk', memberIndex: 0, targetClass: InvokeResponseStreamUpdate::class), new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponseEvent$InvokeComplete', type: ShapeType::Structure, memberName: 'InvokeComplete', memberIndex: 1, targetClass: InvokeWithResponseStreamCompleteEvent::class)], traits: [7 => true, 16 => true], targetClass: InvokeWithResponseStreamResponseEvent::class),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponse$ResponseStreamContentType', type: ShapeType::String_, memberName: 'ResponseStreamContentType', memberIndex: 3, traits: [5 => 'Content-Type'])
            ],
            targetClass: InvokeWithResponseStreamResponse::class
        );
    }

    public static function kMSAccessDeniedException(): Schema
    {
        if (isset(self::$KMSAccessDeniedException)) {
            return self::$KMSAccessDeniedException;
        }

        return self::$KMSAccessDeniedException = new Schema(
            id: 'com.amazonaws.lambda#KMSAccessDeniedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#KMSAccessDeniedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#KMSAccessDeniedException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: KMSAccessDeniedException::class
        );
    }

    public static function kMSDisabledException(): Schema
    {
        if (isset(self::$KMSDisabledException)) {
            return self::$KMSDisabledException;
        }

        return self::$KMSDisabledException = new Schema(
            id: 'com.amazonaws.lambda#KMSDisabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#KMSDisabledException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#KMSDisabledException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: KMSDisabledException::class
        );
    }

    public static function kMSInvalidStateException(): Schema
    {
        if (isset(self::$KMSInvalidStateException)) {
            return self::$KMSInvalidStateException;
        }

        return self::$KMSInvalidStateException = new Schema(
            id: 'com.amazonaws.lambda#KMSInvalidStateException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#KMSInvalidStateException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#KMSInvalidStateException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: KMSInvalidStateException::class
        );
    }

    public static function kMSNotFoundException(): Schema
    {
        if (isset(self::$KMSNotFoundException)) {
            return self::$KMSNotFoundException;
        }

        return self::$KMSNotFoundException = new Schema(
            id: 'com.amazonaws.lambda#KMSNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#KMSNotFoundException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#KMSNotFoundException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: KMSNotFoundException::class
        );
    }

    public static function kafkaSchemaRegistryAccessConfig(): Schema
    {
        if (isset(self::$KafkaSchemaRegistryAccessConfig)) {
            return self::$KafkaSchemaRegistryAccessConfig;
        }

        return self::$KafkaSchemaRegistryAccessConfig = new Schema(
            id: 'com.amazonaws.lambda#KafkaSchemaRegistryAccessConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#KafkaSchemaRegistryAccessConfig$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 0, targetClass: KafkaSchemaRegistryAuthType::class),
                new Schema(id: 'com.amazonaws.lambda#KafkaSchemaRegistryAccessConfig$URI', type: ShapeType::String_, memberName: 'URI', memberIndex: 1)
            ],
            targetClass: KafkaSchemaRegistryAccessConfig::class
        );
    }

    public static function kafkaSchemaRegistryConfig(): Schema
    {
        if (isset(self::$KafkaSchemaRegistryConfig)) {
            return self::$KafkaSchemaRegistryConfig;
        }

        return self::$KafkaSchemaRegistryConfig = new Schema(
            id: 'com.amazonaws.lambda#KafkaSchemaRegistryConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#KafkaSchemaRegistryConfig$SchemaRegistryURI', type: ShapeType::String_, memberName: 'SchemaRegistryURI', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#KafkaSchemaRegistryConfig$EventRecordFormat', type: ShapeType::Enum, memberName: 'EventRecordFormat', memberIndex: 1, targetClass: SchemaRegistryEventRecordFormat::class),
                new Schema(id: 'com.amazonaws.lambda#KafkaSchemaRegistryConfig$AccessConfigs', type: ShapeType::List_, memberName: 'AccessConfigs', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.lambda#KafkaSchemaRegistryAccessConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#KafkaSchemaRegistryAccessConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::kafkaSchemaRegistryAccessConfig()->getMembers(), targetClass: KafkaSchemaRegistryAccessConfig::class)),
                new Schema(id: 'com.amazonaws.lambda#KafkaSchemaRegistryConfig$SchemaValidationConfigs', type: ShapeType::List_, memberName: 'SchemaValidationConfigs', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.lambda#KafkaSchemaValidationConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#KafkaSchemaValidationConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::kafkaSchemaValidationConfig()->getMembers(), targetClass: KafkaSchemaValidationConfig::class))
            ],
            targetClass: KafkaSchemaRegistryConfig::class
        );
    }

    public static function kafkaSchemaValidationConfig(): Schema
    {
        if (isset(self::$KafkaSchemaValidationConfig)) {
            return self::$KafkaSchemaValidationConfig;
        }

        return self::$KafkaSchemaValidationConfig = new Schema(
            id: 'com.amazonaws.lambda#KafkaSchemaValidationConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#KafkaSchemaValidationConfig$Attribute', type: ShapeType::Enum, memberName: 'Attribute', memberIndex: 0, targetClass: KafkaSchemaValidationAttribute::class)
            ],
            targetClass: KafkaSchemaValidationConfig::class
        );
    }

    public static function lambdaManagedInstancesCapacityProviderConfig(): Schema
    {
        if (isset(self::$LambdaManagedInstancesCapacityProviderConfig)) {
            return self::$LambdaManagedInstancesCapacityProviderConfig;
        }

        return self::$LambdaManagedInstancesCapacityProviderConfig = new Schema(
            id: 'com.amazonaws.lambda#LambdaManagedInstancesCapacityProviderConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#LambdaManagedInstancesCapacityProviderConfig$CapacityProviderArn', type: ShapeType::String_, memberName: 'CapacityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#LambdaManagedInstancesCapacityProviderConfig$PerExecutionEnvironmentMaxConcurrency', type: ShapeType::Integer, memberName: 'PerExecutionEnvironmentMaxConcurrency', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#LambdaManagedInstancesCapacityProviderConfig$ExecutionEnvironmentMemoryGiBPerVCpu', type: ShapeType::Double, memberName: 'ExecutionEnvironmentMemoryGiBPerVCpu', memberIndex: 2)
            ],
            targetClass: LambdaManagedInstancesCapacityProviderConfig::class
        );
    }

    public static function layer(): Schema
    {
        if (isset(self::$Layer)) {
            return self::$Layer;
        }

        return self::$Layer = new Schema(
            id: 'com.amazonaws.lambda#Layer',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#Layer$CodeSize', type: ShapeType::Long, memberName: 'CodeSize', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#Layer$Arn', type: ShapeType::String_, memberName: 'Arn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#Layer$SigningProfileVersionArn', type: ShapeType::String_, memberName: 'SigningProfileVersionArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#Layer$SigningJobArn', type: ShapeType::String_, memberName: 'SigningJobArn', memberIndex: 3)
            ],
            targetClass: Layer::class
        );
    }

    public static function layerVersionContentInput(): Schema
    {
        if (isset(self::$LayerVersionContentInput)) {
            return self::$LayerVersionContentInput;
        }

        return self::$LayerVersionContentInput = new Schema(
            id: 'com.amazonaws.lambda#LayerVersionContentInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentInput$S3Bucket', type: ShapeType::String_, memberName: 'S3Bucket', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentInput$S3Key', type: ShapeType::String_, memberName: 'S3Key', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentInput$S3ObjectVersion', type: ShapeType::String_, memberName: 'S3ObjectVersion', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentInput$S3ObjectStorageMode', type: ShapeType::Enum, memberName: 'S3ObjectStorageMode', memberIndex: 3, targetClass: S3ObjectStorageMode::class),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentInput$ZipFile', type: ShapeType::Blob, memberName: 'ZipFile', memberIndex: 4, traits: [20 => true])
            ],
            targetClass: LayerVersionContentInput::class
        );
    }

    public static function layerVersionContentOutput(): Schema
    {
        if (isset(self::$LayerVersionContentOutput)) {
            return self::$LayerVersionContentOutput;
        }

        return self::$LayerVersionContentOutput = new Schema(
            id: 'com.amazonaws.lambda#LayerVersionContentOutput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentOutput$CodeSize', type: ShapeType::Long, memberName: 'CodeSize', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentOutput$Location', type: ShapeType::String_, memberName: 'Location', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentOutput$CodeSha256', type: ShapeType::String_, memberName: 'CodeSha256', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentOutput$SigningProfileVersionArn', type: ShapeType::String_, memberName: 'SigningProfileVersionArn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentOutput$SigningJobArn', type: ShapeType::String_, memberName: 'SigningJobArn', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionContentOutput$ResolvedS3Object', type: ShapeType::Structure, memberName: 'ResolvedS3Object', memberIndex: 5, members: self::resolvedS3Object()->getMembers(), targetClass: ResolvedS3Object::class)
            ],
            targetClass: LayerVersionContentOutput::class
        );
    }

    public static function layerVersionsListItem(): Schema
    {
        if (isset(self::$LayerVersionsListItem)) {
            return self::$LayerVersionsListItem;
        }

        return self::$LayerVersionsListItem = new Schema(
            id: 'com.amazonaws.lambda#LayerVersionsListItem',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#LayerVersionsListItem$Version', type: ShapeType::Long, memberName: 'Version', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionsListItem$LayerVersionArn', type: ShapeType::String_, memberName: 'LayerVersionArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionsListItem$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionsListItem$CreatedDate', type: ShapeType::String_, memberName: 'CreatedDate', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionsListItem$CompatibleArchitectures', type: ShapeType::List_, memberName: 'CompatibleArchitectures', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CompatibleArchitectures$member'] ??= new Schema(id: 'com.amazonaws.lambda#CompatibleArchitectures$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Architecture::class)),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionsListItem$CompatibleRuntimes', type: ShapeType::List_, memberName: 'CompatibleRuntimes', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CompatibleRuntimes$member'] ??= new Schema(id: 'com.amazonaws.lambda#CompatibleRuntimes$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Runtime::class)),
                new Schema(id: 'com.amazonaws.lambda#LayerVersionsListItem$LicenseInfo', type: ShapeType::String_, memberName: 'LicenseInfo', memberIndex: 6)
            ],
            targetClass: LayerVersionsListItem::class
        );
    }

    public static function layersListItem(): Schema
    {
        if (isset(self::$LayersListItem)) {
            return self::$LayersListItem;
        }

        return self::$LayersListItem = new Schema(
            id: 'com.amazonaws.lambda#LayersListItem',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#LayersListItem$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#LayersListItem$LayerArn', type: ShapeType::String_, memberName: 'LayerArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#LayersListItem$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#LayersListItem$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 3, targetClass: LayerState::class),
                new Schema(id: 'com.amazonaws.lambda#LayersListItem$LatestMatchingVersion', type: ShapeType::Structure, memberName: 'LatestMatchingVersion', memberIndex: 4, members: self::layerVersionsListItem()->getMembers(), targetClass: LayerVersionsListItem::class)
            ],
            targetClass: LayersListItem::class
        );
    }

    public static function listAliasesRequest(): Schema
    {
        if (isset(self::$ListAliasesRequest)) {
            return self::$ListAliasesRequest;
        }

        return self::$ListAliasesRequest = new Schema(
            id: 'com.amazonaws.lambda#ListAliasesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListAliasesRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListAliasesRequest$FunctionVersion', type: ShapeType::String_, memberName: 'FunctionVersion', memberIndex: 1, traits: [9 => 'FunctionVersion']),
                new Schema(id: 'com.amazonaws.lambda#ListAliasesRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListAliasesRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListAliasesRequest::class
        );
    }

    public static function listAliasesResponse(): Schema
    {
        if (isset(self::$ListAliasesResponse)) {
            return self::$ListAliasesResponse;
        }

        return self::$ListAliasesResponse = new Schema(
            id: 'com.amazonaws.lambda#ListAliasesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListAliasesResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ListAliasesResponse$Aliases', type: ShapeType::List_, memberName: 'Aliases', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#AliasList$member'] ??= new Schema(id: 'com.amazonaws.lambda#AliasList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::aliasConfiguration()->getMembers(), targetClass: AliasConfiguration::class))
            ],
            targetClass: ListAliasesResponse::class
        );
    }

    public static function listCapacityProvidersRequest(): Schema
    {
        if (isset(self::$ListCapacityProvidersRequest)) {
            return self::$ListCapacityProvidersRequest;
        }

        return self::$ListCapacityProvidersRequest = new Schema(
            id: 'com.amazonaws.lambda#ListCapacityProvidersRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListCapacityProvidersRequest$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 0, traits: [9 => 'State'], targetClass: CapacityProviderState::class),
                new Schema(id: 'com.amazonaws.lambda#ListCapacityProvidersRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListCapacityProvidersRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListCapacityProvidersRequest::class
        );
    }

    public static function listCapacityProvidersResponse(): Schema
    {
        if (isset(self::$ListCapacityProvidersResponse)) {
            return self::$ListCapacityProvidersResponse;
        }

        return self::$ListCapacityProvidersResponse = new Schema(
            id: 'com.amazonaws.lambda#ListCapacityProvidersResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListCapacityProvidersResponse$CapacityProviders', type: ShapeType::List_, memberName: 'CapacityProviders', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CapacityProvidersList$member'] ??= new Schema(id: 'com.amazonaws.lambda#CapacityProvidersList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::capacityProvider()->getMembers(), targetClass: CapacityProvider::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListCapacityProvidersResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: ListCapacityProvidersResponse::class
        );
    }

    public static function listCodeSigningConfigsRequest(): Schema
    {
        if (isset(self::$ListCodeSigningConfigsRequest)) {
            return self::$ListCodeSigningConfigsRequest;
        }

        return self::$ListCodeSigningConfigsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListCodeSigningConfigsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListCodeSigningConfigsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 0, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListCodeSigningConfigsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 1, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListCodeSigningConfigsRequest::class
        );
    }

    public static function listCodeSigningConfigsResponse(): Schema
    {
        if (isset(self::$ListCodeSigningConfigsResponse)) {
            return self::$ListCodeSigningConfigsResponse;
        }

        return self::$ListCodeSigningConfigsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListCodeSigningConfigsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListCodeSigningConfigsResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ListCodeSigningConfigsResponse$CodeSigningConfigs', type: ShapeType::List_, memberName: 'CodeSigningConfigs', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CodeSigningConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#CodeSigningConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::codeSigningConfig()->getMembers(), targetClass: CodeSigningConfig::class))
            ],
            targetClass: ListCodeSigningConfigsResponse::class
        );
    }

    public static function listDurableExecutionJobsRequest(): Schema
    {
        if (isset(self::$ListDurableExecutionJobsRequest)) {
            return self::$ListDurableExecutionJobsRequest;
        }

        return self::$ListDurableExecutionJobsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListDurableExecutionJobsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsRequest$JobStatuses', type: ShapeType::List_, memberName: 'JobStatuses', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.lambda#DurableExecutionJobStatusList$member'] ??= new Schema(id: 'com.amazonaws.lambda#DurableExecutionJobStatusList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: DurableExecutionJobStatus::class), traits: [9 => 'JobStatuses']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsRequest$JobType', type: ShapeType::Enum, memberName: 'JobType', memberIndex: 3, traits: [9 => 'JobType'], targetClass: DurableExecutionJobType::class),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsRequest$DryRun', type: ShapeType::Boolean, memberName: 'DryRun', memberIndex: 4, traits: [9 => 'DryRun']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 5, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 6, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListDurableExecutionJobsRequest::class
        );
    }

    public static function listDurableExecutionJobsResponse(): Schema
    {
        if (isset(self::$ListDurableExecutionJobsResponse)) {
            return self::$ListDurableExecutionJobsResponse;
        }

        return self::$ListDurableExecutionJobsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListDurableExecutionJobsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsResponse$Jobs', type: ShapeType::List_, memberName: 'Jobs', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#DurableExecutionJobList$member'] ??= new Schema(id: 'com.amazonaws.lambda#DurableExecutionJobList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::durableExecutionJob()->getMembers(), targetClass: DurableExecutionJob::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionJobsResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: ListDurableExecutionJobsResponse::class
        );
    }

    public static function listDurableExecutionsByFunctionRequest(): Schema
    {
        if (isset(self::$ListDurableExecutionsByFunctionRequest)) {
            return self::$ListDurableExecutionsByFunctionRequest;
        }

        return self::$ListDurableExecutionsByFunctionRequest = new Schema(
            id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$DurableExecutionName', type: ShapeType::String_, memberName: 'DurableExecutionName', memberIndex: 2, traits: [9 => 'DurableExecutionName']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$Statuses', type: ShapeType::List_, memberName: 'Statuses', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.lambda#ExecutionStatusList$member'] ??= new Schema(id: 'com.amazonaws.lambda#ExecutionStatusList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: ExecutionStatus::class), traits: [9 => 'Statuses']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$StartedAfter', type: ShapeType::Timestamp, memberName: 'StartedAfter', memberIndex: 4, traits: [9 => 'StartedAfter']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$StartedBefore', type: ShapeType::Timestamp, memberName: 'StartedBefore', memberIndex: 5, traits: [9 => 'StartedBefore']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$ReverseOrder', type: ShapeType::Boolean, memberName: 'ReverseOrder', memberIndex: 6, traits: [9 => 'ReverseOrder']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 7, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 8, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListDurableExecutionsByFunctionRequest::class
        );
    }

    public static function listDurableExecutionsByFunctionResponse(): Schema
    {
        if (isset(self::$ListDurableExecutionsByFunctionResponse)) {
            return self::$ListDurableExecutionsByFunctionResponse;
        }

        return self::$ListDurableExecutionsByFunctionResponse = new Schema(
            id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionResponse$DurableExecutions', type: ShapeType::List_, memberName: 'DurableExecutions', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#DurableExecutions$member'] ??= new Schema(id: 'com.amazonaws.lambda#DurableExecutions$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::execution()->getMembers(), targetClass: Execution::class)),
                new Schema(id: 'com.amazonaws.lambda#ListDurableExecutionsByFunctionResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: ListDurableExecutionsByFunctionResponse::class
        );
    }

    public static function listEventSourceMappingsRequest(): Schema
    {
        if (isset(self::$ListEventSourceMappingsRequest)) {
            return self::$ListEventSourceMappingsRequest;
        }

        return self::$ListEventSourceMappingsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListEventSourceMappingsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListEventSourceMappingsRequest$EventSourceArn', type: ShapeType::String_, memberName: 'EventSourceArn', memberIndex: 0, traits: [9 => 'EventSourceArn']),
                new Schema(id: 'com.amazonaws.lambda#ListEventSourceMappingsRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 1, traits: [9 => 'FunctionName']),
                new Schema(id: 'com.amazonaws.lambda#ListEventSourceMappingsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListEventSourceMappingsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListEventSourceMappingsRequest::class
        );
    }

    public static function listEventSourceMappingsResponse(): Schema
    {
        if (isset(self::$ListEventSourceMappingsResponse)) {
            return self::$ListEventSourceMappingsResponse;
        }

        return self::$ListEventSourceMappingsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListEventSourceMappingsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListEventSourceMappingsResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ListEventSourceMappingsResponse$EventSourceMappings', type: ShapeType::List_, memberName: 'EventSourceMappings', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#EventSourceMappingsList$member'] ??= new Schema(id: 'com.amazonaws.lambda#EventSourceMappingsList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::eventSourceMappingConfiguration()->getMembers(), targetClass: EventSourceMappingConfiguration::class))
            ],
            targetClass: ListEventSourceMappingsResponse::class
        );
    }

    public static function listFunctionEventInvokeConfigsRequest(): Schema
    {
        if (isset(self::$ListFunctionEventInvokeConfigsRequest)) {
            return self::$ListFunctionEventInvokeConfigsRequest;
        }

        return self::$ListFunctionEventInvokeConfigsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionEventInvokeConfigsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionEventInvokeConfigsRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionEventInvokeConfigsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionEventInvokeConfigsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListFunctionEventInvokeConfigsRequest::class
        );
    }

    public static function listFunctionEventInvokeConfigsResponse(): Schema
    {
        if (isset(self::$ListFunctionEventInvokeConfigsResponse)) {
            return self::$ListFunctionEventInvokeConfigsResponse;
        }

        return self::$ListFunctionEventInvokeConfigsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionEventInvokeConfigsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionEventInvokeConfigsResponse$FunctionEventInvokeConfigs', type: ShapeType::List_, memberName: 'FunctionEventInvokeConfigs', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionEventInvokeConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionEventInvokeConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::functionEventInvokeConfig()->getMembers(), targetClass: FunctionEventInvokeConfig::class)),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionEventInvokeConfigsResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: ListFunctionEventInvokeConfigsResponse::class
        );
    }

    public static function listFunctionUrlConfigsRequest(): Schema
    {
        if (isset(self::$ListFunctionUrlConfigsRequest)) {
            return self::$ListFunctionUrlConfigsRequest;
        }

        return self::$ListFunctionUrlConfigsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionUrlConfigsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionUrlConfigsRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionUrlConfigsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionUrlConfigsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListFunctionUrlConfigsRequest::class
        );
    }

    public static function listFunctionUrlConfigsResponse(): Schema
    {
        if (isset(self::$ListFunctionUrlConfigsResponse)) {
            return self::$ListFunctionUrlConfigsResponse;
        }

        return self::$ListFunctionUrlConfigsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionUrlConfigsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionUrlConfigsResponse$FunctionUrlConfigs', type: ShapeType::List_, memberName: 'FunctionUrlConfigs', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionUrlConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionUrlConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::functionUrlConfig()->getMembers(), targetClass: FunctionUrlConfig::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionUrlConfigsResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: ListFunctionUrlConfigsResponse::class
        );
    }

    public static function listFunctionVersionsByCapacityProviderRequest(): Schema
    {
        if (isset(self::$ListFunctionVersionsByCapacityProviderRequest)) {
            return self::$ListFunctionVersionsByCapacityProviderRequest;
        }

        return self::$ListFunctionVersionsByCapacityProviderRequest = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderRequest$CapacityProviderName', type: ShapeType::String_, memberName: 'CapacityProviderName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListFunctionVersionsByCapacityProviderRequest::class
        );
    }

    public static function listFunctionVersionsByCapacityProviderResponse(): Schema
    {
        if (isset(self::$ListFunctionVersionsByCapacityProviderResponse)) {
            return self::$ListFunctionVersionsByCapacityProviderResponse;
        }

        return self::$ListFunctionVersionsByCapacityProviderResponse = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderResponse$CapacityProviderArn', type: ShapeType::String_, memberName: 'CapacityProviderArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderResponse$FunctionVersions', type: ShapeType::List_, memberName: 'FunctionVersions', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionVersionsByCapacityProviderList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionVersionsByCapacityProviderList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::functionVersionsByCapacityProviderListItem()->getMembers(), targetClass: FunctionVersionsByCapacityProviderListItem::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionVersionsByCapacityProviderResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 2)
            ],
            targetClass: ListFunctionVersionsByCapacityProviderResponse::class
        );
    }

    public static function listFunctionsByCodeSigningConfigRequest(): Schema
    {
        if (isset(self::$ListFunctionsByCodeSigningConfigRequest)) {
            return self::$ListFunctionsByCodeSigningConfigRequest;
        }

        return self::$ListFunctionsByCodeSigningConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionsByCodeSigningConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsByCodeSigningConfigRequest$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsByCodeSigningConfigRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsByCodeSigningConfigRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListFunctionsByCodeSigningConfigRequest::class
        );
    }

    public static function listFunctionsByCodeSigningConfigResponse(): Schema
    {
        if (isset(self::$ListFunctionsByCodeSigningConfigResponse)) {
            return self::$ListFunctionsByCodeSigningConfigResponse;
        }

        return self::$ListFunctionsByCodeSigningConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionsByCodeSigningConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsByCodeSigningConfigResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsByCodeSigningConfigResponse$FunctionArns', type: ShapeType::List_, memberName: 'FunctionArns', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionArnList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionArnList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: ListFunctionsByCodeSigningConfigResponse::class
        );
    }

    public static function listFunctionsRequest(): Schema
    {
        if (isset(self::$ListFunctionsRequest)) {
            return self::$ListFunctionsRequest;
        }

        return self::$ListFunctionsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsRequest$MasterRegion', type: ShapeType::String_, memberName: 'MasterRegion', memberIndex: 0, traits: [9 => 'MasterRegion']),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsRequest$FunctionVersion', type: ShapeType::Enum, memberName: 'FunctionVersion', memberIndex: 1, traits: [9 => 'FunctionVersion'], targetClass: FunctionVersion::class),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListFunctionsRequest::class
        );
    }

    public static function listFunctionsResponse(): Schema
    {
        if (isset(self::$ListFunctionsResponse)) {
            return self::$ListFunctionsResponse;
        }

        return self::$ListFunctionsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListFunctionsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ListFunctionsResponse$Functions', type: ShapeType::List_, memberName: 'Functions', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::functionConfiguration()->getMembers(), targetClass: FunctionConfiguration::class))
            ],
            targetClass: ListFunctionsResponse::class
        );
    }

    public static function listLayerVersionsRequest(): Schema
    {
        if (isset(self::$ListLayerVersionsRequest)) {
            return self::$ListLayerVersionsRequest;
        }

        return self::$ListLayerVersionsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListLayerVersionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListLayerVersionsRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListLayerVersionsRequest$CompatibleArchitecture', type: ShapeType::Enum, memberName: 'CompatibleArchitecture', memberIndex: 1, traits: [9 => 'CompatibleArchitecture'], targetClass: Architecture::class),
                new Schema(id: 'com.amazonaws.lambda#ListLayerVersionsRequest$CompatibleRuntime', type: ShapeType::Enum, memberName: 'CompatibleRuntime', memberIndex: 2, traits: [9 => 'CompatibleRuntime'], targetClass: Runtime::class),
                new Schema(id: 'com.amazonaws.lambda#ListLayerVersionsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 3, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListLayerVersionsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 4, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListLayerVersionsRequest::class
        );
    }

    public static function listLayerVersionsResponse(): Schema
    {
        if (isset(self::$ListLayerVersionsResponse)) {
            return self::$ListLayerVersionsResponse;
        }

        return self::$ListLayerVersionsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListLayerVersionsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListLayerVersionsResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ListLayerVersionsResponse$LayerVersions', type: ShapeType::List_, memberName: 'LayerVersions', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#LayerVersionsList$member'] ??= new Schema(id: 'com.amazonaws.lambda#LayerVersionsList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::layerVersionsListItem()->getMembers(), targetClass: LayerVersionsListItem::class))
            ],
            targetClass: ListLayerVersionsResponse::class
        );
    }

    public static function listLayersRequest(): Schema
    {
        if (isset(self::$ListLayersRequest)) {
            return self::$ListLayersRequest;
        }

        return self::$ListLayersRequest = new Schema(
            id: 'com.amazonaws.lambda#ListLayersRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListLayersRequest$CompatibleArchitecture', type: ShapeType::Enum, memberName: 'CompatibleArchitecture', memberIndex: 0, traits: [9 => 'CompatibleArchitecture'], targetClass: Architecture::class),
                new Schema(id: 'com.amazonaws.lambda#ListLayersRequest$CompatibleRuntime', type: ShapeType::Enum, memberName: 'CompatibleRuntime', memberIndex: 1, traits: [9 => 'CompatibleRuntime'], targetClass: Runtime::class),
                new Schema(id: 'com.amazonaws.lambda#ListLayersRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 2, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListLayersRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 3, traits: [9 => 'MaxItems']),
                new Schema(id: 'com.amazonaws.lambda#ListLayersRequest$States', type: ShapeType::List_, memberName: 'States', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.lambda#LayerStateFilters$member'] ??= new Schema(id: 'com.amazonaws.lambda#LayerStateFilters$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: LayerStateFilter::class), traits: [9 => 'States'])
            ],
            targetClass: ListLayersRequest::class
        );
    }

    public static function listLayersResponse(): Schema
    {
        if (isset(self::$ListLayersResponse)) {
            return self::$ListLayersResponse;
        }

        return self::$ListLayersResponse = new Schema(
            id: 'com.amazonaws.lambda#ListLayersResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListLayersResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ListLayersResponse$Layers', type: ShapeType::List_, memberName: 'Layers', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#LayersList$member'] ??= new Schema(id: 'com.amazonaws.lambda#LayersList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::layersListItem()->getMembers(), targetClass: LayersListItem::class))
            ],
            targetClass: ListLayersResponse::class
        );
    }

    public static function listProvisionedConcurrencyConfigsRequest(): Schema
    {
        if (isset(self::$ListProvisionedConcurrencyConfigsRequest)) {
            return self::$ListProvisionedConcurrencyConfigsRequest;
        }

        return self::$ListProvisionedConcurrencyConfigsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListProvisionedConcurrencyConfigsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListProvisionedConcurrencyConfigsRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListProvisionedConcurrencyConfigsRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListProvisionedConcurrencyConfigsRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListProvisionedConcurrencyConfigsRequest::class
        );
    }

    public static function listProvisionedConcurrencyConfigsResponse(): Schema
    {
        if (isset(self::$ListProvisionedConcurrencyConfigsResponse)) {
            return self::$ListProvisionedConcurrencyConfigsResponse;
        }

        return self::$ListProvisionedConcurrencyConfigsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListProvisionedConcurrencyConfigsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListProvisionedConcurrencyConfigsResponse$ProvisionedConcurrencyConfigs', type: ShapeType::List_, memberName: 'ProvisionedConcurrencyConfigs', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#ProvisionedConcurrencyConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::provisionedConcurrencyConfigListItem()->getMembers(), targetClass: ProvisionedConcurrencyConfigListItem::class)),
                new Schema(id: 'com.amazonaws.lambda#ListProvisionedConcurrencyConfigsResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 1)
            ],
            targetClass: ListProvisionedConcurrencyConfigsResponse::class
        );
    }

    public static function listTagsRequest(): Schema
    {
        if (isset(self::$ListTagsRequest)) {
            return self::$ListTagsRequest;
        }

        return self::$ListTagsRequest = new Schema(
            id: 'com.amazonaws.lambda#ListTagsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListTagsRequest$Resource', type: ShapeType::String_, memberName: 'Resource', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: ListTagsRequest::class
        );
    }

    public static function listTagsResponse(): Schema
    {
        if (isset(self::$ListTagsResponse)) {
            return self::$ListTagsResponse;
        }

        return self::$ListTagsResponse = new Schema(
            id: 'com.amazonaws.lambda#ListTagsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListTagsResponse$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: ListTagsResponse::class
        );
    }

    public static function listVersionsByFunctionRequest(): Schema
    {
        if (isset(self::$ListVersionsByFunctionRequest)) {
            return self::$ListVersionsByFunctionRequest;
        }

        return self::$ListVersionsByFunctionRequest = new Schema(
            id: 'com.amazonaws.lambda#ListVersionsByFunctionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListVersionsByFunctionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ListVersionsByFunctionRequest$Marker', type: ShapeType::String_, memberName: 'Marker', memberIndex: 1, traits: [9 => 'Marker']),
                new Schema(id: 'com.amazonaws.lambda#ListVersionsByFunctionRequest$MaxItems', type: ShapeType::Integer, memberName: 'MaxItems', memberIndex: 2, traits: [9 => 'MaxItems'])
            ],
            targetClass: ListVersionsByFunctionRequest::class
        );
    }

    public static function listVersionsByFunctionResponse(): Schema
    {
        if (isset(self::$ListVersionsByFunctionResponse)) {
            return self::$ListVersionsByFunctionResponse;
        }

        return self::$ListVersionsByFunctionResponse = new Schema(
            id: 'com.amazonaws.lambda#ListVersionsByFunctionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ListVersionsByFunctionResponse$NextMarker', type: ShapeType::String_, memberName: 'NextMarker', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ListVersionsByFunctionResponse$Versions', type: ShapeType::List_, memberName: 'Versions', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::functionConfiguration()->getMembers(), targetClass: FunctionConfiguration::class))
            ],
            targetClass: ListVersionsByFunctionResponse::class
        );
    }

    public static function loggingConfig(): Schema
    {
        if (isset(self::$LoggingConfig)) {
            return self::$LoggingConfig;
        }

        return self::$LoggingConfig = new Schema(
            id: 'com.amazonaws.lambda#LoggingConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#LoggingConfig$LogFormat', type: ShapeType::Enum, memberName: 'LogFormat', memberIndex: 0, targetClass: LogFormat::class),
                new Schema(id: 'com.amazonaws.lambda#LoggingConfig$ApplicationLogLevel', type: ShapeType::Enum, memberName: 'ApplicationLogLevel', memberIndex: 1, targetClass: ApplicationLogLevel::class),
                new Schema(id: 'com.amazonaws.lambda#LoggingConfig$SystemLogLevel', type: ShapeType::Enum, memberName: 'SystemLogLevel', memberIndex: 2, targetClass: SystemLogLevel::class),
                new Schema(id: 'com.amazonaws.lambda#LoggingConfig$LogGroup', type: ShapeType::String_, memberName: 'LogGroup', memberIndex: 3)
            ],
            targetClass: LoggingConfig::class
        );
    }

    public static function modeNotSupportedException(): Schema
    {
        if (isset(self::$ModeNotSupportedException)) {
            return self::$ModeNotSupportedException;
        }

        return self::$ModeNotSupportedException = new Schema(
            id: 'com.amazonaws.lambda#ModeNotSupportedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ModeNotSupportedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ModeNotSupportedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: ModeNotSupportedException::class
        );
    }

    public static function noPublishedVersionException(): Schema
    {
        if (isset(self::$NoPublishedVersionException)) {
            return self::$NoPublishedVersionException;
        }

        return self::$NoPublishedVersionException = new Schema(
            id: 'com.amazonaws.lambda#NoPublishedVersionException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#NoPublishedVersionException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#NoPublishedVersionException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: NoPublishedVersionException::class
        );
    }

    public static function onFailure(): Schema
    {
        if (isset(self::$OnFailure)) {
            return self::$OnFailure;
        }

        return self::$OnFailure = new Schema(
            id: 'com.amazonaws.lambda#OnFailure',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#OnFailure$Destination', type: ShapeType::String_, memberName: 'Destination', memberIndex: 0)
            ],
            targetClass: OnFailure::class
        );
    }

    public static function onSuccess(): Schema
    {
        if (isset(self::$OnSuccess)) {
            return self::$OnSuccess;
        }

        return self::$OnSuccess = new Schema(
            id: 'com.amazonaws.lambda#OnSuccess',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#OnSuccess$Destination', type: ShapeType::String_, memberName: 'Destination', memberIndex: 0)
            ],
            targetClass: OnSuccess::class
        );
    }

    public static function operation(): Schema
    {
        if (isset(self::$Operation)) {
            return self::$Operation;
        }

        return self::$Operation = new Schema(
            id: 'com.amazonaws.lambda#Operation',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#Operation$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#Operation$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, traits: [14 => true], targetClass: OperationType::class),
                new Schema(id: 'com.amazonaws.lambda#Operation$StartTimestamp', type: ShapeType::Timestamp, memberName: 'StartTimestamp', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#Operation$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 3, traits: [14 => true], targetClass: OperationStatus::class),
                new Schema(id: 'com.amazonaws.lambda#Operation$ParentId', type: ShapeType::String_, memberName: 'ParentId', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#Operation$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#Operation$SubType', type: ShapeType::String_, memberName: 'SubType', memberIndex: 6),
                new Schema(id: 'com.amazonaws.lambda#Operation$EndTimestamp', type: ShapeType::Timestamp, memberName: 'EndTimestamp', memberIndex: 7),
                new Schema(id: 'com.amazonaws.lambda#Operation$ExecutionDetails', type: ShapeType::Structure, memberName: 'ExecutionDetails', memberIndex: 8, members: self::executionDetails()->getMembers(), targetClass: ExecutionDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Operation$ContextDetails', type: ShapeType::Structure, memberName: 'ContextDetails', memberIndex: 9, members: self::contextDetails()->getMembers(), targetClass: ContextDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Operation$StepDetails', type: ShapeType::Structure, memberName: 'StepDetails', memberIndex: 10, members: self::stepDetails()->getMembers(), targetClass: StepDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Operation$WaitDetails', type: ShapeType::Structure, memberName: 'WaitDetails', memberIndex: 11, members: self::waitDetails()->getMembers(), targetClass: WaitDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Operation$CallbackDetails', type: ShapeType::Structure, memberName: 'CallbackDetails', memberIndex: 12, members: self::callbackDetails()->getMembers(), targetClass: CallbackDetails::class),
                new Schema(id: 'com.amazonaws.lambda#Operation$ChainedInvokeDetails', type: ShapeType::Structure, memberName: 'ChainedInvokeDetails', memberIndex: 13, members: self::chainedInvokeDetails()->getMembers(), targetClass: ChainedInvokeDetails::class)
            ],
            targetClass: Operation::class
        );
    }

    public static function operationUpdate(): Schema
    {
        if (isset(self::$OperationUpdate)) {
            return self::$OperationUpdate;
        }

        return self::$OperationUpdate = new Schema(
            id: 'com.amazonaws.lambda#OperationUpdate',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, traits: [14 => true], targetClass: OperationType::class),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$Action', type: ShapeType::Enum, memberName: 'Action', memberIndex: 2, traits: [14 => true], targetClass: OperationAction::class),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$ParentId', type: ShapeType::String_, memberName: 'ParentId', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$SubType', type: ShapeType::String_, memberName: 'SubType', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$Payload', type: ShapeType::String_, memberName: 'Payload', memberIndex: 6, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 7, members: self::errorObject()->getMembers(), targetClass: ErrorObject::class),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$ContextOptions', type: ShapeType::Structure, memberName: 'ContextOptions', memberIndex: 8, members: self::contextOptions()->getMembers(), targetClass: ContextOptions::class),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$StepOptions', type: ShapeType::Structure, memberName: 'StepOptions', memberIndex: 9, members: self::stepOptions()->getMembers(), targetClass: StepOptions::class),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$WaitOptions', type: ShapeType::Structure, memberName: 'WaitOptions', memberIndex: 10, members: self::waitOptions()->getMembers(), targetClass: WaitOptions::class),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$CallbackOptions', type: ShapeType::Structure, memberName: 'CallbackOptions', memberIndex: 11, members: self::callbackOptions()->getMembers(), targetClass: CallbackOptions::class),
                new Schema(id: 'com.amazonaws.lambda#OperationUpdate$ChainedInvokeOptions', type: ShapeType::Structure, memberName: 'ChainedInvokeOptions', memberIndex: 12, members: self::chainedInvokeOptions()->getMembers(), targetClass: ChainedInvokeOptions::class)
            ],
            targetClass: OperationUpdate::class
        );
    }

    public static function pauseDetails(): Schema
    {
        if (isset(self::$PauseDetails)) {
            return self::$PauseDetails;
        }

        return self::$PauseDetails = new Schema(
            id: 'com.amazonaws.lambda#PauseDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PauseDetails$PauseRequestTimestamp', type: ShapeType::Timestamp, memberName: 'PauseRequestTimestamp', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PauseDetails$ExecutionTimeoutPaused', type: ShapeType::Boolean, memberName: 'ExecutionTimeoutPaused', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PauseDetails$Reason', type: ShapeType::String_, memberName: 'Reason', memberIndex: 2, traits: [20 => true])
            ],
            targetClass: PauseDetails::class
        );
    }

    public static function pauseDurableExecutionRequest(): Schema
    {
        if (isset(self::$PauseDurableExecutionRequest)) {
            return self::$PauseDurableExecutionRequest;
        }

        return self::$PauseDurableExecutionRequest = new Schema(
            id: 'com.amazonaws.lambda#PauseDurableExecutionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PauseDurableExecutionRequest$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PauseDurableExecutionRequest$ClientToken', type: ShapeType::String_, memberName: 'ClientToken', memberIndex: 1, traits: [19 => true]),
                new Schema(id: 'com.amazonaws.lambda#PauseDurableExecutionRequest$Reason', type: ShapeType::String_, memberName: 'Reason', memberIndex: 2, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#PauseDurableExecutionRequest$ExecutionTimeoutPaused', type: ShapeType::Boolean, memberName: 'ExecutionTimeoutPaused', memberIndex: 3)
            ],
            targetClass: PauseDurableExecutionRequest::class
        );
    }

    public static function pauseDurableExecutionResponse(): Schema
    {
        if (isset(self::$PauseDurableExecutionResponse)) {
            return self::$PauseDurableExecutionResponse;
        }

        return self::$PauseDurableExecutionResponse = new Schema(
            id: 'com.amazonaws.lambda#PauseDurableExecutionResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PauseDurableExecutionResponse::class
        );
    }

    public static function policyLengthExceededException(): Schema
    {
        if (isset(self::$PolicyLengthExceededException)) {
            return self::$PolicyLengthExceededException;
        }

        return self::$PolicyLengthExceededException = new Schema(
            id: 'com.amazonaws.lambda#PolicyLengthExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PolicyLengthExceededException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#PolicyLengthExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: PolicyLengthExceededException::class
        );
    }

    public static function preconditionFailedException(): Schema
    {
        if (isset(self::$PreconditionFailedException)) {
            return self::$PreconditionFailedException;
        }

        return self::$PreconditionFailedException = new Schema(
            id: 'com.amazonaws.lambda#PreconditionFailedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PreconditionFailedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#PreconditionFailedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: PreconditionFailedException::class
        );
    }

    public static function propagateTags(): Schema
    {
        if (isset(self::$PropagateTags)) {
            return self::$PropagateTags;
        }

        return self::$PropagateTags = new Schema(
            id: 'com.amazonaws.lambda#PropagateTags',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PropagateTags$Mode', type: ShapeType::Enum, memberName: 'Mode', memberIndex: 0, targetClass: PropagateTagsMode::class),
                new Schema(id: 'com.amazonaws.lambda#PropagateTags$ExplicitTags', type: ShapeType::Map, memberName: 'ExplicitTags', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: PropagateTags::class
        );
    }

    public static function provisionedConcurrencyConfigListItem(): Schema
    {
        if (isset(self::$ProvisionedConcurrencyConfigListItem)) {
            return self::$ProvisionedConcurrencyConfigListItem;
        }

        return self::$ProvisionedConcurrencyConfigListItem = new Schema(
            id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigListItem',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigListItem$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigListItem$RequestedProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'RequestedProvisionedConcurrentExecutions', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigListItem$AvailableProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'AvailableProvisionedConcurrentExecutions', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigListItem$AllocatedProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'AllocatedProvisionedConcurrentExecutions', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigListItem$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 4, targetClass: ProvisionedConcurrencyStatusEnum::class),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigListItem$StatusReason', type: ShapeType::String_, memberName: 'StatusReason', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigListItem$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 6)
            ],
            targetClass: ProvisionedConcurrencyConfigListItem::class
        );
    }

    public static function provisionedConcurrencyConfigNotFoundException(): Schema
    {
        if (isset(self::$ProvisionedConcurrencyConfigNotFoundException)) {
            return self::$ProvisionedConcurrencyConfigNotFoundException;
        }

        return self::$ProvisionedConcurrencyConfigNotFoundException = new Schema(
            id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigNotFoundException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedConcurrencyConfigNotFoundException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: ProvisionedConcurrencyConfigNotFoundException::class
        );
    }

    public static function provisionedPollerConfig(): Schema
    {
        if (isset(self::$ProvisionedPollerConfig)) {
            return self::$ProvisionedPollerConfig;
        }

        return self::$ProvisionedPollerConfig = new Schema(
            id: 'com.amazonaws.lambda#ProvisionedPollerConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ProvisionedPollerConfig$MinimumPollers', type: ShapeType::Integer, memberName: 'MinimumPollers', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedPollerConfig$MaximumPollers', type: ShapeType::Integer, memberName: 'MaximumPollers', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#ProvisionedPollerConfig$PollerGroupName', type: ShapeType::String_, memberName: 'PollerGroupName', memberIndex: 2)
            ],
            targetClass: ProvisionedPollerConfig::class
        );
    }

    public static function publicPolicyException(): Schema
    {
        if (isset(self::$PublicPolicyException)) {
            return self::$PublicPolicyException;
        }

        return self::$PublicPolicyException = new Schema(
            id: 'com.amazonaws.lambda#PublicPolicyException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PublicPolicyException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#PublicPolicyException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: PublicPolicyException::class
        );
    }

    public static function publishLayerVersionRequest(): Schema
    {
        if (isset(self::$PublishLayerVersionRequest)) {
            return self::$PublishLayerVersionRequest;
        }

        return self::$PublishLayerVersionRequest = new Schema(
            id: 'com.amazonaws.lambda#PublishLayerVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionRequest$Content', type: ShapeType::Structure, memberName: 'Content', memberIndex: 1, members: self::layerVersionContentInput()->getMembers(), traits: [14 => true], targetClass: LayerVersionContentInput::class),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionRequest$CompatibleArchitectures', type: ShapeType::List_, memberName: 'CompatibleArchitectures', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CompatibleArchitectures$member'] ??= new Schema(id: 'com.amazonaws.lambda#CompatibleArchitectures$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Architecture::class)),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionRequest$CompatibleRuntimes', type: ShapeType::List_, memberName: 'CompatibleRuntimes', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CompatibleRuntimes$member'] ??= new Schema(id: 'com.amazonaws.lambda#CompatibleRuntimes$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Runtime::class)),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionRequest$LicenseInfo', type: ShapeType::String_, memberName: 'LicenseInfo', memberIndex: 5)
            ],
            targetClass: PublishLayerVersionRequest::class
        );
    }

    public static function publishLayerVersionResponse(): Schema
    {
        if (isset(self::$PublishLayerVersionResponse)) {
            return self::$PublishLayerVersionResponse;
        }

        return self::$PublishLayerVersionResponse = new Schema(
            id: 'com.amazonaws.lambda#PublishLayerVersionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$Version', type: ShapeType::Long, memberName: 'Version', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$Content', type: ShapeType::Structure, memberName: 'Content', memberIndex: 1, members: self::layerVersionContentOutput()->getMembers(), targetClass: LayerVersionContentOutput::class),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$LayerArn', type: ShapeType::String_, memberName: 'LayerArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$LayerVersionArn', type: ShapeType::String_, memberName: 'LayerVersionArn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$CreatedDate', type: ShapeType::String_, memberName: 'CreatedDate', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$CompatibleArchitectures', type: ShapeType::List_, memberName: 'CompatibleArchitectures', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CompatibleArchitectures$member'] ??= new Schema(id: 'com.amazonaws.lambda#CompatibleArchitectures$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Architecture::class)),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$CompatibleRuntimes', type: ShapeType::List_, memberName: 'CompatibleRuntimes', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.lambda#CompatibleRuntimes$member'] ??= new Schema(id: 'com.amazonaws.lambda#CompatibleRuntimes$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Runtime::class)),
                new Schema(id: 'com.amazonaws.lambda#PublishLayerVersionResponse$LicenseInfo', type: ShapeType::String_, memberName: 'LicenseInfo', memberIndex: 8)
            ],
            targetClass: PublishLayerVersionResponse::class
        );
    }

    public static function publishVersionRequest(): Schema
    {
        if (isset(self::$PublishVersionRequest)) {
            return self::$PublishVersionRequest;
        }

        return self::$PublishVersionRequest = new Schema(
            id: 'com.amazonaws.lambda#PublishVersionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PublishVersionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PublishVersionRequest$CodeSha256', type: ShapeType::String_, memberName: 'CodeSha256', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#PublishVersionRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#PublishVersionRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#PublishVersionRequest$PublishTo', type: ShapeType::Enum, memberName: 'PublishTo', memberIndex: 4, targetClass: FunctionVersionLatestPublished::class)
            ],
            targetClass: PublishVersionRequest::class
        );
    }

    public static function putFunctionCodeSigningConfigRequest(): Schema
    {
        if (isset(self::$PutFunctionCodeSigningConfigRequest)) {
            return self::$PutFunctionCodeSigningConfigRequest;
        }

        return self::$PutFunctionCodeSigningConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#PutFunctionCodeSigningConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutFunctionCodeSigningConfigRequest$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionCodeSigningConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: PutFunctionCodeSigningConfigRequest::class
        );
    }

    public static function putFunctionCodeSigningConfigResponse(): Schema
    {
        if (isset(self::$PutFunctionCodeSigningConfigResponse)) {
            return self::$PutFunctionCodeSigningConfigResponse;
        }

        return self::$PutFunctionCodeSigningConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#PutFunctionCodeSigningConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutFunctionCodeSigningConfigResponse$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionCodeSigningConfigResponse$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutFunctionCodeSigningConfigResponse::class
        );
    }

    public static function putFunctionConcurrencyRequest(): Schema
    {
        if (isset(self::$PutFunctionConcurrencyRequest)) {
            return self::$PutFunctionConcurrencyRequest;
        }

        return self::$PutFunctionConcurrencyRequest = new Schema(
            id: 'com.amazonaws.lambda#PutFunctionConcurrencyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutFunctionConcurrencyRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionConcurrencyRequest$ReservedConcurrentExecutions', type: ShapeType::Integer, memberName: 'ReservedConcurrentExecutions', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutFunctionConcurrencyRequest::class
        );
    }

    public static function putFunctionEventInvokeConfigRequest(): Schema
    {
        if (isset(self::$PutFunctionEventInvokeConfigRequest)) {
            return self::$PutFunctionEventInvokeConfigRequest;
        }

        return self::$PutFunctionEventInvokeConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#PutFunctionEventInvokeConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutFunctionEventInvokeConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionEventInvokeConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionEventInvokeConfigRequest$MaximumRetryAttempts', type: ShapeType::Integer, memberName: 'MaximumRetryAttempts', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionEventInvokeConfigRequest$MaximumEventAgeInSeconds', type: ShapeType::Integer, memberName: 'MaximumEventAgeInSeconds', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionEventInvokeConfigRequest$DestinationConfig', type: ShapeType::Structure, memberName: 'DestinationConfig', memberIndex: 4, members: [new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnSuccess', type: ShapeType::Structure, memberName: 'OnSuccess', memberIndex: 0, targetClass: OnSuccess::class), new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnFailure', type: ShapeType::Structure, memberName: 'OnFailure', memberIndex: 1, targetClass: OnFailure::class)], targetClass: DestinationConfig::class)
            ],
            targetClass: PutFunctionEventInvokeConfigRequest::class
        );
    }

    public static function putFunctionRecursionConfigRequest(): Schema
    {
        if (isset(self::$PutFunctionRecursionConfigRequest)) {
            return self::$PutFunctionRecursionConfigRequest;
        }

        return self::$PutFunctionRecursionConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#PutFunctionRecursionConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutFunctionRecursionConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionRecursionConfigRequest$RecursiveLoop', type: ShapeType::Enum, memberName: 'RecursiveLoop', memberIndex: 1, traits: [14 => true], targetClass: RecursiveLoop::class)
            ],
            targetClass: PutFunctionRecursionConfigRequest::class
        );
    }

    public static function putFunctionRecursionConfigResponse(): Schema
    {
        if (isset(self::$PutFunctionRecursionConfigResponse)) {
            return self::$PutFunctionRecursionConfigResponse;
        }

        return self::$PutFunctionRecursionConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#PutFunctionRecursionConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutFunctionRecursionConfigResponse$RecursiveLoop', type: ShapeType::Enum, memberName: 'RecursiveLoop', memberIndex: 0, targetClass: RecursiveLoop::class)
            ],
            targetClass: PutFunctionRecursionConfigResponse::class
        );
    }

    public static function putFunctionScalingConfigRequest(): Schema
    {
        if (isset(self::$PutFunctionScalingConfigRequest)) {
            return self::$PutFunctionScalingConfigRequest;
        }

        return self::$PutFunctionScalingConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#PutFunctionScalingConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutFunctionScalingConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionScalingConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier', 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutFunctionScalingConfigRequest$FunctionScalingConfig', type: ShapeType::Structure, memberName: 'FunctionScalingConfig', memberIndex: 2, members: self::functionScalingConfig()->getMembers(), targetClass: FunctionScalingConfig::class)
            ],
            targetClass: PutFunctionScalingConfigRequest::class
        );
    }

    public static function putFunctionScalingConfigResponse(): Schema
    {
        if (isset(self::$PutFunctionScalingConfigResponse)) {
            return self::$PutFunctionScalingConfigResponse;
        }

        return self::$PutFunctionScalingConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#PutFunctionScalingConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutFunctionScalingConfigResponse$FunctionState', type: ShapeType::Enum, memberName: 'FunctionState', memberIndex: 0, targetClass: State::class)
            ],
            targetClass: PutFunctionScalingConfigResponse::class
        );
    }

    public static function putProvisionedConcurrencyConfigRequest(): Schema
    {
        if (isset(self::$PutProvisionedConcurrencyConfigRequest)) {
            return self::$PutProvisionedConcurrencyConfigRequest;
        }

        return self::$PutProvisionedConcurrencyConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier', 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigRequest$ProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'ProvisionedConcurrentExecutions', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: PutProvisionedConcurrencyConfigRequest::class
        );
    }

    public static function putProvisionedConcurrencyConfigResponse(): Schema
    {
        if (isset(self::$PutProvisionedConcurrencyConfigResponse)) {
            return self::$PutProvisionedConcurrencyConfigResponse;
        }

        return self::$PutProvisionedConcurrencyConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigResponse$RequestedProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'RequestedProvisionedConcurrentExecutions', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigResponse$AllocatedProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'AllocatedProvisionedConcurrentExecutions', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigResponse$AvailableProvisionedConcurrentExecutions', type: ShapeType::Integer, memberName: 'AvailableProvisionedConcurrentExecutions', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 3, targetClass: ProvisionedConcurrencyStatusEnum::class),
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigResponse$StatusReason', type: ShapeType::String_, memberName: 'StatusReason', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#PutProvisionedConcurrencyConfigResponse$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 5)
            ],
            targetClass: PutProvisionedConcurrencyConfigResponse::class
        );
    }

    public static function putResourcePolicyRequest(): Schema
    {
        if (isset(self::$PutResourcePolicyRequest)) {
            return self::$PutResourcePolicyRequest;
        }

        return self::$PutResourcePolicyRequest = new Schema(
            id: 'com.amazonaws.lambda#PutResourcePolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutResourcePolicyRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutResourcePolicyRequest$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutResourcePolicyRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 2)
            ],
            targetClass: PutResourcePolicyRequest::class
        );
    }

    public static function putResourcePolicyResponse(): Schema
    {
        if (isset(self::$PutResourcePolicyResponse)) {
            return self::$PutResourcePolicyResponse;
        }

        return self::$PutResourcePolicyResponse = new Schema(
            id: 'com.amazonaws.lambda#PutResourcePolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutResourcePolicyResponse$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#PutResourcePolicyResponse$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 1)
            ],
            targetClass: PutResourcePolicyResponse::class
        );
    }

    public static function putRuntimeManagementConfigRequest(): Schema
    {
        if (isset(self::$PutRuntimeManagementConfigRequest)) {
            return self::$PutRuntimeManagementConfigRequest;
        }

        return self::$PutRuntimeManagementConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#PutRuntimeManagementConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutRuntimeManagementConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutRuntimeManagementConfigRequest$UpdateRuntimeOn', type: ShapeType::Enum, memberName: 'UpdateRuntimeOn', memberIndex: 1, traits: [14 => true], targetClass: UpdateRuntimeOn::class),
                new Schema(id: 'com.amazonaws.lambda#PutRuntimeManagementConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 2, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#PutRuntimeManagementConfigRequest$RuntimeVersionArn', type: ShapeType::String_, memberName: 'RuntimeVersionArn', memberIndex: 3)
            ],
            targetClass: PutRuntimeManagementConfigRequest::class
        );
    }

    public static function putRuntimeManagementConfigResponse(): Schema
    {
        if (isset(self::$PutRuntimeManagementConfigResponse)) {
            return self::$PutRuntimeManagementConfigResponse;
        }

        return self::$PutRuntimeManagementConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#PutRuntimeManagementConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#PutRuntimeManagementConfigResponse$UpdateRuntimeOn', type: ShapeType::Enum, memberName: 'UpdateRuntimeOn', memberIndex: 0, traits: [14 => true], targetClass: UpdateRuntimeOn::class),
                new Schema(id: 'com.amazonaws.lambda#PutRuntimeManagementConfigResponse$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#PutRuntimeManagementConfigResponse$RuntimeVersionArn', type: ShapeType::String_, memberName: 'RuntimeVersionArn', memberIndex: 2)
            ],
            targetClass: PutRuntimeManagementConfigResponse::class
        );
    }

    public static function recursiveInvocationException(): Schema
    {
        if (isset(self::$RecursiveInvocationException)) {
            return self::$RecursiveInvocationException;
        }

        return self::$RecursiveInvocationException = new Schema(
            id: 'com.amazonaws.lambda#RecursiveInvocationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RecursiveInvocationException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#RecursiveInvocationException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: RecursiveInvocationException::class
        );
    }

    public static function removeLayerVersionPermissionRequest(): Schema
    {
        if (isset(self::$RemoveLayerVersionPermissionRequest)) {
            return self::$RemoveLayerVersionPermissionRequest;
        }

        return self::$RemoveLayerVersionPermissionRequest = new Schema(
            id: 'com.amazonaws.lambda#RemoveLayerVersionPermissionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RemoveLayerVersionPermissionRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#RemoveLayerVersionPermissionRequest$VersionNumber', type: ShapeType::Long, memberName: 'VersionNumber', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#RemoveLayerVersionPermissionRequest$StatementId', type: ShapeType::String_, memberName: 'StatementId', memberIndex: 2, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#RemoveLayerVersionPermissionRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 3, traits: [9 => 'RevisionId'])
            ],
            targetClass: RemoveLayerVersionPermissionRequest::class
        );
    }

    public static function removePermissionRequest(): Schema
    {
        if (isset(self::$RemovePermissionRequest)) {
            return self::$RemovePermissionRequest;
        }

        return self::$RemovePermissionRequest = new Schema(
            id: 'com.amazonaws.lambda#RemovePermissionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RemovePermissionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#RemovePermissionRequest$StatementId', type: ShapeType::String_, memberName: 'StatementId', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#RemovePermissionRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 2, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#RemovePermissionRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 3, traits: [9 => 'RevisionId'])
            ],
            targetClass: RemovePermissionRequest::class
        );
    }

    public static function requestTooLargeException(): Schema
    {
        if (isset(self::$RequestTooLargeException)) {
            return self::$RequestTooLargeException;
        }

        return self::$RequestTooLargeException = new Schema(
            id: 'com.amazonaws.lambda#RequestTooLargeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RequestTooLargeException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#RequestTooLargeException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: RequestTooLargeException::class
        );
    }

    public static function resolvedS3Object(): Schema
    {
        if (isset(self::$ResolvedS3Object)) {
            return self::$ResolvedS3Object;
        }

        return self::$ResolvedS3Object = new Schema(
            id: 'com.amazonaws.lambda#ResolvedS3Object',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ResolvedS3Object$S3Bucket', type: ShapeType::String_, memberName: 'S3Bucket', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ResolvedS3Object$S3Key', type: ShapeType::String_, memberName: 'S3Key', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#ResolvedS3Object$S3ObjectVersion', type: ShapeType::String_, memberName: 'S3ObjectVersion', memberIndex: 2)
            ],
            targetClass: ResolvedS3Object::class
        );
    }

    public static function resourceConflictException(): Schema
    {
        if (isset(self::$ResourceConflictException)) {
            return self::$ResourceConflictException;
        }

        return self::$ResourceConflictException = new Schema(
            id: 'com.amazonaws.lambda#ResourceConflictException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ResourceConflictException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ResourceConflictException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: ResourceConflictException::class
        );
    }

    public static function resourceInUseException(): Schema
    {
        if (isset(self::$ResourceInUseException)) {
            return self::$ResourceInUseException;
        }

        return self::$ResourceInUseException = new Schema(
            id: 'com.amazonaws.lambda#ResourceInUseException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ResourceInUseException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ResourceInUseException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: ResourceInUseException::class
        );
    }

    public static function resourceNotFoundException(): Schema
    {
        if (isset(self::$ResourceNotFoundException)) {
            return self::$ResourceNotFoundException;
        }

        return self::$ResourceNotFoundException = new Schema(
            id: 'com.amazonaws.lambda#ResourceNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ResourceNotFoundException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ResourceNotFoundException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: ResourceNotFoundException::class
        );
    }

    public static function resourceNotReadyException(): Schema
    {
        if (isset(self::$ResourceNotReadyException)) {
            return self::$ResourceNotReadyException;
        }

        return self::$ResourceNotReadyException = new Schema(
            id: 'com.amazonaws.lambda#ResourceNotReadyException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ResourceNotReadyException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ResourceNotReadyException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: ResourceNotReadyException::class
        );
    }

    public static function resumeDurableExecutionRequest(): Schema
    {
        if (isset(self::$ResumeDurableExecutionRequest)) {
            return self::$ResumeDurableExecutionRequest;
        }

        return self::$ResumeDurableExecutionRequest = new Schema(
            id: 'com.amazonaws.lambda#ResumeDurableExecutionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ResumeDurableExecutionRequest$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#ResumeDurableExecutionRequest$ClientToken', type: ShapeType::String_, memberName: 'ClientToken', memberIndex: 1, traits: [19 => true]),
                new Schema(id: 'com.amazonaws.lambda#ResumeDurableExecutionRequest$Reason', type: ShapeType::String_, memberName: 'Reason', memberIndex: 2, traits: [20 => true])
            ],
            targetClass: ResumeDurableExecutionRequest::class
        );
    }

    public static function resumeDurableExecutionResponse(): Schema
    {
        if (isset(self::$ResumeDurableExecutionResponse)) {
            return self::$ResumeDurableExecutionResponse;
        }

        return self::$ResumeDurableExecutionResponse = new Schema(
            id: 'com.amazonaws.lambda#ResumeDurableExecutionResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: ResumeDurableExecutionResponse::class
        );
    }

    public static function retryDetails(): Schema
    {
        if (isset(self::$RetryDetails)) {
            return self::$RetryDetails;
        }

        return self::$RetryDetails = new Schema(
            id: 'com.amazonaws.lambda#RetryDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RetryDetails$CurrentAttempt', type: ShapeType::Integer, memberName: 'CurrentAttempt', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#RetryDetails$NextAttemptDelaySeconds', type: ShapeType::Integer, memberName: 'NextAttemptDelaySeconds', memberIndex: 1)
            ],
            targetClass: RetryDetails::class
        );
    }

    public static function runtimeAliasDeletedException(): Schema
    {
        if (isset(self::$RuntimeAliasDeletedException)) {
            return self::$RuntimeAliasDeletedException;
        }

        return self::$RuntimeAliasDeletedException = new Schema(
            id: 'com.amazonaws.lambda#RuntimeAliasDeletedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RuntimeAliasDeletedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#RuntimeAliasDeletedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: RuntimeAliasDeletedException::class
        );
    }

    public static function runtimeVersionConfig(): Schema
    {
        if (isset(self::$RuntimeVersionConfig)) {
            return self::$RuntimeVersionConfig;
        }

        return self::$RuntimeVersionConfig = new Schema(
            id: 'com.amazonaws.lambda#RuntimeVersionConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RuntimeVersionConfig$RuntimeVersionArn', type: ShapeType::String_, memberName: 'RuntimeVersionArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#RuntimeVersionConfig$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 1, members: self::runtimeVersionError()->getMembers(), targetClass: RuntimeVersionError::class)
            ],
            targetClass: RuntimeVersionConfig::class
        );
    }

    public static function runtimeVersionDeletedException(): Schema
    {
        if (isset(self::$RuntimeVersionDeletedException)) {
            return self::$RuntimeVersionDeletedException;
        }

        return self::$RuntimeVersionDeletedException = new Schema(
            id: 'com.amazonaws.lambda#RuntimeVersionDeletedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RuntimeVersionDeletedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#RuntimeVersionDeletedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: RuntimeVersionDeletedException::class
        );
    }

    public static function runtimeVersionError(): Schema
    {
        if (isset(self::$RuntimeVersionError)) {
            return self::$RuntimeVersionError;
        }

        return self::$RuntimeVersionError = new Schema(
            id: 'com.amazonaws.lambda#RuntimeVersionError',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#RuntimeVersionError$ErrorCode', type: ShapeType::String_, memberName: 'ErrorCode', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#RuntimeVersionError$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1, traits: [20 => true])
            ],
            targetClass: RuntimeVersionError::class
        );
    }

    public static function s3FilesConfig(): Schema
    {
        if (isset(self::$S3FilesConfig)) {
            return self::$S3FilesConfig;
        }

        return self::$S3FilesConfig = new Schema(
            id: 'com.amazonaws.lambda#S3FilesConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#S3FilesConfig$DirectS3Read', type: ShapeType::Enum, memberName: 'DirectS3Read', memberIndex: 0, targetClass: DirectS3Read::class)
            ],
            targetClass: S3FilesConfig::class
        );
    }

    public static function s3FilesMountConnectivityException(): Schema
    {
        if (isset(self::$S3FilesMountConnectivityException)) {
            return self::$S3FilesMountConnectivityException;
        }

        return self::$S3FilesMountConnectivityException = new Schema(
            id: 'com.amazonaws.lambda#S3FilesMountConnectivityException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#S3FilesMountConnectivityException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#S3FilesMountConnectivityException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: S3FilesMountConnectivityException::class
        );
    }

    public static function s3FilesMountFailureException(): Schema
    {
        if (isset(self::$S3FilesMountFailureException)) {
            return self::$S3FilesMountFailureException;
        }

        return self::$S3FilesMountFailureException = new Schema(
            id: 'com.amazonaws.lambda#S3FilesMountFailureException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#S3FilesMountFailureException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#S3FilesMountFailureException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: S3FilesMountFailureException::class
        );
    }

    public static function s3FilesMountTimeoutException(): Schema
    {
        if (isset(self::$S3FilesMountTimeoutException)) {
            return self::$S3FilesMountTimeoutException;
        }

        return self::$S3FilesMountTimeoutException = new Schema(
            id: 'com.amazonaws.lambda#S3FilesMountTimeoutException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#S3FilesMountTimeoutException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#S3FilesMountTimeoutException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: S3FilesMountTimeoutException::class
        );
    }

    public static function scalingConfig(): Schema
    {
        if (isset(self::$ScalingConfig)) {
            return self::$ScalingConfig;
        }

        return self::$ScalingConfig = new Schema(
            id: 'com.amazonaws.lambda#ScalingConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ScalingConfig$MaximumConcurrency', type: ShapeType::Integer, memberName: 'MaximumConcurrency', memberIndex: 0)
            ],
            targetClass: ScalingConfig::class
        );
    }

    public static function selfManagedEventSource(): Schema
    {
        if (isset(self::$SelfManagedEventSource)) {
            return self::$SelfManagedEventSource;
        }

        return self::$SelfManagedEventSource = new Schema(
            id: 'com.amazonaws.lambda#SelfManagedEventSource',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SelfManagedEventSource$Endpoints', type: ShapeType::Map, memberName: 'Endpoints', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Endpoints$key'] ??= new Schema(id: 'com.amazonaws.lambda#Endpoints$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Endpoints$value'] ??= new Schema(id: 'com.amazonaws.lambda#Endpoints$value', type: ShapeType::List_, memberName: 'value', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#EndpointLists$member'] ??= new Schema(id: 'com.amazonaws.lambda#EndpointLists$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)))
            ],
            targetClass: SelfManagedEventSource::class
        );
    }

    public static function selfManagedKafkaEventSourceConfig(): Schema
    {
        if (isset(self::$SelfManagedKafkaEventSourceConfig)) {
            return self::$SelfManagedKafkaEventSourceConfig;
        }

        return self::$SelfManagedKafkaEventSourceConfig = new Schema(
            id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$ConsumerGroupId', type: ShapeType::String_, memberName: 'ConsumerGroupId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$SchemaRegistryConfig', type: ShapeType::Structure, memberName: 'SchemaRegistryConfig', memberIndex: 1, members: self::kafkaSchemaRegistryConfig()->getMembers(), targetClass: KafkaSchemaRegistryConfig::class),
                new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$ConsumptionMode', type: ShapeType::Enum, memberName: 'ConsumptionMode', memberIndex: 2, targetClass: KafkaEventSourceMappingConsumptionMode::class)
            ],
            targetClass: SelfManagedKafkaEventSourceConfig::class
        );
    }

    public static function sendDurableExecutionCallbackFailureRequest(): Schema
    {
        if (isset(self::$SendDurableExecutionCallbackFailureRequest)) {
            return self::$SendDurableExecutionCallbackFailureRequest;
        }

        return self::$SendDurableExecutionCallbackFailureRequest = new Schema(
            id: 'com.amazonaws.lambda#SendDurableExecutionCallbackFailureRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SendDurableExecutionCallbackFailureRequest$CallbackId', type: ShapeType::String_, memberName: 'CallbackId', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#SendDurableExecutionCallbackFailureRequest$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 1, members: self::errorObject()->getMembers(), traits: [7 => true], targetClass: ErrorObject::class)
            ],
            targetClass: SendDurableExecutionCallbackFailureRequest::class
        );
    }

    public static function sendDurableExecutionCallbackFailureResponse(): Schema
    {
        if (isset(self::$SendDurableExecutionCallbackFailureResponse)) {
            return self::$SendDurableExecutionCallbackFailureResponse;
        }

        return self::$SendDurableExecutionCallbackFailureResponse = new Schema(
            id: 'com.amazonaws.lambda#SendDurableExecutionCallbackFailureResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: SendDurableExecutionCallbackFailureResponse::class
        );
    }

    public static function sendDurableExecutionCallbackHeartbeatRequest(): Schema
    {
        if (isset(self::$SendDurableExecutionCallbackHeartbeatRequest)) {
            return self::$SendDurableExecutionCallbackHeartbeatRequest;
        }

        return self::$SendDurableExecutionCallbackHeartbeatRequest = new Schema(
            id: 'com.amazonaws.lambda#SendDurableExecutionCallbackHeartbeatRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SendDurableExecutionCallbackHeartbeatRequest$CallbackId', type: ShapeType::String_, memberName: 'CallbackId', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: SendDurableExecutionCallbackHeartbeatRequest::class
        );
    }

    public static function sendDurableExecutionCallbackHeartbeatResponse(): Schema
    {
        if (isset(self::$SendDurableExecutionCallbackHeartbeatResponse)) {
            return self::$SendDurableExecutionCallbackHeartbeatResponse;
        }

        return self::$SendDurableExecutionCallbackHeartbeatResponse = new Schema(
            id: 'com.amazonaws.lambda#SendDurableExecutionCallbackHeartbeatResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: SendDurableExecutionCallbackHeartbeatResponse::class
        );
    }

    public static function sendDurableExecutionCallbackSuccessRequest(): Schema
    {
        if (isset(self::$SendDurableExecutionCallbackSuccessRequest)) {
            return self::$SendDurableExecutionCallbackSuccessRequest;
        }

        return self::$SendDurableExecutionCallbackSuccessRequest = new Schema(
            id: 'com.amazonaws.lambda#SendDurableExecutionCallbackSuccessRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SendDurableExecutionCallbackSuccessRequest$CallbackId', type: ShapeType::String_, memberName: 'CallbackId', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#SendDurableExecutionCallbackSuccessRequest$Result', type: ShapeType::Blob, memberName: 'Result', memberIndex: 1, traits: [7 => true, 20 => true])
            ],
            targetClass: SendDurableExecutionCallbackSuccessRequest::class
        );
    }

    public static function sendDurableExecutionCallbackSuccessResponse(): Schema
    {
        if (isset(self::$SendDurableExecutionCallbackSuccessResponse)) {
            return self::$SendDurableExecutionCallbackSuccessResponse;
        }

        return self::$SendDurableExecutionCallbackSuccessResponse = new Schema(
            id: 'com.amazonaws.lambda#SendDurableExecutionCallbackSuccessResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: SendDurableExecutionCallbackSuccessResponse::class
        );
    }

    public static function serializedRequestEntityTooLargeException(): Schema
    {
        if (isset(self::$SerializedRequestEntityTooLargeException)) {
            return self::$SerializedRequestEntityTooLargeException;
        }

        return self::$SerializedRequestEntityTooLargeException = new Schema(
            id: 'com.amazonaws.lambda#SerializedRequestEntityTooLargeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SerializedRequestEntityTooLargeException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#SerializedRequestEntityTooLargeException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: SerializedRequestEntityTooLargeException::class
        );
    }

    public static function serviceException(): Schema
    {
        if (isset(self::$ServiceException)) {
            return self::$ServiceException;
        }

        return self::$ServiceException = new Schema(
            id: 'com.amazonaws.lambda#ServiceException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ServiceException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ServiceException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: ServiceException::class
        );
    }

    public static function serviceQuotaExceededException(): Schema
    {
        if (isset(self::$ServiceQuotaExceededException)) {
            return self::$ServiceQuotaExceededException;
        }

        return self::$ServiceQuotaExceededException = new Schema(
            id: 'com.amazonaws.lambda#ServiceQuotaExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#ServiceQuotaExceededException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#ServiceQuotaExceededException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: ServiceQuotaExceededException::class
        );
    }

    public static function snapStart(): Schema
    {
        if (isset(self::$SnapStart)) {
            return self::$SnapStart;
        }

        return self::$SnapStart = new Schema(
            id: 'com.amazonaws.lambda#SnapStart',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SnapStart$ApplyOn', type: ShapeType::Enum, memberName: 'ApplyOn', memberIndex: 0, targetClass: SnapStartApplyOn::class)
            ],
            targetClass: SnapStart::class
        );
    }

    public static function snapStartException(): Schema
    {
        if (isset(self::$SnapStartException)) {
            return self::$SnapStartException;
        }

        return self::$SnapStartException = new Schema(
            id: 'com.amazonaws.lambda#SnapStartException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SnapStartException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#SnapStartException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: SnapStartException::class
        );
    }

    public static function snapStartNotReadyException(): Schema
    {
        if (isset(self::$SnapStartNotReadyException)) {
            return self::$SnapStartNotReadyException;
        }

        return self::$SnapStartNotReadyException = new Schema(
            id: 'com.amazonaws.lambda#SnapStartNotReadyException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SnapStartNotReadyException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#SnapStartNotReadyException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: SnapStartNotReadyException::class
        );
    }

    public static function snapStartRegenerationFailureException(): Schema
    {
        if (isset(self::$SnapStartRegenerationFailureException)) {
            return self::$SnapStartRegenerationFailureException;
        }

        return self::$SnapStartRegenerationFailureException = new Schema(
            id: 'com.amazonaws.lambda#SnapStartRegenerationFailureException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SnapStartRegenerationFailureException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#SnapStartRegenerationFailureException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: SnapStartRegenerationFailureException::class
        );
    }

    public static function snapStartResponse(): Schema
    {
        if (isset(self::$SnapStartResponse)) {
            return self::$SnapStartResponse;
        }

        return self::$SnapStartResponse = new Schema(
            id: 'com.amazonaws.lambda#SnapStartResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SnapStartResponse$ApplyOn', type: ShapeType::Enum, memberName: 'ApplyOn', memberIndex: 0, targetClass: SnapStartApplyOn::class),
                new Schema(id: 'com.amazonaws.lambda#SnapStartResponse$OptimizationStatus', type: ShapeType::Enum, memberName: 'OptimizationStatus', memberIndex: 1, targetClass: SnapStartOptimizationStatus::class)
            ],
            targetClass: SnapStartResponse::class
        );
    }

    public static function snapStartTimeoutException(): Schema
    {
        if (isset(self::$SnapStartTimeoutException)) {
            return self::$SnapStartTimeoutException;
        }

        return self::$SnapStartTimeoutException = new Schema(
            id: 'com.amazonaws.lambda#SnapStartTimeoutException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SnapStartTimeoutException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#SnapStartTimeoutException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: SnapStartTimeoutException::class
        );
    }

    public static function sourceAccessConfiguration(): Schema
    {
        if (isset(self::$SourceAccessConfiguration)) {
            return self::$SourceAccessConfiguration;
        }

        return self::$SourceAccessConfiguration = new Schema(
            id: 'com.amazonaws.lambda#SourceAccessConfiguration',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SourceAccessConfiguration$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 0, targetClass: SourceAccessType::class),
                new Schema(id: 'com.amazonaws.lambda#SourceAccessConfiguration$URI', type: ShapeType::String_, memberName: 'URI', memberIndex: 1)
            ],
            targetClass: SourceAccessConfiguration::class
        );
    }

    public static function stepDetails(): Schema
    {
        if (isset(self::$StepDetails)) {
            return self::$StepDetails;
        }

        return self::$StepDetails = new Schema(
            id: 'com.amazonaws.lambda#StepDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StepDetails$Attempt', type: ShapeType::Integer, memberName: 'Attempt', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#StepDetails$NextAttemptTimestamp', type: ShapeType::Timestamp, memberName: 'NextAttemptTimestamp', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#StepDetails$Result', type: ShapeType::String_, memberName: 'Result', memberIndex: 2, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#StepDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 3, members: self::errorObject()->getMembers(), targetClass: ErrorObject::class)
            ],
            targetClass: StepDetails::class
        );
    }

    public static function stepFailedDetails(): Schema
    {
        if (isset(self::$StepFailedDetails)) {
            return self::$StepFailedDetails;
        }

        return self::$StepFailedDetails = new Schema(
            id: 'com.amazonaws.lambda#StepFailedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StepFailedDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), traits: [14 => true], targetClass: EventError::class),
                new Schema(id: 'com.amazonaws.lambda#StepFailedDetails$RetryDetails', type: ShapeType::Structure, memberName: 'RetryDetails', memberIndex: 1, members: self::retryDetails()->getMembers(), traits: [14 => true], targetClass: RetryDetails::class)
            ],
            targetClass: StepFailedDetails::class
        );
    }

    public static function stepOptions(): Schema
    {
        if (isset(self::$StepOptions)) {
            return self::$StepOptions;
        }

        return self::$StepOptions = new Schema(
            id: 'com.amazonaws.lambda#StepOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StepOptions$NextAttemptDelaySeconds', type: ShapeType::Integer, memberName: 'NextAttemptDelaySeconds', memberIndex: 0)
            ],
            targetClass: StepOptions::class
        );
    }

    public static function stepStartedDetails(): Schema
    {
        if (isset(self::$StepStartedDetails)) {
            return self::$StepStartedDetails;
        }

        return self::$StepStartedDetails = new Schema(
            id: 'com.amazonaws.lambda#StepStartedDetails',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: StepStartedDetails::class
        );
    }

    public static function stepSucceededDetails(): Schema
    {
        if (isset(self::$StepSucceededDetails)) {
            return self::$StepSucceededDetails;
        }

        return self::$StepSucceededDetails = new Schema(
            id: 'com.amazonaws.lambda#StepSucceededDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StepSucceededDetails$Result', type: ShapeType::Structure, memberName: 'Result', memberIndex: 0, members: self::eventResult()->getMembers(), traits: [14 => true], targetClass: EventResult::class),
                new Schema(id: 'com.amazonaws.lambda#StepSucceededDetails$RetryDetails', type: ShapeType::Structure, memberName: 'RetryDetails', memberIndex: 1, members: self::retryDetails()->getMembers(), traits: [14 => true], targetClass: RetryDetails::class)
            ],
            targetClass: StepSucceededDetails::class
        );
    }

    public static function stopDurableExecutionRequest(): Schema
    {
        if (isset(self::$StopDurableExecutionRequest)) {
            return self::$StopDurableExecutionRequest;
        }

        return self::$StopDurableExecutionRequest = new Schema(
            id: 'com.amazonaws.lambda#StopDurableExecutionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionRequest$DurableExecutionArn', type: ShapeType::String_, memberName: 'DurableExecutionArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionRequest$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 1, members: self::errorObject()->getMembers(), traits: [7 => true], targetClass: ErrorObject::class)
            ],
            targetClass: StopDurableExecutionRequest::class
        );
    }

    public static function stopDurableExecutionResponse(): Schema
    {
        if (isset(self::$StopDurableExecutionResponse)) {
            return self::$StopDurableExecutionResponse;
        }

        return self::$StopDurableExecutionResponse = new Schema(
            id: 'com.amazonaws.lambda#StopDurableExecutionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionResponse$StopTimestamp', type: ShapeType::Timestamp, memberName: 'StopTimestamp', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: StopDurableExecutionResponse::class
        );
    }

    public static function stopDurableExecutionsByFunctionDetails(): Schema
    {
        if (isset(self::$StopDurableExecutionsByFunctionDetails)) {
            return self::$StopDurableExecutionsByFunctionDetails;
        }

        return self::$StopDurableExecutionsByFunctionDetails = new Schema(
            id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails$DryRun', type: ShapeType::Boolean, memberName: 'DryRun', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails$ApproximateExecutionsToStopCount', type: ShapeType::Long, memberName: 'ApproximateExecutionsToStopCount', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails$StoppedExecutionCount', type: ShapeType::Long, memberName: 'StoppedExecutionCount', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails$ExecutionStatuses', type: ShapeType::List_, memberName: 'ExecutionStatuses', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.lambda#StopDurableExecutionsByFunctionStatusFilterList$member'] ??= new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionStatusFilterList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: StopDurableExecutionsByFunctionStatusFilter::class)),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails$StartedBefore', type: ShapeType::Timestamp, memberName: 'StartedBefore', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionDetails$StopReason', type: ShapeType::String_, memberName: 'StopReason', memberIndex: 6)
            ],
            targetClass: StopDurableExecutionsByFunctionDetails::class
        );
    }

    public static function stopDurableExecutionsByFunctionRequest(): Schema
    {
        if (isset(self::$StopDurableExecutionsByFunctionRequest)) {
            return self::$StopDurableExecutionsByFunctionRequest;
        }

        return self::$StopDurableExecutionsByFunctionRequest = new Schema(
            id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionRequest$ExecutionStatuses', type: ShapeType::List_, memberName: 'ExecutionStatuses', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#StopDurableExecutionsByFunctionStatusFilterList$member'] ??= new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionStatusFilterList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: StopDurableExecutionsByFunctionStatusFilter::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 2, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionRequest$StartedBefore', type: ShapeType::Timestamp, memberName: 'StartedBefore', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionRequest$StopReason', type: ShapeType::String_, memberName: 'StopReason', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionRequest$DryRun', type: ShapeType::Boolean, memberName: 'DryRun', memberIndex: 5)
            ],
            targetClass: StopDurableExecutionsByFunctionRequest::class
        );
    }

    public static function stopDurableExecutionsByFunctionResponse(): Schema
    {
        if (isset(self::$StopDurableExecutionsByFunctionResponse)) {
            return self::$StopDurableExecutionsByFunctionResponse;
        }

        return self::$StopDurableExecutionsByFunctionResponse = new Schema(
            id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionResponse$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 1, traits: [14 => true], targetClass: DurableExecutionJobStatus::class),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionResponse$JobType', type: ShapeType::Enum, memberName: 'JobType', memberIndex: 2, traits: [14 => true], targetClass: DurableExecutionJobType::class),
                new Schema(id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionResponse$StartTimestamp', type: ShapeType::Timestamp, memberName: 'StartTimestamp', memberIndex: 3, traits: [14 => true])
            ],
            targetClass: StopDurableExecutionsByFunctionResponse::class
        );
    }

    public static function subnetIPAddressLimitReachedException(): Schema
    {
        if (isset(self::$SubnetIPAddressLimitReachedException)) {
            return self::$SubnetIPAddressLimitReachedException;
        }

        return self::$SubnetIPAddressLimitReachedException = new Schema(
            id: 'com.amazonaws.lambda#SubnetIPAddressLimitReachedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#SubnetIPAddressLimitReachedException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#SubnetIPAddressLimitReachedException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: SubnetIPAddressLimitReachedException::class
        );
    }

    public static function tagResourceRequest(): Schema
    {
        if (isset(self::$TagResourceRequest)) {
            return self::$TagResourceRequest;
        }

        return self::$TagResourceRequest = new Schema(
            id: 'com.amazonaws.lambda#TagResourceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#TagResourceRequest$Resource', type: ShapeType::String_, memberName: 'Resource', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#TagResourceRequest$Tags', type: ShapeType::Map, memberName: 'Tags', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.lambda#Tags$key'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.lambda#Tags$value'] ??= new Schema(id: 'com.amazonaws.lambda#Tags$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1), traits: [14 => true])
            ],
            targetClass: TagResourceRequest::class
        );
    }

    public static function tagsError(): Schema
    {
        if (isset(self::$TagsError)) {
            return self::$TagsError;
        }

        return self::$TagsError = new Schema(
            id: 'com.amazonaws.lambda#TagsError',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#TagsError$ErrorCode', type: ShapeType::String_, memberName: 'ErrorCode', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#TagsError$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: TagsError::class
        );
    }

    public static function targetTrackingScalingPolicy(): Schema
    {
        if (isset(self::$TargetTrackingScalingPolicy)) {
            return self::$TargetTrackingScalingPolicy;
        }

        return self::$TargetTrackingScalingPolicy = new Schema(
            id: 'com.amazonaws.lambda#TargetTrackingScalingPolicy',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#TargetTrackingScalingPolicy$PredefinedMetricType', type: ShapeType::Enum, memberName: 'PredefinedMetricType', memberIndex: 0, traits: [14 => true], targetClass: CapacityProviderPredefinedMetricType::class),
                new Schema(id: 'com.amazonaws.lambda#TargetTrackingScalingPolicy$TargetValue', type: ShapeType::Double, memberName: 'TargetValue', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: TargetTrackingScalingPolicy::class
        );
    }

    public static function tenancyConfig(): Schema
    {
        if (isset(self::$TenancyConfig)) {
            return self::$TenancyConfig;
        }

        return self::$TenancyConfig = new Schema(
            id: 'com.amazonaws.lambda#TenancyConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#TenancyConfig$TenantIsolationMode', type: ShapeType::Enum, memberName: 'TenantIsolationMode', memberIndex: 0, traits: [14 => true], targetClass: TenantIsolationMode::class)
            ],
            targetClass: TenancyConfig::class
        );
    }

    public static function tooManyRequestsException(): Schema
    {
        if (isset(self::$TooManyRequestsException)) {
            return self::$TooManyRequestsException;
        }

        return self::$TooManyRequestsException = new Schema(
            id: 'com.amazonaws.lambda#TooManyRequestsException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#TooManyRequestsException$retryAfterSeconds', type: ShapeType::String_, memberName: 'retryAfterSeconds', memberIndex: 0, traits: [5 => 'Retry-After']),
                new Schema(id: 'com.amazonaws.lambda#TooManyRequestsException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#TooManyRequestsException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#TooManyRequestsException$Reason', type: ShapeType::Enum, memberName: 'Reason', memberIndex: 3, targetClass: ThrottleReason::class)
            ], traits: [23 => 'client'],
            targetClass: TooManyRequestsException::class
        );
    }

    public static function traceHeader(): Schema
    {
        if (isset(self::$TraceHeader)) {
            return self::$TraceHeader;
        }

        return self::$TraceHeader = new Schema(
            id: 'com.amazonaws.lambda#TraceHeader',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#TraceHeader$XAmznTraceId', type: ShapeType::String_, memberName: 'XAmznTraceId', memberIndex: 0)
            ],
            targetClass: TraceHeader::class
        );
    }

    public static function tracingConfig(): Schema
    {
        if (isset(self::$TracingConfig)) {
            return self::$TracingConfig;
        }

        return self::$TracingConfig = new Schema(
            id: 'com.amazonaws.lambda#TracingConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#TracingConfig$Mode', type: ShapeType::Enum, memberName: 'Mode', memberIndex: 0, targetClass: TracingMode::class)
            ],
            targetClass: TracingConfig::class
        );
    }

    public static function tracingConfigResponse(): Schema
    {
        if (isset(self::$TracingConfigResponse)) {
            return self::$TracingConfigResponse;
        }

        return self::$TracingConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#TracingConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#TracingConfigResponse$Mode', type: ShapeType::Enum, memberName: 'Mode', memberIndex: 0, targetClass: TracingMode::class)
            ],
            targetClass: TracingConfigResponse::class
        );
    }

    public static function unsupportedMediaTypeException(): Schema
    {
        if (isset(self::$UnsupportedMediaTypeException)) {
            return self::$UnsupportedMediaTypeException;
        }

        return self::$UnsupportedMediaTypeException = new Schema(
            id: 'com.amazonaws.lambda#UnsupportedMediaTypeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UnsupportedMediaTypeException$Type', type: ShapeType::String_, memberName: 'Type', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#UnsupportedMediaTypeException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: UnsupportedMediaTypeException::class
        );
    }

    public static function untagResourceRequest(): Schema
    {
        if (isset(self::$UntagResourceRequest)) {
            return self::$UntagResourceRequest;
        }

        return self::$UntagResourceRequest = new Schema(
            id: 'com.amazonaws.lambda#UntagResourceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UntagResourceRequest$Resource', type: ShapeType::String_, memberName: 'Resource', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UntagResourceRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#TagKeyList$member'] ??= new Schema(id: 'com.amazonaws.lambda#TagKeyList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [0 => 'Key']), traits: [9 => 'tagKeys', 14 => true])
            ],
            targetClass: UntagResourceRequest::class
        );
    }

    public static function updateAliasRequest(): Schema
    {
        if (isset(self::$UpdateAliasRequest)) {
            return self::$UpdateAliasRequest;
        }

        return self::$UpdateAliasRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateAliasRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateAliasRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateAliasRequest$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateAliasRequest$FunctionVersion', type: ShapeType::String_, memberName: 'FunctionVersion', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#UpdateAliasRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#UpdateAliasRequest$RoutingConfig', type: ShapeType::Structure, memberName: 'RoutingConfig', memberIndex: 4, members: self::aliasRoutingConfiguration()->getMembers(), targetClass: AliasRoutingConfiguration::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateAliasRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 5)
            ],
            targetClass: UpdateAliasRequest::class
        );
    }

    public static function updateCapacityProviderRequest(): Schema
    {
        if (isset(self::$UpdateCapacityProviderRequest)) {
            return self::$UpdateCapacityProviderRequest;
        }

        return self::$UpdateCapacityProviderRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateCapacityProviderRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateCapacityProviderRequest$CapacityProviderName', type: ShapeType::String_, memberName: 'CapacityProviderName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateCapacityProviderRequest$CapacityProviderScalingConfig', type: ShapeType::Structure, memberName: 'CapacityProviderScalingConfig', memberIndex: 1, members: self::capacityProviderScalingConfig()->getMembers(), targetClass: CapacityProviderScalingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateCapacityProviderRequest$PropagateTags', type: ShapeType::Structure, memberName: 'PropagateTags', memberIndex: 2, members: self::propagateTags()->getMembers(), targetClass: PropagateTags::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateCapacityProviderRequest$TelemetryConfig', type: ShapeType::Structure, memberName: 'TelemetryConfig', memberIndex: 3, members: [new Schema(id: 'com.amazonaws.lambda#CapacityProviderTelemetryConfig$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 0, targetClass: CapacityProviderLoggingConfig::class)], targetClass: CapacityProviderTelemetryConfig::class)
            ],
            targetClass: UpdateCapacityProviderRequest::class
        );
    }

    public static function updateCapacityProviderResponse(): Schema
    {
        if (isset(self::$UpdateCapacityProviderResponse)) {
            return self::$UpdateCapacityProviderResponse;
        }

        return self::$UpdateCapacityProviderResponse = new Schema(
            id: 'com.amazonaws.lambda#UpdateCapacityProviderResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateCapacityProviderResponse$CapacityProvider', type: ShapeType::Structure, memberName: 'CapacityProvider', memberIndex: 0, members: self::capacityProvider()->getMembers(), traits: [14 => true], targetClass: CapacityProvider::class)
            ],
            targetClass: UpdateCapacityProviderResponse::class
        );
    }

    public static function updateCodeSigningConfigRequest(): Schema
    {
        if (isset(self::$UpdateCodeSigningConfigRequest)) {
            return self::$UpdateCodeSigningConfigRequest;
        }

        return self::$UpdateCodeSigningConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateCodeSigningConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateCodeSigningConfigRequest$CodeSigningConfigArn', type: ShapeType::String_, memberName: 'CodeSigningConfigArn', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateCodeSigningConfigRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#UpdateCodeSigningConfigRequest$AllowedPublishers', type: ShapeType::Structure, memberName: 'AllowedPublishers', memberIndex: 2, members: self::allowedPublishers()->getMembers(), targetClass: AllowedPublishers::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateCodeSigningConfigRequest$CodeSigningPolicies', type: ShapeType::Structure, memberName: 'CodeSigningPolicies', memberIndex: 3, members: self::codeSigningPolicies()->getMembers(), targetClass: CodeSigningPolicies::class)
            ],
            targetClass: UpdateCodeSigningConfigRequest::class
        );
    }

    public static function updateCodeSigningConfigResponse(): Schema
    {
        if (isset(self::$UpdateCodeSigningConfigResponse)) {
            return self::$UpdateCodeSigningConfigResponse;
        }

        return self::$UpdateCodeSigningConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#UpdateCodeSigningConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateCodeSigningConfigResponse$CodeSigningConfig', type: ShapeType::Structure, memberName: 'CodeSigningConfig', memberIndex: 0, members: self::codeSigningConfig()->getMembers(), traits: [14 => true], targetClass: CodeSigningConfig::class)
            ],
            targetClass: UpdateCodeSigningConfigResponse::class
        );
    }

    public static function updateEventSourceMappingRequest(): Schema
    {
        if (isset(self::$UpdateEventSourceMappingRequest)) {
            return self::$UpdateEventSourceMappingRequest;
        }

        return self::$UpdateEventSourceMappingRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$UUID', type: ShapeType::String_, memberName: 'UUID', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$Enabled', type: ShapeType::Boolean, memberName: 'Enabled', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$BatchSize', type: ShapeType::Integer, memberName: 'BatchSize', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$FilterCriteria', type: ShapeType::Structure, memberName: 'FilterCriteria', memberIndex: 4, members: [new Schema(id: 'com.amazonaws.lambda#FilterCriteria$Filters', type: ShapeType::List_, memberName: 'Filters', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FilterList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FilterList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::filter()->getMembers(), targetClass: Filter::class))], targetClass: FilterCriteria::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$KMSKeyArn', type: ShapeType::String_, memberName: 'KMSKeyArn', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$MetricsConfig', type: ShapeType::Structure, memberName: 'MetricsConfig', memberIndex: 6, members: self::eventSourceMappingMetricsConfig()->getMembers(), targetClass: EventSourceMappingMetricsConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 7, members: self::eventSourceMappingLoggingConfig()->getMembers(), targetClass: EventSourceMappingLoggingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$ScalingConfig', type: ShapeType::Structure, memberName: 'ScalingConfig', memberIndex: 8, members: self::scalingConfig()->getMembers(), targetClass: ScalingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$MaximumBatchingWindowInSeconds', type: ShapeType::Integer, memberName: 'MaximumBatchingWindowInSeconds', memberIndex: 9),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$ParallelizationFactor', type: ShapeType::Integer, memberName: 'ParallelizationFactor', memberIndex: 10),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$DestinationConfig', type: ShapeType::Structure, memberName: 'DestinationConfig', memberIndex: 11, members: [new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnSuccess', type: ShapeType::Structure, memberName: 'OnSuccess', memberIndex: 0, targetClass: OnSuccess::class), new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnFailure', type: ShapeType::Structure, memberName: 'OnFailure', memberIndex: 1, targetClass: OnFailure::class)], targetClass: DestinationConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$MaximumRecordAgeInSeconds', type: ShapeType::Integer, memberName: 'MaximumRecordAgeInSeconds', memberIndex: 12),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$BisectBatchOnFunctionError', type: ShapeType::Boolean, memberName: 'BisectBatchOnFunctionError', memberIndex: 13),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$MaximumRetryAttempts', type: ShapeType::Integer, memberName: 'MaximumRetryAttempts', memberIndex: 14),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$TumblingWindowInSeconds', type: ShapeType::Integer, memberName: 'TumblingWindowInSeconds', memberIndex: 15),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$SourceAccessConfigurations', type: ShapeType::List_, memberName: 'SourceAccessConfigurations', memberIndex: 16, listMember: SchemasMembers::$shared['com.amazonaws.lambda#SourceAccessConfigurations$member'] ??= new Schema(id: 'com.amazonaws.lambda#SourceAccessConfigurations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sourceAccessConfiguration()->getMembers(), targetClass: SourceAccessConfiguration::class)),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$FunctionResponseTypes', type: ShapeType::List_, memberName: 'FunctionResponseTypes', memberIndex: 17, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FunctionResponseTypeList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FunctionResponseTypeList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: FunctionResponseType::class)),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$AmazonManagedKafkaEventSourceConfig', type: ShapeType::Structure, memberName: 'AmazonManagedKafkaEventSourceConfig', memberIndex: 18, members: [new Schema(id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig$ConsumerGroupId', type: ShapeType::String_, memberName: 'ConsumerGroupId', memberIndex: 0), new Schema(id: 'com.amazonaws.lambda#AmazonManagedKafkaEventSourceConfig$SchemaRegistryConfig', type: ShapeType::Structure, memberName: 'SchemaRegistryConfig', memberIndex: 1, targetClass: KafkaSchemaRegistryConfig::class)], targetClass: AmazonManagedKafkaEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$SelfManagedKafkaEventSourceConfig', type: ShapeType::Structure, memberName: 'SelfManagedKafkaEventSourceConfig', memberIndex: 19, members: [new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$ConsumerGroupId', type: ShapeType::String_, memberName: 'ConsumerGroupId', memberIndex: 0), new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$SchemaRegistryConfig', type: ShapeType::Structure, memberName: 'SchemaRegistryConfig', memberIndex: 1, targetClass: KafkaSchemaRegistryConfig::class), new Schema(id: 'com.amazonaws.lambda#SelfManagedKafkaEventSourceConfig$ConsumptionMode', type: ShapeType::Enum, memberName: 'ConsumptionMode', memberIndex: 2, targetClass: KafkaEventSourceMappingConsumptionMode::class)], targetClass: SelfManagedKafkaEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$DocumentDBEventSourceConfig', type: ShapeType::Structure, memberName: 'DocumentDBEventSourceConfig', memberIndex: 20, members: self::documentDBEventSourceConfig()->getMembers(), targetClass: DocumentDBEventSourceConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateEventSourceMappingRequest$ProvisionedPollerConfig', type: ShapeType::Structure, memberName: 'ProvisionedPollerConfig', memberIndex: 21, members: self::provisionedPollerConfig()->getMembers(), targetClass: ProvisionedPollerConfig::class)
            ],
            targetClass: UpdateEventSourceMappingRequest::class
        );
    }

    public static function updateFunctionCodeRequest(): Schema
    {
        if (isset(self::$UpdateFunctionCodeRequest)) {
            return self::$UpdateFunctionCodeRequest;
        }

        return self::$UpdateFunctionCodeRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$ZipFile', type: ShapeType::Blob, memberName: 'ZipFile', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$S3Bucket', type: ShapeType::String_, memberName: 'S3Bucket', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$S3Key', type: ShapeType::String_, memberName: 'S3Key', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$S3ObjectVersion', type: ShapeType::String_, memberName: 'S3ObjectVersion', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$S3ObjectStorageMode', type: ShapeType::Enum, memberName: 'S3ObjectStorageMode', memberIndex: 5, targetClass: S3ObjectStorageMode::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$ImageUri', type: ShapeType::String_, memberName: 'ImageUri', memberIndex: 6),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$Architectures', type: ShapeType::List_, memberName: 'Architectures', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.lambda#ArchitecturesList$member'] ??= new Schema(id: 'com.amazonaws.lambda#ArchitecturesList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: Architecture::class)),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$Publish', type: ShapeType::Boolean, memberName: 'Publish', memberIndex: 8),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$PublishTo', type: ShapeType::Enum, memberName: 'PublishTo', memberIndex: 9, targetClass: FunctionVersionLatestPublished::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$DryRun', type: ShapeType::Boolean, memberName: 'DryRun', memberIndex: 10),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 11),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionCodeRequest$SourceKMSKeyArn', type: ShapeType::String_, memberName: 'SourceKMSKeyArn', memberIndex: 12)
            ],
            targetClass: UpdateFunctionCodeRequest::class
        );
    }

    public static function updateFunctionConfigurationRequest(): Schema
    {
        if (isset(self::$UpdateFunctionConfigurationRequest)) {
            return self::$UpdateFunctionConfigurationRequest;
        }

        return self::$UpdateFunctionConfigurationRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$Role', type: ShapeType::String_, memberName: 'Role', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$Handler', type: ShapeType::String_, memberName: 'Handler', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$Timeout', type: ShapeType::Integer, memberName: 'Timeout', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$MemorySize', type: ShapeType::Integer, memberName: 'MemorySize', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$VpcConfig', type: ShapeType::Structure, memberName: 'VpcConfig', memberIndex: 6, members: self::vpcConfig()->getMembers(), targetClass: VpcConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$Environment', type: ShapeType::Structure, memberName: 'Environment', memberIndex: 7, members: self::environment()->getMembers(), targetClass: Environment::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$Runtime', type: ShapeType::Enum, memberName: 'Runtime', memberIndex: 8, targetClass: Runtime::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$DeadLetterConfig', type: ShapeType::Structure, memberName: 'DeadLetterConfig', memberIndex: 9, members: self::deadLetterConfig()->getMembers(), targetClass: DeadLetterConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$KMSKeyArn', type: ShapeType::String_, memberName: 'KMSKeyArn', memberIndex: 10),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$TracingConfig', type: ShapeType::Structure, memberName: 'TracingConfig', memberIndex: 11, members: self::tracingConfig()->getMembers(), targetClass: TracingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$RevisionId', type: ShapeType::String_, memberName: 'RevisionId', memberIndex: 12),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$Layers', type: ShapeType::List_, memberName: 'Layers', memberIndex: 13, listMember: SchemasMembers::$shared['com.amazonaws.lambda#LayerList$member'] ??= new Schema(id: 'com.amazonaws.lambda#LayerList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$FileSystemConfigs', type: ShapeType::List_, memberName: 'FileSystemConfigs', memberIndex: 14, listMember: SchemasMembers::$shared['com.amazonaws.lambda#FileSystemConfigList$member'] ??= new Schema(id: 'com.amazonaws.lambda#FileSystemConfigList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::fileSystemConfig()->getMembers(), targetClass: FileSystemConfig::class)),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$ImageConfig', type: ShapeType::Structure, memberName: 'ImageConfig', memberIndex: 15, members: self::imageConfig()->getMembers(), targetClass: ImageConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$EphemeralStorage', type: ShapeType::Structure, memberName: 'EphemeralStorage', memberIndex: 16, members: self::ephemeralStorage()->getMembers(), targetClass: EphemeralStorage::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$SnapStart', type: ShapeType::Structure, memberName: 'SnapStart', memberIndex: 17, members: self::snapStart()->getMembers(), targetClass: SnapStart::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$LoggingConfig', type: ShapeType::Structure, memberName: 'LoggingConfig', memberIndex: 18, members: self::loggingConfig()->getMembers(), targetClass: LoggingConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$CapacityProviderConfig', type: ShapeType::Structure, memberName: 'CapacityProviderConfig', memberIndex: 19, members: [new Schema(id: 'com.amazonaws.lambda#CapacityProviderConfig$LambdaManagedInstancesCapacityProviderConfig', type: ShapeType::Structure, memberName: 'LambdaManagedInstancesCapacityProviderConfig', memberIndex: 0, traits: [14 => true], targetClass: LambdaManagedInstancesCapacityProviderConfig::class)], targetClass: CapacityProviderConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$DurableConfig', type: ShapeType::Structure, memberName: 'DurableConfig', memberIndex: 20, members: self::durableConfig()->getMembers(), targetClass: DurableConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$RuntimeConfig', type: ShapeType::Structure, memberName: 'RuntimeConfig', memberIndex: 21, members: self::functionRuntimeConfig()->getMembers(), targetClass: FunctionRuntimeConfig::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionConfigurationRequest$AcceleratorConfig', type: ShapeType::Structure, memberName: 'AcceleratorConfig', memberIndex: 22, members: self::acceleratorConfig()->getMembers(), targetClass: AcceleratorConfig::class)
            ],
            targetClass: UpdateFunctionConfigurationRequest::class
        );
    }

    public static function updateFunctionEventInvokeConfigRequest(): Schema
    {
        if (isset(self::$UpdateFunctionEventInvokeConfigRequest)) {
            return self::$UpdateFunctionEventInvokeConfigRequest;
        }

        return self::$UpdateFunctionEventInvokeConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateFunctionEventInvokeConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionEventInvokeConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionEventInvokeConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionEventInvokeConfigRequest$MaximumRetryAttempts', type: ShapeType::Integer, memberName: 'MaximumRetryAttempts', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionEventInvokeConfigRequest$MaximumEventAgeInSeconds', type: ShapeType::Integer, memberName: 'MaximumEventAgeInSeconds', memberIndex: 3),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionEventInvokeConfigRequest$DestinationConfig', type: ShapeType::Structure, memberName: 'DestinationConfig', memberIndex: 4, members: [new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnSuccess', type: ShapeType::Structure, memberName: 'OnSuccess', memberIndex: 0, targetClass: OnSuccess::class), new Schema(id: 'com.amazonaws.lambda#DestinationConfig$OnFailure', type: ShapeType::Structure, memberName: 'OnFailure', memberIndex: 1, targetClass: OnFailure::class)], targetClass: DestinationConfig::class)
            ],
            targetClass: UpdateFunctionEventInvokeConfigRequest::class
        );
    }

    public static function updateFunctionUrlConfigRequest(): Schema
    {
        if (isset(self::$UpdateFunctionUrlConfigRequest)) {
            return self::$UpdateFunctionUrlConfigRequest;
        }

        return self::$UpdateFunctionUrlConfigRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigRequest$FunctionName', type: ShapeType::String_, memberName: 'FunctionName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigRequest$Qualifier', type: ShapeType::String_, memberName: 'Qualifier', memberIndex: 1, traits: [9 => 'Qualifier']),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigRequest$AuthType', type: ShapeType::Enum, memberName: 'AuthType', memberIndex: 2, targetClass: FunctionUrlAuthType::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigRequest$Cors', type: ShapeType::Structure, memberName: 'Cors', memberIndex: 3, members: self::cors()->getMembers(), targetClass: Cors::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigRequest$InvokeMode', type: ShapeType::Enum, memberName: 'InvokeMode', memberIndex: 4, targetClass: InvokeMode::class)
            ],
            targetClass: UpdateFunctionUrlConfigRequest::class
        );
    }

    public static function updateFunctionUrlConfigResponse(): Schema
    {
        if (isset(self::$UpdateFunctionUrlConfigResponse)) {
            return self::$UpdateFunctionUrlConfigResponse;
        }

        return self::$UpdateFunctionUrlConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse$FunctionUrl', type: ShapeType::String_, memberName: 'FunctionUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse$FunctionArn', type: ShapeType::String_, memberName: 'FunctionArn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse$AuthType', type: ShapeType::Enum, memberName: 'AuthType', memberIndex: 2, traits: [14 => true], targetClass: FunctionUrlAuthType::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse$CreationTime', type: ShapeType::String_, memberName: 'CreationTime', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse$LastModifiedTime', type: ShapeType::String_, memberName: 'LastModifiedTime', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse$Cors', type: ShapeType::Structure, memberName: 'Cors', memberIndex: 5, members: self::cors()->getMembers(), targetClass: Cors::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateFunctionUrlConfigResponse$InvokeMode', type: ShapeType::Enum, memberName: 'InvokeMode', memberIndex: 6, targetClass: InvokeMode::class)
            ],
            targetClass: UpdateFunctionUrlConfigResponse::class
        );
    }

    public static function updateLayerRequest(): Schema
    {
        if (isset(self::$UpdateLayerRequest)) {
            return self::$UpdateLayerRequest;
        }

        return self::$UpdateLayerRequest = new Schema(
            id: 'com.amazonaws.lambda#UpdateLayerRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerRequest$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 1)
            ],
            targetClass: UpdateLayerRequest::class
        );
    }

    public static function updateLayerResponse(): Schema
    {
        if (isset(self::$UpdateLayerResponse)) {
            return self::$UpdateLayerResponse;
        }

        return self::$UpdateLayerResponse = new Schema(
            id: 'com.amazonaws.lambda#UpdateLayerResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$LayerName', type: ShapeType::String_, memberName: 'LayerName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$LayerArn', type: ShapeType::String_, memberName: 'LayerArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$State', type: ShapeType::Enum, memberName: 'State', memberIndex: 3, targetClass: LayerState::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$LastModified', type: ShapeType::String_, memberName: 'LastModified', memberIndex: 4),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$StateReason', type: ShapeType::String_, memberName: 'StateReason', memberIndex: 5),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$StateReasonCode', type: ShapeType::Enum, memberName: 'StateReasonCode', memberIndex: 6, targetClass: LayerStateReasonCode::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$LastUpdateStatus', type: ShapeType::Enum, memberName: 'LastUpdateStatus', memberIndex: 7, targetClass: LastUpdateStatus::class),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$LastUpdateStatusReason', type: ShapeType::String_, memberName: 'LastUpdateStatusReason', memberIndex: 8),
                new Schema(id: 'com.amazonaws.lambda#UpdateLayerResponse$LastUpdateStatusReasonCode', type: ShapeType::Enum, memberName: 'LastUpdateStatusReasonCode', memberIndex: 9, targetClass: LayerLastUpdateStatusReasonCode::class)
            ],
            targetClass: UpdateLayerResponse::class
        );
    }

    public static function vpcConfig(): Schema
    {
        if (isset(self::$VpcConfig)) {
            return self::$VpcConfig;
        }

        return self::$VpcConfig = new Schema(
            id: 'com.amazonaws.lambda#VpcConfig',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#VpcConfig$SubnetIds', type: ShapeType::List_, memberName: 'SubnetIds', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#SubnetIds$member'] ??= new Schema(id: 'com.amazonaws.lambda#SubnetIds$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#VpcConfig$SecurityGroupIds', type: ShapeType::List_, memberName: 'SecurityGroupIds', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#SecurityGroupIds$member'] ??= new Schema(id: 'com.amazonaws.lambda#SecurityGroupIds$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#VpcConfig$Ipv6AllowedForDualStack', type: ShapeType::Boolean, memberName: 'Ipv6AllowedForDualStack', memberIndex: 2)
            ],
            targetClass: VpcConfig::class
        );
    }

    public static function vpcConfigResponse(): Schema
    {
        if (isset(self::$VpcConfigResponse)) {
            return self::$VpcConfigResponse;
        }

        return self::$VpcConfigResponse = new Schema(
            id: 'com.amazonaws.lambda#VpcConfigResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#VpcConfigResponse$SubnetIds', type: ShapeType::List_, memberName: 'SubnetIds', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.lambda#SubnetIds$member'] ??= new Schema(id: 'com.amazonaws.lambda#SubnetIds$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#VpcConfigResponse$SecurityGroupIds', type: ShapeType::List_, memberName: 'SecurityGroupIds', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.lambda#SecurityGroupIds$member'] ??= new Schema(id: 'com.amazonaws.lambda#SecurityGroupIds$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.lambda#VpcConfigResponse$VpcId', type: ShapeType::String_, memberName: 'VpcId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.lambda#VpcConfigResponse$Ipv6AllowedForDualStack', type: ShapeType::Boolean, memberName: 'Ipv6AllowedForDualStack', memberIndex: 3)
            ],
            targetClass: VpcConfigResponse::class
        );
    }

    public static function waitCancelledDetails(): Schema
    {
        if (isset(self::$WaitCancelledDetails)) {
            return self::$WaitCancelledDetails;
        }

        return self::$WaitCancelledDetails = new Schema(
            id: 'com.amazonaws.lambda#WaitCancelledDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#WaitCancelledDetails$Error', type: ShapeType::Structure, memberName: 'Error', memberIndex: 0, members: self::eventError()->getMembers(), targetClass: EventError::class)
            ],
            targetClass: WaitCancelledDetails::class
        );
    }

    public static function waitDetails(): Schema
    {
        if (isset(self::$WaitDetails)) {
            return self::$WaitDetails;
        }

        return self::$WaitDetails = new Schema(
            id: 'com.amazonaws.lambda#WaitDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#WaitDetails$ScheduledEndTimestamp', type: ShapeType::Timestamp, memberName: 'ScheduledEndTimestamp', memberIndex: 0)
            ],
            targetClass: WaitDetails::class
        );
    }

    public static function waitOptions(): Schema
    {
        if (isset(self::$WaitOptions)) {
            return self::$WaitOptions;
        }

        return self::$WaitOptions = new Schema(
            id: 'com.amazonaws.lambda#WaitOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#WaitOptions$WaitSeconds', type: ShapeType::Integer, memberName: 'WaitSeconds', memberIndex: 0)
            ],
            targetClass: WaitOptions::class
        );
    }

    public static function waitStartedDetails(): Schema
    {
        if (isset(self::$WaitStartedDetails)) {
            return self::$WaitStartedDetails;
        }

        return self::$WaitStartedDetails = new Schema(
            id: 'com.amazonaws.lambda#WaitStartedDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#WaitStartedDetails$Duration', type: ShapeType::Integer, memberName: 'Duration', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.lambda#WaitStartedDetails$ScheduledEndTimestamp', type: ShapeType::Timestamp, memberName: 'ScheduledEndTimestamp', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: WaitStartedDetails::class
        );
    }

    public static function waitSucceededDetails(): Schema
    {
        if (isset(self::$WaitSucceededDetails)) {
            return self::$WaitSucceededDetails;
        }

        return self::$WaitSucceededDetails = new Schema(
            id: 'com.amazonaws.lambda#WaitSucceededDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.lambda#WaitSucceededDetails$Duration', type: ShapeType::Integer, memberName: 'Duration', memberIndex: 0)
            ],
            targetClass: WaitSucceededDetails::class
        );
    }

    public static function invokeWithResponseStreamResponseEvent(): Schema
    {
        if (isset(self::$InvokeWithResponseStreamResponseEvent)) {
            return self::$InvokeWithResponseStreamResponseEvent;
        }

        return self::$InvokeWithResponseStreamResponseEvent = new Schema(
            id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponseEvent',
            type: ShapeType::Union,
            members: [
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponseEvent$PayloadChunk', type: ShapeType::Structure, memberName: 'PayloadChunk', memberIndex: 0, members: self::invokeResponseStreamUpdate()->getMembers(), targetClass: InvokeResponseStreamUpdate::class),
                new Schema(id: 'com.amazonaws.lambda#InvokeWithResponseStreamResponseEvent$InvokeComplete', type: ShapeType::Structure, memberName: 'InvokeComplete', memberIndex: 1, members: self::invokeWithResponseStreamCompleteEvent()->getMembers(), targetClass: InvokeWithResponseStreamCompleteEvent::class)
            ],
            targetClass: InvokeWithResponseStreamResponseEvent::class
        );
    }

    public static function acceleratorMemoryGB(): Schema
    {
        if (isset(self::$AcceleratorMemoryGB)) {
            return self::$AcceleratorMemoryGB;
        }

        return self::$AcceleratorMemoryGB = new Schema(
            id: 'com.amazonaws.lambda#AcceleratorMemoryGB',
            type: ShapeType::IntEnum,
            targetClass: AcceleratorMemoryGB::class
        );
    }

    public static function applicationLogLevel(): Schema
    {
        if (isset(self::$ApplicationLogLevel)) {
            return self::$ApplicationLogLevel;
        }

        return self::$ApplicationLogLevel = new Schema(
            id: 'com.amazonaws.lambda#ApplicationLogLevel',
            type: ShapeType::Enum,
            targetClass: ApplicationLogLevel::class
        );
    }

    public static function architecture(): Schema
    {
        if (isset(self::$Architecture)) {
            return self::$Architecture;
        }

        return self::$Architecture = new Schema(
            id: 'com.amazonaws.lambda#Architecture',
            type: ShapeType::Enum,
            targetClass: Architecture::class
        );
    }

    public static function capacityProviderPredefinedMetricType(): Schema
    {
        if (isset(self::$CapacityProviderPredefinedMetricType)) {
            return self::$CapacityProviderPredefinedMetricType;
        }

        return self::$CapacityProviderPredefinedMetricType = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderPredefinedMetricType',
            type: ShapeType::Enum,
            targetClass: CapacityProviderPredefinedMetricType::class
        );
    }

    public static function capacityProviderScalingMode(): Schema
    {
        if (isset(self::$CapacityProviderScalingMode)) {
            return self::$CapacityProviderScalingMode;
        }

        return self::$CapacityProviderScalingMode = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderScalingMode',
            type: ShapeType::Enum,
            targetClass: CapacityProviderScalingMode::class
        );
    }

    public static function capacityProviderState(): Schema
    {
        if (isset(self::$CapacityProviderState)) {
            return self::$CapacityProviderState;
        }

        return self::$CapacityProviderState = new Schema(
            id: 'com.amazonaws.lambda#CapacityProviderState',
            type: ShapeType::Enum,
            targetClass: CapacityProviderState::class
        );
    }

    public static function codeSigningPolicy(): Schema
    {
        if (isset(self::$CodeSigningPolicy)) {
            return self::$CodeSigningPolicy;
        }

        return self::$CodeSigningPolicy = new Schema(
            id: 'com.amazonaws.lambda#CodeSigningPolicy',
            type: ShapeType::Enum,
            targetClass: CodeSigningPolicy::class
        );
    }

    public static function directS3Read(): Schema
    {
        if (isset(self::$DirectS3Read)) {
            return self::$DirectS3Read;
        }

        return self::$DirectS3Read = new Schema(
            id: 'com.amazonaws.lambda#DirectS3Read',
            type: ShapeType::Enum,
            targetClass: DirectS3Read::class
        );
    }

    public static function durableExecutionJobStatus(): Schema
    {
        if (isset(self::$DurableExecutionJobStatus)) {
            return self::$DurableExecutionJobStatus;
        }

        return self::$DurableExecutionJobStatus = new Schema(
            id: 'com.amazonaws.lambda#DurableExecutionJobStatus',
            type: ShapeType::Enum,
            targetClass: DurableExecutionJobStatus::class
        );
    }

    public static function durableExecutionJobType(): Schema
    {
        if (isset(self::$DurableExecutionJobType)) {
            return self::$DurableExecutionJobType;
        }

        return self::$DurableExecutionJobType = new Schema(
            id: 'com.amazonaws.lambda#DurableExecutionJobType',
            type: ShapeType::Enum,
            targetClass: DurableExecutionJobType::class
        );
    }

    public static function endPointType(): Schema
    {
        if (isset(self::$EndPointType)) {
            return self::$EndPointType;
        }

        return self::$EndPointType = new Schema(
            id: 'com.amazonaws.lambda#EndPointType',
            type: ShapeType::Enum,
            targetClass: EndPointType::class
        );
    }

    public static function eventSourceMappingMetric(): Schema
    {
        if (isset(self::$EventSourceMappingMetric)) {
            return self::$EventSourceMappingMetric;
        }

        return self::$EventSourceMappingMetric = new Schema(
            id: 'com.amazonaws.lambda#EventSourceMappingMetric',
            type: ShapeType::Enum,
            targetClass: EventSourceMappingMetric::class
        );
    }

    public static function eventSourceMappingSystemLogLevel(): Schema
    {
        if (isset(self::$EventSourceMappingSystemLogLevel)) {
            return self::$EventSourceMappingSystemLogLevel;
        }

        return self::$EventSourceMappingSystemLogLevel = new Schema(
            id: 'com.amazonaws.lambda#EventSourceMappingSystemLogLevel',
            type: ShapeType::Enum,
            targetClass: EventSourceMappingSystemLogLevel::class
        );
    }

    public static function eventSourcePosition(): Schema
    {
        if (isset(self::$EventSourcePosition)) {
            return self::$EventSourcePosition;
        }

        return self::$EventSourcePosition = new Schema(
            id: 'com.amazonaws.lambda#EventSourcePosition',
            type: ShapeType::Enum,
            targetClass: EventSourcePosition::class
        );
    }

    public static function eventType(): Schema
    {
        if (isset(self::$EventType)) {
            return self::$EventType;
        }

        return self::$EventType = new Schema(
            id: 'com.amazonaws.lambda#EventType',
            type: ShapeType::Enum,
            targetClass: EventType::class
        );
    }

    public static function executionStatus(): Schema
    {
        if (isset(self::$ExecutionStatus)) {
            return self::$ExecutionStatus;
        }

        return self::$ExecutionStatus = new Schema(
            id: 'com.amazonaws.lambda#ExecutionStatus',
            type: ShapeType::Enum,
            targetClass: ExecutionStatus::class
        );
    }

    public static function fullDocument(): Schema
    {
        if (isset(self::$FullDocument)) {
            return self::$FullDocument;
        }

        return self::$FullDocument = new Schema(
            id: 'com.amazonaws.lambda#FullDocument',
            type: ShapeType::Enum,
            targetClass: FullDocument::class
        );
    }

    public static function functionResponseType(): Schema
    {
        if (isset(self::$FunctionResponseType)) {
            return self::$FunctionResponseType;
        }

        return self::$FunctionResponseType = new Schema(
            id: 'com.amazonaws.lambda#FunctionResponseType',
            type: ShapeType::Enum,
            targetClass: FunctionResponseType::class
        );
    }

    public static function functionUrlAuthType(): Schema
    {
        if (isset(self::$FunctionUrlAuthType)) {
            return self::$FunctionUrlAuthType;
        }

        return self::$FunctionUrlAuthType = new Schema(
            id: 'com.amazonaws.lambda#FunctionUrlAuthType',
            type: ShapeType::Enum,
            targetClass: FunctionUrlAuthType::class
        );
    }

    public static function functionVersion(): Schema
    {
        if (isset(self::$FunctionVersion)) {
            return self::$FunctionVersion;
        }

        return self::$FunctionVersion = new Schema(
            id: 'com.amazonaws.lambda#FunctionVersion',
            type: ShapeType::Enum,
            targetClass: FunctionVersion::class
        );
    }

    public static function functionVersionLatestPublished(): Schema
    {
        if (isset(self::$FunctionVersionLatestPublished)) {
            return self::$FunctionVersionLatestPublished;
        }

        return self::$FunctionVersionLatestPublished = new Schema(
            id: 'com.amazonaws.lambda#FunctionVersionLatestPublished',
            type: ShapeType::Enum,
            targetClass: FunctionVersionLatestPublished::class
        );
    }

    public static function invocationType(): Schema
    {
        if (isset(self::$InvocationType)) {
            return self::$InvocationType;
        }

        return self::$InvocationType = new Schema(
            id: 'com.amazonaws.lambda#InvocationType',
            type: ShapeType::Enum,
            targetClass: InvocationType::class
        );
    }

    public static function invokeMode(): Schema
    {
        if (isset(self::$InvokeMode)) {
            return self::$InvokeMode;
        }

        return self::$InvokeMode = new Schema(
            id: 'com.amazonaws.lambda#InvokeMode',
            type: ShapeType::Enum,
            targetClass: InvokeMode::class
        );
    }

    public static function kafkaEventSourceMappingConsumptionMode(): Schema
    {
        if (isset(self::$KafkaEventSourceMappingConsumptionMode)) {
            return self::$KafkaEventSourceMappingConsumptionMode;
        }

        return self::$KafkaEventSourceMappingConsumptionMode = new Schema(
            id: 'com.amazonaws.lambda#KafkaEventSourceMappingConsumptionMode',
            type: ShapeType::Enum,
            targetClass: KafkaEventSourceMappingConsumptionMode::class
        );
    }

    public static function kafkaSchemaRegistryAuthType(): Schema
    {
        if (isset(self::$KafkaSchemaRegistryAuthType)) {
            return self::$KafkaSchemaRegistryAuthType;
        }

        return self::$KafkaSchemaRegistryAuthType = new Schema(
            id: 'com.amazonaws.lambda#KafkaSchemaRegistryAuthType',
            type: ShapeType::Enum,
            targetClass: KafkaSchemaRegistryAuthType::class
        );
    }

    public static function kafkaSchemaValidationAttribute(): Schema
    {
        if (isset(self::$KafkaSchemaValidationAttribute)) {
            return self::$KafkaSchemaValidationAttribute;
        }

        return self::$KafkaSchemaValidationAttribute = new Schema(
            id: 'com.amazonaws.lambda#KafkaSchemaValidationAttribute',
            type: ShapeType::Enum,
            targetClass: KafkaSchemaValidationAttribute::class
        );
    }

    public static function lastUpdateStatus(): Schema
    {
        if (isset(self::$LastUpdateStatus)) {
            return self::$LastUpdateStatus;
        }

        return self::$LastUpdateStatus = new Schema(
            id: 'com.amazonaws.lambda#LastUpdateStatus',
            type: ShapeType::Enum,
            targetClass: LastUpdateStatus::class
        );
    }

    public static function lastUpdateStatusReasonCode(): Schema
    {
        if (isset(self::$LastUpdateStatusReasonCode)) {
            return self::$LastUpdateStatusReasonCode;
        }

        return self::$LastUpdateStatusReasonCode = new Schema(
            id: 'com.amazonaws.lambda#LastUpdateStatusReasonCode',
            type: ShapeType::Enum,
            targetClass: LastUpdateStatusReasonCode::class
        );
    }

    public static function layerLastUpdateStatusReasonCode(): Schema
    {
        if (isset(self::$LayerLastUpdateStatusReasonCode)) {
            return self::$LayerLastUpdateStatusReasonCode;
        }

        return self::$LayerLastUpdateStatusReasonCode = new Schema(
            id: 'com.amazonaws.lambda#LayerLastUpdateStatusReasonCode',
            type: ShapeType::Enum,
            targetClass: LayerLastUpdateStatusReasonCode::class
        );
    }

    public static function layerState(): Schema
    {
        if (isset(self::$LayerState)) {
            return self::$LayerState;
        }

        return self::$LayerState = new Schema(
            id: 'com.amazonaws.lambda#LayerState',
            type: ShapeType::Enum,
            targetClass: LayerState::class
        );
    }

    public static function layerStateFilter(): Schema
    {
        if (isset(self::$LayerStateFilter)) {
            return self::$LayerStateFilter;
        }

        return self::$LayerStateFilter = new Schema(
            id: 'com.amazonaws.lambda#LayerStateFilter',
            type: ShapeType::Enum,
            targetClass: LayerStateFilter::class
        );
    }

    public static function layerStateReasonCode(): Schema
    {
        if (isset(self::$LayerStateReasonCode)) {
            return self::$LayerStateReasonCode;
        }

        return self::$LayerStateReasonCode = new Schema(
            id: 'com.amazonaws.lambda#LayerStateReasonCode',
            type: ShapeType::Enum,
            targetClass: LayerStateReasonCode::class
        );
    }

    public static function logFormat(): Schema
    {
        if (isset(self::$LogFormat)) {
            return self::$LogFormat;
        }

        return self::$LogFormat = new Schema(
            id: 'com.amazonaws.lambda#LogFormat',
            type: ShapeType::Enum,
            targetClass: LogFormat::class
        );
    }

    public static function logType(): Schema
    {
        if (isset(self::$LogType)) {
            return self::$LogType;
        }

        return self::$LogType = new Schema(
            id: 'com.amazonaws.lambda#LogType',
            type: ShapeType::Enum,
            targetClass: LogType::class
        );
    }

    public static function operationAction(): Schema
    {
        if (isset(self::$OperationAction)) {
            return self::$OperationAction;
        }

        return self::$OperationAction = new Schema(
            id: 'com.amazonaws.lambda#OperationAction',
            type: ShapeType::Enum,
            targetClass: OperationAction::class
        );
    }

    public static function operationStatus(): Schema
    {
        if (isset(self::$OperationStatus)) {
            return self::$OperationStatus;
        }

        return self::$OperationStatus = new Schema(
            id: 'com.amazonaws.lambda#OperationStatus',
            type: ShapeType::Enum,
            targetClass: OperationStatus::class
        );
    }

    public static function operationType(): Schema
    {
        if (isset(self::$OperationType)) {
            return self::$OperationType;
        }

        return self::$OperationType = new Schema(
            id: 'com.amazonaws.lambda#OperationType',
            type: ShapeType::Enum,
            targetClass: OperationType::class
        );
    }

    public static function packageType(): Schema
    {
        if (isset(self::$PackageType)) {
            return self::$PackageType;
        }

        return self::$PackageType = new Schema(
            id: 'com.amazonaws.lambda#PackageType',
            type: ShapeType::Enum,
            targetClass: PackageType::class
        );
    }

    public static function propagateTagsMode(): Schema
    {
        if (isset(self::$PropagateTagsMode)) {
            return self::$PropagateTagsMode;
        }

        return self::$PropagateTagsMode = new Schema(
            id: 'com.amazonaws.lambda#PropagateTagsMode',
            type: ShapeType::Enum,
            targetClass: PropagateTagsMode::class
        );
    }

    public static function provisionedConcurrencyStatusEnum(): Schema
    {
        if (isset(self::$ProvisionedConcurrencyStatusEnum)) {
            return self::$ProvisionedConcurrencyStatusEnum;
        }

        return self::$ProvisionedConcurrencyStatusEnum = new Schema(
            id: 'com.amazonaws.lambda#ProvisionedConcurrencyStatusEnum',
            type: ShapeType::Enum,
            targetClass: ProvisionedConcurrencyStatusEnum::class
        );
    }

    public static function recursiveLoop(): Schema
    {
        if (isset(self::$RecursiveLoop)) {
            return self::$RecursiveLoop;
        }

        return self::$RecursiveLoop = new Schema(
            id: 'com.amazonaws.lambda#RecursiveLoop',
            type: ShapeType::Enum,
            targetClass: RecursiveLoop::class
        );
    }

    public static function responseStreamingInvocationType(): Schema
    {
        if (isset(self::$ResponseStreamingInvocationType)) {
            return self::$ResponseStreamingInvocationType;
        }

        return self::$ResponseStreamingInvocationType = new Schema(
            id: 'com.amazonaws.lambda#ResponseStreamingInvocationType',
            type: ShapeType::Enum,
            targetClass: ResponseStreamingInvocationType::class
        );
    }

    public static function runtime(): Schema
    {
        if (isset(self::$Runtime)) {
            return self::$Runtime;
        }

        return self::$Runtime = new Schema(
            id: 'com.amazonaws.lambda#Runtime',
            type: ShapeType::Enum,
            targetClass: Runtime::class
        );
    }

    public static function s3ObjectStorageMode(): Schema
    {
        if (isset(self::$S3ObjectStorageMode)) {
            return self::$S3ObjectStorageMode;
        }

        return self::$S3ObjectStorageMode = new Schema(
            id: 'com.amazonaws.lambda#S3ObjectStorageMode',
            type: ShapeType::Enum,
            targetClass: S3ObjectStorageMode::class
        );
    }

    public static function schemaRegistryEventRecordFormat(): Schema
    {
        if (isset(self::$SchemaRegistryEventRecordFormat)) {
            return self::$SchemaRegistryEventRecordFormat;
        }

        return self::$SchemaRegistryEventRecordFormat = new Schema(
            id: 'com.amazonaws.lambda#SchemaRegistryEventRecordFormat',
            type: ShapeType::Enum,
            targetClass: SchemaRegistryEventRecordFormat::class
        );
    }

    public static function snapStartApplyOn(): Schema
    {
        if (isset(self::$SnapStartApplyOn)) {
            return self::$SnapStartApplyOn;
        }

        return self::$SnapStartApplyOn = new Schema(
            id: 'com.amazonaws.lambda#SnapStartApplyOn',
            type: ShapeType::Enum,
            targetClass: SnapStartApplyOn::class
        );
    }

    public static function snapStartOptimizationStatus(): Schema
    {
        if (isset(self::$SnapStartOptimizationStatus)) {
            return self::$SnapStartOptimizationStatus;
        }

        return self::$SnapStartOptimizationStatus = new Schema(
            id: 'com.amazonaws.lambda#SnapStartOptimizationStatus',
            type: ShapeType::Enum,
            targetClass: SnapStartOptimizationStatus::class
        );
    }

    public static function sourceAccessType(): Schema
    {
        if (isset(self::$SourceAccessType)) {
            return self::$SourceAccessType;
        }

        return self::$SourceAccessType = new Schema(
            id: 'com.amazonaws.lambda#SourceAccessType',
            type: ShapeType::Enum,
            targetClass: SourceAccessType::class
        );
    }

    public static function state(): Schema
    {
        if (isset(self::$State)) {
            return self::$State;
        }

        return self::$State = new Schema(
            id: 'com.amazonaws.lambda#State',
            type: ShapeType::Enum,
            targetClass: State::class
        );
    }

    public static function stateReasonCode(): Schema
    {
        if (isset(self::$StateReasonCode)) {
            return self::$StateReasonCode;
        }

        return self::$StateReasonCode = new Schema(
            id: 'com.amazonaws.lambda#StateReasonCode',
            type: ShapeType::Enum,
            targetClass: StateReasonCode::class
        );
    }

    public static function stopDurableExecutionsByFunctionStatusFilter(): Schema
    {
        if (isset(self::$StopDurableExecutionsByFunctionStatusFilter)) {
            return self::$StopDurableExecutionsByFunctionStatusFilter;
        }

        return self::$StopDurableExecutionsByFunctionStatusFilter = new Schema(
            id: 'com.amazonaws.lambda#StopDurableExecutionsByFunctionStatusFilter',
            type: ShapeType::Enum,
            targetClass: StopDurableExecutionsByFunctionStatusFilter::class
        );
    }

    public static function systemLogLevel(): Schema
    {
        if (isset(self::$SystemLogLevel)) {
            return self::$SystemLogLevel;
        }

        return self::$SystemLogLevel = new Schema(
            id: 'com.amazonaws.lambda#SystemLogLevel',
            type: ShapeType::Enum,
            targetClass: SystemLogLevel::class
        );
    }

    public static function tenantIsolationMode(): Schema
    {
        if (isset(self::$TenantIsolationMode)) {
            return self::$TenantIsolationMode;
        }

        return self::$TenantIsolationMode = new Schema(
            id: 'com.amazonaws.lambda#TenantIsolationMode',
            type: ShapeType::Enum,
            targetClass: TenantIsolationMode::class
        );
    }

    public static function throttleReason(): Schema
    {
        if (isset(self::$ThrottleReason)) {
            return self::$ThrottleReason;
        }

        return self::$ThrottleReason = new Schema(
            id: 'com.amazonaws.lambda#ThrottleReason',
            type: ShapeType::Enum,
            targetClass: ThrottleReason::class
        );
    }

    public static function tracingMode(): Schema
    {
        if (isset(self::$TracingMode)) {
            return self::$TracingMode;
        }

        return self::$TracingMode = new Schema(
            id: 'com.amazonaws.lambda#TracingMode',
            type: ShapeType::Enum,
            targetClass: TracingMode::class
        );
    }

    public static function updateRuntimeOn(): Schema
    {
        if (isset(self::$UpdateRuntimeOn)) {
            return self::$UpdateRuntimeOn;
        }

        return self::$UpdateRuntimeOn = new Schema(
            id: 'com.amazonaws.lambda#UpdateRuntimeOn',
            type: ShapeType::Enum,
            targetClass: UpdateRuntimeOn::class
        );
    }

}

/**
 * Shared list and map member schemas for this service, keyed by member ID.
 *
 * Held here rather than on Schemas so no generated shape property can collide with it.
 */
final class SchemasMembers
{
    /** @var array<string, Schema> */
    public static array $shared = [];
}
