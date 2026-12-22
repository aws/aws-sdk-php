<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda;

use Aws\Core\Client\AbstractAwsClient;
use Aws\Core\Client\AbstractAwsClientConfig;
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
use Aws\Services\Lambda\Exception\LambdaException;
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
use Aws\Services\Lambda\Operation\AddLayerVersionPermissionOperation;
use Aws\Services\Lambda\Operation\AddPermissionOperation;
use Aws\Services\Lambda\Operation\CancelDurableExecutionJobOperation;
use Aws\Services\Lambda\Operation\CheckpointDurableExecutionOperation;
use Aws\Services\Lambda\Operation\CreateAliasOperation;
use Aws\Services\Lambda\Operation\CreateCapacityProviderOperation;
use Aws\Services\Lambda\Operation\CreateCodeSigningConfigOperation;
use Aws\Services\Lambda\Operation\CreateEventSourceMappingOperation;
use Aws\Services\Lambda\Operation\CreateFunctionOperation;
use Aws\Services\Lambda\Operation\CreateFunctionUrlConfigOperation;
use Aws\Services\Lambda\Operation\CreateLayerOperation;
use Aws\Services\Lambda\Operation\DeleteAliasOperation;
use Aws\Services\Lambda\Operation\DeleteCapacityProviderOperation;
use Aws\Services\Lambda\Operation\DeleteCodeSigningConfigOperation;
use Aws\Services\Lambda\Operation\DeleteDurableExecutionOperation;
use Aws\Services\Lambda\Operation\DeleteEventSourceMappingOperation;
use Aws\Services\Lambda\Operation\DeleteFunctionCodeSigningConfigOperation;
use Aws\Services\Lambda\Operation\DeleteFunctionConcurrencyOperation;
use Aws\Services\Lambda\Operation\DeleteFunctionEventInvokeConfigOperation;
use Aws\Services\Lambda\Operation\DeleteFunctionOperation;
use Aws\Services\Lambda\Operation\DeleteFunctionUrlConfigOperation;
use Aws\Services\Lambda\Operation\DeleteLayerOperation;
use Aws\Services\Lambda\Operation\DeleteLayerVersionOperation;
use Aws\Services\Lambda\Operation\DeleteProvisionedConcurrencyConfigOperation;
use Aws\Services\Lambda\Operation\DeleteResourcePolicyOperation;
use Aws\Services\Lambda\Operation\GetAccountSettingsOperation;
use Aws\Services\Lambda\Operation\GetAliasOperation;
use Aws\Services\Lambda\Operation\GetCapacityProviderOperation;
use Aws\Services\Lambda\Operation\GetCodeSigningConfigOperation;
use Aws\Services\Lambda\Operation\GetDurableExecutionHistoryOperation;
use Aws\Services\Lambda\Operation\GetDurableExecutionJobOperation;
use Aws\Services\Lambda\Operation\GetDurableExecutionOperation;
use Aws\Services\Lambda\Operation\GetDurableExecutionStateOperation;
use Aws\Services\Lambda\Operation\GetEventSourceMappingOperation;
use Aws\Services\Lambda\Operation\GetFunctionCodeSigningConfigOperation;
use Aws\Services\Lambda\Operation\GetFunctionConcurrencyOperation;
use Aws\Services\Lambda\Operation\GetFunctionConfigurationOperation;
use Aws\Services\Lambda\Operation\GetFunctionEventInvokeConfigOperation;
use Aws\Services\Lambda\Operation\GetFunctionOperation;
use Aws\Services\Lambda\Operation\GetFunctionRecursionConfigOperation;
use Aws\Services\Lambda\Operation\GetFunctionScalingConfigOperation;
use Aws\Services\Lambda\Operation\GetFunctionUrlConfigOperation;
use Aws\Services\Lambda\Operation\GetLayerOperation;
use Aws\Services\Lambda\Operation\GetLayerVersionByArnOperation;
use Aws\Services\Lambda\Operation\GetLayerVersionOperation;
use Aws\Services\Lambda\Operation\GetLayerVersionPolicyOperation;
use Aws\Services\Lambda\Operation\GetPolicyOperation;
use Aws\Services\Lambda\Operation\GetProvisionedConcurrencyConfigOperation;
use Aws\Services\Lambda\Operation\GetResourcePolicyOperation;
use Aws\Services\Lambda\Operation\GetRuntimeManagementConfigOperation;
use Aws\Services\Lambda\Operation\InvokeAsyncOperation;
use Aws\Services\Lambda\Operation\InvokeOperation;
use Aws\Services\Lambda\Operation\InvokeWithResponseStreamOperation;
use Aws\Services\Lambda\Operation\ListAliasesOperation;
use Aws\Services\Lambda\Operation\ListCapacityProvidersOperation;
use Aws\Services\Lambda\Operation\ListCodeSigningConfigsOperation;
use Aws\Services\Lambda\Operation\ListDurableExecutionJobsOperation;
use Aws\Services\Lambda\Operation\ListDurableExecutionsByFunctionOperation;
use Aws\Services\Lambda\Operation\ListEventSourceMappingsOperation;
use Aws\Services\Lambda\Operation\ListFunctionEventInvokeConfigsOperation;
use Aws\Services\Lambda\Operation\ListFunctionUrlConfigsOperation;
use Aws\Services\Lambda\Operation\ListFunctionVersionsByCapacityProviderOperation;
use Aws\Services\Lambda\Operation\ListFunctionsByCodeSigningConfigOperation;
use Aws\Services\Lambda\Operation\ListFunctionsOperation;
use Aws\Services\Lambda\Operation\ListLayerVersionsOperation;
use Aws\Services\Lambda\Operation\ListLayersOperation;
use Aws\Services\Lambda\Operation\ListProvisionedConcurrencyConfigsOperation;
use Aws\Services\Lambda\Operation\ListTagsOperation;
use Aws\Services\Lambda\Operation\ListVersionsByFunctionOperation;
use Aws\Services\Lambda\Operation\PauseDurableExecutionOperation;
use Aws\Services\Lambda\Operation\PublishLayerVersionOperation;
use Aws\Services\Lambda\Operation\PublishVersionOperation;
use Aws\Services\Lambda\Operation\PutFunctionCodeSigningConfigOperation;
use Aws\Services\Lambda\Operation\PutFunctionConcurrencyOperation;
use Aws\Services\Lambda\Operation\PutFunctionEventInvokeConfigOperation;
use Aws\Services\Lambda\Operation\PutFunctionRecursionConfigOperation;
use Aws\Services\Lambda\Operation\PutFunctionScalingConfigOperation;
use Aws\Services\Lambda\Operation\PutProvisionedConcurrencyConfigOperation;
use Aws\Services\Lambda\Operation\PutResourcePolicyOperation;
use Aws\Services\Lambda\Operation\PutRuntimeManagementConfigOperation;
use Aws\Services\Lambda\Operation\RemoveLayerVersionPermissionOperation;
use Aws\Services\Lambda\Operation\RemovePermissionOperation;
use Aws\Services\Lambda\Operation\ResumeDurableExecutionOperation;
use Aws\Services\Lambda\Operation\SendDurableExecutionCallbackFailureOperation;
use Aws\Services\Lambda\Operation\SendDurableExecutionCallbackHeartbeatOperation;
use Aws\Services\Lambda\Operation\SendDurableExecutionCallbackSuccessOperation;
use Aws\Services\Lambda\Operation\StopDurableExecutionOperation;
use Aws\Services\Lambda\Operation\StopDurableExecutionsByFunctionOperation;
use Aws\Services\Lambda\Operation\TagResourceOperation;
use Aws\Services\Lambda\Operation\UntagResourceOperation;
use Aws\Services\Lambda\Operation\UpdateAliasOperation;
use Aws\Services\Lambda\Operation\UpdateCapacityProviderOperation;
use Aws\Services\Lambda\Operation\UpdateCodeSigningConfigOperation;
use Aws\Services\Lambda\Operation\UpdateEventSourceMappingOperation;
use Aws\Services\Lambda\Operation\UpdateFunctionCodeOperation;
use Aws\Services\Lambda\Operation\UpdateFunctionConfigurationOperation;
use Aws\Services\Lambda\Operation\UpdateFunctionEventInvokeConfigOperation;
use Aws\Services\Lambda\Operation\UpdateFunctionUrlConfigOperation;
use Aws\Services\Lambda\Operation\UpdateLayerOperation;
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
use Smithy\Client\Pagination\ItemPaginator;
use Smithy\Client\Plugin\PluginCollection;
use Smithy\Client\RequestOverrideConfig;
use Smithy\Client\Waiter\WaiterConfig;
use Smithy\Client\Waiter\WaiterFailureException;
use Smithy\Client\Waiter\WaiterResult;
use Smithy\Core\Unit;

