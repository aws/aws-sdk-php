<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Lambda;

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
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\GeneratedServiceTrait;
use Smithy\Core\Shape\ServiceInterface;
use Smithy\Core\Shape\ShapeType;

/**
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
final class LambdaService implements ServiceInterface
{
    use GeneratedServiceTrait;

    private static ?Schema $SCHEMA = null;

    public static function name(): string
    {
        return 'Lambda';
    }

    public static function id(): string
    {
        return 'com.amazonaws.lambda#AWSGirApiService';
    }

    public static function version(): string
    {
        return '2015-03-31';
    }

    /**
     * Get the service shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.lambda#AWSGirApiService',
            type: ShapeType::Service,
            traitsById: [
                'aws.api#service' => ['sdkId' => 'Lambda', 'arnNamespace' => 'lambda', 'cloudFormationName' => 'Lambda', 'cloudTrailEventSource' => 'lambda.amazonaws.com', 'endpointPrefix' => 'lambda'],
                'aws.api#tagEnabled' => ['disableDefaultOperations' => true],
                'aws.auth#sigv4' => ['name' => 'lambda'],
                'aws.iam#defineConditionKeys' => ['lambda:VpcIds' => ['type' => 'String', 'documentation' => 'Filters access by the ID of the VPC configured for the AWS Lambda function', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'lambda:SubnetIds' => ['type' => 'ArrayOfString', 'documentation' => 'Filters access by the ID of subnets configured for the AWS Lambda function', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'lambda:Layer' => ['type' => 'ArrayOfString', 'documentation' => 'Filters access by the ARN of a version of an AWS Lambda layer', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'lambda:EventSourceToken' => ['type' => 'String', 'documentation' => 'Filters access by the ID from a non-AWS event source configured for the AWS Lambda function', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'lambda:FunctionUrlAuthType' => ['type' => 'String', 'documentation' => 'Filters access by authorization type specified in request. Available during CreateFunctionUrlConfig, UpdateFunctionUrlConfig, DeleteFunctionUrlConfig, GetFunctionUrlConfig, ListFunctionUrlConfig, AddPermission and RemovePermission operations', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'aws:RequestTag/${TagKey}' => ['type' => 'String', 'documentation' => 'Filters access by the tags that are passed in the request', 'externalDocumentation' => '${DocHomeURL}/IAM/latest/UserGuide/reference_policies_condition-keys.html#condition-keys-requesttag', 'required' => false], 'aws:ResourceTag/${TagKey}' => ['type' => 'String', 'documentation' => 'Filters access by the tags associated with the resource', 'externalDocumentation' => '${DocHomeURL}/IAM/latest/UserGuide/reference_policies_condition-keys.html#condition-keys-resourcetag', 'required' => false], 'lambda:CodeSigningConfigArn' => ['type' => 'ARN', 'documentation' => 'Filters access by the ARN of an AWS Lambda code signing config', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'lambda:FunctionArn' => ['type' => 'ARN', 'documentation' => 'Filters access by the ARN of an AWS Lambda function', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'aws:TagKeys' => ['type' => 'ArrayOfString', 'documentation' => 'Filters access by the tag keys that are passed in the request', 'externalDocumentation' => '${DocHomeURL}/IAM/latest/UserGuide/reference_policies_condition-keys.html#condition-keys-tagkeys', 'required' => false], 'lambda:SourceFunctionArn' => ['type' => 'ARN', 'documentation' => 'Filters access by the ARN of the AWS Lambda function from which the request originated', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'lambda:SecurityGroupIds' => ['type' => 'ArrayOfString', 'documentation' => 'Filters access by the ID of security groups configured for the AWS Lambda function', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'lambda:Principal' => ['type' => 'String', 'documentation' => 'Filters access by restricting the AWS service or account that can invoke a function', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false], 'lambda:ExecutionStatuses' => ['type' => 'ArrayOfString', 'documentation' => 'Filters access by the statuses of the AWS Lambda durable executions specified in the request. Available during StopDurableExecutionsByFunction operation', 'relativeDocumentation' => 'lambda-api-permissions-ref.html', 'required' => false]],
                'aws.iam#disableConditionKeyInference' => [],
                'aws.iam#supportedPrincipalTypes' => ['Root', 'IAMUser', 'IAMRole', 'FederatedUser'],
                'aws.protocols#restJson1' => [],
                'smithy.api#documentation' => '<fullname>Lambda</fullname> <p> <b>Overview</b> </p> <p>Lambda is a compute service that lets you run code without provisioning or managing servers. Lambda runs your code on a high-availability compute infrastructure and performs all of the administration of the compute resources, including server and operating system maintenance, capacity provisioning and automatic scaling, code monitoring and logging. With Lambda, you can run code for virtually any type of application or backend service. For more information about the Lambda service, see <a href="https://docs.aws.amazon.com/lambda/latest/dg/welcome.html">What is Lambda</a> in the <b>Lambda Developer Guide</b>.</p> <p>Lambda Event Functions, previously known as Lambda functions, run your code in response to events and API calls. In the Lambda API, the Amazon Web Services SDKs, and the CLI, Event Functions are still called <i>functions</i>, for example in <code>CreateFunction</code> and <code>Invoke</code>. You don\'t need to change any existing code.</p> <p>The <i>Lambda API Reference</i> provides information about each of the API methods for Lambda Event Functions, including details about the parameters in each API request and response.</p> <p/> <p>You can use Software Development Kits (SDKs), Integrated Development Environment (IDE) Toolkits, and command line tools to access the API. For installation instructions, see <a href="http://aws.amazon.com/tools/">Tools for Amazon Web Services</a>. </p> <p>For a list of Region-specific endpoints that Lambda supports, see <a href="https://docs.aws.amazon.com/general/latest/gr/lambda-service.html">Lambda endpoints and quotas </a> in the <i>Amazon Web Services General Reference.</i>. </p> <p>When making the API calls, you will need to authenticate your request by providing a signature. Lambda supports signature version 4. For more information, see <a href="https://docs.aws.amazon.com/general/latest/gr/signature-version-4.html">Signature Version 4 signing process</a> in the <i>Amazon Web Services General Reference.</i>. </p> <p> <b>CA certificates</b> </p> <p>Because Amazon Web Services SDKs use the CA certificates from your computer, changes to the certificates on the Amazon Web Services servers can cause connection failures when you attempt to use an SDK. You can prevent these failures by keeping your computer\'s CA certificates and operating system up-to-date. If you encounter this issue in a corporate environment and do not manage your own computer, you might need to ask an administrator to assist with the update process. The following list shows minimum operating system and Java versions:</p> <ul> <li> <p>Microsoft Windows versions that have updates from January 2005 or later installed contain at least one of the required CAs in their trust list. </p> </li> <li> <p>Mac OS X 10.4 with Java for Mac OS X 10.4 Release 5 (February 2007), Mac OS X 10.5 (October 2007), and later versions contain at least one of the required CAs in their trust list. </p> </li> <li> <p>Red Hat Enterprise Linux 5 (March 2007), 6, and 7 and CentOS 5, 6, and 7 all contain at least one of the required CAs in their default trusted CA list. </p> </li> <li> <p>Java 1.4.2_12 (May 2006), 5 Update 2 (March 2005), and all later versions, including Java 6 (December 2006), 7, and 8, contain at least one of the required CAs in their default trusted CA list. </p> </li> </ul> <p>When accessing the Lambda management console or Lambda API endpoints, whether through browsers or programmatically, you will need to ensure your client machines support any of the following CAs: </p> <ul> <li> <p>Amazon Root CA 1</p> </li> <li> <p>Starfield Services Root Certificate Authority - G2</p> </li> <li> <p>Starfield Class 2 Certification Authority</p> </li> </ul> <p>Root certificates from the first two authorities are available from <a href="https://www.amazontrust.com/repository/">Amazon trust services</a>, but keeping your computer up-to-date is the more straightforward solution. To learn more about ACM-provided certificates, see <a href="http://aws.amazon.com/certificate-manager/faqs/#certificates">Amazon Web Services Certificate Manager FAQs.</a> </p>',
                'smithy.api#paginated' => ['inputToken' => 'Marker', 'outputToken' => 'NextMarker', 'pageSize' => 'MaxItems'],
                'smithy.api#suppress' => ['ServiceTagging'],
                'smithy.api#tags' => ['feature:public'],
                'smithy.api#title' => 'AWS Lambda',
                'smithy.rules#endpointBdd' => ['version' => '1.1', 'parameters' => ['Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string'], 'UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string']], 'conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]], ['fn' => 'isSet', 'argv' => [['ref' => 'Region']]], ['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult'], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']], true]], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]]], 'results' => [['conditions' => [], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://lambda-fips.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://lambda-fips.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://lambda.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://lambda.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']], 'root' => 2, 'nodeCount' => 13, 'nodes' => '/////wAAAAH/////AAAAAAAAAAwAAAADAAAAAQAAAAQF9eELAAAAAgAAAAUF9eELAAAAAwAAAAgAAAAGAAAABAAAAAcF9eEKAAAABQX14QgF9eEJAAAABAAAAAoAAAAJAAAABgX14QYF9eEHAAAABQAAAAsF9eEFAAAABgX14QQF9eEFAAAAAwX14QEAAAANAAAABAX14QIF9eED'],
                'smithy.rules#endpointRuleSet' => ['version' => '1.0', 'parameters' => ['Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string'], 'UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string']], 'rules' => [['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Region']]]], 'rules' => [['conditions' => [['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult']], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']]]], ['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://lambda-fips.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://lambda-fips.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://lambda.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [], 'endpoint' => ['url' => 'https://lambda.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree']], 'type' => 'tree'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']]],
                'smithy.rules#endpointTests' => ['testCases' => [['documentation' => 'For region af-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.af-south-1.amazonaws.com']], 'params' => ['Region' => 'af-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region af-south-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.af-south-1.api.aws']], 'params' => ['Region' => 'af-south-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-east-1.amazonaws.com']], 'params' => ['Region' => 'ap-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-east-1.api.aws']], 'params' => ['Region' => 'ap-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-northeast-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-northeast-1.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-northeast-1.api.aws']], 'params' => ['Region' => 'ap-northeast-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-northeast-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-northeast-2.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-2 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-northeast-2.api.aws']], 'params' => ['Region' => 'ap-northeast-2', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-northeast-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-northeast-3.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-3 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-northeast-3.api.aws']], 'params' => ['Region' => 'ap-northeast-3', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-south-1.amazonaws.com']], 'params' => ['Region' => 'ap-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-south-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-south-1.api.aws']], 'params' => ['Region' => 'ap-south-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-southeast-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-southeast-1.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-southeast-1.api.aws']], 'params' => ['Region' => 'ap-southeast-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-southeast-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-southeast-2.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-2 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-southeast-2.api.aws']], 'params' => ['Region' => 'ap-southeast-2', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ap-southeast-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-southeast-3.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-3 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ap-southeast-3.api.aws']], 'params' => ['Region' => 'ap-southeast-3', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region ca-central-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ca-central-1.amazonaws.com']], 'params' => ['Region' => 'ca-central-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ca-central-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.ca-central-1.api.aws']], 'params' => ['Region' => 'ca-central-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region eu-central-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-central-1.amazonaws.com']], 'params' => ['Region' => 'eu-central-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-central-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-central-1.api.aws']], 'params' => ['Region' => 'eu-central-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region eu-north-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-north-1.amazonaws.com']], 'params' => ['Region' => 'eu-north-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-north-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-north-1.api.aws']], 'params' => ['Region' => 'eu-north-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region eu-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-south-1.amazonaws.com']], 'params' => ['Region' => 'eu-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-south-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-south-1.api.aws']], 'params' => ['Region' => 'eu-south-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region eu-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-west-1.amazonaws.com']], 'params' => ['Region' => 'eu-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-west-1.api.aws']], 'params' => ['Region' => 'eu-west-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region eu-west-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-west-2.amazonaws.com']], 'params' => ['Region' => 'eu-west-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-2 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-west-2.api.aws']], 'params' => ['Region' => 'eu-west-2', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region eu-west-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-west-3.amazonaws.com']], 'params' => ['Region' => 'eu-west-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-3 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.eu-west-3.api.aws']], 'params' => ['Region' => 'eu-west-3', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region me-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.me-south-1.amazonaws.com']], 'params' => ['Region' => 'me-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region me-south-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.me-south-1.api.aws']], 'params' => ['Region' => 'me-south-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region sa-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.sa-east-1.amazonaws.com']], 'params' => ['Region' => 'sa-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region sa-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.sa-east-1.api.aws']], 'params' => ['Region' => 'sa-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-east-1.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-east-1.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-east-1.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-east-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-east-2.amazonaws.com']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-2 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-east-2.amazonaws.com']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-2 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-east-2.api.aws']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-west-1.amazonaws.com']], 'params' => ['Region' => 'us-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-west-1.amazonaws.com']], 'params' => ['Region' => 'us-west-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-west-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-west-1.api.aws']], 'params' => ['Region' => 'us-west-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-west-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-west-2.amazonaws.com']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-west-2.amazonaws.com']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-west-2.api.aws']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-east-1.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region cn-north-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.cn-north-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.cn-northwest-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-northwest-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.cn-northwest-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-northwest-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.cn-north-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-gov-east-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-gov-east-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-gov-west-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-west-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-gov-west-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-gov-east-1.api.aws']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-gov-east-1.api.aws']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-iso-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-iso-west-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://lambda-fips.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For custom endpoint with region set and fips disabled and dualstack disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with region not set and fips disabled and dualstack disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['UseFIPS' => false, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with fips enabled and dualstack disabled', 'expect' => ['error' => 'Invalid Configuration: FIPS and custom endpoint are not supported'], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with fips disabled and dualstack enabled', 'expect' => ['error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported'], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true, 'Endpoint' => 'https://example.com']], ['documentation' => 'Missing region', 'expect' => ['error' => 'Invalid Configuration: Missing Region']]], 'version' => '1.0']
            ]
        );
    }

    /**
     * @return list<class-string>
     */
    public static function operations(): array
    {
        return [
            DeleteFunctionOperation::class,
            DeleteFunctionEventInvokeConfigOperation::class,
            DeleteResourcePolicyOperation::class,
            GetAccountSettingsOperation::class,
            GetFunctionEventInvokeConfigOperation::class,
            GetResourcePolicyOperation::class,
            ListFunctionEventInvokeConfigsOperation::class,
            ListTagsOperation::class,
            PutFunctionEventInvokeConfigOperation::class,
            PutResourcePolicyOperation::class,
            SendDurableExecutionCallbackFailureOperation::class,
            SendDurableExecutionCallbackHeartbeatOperation::class,
            SendDurableExecutionCallbackSuccessOperation::class,
            TagResourceOperation::class,
            UntagResourceOperation::class,
            UpdateFunctionEventInvokeConfigOperation::class,
            CreateCapacityProviderOperation::class,
            GetCapacityProviderOperation::class,
            UpdateCapacityProviderOperation::class,
            DeleteCapacityProviderOperation::class,
            ListCapacityProvidersOperation::class,
            ListFunctionVersionsByCapacityProviderOperation::class,
            CreateCodeSigningConfigOperation::class,
            ListCodeSigningConfigsOperation::class,
            DeleteCodeSigningConfigOperation::class,
            GetCodeSigningConfigOperation::class,
            ListFunctionsByCodeSigningConfigOperation::class,
            UpdateCodeSigningConfigOperation::class,
            GetDurableExecutionOperation::class,
            CheckpointDurableExecutionOperation::class,
            DeleteDurableExecutionOperation::class,
            GetDurableExecutionHistoryOperation::class,
            GetDurableExecutionStateOperation::class,
            PauseDurableExecutionOperation::class,
            ResumeDurableExecutionOperation::class,
            StopDurableExecutionOperation::class,
            CreateEventSourceMappingOperation::class,
            GetEventSourceMappingOperation::class,
            UpdateEventSourceMappingOperation::class,
            DeleteEventSourceMappingOperation::class,
            ListEventSourceMappingsOperation::class,
            CreateFunctionOperation::class,
            ListFunctionsOperation::class,
            DeleteFunctionConcurrencyOperation::class,
            GetFunctionConcurrencyOperation::class,
            ListProvisionedConcurrencyConfigsOperation::class,
            PutFunctionConcurrencyOperation::class,
            UpdateFunctionCodeOperation::class,
            UpdateFunctionConfigurationOperation::class,
            CancelDurableExecutionJobOperation::class,
            CreateFunctionUrlConfigOperation::class,
            DeleteFunctionCodeSigningConfigOperation::class,
            DeleteFunctionUrlConfigOperation::class,
            GetDurableExecutionJobOperation::class,
            GetFunctionOperation::class,
            GetFunctionCodeSigningConfigOperation::class,
            GetFunctionConfigurationOperation::class,
            GetFunctionRecursionConfigOperation::class,
            GetFunctionScalingConfigOperation::class,
            GetFunctionUrlConfigOperation::class,
            GetPolicyOperation::class,
            GetRuntimeManagementConfigOperation::class,
            InvokeOperation::class,
            InvokeAsyncOperation::class,
            InvokeWithResponseStreamOperation::class,
            ListDurableExecutionJobsOperation::class,
            ListDurableExecutionsByFunctionOperation::class,
            ListFunctionUrlConfigsOperation::class,
            PutFunctionCodeSigningConfigOperation::class,
            PutFunctionRecursionConfigOperation::class,
            PutFunctionScalingConfigOperation::class,
            PutRuntimeManagementConfigOperation::class,
            StopDurableExecutionsByFunctionOperation::class,
            UpdateFunctionUrlConfigOperation::class,
            CreateAliasOperation::class,
            GetAliasOperation::class,
            UpdateAliasOperation::class,
            DeleteAliasOperation::class,
            ListAliasesOperation::class,
            PublishVersionOperation::class,
            ListVersionsByFunctionOperation::class,
            CreateLayerOperation::class,
            GetLayerOperation::class,
            UpdateLayerOperation::class,
            DeleteLayerOperation::class,
            ListLayersOperation::class,
            ListLayerVersionsOperation::class,
            AddLayerVersionPermissionOperation::class,
            DeleteLayerVersionOperation::class,
            GetLayerVersionOperation::class,
            GetLayerVersionByArnOperation::class,
            GetLayerVersionPolicyOperation::class,
            PublishLayerVersionOperation::class,
            RemoveLayerVersionPermissionOperation::class,
            AddPermissionOperation::class,
            RemovePermissionOperation::class,
            PutProvisionedConcurrencyConfigOperation::class,
            GetProvisionedConcurrencyConfigOperation::class,
            DeleteProvisionedConcurrencyConfigOperation::class
        ];
    }
}
