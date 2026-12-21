<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2;

use Aws\Services\Sesv2\Operation\AssociateEmailIdentityCertificateOperation;
use Aws\Services\Sesv2\Operation\BatchGetMetricDataOperation;
use Aws\Services\Sesv2\Operation\CancelExportJobOperation;
use Aws\Services\Sesv2\Operation\CreateConfigurationSetEventDestinationOperation;
use Aws\Services\Sesv2\Operation\CreateConfigurationSetOperation;
use Aws\Services\Sesv2\Operation\CreateContactListOperation;
use Aws\Services\Sesv2\Operation\CreateContactOperation;
use Aws\Services\Sesv2\Operation\CreateCustomVerificationEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\CreateDedicatedIpPoolOperation;
use Aws\Services\Sesv2\Operation\CreateDeliverabilityTestReportOperation;
use Aws\Services\Sesv2\Operation\CreateDnsSetupUrlOperation;
use Aws\Services\Sesv2\Operation\CreateEmailIdentityOperation;
use Aws\Services\Sesv2\Operation\CreateEmailIdentityPolicyOperation;
use Aws\Services\Sesv2\Operation\CreateEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\CreateExportJobOperation;
use Aws\Services\Sesv2\Operation\CreateImportJobOperation;
use Aws\Services\Sesv2\Operation\CreateMultiRegionEndpointOperation;
use Aws\Services\Sesv2\Operation\CreateTenantOperation;
use Aws\Services\Sesv2\Operation\CreateTenantResourceAssociationOperation;
use Aws\Services\Sesv2\Operation\DeleteConfigurationSetEventDestinationOperation;
use Aws\Services\Sesv2\Operation\DeleteConfigurationSetOperation;
use Aws\Services\Sesv2\Operation\DeleteContactListOperation;
use Aws\Services\Sesv2\Operation\DeleteContactOperation;
use Aws\Services\Sesv2\Operation\DeleteCustomVerificationEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\DeleteDedicatedIpPoolOperation;
use Aws\Services\Sesv2\Operation\DeleteEmailIdentityOperation;
use Aws\Services\Sesv2\Operation\DeleteEmailIdentityPolicyOperation;
use Aws\Services\Sesv2\Operation\DeleteEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\DeleteMultiRegionEndpointOperation;
use Aws\Services\Sesv2\Operation\DeleteSuppressedDestinationOperation;
use Aws\Services\Sesv2\Operation\DeleteTenantOperation;
use Aws\Services\Sesv2\Operation\DeleteTenantResourceAssociationOperation;
use Aws\Services\Sesv2\Operation\DisassociateEmailIdentityCertificateOperation;
use Aws\Services\Sesv2\Operation\GetAccountOperation;
use Aws\Services\Sesv2\Operation\GetBlacklistReportsOperation;
use Aws\Services\Sesv2\Operation\GetConfigurationSetEventDestinationsOperation;
use Aws\Services\Sesv2\Operation\GetConfigurationSetOperation;
use Aws\Services\Sesv2\Operation\GetContactListOperation;
use Aws\Services\Sesv2\Operation\GetContactOperation;
use Aws\Services\Sesv2\Operation\GetCustomVerificationEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\GetDedicatedIpOperation;
use Aws\Services\Sesv2\Operation\GetDedicatedIpPoolOperation;
use Aws\Services\Sesv2\Operation\GetDedicatedIpsOperation;
use Aws\Services\Sesv2\Operation\GetDeliverabilityDashboardOptionsOperation;
use Aws\Services\Sesv2\Operation\GetDeliverabilityTestReportOperation;
use Aws\Services\Sesv2\Operation\GetDomainDeliverabilityCampaignOperation;
use Aws\Services\Sesv2\Operation\GetDomainStatisticsReportOperation;
use Aws\Services\Sesv2\Operation\GetEmailAddressInsightsOperation;
use Aws\Services\Sesv2\Operation\GetEmailIdentityOperation;
use Aws\Services\Sesv2\Operation\GetEmailIdentityPoliciesOperation;
use Aws\Services\Sesv2\Operation\GetEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\GetExportJobOperation;
use Aws\Services\Sesv2\Operation\GetHealthOperation;
use Aws\Services\Sesv2\Operation\GetImportJobOperation;
use Aws\Services\Sesv2\Operation\GetMessageInsightsOperation;
use Aws\Services\Sesv2\Operation\GetMultiRegionEndpointOperation;
use Aws\Services\Sesv2\Operation\GetRecommendationOperation;
use Aws\Services\Sesv2\Operation\GetReputationEntityOperation;
use Aws\Services\Sesv2\Operation\GetSuppressedDestinationOperation;
use Aws\Services\Sesv2\Operation\GetTenantOperation;
use Aws\Services\Sesv2\Operation\ListConfigurationSetsOperation;
use Aws\Services\Sesv2\Operation\ListContactListsOperation;
use Aws\Services\Sesv2\Operation\ListContactsOperation;
use Aws\Services\Sesv2\Operation\ListCustomVerificationEmailTemplatesOperation;
use Aws\Services\Sesv2\Operation\ListDedicatedIpPoolsOperation;
use Aws\Services\Sesv2\Operation\ListDeliverabilityTestReportsOperation;
use Aws\Services\Sesv2\Operation\ListDomainDeliverabilityCampaignsOperation;
use Aws\Services\Sesv2\Operation\ListEmailIdentitiesOperation;
use Aws\Services\Sesv2\Operation\ListEmailIdentityCertificatesOperation;
use Aws\Services\Sesv2\Operation\ListEmailTemplatesOperation;
use Aws\Services\Sesv2\Operation\ListExportJobsOperation;
use Aws\Services\Sesv2\Operation\ListImportJobsOperation;
use Aws\Services\Sesv2\Operation\ListMultiRegionEndpointsOperation;
use Aws\Services\Sesv2\Operation\ListRecommendationEventsOperation;
use Aws\Services\Sesv2\Operation\ListRecommendationsOperation;
use Aws\Services\Sesv2\Operation\ListReputationEntitiesOperation;
use Aws\Services\Sesv2\Operation\ListResourceTenantsOperation;
use Aws\Services\Sesv2\Operation\ListSuppressedDestinationsOperation;
use Aws\Services\Sesv2\Operation\ListTagsForResourceOperation;
use Aws\Services\Sesv2\Operation\ListTenantResourcesOperation;
use Aws\Services\Sesv2\Operation\ListTenantsOperation;
use Aws\Services\Sesv2\Operation\PutAccountDedicatedIpWarmupAttributesOperation;
use Aws\Services\Sesv2\Operation\PutAccountDeliveryAttributesOperation;
use Aws\Services\Sesv2\Operation\PutAccountDetailsOperation;
use Aws\Services\Sesv2\Operation\PutAccountPricingAttributesOperation;
use Aws\Services\Sesv2\Operation\PutAccountSendingAttributesOperation;
use Aws\Services\Sesv2\Operation\PutAccountSuppressionAttributesOperation;
use Aws\Services\Sesv2\Operation\PutAccountVdmAttributesOperation;
use Aws\Services\Sesv2\Operation\PutConfigurationSetArchivingOptionsOperation;
use Aws\Services\Sesv2\Operation\PutConfigurationSetDeliveryOptionsOperation;
use Aws\Services\Sesv2\Operation\PutConfigurationSetReputationOptionsOperation;
use Aws\Services\Sesv2\Operation\PutConfigurationSetSendingOptionsOperation;
use Aws\Services\Sesv2\Operation\PutConfigurationSetSuppressionOptionsOperation;
use Aws\Services\Sesv2\Operation\PutConfigurationSetTrackingOptionsOperation;
use Aws\Services\Sesv2\Operation\PutConfigurationSetVdmOptionsOperation;
use Aws\Services\Sesv2\Operation\PutDedicatedIpInPoolOperation;
use Aws\Services\Sesv2\Operation\PutDedicatedIpPoolScalingAttributesOperation;
use Aws\Services\Sesv2\Operation\PutDedicatedIpWarmupAttributesOperation;
use Aws\Services\Sesv2\Operation\PutDeliverabilityDashboardOptionOperation;
use Aws\Services\Sesv2\Operation\PutEmailIdentityConfigurationSetAttributesOperation;
use Aws\Services\Sesv2\Operation\PutEmailIdentityDkimAttributesOperation;
use Aws\Services\Sesv2\Operation\PutEmailIdentityDkimSigningAttributesOperation;
use Aws\Services\Sesv2\Operation\PutEmailIdentityFeedbackAttributesOperation;
use Aws\Services\Sesv2\Operation\PutEmailIdentityMailFromAttributesOperation;
use Aws\Services\Sesv2\Operation\PutSuppressedDestinationOperation;
use Aws\Services\Sesv2\Operation\PutTenantSuppressionAttributesOperation;
use Aws\Services\Sesv2\Operation\SendBulkEmailOperation;
use Aws\Services\Sesv2\Operation\SendCustomVerificationEmailOperation;
use Aws\Services\Sesv2\Operation\SendEmailOperation;
use Aws\Services\Sesv2\Operation\TagResourceOperation;
use Aws\Services\Sesv2\Operation\TestRenderEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\UntagResourceOperation;
use Aws\Services\Sesv2\Operation\UpdateConfigurationSetEventDestinationOperation;
use Aws\Services\Sesv2\Operation\UpdateConfigurationSetOperation;
use Aws\Services\Sesv2\Operation\UpdateContactListOperation;
use Aws\Services\Sesv2\Operation\UpdateContactOperation;
use Aws\Services\Sesv2\Operation\UpdateCustomVerificationEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\UpdateEmailIdentityPolicyOperation;
use Aws\Services\Sesv2\Operation\UpdateEmailTemplateOperation;
use Aws\Services\Sesv2\Operation\UpdateRecommendationOperation;
use Aws\Services\Sesv2\Operation\UpdateReputationEntityCustomerManagedStatusOperation;
use Aws\Services\Sesv2\Operation\UpdateReputationEntityPolicyOperation;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\GeneratedServiceTrait;
use Smithy\Core\Shape\ServiceInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Amazon SES API v2 Amazon SES is an Amazon Web Services service that you can use to send email messages to your
 * customers. If you're new to Amazon SES API v2, you might find it helpful to review the Amazon Simple Email Service
 * Developer Guide. The Amazon SES Developer Guide provides information and code samples that demonstrate how to use
 * Amazon SES API v2 features programmatically.
 */
