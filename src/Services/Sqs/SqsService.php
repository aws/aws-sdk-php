<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs;

use Aws\Services\Sqs\Operation\AddPermissionOperation;
use Aws\Services\Sqs\Operation\CancelMessageMoveTaskOperation;
use Aws\Services\Sqs\Operation\ChangeMessageVisibilityBatchOperation;
use Aws\Services\Sqs\Operation\ChangeMessageVisibilityOperation;
use Aws\Services\Sqs\Operation\CreateQueueOperation;
use Aws\Services\Sqs\Operation\DeleteMessageBatchOperation;
use Aws\Services\Sqs\Operation\DeleteMessageOperation;
use Aws\Services\Sqs\Operation\DeleteQueueOperation;
use Aws\Services\Sqs\Operation\GetQueueAttributesOperation;
use Aws\Services\Sqs\Operation\GetQueueUrlOperation;
use Aws\Services\Sqs\Operation\ListDeadLetterSourceQueuesOperation;
use Aws\Services\Sqs\Operation\ListMessageMoveTasksOperation;
use Aws\Services\Sqs\Operation\ListQueueTagsOperation;
use Aws\Services\Sqs\Operation\ListQueuesOperation;
use Aws\Services\Sqs\Operation\PurgeQueueOperation;
use Aws\Services\Sqs\Operation\ReceiveMessageOperation;
use Aws\Services\Sqs\Operation\RemovePermissionOperation;
use Aws\Services\Sqs\Operation\SendMessageBatchOperation;
use Aws\Services\Sqs\Operation\SendMessageOperation;
use Aws\Services\Sqs\Operation\SetQueueAttributesOperation;
use Aws\Services\Sqs\Operation\StartMessageMoveTaskOperation;
use Aws\Services\Sqs\Operation\TagQueueOperation;
use Aws\Services\Sqs\Operation\UntagQueueOperation;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\GeneratedServiceTrait;
use Smithy\Core\Shape\ServiceInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Welcome to the Amazon SQS API Reference. Amazon SQS is a reliable, highly-scalable hosted queue for storing messages
 * as they travel between applications or microservices. Amazon SQS moves data between distributed application
 * components and helps you decouple these components. For information on the permissions you need to use this API, see
 * Identity and access management in the Amazon SQS Developer Guide. You can use Amazon Web Services SDKs to access
 * Amazon SQS using your favorite programming language. The SDKs perform tasks such as the following automatically:
 * Cryptographically sign your service requests Retry requests Handle error responses Additional information Amazon SQS
 * Product Page Amazon SQS Developer Guide Making API Requests Amazon SQS Message Attributes Amazon SQS Dead-Letter
 * Queues Amazon SQS in the Command Line Interface Amazon Web Services General Reference Regions and Endpoints
 */
final class SqsService implements ServiceInterface
{
    use GeneratedServiceTrait;

    private static ?Schema $SCHEMA = null;

    public static function name(): string
    {
        return 'Sqs';
    }

    public static function id(): string
    {
        return 'com.amazonaws.sqs#AmazonSQS';
    }

    public static function version(): string
    {
        return '2012-11-05';
    }