/**
 * Client for the Lambda service.
 *
 * Emitted by ClientGenerator. Every operation method is a thin
 * typed wrapper around AbstractAwsClient::executeOperation().
 * the pipeline, retry loop, endpoint resolver, signer, and
 * transport all live on the base class.
 *
 * Lambda Overview Lambda is a compute service that lets you run code without provisioning or managing servers. Lambda
 * runs your code on a high-availability compute infrastructure and performs all of the administration of the compute
 * resources, including server and operating system maintenance, capacity provisioning and automatic scaling, code
 * monitoring and logging. With Lambda, you can run code for virtually any type of application or backend service. For
 * more information about the Lambda service, see What is Lambda in the Lambda Developer Guide. Lambda Event Functions,
 * previously known as Lambda functions, run your code in response to events and API calls. In the Lambda API, the
 * Amazon Web Services SDKs, and the CLI, Event Functions are still called functions, for example in CreateFunction and
 * Invoke. You don't need to change any existing code. The Lambda API Reference provides information about each of the
 * API methods for Lambda Event Functions, including details about the parameters in each API request and response. You
 * can use Software Development Kits (SDKs), Integrated Development Environment (IDE) Toolkits, and command line tools
 * to access the API. For installation instructions, see Tools for Amazon Web Services. For a list of Region-specific
 * endpoints that Lambda supports, see Lambda endpoints and quotas in the Amazon Web Services General Reference.. When
 * making the API calls, you will need to authenticate your request by providing a signature. Lambda supports signature
 * version 4. For more information, see Signature Version 4 signing process in the Amazon Web Services General
 * Reference.. CA certificates Because Amazon Web Services SDKs use the CA certificates from your computer, changes to
 * the certificates on the Amazon Web Services servers can cause connection failures when you attempt to use an SDK. You
 * can prevent these failures by keeping your computer's CA certificates and operating system up-to-date. If you
 * encounter this issue in a corporate environment and do not manage your own computer, you might need to ask an
 * administrator to assist with the update process. The following list shows minimum operating system and Java versions:
 * Microsoft Windows versions that have updates from January 2005 or later installed contain at least one of the
 * required CAs in their trust list. Mac OS X 10.4 with Java for Mac OS X 10.4 Release 5 (February 2007), Mac OS X 10.5
 * (October 2007), and later versions contain at least one of the required CAs in their trust list. Red Hat Enterprise
 * Linux 5 (March 2007), 6, and 7 and CentOS 5, 6, and 7 all contain at least one of the required CAs in their default
 * trusted CA list. Java 1.4.2_12 (May 2006), 5 Update 2 (March 2005), and all later versions, including Java 6
 * (December 2006), 7, and 8, contain at least one of the required CAs in their default trusted CA list. When accessing
 * the Lambda management console or Lambda API endpoints, whether through browsers or programmatically, you will need to
 * ensure your client machines support any of the following CAs: Amazon Root CA 1 Starfield Services Root Certificate
 * Authority - G2 Starfield Class 2 Certification Authority Root certificates from the first two authorities are
 * available from Amazon trust services, but keeping your computer up-to-date is the more straightforward solution. To
 * learn more about ACM-provided certificates, see Amazon Web Services Certificate Manager FAQs.
 */
final class LambdaClient extends AbstractAwsClient implements LambdaClientInterface
{
    public function __construct(
        AbstractAwsClientConfig $config,
        PluginCollection $plugins = new PluginCollection()
    )
    {
        parent::__construct(
            $config->withService(LambdaService::instance()),
            $plugins
        );
    }