final class Sesv2Service implements ServiceInterface
{
    use GeneratedServiceTrait;

    private static ?Schema $SCHEMA = null;

    public static function name(): string
    {
        return 'Sesv2';
    }

    public static function id(): string
    {
        return 'com.amazonaws.sesv2#SimpleEmailService_v2';
    }

    public static function version(): string
    {
        return '2019-09-27';
    }

    /**
     * Get the service shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.sesv2#SimpleEmailService_v2',
            type: ShapeType::Service,
            traitsById: [
                'aws.api#service' => ['sdkId' => 'SESv2', 'arnNamespace' => 'ses', 'cloudFormationName' => 'SESv2', 'cloudTrailEventSource' => 'sesv2.amazonaws.com', 'endpointPrefix' => 'email'],
                'aws.auth#sigv4' => ['name' => 'ses'],
                'aws.protocols#restJson1' => [],
                'smithy.api#documentation' => '<fullname>Amazon SES API v2</fullname>
         <p>
            <a href="http://aws.amazon.com/ses">Amazon SES</a> is an Amazon Web Services service that
            you can use to send email messages to your customers.</p>
         <p>If you\'re new to Amazon SES API v2, you might find it helpful to review the <a href="https://docs.aws.amazon.com/ses/latest/DeveloperGuide/">Amazon Simple Email Service Developer
                Guide</a>. The <i>Amazon SES Developer Guide</i> provides information
            and code samples that demonstrate how to use Amazon SES API v2 features programmatically.</p>',
                'smithy.api#title' => 'Amazon Simple Email Service',
                'smithy.rules#endpointBdd' => ['version' => '1.1', 'parameters' => ['Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string'], 'UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string'], 'EndpointId' => ['required' => false, 'documentation' => 'Operation parameter for EndpointId', 'type' => 'string']], 'conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Region']]], ['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult'], ['fn' => 'isSet', 'argv' => [['ref' => 'EndpointId']]], ['fn' => 'isValidHostLabel', 'argv' => [['ref' => 'EndpointId'], true]], ['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']], true]], ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']], ['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]]], 'results' => [['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://{EndpointId}.endpoints.email.us-gov.{PartitionResult#dualStackDnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://{EndpointId}.endpoints.email.us-gov.{PartitionResult#dnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://{EndpointId}.endpoints.email.global.{PartitionResult#dualStackDnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://{EndpointId}.endpoints.email.{PartitionResult#dnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'Invalid Configuration: FIPS is not supported with multi-region endpoints', 'type' => 'error'], ['conditions' => [], 'error' => 'EndpointId must be a valid host label', 'type' => 'error'], ['conditions' => [], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://email-fips.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://email-fips.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => 'https://email.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'endpoint' => ['url' => 'https://email.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']], 'root' => 2, 'nodeCount' => 23, 'nodes' => '/////wAAAAH/////AAAAAAAAAAMAAAAEAAAAAQAAAAUAAAAEAAAABAAAAA4F9eESAAAAAgAAABAAAAAGAAAABAAAAA4AAAAHAAAABQAAAAoAAAAIAAAABgAAAAkF9eERAAAABwX14RAF9eEDAAAABgAAAAwAAAALAAAACQX14Q4F9eEPAAAABwAAAA0F9eENAAAACQX14QwF9eENAAAABQX14QkAAAAPAAAABgX14QoF9eELAAAAAwAAABEF9eEIAAAABAAAABcAAAASAAAABQX14QcAAAATAAAABgAAABUAAAAUAAAACAX14QQF9eEGAAAABwAAABYF9eEDAAAACAX14QIF9eEFAAAABQX14QcF9eEB'],
                'smithy.rules#endpointRuleSet' => ['version' => '1.0', 'parameters' => ['Region' => ['builtIn' => 'AWS::Region', 'required' => false, 'documentation' => 'The AWS region used to dispatch the request.', 'type' => 'string'], 'UseDualStack' => ['builtIn' => 'AWS::UseDualStack', 'required' => true, 'default' => false, 'documentation' => 'When true, use the dual-stack endpoint. If the configured endpoint does not support dual-stack, dispatching the request MAY return an error.', 'type' => 'boolean'], 'UseFIPS' => ['builtIn' => 'AWS::UseFIPS', 'required' => true, 'default' => false, 'documentation' => 'When true, send this request to the FIPS-compliant regional endpoint. If the configured endpoint does not have a FIPS compliant endpoint, dispatching the request will return an error.', 'type' => 'boolean'], 'Endpoint' => ['builtIn' => 'SDK::Endpoint', 'required' => false, 'documentation' => 'Override the endpoint used to send this request', 'type' => 'string'], 'EndpointId' => ['required' => false, 'documentation' => 'Operation parameter for EndpointId', 'type' => 'string']], 'rules' => [['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'EndpointId']]], ['fn' => 'isSet', 'argv' => [['ref' => 'Region']]], ['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult']], 'rules' => [['conditions' => [['fn' => 'isValidHostLabel', 'argv' => [['ref' => 'EndpointId'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], false]]], 'rules' => [['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]]], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://{EndpointId}.endpoints.email.us-gov.{PartitionResult#dualStackDnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']]], 'endpoint' => ['url' => 'https://{EndpointId}.endpoints.email.us-gov.{PartitionResult#dnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint'], ['conditions' => [['fn' => 'not', 'argv' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']]]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://{EndpointId}.endpoints.email.global.{PartitionResult#dualStackDnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'not', 'argv' => [['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']]]]], 'endpoint' => ['url' => 'https://{EndpointId}.endpoints.email.{PartitionResult#dnsSuffix}', 'properties' => ['authSchemes' => [['name' => 'sigv4a', 'signingName' => 'ses', 'signingRegionSet' => ['*']]]], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'Invalid Configuration: FIPS is not supported with multi-region endpoints', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [], 'error' => 'EndpointId must be a valid host label', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Endpoint']]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'error' => 'Invalid Configuration: FIPS and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported', 'type' => 'error'], ['conditions' => [], 'endpoint' => ['url' => ['ref' => 'Endpoint'], 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [['fn' => 'isSet', 'argv' => [['ref' => 'Region']]]], 'rules' => [['conditions' => [['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult']], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]], ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']]]], ['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://email-fips.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS and DualStack are enabled, but this partition does not support one or both', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsFIPS']], true]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://email-fips.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'FIPS is enabled but this partition does not support FIPS', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseDualStack'], true]]], 'rules' => [['conditions' => [['fn' => 'booleanEquals', 'argv' => [true, ['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'supportsDualStack']]]]], 'rules' => [['conditions' => [], 'endpoint' => ['url' => 'https://email.{Region}.{PartitionResult#dualStackDnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree'], ['conditions' => [], 'error' => 'DualStack is enabled but this partition does not support DualStack', 'type' => 'error']], 'type' => 'tree'], ['conditions' => [], 'endpoint' => ['url' => 'https://email.{Region}.{PartitionResult#dnsSuffix}', 'properties' => [], 'headers' => []], 'type' => 'endpoint']], 'type' => 'tree']], 'type' => 'tree'], ['conditions' => [], 'error' => 'Invalid Configuration: Missing Region', 'type' => 'error']]],
                'smithy.rules#endpointTests' => ['testCases' => [['documentation' => 'For region af-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.af-south-1.amazonaws.com']], 'params' => ['Region' => 'af-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.ap-northeast-1.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.ap-northeast-2.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-northeast-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.ap-northeast-3.amazonaws.com']], 'params' => ['Region' => 'ap-northeast-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.ap-south-1.amazonaws.com']], 'params' => ['Region' => 'ap-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.ap-southeast-1.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ap-southeast-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.ap-southeast-2.amazonaws.com']], 'params' => ['Region' => 'ap-southeast-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region ca-central-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.ca-central-1.amazonaws.com']], 'params' => ['Region' => 'ca-central-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-central-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.eu-central-1.amazonaws.com']], 'params' => ['Region' => 'eu-central-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-north-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.eu-north-1.amazonaws.com']], 'params' => ['Region' => 'eu-north-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.eu-south-1.amazonaws.com']], 'params' => ['Region' => 'eu-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.eu-west-1.amazonaws.com']], 'params' => ['Region' => 'eu-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.eu-west-2.amazonaws.com']], 'params' => ['Region' => 'eu-west-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region eu-west-3 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.eu-west-3.amazonaws.com']], 'params' => ['Region' => 'eu-west-3', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region me-south-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.me-south-1.amazonaws.com']], 'params' => ['Region' => 'me-south-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region sa-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.sa-east-1.amazonaws.com']], 'params' => ['Region' => 'sa-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-east-1.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.us-east-1.amazonaws.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-east-2.amazonaws.com']], 'params' => ['Region' => 'us-east-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-west-1.amazonaws.com']], 'params' => ['Region' => 'us-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-west-2.amazonaws.com']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-west-2 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.us-west-2.amazonaws.com']], 'params' => ['Region' => 'us-west-2', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.us-east-1.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region us-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-east-1.api.aws']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.cn-north-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region cn-north-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://email.cn-north-1.api.amazonwebservices.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region cn-north-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.cn-north-1.amazonaws.com.cn']], 'params' => ['Region' => 'cn-north-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-west-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-gov-west-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-west-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.us-gov-west-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-west-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.us-gov-east-1.api.aws']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => true, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.us-gov-east-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack enabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-gov-east-1.api.aws']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => false, 'UseDualStack' => true]], ['documentation' => 'For region us-gov-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-gov-east-1.amazonaws.com']], 'params' => ['Region' => 'us-gov-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-iso-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-iso-east-1.c2s.ic.gov']], 'params' => ['Region' => 'us-iso-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS enabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email-fips.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => true, 'UseDualStack' => false]], ['documentation' => 'For region us-isob-east-1 with FIPS disabled and DualStack disabled', 'expect' => ['endpoint' => ['url' => 'https://email.us-isob-east-1.sc2s.sgov.gov']], 'params' => ['Region' => 'us-isob-east-1', 'UseFIPS' => false, 'UseDualStack' => false]], ['documentation' => 'For custom endpoint with region set and fips disabled and dualstack disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with region not set and fips disabled and dualstack disabled', 'expect' => ['endpoint' => ['url' => 'https://example.com']], 'params' => ['UseFIPS' => false, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with fips enabled and dualstack disabled', 'expect' => ['error' => 'Invalid Configuration: FIPS and custom endpoint are not supported'], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => true, 'UseDualStack' => false, 'Endpoint' => 'https://example.com']], ['documentation' => 'For custom endpoint with fips disabled and dualstack enabled', 'expect' => ['error' => 'Invalid Configuration: Dualstack and custom endpoint are not supported'], 'params' => ['Region' => 'us-east-1', 'UseFIPS' => false, 'UseDualStack' => true, 'Endpoint' => 'https://example.com']], ['documentation' => 'Missing region', 'expect' => ['error' => 'Invalid Configuration: Missing Region']], ['documentation' => 'Valid EndpointId with dualstack and FIPS disabled. i.e, IPv4 Only stack with no FIPS', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://abc123.456def.endpoints.email.amazonaws.com']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => false, 'Region' => 'us-east-1']], ['documentation' => 'Valid EndpointId with dualstack enabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://abc123.456def.endpoints.email.global.api.aws']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => true, 'UseFIPS' => false, 'Region' => 'us-west-2']], ['documentation' => 'Valid EndpointId with FIPS set, dualstack disabled', 'expect' => ['error' => 'Invalid Configuration: FIPS is not supported with multi-region endpoints'], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => true, 'Region' => 'ap-northeast-1']], ['documentation' => 'Valid EndpointId with both dualstack and FIPS enabled', 'expect' => ['error' => 'Invalid Configuration: FIPS is not supported with multi-region endpoints'], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => true, 'UseFIPS' => true, 'Region' => 'ap-northeast-2']], ['documentation' => 'Regular regional request, without EndpointId', 'expect' => ['endpoint' => ['url' => 'https://email.eu-west-1.amazonaws.com']], 'params' => ['UseDualStack' => false, 'Region' => 'eu-west-1']], ['documentation' => 'Invalid EndpointId (Invalid chars / format)', 'expect' => ['error' => 'EndpointId must be a valid host label'], 'params' => ['EndpointId' => 'badactor.com?foo=bar', 'UseDualStack' => false, 'Region' => 'eu-west-2']], ['documentation' => 'Invalid EndpointId (Empty)', 'expect' => ['error' => 'EndpointId must be a valid host label'], 'params' => ['EndpointId' => '', 'UseDualStack' => false, 'Region' => 'ap-south-1']], ['documentation' => 'Valid EndpointId with custom sdk endpoint', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://example.com']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'Region' => 'us-east-1', 'Endpoint' => 'https://example.com']], ['documentation' => 'Valid EndpointId with custom sdk endpoint with FIPS enabled', 'expect' => ['error' => 'Invalid Configuration: FIPS is not supported with multi-region endpoints'], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => true, 'Region' => 'us-east-1', 'Endpoint' => 'https://example.com']], ['documentation' => 'Gov IPv4 only: us-gov-west-1 primary, dualstack and FIPS disabled', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://abc123.456def.endpoints.email.us-gov.amazonaws.com']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => false, 'Region' => 'us-gov-west-1']], ['documentation' => 'Gov IPv4 only: us-gov-east-1, dualstack and FIPS disabled (proves both gov regions resolve identically)', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://abc123.456def.endpoints.email.us-gov.amazonaws.com']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => false, 'Region' => 'us-gov-east-1']], ['documentation' => 'Gov dualstack: us-gov-west-1, dualstack enabled, FIPS disabled (no global. prefix; api.aws not global.api.aws)', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://abc123.456def.endpoints.email.us-gov.api.aws']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => true, 'UseFIPS' => false, 'Region' => 'us-gov-west-1']], ['documentation' => 'Gov FIPS: us-gov-west-1, FIPS enabled, dualstack disabled — FIPS not supported with multi-region endpoints', 'expect' => ['error' => 'Invalid Configuration: FIPS is not supported with multi-region endpoints'], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => true, 'Region' => 'us-gov-west-1']], ['documentation' => 'Gov FIPS+dualstack: us-gov-west-1, both FIPS and dualstack enabled — FIPS check precedes dualstack branch selection', 'expect' => ['error' => 'Invalid Configuration: FIPS is not supported with multi-region endpoints'], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => true, 'UseFIPS' => true, 'Region' => 'us-gov-west-1']], ['documentation' => 'Gov custom SDK endpoint: us-gov-west-1, EndpointId set, custom Endpoint — passes through unchanged with SigV4a', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://example.com']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => false, 'Region' => 'us-gov-west-1', 'Endpoint' => 'https://example.com']], ['documentation' => 'China IPv4 regression: cn-north-1, dualstack disabled — endpoint uses aws-cn dnsSuffix (amazonaws.com.cn)', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://abc123.456def.endpoints.email.amazonaws.com.cn']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => false, 'Region' => 'cn-north-1']], ['documentation' => 'China dualstack regression: cn-north-1, dualstack enabled — uses global. prefix with aws-cn dualStackDnsSuffix (api.amazonwebservices.com.cn)', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://abc123.456def.endpoints.email.global.api.amazonwebservices.com.cn']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => true, 'UseFIPS' => false, 'Region' => 'cn-north-1']], ['documentation' => 'Gov custom SDK endpoint with FIPS: FIPS guard sits above the SDK passthrough, so error wins', 'expect' => ['error' => 'Invalid Configuration: FIPS is not supported with multi-region endpoints'], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => false, 'UseFIPS' => true, 'Region' => 'us-gov-west-1', 'Endpoint' => 'https://example.com']], ['documentation' => 'Gov dualstack OSU (us-gov-east-1) matches PDT dualstack output (us-gov.api.aws, no global. prefix)', 'expect' => ['endpoint' => ['properties' => ['authSchemes' => [['signingName' => 'ses', 'name' => 'sigv4a', 'signingRegionSet' => ['*']]]], 'url' => 'https://abc123.456def.endpoints.email.us-gov.api.aws']], 'params' => ['EndpointId' => 'abc123.456def', 'UseDualStack' => true, 'UseFIPS' => false, 'Region' => 'us-gov-east-1']]], 'version' => '1.0']
            ]
        );
    }

    /**
     * @return list<class-string>
     */
    public static function operations(): array
    {
        return [
            AssociateEmailIdentityCertificateOperation::class,
            BatchGetMetricDataOperation::class,
            CancelExportJobOperation::class,
            CreateConfigurationSetOperation::class,
            CreateConfigurationSetEventDestinationOperation::class,
            CreateContactOperation::class,
            CreateContactListOperation::class,
            CreateCustomVerificationEmailTemplateOperation::class,
            CreateDedicatedIpPoolOperation::class,
            CreateDeliverabilityTestReportOperation::class,
            CreateDnsSetupUrlOperation::class,
            CreateEmailIdentityOperation::class,
            CreateEmailIdentityPolicyOperation::class,
            CreateEmailTemplateOperation::class,
            CreateExportJobOperation::class,
            CreateImportJobOperation::class,
            CreateMultiRegionEndpointOperation::class,
            CreateTenantOperation::class,
            CreateTenantResourceAssociationOperation::class,
            DeleteConfigurationSetOperation::class,
            DeleteConfigurationSetEventDestinationOperation::class,
            DeleteContactOperation::class,
            DeleteContactListOperation::class,
            DeleteCustomVerificationEmailTemplateOperation::class,
            DeleteDedicatedIpPoolOperation::class,
            DeleteEmailIdentityOperation::class,
            DeleteEmailIdentityPolicyOperation::class,
            DeleteEmailTemplateOperation::class,
            DeleteMultiRegionEndpointOperation::class,
            DeleteSuppressedDestinationOperation::class,
            DeleteTenantOperation::class,
            DeleteTenantResourceAssociationOperation::class,
            DisassociateEmailIdentityCertificateOperation::class,
            GetAccountOperation::class,
            GetBlacklistReportsOperation::class,
            GetConfigurationSetOperation::class,
            GetConfigurationSetEventDestinationsOperation::class,
            GetContactOperation::class,
            GetContactListOperation::class,
            GetCustomVerificationEmailTemplateOperation::class,
            GetDedicatedIpOperation::class,
            GetDedicatedIpPoolOperation::class,
            GetDedicatedIpsOperation::class,
            GetDeliverabilityDashboardOptionsOperation::class,
            GetDeliverabilityTestReportOperation::class,
            GetDomainDeliverabilityCampaignOperation::class,
            GetDomainStatisticsReportOperation::class,
            GetEmailAddressInsightsOperation::class,
            GetEmailIdentityOperation::class,
            GetEmailIdentityPoliciesOperation::class,
            GetEmailTemplateOperation::class,
            GetExportJobOperation::class,
            GetHealthOperation::class,
            GetImportJobOperation::class,
            GetMessageInsightsOperation::class,
            GetMultiRegionEndpointOperation::class,
            GetRecommendationOperation::class,
            GetReputationEntityOperation::class,
            GetSuppressedDestinationOperation::class,
            GetTenantOperation::class,
            ListConfigurationSetsOperation::class,
            ListContactListsOperation::class,
            ListContactsOperation::class,
            ListCustomVerificationEmailTemplatesOperation::class,
            ListDedicatedIpPoolsOperation::class,
            ListDeliverabilityTestReportsOperation::class,
            ListDomainDeliverabilityCampaignsOperation::class,
            ListEmailIdentitiesOperation::class,
            ListEmailIdentityCertificatesOperation::class,
            ListEmailTemplatesOperation::class,
            ListExportJobsOperation::class,
            ListImportJobsOperation::class,
            ListMultiRegionEndpointsOperation::class,
            ListRecommendationEventsOperation::class,
            ListRecommendationsOperation::class,
            ListReputationEntitiesOperation::class,
            ListResourceTenantsOperation::class,
            ListSuppressedDestinationsOperation::class,
            ListTagsForResourceOperation::class,
            ListTenantResourcesOperation::class,
            ListTenantsOperation::class,
            PutAccountDedicatedIpWarmupAttributesOperation::class,
            PutAccountDeliveryAttributesOperation::class,
            PutAccountDetailsOperation::class,
            PutAccountPricingAttributesOperation::class,
            PutAccountSendingAttributesOperation::class,
            PutAccountSuppressionAttributesOperation::class,
            PutAccountVdmAttributesOperation::class,
            PutConfigurationSetArchivingOptionsOperation::class,
            PutConfigurationSetDeliveryOptionsOperation::class,
            PutConfigurationSetReputationOptionsOperation::class,
            PutConfigurationSetSendingOptionsOperation::class,
            PutConfigurationSetSuppressionOptionsOperation::class,
            PutConfigurationSetTrackingOptionsOperation::class,
            PutConfigurationSetVdmOptionsOperation::class,
            PutDedicatedIpInPoolOperation::class,
            PutDedicatedIpPoolScalingAttributesOperation::class,
            PutDedicatedIpWarmupAttributesOperation::class,
            PutDeliverabilityDashboardOptionOperation::class,
            PutEmailIdentityConfigurationSetAttributesOperation::class,
            PutEmailIdentityDkimAttributesOperation::class,
            PutEmailIdentityDkimSigningAttributesOperation::class,
            PutEmailIdentityFeedbackAttributesOperation::class,
            PutEmailIdentityMailFromAttributesOperation::class,
            PutSuppressedDestinationOperation::class,
            PutTenantSuppressionAttributesOperation::class,
            SendBulkEmailOperation::class,
            SendCustomVerificationEmailOperation::class,
            SendEmailOperation::class,
            TagResourceOperation::class,
            TestRenderEmailTemplateOperation::class,
            UntagResourceOperation::class,
            UpdateConfigurationSetOperation::class,
            UpdateConfigurationSetEventDestinationOperation::class,
            UpdateContactOperation::class,
            UpdateContactListOperation::class,
            UpdateCustomVerificationEmailTemplateOperation::class,
            UpdateEmailIdentityPolicyOperation::class,
            UpdateEmailTemplateOperation::class,
            UpdateRecommendationOperation::class,
            UpdateReputationEntityCustomerManagedStatusOperation::class,
            UpdateReputationEntityPolicyOperation::class
        ];
    }
}