    /**
     * Get the service shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.sqs#AmazonSQS',
            type: ShapeType::Service,
            traitsById: [
                'aws.api#service' => ['sdkId' => 'SQS', 'arnNamespace' => 'sqs', 'cloudFormationName' => 'SQS', 'cloudTrailEventSource' => 'sqs.amazonaws.com', 'endpointPrefix' => 'sqs'],
                'aws.auth#sigv4' => ['name' => 'sqs'],
                'aws.protocols#awsJson1_0' => [],
                'aws.protocols#awsQueryCompatible' => [],
                'smithy.api#documentation' => '<p>Welcome to the <i>Amazon SQS API Reference</i>.</p>
         <p>Amazon SQS is a reliable, highly-scalable hosted queue for storing messages as they travel
            between applications or microservices. Amazon SQS moves data between distributed application
            components and helps you decouple these components.</p>
         <p>For information on the permissions you need to use this API, see <a href="https://docs.aws.amazon.com/AWSSimpleQueueService/latest/SQSDeveloperGuide/sqs-authentication-and-access-control.html">Identity and access management</a> in the <i>Amazon SQS Developer
                Guide.</i>
         </p>
         <p>You can use <a href="http://aws.amazon.com/tools/#sdk">Amazon Web Services SDKs</a> to access
            Amazon SQS using your favorite programming language. The SDKs perform tasks such as the
            following automatically:</p>
         <ul>
            <li>
               <p>Cryptographically sign your service requests</p>
            </li>
            <li>
               <p>Retry requests</p>
            </li>
            <li>
               <p>Handle error responses</p>
            </li>
         </ul>
         <p>
            <b>Additional information</b>
         </p>
         <ul>
            <li>
               <p>
                  <a href="http://aws.amazon.com/sqs/">Amazon SQS Product Page</a>
               </p>
            </li>
            <li>
               <p>
                  <i>Amazon SQS Developer Guide</i>
               </p>
               <ul>
                  <li>
                     <p>
                        <a href="https://docs.aws.amazon.com/AWSSimpleQueueService/latest/SQSDeveloperGuide/sqs-making-api-requests.html">Making API Requests</a>
                     </p>
                  </li>
                  <li>
                     <p>
                        <a href="https://docs.aws.amazon.com/AWSSimpleQueueService/latest/SQSDeveloperGuide/sqs-message-metadata.html#sqs-message-attributes">Amazon SQS Message Attributes</a>
                     </p>
                  </li>
                  <li>
                     <p>
                        <a href="https://docs.aws.amazon.com/AWSSimpleQueueService/latest/SQSDeveloperGuide/sqs-dead-letter-queues.html">Amazon SQS Dead-Letter Queues</a>
                     </p>
                  </li>
               </ul>
            </li>
            <li>
               <p>
                  <a href="https://awscli.amazonaws.com/v2/documentation/api/latest/reference/sqs/index.html">Amazon SQS in the Command Line Interface</a>
               </p>
            </li>
            <li>
               <p>
                  <i>Amazon Web Services General Reference</i>
               </p>
               <ul>
                  <li>
                     <p>
                        <a href="https://docs.aws.amazon.com/general/latest/gr/rande.html#sqs_region">Regions and
                                Endpoints</a>
                     </p>
                  </li>
               </ul>
            </li>
         </ul>',
                'smithy.api#title' => 'Amazon Simple Queue Service',
                'smithy.rules#endpointBdd' => ['version' => '1.1', 'parameters' => ['Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string'], 'UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string']], 'conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]], ['fn' => 'isSet', 'argv' => [['ref' => 'Region']]], ['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult'], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']], true]], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']]], 'results' => [['conditions' => [], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://sqs-fips.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://sqs.{Region}.amazonaws.com', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://sqs-fips.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://sqs.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://sqs.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']], 'root' => 2, 'nodeCount' => 14, 'nodes' => '/////wAAAAH/////AAAAAAAAAA0AAAADAAAAAQAAAAQF9eEMAAAAAgAAAAUF9eEMAAAAAwAAAAgAAAAGAAAABAAAAAcF9eELAAAABQX14QkF9eEKAAAABAAAAAsAAAAJAAAABgAAAAoF9eEIAAAABwX14QYF9eEHAAAABQAAAAwF9eEFAAAABgX14QQF9eEFAAAAAwX14QEAAAAOAAAABAX14QIF9eED'],
                'smithy.rules#endpointRuleSet' => ['version' => '1.0', 'parameters' => ['Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string'], 'UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string']], 'rules' => [['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Region']]]], 'rules' => [['conditions' => [['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult']], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']]]], ['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://sqs-fips.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]]], 'rules' => [['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']]], 'endpoint' => ['url' => 'https://sqs.{Region}.amazonaws.com', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://sqs-fips.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://sqs.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [], 'endpoint' => ['url' => 'https://sqs.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree']], 'type' => 'tree'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']]],
                'smithy.rules#endpointTests' => ['testCases' => [['documentation' => 'For region af-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.af-south-1.amazonaws.com']], 'params' => ['Region' => 'af-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ap-east-1.amazonaws.com']], 'params' => ['Region' => 'ap-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ap-northeast-1.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ap-northeast-2.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ap-northeast-3.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ap-south-1.amazonaws.com']], 'params' => ['Region' => 'ap-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ap-southeast-1.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ap-southeast-2.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ap-southeast-3.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ca-central-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.ca-central-1.amazonaws.com']], 'params' => ['Region' => 'ca-central-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-central-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.eu-central-1.amazonaws.com']], 'params' => ['Region' => 'eu-central-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-north-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.eu-north-1.amazonaws.com']], 'params' => ['Region' => 'eu-north-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.eu-south-1.amazonaws.com']], 'params' => ['Region' => 'eu-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.eu-west-1.amazonaws.com']], 'params' => ['Region' => 'eu-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.eu-west-2.amazonaws.com']], 'params' => ['Region' => 'eu-west-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.eu-west-3.amazonaws.com']], 'params' => ['Region' => 'eu-west-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region me-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.me-south-1.amazonaws.com']], 'params' => ['Region' => 'me-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region sa-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.sa-east-1.amazonaws.com']], 'params' => ['Region' => 'sa-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-east-1.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.us-east-1.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-east-2.amazonaws.com']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-2 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.us-east-2.amazonaws.com']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-west-1.amazonaws.com']], 'params' => ['Region' => 'us-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.us-west-1.amazonaws.com']], 'params' => ['Region' => 'us-west-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-west-2.amazonaws.com']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.us-west-2.amazonaws.com']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.us-east-1.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-east-1.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region cn-northwest-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.cn-northwest-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-northwest-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region cn-north-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.cn-north-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region cn-north-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.cn-north-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-gov-east-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-gov-west-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.us-gov-east-1.api.aws']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-gov-east-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-gov-east-1.api.aws']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-iso-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-iso-west-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://sqs-fips.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For custom endpoint with region set and fips disabled and dualstack disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with region not set and fips disabled and dualstack disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['UseFIPS' => false, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with fips enabled and dualstack disabled', 'expect' => ['error' => 'Invalid Configuration: FIPS and custom endpoint are not supported'], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with fips disabled and dualstack enabled', 'expect' => ['error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported'], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true, 'Endpoint' => 'https://example.com']], ['documentation' => 'Missing region', 'expect' => ['error' => 'Invalid Configuration: Missing Region']]], 'version' => '1.0']
            ]
        );
    }

    /**
     * @return list<class-string>
     */
    public static function operations(): array
    {
        return [
            AddPermissionOperation::class,
            CancelMessageMoveTaskOperation::class,
            ChangeMessageVisibilityOperation::class,
            ChangeMessageVisibilityBatchOperation::class,
            CreateQueueOperation::class,
            DeleteMessageOperation::class,
            DeleteMessageBatchOperation::class,
            DeleteQueueOperation::class,
            GetQueueAttributesOperation::class,
            GetQueueUrlOperation::class,
            ListDeadLetterSourceQueuesOperation::class,
            ListMessageMoveTasksOperation::class,
            ListQueuesOperation::class,
            ListQueueTagsOperation::class,
            PurgeQueueOperation::class,
            ReceiveMessageOperation::class,
            RemovePermissionOperation::class,
            SendMessageOperation::class,
            SendMessageBatchOperation::class,
            SetQueueAttributesOperation::class,
            StartMessageMoveTaskOperation::class,
            TagQueueOperation::class,
            UntagQueueOperation::class
        ];
    }
}