    /**
     * Adds permissions to the resource-based policy of a version of an Lambda layer. Use this action to grant layer usage
     * permission to other accounts. You can grant permission to a single account, all accounts in an organization, or all
     * Amazon Web Services accounts. To revoke permission, call RemoveLayerVersionPermission with the statement ID that you
     * specified when you added it.
     *
     * @throws InvalidParameterValueException
     * @throws PolicyLengthExceededException
     * @throws PreconditionFailedException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function addLayerVersionPermission(
        AddLayerVersionPermissionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AddLayerVersionPermissionResponse
    {
        /** @var AddLayerVersionPermissionResponse */
        return $this->executeOperation(
            AddLayerVersionPermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Grants a principal permission to use a function. You can apply the policy at the function level, or specify a
     * qualifier to restrict access to a single version or alias. If you use a qualifier, the invoker must use the full
     * Amazon Resource Name (ARN) of that version or alias to invoke the function. Note: Lambda does not support adding
     * policies to version $LATEST. To grant permission to another account, specify the account ID as the Principal. To
     * grant permission to an organization defined in Organizations, specify the organization ID as the PrincipalOrgID. For
     * Amazon Web Services services, the principal is a domain-style identifier that the service defines, such as
     * s3.amazonaws.com or sns.amazonaws.com. For Amazon Web Services services, you can also specify the ARN of the
     * associated resource as the SourceArn. If you grant permission to a service principal without specifying the source,
     * other accounts could potentially configure resources in their account to invoke your Lambda function. This operation
     * adds a statement to a resource-based permissions policy for the function. For more information about function
     * policies, see Using resource-based policies for Lambda.
     *
     * @throws InvalidParameterValueException
     * @throws PolicyLengthExceededException
     * @throws PreconditionFailedException
     * @throws PublicPolicyException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function addPermission(
        AddPermissionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AddPermissionResponse
    {
        /** @var AddPermissionResponse */
        return $this->executeOperation(
            AddPermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Cancels a job. The job status changes to CANCELLING, and then to CANCELLED. If the job finishes before Lambda
     * processes the cancellation, its status changes to COMPLETED, FAILED, or TIMED_OUT instead. Executions that the job
     * already stopped stay stopped. If the job status is already CANCELLING or CANCELLED, this operation returns a
     * successful response with the current status. If the job already finished with the status COMPLETED, FAILED, or
     * TIMED_OUT, this operation returns a ResourceConflictException. For more information, see Cancelling a job.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function cancelDurableExecutionJob(
        CancelDurableExecutionJobRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelDurableExecutionJobResponse
    {
        /** @var CancelDurableExecutionJobResponse */
        return $this->executeOperation(
            CancelDurableExecutionJobOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Saves the progress of a durable function execution during runtime. This API is used by the Lambda durable functions
     * SDK to checkpoint completed steps and schedule asynchronous operations. You typically don't need to call this API
     * directly as the SDK handles checkpointing automatically. Each checkpoint operation consumes the current checkpoint
     * token and returns a new one for the next checkpoint. This ensures that checkpoints are applied in the correct order
     * and prevents duplicate or out-of-order state updates.
     *
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function checkpointDurableExecution(
        CheckpointDurableExecutionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CheckpointDurableExecutionResponse
    {
        /** @var CheckpointDurableExecutionResponse */
        return $this->executeOperation(
            CheckpointDurableExecutionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an alias for a Lambda Event Function version. Use aliases to provide clients with a function identifier that
     * you can update to invoke a different version. You can also map an alias to split invocation requests between two
     * versions. Use the RoutingConfig parameter to specify a second version and the percentage of invocation requests that
     * it receives.
     *
     * @throws AliasLimitExceededException
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function createAlias(CreateAliasRequest $input, ?RequestOverrideConfig $overrides = null): AliasConfiguration
    {
        /** @var AliasConfiguration */
        return $this->executeOperation(
            CreateAliasOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a capacity provider that manages compute resources for Lambda Event Functions
     *
     * @throws CapacityProviderLimitExceededException
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function createCapacityProvider(
        CreateCapacityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCapacityProviderResponse
    {
        /** @var CreateCapacityProviderResponse */
        return $this->executeOperation(
            CreateCapacityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a code signing configuration. A code signing configuration defines a list of allowed signing profiles and
     * defines the code-signing validation policy (action to be taken if deployment validation checks fail).
     *
     * @throws InvalidParameterValueException
     * @throws ServiceException
     * @throws LambdaException
     */
    public function createCodeSigningConfig(
        CreateCodeSigningConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCodeSigningConfigResponse
    {
        /** @var CreateCodeSigningConfigResponse */
        return $this->executeOperation(
            CreateCodeSigningConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a mapping between an event source and an Lambda Event Function. Lambda reads items from the event source and
     * invokes the function. For details about how to configure different event sources, see the following topics. Amazon
     * DynamoDB Streams Amazon Kinesis Amazon SQS Amazon MQ and RabbitMQ Amazon MSK Apache Kafka Amazon DocumentDB The
     * following error handling options are available for stream sources (DynamoDB, Kinesis, Amazon MSK, and self-managed
     * Apache Kafka): BisectBatchOnFunctionError – If the function returns an error, split the batch in two and retry.
     * MaximumRecordAgeInSeconds – Discard records older than the specified age. The default value is infinite (-1). When
     * set to infinite (-1), failed records are retried until the record expires MaximumRetryAttempts – Discard records
     * after the specified number of retries. The default value is infinite (-1). When set to infinite (-1), failed records
     * are retried until the record expires. OnFailure – Send discarded records to an Amazon SQS queue, Amazon SNS topic,
     * Kafka topic, or Amazon S3 bucket. For more information, see Adding a destination. The following option is available
     * only for DynamoDB and Kinesis event sources: ParallelizationFactor – Process multiple batches from each shard
     * concurrently. For information about which configuration parameters apply to each event source, see the following
     * topics. Amazon DynamoDB Streams Amazon Kinesis Amazon SQS Amazon MQ and RabbitMQ Amazon MSK Apache Kafka Amazon
     * DocumentDB
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function createEventSourceMapping(
        CreateEventSourceMappingRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EventSourceMappingConfiguration
    {
        /** @var EventSourceMappingConfiguration */
        return $this->executeOperation(
            CreateEventSourceMappingOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Lambda Event Function. To create a function, you need a deployment package and an execution role. The
     * deployment package is a .zip file archive or container image that contains your function code. The execution role
     * grants the function permission to use Amazon Web Services services, such as Amazon CloudWatch Logs for log streaming
     * and X-Ray for request tracing. If the deployment package is a container image, then you set the package type to
     * Image. For a container image, the code property must include the URI of a container image in the Amazon ECR registry.
     * You do not need to specify the handler and runtime properties. If the deployment package is a .zip file archive, then
     * you set the package type to Zip. For a .zip file archive, the code property specifies the location of the .zip file.
     * You must also specify the handler and runtime properties. The code in the deployment package must be compatible with
     * the target instruction set architecture of the function (x86-64 or arm64). If you do not specify the architecture,
     * then the default value is x86-64. When you create a function, Lambda provisions an instance of the function and its
     * supporting resources. If your function connects to a VPC, this process can take a minute or so. During this time, you
     * can't invoke or modify the function. The State, StateReason, and StateReasonCode fields in the response from
     * GetFunctionConfiguration indicate when the function is ready to invoke. For more information, see Lambda function
     * states. A function has an unpublished version, and can have published versions and aliases. The unpublished version
     * changes when you update your function's code and configuration. A published version is a snapshot of your function
     * code and configuration that can't be changed. An alias is a named resource that maps to a version, and can be changed
     * to map to a different version. Use the Publish parameter to create version 1 of your function from its initial
     * configuration. The other parameters let you configure version-specific and function-level settings. You can modify
     * version-specific settings later with UpdateFunctionConfiguration. Function-level settings apply to both the
     * unpublished and published versions of the function, and include tags (TagResource) and per-function concurrency
     * limits (PutFunctionConcurrency). You can use code signing if your deployment package is a .zip file archive. To
     * enable code signing for this function, specify the ARN of a code-signing configuration. When a user attempts to
     * deploy a code package with UpdateFunctionCode, Lambda checks that the code package has a valid signature from a
     * trusted publisher. The code-signing configuration includes set of signing profiles, which define the trusted
     * publishers for this function. If another Amazon Web Services account or an Amazon Web Services service invokes your
     * function, use AddPermission to grant permission by creating a resource-based Identity and Access Management (IAM)
     * policy. You can grant permissions at the function level, on a version, or on an alias. To invoke your function
     * directly, use Invoke. To invoke your function in response to events in other Amazon Web Services services, create an
     * event source mapping (CreateEventSourceMapping), or configure a function trigger in the other service. For more
     * information, see Invoking Lambda functions.
     *
     * @throws CodeSigningConfigNotFoundException
     * @throws CodeStorageExceededException
     * @throws CodeVerificationFailedException
     * @throws FunctionVersionsPerCapacityProviderLimitExceededException
     * @throws InvalidCodeSignatureException
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function createFunction(
        CreateFunctionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): FunctionConfiguration
    {
        /** @var FunctionConfiguration */
        return $this->executeOperation(
            CreateFunctionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a Lambda function URL with the specified configuration parameters. A function URL is a dedicated HTTP(S)
     * endpoint that you can use to invoke your function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function createFunctionUrlConfig(
        CreateFunctionUrlConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateFunctionUrlConfigResponse
    {
        /** @var CreateFunctionUrlConfigResponse */
        return $this->executeOperation(
            CreateFunctionUrlConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an Lambda layer resource. You can add a description and tags to the layer. You can use tags with
     * attribute-based access control (ABAC) to control access to the layer and its versions. For more information, see
     * Define permissions based on attributes with ABAC authorization. To add a version to the layer, use
     * PublishLayerVersion. If the layer name has versions but no layer resource, those versions become versions of the new
     * layer. Lambda uses the layer's tags for ABAC on requests for those versions. The versions and their permissions don't
     * change. If a layer with this name already exists, CreateLayer returns ResourceConflictException. The layer's State is
     * Pending until the layer is ready. Use GetLayer to check when the State is Active.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function createLayer(
        CreateLayerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateLayerResponse
    {
        /** @var CreateLayerResponse */
        return $this->executeOperation(
            CreateLayerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a Lambda Event Function alias.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteAlias(DeleteAliasRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteAliasOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a capacity provider. You cannot delete a capacity provider that is currently being used by Lambda functions.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteCapacityProvider(
        DeleteCapacityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteCapacityProviderResponse
    {
        /** @var DeleteCapacityProviderResponse */
        return $this->executeOperation(
            DeleteCapacityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the code signing configuration. You can delete the code signing configuration only if no function is using
     * it.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws LambdaException
     */
    public function deleteCodeSigningConfig(
        DeleteCodeSigningConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteCodeSigningConfigResponse
    {
        /** @var DeleteCodeSigningConfigResponse */
        return $this->executeOperation(
            DeleteCodeSigningConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a completed Lambda durable execution and its data. The execution must be in a terminal state (SUCCEEDED,
     * FAILED, STOPPED, or TIMED_OUT). Otherwise, this operation returns a ResourceConflictException. The execution has
     * DELETING status until the deletion finishes. For more information, see Deleting durable executions.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteDurableExecution(
        DeleteDurableExecutionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteDurableExecutionResponse
    {
        /** @var DeleteDurableExecutionResponse */
        return $this->executeOperation(
            DeleteDurableExecutionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an event source mapping. You can get the identifier of a mapping from the output of ListEventSourceMappings.
     * When you delete an event source mapping, it enters a Deleting state and might not be completely deleted for several
     * seconds.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceInUseException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteEventSourceMapping(
        DeleteEventSourceMappingRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EventSourceMappingConfiguration
    {
        /** @var EventSourceMappingConfiguration */
        return $this->executeOperation(
            DeleteEventSourceMappingOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a Lambda Event Function. To delete a specific function version, use the Qualifier parameter. Otherwise, all
     * versions and aliases are deleted. This doesn't require the user to have explicit permissions for DeleteAlias. A
     * deleted Lambda function cannot be recovered. Ensure that you specify the correct function name and version before
     * deleting. To delete Lambda event source mappings that invoke a function, use DeleteEventSourceMapping. For Amazon Web
     * Services services and resources that invoke your function directly, delete the trigger in the service where you
     * originally configured it.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteFunction(
        DeleteFunctionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteFunctionResponse
    {
        /** @var DeleteFunctionResponse */
        return $this->executeOperation(
            DeleteFunctionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes the code signing configuration from the function.
     *
     * @throws CodeSigningConfigNotFoundException
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteFunctionCodeSigningConfig(
        DeleteFunctionCodeSigningConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteFunctionCodeSigningConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes a concurrent execution limit from a Lambda Event Function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteFunctionConcurrency(
        DeleteFunctionConcurrencyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteFunctionConcurrencyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the configuration for asynchronous invocation for a function, version, or alias. To configure options for
     * asynchronous invocation, use PutFunctionEventInvokeConfig.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteFunctionEventInvokeConfig(
        DeleteFunctionEventInvokeConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteFunctionEventInvokeConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a Lambda function URL. When you delete a function URL, you can't recover it. Creating a new function URL
     * results in a different URL address.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteFunctionUrlConfig(
        DeleteFunctionUrlConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteFunctionUrlConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an Lambda layer resource and all of its versions. Lambda also deletes the permissions of each version and the
     * tags of the layer. The layer enters the Deleting state and might not be deleted immediately. You can't recover a
     * deleted layer. After you delete a layer, it can take several minutes before you can create a layer with the same
     * name. If the layer name has versions but no layer resource, DeleteLayer returns ResourceNotFoundException.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteLayer(
        DeleteLayerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteLayerResponse
    {
        /** @var DeleteLayerResponse */
        return $this->executeOperation(
            DeleteLayerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a version of an Lambda layer. Deleted versions can no longer be viewed or added to functions. To avoid
     * breaking functions, a copy of the version remains in Lambda until no functions refer to it.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteLayerVersion(DeleteLayerVersionRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteLayerVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the provisioned concurrency configuration for a function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteProvisionedConcurrencyConfig(
        DeleteProvisionedConcurrencyConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteProvisionedConcurrencyConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a resource-based policy from a Lambda resource.
     *
     * @throws InvalidParameterValueException
     * @throws PreconditionFailedException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function deleteResourcePolicy(
        DeleteResourcePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteResourcePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves details about your account's limits and usage in an Amazon Web Services Region.
     *
     * @throws InvalidParameterValueException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getAccountSettings(
        ?GetAccountSettingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetAccountSettingsResponse
    {
        /** @var GetAccountSettingsResponse */
        return $this->executeOperation(
            GetAccountSettingsOperation::instance(),
            $input ?? new GetAccountSettingsRequest(),
            $overrides
        );
    }

    /**
     * Returns details about a Lambda Event Function alias.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getAlias(GetAliasRequest $input, ?RequestOverrideConfig $overrides = null): AliasConfiguration
    {
        /** @var AliasConfiguration */
        return $this->executeOperation(
            GetAliasOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves information about a specific capacity provider, including its configuration, state, and associated
     * resources.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getCapacityProvider(
        GetCapacityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCapacityProviderResponse
    {
        /** @var GetCapacityProviderResponse */
        return $this->executeOperation(
            GetCapacityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns information about the specified code signing configuration.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws LambdaException
     */
    public function getCodeSigningConfig(
        GetCodeSigningConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCodeSigningConfigResponse
    {
        /** @var GetCodeSigningConfigResponse */
        return $this->executeOperation(
            GetCodeSigningConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves detailed information about a specific durable execution, including its current status, input payload,
     * result or error information, and execution metadata such as start time and usage statistics.
     *
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getDurableExecution(
        GetDurableExecutionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDurableExecutionResponse
    {
        /** @var GetDurableExecutionResponse */
        return $this->executeOperation(
            GetDurableExecutionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the execution history for a durable execution, showing all the steps, callbacks, and events that occurred
     * during the execution. This provides a detailed audit trail of the execution's progress over time. The history is
     * available while the execution is running and for a retention period after it completes (1-90 days, default 30 days).
     * You can control whether to include execution data such as step results and callback payloads.
     *
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getDurableExecutionHistory(
        GetDurableExecutionHistoryRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDurableExecutionHistoryResponse
    {
        /** @var GetDurableExecutionHistoryResponse */
        return $this->executeOperation(
            GetDurableExecutionHistoryOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getDurableExecutionHistory()}.
     *
     * @return ItemPaginator<GetDurableExecutionHistoryResponse>
     */
    public function getDurableExecutionHistoryPaginated(GetDurableExecutionHistoryRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            GetDurableExecutionHistoryOperation::instance(),
            $input,
            GetDurableExecutionHistoryResponse::class
        );
    }

    /**
     * Returns details about a job, including its status. For a StopDurableExecutionsByFunction job, the response also
     * includes the filters that you specified and how many executions the job has stopped. Lambda keeps a job for at least
     * 90 days after it finishes. For more information, see Tracking jobs.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getDurableExecutionJob(
        GetDurableExecutionJobRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDurableExecutionJobResponse
    {
        /** @var GetDurableExecutionJobResponse */
        return $this->executeOperation(
            GetDurableExecutionJobOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the current execution state required for the replay process during durable function execution. This API is
     * used by the Lambda durable functions SDK to get state information needed for replay. You typically don't need to call
     * this API directly as the SDK handles state management automatically. The response contains operations ordered by
     * start sequence number in ascending order. Completed operations with children don't include child operation details
     * since they don't need to be replayed.
     *
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getDurableExecutionState(
        GetDurableExecutionStateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDurableExecutionStateResponse
    {
        /** @var GetDurableExecutionStateResponse */
        return $this->executeOperation(
            GetDurableExecutionStateOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::getDurableExecutionState()}.
     *
     * @return ItemPaginator<GetDurableExecutionStateResponse>
     */
    public function getDurableExecutionStatePaginated(GetDurableExecutionStateRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            GetDurableExecutionStateOperation::instance(),
            $input,
            GetDurableExecutionStateResponse::class
        );
    }

    /**
     * Returns details about an event source mapping. You can get the identifier of a mapping from the output of
     * ListEventSourceMappings.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getEventSourceMapping(
        GetEventSourceMappingRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EventSourceMappingConfiguration
    {
        /** @var EventSourceMappingConfiguration */
        return $this->executeOperation(
            GetEventSourceMappingOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns information about a Lambda Event Function or function version, with a link to download the deployment package
     * that's valid for 10 minutes. If you specify a function version, only details that are specific to that version are
     * returned.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getFunction(
        GetFunctionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetFunctionResponse
    {
        /** @var GetFunctionResponse */
        return $this->executeOperation(
            GetFunctionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Waits for the function's State to be Active. This waiter uses GetFunction API. This should be used after new function
     * creation.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getFunction()
     */
    public function waitUntilFunctionActiveV2(
        GetFunctionRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetFunctionOperation::instance(),
            'FunctionActiveV2',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Wait until {@see self::getFunction()} reports the function as existing.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getFunction()
     */
    public function waitUntilFunctionExists(
        GetFunctionRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetFunctionOperation::instance(),
            'FunctionExists',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Waits for the function's LastUpdateStatus to be Successful. This waiter uses GetFunction API. This should be used
     * after function updates.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getFunction()
     */
    public function waitUntilFunctionUpdatedV2(
        GetFunctionRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetFunctionOperation::instance(),
            'FunctionUpdatedV2',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Returns the code signing configuration for the specified function.
     *
     * @throws CodeSigningConfigNotFoundException
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getFunctionCodeSigningConfig(
        GetFunctionCodeSigningConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetFunctionCodeSigningConfigResponse
    {
        /** @var GetFunctionCodeSigningConfigResponse */
        return $this->executeOperation(
            GetFunctionCodeSigningConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns details about the reserved concurrency configuration for a function. To set a concurrency limit for a
     * function, use PutFunctionConcurrency.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getFunctionConcurrency(
        GetFunctionConcurrencyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetFunctionConcurrencyResponse
    {
        /** @var GetFunctionConcurrencyResponse */
        return $this->executeOperation(
            GetFunctionConcurrencyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns the version-specific settings of a Lambda Event Function or version. The output includes only options that
     * can vary between versions of a function. To modify these settings, use UpdateFunctionConfiguration. To get all of a
     * function's details, including function-level settings, use GetFunction.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getFunctionConfiguration(
        GetFunctionConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): FunctionConfiguration
    {
        /** @var FunctionConfiguration */
        return $this->executeOperation(
            GetFunctionConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Waits for the function's State to be Active. This waiter uses GetFunctionConfiguration API. This should be used after
     * new function creation.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getFunctionConfiguration()
     */
    public function waitUntilFunctionActive(
        GetFunctionConfigurationRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetFunctionConfigurationOperation::instance(),
            'FunctionActive',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Waits for the function's LastUpdateStatus to be Successful. This waiter uses GetFunctionConfiguration API. This
     * should be used after function updates.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getFunctionConfiguration()
     */
    public function waitUntilFunctionUpdated(
        GetFunctionConfigurationRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetFunctionConfigurationOperation::instance(),
            'FunctionUpdated',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Waits for the published version's State to be Active. This waiter uses GetFunctionConfiguration API. This should be
     * used after new version is published.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getFunctionConfiguration()
     */
    public function waitUntilPublishedVersionActive(
        GetFunctionConfigurationRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetFunctionConfigurationOperation::instance(),
            'PublishedVersionActive',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Retrieves the configuration for asynchronous invocation for a function, version, or alias. To configure options for
     * asynchronous invocation, use PutFunctionEventInvokeConfig.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getFunctionEventInvokeConfig(
        GetFunctionEventInvokeConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): FunctionEventInvokeConfig
    {
        /** @var FunctionEventInvokeConfig */
        return $this->executeOperation(
            GetFunctionEventInvokeConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns your function's recursive loop detection configuration.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getFunctionRecursionConfig(
        GetFunctionRecursionConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetFunctionRecursionConfigResponse
    {
        /** @var GetFunctionRecursionConfigResponse */
        return $this->executeOperation(
            GetFunctionRecursionConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the scaling configuration for a Lambda Managed Instances function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getFunctionScalingConfig(
        GetFunctionScalingConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetFunctionScalingConfigResponse
    {
        /** @var GetFunctionScalingConfigResponse */
        return $this->executeOperation(
            GetFunctionScalingConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns details about a Lambda function URL.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getFunctionUrlConfig(
        GetFunctionUrlConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetFunctionUrlConfigResponse
    {
        /** @var GetFunctionUrlConfigResponse */
        return $this->executeOperation(
            GetFunctionUrlConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Gets information about an Lambda layer resource, including its state and description. To get information about a
     * version of the layer, use GetLayerVersion. If the layer name has versions but no layer resource, GetLayer returns
     * ResourceNotFoundException. To get information about those versions, use ListLayerVersions and GetLayerVersion.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getLayer(GetLayerRequest $input, ?RequestOverrideConfig $overrides = null): GetLayerResponse
    {
        /** @var GetLayerResponse */
        return $this->executeOperation(
            GetLayerOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Waits for the layer's State to be Active. This waiter uses GetLayer API. This should be used after new layer
     * creation.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getLayer()
     */
    public function waitUntilLayerActive(
        GetLayerRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetLayerOperation::instance(),
            'LayerActive',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Waits for the layer's LastUpdateStatus to be Successful. This waiter uses GetLayer API. This should be used after
     * layer updates.
     *
     * @param float $maxWaitTime Maximum total wait time in seconds.
     *
     * @return WaiterResult Terminal output or accepted error.
     * @throws WaiterFailureException If waiting does not succeed.
     * @throws \InvalidArgumentException If waiter timing is invalid.
     *
     * @see self::getLayer()
     */
    public function waitUntilLayerUpdated(
        GetLayerRequest $input,
        float $maxWaitTime,
        ?WaiterConfig $config = null
    ): WaiterResult
    {
        return $this->createWaiter(
            GetLayerOperation::instance(),
            'LayerUpdated',
            $config
        )->wait($input, $maxWaitTime);
    }

    /**
     * Returns information about a version of an Lambda layer, with a link to download the layer archive that's valid for 10
     * minutes.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getLayerVersion(
        GetLayerVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetLayerVersionResponse
    {
        /** @var GetLayerVersionResponse */
        return $this->executeOperation(
            GetLayerVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns information about a version of an Lambda layer, with a link to download the layer archive that's valid for 10
     * minutes.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getLayerVersionByArn(
        GetLayerVersionByArnRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetLayerVersionResponse
    {
        /** @var GetLayerVersionResponse */
        return $this->executeOperation(
            GetLayerVersionByArnOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns the permission policy for a version of an Lambda layer. For more information, see AddLayerVersionPermission.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getLayerVersionPolicy(
        GetLayerVersionPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetLayerVersionPolicyResponse
    {
        /** @var GetLayerVersionPolicyResponse */
        return $this->executeOperation(
            GetLayerVersionPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns the resource-based IAM policy for a function, version, or alias.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getPolicy(GetPolicyRequest $input, ?RequestOverrideConfig $overrides = null): GetPolicyResponse
    {
        /** @var GetPolicyResponse */
        return $this->executeOperation(
            GetPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the provisioned concurrency configuration for a function's alias or version.
     *
     * @throws InvalidParameterValueException
     * @throws ProvisionedConcurrencyConfigNotFoundException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getProvisionedConcurrencyConfig(
        GetProvisionedConcurrencyConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetProvisionedConcurrencyConfigResponse
    {
        /** @var GetProvisionedConcurrencyConfigResponse */
        return $this->executeOperation(
            GetProvisionedConcurrencyConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the resource-based policy attached to a Lambda resource.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getResourcePolicy(
        GetResourcePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetResourcePolicyResponse
    {
        /** @var GetResourcePolicyResponse */
        return $this->executeOperation(
            GetResourcePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the runtime management configuration for a function's version. If the runtime update mode is Manual, this
     * includes the ARN of the runtime version and the runtime update mode. If the runtime update mode is Auto or Function
     * update, this includes the runtime update mode and null is returned for the ARN. For more information, see Runtime
     * updates.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function getRuntimeManagementConfig(
        GetRuntimeManagementConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetRuntimeManagementConfigResponse
    {
        /** @var GetRuntimeManagementConfigResponse */
        return $this->executeOperation(
            GetRuntimeManagementConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Invokes a Lambda Event Function. You can invoke a function synchronously (and wait for the response), or
     * asynchronously. By default, Lambda invokes your function synchronously (i.e. theInvocationType is RequestResponse).
     * To invoke a function asynchronously, set InvocationType to Event. Lambda passes the ClientContext object to your
     * function for synchronous invocations only. For synchronous invocations, the maximum payload size is 6 MB. For
     * asynchronous invocations, the maximum payload size is 1 MB. For synchronous invocation, details about the function
     * response, including errors, are included in the response body and headers. For either invocation type, you can find
     * more information in the execution log and trace. When an error occurs, your function may be invoked multiple times.
     * Retry behavior varies by error type, client, event source, and invocation type. For example, if you invoke a function
     * asynchronously and it returns an error, Lambda executes the function up to two more times. For more information, see
     * Error handling and automatic retries in Lambda. For asynchronous invocation, Lambda adds events to a queue before
     * sending them to your function. If your function does not have enough capacity to keep up with the queue, events may
     * be lost. Occasionally, your function may receive the same event multiple times, even if no error occurs. To retain
     * events that were not processed, configure your function with a dead-letter queue. The status code in the API response
     * doesn't reflect function errors. Error codes are reserved for errors that prevent your function from executing, such
     * as permissions errors, quota errors, or issues with your function's code and configuration. For example, Lambda
     * returns TooManyRequestsException if running the function would cause you to exceed a concurrency limit at either the
     * account level (ConcurrentInvocationLimitExceeded) or function level
     * (ReservedFunctionConcurrentInvocationLimitExceeded). For functions with a long timeout, your client might disconnect
     * during synchronous invocation while it waits for a response. Configure your HTTP client, SDK, firewall, proxy, or
     * operating system to allow for long connections with timeout or keep-alive settings. Synchronous invocations can run
     * for up to 30 minutes. Set the read timeout of your client higher than the function timeout, and turn on TCP
     * keep-alive. This operation requires permission for the lambda:InvokeFunction action. For details on how to set up
     * permissions for cross-account invocations, see Granting function access to other accounts.
     *
     * @throws CodeArtifactUserDeletedException
     * @throws CodeArtifactUserFailedException
     * @throws CodeArtifactUserPendingException
     * @throws DurableExecutionAlreadyStartedException
     * @throws EC2AccessDeniedException
     * @throws EC2ThrottledException
     * @throws EC2UnexpectedException
     * @throws EFSIOException
     * @throws EFSMountConnectivityException
     * @throws EFSMountFailureException
     * @throws EFSMountTimeoutException
     * @throws ENILimitReachedException
     * @throws ENINotReadyException
     * @throws InvalidParameterValueException
     * @throws InvalidRequestContentException
     * @throws InvalidRuntimeException
     * @throws InvalidSecurityGroupIDException
     * @throws InvalidSubnetIDException
     * @throws InvalidZipFileException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ModeNotSupportedException
     * @throws NoPublishedVersionException
     * @throws RecursiveInvocationException
     * @throws RequestTooLargeException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ResourceNotReadyException
     * @throws RuntimeAliasDeletedException
     * @throws RuntimeVersionDeletedException
     * @throws S3FilesMountConnectivityException
     * @throws S3FilesMountFailureException
     * @throws S3FilesMountTimeoutException
     * @throws SerializedRequestEntityTooLargeException
     * @throws ServiceException
     * @throws ServiceQuotaExceededException
     * @throws SnapStartException
     * @throws SnapStartNotReadyException
     * @throws SnapStartRegenerationFailureException
     * @throws SnapStartTimeoutException
     * @throws SubnetIPAddressLimitReachedException
     * @throws TooManyRequestsException
     * @throws UnsupportedMediaTypeException
     * @throws LambdaException
     */
    public function invoke(InvocationRequest $input, ?RequestOverrideConfig $overrides = null): InvocationResponse
    {
        /** @var InvocationResponse */
        return $this->executeOperation(
            InvokeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * For asynchronous function invocation, use Invoke. Invokes a function asynchronously. The payload limit is 256KB. For
     * larger payloads, for up to 1MB, use Invoke. If you do use the InvokeAsync action, note that it doesn't support the
     * use of X-Ray active tracing. Trace ID is not propagated to the function, even if X-Ray active tracing is turned on.
     *
     * @throws EC2AccessDeniedException
     * @throws EC2ThrottledException
     * @throws EC2UnexpectedException
     * @throws EFSIOException
     * @throws EFSMountConnectivityException
     * @throws EFSMountFailureException
     * @throws EFSMountTimeoutException
     * @throws ENILimitReachedException
     * @throws InvalidRequestContentException
     * @throws InvalidRuntimeException
     * @throws InvalidSecurityGroupIDException
     * @throws InvalidSubnetIDException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ModeNotSupportedException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws S3FilesMountConnectivityException
     * @throws S3FilesMountFailureException
     * @throws S3FilesMountTimeoutException
     * @throws ServiceException
     * @throws ServiceQuotaExceededException
     * @throws SnapStartException
     * @throws SnapStartNotReadyException
     * @throws SnapStartRegenerationFailureException
     * @throws SnapStartTimeoutException
     * @throws SubnetIPAddressLimitReachedException
     * @throws LambdaException
     */
    public function invokeAsync(
        InvokeAsyncRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): InvokeAsyncResponse
    {
        /** @var InvokeAsyncResponse */
        return $this->executeOperation(
            InvokeAsyncOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Configure your Lambda Event Functions to stream response payloads back to clients. For more information, see
     * Configuring a Lambda function to stream responses. This operation requires permission for the lambda:InvokeFunction
     * action. For details on how to set up permissions for cross-account invocations, see Granting function access to other
     * accounts.
     *
     * @throws CodeArtifactUserDeletedException
     * @throws CodeArtifactUserFailedException
     * @throws CodeArtifactUserPendingException
     * @throws EC2AccessDeniedException
     * @throws EC2ThrottledException
     * @throws EC2UnexpectedException
     * @throws EFSIOException
     * @throws EFSMountConnectivityException
     * @throws EFSMountFailureException
     * @throws EFSMountTimeoutException
     * @throws ENILimitReachedException
     * @throws InvalidParameterValueException
     * @throws InvalidRequestContentException
     * @throws InvalidRuntimeException
     * @throws InvalidSecurityGroupIDException
     * @throws InvalidSubnetIDException
     * @throws InvalidZipFileException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws NoPublishedVersionException
     * @throws RecursiveInvocationException
     * @throws RequestTooLargeException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ResourceNotReadyException
     * @throws RuntimeAliasDeletedException
     * @throws RuntimeVersionDeletedException
     * @throws S3FilesMountConnectivityException
     * @throws S3FilesMountFailureException
     * @throws S3FilesMountTimeoutException
     * @throws SerializedRequestEntityTooLargeException
     * @throws ServiceException
     * @throws ServiceQuotaExceededException
     * @throws SnapStartException
     * @throws SnapStartNotReadyException
     * @throws SnapStartRegenerationFailureException
     * @throws SnapStartTimeoutException
     * @throws SubnetIPAddressLimitReachedException
     * @throws TooManyRequestsException
     * @throws UnsupportedMediaTypeException
     * @throws LambdaException
     */
    public function invokeWithResponseStream(
        InvokeWithResponseStreamRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): InvokeWithResponseStreamResponse
    {
        /** @var InvokeWithResponseStreamResponse */
        return $this->executeOperation(
            InvokeWithResponseStreamOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a list of aliases for a Lambda Event Function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listAliases(
        ListAliasesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListAliasesResponse
    {
        /** @var ListAliasesResponse */
        return $this->executeOperation(
            ListAliasesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listAliases()}.
     *
     * @return ItemPaginator<ListAliasesResponse>
     */
    public function listAliasesPaginated(ListAliasesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListAliasesOperation::instance(),
            $input,
            ListAliasesResponse::class
        );
    }

    /**
     * Returns a list of capacity providers in your account.
     *
     * @throws InvalidParameterValueException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listCapacityProviders(
        ?ListCapacityProvidersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListCapacityProvidersResponse
    {
        /** @var ListCapacityProvidersResponse */
        return $this->executeOperation(
            ListCapacityProvidersOperation::instance(),
            $input ?? new ListCapacityProvidersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listCapacityProviders()}.
     *
     * @return ItemPaginator<ListCapacityProvidersResponse>
     */
    public function listCapacityProvidersPaginated(?ListCapacityProvidersRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListCapacityProvidersOperation::instance(),
            $input ?? new ListCapacityProvidersRequest(),
            ListCapacityProvidersResponse::class
        );
    }

    /**
     * Returns a list of code signing configurations. A request returns up to 10,000 configurations per call. You can use
     * the MaxItems parameter to return fewer configurations per call.
     *
     * @throws InvalidParameterValueException
     * @throws ServiceException
     * @throws LambdaException
     */
    public function listCodeSigningConfigs(
        ?ListCodeSigningConfigsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListCodeSigningConfigsResponse
    {
        /** @var ListCodeSigningConfigsResponse */
        return $this->executeOperation(
            ListCodeSigningConfigsOperation::instance(),
            $input ?? new ListCodeSigningConfigsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listCodeSigningConfigs()}.
     *
     * @return ItemPaginator<ListCodeSigningConfigsResponse>
     */
    public function listCodeSigningConfigsPaginated(?ListCodeSigningConfigsRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListCodeSigningConfigsOperation::instance(),
            $input ?? new ListCodeSigningConfigsRequest(),
            ListCodeSigningConfigsResponse::class
        );
    }

    /**
     * Returns the jobs for a Lambda durable function, newest first. You can filter the results by job status, job type, and
     * whether the job is a dry run. If you specify a version in FunctionName or Qualifier, this operation returns only the
     * jobs that you started for that version, not jobs that cover all versions. If you don't specify a version, this
     * operation returns every job for the function. A job that you just started might not appear right away. To get a job
     * by ID, call GetDurableExecutionJob. For more information, see Tracking jobs.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listDurableExecutionJobs(
        ListDurableExecutionJobsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListDurableExecutionJobsResponse
    {
        /** @var ListDurableExecutionJobsResponse */
        return $this->executeOperation(
            ListDurableExecutionJobsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listDurableExecutionJobs()}.
     *
     * @return ItemPaginator<ListDurableExecutionJobsResponse>
     */
    public function listDurableExecutionJobsPaginated(ListDurableExecutionJobsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListDurableExecutionJobsOperation::instance(),
            $input,
            ListDurableExecutionJobsResponse::class
        );
    }

    /**
     * Returns a list of durable executions for a specified Lambda function. You can filter the results by execution name,
     * status, and start time range. This API supports pagination for large result sets.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listDurableExecutionsByFunction(
        ListDurableExecutionsByFunctionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListDurableExecutionsByFunctionResponse
    {
        /** @var ListDurableExecutionsByFunctionResponse */
        return $this->executeOperation(
            ListDurableExecutionsByFunctionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listDurableExecutionsByFunction()}.
     *
     * @return ItemPaginator<ListDurableExecutionsByFunctionResponse>
     */
    public function listDurableExecutionsByFunctionPaginated(
        ListDurableExecutionsByFunctionRequest $input
    ): ItemPaginator
    {
        return $this->createItemPaginator(
            ListDurableExecutionsByFunctionOperation::instance(),
            $input,
            ListDurableExecutionsByFunctionResponse::class
        );
    }

    /**
     * Lists event source mappings. Specify an EventSourceArn to show only event source mappings for a single event source.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listEventSourceMappings(
        ?ListEventSourceMappingsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListEventSourceMappingsResponse
    {
        /** @var ListEventSourceMappingsResponse */
        return $this->executeOperation(
            ListEventSourceMappingsOperation::instance(),
            $input ?? new ListEventSourceMappingsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listEventSourceMappings()}.
     *
     * @return ItemPaginator<ListEventSourceMappingsResponse>
     */
    public function listEventSourceMappingsPaginated(?ListEventSourceMappingsRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListEventSourceMappingsOperation::instance(),
            $input ?? new ListEventSourceMappingsRequest(),
            ListEventSourceMappingsResponse::class
        );
    }

    /**
     * Retrieves a list of configurations for asynchronous invocation for a Lambda Event Function. To retrieve more
     * configurations, use the Marker parameter. To configure options for asynchronous invocation, use
     * PutFunctionEventInvokeConfig.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listFunctionEventInvokeConfigs(
        ListFunctionEventInvokeConfigsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListFunctionEventInvokeConfigsResponse
    {
        /** @var ListFunctionEventInvokeConfigsResponse */
        return $this->executeOperation(
            ListFunctionEventInvokeConfigsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listFunctionEventInvokeConfigs()}.
     *
     * @return ItemPaginator<ListFunctionEventInvokeConfigsResponse>
     */
    public function listFunctionEventInvokeConfigsPaginated(ListFunctionEventInvokeConfigsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListFunctionEventInvokeConfigsOperation::instance(),
            $input,
            ListFunctionEventInvokeConfigsResponse::class
        );
    }

    /**
     * Returns a list of Lambda function URLs for the specified function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listFunctionUrlConfigs(
        ListFunctionUrlConfigsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListFunctionUrlConfigsResponse
    {
        /** @var ListFunctionUrlConfigsResponse */
        return $this->executeOperation(
            ListFunctionUrlConfigsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listFunctionUrlConfigs()}.
     *
     * @return ItemPaginator<ListFunctionUrlConfigsResponse>
     */
    public function listFunctionUrlConfigsPaginated(ListFunctionUrlConfigsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListFunctionUrlConfigsOperation::instance(),
            $input,
            ListFunctionUrlConfigsResponse::class
        );
    }

    /**
     * Returns a list of function versions that are configured to use a specific capacity provider.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listFunctionVersionsByCapacityProvider(
        ListFunctionVersionsByCapacityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListFunctionVersionsByCapacityProviderResponse
    {
        /** @var ListFunctionVersionsByCapacityProviderResponse */
        return $this->executeOperation(
            ListFunctionVersionsByCapacityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listFunctionVersionsByCapacityProvider()}.
     *
     * @return ItemPaginator<ListFunctionVersionsByCapacityProviderResponse>
     */
    public function listFunctionVersionsByCapacityProviderPaginated(
        ListFunctionVersionsByCapacityProviderRequest $input
    ): ItemPaginator
    {
        return $this->createItemPaginator(
            ListFunctionVersionsByCapacityProviderOperation::instance(),
            $input,
            ListFunctionVersionsByCapacityProviderResponse::class
        );
    }

    /**
     * Returns a list of Lambda Event Functions, with the version-specific configuration of each. Lambda returns up to 50
     * functions per call. Set FunctionVersion to ALL to include all published versions of each function in addition to the
     * unpublished version. The ListFunctions operation returns a subset of the FunctionConfiguration fields. To get the
     * additional fields (State, StateReasonCode, StateReason, LastUpdateStatus, LastUpdateStatusReason,
     * LastUpdateStatusReasonCode, RuntimeVersionConfig) for a function or version, use GetFunction.
     *
     * @throws InvalidParameterValueException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listFunctions(
        ?ListFunctionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListFunctionsResponse
    {
        /** @var ListFunctionsResponse */
        return $this->executeOperation(
            ListFunctionsOperation::instance(),
            $input ?? new ListFunctionsRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listFunctions()}.
     *
     * @return ItemPaginator<ListFunctionsResponse>
     */
    public function listFunctionsPaginated(?ListFunctionsRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListFunctionsOperation::instance(),
            $input ?? new ListFunctionsRequest(),
            ListFunctionsResponse::class
        );
    }

    /**
     * List the functions that use the specified code signing configuration. You can use this method prior to deleting a
     * code signing configuration, to verify that no functions are using it.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws LambdaException
     */
    public function listFunctionsByCodeSigningConfig(
        ListFunctionsByCodeSigningConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListFunctionsByCodeSigningConfigResponse
    {
        /** @var ListFunctionsByCodeSigningConfigResponse */
        return $this->executeOperation(
            ListFunctionsByCodeSigningConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listFunctionsByCodeSigningConfig()}.
     *
     * @return ItemPaginator<ListFunctionsByCodeSigningConfigResponse>
     */
    public function listFunctionsByCodeSigningConfigPaginated(
        ListFunctionsByCodeSigningConfigRequest $input
    ): ItemPaginator
    {
        return $this->createItemPaginator(
            ListFunctionsByCodeSigningConfigOperation::instance(),
            $input,
            ListFunctionsByCodeSigningConfigResponse::class
        );
    }

    /**
     * Lists the versions of an Lambda layer. Versions that have been deleted aren't listed. Specify a runtime identifier to
     * list only versions that indicate that they're compatible with that runtime. Specify a compatible architecture to
     * include only layer versions that are compatible with that architecture.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listLayerVersions(
        ListLayerVersionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListLayerVersionsResponse
    {
        /** @var ListLayerVersionsResponse */
        return $this->executeOperation(
            ListLayerVersionsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listLayerVersions()}.
     *
     * @return ItemPaginator<ListLayerVersionsResponse>
     */
    public function listLayerVersionsPaginated(ListLayerVersionsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListLayerVersionsOperation::instance(),
            $input,
            ListLayerVersionsResponse::class
        );
    }

    /**
     * Lists Lambda layers and shows information about the latest version of each. Specify a runtime identifier to list only
     * layers that indicate that they're compatible with that runtime. Specify a compatible architecture to include only
     * layers that are compatible with that instruction set architecture.
     *
     * @throws InvalidParameterValueException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listLayers(
        ?ListLayersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListLayersResponse
    {
        /** @var ListLayersResponse */
        return $this->executeOperation(
            ListLayersOperation::instance(),
            $input ?? new ListLayersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listLayers()}.
     *
     * @return ItemPaginator<ListLayersResponse>
     */
    public function listLayersPaginated(?ListLayersRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListLayersOperation::instance(),
            $input ?? new ListLayersRequest(),
            ListLayersResponse::class
        );
    }

    /**
     * Retrieves a list of provisioned concurrency configurations for a function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listProvisionedConcurrencyConfigs(
        ListProvisionedConcurrencyConfigsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListProvisionedConcurrencyConfigsResponse
    {
        /** @var ListProvisionedConcurrencyConfigsResponse */
        return $this->executeOperation(
            ListProvisionedConcurrencyConfigsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listProvisionedConcurrencyConfigs()}.
     *
     * @return ItemPaginator<ListProvisionedConcurrencyConfigsResponse>
     */
    public function listProvisionedConcurrencyConfigsPaginated(
        ListProvisionedConcurrencyConfigsRequest $input
    ): ItemPaginator
    {
        return $this->createItemPaginator(
            ListProvisionedConcurrencyConfigsOperation::instance(),
            $input,
            ListProvisionedConcurrencyConfigsResponse::class
        );
    }

    /**
     * Returns the tags of a function, event source mapping, code signing configuration, capacity provider, network
     * connector, customer-managed runtime, or layer. You can also view function tags with GetFunction.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listTags(ListTagsRequest $input, ?RequestOverrideConfig $overrides = null): ListTagsResponse
    {
        /** @var ListTagsResponse */
        return $this->executeOperation(
            ListTagsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a list of versions of a Lambda Event Function, with the version-specific configuration of each. Lambda
     * returns up to 50 versions per call.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function listVersionsByFunction(
        ListVersionsByFunctionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListVersionsByFunctionResponse
    {
        /** @var ListVersionsByFunctionResponse */
        return $this->executeOperation(
            ListVersionsByFunctionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listVersionsByFunction()}.
     *
     * @return ItemPaginator<ListVersionsByFunctionResponse>
     */
    public function listVersionsByFunctionPaginated(ListVersionsByFunctionRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListVersionsByFunctionOperation::instance(),
            $input,
            ListVersionsByFunctionResponse::class
        );
    }

    /**
     * Pauses a running durable execution. While an execution is paused, Lambda doesn't invoke your function, but pending
     * operations such as waits and callbacks continue to complete. If an invocation is in progress, the execution status
     * changes to PAUSING until the invocation reaches its next checkpoint, and then changes to PAUSED. This operation
     * returns a successful response while the execution status is still RUNNING, and the status changes when Lambda
     * processes the request. For more information about pausing executions, see Pausing and resuming durable executions.
     *
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws ServiceQuotaExceededException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function pauseDurableExecution(
        PauseDurableExecutionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PauseDurableExecutionResponse
    {
        /** @var PauseDurableExecutionResponse */
        return $this->executeOperation(
            PauseDurableExecutionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an Lambda layer from a ZIP archive. Each time you call PublishLayerVersion with the same layer name, a new
     * version is created. Add layers to your function with CreateFunction or UpdateFunctionConfiguration.
     *
     * @throws CodeStorageExceededException
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function publishLayerVersion(
        PublishLayerVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PublishLayerVersionResponse
    {
        /** @var PublishLayerVersionResponse */
        return $this->executeOperation(
            PublishLayerVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a version from the current code and configuration of a Lambda Event Function. Use versions to create a
     * snapshot of your function code and configuration that doesn't change. Lambda doesn't publish a version if the
     * function's configuration and code haven't changed since the last version. Use UpdateFunctionCode or
     * UpdateFunctionConfiguration to update the function before publishing a version. Clients can invoke versions directly
     * or with an alias. To create an alias, use CreateAlias.
     *
     * @throws CodeStorageExceededException
     * @throws FunctionVersionsPerCapacityProviderLimitExceededException
     * @throws InvalidParameterValueException
     * @throws PreconditionFailedException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function publishVersion(
        PublishVersionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): FunctionConfiguration
    {
        /** @var FunctionConfiguration */
        return $this->executeOperation(
            PublishVersionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Update the code signing configuration for the function. Changes to the code signing configuration take effect the
     * next time a user tries to deploy a code package to the function.
     *
     * @throws CodeSigningConfigNotFoundException
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function putFunctionCodeSigningConfig(
        PutFunctionCodeSigningConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutFunctionCodeSigningConfigResponse
    {
        /** @var PutFunctionCodeSigningConfigResponse */
        return $this->executeOperation(
            PutFunctionCodeSigningConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the maximum number of simultaneous executions for a Lambda Event Function, and reserves capacity for that
     * concurrency level. Concurrency settings apply to the function as a whole, including all published versions and the
     * unpublished version. Reserving concurrency both ensures that your function has capacity to process the specified
     * number of events simultaneously, and prevents it from scaling beyond that level. Use GetFunction to see the current
     * setting for a function. Use GetAccountSettings to see your Regional concurrency limit. You can reserve concurrency
     * for as many functions as you like, as long as you leave at least 100 simultaneous executions unreserved for functions
     * that aren't configured with a per-function limit. For more information, see Lambda function scaling.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function putFunctionConcurrency(
        PutFunctionConcurrencyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Concurrency
    {
        /** @var Concurrency */
        return $this->executeOperation(
            PutFunctionConcurrencyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Configures options for asynchronous invocation on a function, version, or alias. If a configuration already exists
     * for a function, version, or alias, this operation overwrites it. If you exclude any settings, they are removed. To
     * set one option without affecting existing settings for other options, use UpdateFunctionEventInvokeConfig. By
     * default, Lambda retries an asynchronous invocation twice if the function returns an error. It retains events in a
     * queue for up to six hours. When an event fails all processing attempts or stays in the asynchronous invocation queue
     * for too long, Lambda discards it. To retain discarded events, configure a dead-letter queue with
     * UpdateFunctionConfiguration. To send an invocation record to a queue, topic, S3 bucket, function, or event bus,
     * specify a destination. You can configure separate destinations for successful invocations (on-success) and events
     * that fail all processing attempts (on-failure). You can configure destinations in addition to or instead of a
     * dead-letter queue. S3 buckets are supported only for on-failure destinations. To retain records of successful
     * invocations, use another destination type.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function putFunctionEventInvokeConfig(
        PutFunctionEventInvokeConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): FunctionEventInvokeConfig
    {
        /** @var FunctionEventInvokeConfig */
        return $this->executeOperation(
            PutFunctionEventInvokeConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the recursive loop detection configuration for a Lambda Event Function. When you configure a Lambda function to
     * output to the same service or resource that invokes the function, it's possible to create an infinite recursive loop.
     * For example, a Lambda function might write a message to an Amazon Simple Queue Service (Amazon SQS) queue, which then
     * invokes the same function. This invocation causes the function to write another message to the queue, which in turn
     * invokes the function again. Lambda can detect certain types of recursive loops shortly after they occur. When Lambda
     * detects a recursive loop and your function's recursive loop detection configuration is set to Terminate, it stops
     * your function being invoked and notifies you.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function putFunctionRecursionConfig(
        PutFunctionRecursionConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutFunctionRecursionConfigResponse
    {
        /** @var PutFunctionRecursionConfigResponse */
        return $this->executeOperation(
            PutFunctionRecursionConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the scaling configuration for a Lambda Managed Instances function. The scaling configuration defines the minimum
     * and maximum number of execution environments that can be provisioned for the function, allowing you to control
     * scaling behavior and resource allocation.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function putFunctionScalingConfig(
        PutFunctionScalingConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutFunctionScalingConfigResponse
    {
        /** @var PutFunctionScalingConfigResponse */
        return $this->executeOperation(
            PutFunctionScalingConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds a provisioned concurrency configuration to a function's alias or version.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function putProvisionedConcurrencyConfig(
        PutProvisionedConcurrencyConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutProvisionedConcurrencyConfigResponse
    {
        /** @var PutProvisionedConcurrencyConfigResponse */
        return $this->executeOperation(
            PutProvisionedConcurrencyConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds a resource-based policy to a Lambda resource. Resource-based policies grant access to other Amazon Web Services
     * accounts, organizations, or services. Resource-based policies apply to a single Lambda resource (for example, a
     * function, function version, or function alias). This operation replaces any existing policy on the Lambda resource.
     * If you previously added permissions using the AddPermission operation, the new policy overwrites those permissions.
     *
     * @throws InvalidParameterValueException
     * @throws PolicyLengthExceededException
     * @throws PreconditionFailedException
     * @throws PublicPolicyException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function putResourcePolicy(
        PutResourcePolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutResourcePolicyResponse
    {
        /** @var PutResourcePolicyResponse */
        return $this->executeOperation(
            PutResourcePolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the runtime management configuration for a function's version. For more information, see Runtime updates.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function putRuntimeManagementConfig(
        PutRuntimeManagementConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutRuntimeManagementConfigResponse
    {
        /** @var PutRuntimeManagementConfigResponse */
        return $this->executeOperation(
            PutRuntimeManagementConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes a statement from the permissions policy for a version of an Lambda layer. For more information, see
     * AddLayerVersionPermission.
     *
     * @throws InvalidParameterValueException
     * @throws PreconditionFailedException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function removeLayerVersionPermission(
        RemoveLayerVersionPermissionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            RemoveLayerVersionPermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Revokes function-use permission from an Amazon Web Services service or another Amazon Web Services account. You can
     * get the ID of the statement from the output of GetPolicy.
     *
     * @throws InvalidParameterValueException
     * @throws PreconditionFailedException
     * @throws PublicPolicyException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function removePermission(RemovePermissionRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            RemovePermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Resumes a paused durable execution. If the pause interrupted an invocation, or an operation completed while the
     * execution was paused, Lambda invokes your function. Otherwise, the execution continues to wait for its pending
     * operations. If the execution status is PAUSING, this operation cancels the pause, and the in-progress invocation
     * continues. This operation returns a successful response while the execution status is still PAUSED or PAUSING, and
     * the status changes to RUNNING when Lambda processes the request. For more information about resuming executions, see
     * Pausing and resuming durable executions.
     *
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function resumeDurableExecution(
        ResumeDurableExecutionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ResumeDurableExecutionResponse
    {
        /** @var ResumeDurableExecutionResponse */
        return $this->executeOperation(
            ResumeDurableExecutionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sends a failure response for a callback operation in a durable execution. Use this API when an external system cannot
     * complete a callback operation successfully.
     *
     * @throws CallbackTimeoutException
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function sendDurableExecutionCallbackFailure(
        SendDurableExecutionCallbackFailureRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SendDurableExecutionCallbackFailureResponse
    {
        /** @var SendDurableExecutionCallbackFailureResponse */
        return $this->executeOperation(
            SendDurableExecutionCallbackFailureOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sends a heartbeat signal for a long-running callback operation to prevent timeout. Use this API to extend the
     * callback timeout period while the external operation is still in progress.
     *
     * @throws CallbackTimeoutException
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function sendDurableExecutionCallbackHeartbeat(
        SendDurableExecutionCallbackHeartbeatRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SendDurableExecutionCallbackHeartbeatResponse
    {
        /** @var SendDurableExecutionCallbackHeartbeatResponse */
        return $this->executeOperation(
            SendDurableExecutionCallbackHeartbeatOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sends a successful completion response for a callback operation in a durable execution. Use this API when an external
     * system has successfully completed a callback operation.
     *
     * @throws CallbackTimeoutException
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function sendDurableExecutionCallbackSuccess(
        SendDurableExecutionCallbackSuccessRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SendDurableExecutionCallbackSuccessResponse
    {
        /** @var SendDurableExecutionCallbackSuccessResponse */
        return $this->executeOperation(
            SendDurableExecutionCallbackSuccessOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Stops a running or paused durable execution. The execution transitions to STOPPED status and cannot be resumed. Any
     * in-progress operations are terminated.
     *
     * @throws InvalidParameterValueException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function stopDurableExecution(
        StopDurableExecutionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StopDurableExecutionResponse
    {
        /** @var StopDurableExecutionResponse */
        return $this->executeOperation(
            StopDurableExecutionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Starts a durable execution job that stops the durable executions of a Lambda durable function that match the filters.
     * Stopped executions change to STOPPED and can't be resumed. You get a job ID back right away. To track the job, call
     * GetDurableExecutionJob, and to stop it, call CancelDurableExecutionJob. To use this operation, you must also have
     * permission for lambda:StopDurableExecution on the function's durable executions, because the job stops each execution
     * by calling StopDurableExecution as you. If a stop request is denied or fails with an error that can't be retried, the
     * job fails, and FailureReason says why. Executions that the job already stopped stay stopped. For more information,
     * see Permissions for durable execution jobs. The job can miss an execution that changes status while the job runs, or
     * one that started shortly before the job and isn't listed yet. If matching executions remain after the job finishes,
     * start another job. A function version can have one active job (status IN_PROGRESS or CANCELLING), and a job that
     * covers all versions blocks every other job for the function. A conflicting request returns a
     * ResourceConflictException. An account can have up to 5 active jobs in each Amazon Web Services Region. Beyond that,
     * this operation returns a TooManyRequestsException with the reason ConcurrentJobLimitExceeded. Wait for a job to
     * finish, or cancel one, before you start another. For more information, see Stop job limits. For more information, see
     * Stopping executions in bulk.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function stopDurableExecutionsByFunction(
        StopDurableExecutionsByFunctionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StopDurableExecutionsByFunctionResponse
    {
        /** @var StopDurableExecutionsByFunctionResponse */
        return $this->executeOperation(
            StopDurableExecutionsByFunctionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds tags to a function, event source mapping, code signing configuration, capacity provider, network connector,
     * customer-managed runtime, or layer.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function tagResource(TagResourceRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            TagResourceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes tags from a function, event source mapping, code signing configuration, capacity provider, network connector,
     * customer-managed runtime, or layer.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function untagResource(UntagResourceRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UntagResourceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the configuration of a Lambda Event Function alias.
     *
     * @throws InvalidParameterValueException
     * @throws PreconditionFailedException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function updateAlias(UpdateAliasRequest $input, ?RequestOverrideConfig $overrides = null): AliasConfiguration
    {
        /** @var AliasConfiguration */
        return $this->executeOperation(
            UpdateAliasOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the configuration of an existing capacity provider.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function updateCapacityProvider(
        UpdateCapacityProviderRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateCapacityProviderResponse
    {
        /** @var UpdateCapacityProviderResponse */
        return $this->executeOperation(
            UpdateCapacityProviderOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Update the code signing configuration. Changes to the code signing configuration take effect the next time a user
     * tries to deploy a code package to the function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws LambdaException
     */
    public function updateCodeSigningConfig(
        UpdateCodeSigningConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateCodeSigningConfigResponse
    {
        /** @var UpdateCodeSigningConfigResponse */
        return $this->executeOperation(
            UpdateCodeSigningConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates an event source mapping. You can change the function that Lambda invokes, or pause invocation and resume
     * later from the same location. For details about how to configure different event sources, see the following topics.
     * Amazon DynamoDB Streams Amazon Kinesis Amazon SQS Amazon MQ and RabbitMQ Amazon MSK Apache Kafka Amazon DocumentDB
     * The following error handling options are available for stream sources (DynamoDB, Kinesis, Amazon MSK, and
     * self-managed Apache Kafka): BisectBatchOnFunctionError – If the function returns an error, split the batch in two
     * and retry. MaximumRecordAgeInSeconds – Discard records older than the specified age. The default value is infinite
     * (-1). When set to infinite (-1), failed records are retried until the record expires MaximumRetryAttempts – Discard
     * records after the specified number of retries. The default value is infinite (-1). When set to infinite (-1), failed
     * records are retried until the record expires. OnFailure – Send discarded records to an Amazon SQS queue, Amazon SNS
     * topic, Kafka topic, or Amazon S3 bucket. For more information, see Adding a destination. The following option is
     * available only for DynamoDB and Kinesis event sources: ParallelizationFactor – Process multiple batches from each
     * shard concurrently. For information about which configuration parameters apply to each event source, see the
     * following topics. Amazon DynamoDB Streams Amazon Kinesis Amazon SQS Amazon MQ and RabbitMQ Amazon MSK Apache Kafka
     * Amazon DocumentDB
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceInUseException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function updateEventSourceMapping(
        UpdateEventSourceMappingRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): EventSourceMappingConfiguration
    {
        /** @var EventSourceMappingConfiguration */
        return $this->executeOperation(
            UpdateEventSourceMappingOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates a Lambda Event Function's code. If code signing is enabled for the function, the code package must be signed
     * by a trusted publisher. For more information, see Configuring code signing for Lambda. If the function's package type
     * is Image, then you must specify the code package in ImageUri as the URI of a container image in the Amazon ECR
     * registry. If the function's package type is Zip, then you must specify the deployment package as a .zip file archive.
     * Enter the Amazon S3 bucket and key of the code .zip file location. You can also provide the function code inline
     * using the ZipFile field. The code in the deployment package must be compatible with the target instruction set
     * architecture of the function (x86-64 or arm64). The function's code is locked when you publish a version. You can't
     * modify the code of a published version, only the unpublished version. For a function defined as a container image,
     * Lambda resolves the image tag to an image digest. In Amazon ECR, if you update the image tag to a new image, Lambda
     * does not automatically update the function.
     *
     * @throws CodeSigningConfigNotFoundException
     * @throws CodeStorageExceededException
     * @throws CodeVerificationFailedException
     * @throws InvalidCodeSignatureException
     * @throws InvalidParameterValueException
     * @throws PreconditionFailedException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function updateFunctionCode(
        UpdateFunctionCodeRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): FunctionConfiguration
    {
        /** @var FunctionConfiguration */
        return $this->executeOperation(
            UpdateFunctionCodeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Modifies the version-specific settings of a Lambda Event Function. When you update a function, Lambda provisions an
     * instance of the function and its supporting resources. If your function connects to a VPC, this process can take a
     * minute. During this time, you can't modify the function, but you can still invoke it. The LastUpdateStatus,
     * LastUpdateStatusReason, and LastUpdateStatusReasonCode fields in the response from GetFunctionConfiguration indicate
     * when the update is complete and the function is processing events with the new configuration. For more information,
     * see Lambda function states. These settings can vary between versions of a function and are locked when you publish a
     * version. You can't modify the configuration of a published version, only the unpublished version. To configure
     * function concurrency, use PutFunctionConcurrency. To grant invoke permissions to an Amazon Web Services account or
     * Amazon Web Services service, use AddPermission.
     *
     * @throws CodeSigningConfigNotFoundException
     * @throws CodeVerificationFailedException
     * @throws InvalidCodeSignatureException
     * @throws InvalidParameterValueException
     * @throws PreconditionFailedException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function updateFunctionConfiguration(
        UpdateFunctionConfigurationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): FunctionConfiguration
    {
        /** @var FunctionConfiguration */
        return $this->executeOperation(
            UpdateFunctionConfigurationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the configuration for asynchronous invocation for a function, version, or alias. To configure options for
     * asynchronous invocation, use PutFunctionEventInvokeConfig.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function updateFunctionEventInvokeConfig(
        UpdateFunctionEventInvokeConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): FunctionEventInvokeConfig
    {
        /** @var FunctionEventInvokeConfig */
        return $this->executeOperation(
            UpdateFunctionEventInvokeConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the configuration for a function URL of a Lambda Event Function.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function updateFunctionUrlConfig(
        UpdateFunctionUrlConfigRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateFunctionUrlConfigResponse
    {
        /** @var UpdateFunctionUrlConfigResponse */
        return $this->executeOperation(
            UpdateFunctionUrlConfigOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Updates the description of an Lambda layer resource. The layer must be in the Active state. To change the layer's
     * tags, use TagResource. The layer's LastUpdateStatus is InProgress until the update finishes. Use GetLayer to check
     * when the LastUpdateStatus is Successful.
     *
     * @throws InvalidParameterValueException
     * @throws ResourceConflictException
     * @throws ResourceNotFoundException
     * @throws ServiceException
     * @throws TooManyRequestsException
     * @throws LambdaException
     */
    public function updateLayer(
        UpdateLayerRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateLayerResponse
    {
        /** @var UpdateLayerResponse */
        return $this->executeOperation(
            UpdateLayerOperation::instance(),
            $input,
            $overrides
        );
    }
}
