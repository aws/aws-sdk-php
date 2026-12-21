<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2;

use Aws\Services\Sesv2\Exception\AccountSuspendedException;
use Aws\Services\Sesv2\Exception\AlreadyExistsException;
use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\ConcurrentModificationException;
use Aws\Services\Sesv2\Exception\ConflictException;
use Aws\Services\Sesv2\Exception\DnsSetupNotSupportedException;
use Aws\Services\Sesv2\Exception\InternalServiceErrorException;
use Aws\Services\Sesv2\Exception\InvalidNextTokenException;
use Aws\Services\Sesv2\Exception\LimitExceededException;
use Aws\Services\Sesv2\Exception\MailFromDomainNotVerifiedException;
use Aws\Services\Sesv2\Exception\MessageRejectedException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\SendingPausedException;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\AssociateEmailIdentityCertificateRequest;
use Aws\Services\Sesv2\Input\BatchGetMetricDataRequest;
use Aws\Services\Sesv2\Input\CancelExportJobRequest;
use Aws\Services\Sesv2\Input\CreateConfigurationSetEventDestinationRequest;
use Aws\Services\Sesv2\Input\CreateConfigurationSetRequest;
use Aws\Services\Sesv2\Input\CreateContactListRequest;
use Aws\Services\Sesv2\Input\CreateContactRequest;
use Aws\Services\Sesv2\Input\CreateCustomVerificationEmailTemplateRequest;
use Aws\Services\Sesv2\Input\CreateDedicatedIpPoolRequest;
use Aws\Services\Sesv2\Input\CreateDeliverabilityTestReportRequest;
use Aws\Services\Sesv2\Input\CreateDnsSetupUrlRequest;
use Aws\Services\Sesv2\Input\CreateEmailIdentityPolicyRequest;
use Aws\Services\Sesv2\Input\CreateEmailIdentityRequest;
use Aws\Services\Sesv2\Input\CreateEmailTemplateRequest;
use Aws\Services\Sesv2\Input\CreateExportJobRequest;
use Aws\Services\Sesv2\Input\CreateImportJobRequest;
use Aws\Services\Sesv2\Input\CreateMultiRegionEndpointRequest;
use Aws\Services\Sesv2\Input\CreateTenantRequest;
use Aws\Services\Sesv2\Input\CreateTenantResourceAssociationRequest;
use Aws\Services\Sesv2\Input\DeleteConfigurationSetEventDestinationRequest;
use Aws\Services\Sesv2\Input\DeleteConfigurationSetRequest;
use Aws\Services\Sesv2\Input\DeleteContactListRequest;
use Aws\Services\Sesv2\Input\DeleteContactRequest;
use Aws\Services\Sesv2\Input\DeleteCustomVerificationEmailTemplateRequest;
use Aws\Services\Sesv2\Input\DeleteDedicatedIpPoolRequest;
use Aws\Services\Sesv2\Input\DeleteEmailIdentityPolicyRequest;
use Aws\Services\Sesv2\Input\DeleteEmailIdentityRequest;
use Aws\Services\Sesv2\Input\DeleteEmailTemplateRequest;
use Aws\Services\Sesv2\Input\DeleteMultiRegionEndpointRequest;
use Aws\Services\Sesv2\Input\DeleteSuppressedDestinationRequest;
use Aws\Services\Sesv2\Input\DeleteTenantRequest;
use Aws\Services\Sesv2\Input\DeleteTenantResourceAssociationRequest;
use Aws\Services\Sesv2\Input\DisassociateEmailIdentityCertificateRequest;
use Aws\Services\Sesv2\Input\GetAccountRequest;
use Aws\Services\Sesv2\Input\GetBlacklistReportsRequest;
use Aws\Services\Sesv2\Input\GetConfigurationSetEventDestinationsRequest;
use Aws\Services\Sesv2\Input\GetConfigurationSetRequest;
use Aws\Services\Sesv2\Input\GetContactListRequest;
use Aws\Services\Sesv2\Input\GetContactRequest;
use Aws\Services\Sesv2\Input\GetCustomVerificationEmailTemplateRequest;
use Aws\Services\Sesv2\Input\GetDedicatedIpPoolRequest;
use Aws\Services\Sesv2\Input\GetDedicatedIpRequest;
use Aws\Services\Sesv2\Input\GetDedicatedIpsRequest;
use Aws\Services\Sesv2\Input\GetDeliverabilityDashboardOptionsRequest;
use Aws\Services\Sesv2\Input\GetDeliverabilityTestReportRequest;
use Aws\Services\Sesv2\Input\GetDomainDeliverabilityCampaignRequest;
use Aws\Services\Sesv2\Input\GetDomainStatisticsReportRequest;
use Aws\Services\Sesv2\Input\GetEmailAddressInsightsRequest;
use Aws\Services\Sesv2\Input\GetEmailIdentityPoliciesRequest;
use Aws\Services\Sesv2\Input\GetEmailIdentityRequest;
use Aws\Services\Sesv2\Input\GetEmailTemplateRequest;
use Aws\Services\Sesv2\Input\GetExportJobRequest;
use Aws\Services\Sesv2\Input\GetHealthRequest;
use Aws\Services\Sesv2\Input\GetImportJobRequest;
use Aws\Services\Sesv2\Input\GetMessageInsightsRequest;
use Aws\Services\Sesv2\Input\GetMultiRegionEndpointRequest;
use Aws\Services\Sesv2\Input\GetRecommendationRequest;
use Aws\Services\Sesv2\Input\GetReputationEntityRequest;
use Aws\Services\Sesv2\Input\GetSuppressedDestinationRequest;
use Aws\Services\Sesv2\Input\GetTenantRequest;
use Aws\Services\Sesv2\Input\ListConfigurationSetsRequest;
use Aws\Services\Sesv2\Input\ListContactListsRequest;
use Aws\Services\Sesv2\Input\ListContactsRequest;
use Aws\Services\Sesv2\Input\ListCustomVerificationEmailTemplatesRequest;
use Aws\Services\Sesv2\Input\ListDedicatedIpPoolsRequest;
use Aws\Services\Sesv2\Input\ListDeliverabilityTestReportsRequest;
use Aws\Services\Sesv2\Input\ListDomainDeliverabilityCampaignsRequest;
use Aws\Services\Sesv2\Input\ListEmailIdentitiesRequest;
use Aws\Services\Sesv2\Input\ListEmailIdentityCertificatesRequest;
use Aws\Services\Sesv2\Input\ListEmailTemplatesRequest;
use Aws\Services\Sesv2\Input\ListExportJobsRequest;
use Aws\Services\Sesv2\Input\ListImportJobsRequest;
use Aws\Services\Sesv2\Input\ListMultiRegionEndpointsRequest;
use Aws\Services\Sesv2\Input\ListRecommendationEventsRequest;
use Aws\Services\Sesv2\Input\ListRecommendationsRequest;
use Aws\Services\Sesv2\Input\ListReputationEntitiesRequest;
use Aws\Services\Sesv2\Input\ListResourceTenantsRequest;
use Aws\Services\Sesv2\Input\ListSuppressedDestinationsRequest;
use Aws\Services\Sesv2\Input\ListTagsForResourceRequest;
use Aws\Services\Sesv2\Input\ListTenantResourcesRequest;
use Aws\Services\Sesv2\Input\ListTenantsRequest;
use Aws\Services\Sesv2\Input\PutAccountDedicatedIpWarmupAttributesRequest;
use Aws\Services\Sesv2\Input\PutAccountDeliveryAttributesRequest;
use Aws\Services\Sesv2\Input\PutAccountDetailsRequest;
use Aws\Services\Sesv2\Input\PutAccountPricingAttributesRequest;
use Aws\Services\Sesv2\Input\PutAccountSendingAttributesRequest;
use Aws\Services\Sesv2\Input\PutAccountSuppressionAttributesRequest;
use Aws\Services\Sesv2\Input\PutAccountVdmAttributesRequest;
use Aws\Services\Sesv2\Input\PutConfigurationSetArchivingOptionsRequest;
use Aws\Services\Sesv2\Input\PutConfigurationSetDeliveryOptionsRequest;
use Aws\Services\Sesv2\Input\PutConfigurationSetReputationOptionsRequest;
use Aws\Services\Sesv2\Input\PutConfigurationSetSendingOptionsRequest;
use Aws\Services\Sesv2\Input\PutConfigurationSetSuppressionOptionsRequest;
use Aws\Services\Sesv2\Input\PutConfigurationSetTrackingOptionsRequest;
use Aws\Services\Sesv2\Input\PutConfigurationSetVdmOptionsRequest;
use Aws\Services\Sesv2\Input\PutDedicatedIpInPoolRequest;
use Aws\Services\Sesv2\Input\PutDedicatedIpPoolScalingAttributesRequest;
use Aws\Services\Sesv2\Input\PutDedicatedIpWarmupAttributesRequest;
use Aws\Services\Sesv2\Input\PutDeliverabilityDashboardOptionRequest;
use Aws\Services\Sesv2\Input\PutEmailIdentityConfigurationSetAttributesRequest;
use Aws\Services\Sesv2\Input\PutEmailIdentityDkimAttributesRequest;
use Aws\Services\Sesv2\Input\PutEmailIdentityDkimSigningAttributesRequest;
use Aws\Services\Sesv2\Input\PutEmailIdentityFeedbackAttributesRequest;
use Aws\Services\Sesv2\Input\PutEmailIdentityMailFromAttributesRequest;
use Aws\Services\Sesv2\Input\PutSuppressedDestinationRequest;
use Aws\Services\Sesv2\Input\PutTenantSuppressionAttributesRequest;
use Aws\Services\Sesv2\Input\SendBulkEmailRequest;
use Aws\Services\Sesv2\Input\SendCustomVerificationEmailRequest;
use Aws\Services\Sesv2\Input\SendEmailRequest;
use Aws\Services\Sesv2\Input\TagResourceRequest;
use Aws\Services\Sesv2\Input\TestRenderEmailTemplateRequest;
use Aws\Services\Sesv2\Input\UntagResourceRequest;
use Aws\Services\Sesv2\Input\UpdateConfigurationSetEventDestinationRequest;
use Aws\Services\Sesv2\Input\UpdateConfigurationSetRequest;
use Aws\Services\Sesv2\Input\UpdateContactListRequest;
use Aws\Services\Sesv2\Input\UpdateContactRequest;
use Aws\Services\Sesv2\Input\UpdateCustomVerificationEmailTemplateRequest;
use Aws\Services\Sesv2\Input\UpdateEmailIdentityPolicyRequest;
use Aws\Services\Sesv2\Input\UpdateEmailTemplateRequest;
use Aws\Services\Sesv2\Input\UpdateRecommendationRequest;
use Aws\Services\Sesv2\Input\UpdateReputationEntityCustomerManagedStatusRequest;
use Aws\Services\Sesv2\Input\UpdateReputationEntityPolicyRequest;
use Aws\Services\Sesv2\Output\AssociateEmailIdentityCertificateResponse;
use Aws\Services\Sesv2\Output\BatchGetMetricDataResponse;
use Aws\Services\Sesv2\Output\CancelExportJobResponse;
use Aws\Services\Sesv2\Output\CreateConfigurationSetEventDestinationResponse;
use Aws\Services\Sesv2\Output\CreateConfigurationSetResponse;
use Aws\Services\Sesv2\Output\CreateContactListResponse;
use Aws\Services\Sesv2\Output\CreateContactResponse;
use Aws\Services\Sesv2\Output\CreateCustomVerificationEmailTemplateResponse;
use Aws\Services\Sesv2\Output\CreateDedicatedIpPoolResponse;
use Aws\Services\Sesv2\Output\CreateDeliverabilityTestReportResponse;
use Aws\Services\Sesv2\Output\CreateDnsSetupUrlResponse;
use Aws\Services\Sesv2\Output\CreateEmailIdentityPolicyResponse;
use Aws\Services\Sesv2\Output\CreateEmailIdentityResponse;
use Aws\Services\Sesv2\Output\CreateEmailTemplateResponse;
use Aws\Services\Sesv2\Output\CreateExportJobResponse;
use Aws\Services\Sesv2\Output\CreateImportJobResponse;
use Aws\Services\Sesv2\Output\CreateMultiRegionEndpointResponse;
use Aws\Services\Sesv2\Output\CreateTenantResourceAssociationResponse;
use Aws\Services\Sesv2\Output\CreateTenantResponse;
use Aws\Services\Sesv2\Output\DeleteConfigurationSetEventDestinationResponse;
use Aws\Services\Sesv2\Output\DeleteConfigurationSetResponse;
use Aws\Services\Sesv2\Output\DeleteContactListResponse;
use Aws\Services\Sesv2\Output\DeleteContactResponse;
use Aws\Services\Sesv2\Output\DeleteCustomVerificationEmailTemplateResponse;
use Aws\Services\Sesv2\Output\DeleteDedicatedIpPoolResponse;
use Aws\Services\Sesv2\Output\DeleteEmailIdentityPolicyResponse;
use Aws\Services\Sesv2\Output\DeleteEmailIdentityResponse;
use Aws\Services\Sesv2\Output\DeleteEmailTemplateResponse;
use Aws\Services\Sesv2\Output\DeleteMultiRegionEndpointResponse;
use Aws\Services\Sesv2\Output\DeleteSuppressedDestinationResponse;
use Aws\Services\Sesv2\Output\DeleteTenantResourceAssociationResponse;
use Aws\Services\Sesv2\Output\DeleteTenantResponse;
use Aws\Services\Sesv2\Output\DisassociateEmailIdentityCertificateResponse;
use Aws\Services\Sesv2\Output\GetAccountResponse;
use Aws\Services\Sesv2\Output\GetBlacklistReportsResponse;
use Aws\Services\Sesv2\Output\GetConfigurationSetEventDestinationsResponse;
use Aws\Services\Sesv2\Output\GetConfigurationSetResponse;
use Aws\Services\Sesv2\Output\GetContactListResponse;
use Aws\Services\Sesv2\Output\GetContactResponse;
use Aws\Services\Sesv2\Output\GetCustomVerificationEmailTemplateResponse;
use Aws\Services\Sesv2\Output\GetDedicatedIpPoolResponse;
use Aws\Services\Sesv2\Output\GetDedicatedIpResponse;
use Aws\Services\Sesv2\Output\GetDedicatedIpsResponse;
use Aws\Services\Sesv2\Output\GetDeliverabilityDashboardOptionsResponse;
use Aws\Services\Sesv2\Output\GetDeliverabilityTestReportResponse;
use Aws\Services\Sesv2\Output\GetDomainDeliverabilityCampaignResponse;
use Aws\Services\Sesv2\Output\GetDomainStatisticsReportResponse;
use Aws\Services\Sesv2\Output\GetEmailAddressInsightsResponse;
use Aws\Services\Sesv2\Output\GetEmailIdentityPoliciesResponse;
use Aws\Services\Sesv2\Output\GetEmailIdentityResponse;
use Aws\Services\Sesv2\Output\GetEmailTemplateResponse;
use Aws\Services\Sesv2\Output\GetExportJobResponse;
use Aws\Services\Sesv2\Output\GetHealthResponse;
use Aws\Services\Sesv2\Output\GetImportJobResponse;
use Aws\Services\Sesv2\Output\GetMessageInsightsResponse;
use Aws\Services\Sesv2\Output\GetMultiRegionEndpointResponse;
use Aws\Services\Sesv2\Output\GetRecommendationResponse;
use Aws\Services\Sesv2\Output\GetReputationEntityResponse;
use Aws\Services\Sesv2\Output\GetSuppressedDestinationResponse;
use Aws\Services\Sesv2\Output\GetTenantResponse;
use Aws\Services\Sesv2\Output\ListConfigurationSetsResponse;
use Aws\Services\Sesv2\Output\ListContactListsResponse;
use Aws\Services\Sesv2\Output\ListContactsResponse;
use Aws\Services\Sesv2\Output\ListCustomVerificationEmailTemplatesResponse;
use Aws\Services\Sesv2\Output\ListDedicatedIpPoolsResponse;
use Aws\Services\Sesv2\Output\ListDeliverabilityTestReportsResponse;
use Aws\Services\Sesv2\Output\ListDomainDeliverabilityCampaignsResponse;
use Aws\Services\Sesv2\Output\ListEmailIdentitiesResponse;
use Aws\Services\Sesv2\Output\ListEmailIdentityCertificatesResponse;
use Aws\Services\Sesv2\Output\ListEmailTemplatesResponse;
use Aws\Services\Sesv2\Output\ListExportJobsResponse;
use Aws\Services\Sesv2\Output\ListImportJobsResponse;
use Aws\Services\Sesv2\Output\ListMultiRegionEndpointsResponse;
use Aws\Services\Sesv2\Output\ListRecommendationEventsResponse;
use Aws\Services\Sesv2\Output\ListRecommendationsResponse;
use Aws\Services\Sesv2\Output\ListReputationEntitiesResponse;
use Aws\Services\Sesv2\Output\ListResourceTenantsResponse;
use Aws\Services\Sesv2\Output\ListSuppressedDestinationsResponse;
use Aws\Services\Sesv2\Output\ListTagsForResourceResponse;
use Aws\Services\Sesv2\Output\ListTenantResourcesResponse;
use Aws\Services\Sesv2\Output\ListTenantsResponse;
use Aws\Services\Sesv2\Output\PutAccountDedicatedIpWarmupAttributesResponse;
use Aws\Services\Sesv2\Output\PutAccountDeliveryAttributesResponse;
use Aws\Services\Sesv2\Output\PutAccountDetailsResponse;
use Aws\Services\Sesv2\Output\PutAccountPricingAttributesResponse;
use Aws\Services\Sesv2\Output\PutAccountSendingAttributesResponse;
use Aws\Services\Sesv2\Output\PutAccountSuppressionAttributesResponse;
use Aws\Services\Sesv2\Output\PutAccountVdmAttributesResponse;
use Aws\Services\Sesv2\Output\PutConfigurationSetArchivingOptionsResponse;
use Aws\Services\Sesv2\Output\PutConfigurationSetDeliveryOptionsResponse;
use Aws\Services\Sesv2\Output\PutConfigurationSetReputationOptionsResponse;
use Aws\Services\Sesv2\Output\PutConfigurationSetSendingOptionsResponse;
use Aws\Services\Sesv2\Output\PutConfigurationSetSuppressionOptionsResponse;
use Aws\Services\Sesv2\Output\PutConfigurationSetTrackingOptionsResponse;
use Aws\Services\Sesv2\Output\PutConfigurationSetVdmOptionsResponse;
use Aws\Services\Sesv2\Output\PutDedicatedIpInPoolResponse;
use Aws\Services\Sesv2\Output\PutDedicatedIpPoolScalingAttributesResponse;
use Aws\Services\Sesv2\Output\PutDedicatedIpWarmupAttributesResponse;
use Aws\Services\Sesv2\Output\PutDeliverabilityDashboardOptionResponse;
use Aws\Services\Sesv2\Output\PutEmailIdentityConfigurationSetAttributesResponse;
use Aws\Services\Sesv2\Output\PutEmailIdentityDkimAttributesResponse;
use Aws\Services\Sesv2\Output\PutEmailIdentityDkimSigningAttributesResponse;
use Aws\Services\Sesv2\Output\PutEmailIdentityFeedbackAttributesResponse;
use Aws\Services\Sesv2\Output\PutEmailIdentityMailFromAttributesResponse;
use Aws\Services\Sesv2\Output\PutSuppressedDestinationResponse;
use Aws\Services\Sesv2\Output\PutTenantSuppressionAttributesResponse;
use Aws\Services\Sesv2\Output\SendBulkEmailResponse;
use Aws\Services\Sesv2\Output\SendCustomVerificationEmailResponse;
use Aws\Services\Sesv2\Output\SendEmailResponse;
use Aws\Services\Sesv2\Output\TagResourceResponse;
use Aws\Services\Sesv2\Output\TestRenderEmailTemplateResponse;
use Aws\Services\Sesv2\Output\UntagResourceResponse;
use Aws\Services\Sesv2\Output\UpdateConfigurationSetEventDestinationResponse;
use Aws\Services\Sesv2\Output\UpdateConfigurationSetResponse;
use Aws\Services\Sesv2\Output\UpdateContactListResponse;
use Aws\Services\Sesv2\Output\UpdateContactResponse;
use Aws\Services\Sesv2\Output\UpdateCustomVerificationEmailTemplateResponse;
use Aws\Services\Sesv2\Output\UpdateEmailIdentityPolicyResponse;
use Aws\Services\Sesv2\Output\UpdateEmailTemplateResponse;
use Aws\Services\Sesv2\Output\UpdateRecommendationResponse;
use Aws\Services\Sesv2\Output\UpdateReputationEntityCustomerManagedStatusResponse;
use Aws\Services\Sesv2\Output\UpdateReputationEntityPolicyResponse;
use Aws\Services\Sesv2\Shape\AccountDetails;
use Aws\Services\Sesv2\Shape\AccountSharedPoolDeliveryMode;
use Aws\Services\Sesv2\Shape\ArchivingOptions;
use Aws\Services\Sesv2\Shape\Attachment;
use Aws\Services\Sesv2\Shape\AttachmentContentDisposition;
use Aws\Services\Sesv2\Shape\AttachmentContentTransferEncoding;
use Aws\Services\Sesv2\Shape\BatchGetMetricDataQuery;
use Aws\Services\Sesv2\Shape\BehaviorOnMxFailure;
use Aws\Services\Sesv2\Shape\BlacklistEntry;
use Aws\Services\Sesv2\Shape\Body;
use Aws\Services\Sesv2\Shape\Bounce;
use Aws\Services\Sesv2\Shape\BounceType;
use Aws\Services\Sesv2\Shape\BulkEmailContent;
use Aws\Services\Sesv2\Shape\BulkEmailEntry;
use Aws\Services\Sesv2\Shape\BulkEmailEntryResult;
use Aws\Services\Sesv2\Shape\BulkEmailStatus;
use Aws\Services\Sesv2\Shape\CloudWatchDestination;
use Aws\Services\Sesv2\Shape\CloudWatchDimensionConfiguration;
use Aws\Services\Sesv2\Shape\Complaint;
use Aws\Services\Sesv2\Shape\ConfigurationOverrides;
use Aws\Services\Sesv2\Shape\ConfigurationSetFilterKey;
use Aws\Services\Sesv2\Shape\ConfigurationSetListManagementOptions;
use Aws\Services\Sesv2\Shape\Contact;
use Aws\Services\Sesv2\Shape\ContactAttributeBooleanExpression;
use Aws\Services\Sesv2\Shape\ContactAttributeBooleanOperator;
use Aws\Services\Sesv2\Shape\ContactAttributeDateExpression;
use Aws\Services\Sesv2\Shape\ContactAttributeDateOperator;
use Aws\Services\Sesv2\Shape\ContactAttributeExistenceExpression;
use Aws\Services\Sesv2\Shape\ContactAttributeExistenceOperator;
use Aws\Services\Sesv2\Shape\ContactAttributeExpression;
use Aws\Services\Sesv2\Shape\ContactAttributeFilter;
use Aws\Services\Sesv2\Shape\ContactAttributeFilterGroup;
use Aws\Services\Sesv2\Shape\ContactAttributeLogicalOperator;
use Aws\Services\Sesv2\Shape\ContactAttributeNumberExpression;
use Aws\Services\Sesv2\Shape\ContactAttributeNumberOperator;
use Aws\Services\Sesv2\Shape\ContactAttributeStringExpression;
use Aws\Services\Sesv2\Shape\ContactAttributeStringOperator;
use Aws\Services\Sesv2\Shape\ContactAttributeType;
use Aws\Services\Sesv2\Shape\ContactAttributesSchemaDetail;
use Aws\Services\Sesv2\Shape\ContactAttributesSchemaStatus;
use Aws\Services\Sesv2\Shape\ContactLanguage;
use Aws\Services\Sesv2\Shape\ContactList;
use Aws\Services\Sesv2\Shape\ContactListDestination;
use Aws\Services\Sesv2\Shape\ContactListImportAction;
use Aws\Services\Sesv2\Shape\ContactListOptions;
use Aws\Services\Sesv2\Shape\Content;
use Aws\Services\Sesv2\Shape\CustomVerificationEmailTemplateMetadata;
use Aws\Services\Sesv2\Shape\DailyVolume;
use Aws\Services\Sesv2\Shape\DashboardAttributes;
use Aws\Services\Sesv2\Shape\DashboardOptions;
use Aws\Services\Sesv2\Shape\DataFormat;
use Aws\Services\Sesv2\Shape\DedicatedIp;
use Aws\Services\Sesv2\Shape\DedicatedIpPool;
use Aws\Services\Sesv2\Shape\DefaultContactSubscriptionStatus;
use Aws\Services\Sesv2\Shape\DefaultSigningScheme;
use Aws\Services\Sesv2\Shape\DeliverabilityDashboardAccountStatus;
use Aws\Services\Sesv2\Shape\DeliverabilityTestReport;
use Aws\Services\Sesv2\Shape\DeliverabilityTestStatus;
use Aws\Services\Sesv2\Shape\DeliveryAttributes;
use Aws\Services\Sesv2\Shape\DeliveryEventType;
use Aws\Services\Sesv2\Shape\DeliveryOptions;
use Aws\Services\Sesv2\Shape\Destination;
use Aws\Services\Sesv2\Shape\Details;
use Aws\Services\Sesv2\Shape\DimensionValueSource;
use Aws\Services\Sesv2\Shape\DkimAttributes;
use Aws\Services\Sesv2\Shape\DkimSigningAttributes;
use Aws\Services\Sesv2\Shape\DkimSigningAttributesOrigin;
use Aws\Services\Sesv2\Shape\DkimSigningKeyLength;
use Aws\Services\Sesv2\Shape\DkimStatus;
use Aws\Services\Sesv2\Shape\DnsSetupBimi;
use Aws\Services\Sesv2\Shape\DnsSetupDkim;
use Aws\Services\Sesv2\Shape\DnsSetupDmarc;
use Aws\Services\Sesv2\Shape\DnsSetupMailFrom;
use Aws\Services\Sesv2\Shape\DnsSetupRecords;
use Aws\Services\Sesv2\Shape\DnsSetupRecordsOutcome;
use Aws\Services\Sesv2\Shape\DnsSetupRecordsResult;
use Aws\Services\Sesv2\Shape\DnsSetupSkipReason;
use Aws\Services\Sesv2\Shape\DnsSetupTracking;
use Aws\Services\Sesv2\Shape\DomainDeliverabilityCampaign;
use Aws\Services\Sesv2\Shape\DomainDeliverabilityTrackingOption;
use Aws\Services\Sesv2\Shape\DomainIspPlacement;
use Aws\Services\Sesv2\Shape\EmailAddressInsightsConfidenceVerdict;
use Aws\Services\Sesv2\Shape\EmailAddressInsightsMailboxEvaluations;
use Aws\Services\Sesv2\Shape\EmailAddressInsightsVerdict;
use Aws\Services\Sesv2\Shape\EmailAddressValidation;
use Aws\Services\Sesv2\Shape\EmailAddressValidationConfidenceVerdictThreshold;
use Aws\Services\Sesv2\Shape\EmailContent;
use Aws\Services\Sesv2\Shape\EmailInsights;
use Aws\Services\Sesv2\Shape\EmailTemplateContent;
use Aws\Services\Sesv2\Shape\EmailTemplateMetadata;
use Aws\Services\Sesv2\Shape\EngagementEventType;
use Aws\Services\Sesv2\Shape\EventBridgeDestination;
use Aws\Services\Sesv2\Shape\EventDestination;
use Aws\Services\Sesv2\Shape\EventDestinationDefinition;
use Aws\Services\Sesv2\Shape\EventDetails;
use Aws\Services\Sesv2\Shape\EventType;
use Aws\Services\Sesv2\Shape\ExportDataSource;
use Aws\Services\Sesv2\Shape\ExportDestination;
use Aws\Services\Sesv2\Shape\ExportJobSummary;
use Aws\Services\Sesv2\Shape\ExportMetric;
use Aws\Services\Sesv2\Shape\ExportSourceType;
use Aws\Services\Sesv2\Shape\ExportStatistics;
use Aws\Services\Sesv2\Shape\FailureInfo;
use Aws\Services\Sesv2\Shape\FeatureStatus;
use Aws\Services\Sesv2\Shape\GuardianAttributes;
use Aws\Services\Sesv2\Shape\GuardianOptions;
use Aws\Services\Sesv2\Shape\HealthIssue;
use Aws\Services\Sesv2\Shape\HealthStatus;
use Aws\Services\Sesv2\Shape\HealthStatusReason;
use Aws\Services\Sesv2\Shape\HealthVital;
use Aws\Services\Sesv2\Shape\HealthVitalName;
use Aws\Services\Sesv2\Shape\HttpsPolicy;
use Aws\Services\Sesv2\Shape\IdentityCertificate;
use Aws\Services\Sesv2\Shape\IdentityCertificateStatus;
use Aws\Services\Sesv2\Shape\IdentityFilterKey;
use Aws\Services\Sesv2\Shape\IdentityInfo;
use Aws\Services\Sesv2\Shape\IdentityType;
use Aws\Services\Sesv2\Shape\ImportDataSource;
use Aws\Services\Sesv2\Shape\ImportDestination;
use Aws\Services\Sesv2\Shape\ImportDestinationType;
use Aws\Services\Sesv2\Shape\ImportJobSummary;
use Aws\Services\Sesv2\Shape\InboxPlacementTrackingOption;
use Aws\Services\Sesv2\Shape\InsightsEvent;
use Aws\Services\Sesv2\Shape\IspPlacement;
use Aws\Services\Sesv2\Shape\JobStatus;
use Aws\Services\Sesv2\Shape\KinesisFirehoseDestination;
use Aws\Services\Sesv2\Shape\ListContactsFilter;
use Aws\Services\Sesv2\Shape\ListManagementOptions;
use Aws\Services\Sesv2\Shape\ListRecommendationsFilterKey;
use Aws\Services\Sesv2\Shape\ListTenantResourcesFilterKey;
use Aws\Services\Sesv2\Shape\ListTenantsFilterKey;
use Aws\Services\Sesv2\Shape\MailFromAttributes;
use Aws\Services\Sesv2\Shape\MailFromDomainStatus;
use Aws\Services\Sesv2\Shape\MailType;
use Aws\Services\Sesv2\Shape\MailboxValidation;
use Aws\Services\Sesv2\Shape\Message;
use Aws\Services\Sesv2\Shape\MessageHeader;
use Aws\Services\Sesv2\Shape\MessageInsightsDataSource;
use Aws\Services\Sesv2\Shape\MessageInsightsFilters;
use Aws\Services\Sesv2\Shape\MessageSecurityOptions;
use Aws\Services\Sesv2\Shape\MessageTag;
use Aws\Services\Sesv2\Shape\MessageThreading;
use Aws\Services\Sesv2\Shape\Metric;
use Aws\Services\Sesv2\Shape\MetricAggregation;
use Aws\Services\Sesv2\Shape\MetricDataError;
use Aws\Services\Sesv2\Shape\MetricDataResult;
use Aws\Services\Sesv2\Shape\MetricDimensionName;
use Aws\Services\Sesv2\Shape\MetricNamespace;
use Aws\Services\Sesv2\Shape\MetricsDataSource;
use Aws\Services\Sesv2\Shape\MultiRegionEndpoint;
use Aws\Services\Sesv2\Shape\NoContactListOptions;
use Aws\Services\Sesv2\Shape\OverallVolume;
use Aws\Services\Sesv2\Shape\PinpointDestination;
use Aws\Services\Sesv2\Shape\PlacementStatistics;
use Aws\Services\Sesv2\Shape\PricingAttributes;
use Aws\Services\Sesv2\Shape\PricingPlan;
use Aws\Services\Sesv2\Shape\QueryErrorCode;
use Aws\Services\Sesv2\Shape\RawMessage;
use Aws\Services\Sesv2\Shape\Recommendation;
use Aws\Services\Sesv2\Shape\RecommendationAction;
use Aws\Services\Sesv2\Shape\RecommendationActionMode;
use Aws\Services\Sesv2\Shape\RecommendationActionReversibility;
use Aws\Services\Sesv2\Shape\RecommendationActionStatus;
use Aws\Services\Sesv2\Shape\RecommendationActionType;
use Aws\Services\Sesv2\Shape\RecommendationDecision;
use Aws\Services\Sesv2\Shape\RecommendationDetails;
use Aws\Services\Sesv2\Shape\RecommendationEvent;
use Aws\Services\Sesv2\Shape\RecommendationEventType;
use Aws\Services\Sesv2\Shape\RecommendationImpact;
use Aws\Services\Sesv2\Shape\RecommendationStatus;
use Aws\Services\Sesv2\Shape\RecommendationType;
use Aws\Services\Sesv2\Shape\ReplacementEmailContent;
use Aws\Services\Sesv2\Shape\ReplacementTemplate;
use Aws\Services\Sesv2\Shape\ReputationEntity;
use Aws\Services\Sesv2\Shape\ReputationEntityFilterKey;
use Aws\Services\Sesv2\Shape\ReputationEntityType;
use Aws\Services\Sesv2\Shape\ReputationOptions;
use Aws\Services\Sesv2\Shape\ResourceTenantMetadata;
use Aws\Services\Sesv2\Shape\ResourceType;
use Aws\Services\Sesv2\Shape\ReviewDetails;
use Aws\Services\Sesv2\Shape\ReviewStatus;
use Aws\Services\Sesv2\Shape\Route;
use Aws\Services\Sesv2\Shape\RouteDetails;
use Aws\Services\Sesv2\Shape\SOARecord;
use Aws\Services\Sesv2\Shape\ScalingMode;
use Aws\Services\Sesv2\Shape\SendQuota;
use Aws\Services\Sesv2\Shape\SendingOptions;
use Aws\Services\Sesv2\Shape\SendingStatus;
use Aws\Services\Sesv2\Shape\SharedPoolDeliveryMode;
use Aws\Services\Sesv2\Shape\SignatureFormat;
use Aws\Services\Sesv2\Shape\SigningScheme;
use Aws\Services\Sesv2\Shape\SmimeSigningScheme;
use Aws\Services\Sesv2\Shape\SnsDestination;
use Aws\Services\Sesv2\Shape\SortOrder;
use Aws\Services\Sesv2\Shape\Status;
use Aws\Services\Sesv2\Shape\StatusRecord;
use Aws\Services\Sesv2\Shape\SubscriptionStatus;
use Aws\Services\Sesv2\Shape\SuppressedDestination;
use Aws\Services\Sesv2\Shape\SuppressedDestinationAttributes;
use Aws\Services\Sesv2\Shape\SuppressedDestinationSummary;
use Aws\Services\Sesv2\Shape\SuppressionAttributes;
use Aws\Services\Sesv2\Shape\SuppressionConditionThreshold;
use Aws\Services\Sesv2\Shape\SuppressionConfidenceThreshold;
use Aws\Services\Sesv2\Shape\SuppressionConfidenceVerdictThreshold;
use Aws\Services\Sesv2\Shape\SuppressionListDestination;
use Aws\Services\Sesv2\Shape\SuppressionListImportAction;
use Aws\Services\Sesv2\Shape\SuppressionListReason;
use Aws\Services\Sesv2\Shape\SuppressionListScope;
use Aws\Services\Sesv2\Shape\SuppressionOptions;
use Aws\Services\Sesv2\Shape\SuppressionValidationAttributes;
use Aws\Services\Sesv2\Shape\SuppressionValidationOptions;
use Aws\Services\Sesv2\Shape\Tag;
use Aws\Services\Sesv2\Shape\Template;
use Aws\Services\Sesv2\Shape\Tenant;
use Aws\Services\Sesv2\Shape\TenantInfo;
use Aws\Services\Sesv2\Shape\TenantResource;
use Aws\Services\Sesv2\Shape\TenantSuppressionAttributes;
use Aws\Services\Sesv2\Shape\TlsPolicy;
use Aws\Services\Sesv2\Shape\Topic;
use Aws\Services\Sesv2\Shape\TopicFilter;
use Aws\Services\Sesv2\Shape\TopicPreference;
use Aws\Services\Sesv2\Shape\TrackingConfigurationOverrides;
use Aws\Services\Sesv2\Shape\TrackingOptions;
use Aws\Services\Sesv2\Shape\VdmAttributes;
use Aws\Services\Sesv2\Shape\VdmOptions;
use Aws\Services\Sesv2\Shape\VerificationError;
use Aws\Services\Sesv2\Shape\VerificationInfo;
use Aws\Services\Sesv2\Shape\VerificationStatus;
use Aws\Services\Sesv2\Shape\VolumeStatistics;
use Aws\Services\Sesv2\Shape\WarmupStatus;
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
    public static Schema $AccountDetails;
    public static Schema $AccountSuspendedException;
    public static Schema $AlreadyExistsException;
    public static Schema $ArchivingOptions;
    public static Schema $AssociateEmailIdentityCertificateRequest;
    public static Schema $AssociateEmailIdentityCertificateResponse;
    public static Schema $Attachment;
    public static Schema $BadRequestException;
    public static Schema $BatchGetMetricDataQuery;
    public static Schema $BatchGetMetricDataRequest;
    public static Schema $BatchGetMetricDataResponse;
    public static Schema $BlacklistEntry;
    public static Schema $Body;
    public static Schema $Bounce;
    public static Schema $BulkEmailContent;
    public static Schema $BulkEmailEntry;
    public static Schema $BulkEmailEntryResult;
    public static Schema $CancelExportJobRequest;
    public static Schema $CancelExportJobResponse;
    public static Schema $CloudWatchDestination;
    public static Schema $CloudWatchDimensionConfiguration;
    public static Schema $Complaint;
    public static Schema $ConcurrentModificationException;
    public static Schema $ConfigurationOverrides;
    public static Schema $ConfigurationSetListManagementOptions;
    public static Schema $ConflictException;
    public static Schema $Contact;
    public static Schema $ContactAttributeBooleanExpression;
    public static Schema $ContactAttributeDateExpression;
    public static Schema $ContactAttributeExistenceExpression;
    public static Schema $ContactAttributeFilter;
    public static Schema $ContactAttributeFilterGroup;
    public static Schema $ContactAttributeNumberExpression;
    public static Schema $ContactAttributeStringExpression;
    public static Schema $ContactAttributesSchemaDetail;
    public static Schema $ContactList;
    public static Schema $ContactListDestination;
    public static Schema $Content;
    public static Schema $CreateConfigurationSetEventDestinationRequest;
    public static Schema $CreateConfigurationSetEventDestinationResponse;
    public static Schema $CreateConfigurationSetRequest;
    public static Schema $CreateConfigurationSetResponse;
    public static Schema $CreateContactListRequest;
    public static Schema $CreateContactListResponse;
    public static Schema $CreateContactRequest;
    public static Schema $CreateContactResponse;
    public static Schema $CreateCustomVerificationEmailTemplateRequest;
    public static Schema $CreateCustomVerificationEmailTemplateResponse;
    public static Schema $CreateDedicatedIpPoolRequest;
    public static Schema $CreateDedicatedIpPoolResponse;
    public static Schema $CreateDeliverabilityTestReportRequest;
    public static Schema $CreateDeliverabilityTestReportResponse;
    public static Schema $CreateDnsSetupUrlRequest;
    public static Schema $CreateDnsSetupUrlResponse;
    public static Schema $CreateEmailIdentityPolicyRequest;
    public static Schema $CreateEmailIdentityPolicyResponse;
    public static Schema $CreateEmailIdentityRequest;
    public static Schema $CreateEmailIdentityResponse;
    public static Schema $CreateEmailTemplateRequest;
    public static Schema $CreateEmailTemplateResponse;
    public static Schema $CreateExportJobRequest;
    public static Schema $CreateExportJobResponse;
    public static Schema $CreateImportJobRequest;
    public static Schema $CreateImportJobResponse;
    public static Schema $CreateMultiRegionEndpointRequest;
    public static Schema $CreateMultiRegionEndpointResponse;
    public static Schema $CreateTenantRequest;
    public static Schema $CreateTenantResourceAssociationRequest;
    public static Schema $CreateTenantResourceAssociationResponse;
    public static Schema $CreateTenantResponse;
    public static Schema $CustomVerificationEmailTemplateMetadata;
    public static Schema $DailyVolume;
    public static Schema $DashboardAttributes;
    public static Schema $DashboardOptions;
    public static Schema $DedicatedIp;
    public static Schema $DedicatedIpPool;
    public static Schema $DefaultSigningScheme;
    public static Schema $DeleteConfigurationSetEventDestinationRequest;
    public static Schema $DeleteConfigurationSetEventDestinationResponse;
    public static Schema $DeleteConfigurationSetRequest;
    public static Schema $DeleteConfigurationSetResponse;
    public static Schema $DeleteContactListRequest;
    public static Schema $DeleteContactListResponse;
    public static Schema $DeleteContactRequest;
    public static Schema $DeleteContactResponse;
    public static Schema $DeleteCustomVerificationEmailTemplateRequest;
    public static Schema $DeleteCustomVerificationEmailTemplateResponse;
    public static Schema $DeleteDedicatedIpPoolRequest;
    public static Schema $DeleteDedicatedIpPoolResponse;
    public static Schema $DeleteEmailIdentityPolicyRequest;
    public static Schema $DeleteEmailIdentityPolicyResponse;
    public static Schema $DeleteEmailIdentityRequest;
    public static Schema $DeleteEmailIdentityResponse;
    public static Schema $DeleteEmailTemplateRequest;
    public static Schema $DeleteEmailTemplateResponse;
    public static Schema $DeleteMultiRegionEndpointRequest;
    public static Schema $DeleteMultiRegionEndpointResponse;
    public static Schema $DeleteSuppressedDestinationRequest;
    public static Schema $DeleteSuppressedDestinationResponse;
    public static Schema $DeleteTenantRequest;
    public static Schema $DeleteTenantResourceAssociationRequest;
    public static Schema $DeleteTenantResourceAssociationResponse;
    public static Schema $DeleteTenantResponse;
    public static Schema $DeliverabilityTestReport;
    public static Schema $DeliveryAttributes;
    public static Schema $DeliveryOptions;
    public static Schema $Destination;
    public static Schema $Details;
    public static Schema $DisassociateEmailIdentityCertificateRequest;
    public static Schema $DisassociateEmailIdentityCertificateResponse;
    public static Schema $DkimAttributes;
    public static Schema $DkimSigningAttributes;
    public static Schema $DnsSetupBimi;
    public static Schema $DnsSetupDkim;
    public static Schema $DnsSetupDmarc;
    public static Schema $DnsSetupMailFrom;
    public static Schema $DnsSetupNotSupportedException;
    public static Schema $DnsSetupRecords;
    public static Schema $DnsSetupRecordsResult;
    public static Schema $DnsSetupTracking;
    public static Schema $DomainDeliverabilityCampaign;
    public static Schema $DomainDeliverabilityTrackingOption;
    public static Schema $DomainIspPlacement;
    public static Schema $EmailAddressInsightsMailboxEvaluations;
    public static Schema $EmailAddressInsightsVerdict;
    public static Schema $EmailAddressValidation;
    public static Schema $EmailContent;
    public static Schema $EmailInsights;
    public static Schema $EmailTemplateContent;
    public static Schema $EmailTemplateMetadata;
    public static Schema $EventBridgeDestination;
    public static Schema $EventDestination;
    public static Schema $EventDestinationDefinition;
    public static Schema $EventDetails;
    public static Schema $ExportDataSource;
    public static Schema $ExportDestination;
    public static Schema $ExportJobSummary;
    public static Schema $ExportMetric;
    public static Schema $ExportStatistics;
    public static Schema $FailureInfo;
    public static Schema $GetAccountRequest;
    public static Schema $GetAccountResponse;
    public static Schema $GetBlacklistReportsRequest;
    public static Schema $GetBlacklistReportsResponse;
    public static Schema $GetConfigurationSetEventDestinationsRequest;
    public static Schema $GetConfigurationSetEventDestinationsResponse;
    public static Schema $GetConfigurationSetRequest;
    public static Schema $GetConfigurationSetResponse;
    public static Schema $GetContactListRequest;
    public static Schema $GetContactListResponse;
    public static Schema $GetContactRequest;
    public static Schema $GetContactResponse;
    public static Schema $GetCustomVerificationEmailTemplateRequest;
    public static Schema $GetCustomVerificationEmailTemplateResponse;
    public static Schema $GetDedicatedIpPoolRequest;
    public static Schema $GetDedicatedIpPoolResponse;
    public static Schema $GetDedicatedIpRequest;
    public static Schema $GetDedicatedIpResponse;
    public static Schema $GetDedicatedIpsRequest;
    public static Schema $GetDedicatedIpsResponse;
    public static Schema $GetDeliverabilityDashboardOptionsRequest;
    public static Schema $GetDeliverabilityDashboardOptionsResponse;
    public static Schema $GetDeliverabilityTestReportRequest;
    public static Schema $GetDeliverabilityTestReportResponse;
    public static Schema $GetDomainDeliverabilityCampaignRequest;
    public static Schema $GetDomainDeliverabilityCampaignResponse;
    public static Schema $GetDomainStatisticsReportRequest;
    public static Schema $GetDomainStatisticsReportResponse;
    public static Schema $GetEmailAddressInsightsRequest;
    public static Schema $GetEmailAddressInsightsResponse;
    public static Schema $GetEmailIdentityPoliciesRequest;
    public static Schema $GetEmailIdentityPoliciesResponse;
    public static Schema $GetEmailIdentityRequest;
    public static Schema $GetEmailIdentityResponse;
    public static Schema $GetEmailTemplateRequest;
    public static Schema $GetEmailTemplateResponse;
    public static Schema $GetExportJobRequest;
    public static Schema $GetExportJobResponse;
    public static Schema $GetHealthRequest;
    public static Schema $GetHealthResponse;
    public static Schema $GetImportJobRequest;
    public static Schema $GetImportJobResponse;
    public static Schema $GetMessageInsightsRequest;
    public static Schema $GetMessageInsightsResponse;
    public static Schema $GetMultiRegionEndpointRequest;
    public static Schema $GetMultiRegionEndpointResponse;
    public static Schema $GetRecommendationRequest;
    public static Schema $GetRecommendationResponse;
    public static Schema $GetReputationEntityRequest;
    public static Schema $GetReputationEntityResponse;
    public static Schema $GetSuppressedDestinationRequest;
    public static Schema $GetSuppressedDestinationResponse;
    public static Schema $GetTenantRequest;
    public static Schema $GetTenantResponse;
    public static Schema $GuardianAttributes;
    public static Schema $GuardianOptions;
    public static Schema $HealthIssue;
    public static Schema $HealthVital;
    public static Schema $IdentityCertificate;
    public static Schema $IdentityInfo;
    public static Schema $ImportDataSource;
    public static Schema $ImportDestination;
    public static Schema $ImportJobSummary;
    public static Schema $InboxPlacementTrackingOption;
    public static Schema $InsightsEvent;
    public static Schema $InternalServiceErrorException;
    public static Schema $InvalidNextTokenException;
    public static Schema $IspPlacement;
    public static Schema $KinesisFirehoseDestination;
    public static Schema $LimitExceededException;
    public static Schema $ListConfigurationSetsRequest;
    public static Schema $ListConfigurationSetsResponse;
    public static Schema $ListContactListsRequest;
    public static Schema $ListContactListsResponse;
    public static Schema $ListContactsFilter;
    public static Schema $ListContactsRequest;
    public static Schema $ListContactsResponse;
    public static Schema $ListCustomVerificationEmailTemplatesRequest;
    public static Schema $ListCustomVerificationEmailTemplatesResponse;
    public static Schema $ListDedicatedIpPoolsRequest;
    public static Schema $ListDedicatedIpPoolsResponse;
    public static Schema $ListDeliverabilityTestReportsRequest;
    public static Schema $ListDeliverabilityTestReportsResponse;
    public static Schema $ListDomainDeliverabilityCampaignsRequest;
    public static Schema $ListDomainDeliverabilityCampaignsResponse;
    public static Schema $ListEmailIdentitiesRequest;
    public static Schema $ListEmailIdentitiesResponse;
    public static Schema $ListEmailIdentityCertificatesRequest;
    public static Schema $ListEmailIdentityCertificatesResponse;
    public static Schema $ListEmailTemplatesRequest;
    public static Schema $ListEmailTemplatesResponse;
    public static Schema $ListExportJobsRequest;
    public static Schema $ListExportJobsResponse;
    public static Schema $ListImportJobsRequest;
    public static Schema $ListImportJobsResponse;
    public static Schema $ListManagementOptions;
    public static Schema $ListMultiRegionEndpointsRequest;
    public static Schema $ListMultiRegionEndpointsResponse;
    public static Schema $ListRecommendationEventsRequest;
    public static Schema $ListRecommendationEventsResponse;
    public static Schema $ListRecommendationsRequest;
    public static Schema $ListRecommendationsResponse;
    public static Schema $ListReputationEntitiesRequest;
    public static Schema $ListReputationEntitiesResponse;
    public static Schema $ListResourceTenantsRequest;
    public static Schema $ListResourceTenantsResponse;
    public static Schema $ListSuppressedDestinationsRequest;
    public static Schema $ListSuppressedDestinationsResponse;
    public static Schema $ListTagsForResourceRequest;
    public static Schema $ListTagsForResourceResponse;
    public static Schema $ListTenantResourcesRequest;
    public static Schema $ListTenantResourcesResponse;
    public static Schema $ListTenantsRequest;
    public static Schema $ListTenantsResponse;
    public static Schema $MailFromAttributes;
    public static Schema $MailFromDomainNotVerifiedException;
    public static Schema $MailboxValidation;
    public static Schema $Message;
    public static Schema $MessageHeader;
    public static Schema $MessageInsightsDataSource;
    public static Schema $MessageInsightsFilters;
    public static Schema $MessageRejectedException;
    public static Schema $MessageSecurityOptions;
    public static Schema $MessageTag;
    public static Schema $MessageThreading;
    public static Schema $MetricDataError;
    public static Schema $MetricDataResult;
    public static Schema $MetricsDataSource;
    public static Schema $MultiRegionEndpoint;
    public static Schema $NoContactListOptions;
    public static Schema $NotFoundException;
    public static Schema $OverallVolume;
    public static Schema $PinpointDestination;
    public static Schema $PlacementStatistics;
    public static Schema $PricingAttributes;
    public static Schema $PutAccountDedicatedIpWarmupAttributesRequest;
    public static Schema $PutAccountDedicatedIpWarmupAttributesResponse;
    public static Schema $PutAccountDeliveryAttributesRequest;
    public static Schema $PutAccountDeliveryAttributesResponse;
    public static Schema $PutAccountDetailsRequest;
    public static Schema $PutAccountDetailsResponse;
    public static Schema $PutAccountPricingAttributesRequest;
    public static Schema $PutAccountPricingAttributesResponse;
    public static Schema $PutAccountSendingAttributesRequest;
    public static Schema $PutAccountSendingAttributesResponse;
    public static Schema $PutAccountSuppressionAttributesRequest;
    public static Schema $PutAccountSuppressionAttributesResponse;
    public static Schema $PutAccountVdmAttributesRequest;
    public static Schema $PutAccountVdmAttributesResponse;
    public static Schema $PutConfigurationSetArchivingOptionsRequest;
    public static Schema $PutConfigurationSetArchivingOptionsResponse;
    public static Schema $PutConfigurationSetDeliveryOptionsRequest;
    public static Schema $PutConfigurationSetDeliveryOptionsResponse;
    public static Schema $PutConfigurationSetReputationOptionsRequest;
    public static Schema $PutConfigurationSetReputationOptionsResponse;
    public static Schema $PutConfigurationSetSendingOptionsRequest;
    public static Schema $PutConfigurationSetSendingOptionsResponse;
    public static Schema $PutConfigurationSetSuppressionOptionsRequest;
    public static Schema $PutConfigurationSetSuppressionOptionsResponse;
    public static Schema $PutConfigurationSetTrackingOptionsRequest;
    public static Schema $PutConfigurationSetTrackingOptionsResponse;
    public static Schema $PutConfigurationSetVdmOptionsRequest;
    public static Schema $PutConfigurationSetVdmOptionsResponse;
    public static Schema $PutDedicatedIpInPoolRequest;
    public static Schema $PutDedicatedIpInPoolResponse;
    public static Schema $PutDedicatedIpPoolScalingAttributesRequest;
    public static Schema $PutDedicatedIpPoolScalingAttributesResponse;
    public static Schema $PutDedicatedIpWarmupAttributesRequest;
    public static Schema $PutDedicatedIpWarmupAttributesResponse;
    public static Schema $PutDeliverabilityDashboardOptionRequest;
    public static Schema $PutDeliverabilityDashboardOptionResponse;
    public static Schema $PutEmailIdentityConfigurationSetAttributesRequest;
    public static Schema $PutEmailIdentityConfigurationSetAttributesResponse;
    public static Schema $PutEmailIdentityDkimAttributesRequest;
    public static Schema $PutEmailIdentityDkimAttributesResponse;
    public static Schema $PutEmailIdentityDkimSigningAttributesRequest;
    public static Schema $PutEmailIdentityDkimSigningAttributesResponse;
    public static Schema $PutEmailIdentityFeedbackAttributesRequest;
    public static Schema $PutEmailIdentityFeedbackAttributesResponse;
    public static Schema $PutEmailIdentityMailFromAttributesRequest;
    public static Schema $PutEmailIdentityMailFromAttributesResponse;
    public static Schema $PutSuppressedDestinationRequest;
    public static Schema $PutSuppressedDestinationResponse;
    public static Schema $PutTenantSuppressionAttributesRequest;
    public static Schema $PutTenantSuppressionAttributesResponse;
    public static Schema $RawMessage;
    public static Schema $Recommendation;
    public static Schema $RecommendationAction;
    public static Schema $RecommendationDetails;
    public static Schema $RecommendationEvent;
    public static Schema $ReplacementEmailContent;
    public static Schema $ReplacementTemplate;
    public static Schema $ReputationEntity;
    public static Schema $ReputationOptions;
    public static Schema $ResourceTenantMetadata;
    public static Schema $ReviewDetails;
    public static Schema $Route;
    public static Schema $RouteDetails;
    public static Schema $SOARecord;
    public static Schema $SendBulkEmailRequest;
    public static Schema $SendBulkEmailResponse;
    public static Schema $SendCustomVerificationEmailRequest;
    public static Schema $SendCustomVerificationEmailResponse;
    public static Schema $SendEmailRequest;
    public static Schema $SendEmailResponse;
    public static Schema $SendQuota;
    public static Schema $SendingOptions;
    public static Schema $SendingPausedException;
    public static Schema $SmimeSigningScheme;
    public static Schema $SnsDestination;
    public static Schema $StatusRecord;
    public static Schema $SuppressedDestination;
    public static Schema $SuppressedDestinationAttributes;
    public static Schema $SuppressedDestinationSummary;
    public static Schema $SuppressionAttributes;
    public static Schema $SuppressionConditionThreshold;
    public static Schema $SuppressionConfidenceThreshold;
    public static Schema $SuppressionListDestination;
    public static Schema $SuppressionOptions;
    public static Schema $SuppressionValidationAttributes;
    public static Schema $SuppressionValidationOptions;
    public static Schema $Tag;
    public static Schema $TagResourceRequest;
    public static Schema $TagResourceResponse;
    public static Schema $Template;
    public static Schema $Tenant;
    public static Schema $TenantInfo;
    public static Schema $TenantResource;
    public static Schema $TenantSuppressionAttributes;
    public static Schema $TestRenderEmailTemplateRequest;
    public static Schema $TestRenderEmailTemplateResponse;
    public static Schema $TooManyRequestsException;
    public static Schema $Topic;
    public static Schema $TopicFilter;
    public static Schema $TopicPreference;
    public static Schema $TrackingConfigurationOverrides;
    public static Schema $TrackingOptions;
    public static Schema $UntagResourceRequest;
    public static Schema $UntagResourceResponse;
    public static Schema $UpdateConfigurationSetEventDestinationRequest;
    public static Schema $UpdateConfigurationSetEventDestinationResponse;
    public static Schema $UpdateConfigurationSetRequest;
    public static Schema $UpdateConfigurationSetResponse;
    public static Schema $UpdateContactListRequest;
    public static Schema $UpdateContactListResponse;
    public static Schema $UpdateContactRequest;
    public static Schema $UpdateContactResponse;
    public static Schema $UpdateCustomVerificationEmailTemplateRequest;
    public static Schema $UpdateCustomVerificationEmailTemplateResponse;
    public static Schema $UpdateEmailIdentityPolicyRequest;
    public static Schema $UpdateEmailIdentityPolicyResponse;
    public static Schema $UpdateEmailTemplateRequest;
    public static Schema $UpdateEmailTemplateResponse;
    public static Schema $UpdateRecommendationRequest;
    public static Schema $UpdateRecommendationResponse;
    public static Schema $UpdateReputationEntityCustomerManagedStatusRequest;
    public static Schema $UpdateReputationEntityCustomerManagedStatusResponse;
    public static Schema $UpdateReputationEntityPolicyRequest;
    public static Schema $UpdateReputationEntityPolicyResponse;
    public static Schema $VdmAttributes;
    public static Schema $VdmOptions;
    public static Schema $VerificationInfo;
    public static Schema $VolumeStatistics;
    public static Schema $ContactAttributeExpression;
    public static Schema $ContactListOptions;
    public static Schema $SigningScheme;
    public static Schema $AccountSharedPoolDeliveryMode;
    public static Schema $AttachmentContentDisposition;
    public static Schema $AttachmentContentTransferEncoding;
    public static Schema $BehaviorOnMxFailure;
    public static Schema $BounceType;
    public static Schema $BulkEmailStatus;
    public static Schema $ConfigurationSetFilterKey;
    public static Schema $ContactAttributeBooleanOperator;
    public static Schema $ContactAttributeDateOperator;
    public static Schema $ContactAttributeExistenceOperator;
    public static Schema $ContactAttributeLogicalOperator;
    public static Schema $ContactAttributeNumberOperator;
    public static Schema $ContactAttributeStringOperator;
    public static Schema $ContactAttributeType;
    public static Schema $ContactAttributesSchemaStatus;
    public static Schema $ContactLanguage;
    public static Schema $ContactListImportAction;
    public static Schema $DataFormat;
    public static Schema $DefaultContactSubscriptionStatus;
    public static Schema $DeliverabilityDashboardAccountStatus;
    public static Schema $DeliverabilityTestStatus;
    public static Schema $DeliveryEventType;
    public static Schema $DimensionValueSource;
    public static Schema $DkimSigningAttributesOrigin;
    public static Schema $DkimSigningKeyLength;
    public static Schema $DkimStatus;
    public static Schema $DnsSetupRecordsOutcome;
    public static Schema $DnsSetupSkipReason;
    public static Schema $EmailAddressInsightsConfidenceVerdict;
    public static Schema $EmailAddressValidationConfidenceVerdictThreshold;
    public static Schema $EngagementEventType;
    public static Schema $EventType;
    public static Schema $ExportSourceType;
    public static Schema $FeatureStatus;
    public static Schema $HealthStatus;
    public static Schema $HealthStatusReason;
    public static Schema $HealthVitalName;
    public static Schema $HttpsPolicy;
    public static Schema $IdentityCertificateStatus;
    public static Schema $IdentityFilterKey;
    public static Schema $IdentityType;
    public static Schema $ImportDestinationType;
    public static Schema $JobStatus;
    public static Schema $ListRecommendationsFilterKey;
    public static Schema $ListTenantResourcesFilterKey;
    public static Schema $ListTenantsFilterKey;
    public static Schema $MailFromDomainStatus;
    public static Schema $MailType;
    public static Schema $Metric;
    public static Schema $MetricAggregation;
    public static Schema $MetricDimensionName;
    public static Schema $MetricNamespace;
    public static Schema $PricingPlan;
    public static Schema $QueryErrorCode;
    public static Schema $RecommendationActionMode;
    public static Schema $RecommendationActionReversibility;
    public static Schema $RecommendationActionStatus;
    public static Schema $RecommendationActionType;
    public static Schema $RecommendationDecision;
    public static Schema $RecommendationEventType;
    public static Schema $RecommendationImpact;
    public static Schema $RecommendationStatus;
    public static Schema $RecommendationType;
    public static Schema $ReputationEntityFilterKey;
    public static Schema $ReputationEntityType;
    public static Schema $ResourceType;
    public static Schema $ReviewStatus;
    public static Schema $ScalingMode;
    public static Schema $SendingStatus;
    public static Schema $SharedPoolDeliveryMode;
    public static Schema $SignatureFormat;
    public static Schema $SortOrder;
    public static Schema $Status;
    public static Schema $SubscriptionStatus;
    public static Schema $SuppressionConfidenceVerdictThreshold;
    public static Schema $SuppressionListImportAction;
    public static Schema $SuppressionListReason;
    public static Schema $SuppressionListScope;
    public static Schema $TlsPolicy;
    public static Schema $VerificationError;
    public static Schema $VerificationStatus;
    public static Schema $WarmupStatus;

    public static function accountDetails(): Schema
    {
        if (isset(self::$AccountDetails)) {
            return self::$AccountDetails;
        }

        return self::$AccountDetails = new Schema(
            id: 'com.amazonaws.sesv2#AccountDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#AccountDetails$MailType', type: ShapeType::Enum, memberName: 'MailType', memberIndex: 0, targetClass: MailType::class),
                new Schema(id: 'com.amazonaws.sesv2#AccountDetails$WebsiteURL', type: ShapeType::String_, memberName: 'WebsiteURL', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#AccountDetails$ContactLanguage', type: ShapeType::Enum, memberName: 'ContactLanguage', memberIndex: 2, targetClass: ContactLanguage::class),
                new Schema(id: 'com.amazonaws.sesv2#AccountDetails$UseCaseDescription', type: ShapeType::String_, memberName: 'UseCaseDescription', memberIndex: 3, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#AccountDetails$AdditionalContactEmailAddresses', type: ShapeType::List_, memberName: 'AdditionalContactEmailAddresses', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#AdditionalContactEmailAddresses$member'] ??= new Schema(id: 'com.amazonaws.sesv2#AdditionalContactEmailAddresses$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [20 => true]), traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#AccountDetails$ReviewDetails', type: ShapeType::Structure, memberName: 'ReviewDetails', memberIndex: 5, members: self::reviewDetails()->getMembers(), targetClass: ReviewDetails::class)
            ],
            targetClass: AccountDetails::class
        );
    }

    public static function accountSuspendedException(): Schema
    {
        if (isset(self::$AccountSuspendedException)) {
            return self::$AccountSuspendedException;
        }

        return self::$AccountSuspendedException = new Schema(
            id: 'com.amazonaws.sesv2#AccountSuspendedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#AccountSuspendedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: AccountSuspendedException::class
        );
    }

    public static function alreadyExistsException(): Schema
    {
        if (isset(self::$AlreadyExistsException)) {
            return self::$AlreadyExistsException;
        }

        return self::$AlreadyExistsException = new Schema(
            id: 'com.amazonaws.sesv2#AlreadyExistsException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#AlreadyExistsException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: AlreadyExistsException::class
        );
    }

    public static function archivingOptions(): Schema
    {
        if (isset(self::$ArchivingOptions)) {
            return self::$ArchivingOptions;
        }

        return self::$ArchivingOptions = new Schema(
            id: 'com.amazonaws.sesv2#ArchivingOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ArchivingOptions$ArchiveArn', type: ShapeType::String_, memberName: 'ArchiveArn', memberIndex: 0)
            ],
            targetClass: ArchivingOptions::class
        );
    }

    public static function associateEmailIdentityCertificateRequest(): Schema
    {
        if (isset(self::$AssociateEmailIdentityCertificateRequest)) {
            return self::$AssociateEmailIdentityCertificateRequest;
        }

        return self::$AssociateEmailIdentityCertificateRequest = new Schema(
            id: 'com.amazonaws.sesv2#AssociateEmailIdentityCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#AssociateEmailIdentityCertificateRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#AssociateEmailIdentityCertificateRequest$CertificateArn', type: ShapeType::String_, memberName: 'CertificateArn', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#AssociateEmailIdentityCertificateRequest$FromAddress', type: ShapeType::String_, memberName: 'FromAddress', memberIndex: 2)
            ],
            targetClass: AssociateEmailIdentityCertificateRequest::class
        );
    }

    public static function associateEmailIdentityCertificateResponse(): Schema
    {
        if (isset(self::$AssociateEmailIdentityCertificateResponse)) {
            return self::$AssociateEmailIdentityCertificateResponse;
        }

        return self::$AssociateEmailIdentityCertificateResponse = new Schema(
            id: 'com.amazonaws.sesv2#AssociateEmailIdentityCertificateResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: AssociateEmailIdentityCertificateResponse::class
        );
    }

    public static function attachment(): Schema
    {
        if (isset(self::$Attachment)) {
            return self::$Attachment;
        }

        return self::$Attachment = new Schema(
            id: 'com.amazonaws.sesv2#Attachment',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Attachment$RawContent', type: ShapeType::Blob, memberName: 'RawContent', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#Attachment$FileName', type: ShapeType::String_, memberName: 'FileName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#Attachment$ContentDisposition', type: ShapeType::Enum, memberName: 'ContentDisposition', memberIndex: 2, targetClass: AttachmentContentDisposition::class),
                new Schema(id: 'com.amazonaws.sesv2#Attachment$ContentDescription', type: ShapeType::String_, memberName: 'ContentDescription', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#Attachment$ContentId', type: ShapeType::String_, memberName: 'ContentId', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sesv2#Attachment$ContentTransferEncoding', type: ShapeType::Enum, memberName: 'ContentTransferEncoding', memberIndex: 5, targetClass: AttachmentContentTransferEncoding::class),
                new Schema(id: 'com.amazonaws.sesv2#Attachment$ContentType', type: ShapeType::String_, memberName: 'ContentType', memberIndex: 6)
            ],
            targetClass: Attachment::class
        );
    }

    public static function badRequestException(): Schema
    {
        if (isset(self::$BadRequestException)) {
            return self::$BadRequestException;
        }

        return self::$BadRequestException = new Schema(
            id: 'com.amazonaws.sesv2#BadRequestException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#BadRequestException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: BadRequestException::class
        );
    }

    public static function batchGetMetricDataQuery(): Schema
    {
        if (isset(self::$BatchGetMetricDataQuery)) {
            return self::$BatchGetMetricDataQuery;
        }

        return self::$BatchGetMetricDataQuery = new Schema(
            id: 'com.amazonaws.sesv2#BatchGetMetricDataQuery',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataQuery$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataQuery$Namespace', type: ShapeType::Enum, memberName: 'Namespace', memberIndex: 1, traits: [14 => true], targetClass: MetricNamespace::class),
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataQuery$Metric', type: ShapeType::Enum, memberName: 'Metric', memberIndex: 2, traits: [14 => true], targetClass: Metric::class),
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataQuery$StartDate', type: ShapeType::Timestamp, memberName: 'StartDate', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataQuery$EndDate', type: ShapeType::Timestamp, memberName: 'EndDate', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataQuery$Dimensions', type: ShapeType::Map, memberName: 'Dimensions', memberIndex: 5, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#Dimensions$key'] ??= new Schema(id: 'com.amazonaws.sesv2#Dimensions$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#Dimensions$value'] ??= new Schema(id: 'com.amazonaws.sesv2#Dimensions$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: BatchGetMetricDataQuery::class
        );
    }

    public static function batchGetMetricDataRequest(): Schema
    {
        if (isset(self::$BatchGetMetricDataRequest)) {
            return self::$BatchGetMetricDataRequest;
        }

        return self::$BatchGetMetricDataRequest = new Schema(
            id: 'com.amazonaws.sesv2#BatchGetMetricDataRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataRequest$Queries', type: ShapeType::List_, memberName: 'Queries', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#BatchGetMetricDataQueries$member'] ??= new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataQueries$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::batchGetMetricDataQuery()->getMembers(), targetClass: BatchGetMetricDataQuery::class), traits: [14 => true])
            ],
            targetClass: BatchGetMetricDataRequest::class
        );
    }

    public static function batchGetMetricDataResponse(): Schema
    {
        if (isset(self::$BatchGetMetricDataResponse)) {
            return self::$BatchGetMetricDataResponse;
        }

        return self::$BatchGetMetricDataResponse = new Schema(
            id: 'com.amazonaws.sesv2#BatchGetMetricDataResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataResponse$Results', type: ShapeType::List_, memberName: 'Results', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MetricDataResultList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MetricDataResultList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::metricDataResult()->getMembers(), targetClass: MetricDataResult::class)),
                new Schema(id: 'com.amazonaws.sesv2#BatchGetMetricDataResponse$Errors', type: ShapeType::List_, memberName: 'Errors', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MetricDataErrorList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MetricDataErrorList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::metricDataError()->getMembers(), targetClass: MetricDataError::class))
            ],
            targetClass: BatchGetMetricDataResponse::class
        );
    }

    public static function blacklistEntry(): Schema
    {
        if (isset(self::$BlacklistEntry)) {
            return self::$BlacklistEntry;
        }

        return self::$BlacklistEntry = new Schema(
            id: 'com.amazonaws.sesv2#BlacklistEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#BlacklistEntry$RblName', type: ShapeType::String_, memberName: 'RblName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#BlacklistEntry$ListingTime', type: ShapeType::Timestamp, memberName: 'ListingTime', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#BlacklistEntry$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2)
            ],
            targetClass: BlacklistEntry::class
        );
    }

    public static function body(): Schema
    {
        if (isset(self::$Body)) {
            return self::$Body;
        }

        return self::$Body = new Schema(
            id: 'com.amazonaws.sesv2#Body',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Body$Text', type: ShapeType::Structure, memberName: 'Text', memberIndex: 0, members: self::content()->getMembers(), targetClass: Content::class),
                new Schema(id: 'com.amazonaws.sesv2#Body$Html', type: ShapeType::Structure, memberName: 'Html', memberIndex: 1, members: self::content()->getMembers(), targetClass: Content::class)
            ],
            targetClass: Body::class
        );
    }

    public static function bounce(): Schema
    {
        if (isset(self::$Bounce)) {
            return self::$Bounce;
        }

        return self::$Bounce = new Schema(
            id: 'com.amazonaws.sesv2#Bounce',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Bounce$BounceType', type: ShapeType::Enum, memberName: 'BounceType', memberIndex: 0, targetClass: BounceType::class),
                new Schema(id: 'com.amazonaws.sesv2#Bounce$BounceSubType', type: ShapeType::String_, memberName: 'BounceSubType', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#Bounce$DiagnosticCode', type: ShapeType::String_, memberName: 'DiagnosticCode', memberIndex: 2)
            ],
            targetClass: Bounce::class
        );
    }

    public static function bulkEmailContent(): Schema
    {
        if (isset(self::$BulkEmailContent)) {
            return self::$BulkEmailContent;
        }

        return self::$BulkEmailContent = new Schema(
            id: 'com.amazonaws.sesv2#BulkEmailContent',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#BulkEmailContent$Template', type: ShapeType::Structure, memberName: 'Template', memberIndex: 0, members: self::template()->getMembers(), targetClass: Template::class)
            ],
            targetClass: BulkEmailContent::class
        );
    }

    public static function bulkEmailEntry(): Schema
    {
        if (isset(self::$BulkEmailEntry)) {
            return self::$BulkEmailEntry;
        }

        return self::$BulkEmailEntry = new Schema(
            id: 'com.amazonaws.sesv2#BulkEmailEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntry$Destination', type: ShapeType::Structure, memberName: 'Destination', memberIndex: 0, members: self::destination()->getMembers(), traits: [14 => true], targetClass: Destination::class),
                new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntry$ReplacementTags', type: ShapeType::List_, memberName: 'ReplacementTags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageTagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageTagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageTag()->getMembers(), targetClass: MessageTag::class)),
                new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntry$ReplacementEmailContent', type: ShapeType::Structure, memberName: 'ReplacementEmailContent', memberIndex: 2, members: [new Schema(id: 'com.amazonaws.sesv2#ReplacementEmailContent$ReplacementTemplate', type: ShapeType::Structure, memberName: 'ReplacementTemplate', memberIndex: 0, targetClass: ReplacementTemplate::class)], targetClass: ReplacementEmailContent::class),
                new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntry$ReplacementHeaders', type: ShapeType::List_, memberName: 'ReplacementHeaders', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageHeaderList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageHeaderList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageHeader()->getMembers(), targetClass: MessageHeader::class))
            ],
            targetClass: BulkEmailEntry::class
        );
    }

    public static function bulkEmailEntryResult(): Schema
    {
        if (isset(self::$BulkEmailEntryResult)) {
            return self::$BulkEmailEntryResult;
        }

        return self::$BulkEmailEntryResult = new Schema(
            id: 'com.amazonaws.sesv2#BulkEmailEntryResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntryResult$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, targetClass: BulkEmailStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntryResult$Error', type: ShapeType::String_, memberName: 'Error', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntryResult$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 2)
            ],
            targetClass: BulkEmailEntryResult::class
        );
    }

    public static function cancelExportJobRequest(): Schema
    {
        if (isset(self::$CancelExportJobRequest)) {
            return self::$CancelExportJobRequest;
        }

        return self::$CancelExportJobRequest = new Schema(
            id: 'com.amazonaws.sesv2#CancelExportJobRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CancelExportJobRequest$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: CancelExportJobRequest::class
        );
    }

    public static function cancelExportJobResponse(): Schema
    {
        if (isset(self::$CancelExportJobResponse)) {
            return self::$CancelExportJobResponse;
        }

        return self::$CancelExportJobResponse = new Schema(
            id: 'com.amazonaws.sesv2#CancelExportJobResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CancelExportJobResponse::class
        );
    }

    public static function cloudWatchDestination(): Schema
    {
        if (isset(self::$CloudWatchDestination)) {
            return self::$CloudWatchDestination;
        }

        return self::$CloudWatchDestination = new Schema(
            id: 'com.amazonaws.sesv2#CloudWatchDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CloudWatchDestination$DimensionConfigurations', type: ShapeType::List_, memberName: 'DimensionConfigurations', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#CloudWatchDimensionConfigurations$member'] ??= new Schema(id: 'com.amazonaws.sesv2#CloudWatchDimensionConfigurations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::cloudWatchDimensionConfiguration()->getMembers(), targetClass: CloudWatchDimensionConfiguration::class), traits: [14 => true])
            ],
            targetClass: CloudWatchDestination::class
        );
    }

    public static function cloudWatchDimensionConfiguration(): Schema
    {
        if (isset(self::$CloudWatchDimensionConfiguration)) {
            return self::$CloudWatchDimensionConfiguration;
        }

        return self::$CloudWatchDimensionConfiguration = new Schema(
            id: 'com.amazonaws.sesv2#CloudWatchDimensionConfiguration',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CloudWatchDimensionConfiguration$DimensionName', type: ShapeType::String_, memberName: 'DimensionName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CloudWatchDimensionConfiguration$DimensionValueSource', type: ShapeType::Enum, memberName: 'DimensionValueSource', memberIndex: 1, traits: [14 => true], targetClass: DimensionValueSource::class),
                new Schema(id: 'com.amazonaws.sesv2#CloudWatchDimensionConfiguration$DefaultDimensionValue', type: ShapeType::String_, memberName: 'DefaultDimensionValue', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: CloudWatchDimensionConfiguration::class
        );
    }

    public static function complaint(): Schema
    {
        if (isset(self::$Complaint)) {
            return self::$Complaint;
        }

        return self::$Complaint = new Schema(
            id: 'com.amazonaws.sesv2#Complaint',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Complaint$ComplaintSubType', type: ShapeType::String_, memberName: 'ComplaintSubType', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#Complaint$ComplaintFeedbackType', type: ShapeType::String_, memberName: 'ComplaintFeedbackType', memberIndex: 1)
            ],
            targetClass: Complaint::class
        );
    }

    public static function concurrentModificationException(): Schema
    {
        if (isset(self::$ConcurrentModificationException)) {
            return self::$ConcurrentModificationException;
        }

        return self::$ConcurrentModificationException = new Schema(
            id: 'com.amazonaws.sesv2#ConcurrentModificationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ConcurrentModificationException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'server'],
            targetClass: ConcurrentModificationException::class
        );
    }

    public static function configurationOverrides(): Schema
    {
        if (isset(self::$ConfigurationOverrides)) {
            return self::$ConfigurationOverrides;
        }

        return self::$ConfigurationOverrides = new Schema(
            id: 'com.amazonaws.sesv2#ConfigurationOverrides',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ConfigurationOverrides$Tracking', type: ShapeType::Structure, memberName: 'Tracking', memberIndex: 0, members: self::trackingConfigurationOverrides()->getMembers(), targetClass: TrackingConfigurationOverrides::class)
            ],
            targetClass: ConfigurationOverrides::class
        );
    }

    public static function configurationSetListManagementOptions(): Schema
    {
        if (isset(self::$ConfigurationSetListManagementOptions)) {
            return self::$ConfigurationSetListManagementOptions;
        }

        return self::$ConfigurationSetListManagementOptions = new Schema(
            id: 'com.amazonaws.sesv2#ConfigurationSetListManagementOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ConfigurationSetListManagementOptions$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ConfigurationSetListManagementOptions$TopicName', type: ShapeType::String_, memberName: 'TopicName', memberIndex: 1)
            ],
            targetClass: ConfigurationSetListManagementOptions::class
        );
    }

    public static function conflictException(): Schema
    {
        if (isset(self::$ConflictException)) {
            return self::$ConflictException;
        }

        return self::$ConflictException = new Schema(
            id: 'com.amazonaws.sesv2#ConflictException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ConflictException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ConflictException::class
        );
    }

    public static function contact(): Schema
    {
        if (isset(self::$Contact)) {
            return self::$Contact;
        }

        return self::$Contact = new Schema(
            id: 'com.amazonaws.sesv2#Contact',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Contact$UnsubscribeAll', type: ShapeType::Boolean, memberName: 'UnsubscribeAll', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#Contact$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#Contact$TopicPreferences', type: ShapeType::List_, memberName: 'TopicPreferences', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TopicPreferenceList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TopicPreferenceList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::topicPreference()->getMembers(), targetClass: TopicPreference::class)),
                new Schema(id: 'com.amazonaws.sesv2#Contact$TopicDefaultPreferences', type: ShapeType::List_, memberName: 'TopicDefaultPreferences', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TopicPreferenceList$member']),
                new Schema(id: 'com.amazonaws.sesv2#Contact$AttributesData', type: ShapeType::String_, memberName: 'AttributesData', memberIndex: 4, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#Contact$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#Contact$ContactExpiryTime', type: ShapeType::Timestamp, memberName: 'ContactExpiryTime', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sesv2#Contact$DefaultSubscriptionStatus', type: ShapeType::Enum, memberName: 'DefaultSubscriptionStatus', memberIndex: 7, targetClass: DefaultContactSubscriptionStatus::class)
            ],
            targetClass: Contact::class
        );
    }

    public static function contactAttributeBooleanExpression(): Schema
    {
        if (isset(self::$ContactAttributeBooleanExpression)) {
            return self::$ContactAttributeBooleanExpression;
        }

        return self::$ContactAttributeBooleanExpression = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeBooleanExpression',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeBooleanExpression$AttributeName', type: ShapeType::String_, memberName: 'AttributeName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeBooleanExpression$Operator', type: ShapeType::Enum, memberName: 'Operator', memberIndex: 1, traits: [14 => true], targetClass: ContactAttributeBooleanOperator::class)
            ],
            targetClass: ContactAttributeBooleanExpression::class
        );
    }

    public static function contactAttributeDateExpression(): Schema
    {
        if (isset(self::$ContactAttributeDateExpression)) {
            return self::$ContactAttributeDateExpression;
        }

        return self::$ContactAttributeDateExpression = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeDateExpression',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeDateExpression$AttributeName', type: ShapeType::String_, memberName: 'AttributeName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeDateExpression$Operator', type: ShapeType::Enum, memberName: 'Operator', memberIndex: 1, traits: [14 => true], targetClass: ContactAttributeDateOperator::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeDateExpression$Value', type: ShapeType::Timestamp, memberName: 'Value', memberIndex: 2, traits: [14 => true, 20 => true])
            ],
            targetClass: ContactAttributeDateExpression::class
        );
    }

    public static function contactAttributeExistenceExpression(): Schema
    {
        if (isset(self::$ContactAttributeExistenceExpression)) {
            return self::$ContactAttributeExistenceExpression;
        }

        return self::$ContactAttributeExistenceExpression = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeExistenceExpression',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExistenceExpression$AttributeName', type: ShapeType::String_, memberName: 'AttributeName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExistenceExpression$Operator', type: ShapeType::Enum, memberName: 'Operator', memberIndex: 1, traits: [14 => true], targetClass: ContactAttributeExistenceOperator::class)
            ],
            targetClass: ContactAttributeExistenceExpression::class
        );
    }

    public static function contactAttributeFilter(): Schema
    {
        if (isset(self::$ContactAttributeFilter)) {
            return self::$ContactAttributeFilter;
        }

        return self::$ContactAttributeFilter = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeFilter',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilter$LogicalOperator', type: ShapeType::Enum, memberName: 'LogicalOperator', memberIndex: 0, traits: [14 => true], targetClass: ContactAttributeLogicalOperator::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilter$FilterGroups', type: ShapeType::List_, memberName: 'FilterGroups', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributeFilterGroups$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilterGroups$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilterGroup$LogicalOperator', type: ShapeType::Enum, memberName: 'LogicalOperator', memberIndex: 0, traits: [14 => true], targetClass: ContactAttributeLogicalOperator::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilterGroup$Expressions', type: ShapeType::List_, memberName: 'Expressions', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributeExpressions$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpressions$member', type: ShapeType::Union, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$StringExpression', type: ShapeType::Structure, memberName: 'StringExpression', memberIndex: 0, targetClass: ContactAttributeStringExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$NumberExpression', type: ShapeType::Structure, memberName: 'NumberExpression', memberIndex: 1, targetClass: ContactAttributeNumberExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$BooleanExpression', type: ShapeType::Structure, memberName: 'BooleanExpression', memberIndex: 2, targetClass: ContactAttributeBooleanExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$DateExpression', type: ShapeType::Structure, memberName: 'DateExpression', memberIndex: 3, targetClass: ContactAttributeDateExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$ExistenceExpression', type: ShapeType::Structure, memberName: 'ExistenceExpression', memberIndex: 4, targetClass: ContactAttributeExistenceExpression::class)], targetClass: ContactAttributeExpression::class), traits: [14 => true])], targetClass: ContactAttributeFilterGroup::class), traits: [14 => true])
            ],
            targetClass: ContactAttributeFilter::class
        );
    }

    public static function contactAttributeFilterGroup(): Schema
    {
        if (isset(self::$ContactAttributeFilterGroup)) {
            return self::$ContactAttributeFilterGroup;
        }

        return self::$ContactAttributeFilterGroup = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeFilterGroup',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilterGroup$LogicalOperator', type: ShapeType::Enum, memberName: 'LogicalOperator', memberIndex: 0, traits: [14 => true], targetClass: ContactAttributeLogicalOperator::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilterGroup$Expressions', type: ShapeType::List_, memberName: 'Expressions', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributeExpressions$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpressions$member', type: ShapeType::Union, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$StringExpression', type: ShapeType::Structure, memberName: 'StringExpression', memberIndex: 0, targetClass: ContactAttributeStringExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$NumberExpression', type: ShapeType::Structure, memberName: 'NumberExpression', memberIndex: 1, targetClass: ContactAttributeNumberExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$BooleanExpression', type: ShapeType::Structure, memberName: 'BooleanExpression', memberIndex: 2, targetClass: ContactAttributeBooleanExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$DateExpression', type: ShapeType::Structure, memberName: 'DateExpression', memberIndex: 3, targetClass: ContactAttributeDateExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$ExistenceExpression', type: ShapeType::Structure, memberName: 'ExistenceExpression', memberIndex: 4, targetClass: ContactAttributeExistenceExpression::class)], targetClass: ContactAttributeExpression::class), traits: [14 => true])
            ],
            targetClass: ContactAttributeFilterGroup::class
        );
    }

    public static function contactAttributeNumberExpression(): Schema
    {
        if (isset(self::$ContactAttributeNumberExpression)) {
            return self::$ContactAttributeNumberExpression;
        }

        return self::$ContactAttributeNumberExpression = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeNumberExpression',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeNumberExpression$AttributeName', type: ShapeType::String_, memberName: 'AttributeName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeNumberExpression$Operator', type: ShapeType::Enum, memberName: 'Operator', memberIndex: 1, traits: [14 => true], targetClass: ContactAttributeNumberOperator::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeNumberExpression$Values', type: ShapeType::List_, memberName: 'Values', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributeNumberValues$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributeNumberValues$member', type: ShapeType::Double, memberName: 'member', memberIndex: 0, traits: [20 => true])),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeNumberExpression$Value', type: ShapeType::Double, memberName: 'Value', memberIndex: 3, traits: [20 => true])
            ],
            targetClass: ContactAttributeNumberExpression::class
        );
    }

    public static function contactAttributeStringExpression(): Schema
    {
        if (isset(self::$ContactAttributeStringExpression)) {
            return self::$ContactAttributeStringExpression;
        }

        return self::$ContactAttributeStringExpression = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeStringExpression',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeStringExpression$AttributeName', type: ShapeType::String_, memberName: 'AttributeName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeStringExpression$Operator', type: ShapeType::Enum, memberName: 'Operator', memberIndex: 1, traits: [14 => true], targetClass: ContactAttributeStringOperator::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeStringExpression$Values', type: ShapeType::List_, memberName: 'Values', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributeStringValues$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributeStringValues$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [20 => true]), traits: [14 => true])
            ],
            targetClass: ContactAttributeStringExpression::class
        );
    }

    public static function contactAttributesSchemaDetail(): Schema
    {
        if (isset(self::$ContactAttributesSchemaDetail)) {
            return self::$ContactAttributesSchemaDetail;
        }

        return self::$ContactAttributesSchemaDetail = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributesSchemaDetail',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributesSchemaDetail$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 0, traits: [14 => true], targetClass: ContactAttributeType::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributesSchemaDetail$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: ContactAttributesSchemaStatus::class)
            ],
            targetClass: ContactAttributesSchemaDetail::class
        );
    }

    public static function contactList(): Schema
    {
        if (isset(self::$ContactList)) {
            return self::$ContactList;
        }

        return self::$ContactList = new Schema(
            id: 'com.amazonaws.sesv2#ContactList',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactList$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#ContactList$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 1)
            ],
            targetClass: ContactList::class
        );
    }

    public static function contactListDestination(): Schema
    {
        if (isset(self::$ContactListDestination)) {
            return self::$ContactListDestination;
        }

        return self::$ContactListDestination = new Schema(
            id: 'com.amazonaws.sesv2#ContactListDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactListDestination$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ContactListDestination$ContactListImportAction', type: ShapeType::Enum, memberName: 'ContactListImportAction', memberIndex: 1, traits: [14 => true], targetClass: ContactListImportAction::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactListDestination$EmailAddressValidation', type: ShapeType::Structure, memberName: 'EmailAddressValidation', memberIndex: 2, members: self::emailAddressValidation()->getMembers(), targetClass: EmailAddressValidation::class)
            ],
            targetClass: ContactListDestination::class
        );
    }

    public static function content(): Schema
    {
        if (isset(self::$Content)) {
            return self::$Content;
        }

        return self::$Content = new Schema(
            id: 'com.amazonaws.sesv2#Content',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Content$Data', type: ShapeType::String_, memberName: 'Data', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#Content$Charset', type: ShapeType::String_, memberName: 'Charset', memberIndex: 1)
            ],
            targetClass: Content::class
        );
    }

    public static function createConfigurationSetEventDestinationRequest(): Schema
    {
        if (isset(self::$CreateConfigurationSetEventDestinationRequest)) {
            return self::$CreateConfigurationSetEventDestinationRequest;
        }

        return self::$CreateConfigurationSetEventDestinationRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateConfigurationSetEventDestinationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetEventDestinationRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetEventDestinationRequest$EventDestinationName', type: ShapeType::String_, memberName: 'EventDestinationName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetEventDestinationRequest$EventDestination', type: ShapeType::Structure, memberName: 'EventDestination', memberIndex: 2, members: self::eventDestinationDefinition()->getMembers(), traits: [14 => true], targetClass: EventDestinationDefinition::class)
            ],
            targetClass: CreateConfigurationSetEventDestinationRequest::class
        );
    }

    public static function createConfigurationSetEventDestinationResponse(): Schema
    {
        if (isset(self::$CreateConfigurationSetEventDestinationResponse)) {
            return self::$CreateConfigurationSetEventDestinationResponse;
        }

        return self::$CreateConfigurationSetEventDestinationResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateConfigurationSetEventDestinationResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateConfigurationSetEventDestinationResponse::class
        );
    }

    public static function createConfigurationSetRequest(): Schema
    {
        if (isset(self::$CreateConfigurationSetRequest)) {
            return self::$CreateConfigurationSetRequest;
        }

        return self::$CreateConfigurationSetRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$TrackingOptions', type: ShapeType::Structure, memberName: 'TrackingOptions', memberIndex: 1, members: self::trackingOptions()->getMembers(), targetClass: TrackingOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$DeliveryOptions', type: ShapeType::Structure, memberName: 'DeliveryOptions', memberIndex: 2, members: self::deliveryOptions()->getMembers(), targetClass: DeliveryOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$ReputationOptions', type: ShapeType::Structure, memberName: 'ReputationOptions', memberIndex: 3, members: self::reputationOptions()->getMembers(), targetClass: ReputationOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$SendingOptions', type: ShapeType::Structure, memberName: 'SendingOptions', memberIndex: 4, members: self::sendingOptions()->getMembers(), targetClass: SendingOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$SuppressionOptions', type: ShapeType::Structure, memberName: 'SuppressionOptions', memberIndex: 6, members: [new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)), new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$SuppressionScope', type: ShapeType::Enum, memberName: 'SuppressionScope', memberIndex: 1, targetClass: SuppressionListScope::class), new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$ValidationOptions', type: ShapeType::Structure, memberName: 'ValidationOptions', memberIndex: 2, targetClass: SuppressionValidationOptions::class)], targetClass: SuppressionOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$VdmOptions', type: ShapeType::Structure, memberName: 'VdmOptions', memberIndex: 7, members: [new Schema(id: 'com.amazonaws.sesv2#VdmOptions$DashboardOptions', type: ShapeType::Structure, memberName: 'DashboardOptions', memberIndex: 0, targetClass: DashboardOptions::class), new Schema(id: 'com.amazonaws.sesv2#VdmOptions$GuardianOptions', type: ShapeType::Structure, memberName: 'GuardianOptions', memberIndex: 1, targetClass: GuardianOptions::class)], targetClass: VdmOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$ArchivingOptions', type: ShapeType::Structure, memberName: 'ArchivingOptions', memberIndex: 8, members: self::archivingOptions()->getMembers(), targetClass: ArchivingOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$MessageSecurityOptions', type: ShapeType::Structure, memberName: 'MessageSecurityOptions', memberIndex: 9, members: [new Schema(id: 'com.amazonaws.sesv2#MessageSecurityOptions$SigningScheme', type: ShapeType::Union, memberName: 'SigningScheme', memberIndex: 0, targetClass: SigningScheme::class)], targetClass: MessageSecurityOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateConfigurationSetRequest$ContactListOptions', type: ShapeType::Union, memberName: 'ContactListOptions', memberIndex: 10, members: [new Schema(id: 'com.amazonaws.sesv2#ContactListOptions$NoContactListOptions', type: ShapeType::Structure, memberName: 'NoContactListOptions', memberIndex: 0, targetClass: NoContactListOptions::class), new Schema(id: 'com.amazonaws.sesv2#ContactListOptions$ListManagementOptions', type: ShapeType::Structure, memberName: 'ListManagementOptions', memberIndex: 1, targetClass: ConfigurationSetListManagementOptions::class)], targetClass: ContactListOptions::class)
            ],
            targetClass: CreateConfigurationSetRequest::class
        );
    }

    public static function createConfigurationSetResponse(): Schema
    {
        if (isset(self::$CreateConfigurationSetResponse)) {
            return self::$CreateConfigurationSetResponse;
        }

        return self::$CreateConfigurationSetResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateConfigurationSetResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateConfigurationSetResponse::class
        );
    }

    public static function createContactListRequest(): Schema
    {
        if (isset(self::$CreateContactListRequest)) {
            return self::$CreateContactListRequest;
        }

        return self::$CreateContactListRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateContactListRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateContactListRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactListRequest$Topics', type: ShapeType::List_, memberName: 'Topics', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#Topics$member'] ??= new Schema(id: 'com.amazonaws.sesv2#Topics$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::topic()->getMembers(), targetClass: Topic::class)),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactListRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactListRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactListRequest$AttributesSchema', type: ShapeType::Map, memberName: 'AttributesSchema', memberIndex: 4, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributesSchema$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributesSchema$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributesSchema$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributesSchema$value', type: ShapeType::Enum, memberName: 'value', memberIndex: 1, targetClass: ContactAttributeType::class))
            ],
            targetClass: CreateContactListRequest::class
        );
    }

    public static function createContactListResponse(): Schema
    {
        if (isset(self::$CreateContactListResponse)) {
            return self::$CreateContactListResponse;
        }

        return self::$CreateContactListResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateContactListResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateContactListResponse::class
        );
    }

    public static function createContactRequest(): Schema
    {
        if (isset(self::$CreateContactRequest)) {
            return self::$CreateContactRequest;
        }

        return self::$CreateContactRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateContactRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateContactRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactRequest$TopicPreferences', type: ShapeType::List_, memberName: 'TopicPreferences', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TopicPreferenceList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TopicPreferenceList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::topicPreference()->getMembers(), targetClass: TopicPreference::class)),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactRequest$UnsubscribeAll', type: ShapeType::Boolean, memberName: 'UnsubscribeAll', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactRequest$AttributesData', type: ShapeType::String_, memberName: 'AttributesData', memberIndex: 4, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateContactRequest$DefaultSubscriptionStatus', type: ShapeType::Enum, memberName: 'DefaultSubscriptionStatus', memberIndex: 5, targetClass: DefaultContactSubscriptionStatus::class)
            ],
            targetClass: CreateContactRequest::class
        );
    }

    public static function createContactResponse(): Schema
    {
        if (isset(self::$CreateContactResponse)) {
            return self::$CreateContactResponse;
        }

        return self::$CreateContactResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateContactResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateContactResponse::class
        );
    }

    public static function createCustomVerificationEmailTemplateRequest(): Schema
    {
        if (isset(self::$CreateCustomVerificationEmailTemplateRequest)) {
            return self::$CreateCustomVerificationEmailTemplateRequest;
        }

        return self::$CreateCustomVerificationEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest$TemplateSubject', type: ShapeType::String_, memberName: 'TemplateSubject', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest$TemplateContent', type: ShapeType::String_, memberName: 'TemplateContent', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest$SuccessRedirectionURL', type: ShapeType::String_, memberName: 'SuccessRedirectionURL', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest$FailureRedirectionURL', type: ShapeType::String_, memberName: 'FailureRedirectionURL', memberIndex: 5, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateCustomVerificationEmailTemplateRequest::class
        );
    }

    public static function createCustomVerificationEmailTemplateResponse(): Schema
    {
        if (isset(self::$CreateCustomVerificationEmailTemplateResponse)) {
            return self::$CreateCustomVerificationEmailTemplateResponse;
        }

        return self::$CreateCustomVerificationEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateCustomVerificationEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateCustomVerificationEmailTemplateResponse::class
        );
    }

    public static function createDedicatedIpPoolRequest(): Schema
    {
        if (isset(self::$CreateDedicatedIpPoolRequest)) {
            return self::$CreateDedicatedIpPoolRequest;
        }

        return self::$CreateDedicatedIpPoolRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateDedicatedIpPoolRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateDedicatedIpPoolRequest$PoolName', type: ShapeType::String_, memberName: 'PoolName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateDedicatedIpPoolRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#CreateDedicatedIpPoolRequest$ScalingMode', type: ShapeType::Enum, memberName: 'ScalingMode', memberIndex: 2, targetClass: ScalingMode::class)
            ],
            targetClass: CreateDedicatedIpPoolRequest::class
        );
    }

    public static function createDedicatedIpPoolResponse(): Schema
    {
        if (isset(self::$CreateDedicatedIpPoolResponse)) {
            return self::$CreateDedicatedIpPoolResponse;
        }

        return self::$CreateDedicatedIpPoolResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateDedicatedIpPoolResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateDedicatedIpPoolResponse::class
        );
    }

    public static function createDeliverabilityTestReportRequest(): Schema
    {
        if (isset(self::$CreateDeliverabilityTestReportRequest)) {
            return self::$CreateDeliverabilityTestReportRequest;
        }

        return self::$CreateDeliverabilityTestReportRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReportRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReportRequest$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReportRequest$Content', type: ShapeType::Structure, memberName: 'Content', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#EmailContent$Simple', type: ShapeType::Structure, memberName: 'Simple', memberIndex: 0, targetClass: Message::class), new Schema(id: 'com.amazonaws.sesv2#EmailContent$Raw', type: ShapeType::Structure, memberName: 'Raw', memberIndex: 1, targetClass: RawMessage::class), new Schema(id: 'com.amazonaws.sesv2#EmailContent$Template', type: ShapeType::Structure, memberName: 'Template', memberIndex: 2, targetClass: Template::class)], traits: [14 => true], targetClass: EmailContent::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReportRequest$ReportName', type: ShapeType::String_, memberName: 'ReportName', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReportRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateDeliverabilityTestReportRequest::class
        );
    }

    public static function createDeliverabilityTestReportResponse(): Schema
    {
        if (isset(self::$CreateDeliverabilityTestReportResponse)) {
            return self::$CreateDeliverabilityTestReportResponse;
        }

        return self::$CreateDeliverabilityTestReportResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReportResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReportResponse$ReportId', type: ShapeType::String_, memberName: 'ReportId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReportResponse$DeliverabilityTestStatus', type: ShapeType::Enum, memberName: 'DeliverabilityTestStatus', memberIndex: 1, traits: [14 => true], targetClass: DeliverabilityTestStatus::class)
            ],
            targetClass: CreateDeliverabilityTestReportResponse::class
        );
    }

    public static function createDnsSetupUrlRequest(): Schema
    {
        if (isset(self::$CreateDnsSetupUrlRequest)) {
            return self::$CreateDnsSetupUrlRequest;
        }

        return self::$CreateDnsSetupUrlRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateDnsSetupUrlRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlRequest$Dkim', type: ShapeType::Structure, memberName: 'Dkim', memberIndex: 1, targetClass: DnsSetupDkim::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlRequest$MailFrom', type: ShapeType::Structure, memberName: 'MailFrom', memberIndex: 2, targetClass: DnsSetupMailFrom::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlRequest$Dmarc', type: ShapeType::Structure, memberName: 'Dmarc', memberIndex: 3, targetClass: DnsSetupDmarc::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlRequest$Tracking', type: ShapeType::Structure, memberName: 'Tracking', memberIndex: 4, members: self::dnsSetupTracking()->getMembers(), targetClass: DnsSetupTracking::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlRequest$Bimi', type: ShapeType::Structure, memberName: 'Bimi', memberIndex: 5, members: self::dnsSetupBimi()->getMembers(), targetClass: DnsSetupBimi::class)
            ],
            targetClass: CreateDnsSetupUrlRequest::class
        );
    }

    public static function createDnsSetupUrlResponse(): Schema
    {
        if (isset(self::$CreateDnsSetupUrlResponse)) {
            return self::$CreateDnsSetupUrlResponse;
        }

        return self::$CreateDnsSetupUrlResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateDnsSetupUrlResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlResponse$SetupRecords', type: ShapeType::Structure, memberName: 'SetupRecords', memberIndex: 0, members: self::dnsSetupRecords()->getMembers(), traits: [14 => true], targetClass: DnsSetupRecords::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlResponse$SetupUrl', type: ShapeType::String_, memberName: 'SetupUrl', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateDnsSetupUrlResponse$DnsProvider', type: ShapeType::String_, memberName: 'DnsProvider', memberIndex: 2)
            ],
            targetClass: CreateDnsSetupUrlResponse::class
        );
    }

    public static function createEmailIdentityPolicyRequest(): Schema
    {
        if (isset(self::$CreateEmailIdentityPolicyRequest)) {
            return self::$CreateEmailIdentityPolicyRequest;
        }

        return self::$CreateEmailIdentityPolicyRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateEmailIdentityPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityPolicyRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityPolicyRequest$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: CreateEmailIdentityPolicyRequest::class
        );
    }

    public static function createEmailIdentityPolicyResponse(): Schema
    {
        if (isset(self::$CreateEmailIdentityPolicyResponse)) {
            return self::$CreateEmailIdentityPolicyResponse;
        }

        return self::$CreateEmailIdentityPolicyResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateEmailIdentityPolicyResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateEmailIdentityPolicyResponse::class
        );
    }

    public static function createEmailIdentityRequest(): Schema
    {
        if (isset(self::$CreateEmailIdentityRequest)) {
            return self::$CreateEmailIdentityRequest;
        }

        return self::$CreateEmailIdentityRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateEmailIdentityRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityRequest$DkimSigningAttributes', type: ShapeType::Structure, memberName: 'DkimSigningAttributes', memberIndex: 2, members: self::dkimSigningAttributes()->getMembers(), targetClass: DkimSigningAttributes::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 3)
            ],
            targetClass: CreateEmailIdentityRequest::class
        );
    }

    public static function createEmailIdentityResponse(): Schema
    {
        if (isset(self::$CreateEmailIdentityResponse)) {
            return self::$CreateEmailIdentityResponse;
        }

        return self::$CreateEmailIdentityResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateEmailIdentityResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityResponse$VerifiedForSendingStatus', type: ShapeType::Boolean, memberName: 'VerifiedForSendingStatus', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityResponse$IdentityType', type: ShapeType::Enum, memberName: 'IdentityType', memberIndex: 1, targetClass: IdentityType::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailIdentityResponse$DkimAttributes', type: ShapeType::Structure, memberName: 'DkimAttributes', memberIndex: 2, members: self::dkimAttributes()->getMembers(), targetClass: DkimAttributes::class)
            ],
            targetClass: CreateEmailIdentityResponse::class
        );
    }

    public static function createEmailTemplateRequest(): Schema
    {
        if (isset(self::$CreateEmailTemplateRequest)) {
            return self::$CreateEmailTemplateRequest;
        }

        return self::$CreateEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailTemplateRequest$TemplateContent', type: ShapeType::Structure, memberName: 'TemplateContent', memberIndex: 1, members: self::emailTemplateContent()->getMembers(), traits: [14 => true], targetClass: EmailTemplateContent::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateEmailTemplateRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateEmailTemplateRequest::class
        );
    }

    public static function createEmailTemplateResponse(): Schema
    {
        if (isset(self::$CreateEmailTemplateResponse)) {
            return self::$CreateEmailTemplateResponse;
        }

        return self::$CreateEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateEmailTemplateResponse::class
        );
    }

    public static function createExportJobRequest(): Schema
    {
        if (isset(self::$CreateExportJobRequest)) {
            return self::$CreateExportJobRequest;
        }

        return self::$CreateExportJobRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateExportJobRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateExportJobRequest$ExportDataSource', type: ShapeType::Structure, memberName: 'ExportDataSource', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#ExportDataSource$MetricsDataSource', type: ShapeType::Structure, memberName: 'MetricsDataSource', memberIndex: 0, targetClass: MetricsDataSource::class), new Schema(id: 'com.amazonaws.sesv2#ExportDataSource$MessageInsightsDataSource', type: ShapeType::Structure, memberName: 'MessageInsightsDataSource', memberIndex: 1, targetClass: MessageInsightsDataSource::class)], traits: [14 => true], targetClass: ExportDataSource::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateExportJobRequest$ExportDestination', type: ShapeType::Structure, memberName: 'ExportDestination', memberIndex: 1, members: self::exportDestination()->getMembers(), traits: [14 => true], targetClass: ExportDestination::class)
            ],
            targetClass: CreateExportJobRequest::class
        );
    }

    public static function createExportJobResponse(): Schema
    {
        if (isset(self::$CreateExportJobResponse)) {
            return self::$CreateExportJobResponse;
        }

        return self::$CreateExportJobResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateExportJobResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateExportJobResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0)
            ],
            targetClass: CreateExportJobResponse::class
        );
    }

    public static function createImportJobRequest(): Schema
    {
        if (isset(self::$CreateImportJobRequest)) {
            return self::$CreateImportJobRequest;
        }

        return self::$CreateImportJobRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateImportJobRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateImportJobRequest$ImportDestination', type: ShapeType::Structure, memberName: 'ImportDestination', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#ImportDestination$SuppressionListDestination', type: ShapeType::Structure, memberName: 'SuppressionListDestination', memberIndex: 0, targetClass: SuppressionListDestination::class), new Schema(id: 'com.amazonaws.sesv2#ImportDestination$ContactListDestination', type: ShapeType::Structure, memberName: 'ContactListDestination', memberIndex: 1, targetClass: ContactListDestination::class)], traits: [14 => true], targetClass: ImportDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateImportJobRequest$ImportDataSource', type: ShapeType::Structure, memberName: 'ImportDataSource', memberIndex: 1, members: self::importDataSource()->getMembers(), traits: [14 => true], targetClass: ImportDataSource::class)
            ],
            targetClass: CreateImportJobRequest::class
        );
    }

    public static function createImportJobResponse(): Schema
    {
        if (isset(self::$CreateImportJobResponse)) {
            return self::$CreateImportJobResponse;
        }

        return self::$CreateImportJobResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateImportJobResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateImportJobResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0)
            ],
            targetClass: CreateImportJobResponse::class
        );
    }

    public static function createMultiRegionEndpointRequest(): Schema
    {
        if (isset(self::$CreateMultiRegionEndpointRequest)) {
            return self::$CreateMultiRegionEndpointRequest;
        }

        return self::$CreateMultiRegionEndpointRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateMultiRegionEndpointRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateMultiRegionEndpointRequest$EndpointName', type: ShapeType::String_, memberName: 'EndpointName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateMultiRegionEndpointRequest$Details', type: ShapeType::Structure, memberName: 'Details', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#Details$RoutesDetails', type: ShapeType::List_, memberName: 'RoutesDetails', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#RoutesDetails$member'] ??= new Schema(id: 'com.amazonaws.sesv2#RoutesDetails$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::routeDetails()->getMembers(), targetClass: RouteDetails::class), traits: [14 => true])], traits: [14 => true], targetClass: Details::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateMultiRegionEndpointRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: CreateMultiRegionEndpointRequest::class
        );
    }

    public static function createMultiRegionEndpointResponse(): Schema
    {
        if (isset(self::$CreateMultiRegionEndpointResponse)) {
            return self::$CreateMultiRegionEndpointResponse;
        }

        return self::$CreateMultiRegionEndpointResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateMultiRegionEndpointResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateMultiRegionEndpointResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, targetClass: Status::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateMultiRegionEndpointResponse$EndpointId', type: ShapeType::String_, memberName: 'EndpointId', memberIndex: 1)
            ],
            targetClass: CreateMultiRegionEndpointResponse::class
        );
    }

    public static function createTenantRequest(): Schema
    {
        if (isset(self::$CreateTenantRequest)) {
            return self::$CreateTenantRequest;
        }

        return self::$CreateTenantRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateTenantRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantRequest$SuppressionAttributes', type: ShapeType::Structure, memberName: 'SuppressionAttributes', memberIndex: 2, members: self::tenantSuppressionAttributes()->getMembers(), targetClass: TenantSuppressionAttributes::class)
            ],
            targetClass: CreateTenantRequest::class
        );
    }

    public static function createTenantResourceAssociationRequest(): Schema
    {
        if (isset(self::$CreateTenantResourceAssociationRequest)) {
            return self::$CreateTenantResourceAssociationRequest;
        }

        return self::$CreateTenantResourceAssociationRequest = new Schema(
            id: 'com.amazonaws.sesv2#CreateTenantResourceAssociationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResourceAssociationRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResourceAssociationRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: CreateTenantResourceAssociationRequest::class
        );
    }

    public static function createTenantResourceAssociationResponse(): Schema
    {
        if (isset(self::$CreateTenantResourceAssociationResponse)) {
            return self::$CreateTenantResourceAssociationResponse;
        }

        return self::$CreateTenantResourceAssociationResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateTenantResourceAssociationResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateTenantResourceAssociationResponse::class
        );
    }

    public static function createTenantResponse(): Schema
    {
        if (isset(self::$CreateTenantResponse)) {
            return self::$CreateTenantResponse;
        }

        return self::$CreateTenantResponse = new Schema(
            id: 'com.amazonaws.sesv2#CreateTenantResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResponse$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResponse$TenantId', type: ShapeType::String_, memberName: 'TenantId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResponse$TenantArn', type: ShapeType::String_, memberName: 'TenantArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResponse$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResponse$SendingStatus', type: ShapeType::Enum, memberName: 'SendingStatus', memberIndex: 5, targetClass: SendingStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#CreateTenantResponse$SuppressionAttributes', type: ShapeType::Structure, memberName: 'SuppressionAttributes', memberIndex: 6, members: self::tenantSuppressionAttributes()->getMembers(), targetClass: TenantSuppressionAttributes::class)
            ],
            targetClass: CreateTenantResponse::class
        );
    }

    public static function customVerificationEmailTemplateMetadata(): Schema
    {
        if (isset(self::$CustomVerificationEmailTemplateMetadata)) {
            return self::$CustomVerificationEmailTemplateMetadata;
        }

        return self::$CustomVerificationEmailTemplateMetadata = new Schema(
            id: 'com.amazonaws.sesv2#CustomVerificationEmailTemplateMetadata',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#CustomVerificationEmailTemplateMetadata$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#CustomVerificationEmailTemplateMetadata$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#CustomVerificationEmailTemplateMetadata$TemplateSubject', type: ShapeType::String_, memberName: 'TemplateSubject', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#CustomVerificationEmailTemplateMetadata$SuccessRedirectionURL', type: ShapeType::String_, memberName: 'SuccessRedirectionURL', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#CustomVerificationEmailTemplateMetadata$FailureRedirectionURL', type: ShapeType::String_, memberName: 'FailureRedirectionURL', memberIndex: 4)
            ],
            targetClass: CustomVerificationEmailTemplateMetadata::class
        );
    }

    public static function dailyVolume(): Schema
    {
        if (isset(self::$DailyVolume)) {
            return self::$DailyVolume;
        }

        return self::$DailyVolume = new Schema(
            id: 'com.amazonaws.sesv2#DailyVolume',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DailyVolume$StartDate', type: ShapeType::Timestamp, memberName: 'StartDate', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#DailyVolume$VolumeStatistics', type: ShapeType::Structure, memberName: 'VolumeStatistics', memberIndex: 1, members: self::volumeStatistics()->getMembers(), targetClass: VolumeStatistics::class),
                new Schema(id: 'com.amazonaws.sesv2#DailyVolume$DomainIspPlacements', type: ShapeType::List_, memberName: 'DomainIspPlacements', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DomainIspPlacements$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DomainIspPlacements$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::domainIspPlacement()->getMembers(), targetClass: DomainIspPlacement::class))
            ],
            targetClass: DailyVolume::class
        );
    }

    public static function dashboardAttributes(): Schema
    {
        if (isset(self::$DashboardAttributes)) {
            return self::$DashboardAttributes;
        }

        return self::$DashboardAttributes = new Schema(
            id: 'com.amazonaws.sesv2#DashboardAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DashboardAttributes$EngagementMetrics', type: ShapeType::Enum, memberName: 'EngagementMetrics', memberIndex: 0, targetClass: FeatureStatus::class)
            ],
            targetClass: DashboardAttributes::class
        );
    }

    public static function dashboardOptions(): Schema
    {
        if (isset(self::$DashboardOptions)) {
            return self::$DashboardOptions;
        }

        return self::$DashboardOptions = new Schema(
            id: 'com.amazonaws.sesv2#DashboardOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DashboardOptions$EngagementMetrics', type: ShapeType::Enum, memberName: 'EngagementMetrics', memberIndex: 0, targetClass: FeatureStatus::class)
            ],
            targetClass: DashboardOptions::class
        );
    }

    public static function dedicatedIp(): Schema
    {
        if (isset(self::$DedicatedIp)) {
            return self::$DedicatedIp;
        }

        return self::$DedicatedIp = new Schema(
            id: 'com.amazonaws.sesv2#DedicatedIp',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DedicatedIp$Ip', type: ShapeType::String_, memberName: 'Ip', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DedicatedIp$WarmupStatus', type: ShapeType::Enum, memberName: 'WarmupStatus', memberIndex: 1, traits: [14 => true], targetClass: WarmupStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#DedicatedIp$WarmupPercentage', type: ShapeType::Integer, memberName: 'WarmupPercentage', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DedicatedIp$PoolName', type: ShapeType::String_, memberName: 'PoolName', memberIndex: 3)
            ],
            targetClass: DedicatedIp::class
        );
    }

    public static function dedicatedIpPool(): Schema
    {
        if (isset(self::$DedicatedIpPool)) {
            return self::$DedicatedIpPool;
        }

        return self::$DedicatedIpPool = new Schema(
            id: 'com.amazonaws.sesv2#DedicatedIpPool',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DedicatedIpPool$PoolName', type: ShapeType::String_, memberName: 'PoolName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DedicatedIpPool$ScalingMode', type: ShapeType::Enum, memberName: 'ScalingMode', memberIndex: 1, traits: [14 => true], targetClass: ScalingMode::class)
            ],
            targetClass: DedicatedIpPool::class
        );
    }

    public static function defaultSigningScheme(): Schema
    {
        if (isset(self::$DefaultSigningScheme)) {
            return self::$DefaultSigningScheme;
        }

        return self::$DefaultSigningScheme = new Schema(
            id: 'com.amazonaws.sesv2#DefaultSigningScheme',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DefaultSigningScheme::class
        );
    }

    public static function deleteConfigurationSetEventDestinationRequest(): Schema
    {
        if (isset(self::$DeleteConfigurationSetEventDestinationRequest)) {
            return self::$DeleteConfigurationSetEventDestinationRequest;
        }

        return self::$DeleteConfigurationSetEventDestinationRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteConfigurationSetEventDestinationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteConfigurationSetEventDestinationRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DeleteConfigurationSetEventDestinationRequest$EventDestinationName', type: ShapeType::String_, memberName: 'EventDestinationName', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteConfigurationSetEventDestinationRequest::class
        );
    }

    public static function deleteConfigurationSetEventDestinationResponse(): Schema
    {
        if (isset(self::$DeleteConfigurationSetEventDestinationResponse)) {
            return self::$DeleteConfigurationSetEventDestinationResponse;
        }

        return self::$DeleteConfigurationSetEventDestinationResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteConfigurationSetEventDestinationResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteConfigurationSetEventDestinationResponse::class
        );
    }

    public static function deleteConfigurationSetRequest(): Schema
    {
        if (isset(self::$DeleteConfigurationSetRequest)) {
            return self::$DeleteConfigurationSetRequest;
        }

        return self::$DeleteConfigurationSetRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteConfigurationSetRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteConfigurationSetRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteConfigurationSetRequest::class
        );
    }

    public static function deleteConfigurationSetResponse(): Schema
    {
        if (isset(self::$DeleteConfigurationSetResponse)) {
            return self::$DeleteConfigurationSetResponse;
        }

        return self::$DeleteConfigurationSetResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteConfigurationSetResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteConfigurationSetResponse::class
        );
    }

    public static function deleteContactListRequest(): Schema
    {
        if (isset(self::$DeleteContactListRequest)) {
            return self::$DeleteContactListRequest;
        }

        return self::$DeleteContactListRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteContactListRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteContactListRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteContactListRequest::class
        );
    }

    public static function deleteContactListResponse(): Schema
    {
        if (isset(self::$DeleteContactListResponse)) {
            return self::$DeleteContactListResponse;
        }

        return self::$DeleteContactListResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteContactListResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteContactListResponse::class
        );
    }

    public static function deleteContactRequest(): Schema
    {
        if (isset(self::$DeleteContactRequest)) {
            return self::$DeleteContactRequest;
        }

        return self::$DeleteContactRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteContactRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteContactRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DeleteContactRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteContactRequest::class
        );
    }

    public static function deleteContactResponse(): Schema
    {
        if (isset(self::$DeleteContactResponse)) {
            return self::$DeleteContactResponse;
        }

        return self::$DeleteContactResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteContactResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteContactResponse::class
        );
    }

    public static function deleteCustomVerificationEmailTemplateRequest(): Schema
    {
        if (isset(self::$DeleteCustomVerificationEmailTemplateRequest)) {
            return self::$DeleteCustomVerificationEmailTemplateRequest;
        }

        return self::$DeleteCustomVerificationEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteCustomVerificationEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteCustomVerificationEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteCustomVerificationEmailTemplateRequest::class
        );
    }

    public static function deleteCustomVerificationEmailTemplateResponse(): Schema
    {
        if (isset(self::$DeleteCustomVerificationEmailTemplateResponse)) {
            return self::$DeleteCustomVerificationEmailTemplateResponse;
        }

        return self::$DeleteCustomVerificationEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteCustomVerificationEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteCustomVerificationEmailTemplateResponse::class
        );
    }

    public static function deleteDedicatedIpPoolRequest(): Schema
    {
        if (isset(self::$DeleteDedicatedIpPoolRequest)) {
            return self::$DeleteDedicatedIpPoolRequest;
        }

        return self::$DeleteDedicatedIpPoolRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteDedicatedIpPoolRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteDedicatedIpPoolRequest$PoolName', type: ShapeType::String_, memberName: 'PoolName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteDedicatedIpPoolRequest::class
        );
    }

    public static function deleteDedicatedIpPoolResponse(): Schema
    {
        if (isset(self::$DeleteDedicatedIpPoolResponse)) {
            return self::$DeleteDedicatedIpPoolResponse;
        }

        return self::$DeleteDedicatedIpPoolResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteDedicatedIpPoolResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteDedicatedIpPoolResponse::class
        );
    }

    public static function deleteEmailIdentityPolicyRequest(): Schema
    {
        if (isset(self::$DeleteEmailIdentityPolicyRequest)) {
            return self::$DeleteEmailIdentityPolicyRequest;
        }

        return self::$DeleteEmailIdentityPolicyRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteEmailIdentityPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteEmailIdentityPolicyRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DeleteEmailIdentityPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteEmailIdentityPolicyRequest::class
        );
    }

    public static function deleteEmailIdentityPolicyResponse(): Schema
    {
        if (isset(self::$DeleteEmailIdentityPolicyResponse)) {
            return self::$DeleteEmailIdentityPolicyResponse;
        }

        return self::$DeleteEmailIdentityPolicyResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteEmailIdentityPolicyResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteEmailIdentityPolicyResponse::class
        );
    }

    public static function deleteEmailIdentityRequest(): Schema
    {
        if (isset(self::$DeleteEmailIdentityRequest)) {
            return self::$DeleteEmailIdentityRequest;
        }

        return self::$DeleteEmailIdentityRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteEmailIdentityRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteEmailIdentityRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteEmailIdentityRequest::class
        );
    }

    public static function deleteEmailIdentityResponse(): Schema
    {
        if (isset(self::$DeleteEmailIdentityResponse)) {
            return self::$DeleteEmailIdentityResponse;
        }

        return self::$DeleteEmailIdentityResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteEmailIdentityResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteEmailIdentityResponse::class
        );
    }

    public static function deleteEmailTemplateRequest(): Schema
    {
        if (isset(self::$DeleteEmailTemplateRequest)) {
            return self::$DeleteEmailTemplateRequest;
        }

        return self::$DeleteEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteEmailTemplateRequest::class
        );
    }

    public static function deleteEmailTemplateResponse(): Schema
    {
        if (isset(self::$DeleteEmailTemplateResponse)) {
            return self::$DeleteEmailTemplateResponse;
        }

        return self::$DeleteEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteEmailTemplateResponse::class
        );
    }

    public static function deleteMultiRegionEndpointRequest(): Schema
    {
        if (isset(self::$DeleteMultiRegionEndpointRequest)) {
            return self::$DeleteMultiRegionEndpointRequest;
        }

        return self::$DeleteMultiRegionEndpointRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteMultiRegionEndpointRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteMultiRegionEndpointRequest$EndpointName', type: ShapeType::String_, memberName: 'EndpointName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: DeleteMultiRegionEndpointRequest::class
        );
    }

    public static function deleteMultiRegionEndpointResponse(): Schema
    {
        if (isset(self::$DeleteMultiRegionEndpointResponse)) {
            return self::$DeleteMultiRegionEndpointResponse;
        }

        return self::$DeleteMultiRegionEndpointResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteMultiRegionEndpointResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteMultiRegionEndpointResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, targetClass: Status::class)
            ],
            targetClass: DeleteMultiRegionEndpointResponse::class
        );
    }

    public static function deleteSuppressedDestinationRequest(): Schema
    {
        if (isset(self::$DeleteSuppressedDestinationRequest)) {
            return self::$DeleteSuppressedDestinationRequest;
        }

        return self::$DeleteSuppressedDestinationRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteSuppressedDestinationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteSuppressedDestinationRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DeleteSuppressedDestinationRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 1, traits: [9 => 'TenantName'])
            ],
            targetClass: DeleteSuppressedDestinationRequest::class
        );
    }

    public static function deleteSuppressedDestinationResponse(): Schema
    {
        if (isset(self::$DeleteSuppressedDestinationResponse)) {
            return self::$DeleteSuppressedDestinationResponse;
        }

        return self::$DeleteSuppressedDestinationResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteSuppressedDestinationResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteSuppressedDestinationResponse::class
        );
    }

    public static function deleteTenantRequest(): Schema
    {
        if (isset(self::$DeleteTenantRequest)) {
            return self::$DeleteTenantRequest;
        }

        return self::$DeleteTenantRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteTenantRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteTenantRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteTenantRequest::class
        );
    }

    public static function deleteTenantResourceAssociationRequest(): Schema
    {
        if (isset(self::$DeleteTenantResourceAssociationRequest)) {
            return self::$DeleteTenantResourceAssociationRequest;
        }

        return self::$DeleteTenantResourceAssociationRequest = new Schema(
            id: 'com.amazonaws.sesv2#DeleteTenantResourceAssociationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeleteTenantResourceAssociationRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DeleteTenantResourceAssociationRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: DeleteTenantResourceAssociationRequest::class
        );
    }

    public static function deleteTenantResourceAssociationResponse(): Schema
    {
        if (isset(self::$DeleteTenantResourceAssociationResponse)) {
            return self::$DeleteTenantResourceAssociationResponse;
        }

        return self::$DeleteTenantResourceAssociationResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteTenantResourceAssociationResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteTenantResourceAssociationResponse::class
        );
    }

    public static function deleteTenantResponse(): Schema
    {
        if (isset(self::$DeleteTenantResponse)) {
            return self::$DeleteTenantResponse;
        }

        return self::$DeleteTenantResponse = new Schema(
            id: 'com.amazonaws.sesv2#DeleteTenantResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteTenantResponse::class
        );
    }

    public static function deliverabilityTestReport(): Schema
    {
        if (isset(self::$DeliverabilityTestReport)) {
            return self::$DeliverabilityTestReport;
        }

        return self::$DeliverabilityTestReport = new Schema(
            id: 'com.amazonaws.sesv2#DeliverabilityTestReport',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeliverabilityTestReport$ReportId', type: ShapeType::String_, memberName: 'ReportId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#DeliverabilityTestReport$ReportName', type: ShapeType::String_, memberName: 'ReportName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#DeliverabilityTestReport$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#DeliverabilityTestReport$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#DeliverabilityTestReport$CreateDate', type: ShapeType::Timestamp, memberName: 'CreateDate', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sesv2#DeliverabilityTestReport$DeliverabilityTestStatus', type: ShapeType::Enum, memberName: 'DeliverabilityTestStatus', memberIndex: 5, targetClass: DeliverabilityTestStatus::class)
            ],
            targetClass: DeliverabilityTestReport::class
        );
    }

    public static function deliveryAttributes(): Schema
    {
        if (isset(self::$DeliveryAttributes)) {
            return self::$DeliveryAttributes;
        }

        return self::$DeliveryAttributes = new Schema(
            id: 'com.amazonaws.sesv2#DeliveryAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeliveryAttributes$SharedPoolDeliveryMode', type: ShapeType::Enum, memberName: 'SharedPoolDeliveryMode', memberIndex: 0, targetClass: AccountSharedPoolDeliveryMode::class)
            ],
            targetClass: DeliveryAttributes::class
        );
    }

    public static function deliveryOptions(): Schema
    {
        if (isset(self::$DeliveryOptions)) {
            return self::$DeliveryOptions;
        }

        return self::$DeliveryOptions = new Schema(
            id: 'com.amazonaws.sesv2#DeliveryOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DeliveryOptions$TlsPolicy', type: ShapeType::Enum, memberName: 'TlsPolicy', memberIndex: 0, targetClass: TlsPolicy::class),
                new Schema(id: 'com.amazonaws.sesv2#DeliveryOptions$SendingPoolName', type: ShapeType::String_, memberName: 'SendingPoolName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#DeliveryOptions$MaxDeliverySeconds', type: ShapeType::Long, memberName: 'MaxDeliverySeconds', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#DeliveryOptions$SharedPoolDeliveryMode', type: ShapeType::Enum, memberName: 'SharedPoolDeliveryMode', memberIndex: 3, targetClass: SharedPoolDeliveryMode::class)
            ],
            targetClass: DeliveryOptions::class
        );
    }

    public static function destination(): Schema
    {
        if (isset(self::$Destination)) {
            return self::$Destination;
        }

        return self::$Destination = new Schema(
            id: 'com.amazonaws.sesv2#Destination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Destination$ToAddresses', type: ShapeType::List_, memberName: 'ToAddresses', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailAddressList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EmailAddressList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#Destination$CcAddresses', type: ShapeType::List_, memberName: 'CcAddresses', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailAddressList$member']),
                new Schema(id: 'com.amazonaws.sesv2#Destination$BccAddresses', type: ShapeType::List_, memberName: 'BccAddresses', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailAddressList$member'])
            ],
            targetClass: Destination::class
        );
    }

    public static function details(): Schema
    {
        if (isset(self::$Details)) {
            return self::$Details;
        }

        return self::$Details = new Schema(
            id: 'com.amazonaws.sesv2#Details',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Details$RoutesDetails', type: ShapeType::List_, memberName: 'RoutesDetails', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#RoutesDetails$member'] ??= new Schema(id: 'com.amazonaws.sesv2#RoutesDetails$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::routeDetails()->getMembers(), targetClass: RouteDetails::class), traits: [14 => true])
            ],
            targetClass: Details::class
        );
    }

    public static function disassociateEmailIdentityCertificateRequest(): Schema
    {
        if (isset(self::$DisassociateEmailIdentityCertificateRequest)) {
            return self::$DisassociateEmailIdentityCertificateRequest;
        }

        return self::$DisassociateEmailIdentityCertificateRequest = new Schema(
            id: 'com.amazonaws.sesv2#DisassociateEmailIdentityCertificateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DisassociateEmailIdentityCertificateRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DisassociateEmailIdentityCertificateRequest$FromAddress', type: ShapeType::String_, memberName: 'FromAddress', memberIndex: 1)
            ],
            targetClass: DisassociateEmailIdentityCertificateRequest::class
        );
    }

    public static function disassociateEmailIdentityCertificateResponse(): Schema
    {
        if (isset(self::$DisassociateEmailIdentityCertificateResponse)) {
            return self::$DisassociateEmailIdentityCertificateResponse;
        }

        return self::$DisassociateEmailIdentityCertificateResponse = new Schema(
            id: 'com.amazonaws.sesv2#DisassociateEmailIdentityCertificateResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DisassociateEmailIdentityCertificateResponse::class
        );
    }

    public static function dkimAttributes(): Schema
    {
        if (isset(self::$DkimAttributes)) {
            return self::$DkimAttributes;
        }

        return self::$DkimAttributes = new Schema(
            id: 'com.amazonaws.sesv2#DkimAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DkimAttributes$SigningEnabled', type: ShapeType::Boolean, memberName: 'SigningEnabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#DkimAttributes$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, targetClass: DkimStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#DkimAttributes$Tokens', type: ShapeType::List_, memberName: 'Tokens', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DnsTokenList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DnsTokenList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#DkimAttributes$SigningHostedZone', type: ShapeType::String_, memberName: 'SigningHostedZone', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#DkimAttributes$SigningAttributesOrigin', type: ShapeType::Enum, memberName: 'SigningAttributesOrigin', memberIndex: 4, targetClass: DkimSigningAttributesOrigin::class),
                new Schema(id: 'com.amazonaws.sesv2#DkimAttributes$NextSigningKeyLength', type: ShapeType::Enum, memberName: 'NextSigningKeyLength', memberIndex: 5, targetClass: DkimSigningKeyLength::class),
                new Schema(id: 'com.amazonaws.sesv2#DkimAttributes$CurrentSigningKeyLength', type: ShapeType::Enum, memberName: 'CurrentSigningKeyLength', memberIndex: 6, targetClass: DkimSigningKeyLength::class),
                new Schema(id: 'com.amazonaws.sesv2#DkimAttributes$LastKeyGenerationTimestamp', type: ShapeType::Timestamp, memberName: 'LastKeyGenerationTimestamp', memberIndex: 7)
            ],
            targetClass: DkimAttributes::class
        );
    }

    public static function dkimSigningAttributes(): Schema
    {
        if (isset(self::$DkimSigningAttributes)) {
            return self::$DkimSigningAttributes;
        }

        return self::$DkimSigningAttributes = new Schema(
            id: 'com.amazonaws.sesv2#DkimSigningAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DkimSigningAttributes$DomainSigningSelector', type: ShapeType::String_, memberName: 'DomainSigningSelector', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#DkimSigningAttributes$DomainSigningPrivateKey', type: ShapeType::String_, memberName: 'DomainSigningPrivateKey', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DkimSigningAttributes$NextSigningKeyLength', type: ShapeType::Enum, memberName: 'NextSigningKeyLength', memberIndex: 2, targetClass: DkimSigningKeyLength::class),
                new Schema(id: 'com.amazonaws.sesv2#DkimSigningAttributes$DomainSigningAttributesOrigin', type: ShapeType::Enum, memberName: 'DomainSigningAttributesOrigin', memberIndex: 3, targetClass: DkimSigningAttributesOrigin::class)
            ],
            targetClass: DkimSigningAttributes::class
        );
    }

    public static function dnsSetupBimi(): Schema
    {
        if (isset(self::$DnsSetupBimi)) {
            return self::$DnsSetupBimi;
        }

        return self::$DnsSetupBimi = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupBimi',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupBimi$LogoUrl', type: ShapeType::String_, memberName: 'LogoUrl', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupBimi$CertificateUrl', type: ShapeType::String_, memberName: 'CertificateUrl', memberIndex: 1)
            ],
            targetClass: DnsSetupBimi::class
        );
    }

    public static function dnsSetupDkim(): Schema
    {
        if (isset(self::$DnsSetupDkim)) {
            return self::$DnsSetupDkim;
        }

        return self::$DnsSetupDkim = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupDkim',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DnsSetupDkim::class
        );
    }

    public static function dnsSetupDmarc(): Schema
    {
        if (isset(self::$DnsSetupDmarc)) {
            return self::$DnsSetupDmarc;
        }

        return self::$DnsSetupDmarc = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupDmarc',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DnsSetupDmarc::class
        );
    }

    public static function dnsSetupMailFrom(): Schema
    {
        if (isset(self::$DnsSetupMailFrom)) {
            return self::$DnsSetupMailFrom;
        }

        return self::$DnsSetupMailFrom = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupMailFrom',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DnsSetupMailFrom::class
        );
    }

    public static function dnsSetupNotSupportedException(): Schema
    {
        if (isset(self::$DnsSetupNotSupportedException)) {
            return self::$DnsSetupNotSupportedException;
        }

        return self::$DnsSetupNotSupportedException = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupNotSupportedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupNotSupportedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: DnsSetupNotSupportedException::class
        );
    }

    public static function dnsSetupRecords(): Schema
    {
        if (isset(self::$DnsSetupRecords)) {
            return self::$DnsSetupRecords;
        }

        return self::$DnsSetupRecords = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupRecords',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupRecords$Dkim', type: ShapeType::Structure, memberName: 'Dkim', memberIndex: 0, members: self::dnsSetupRecordsResult()->getMembers(), targetClass: DnsSetupRecordsResult::class),
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupRecords$MailFrom', type: ShapeType::Structure, memberName: 'MailFrom', memberIndex: 1, members: self::dnsSetupRecordsResult()->getMembers(), targetClass: DnsSetupRecordsResult::class),
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupRecords$Dmarc', type: ShapeType::Structure, memberName: 'Dmarc', memberIndex: 2, members: self::dnsSetupRecordsResult()->getMembers(), targetClass: DnsSetupRecordsResult::class),
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupRecords$Tracking', type: ShapeType::Structure, memberName: 'Tracking', memberIndex: 3, members: self::dnsSetupRecordsResult()->getMembers(), targetClass: DnsSetupRecordsResult::class),
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupRecords$Bimi', type: ShapeType::Structure, memberName: 'Bimi', memberIndex: 4, members: self::dnsSetupRecordsResult()->getMembers(), targetClass: DnsSetupRecordsResult::class)
            ],
            targetClass: DnsSetupRecords::class
        );
    }

    public static function dnsSetupRecordsResult(): Schema
    {
        if (isset(self::$DnsSetupRecordsResult)) {
            return self::$DnsSetupRecordsResult;
        }

        return self::$DnsSetupRecordsResult = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupRecordsResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupRecordsResult$Outcome', type: ShapeType::Enum, memberName: 'Outcome', memberIndex: 0, traits: [14 => true], targetClass: DnsSetupRecordsOutcome::class),
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupRecordsResult$Reason', type: ShapeType::Enum, memberName: 'Reason', memberIndex: 1, targetClass: DnsSetupSkipReason::class)
            ],
            targetClass: DnsSetupRecordsResult::class
        );
    }

    public static function dnsSetupTracking(): Schema
    {
        if (isset(self::$DnsSetupTracking)) {
            return self::$DnsSetupTracking;
        }

        return self::$DnsSetupTracking = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupTracking',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DnsSetupTracking$SubdomainPrefix', type: ShapeType::String_, memberName: 'SubdomainPrefix', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DnsSetupTracking::class
        );
    }

    public static function domainDeliverabilityCampaign(): Schema
    {
        if (isset(self::$DomainDeliverabilityCampaign)) {
            return self::$DomainDeliverabilityCampaign;
        }

        return self::$DomainDeliverabilityCampaign = new Schema(
            id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$CampaignId', type: ShapeType::String_, memberName: 'CampaignId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$ImageUrl', type: ShapeType::String_, memberName: 'ImageUrl', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$FromAddress', type: ShapeType::String_, memberName: 'FromAddress', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$SendingIps', type: ShapeType::List_, memberName: 'SendingIps', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#IpList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#IpList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$FirstSeenDateTime', type: ShapeType::Timestamp, memberName: 'FirstSeenDateTime', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$LastSeenDateTime', type: ShapeType::Timestamp, memberName: 'LastSeenDateTime', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$InboxCount', type: ShapeType::Long, memberName: 'InboxCount', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$SpamCount', type: ShapeType::Long, memberName: 'SpamCount', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$ReadRate', type: ShapeType::Double, memberName: 'ReadRate', memberIndex: 9),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$DeleteRate', type: ShapeType::Double, memberName: 'DeleteRate', memberIndex: 10),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$ReadDeleteRate', type: ShapeType::Double, memberName: 'ReadDeleteRate', memberIndex: 11),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$ProjectedVolume', type: ShapeType::Long, memberName: 'ProjectedVolume', memberIndex: 12),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaign$Esps', type: ShapeType::List_, memberName: 'Esps', memberIndex: 13, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#Esps$member'] ??= new Schema(id: 'com.amazonaws.sesv2#Esps$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: DomainDeliverabilityCampaign::class
        );
    }

    public static function domainDeliverabilityTrackingOption(): Schema
    {
        if (isset(self::$DomainDeliverabilityTrackingOption)) {
            return self::$DomainDeliverabilityTrackingOption;
        }

        return self::$DomainDeliverabilityTrackingOption = new Schema(
            id: 'com.amazonaws.sesv2#DomainDeliverabilityTrackingOption',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityTrackingOption$Domain', type: ShapeType::String_, memberName: 'Domain', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityTrackingOption$SubscriptionStartDate', type: ShapeType::Timestamp, memberName: 'SubscriptionStartDate', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityTrackingOption$InboxPlacementTrackingOption', type: ShapeType::Structure, memberName: 'InboxPlacementTrackingOption', memberIndex: 2, members: self::inboxPlacementTrackingOption()->getMembers(), targetClass: InboxPlacementTrackingOption::class)
            ],
            targetClass: DomainDeliverabilityTrackingOption::class
        );
    }

    public static function domainIspPlacement(): Schema
    {
        if (isset(self::$DomainIspPlacement)) {
            return self::$DomainIspPlacement;
        }

        return self::$DomainIspPlacement = new Schema(
            id: 'com.amazonaws.sesv2#DomainIspPlacement',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#DomainIspPlacement$IspName', type: ShapeType::String_, memberName: 'IspName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#DomainIspPlacement$InboxRawCount', type: ShapeType::Long, memberName: 'InboxRawCount', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#DomainIspPlacement$SpamRawCount', type: ShapeType::Long, memberName: 'SpamRawCount', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#DomainIspPlacement$InboxPercentage', type: ShapeType::Double, memberName: 'InboxPercentage', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#DomainIspPlacement$SpamPercentage', type: ShapeType::Double, memberName: 'SpamPercentage', memberIndex: 4)
            ],
            targetClass: DomainIspPlacement::class
        );
    }

    public static function emailAddressInsightsMailboxEvaluations(): Schema
    {
        if (isset(self::$EmailAddressInsightsMailboxEvaluations)) {
            return self::$EmailAddressInsightsMailboxEvaluations;
        }

        return self::$EmailAddressInsightsMailboxEvaluations = new Schema(
            id: 'com.amazonaws.sesv2#EmailAddressInsightsMailboxEvaluations',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressInsightsMailboxEvaluations$HasValidSyntax', type: ShapeType::Structure, memberName: 'HasValidSyntax', memberIndex: 0, members: self::emailAddressInsightsVerdict()->getMembers(), targetClass: EmailAddressInsightsVerdict::class),
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressInsightsMailboxEvaluations$HasValidDnsRecords', type: ShapeType::Structure, memberName: 'HasValidDnsRecords', memberIndex: 1, members: self::emailAddressInsightsVerdict()->getMembers(), targetClass: EmailAddressInsightsVerdict::class),
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressInsightsMailboxEvaluations$MailboxExists', type: ShapeType::Structure, memberName: 'MailboxExists', memberIndex: 2, members: self::emailAddressInsightsVerdict()->getMembers(), targetClass: EmailAddressInsightsVerdict::class),
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressInsightsMailboxEvaluations$IsRoleAddress', type: ShapeType::Structure, memberName: 'IsRoleAddress', memberIndex: 3, members: self::emailAddressInsightsVerdict()->getMembers(), targetClass: EmailAddressInsightsVerdict::class),
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressInsightsMailboxEvaluations$IsDisposable', type: ShapeType::Structure, memberName: 'IsDisposable', memberIndex: 4, members: self::emailAddressInsightsVerdict()->getMembers(), targetClass: EmailAddressInsightsVerdict::class),
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressInsightsMailboxEvaluations$IsRandomInput', type: ShapeType::Structure, memberName: 'IsRandomInput', memberIndex: 5, members: self::emailAddressInsightsVerdict()->getMembers(), targetClass: EmailAddressInsightsVerdict::class)
            ],
            targetClass: EmailAddressInsightsMailboxEvaluations::class
        );
    }

    public static function emailAddressInsightsVerdict(): Schema
    {
        if (isset(self::$EmailAddressInsightsVerdict)) {
            return self::$EmailAddressInsightsVerdict;
        }

        return self::$EmailAddressInsightsVerdict = new Schema(
            id: 'com.amazonaws.sesv2#EmailAddressInsightsVerdict',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressInsightsVerdict$ConfidenceVerdict', type: ShapeType::Enum, memberName: 'ConfidenceVerdict', memberIndex: 0, targetClass: EmailAddressInsightsConfidenceVerdict::class)
            ],
            targetClass: EmailAddressInsightsVerdict::class
        );
    }

    public static function emailAddressValidation(): Schema
    {
        if (isset(self::$EmailAddressValidation)) {
            return self::$EmailAddressValidation;
        }

        return self::$EmailAddressValidation = new Schema(
            id: 'com.amazonaws.sesv2#EmailAddressValidation',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressValidation$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, traits: [14 => true], targetClass: FeatureStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#EmailAddressValidation$ConfidenceVerdictThreshold', type: ShapeType::Enum, memberName: 'ConfidenceVerdictThreshold', memberIndex: 1, targetClass: EmailAddressValidationConfidenceVerdictThreshold::class)
            ],
            targetClass: EmailAddressValidation::class
        );
    }

    public static function emailContent(): Schema
    {
        if (isset(self::$EmailContent)) {
            return self::$EmailContent;
        }

        return self::$EmailContent = new Schema(
            id: 'com.amazonaws.sesv2#EmailContent',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EmailContent$Simple', type: ShapeType::Structure, memberName: 'Simple', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#Message$Subject', type: ShapeType::Structure, memberName: 'Subject', memberIndex: 0, traits: [14 => true], targetClass: Content::class), new Schema(id: 'com.amazonaws.sesv2#Message$Body', type: ShapeType::Structure, memberName: 'Body', memberIndex: 1, traits: [14 => true], targetClass: Body::class), new Schema(id: 'com.amazonaws.sesv2#Message$Headers', type: ShapeType::List_, memberName: 'Headers', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageHeaderList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageHeaderList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageHeader()->getMembers(), targetClass: MessageHeader::class)), new Schema(id: 'com.amazonaws.sesv2#Message$Attachments', type: ShapeType::List_, memberName: 'Attachments', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#AttachmentList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#AttachmentList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachment()->getMembers(), targetClass: Attachment::class))], targetClass: Message::class),
                new Schema(id: 'com.amazonaws.sesv2#EmailContent$Raw', type: ShapeType::Structure, memberName: 'Raw', memberIndex: 1, members: self::rawMessage()->getMembers(), targetClass: RawMessage::class),
                new Schema(id: 'com.amazonaws.sesv2#EmailContent$Template', type: ShapeType::Structure, memberName: 'Template', memberIndex: 2, members: self::template()->getMembers(), targetClass: Template::class)
            ],
            targetClass: EmailContent::class
        );
    }

    public static function emailInsights(): Schema
    {
        if (isset(self::$EmailInsights)) {
            return self::$EmailInsights;
        }

        return self::$EmailInsights = new Schema(
            id: 'com.amazonaws.sesv2#EmailInsights',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EmailInsights$Destination', type: ShapeType::String_, memberName: 'Destination', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#EmailInsights$Isp', type: ShapeType::String_, memberName: 'Isp', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#EmailInsights$Events', type: ShapeType::List_, memberName: 'Events', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#InsightsEvents$member'] ??= new Schema(id: 'com.amazonaws.sesv2#InsightsEvents$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Timestamp', type: ShapeType::Timestamp, memberName: 'Timestamp', memberIndex: 0), new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, targetClass: EventType::class), new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Details', type: ShapeType::Structure, memberName: 'Details', memberIndex: 2, targetClass: EventDetails::class)], targetClass: InsightsEvent::class))
            ],
            targetClass: EmailInsights::class
        );
    }

    public static function emailTemplateContent(): Schema
    {
        if (isset(self::$EmailTemplateContent)) {
            return self::$EmailTemplateContent;
        }

        return self::$EmailTemplateContent = new Schema(
            id: 'com.amazonaws.sesv2#EmailTemplateContent',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EmailTemplateContent$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#EmailTemplateContent$Text', type: ShapeType::String_, memberName: 'Text', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#EmailTemplateContent$Html', type: ShapeType::String_, memberName: 'Html', memberIndex: 2)
            ],
            targetClass: EmailTemplateContent::class
        );
    }

    public static function emailTemplateMetadata(): Schema
    {
        if (isset(self::$EmailTemplateMetadata)) {
            return self::$EmailTemplateMetadata;
        }

        return self::$EmailTemplateMetadata = new Schema(
            id: 'com.amazonaws.sesv2#EmailTemplateMetadata',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EmailTemplateMetadata$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#EmailTemplateMetadata$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 1)
            ],
            targetClass: EmailTemplateMetadata::class
        );
    }

    public static function eventBridgeDestination(): Schema
    {
        if (isset(self::$EventBridgeDestination)) {
            return self::$EventBridgeDestination;
        }

        return self::$EventBridgeDestination = new Schema(
            id: 'com.amazonaws.sesv2#EventBridgeDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EventBridgeDestination$EventBusArn', type: ShapeType::String_, memberName: 'EventBusArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: EventBridgeDestination::class
        );
    }

    public static function eventDestination(): Schema
    {
        if (isset(self::$EventDestination)) {
            return self::$EventDestination;
        }

        return self::$EventDestination = new Schema(
            id: 'com.amazonaws.sesv2#EventDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EventDestination$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#EventDestination$MatchingEventTypes', type: ShapeType::List_, memberName: 'MatchingEventTypes', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EventTypes$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EventTypes$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: EventType::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#EventDestination$Enabled', type: ShapeType::Boolean, memberName: 'Enabled', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#EventDestination$KinesisFirehoseDestination', type: ShapeType::Structure, memberName: 'KinesisFirehoseDestination', memberIndex: 3, members: self::kinesisFirehoseDestination()->getMembers(), targetClass: KinesisFirehoseDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDestination$CloudWatchDestination', type: ShapeType::Structure, memberName: 'CloudWatchDestination', memberIndex: 4, members: [new Schema(id: 'com.amazonaws.sesv2#CloudWatchDestination$DimensionConfigurations', type: ShapeType::List_, memberName: 'DimensionConfigurations', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#CloudWatchDimensionConfigurations$member'] ??= new Schema(id: 'com.amazonaws.sesv2#CloudWatchDimensionConfigurations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::cloudWatchDimensionConfiguration()->getMembers(), targetClass: CloudWatchDimensionConfiguration::class), traits: [14 => true])], targetClass: CloudWatchDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDestination$SnsDestination', type: ShapeType::Structure, memberName: 'SnsDestination', memberIndex: 5, members: self::snsDestination()->getMembers(), targetClass: SnsDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDestination$EventBridgeDestination', type: ShapeType::Structure, memberName: 'EventBridgeDestination', memberIndex: 6, members: self::eventBridgeDestination()->getMembers(), targetClass: EventBridgeDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDestination$PinpointDestination', type: ShapeType::Structure, memberName: 'PinpointDestination', memberIndex: 7, members: self::pinpointDestination()->getMembers(), targetClass: PinpointDestination::class)
            ],
            targetClass: EventDestination::class
        );
    }

    public static function eventDestinationDefinition(): Schema
    {
        if (isset(self::$EventDestinationDefinition)) {
            return self::$EventDestinationDefinition;
        }

        return self::$EventDestinationDefinition = new Schema(
            id: 'com.amazonaws.sesv2#EventDestinationDefinition',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EventDestinationDefinition$Enabled', type: ShapeType::Boolean, memberName: 'Enabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#EventDestinationDefinition$MatchingEventTypes', type: ShapeType::List_, memberName: 'MatchingEventTypes', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EventTypes$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EventTypes$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: EventType::class)),
                new Schema(id: 'com.amazonaws.sesv2#EventDestinationDefinition$KinesisFirehoseDestination', type: ShapeType::Structure, memberName: 'KinesisFirehoseDestination', memberIndex: 2, members: self::kinesisFirehoseDestination()->getMembers(), targetClass: KinesisFirehoseDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDestinationDefinition$CloudWatchDestination', type: ShapeType::Structure, memberName: 'CloudWatchDestination', memberIndex: 3, members: [new Schema(id: 'com.amazonaws.sesv2#CloudWatchDestination$DimensionConfigurations', type: ShapeType::List_, memberName: 'DimensionConfigurations', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#CloudWatchDimensionConfigurations$member'] ??= new Schema(id: 'com.amazonaws.sesv2#CloudWatchDimensionConfigurations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::cloudWatchDimensionConfiguration()->getMembers(), targetClass: CloudWatchDimensionConfiguration::class), traits: [14 => true])], targetClass: CloudWatchDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDestinationDefinition$SnsDestination', type: ShapeType::Structure, memberName: 'SnsDestination', memberIndex: 4, members: self::snsDestination()->getMembers(), targetClass: SnsDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDestinationDefinition$EventBridgeDestination', type: ShapeType::Structure, memberName: 'EventBridgeDestination', memberIndex: 5, members: self::eventBridgeDestination()->getMembers(), targetClass: EventBridgeDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDestinationDefinition$PinpointDestination', type: ShapeType::Structure, memberName: 'PinpointDestination', memberIndex: 6, members: self::pinpointDestination()->getMembers(), targetClass: PinpointDestination::class)
            ],
            targetClass: EventDestinationDefinition::class
        );
    }

    public static function eventDetails(): Schema
    {
        if (isset(self::$EventDetails)) {
            return self::$EventDetails;
        }

        return self::$EventDetails = new Schema(
            id: 'com.amazonaws.sesv2#EventDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#EventDetails$Bounce', type: ShapeType::Structure, memberName: 'Bounce', memberIndex: 0, members: self::bounce()->getMembers(), targetClass: Bounce::class),
                new Schema(id: 'com.amazonaws.sesv2#EventDetails$Complaint', type: ShapeType::Structure, memberName: 'Complaint', memberIndex: 1, members: self::complaint()->getMembers(), targetClass: Complaint::class)
            ],
            targetClass: EventDetails::class
        );
    }

    public static function exportDataSource(): Schema
    {
        if (isset(self::$ExportDataSource)) {
            return self::$ExportDataSource;
        }

        return self::$ExportDataSource = new Schema(
            id: 'com.amazonaws.sesv2#ExportDataSource',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ExportDataSource$MetricsDataSource', type: ShapeType::Structure, memberName: 'MetricsDataSource', memberIndex: 0, members: self::metricsDataSource()->getMembers(), targetClass: MetricsDataSource::class),
                new Schema(id: 'com.amazonaws.sesv2#ExportDataSource$MessageInsightsDataSource', type: ShapeType::Structure, memberName: 'MessageInsightsDataSource', memberIndex: 1, members: self::messageInsightsDataSource()->getMembers(), targetClass: MessageInsightsDataSource::class)
            ],
            targetClass: ExportDataSource::class
        );
    }

    public static function exportDestination(): Schema
    {
        if (isset(self::$ExportDestination)) {
            return self::$ExportDestination;
        }

        return self::$ExportDestination = new Schema(
            id: 'com.amazonaws.sesv2#ExportDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ExportDestination$DataFormat', type: ShapeType::Enum, memberName: 'DataFormat', memberIndex: 0, traits: [14 => true], targetClass: DataFormat::class),
                new Schema(id: 'com.amazonaws.sesv2#ExportDestination$S3Url', type: ShapeType::String_, memberName: 'S3Url', memberIndex: 1)
            ],
            targetClass: ExportDestination::class
        );
    }

    public static function exportJobSummary(): Schema
    {
        if (isset(self::$ExportJobSummary)) {
            return self::$ExportJobSummary;
        }

        return self::$ExportJobSummary = new Schema(
            id: 'com.amazonaws.sesv2#ExportJobSummary',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ExportJobSummary$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#ExportJobSummary$ExportSourceType', type: ShapeType::Enum, memberName: 'ExportSourceType', memberIndex: 1, targetClass: ExportSourceType::class),
                new Schema(id: 'com.amazonaws.sesv2#ExportJobSummary$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 2, targetClass: JobStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#ExportJobSummary$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#ExportJobSummary$CompletedTimestamp', type: ShapeType::Timestamp, memberName: 'CompletedTimestamp', memberIndex: 4)
            ],
            targetClass: ExportJobSummary::class
        );
    }

    public static function exportMetric(): Schema
    {
        if (isset(self::$ExportMetric)) {
            return self::$ExportMetric;
        }

        return self::$ExportMetric = new Schema(
            id: 'com.amazonaws.sesv2#ExportMetric',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ExportMetric$Name', type: ShapeType::Enum, memberName: 'Name', memberIndex: 0, targetClass: Metric::class),
                new Schema(id: 'com.amazonaws.sesv2#ExportMetric$Aggregation', type: ShapeType::Enum, memberName: 'Aggregation', memberIndex: 1, targetClass: MetricAggregation::class)
            ],
            targetClass: ExportMetric::class
        );
    }

    public static function exportStatistics(): Schema
    {
        if (isset(self::$ExportStatistics)) {
            return self::$ExportStatistics;
        }

        return self::$ExportStatistics = new Schema(
            id: 'com.amazonaws.sesv2#ExportStatistics',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ExportStatistics$ProcessedRecordsCount', type: ShapeType::Integer, memberName: 'ProcessedRecordsCount', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#ExportStatistics$ExportedRecordsCount', type: ShapeType::Integer, memberName: 'ExportedRecordsCount', memberIndex: 1)
            ],
            targetClass: ExportStatistics::class
        );
    }

    public static function failureInfo(): Schema
    {
        if (isset(self::$FailureInfo)) {
            return self::$FailureInfo;
        }

        return self::$FailureInfo = new Schema(
            id: 'com.amazonaws.sesv2#FailureInfo',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#FailureInfo$FailedRecordsS3Url', type: ShapeType::String_, memberName: 'FailedRecordsS3Url', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#FailureInfo$ErrorMessage', type: ShapeType::String_, memberName: 'ErrorMessage', memberIndex: 1)
            ],
            targetClass: FailureInfo::class
        );
    }

    public static function getAccountRequest(): Schema
    {
        if (isset(self::$GetAccountRequest)) {
            return self::$GetAccountRequest;
        }

        return self::$GetAccountRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetAccountRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: GetAccountRequest::class
        );
    }

    public static function getAccountResponse(): Schema
    {
        if (isset(self::$GetAccountResponse)) {
            return self::$GetAccountResponse;
        }

        return self::$GetAccountResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetAccountResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$DedicatedIpAutoWarmupEnabled', type: ShapeType::Boolean, memberName: 'DedicatedIpAutoWarmupEnabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$ProductionAccessEnabled', type: ShapeType::Boolean, memberName: 'ProductionAccessEnabled', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$SendingEnabled', type: ShapeType::Boolean, memberName: 'SendingEnabled', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$EnforcementStatus', type: ShapeType::String_, memberName: 'EnforcementStatus', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$SendQuota', type: ShapeType::Structure, memberName: 'SendQuota', memberIndex: 4, members: self::sendQuota()->getMembers(), targetClass: SendQuota::class),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$SuppressionAttributes', type: ShapeType::Structure, memberName: 'SuppressionAttributes', memberIndex: 5, members: [new Schema(id: 'com.amazonaws.sesv2#SuppressionAttributes$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)), new Schema(id: 'com.amazonaws.sesv2#SuppressionAttributes$ValidationAttributes', type: ShapeType::Structure, memberName: 'ValidationAttributes', memberIndex: 1, targetClass: SuppressionValidationAttributes::class)], targetClass: SuppressionAttributes::class),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$Details', type: ShapeType::Structure, memberName: 'Details', memberIndex: 6, members: self::accountDetails()->getMembers(), targetClass: AccountDetails::class),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$VdmAttributes', type: ShapeType::Structure, memberName: 'VdmAttributes', memberIndex: 7, members: self::vdmAttributes()->getMembers(), targetClass: VdmAttributes::class),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$PricingAttributes', type: ShapeType::Structure, memberName: 'PricingAttributes', memberIndex: 8, members: self::pricingAttributes()->getMembers(), targetClass: PricingAttributes::class),
                new Schema(id: 'com.amazonaws.sesv2#GetAccountResponse$DeliveryAttributes', type: ShapeType::Structure, memberName: 'DeliveryAttributes', memberIndex: 9, members: self::deliveryAttributes()->getMembers(), targetClass: DeliveryAttributes::class)
            ],
            targetClass: GetAccountResponse::class
        );
    }

    public static function getBlacklistReportsRequest(): Schema
    {
        if (isset(self::$GetBlacklistReportsRequest)) {
            return self::$GetBlacklistReportsRequest;
        }

        return self::$GetBlacklistReportsRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetBlacklistReportsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetBlacklistReportsRequest$BlacklistItemNames', type: ShapeType::List_, memberName: 'BlacklistItemNames', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#BlacklistItemNames$member'] ??= new Schema(id: 'com.amazonaws.sesv2#BlacklistItemNames$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [9 => 'BlacklistItemNames', 14 => true])
            ],
            targetClass: GetBlacklistReportsRequest::class
        );
    }

    public static function getBlacklistReportsResponse(): Schema
    {
        if (isset(self::$GetBlacklistReportsResponse)) {
            return self::$GetBlacklistReportsResponse;
        }

        return self::$GetBlacklistReportsResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetBlacklistReportsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetBlacklistReportsResponse$BlacklistReport', type: ShapeType::Map, memberName: 'BlacklistReport', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#BlacklistReport$key'] ??= new Schema(id: 'com.amazonaws.sesv2#BlacklistReport$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#BlacklistReport$value'] ??= new Schema(id: 'com.amazonaws.sesv2#BlacklistReport$value', type: ShapeType::List_, memberName: 'value', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#BlacklistEntries$member'] ??= new Schema(id: 'com.amazonaws.sesv2#BlacklistEntries$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::blacklistEntry()->getMembers(), targetClass: BlacklistEntry::class)), traits: [14 => true])
            ],
            targetClass: GetBlacklistReportsResponse::class
        );
    }

    public static function getConfigurationSetEventDestinationsRequest(): Schema
    {
        if (isset(self::$GetConfigurationSetEventDestinationsRequest)) {
            return self::$GetConfigurationSetEventDestinationsRequest;
        }

        return self::$GetConfigurationSetEventDestinationsRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetConfigurationSetEventDestinationsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetEventDestinationsRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetConfigurationSetEventDestinationsRequest::class
        );
    }

    public static function getConfigurationSetEventDestinationsResponse(): Schema
    {
        if (isset(self::$GetConfigurationSetEventDestinationsResponse)) {
            return self::$GetConfigurationSetEventDestinationsResponse;
        }

        return self::$GetConfigurationSetEventDestinationsResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetConfigurationSetEventDestinationsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetEventDestinationsResponse$EventDestinations', type: ShapeType::List_, memberName: 'EventDestinations', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EventDestinations$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EventDestinations$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::eventDestination()->getMembers(), targetClass: EventDestination::class))
            ],
            targetClass: GetConfigurationSetEventDestinationsResponse::class
        );
    }

    public static function getConfigurationSetRequest(): Schema
    {
        if (isset(self::$GetConfigurationSetRequest)) {
            return self::$GetConfigurationSetRequest;
        }

        return self::$GetConfigurationSetRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetConfigurationSetRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetConfigurationSetRequest::class
        );
    }

    public static function getConfigurationSetResponse(): Schema
    {
        if (isset(self::$GetConfigurationSetResponse)) {
            return self::$GetConfigurationSetResponse;
        }

        return self::$GetConfigurationSetResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetConfigurationSetResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$TrackingOptions', type: ShapeType::Structure, memberName: 'TrackingOptions', memberIndex: 1, members: self::trackingOptions()->getMembers(), targetClass: TrackingOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$DeliveryOptions', type: ShapeType::Structure, memberName: 'DeliveryOptions', memberIndex: 2, members: self::deliveryOptions()->getMembers(), targetClass: DeliveryOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$ReputationOptions', type: ShapeType::Structure, memberName: 'ReputationOptions', memberIndex: 3, members: self::reputationOptions()->getMembers(), targetClass: ReputationOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$SendingOptions', type: ShapeType::Structure, memberName: 'SendingOptions', memberIndex: 4, members: self::sendingOptions()->getMembers(), targetClass: SendingOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$SuppressionOptions', type: ShapeType::Structure, memberName: 'SuppressionOptions', memberIndex: 6, members: [new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)), new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$SuppressionScope', type: ShapeType::Enum, memberName: 'SuppressionScope', memberIndex: 1, targetClass: SuppressionListScope::class), new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$ValidationOptions', type: ShapeType::Structure, memberName: 'ValidationOptions', memberIndex: 2, targetClass: SuppressionValidationOptions::class)], targetClass: SuppressionOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$VdmOptions', type: ShapeType::Structure, memberName: 'VdmOptions', memberIndex: 7, members: [new Schema(id: 'com.amazonaws.sesv2#VdmOptions$DashboardOptions', type: ShapeType::Structure, memberName: 'DashboardOptions', memberIndex: 0, targetClass: DashboardOptions::class), new Schema(id: 'com.amazonaws.sesv2#VdmOptions$GuardianOptions', type: ShapeType::Structure, memberName: 'GuardianOptions', memberIndex: 1, targetClass: GuardianOptions::class)], targetClass: VdmOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$ArchivingOptions', type: ShapeType::Structure, memberName: 'ArchivingOptions', memberIndex: 8, members: self::archivingOptions()->getMembers(), targetClass: ArchivingOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$MessageSecurityOptions', type: ShapeType::Structure, memberName: 'MessageSecurityOptions', memberIndex: 9, members: [new Schema(id: 'com.amazonaws.sesv2#MessageSecurityOptions$SigningScheme', type: ShapeType::Union, memberName: 'SigningScheme', memberIndex: 0, targetClass: SigningScheme::class)], targetClass: MessageSecurityOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#GetConfigurationSetResponse$ContactListOptions', type: ShapeType::Union, memberName: 'ContactListOptions', memberIndex: 10, members: [new Schema(id: 'com.amazonaws.sesv2#ContactListOptions$NoContactListOptions', type: ShapeType::Structure, memberName: 'NoContactListOptions', memberIndex: 0, targetClass: NoContactListOptions::class), new Schema(id: 'com.amazonaws.sesv2#ContactListOptions$ListManagementOptions', type: ShapeType::Structure, memberName: 'ListManagementOptions', memberIndex: 1, targetClass: ConfigurationSetListManagementOptions::class)], targetClass: ContactListOptions::class)
            ],
            targetClass: GetConfigurationSetResponse::class
        );
    }

    public static function getContactListRequest(): Schema
    {
        if (isset(self::$GetContactListRequest)) {
            return self::$GetContactListRequest;
        }

        return self::$GetContactListRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetContactListRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetContactListRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetContactListRequest::class
        );
    }

    public static function getContactListResponse(): Schema
    {
        if (isset(self::$GetContactListResponse)) {
            return self::$GetContactListResponse;
        }

        return self::$GetContactListResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetContactListResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetContactListResponse$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetContactListResponse$Topics', type: ShapeType::List_, memberName: 'Topics', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#Topics$member'] ??= new Schema(id: 'com.amazonaws.sesv2#Topics$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::topic()->getMembers(), targetClass: Topic::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetContactListResponse$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#GetContactListResponse$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#GetContactListResponse$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sesv2#GetContactListResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetContactListResponse$AttributesSchemaDetails', type: ShapeType::Map, memberName: 'AttributesSchemaDetails', memberIndex: 6, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributesSchemaDetailsMap$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributesSchemaDetailsMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributesSchemaDetailsMap$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributesSchemaDetailsMap$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::contactAttributesSchemaDetail()->getMembers(), targetClass: ContactAttributesSchemaDetail::class))
            ],
            targetClass: GetContactListResponse::class
        );
    }

    public static function getContactRequest(): Schema
    {
        if (isset(self::$GetContactRequest)) {
            return self::$GetContactRequest;
        }

        return self::$GetContactRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetContactRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetContactRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetContactRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 1, traits: [6 => true, 14 => true])
            ],
            targetClass: GetContactRequest::class
        );
    }

    public static function getContactResponse(): Schema
    {
        if (isset(self::$GetContactResponse)) {
            return self::$GetContactResponse;
        }

        return self::$GetContactResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetContactResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$UnsubscribeAll', type: ShapeType::Boolean, memberName: 'UnsubscribeAll', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$TopicPreferences', type: ShapeType::List_, memberName: 'TopicPreferences', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TopicPreferenceList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TopicPreferenceList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::topicPreference()->getMembers(), targetClass: TopicPreference::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$TopicDefaultPreferences', type: ShapeType::List_, memberName: 'TopicDefaultPreferences', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TopicPreferenceList$member']),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$AttributesData', type: ShapeType::String_, memberName: 'AttributesData', memberIndex: 5, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$ContactExpiryTime', type: ShapeType::Timestamp, memberName: 'ContactExpiryTime', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sesv2#GetContactResponse$DefaultSubscriptionStatus', type: ShapeType::Enum, memberName: 'DefaultSubscriptionStatus', memberIndex: 9, targetClass: DefaultContactSubscriptionStatus::class)
            ],
            targetClass: GetContactResponse::class
        );
    }

    public static function getCustomVerificationEmailTemplateRequest(): Schema
    {
        if (isset(self::$GetCustomVerificationEmailTemplateRequest)) {
            return self::$GetCustomVerificationEmailTemplateRequest;
        }

        return self::$GetCustomVerificationEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetCustomVerificationEmailTemplateRequest::class
        );
    }

    public static function getCustomVerificationEmailTemplateResponse(): Schema
    {
        if (isset(self::$GetCustomVerificationEmailTemplateResponse)) {
            return self::$GetCustomVerificationEmailTemplateResponse;
        }

        return self::$GetCustomVerificationEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateResponse$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateResponse$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateResponse$TemplateSubject', type: ShapeType::String_, memberName: 'TemplateSubject', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateResponse$TemplateContent', type: ShapeType::String_, memberName: 'TemplateContent', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateResponse$SuccessRedirectionURL', type: ShapeType::String_, memberName: 'SuccessRedirectionURL', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#GetCustomVerificationEmailTemplateResponse$FailureRedirectionURL', type: ShapeType::String_, memberName: 'FailureRedirectionURL', memberIndex: 6)
            ],
            targetClass: GetCustomVerificationEmailTemplateResponse::class
        );
    }

    public static function getDedicatedIpPoolRequest(): Schema
    {
        if (isset(self::$GetDedicatedIpPoolRequest)) {
            return self::$GetDedicatedIpPoolRequest;
        }

        return self::$GetDedicatedIpPoolRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetDedicatedIpPoolRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpPoolRequest$PoolName', type: ShapeType::String_, memberName: 'PoolName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetDedicatedIpPoolRequest::class
        );
    }

    public static function getDedicatedIpPoolResponse(): Schema
    {
        if (isset(self::$GetDedicatedIpPoolResponse)) {
            return self::$GetDedicatedIpPoolResponse;
        }

        return self::$GetDedicatedIpPoolResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetDedicatedIpPoolResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpPoolResponse$DedicatedIpPool', type: ShapeType::Structure, memberName: 'DedicatedIpPool', memberIndex: 0, members: self::dedicatedIpPool()->getMembers(), targetClass: DedicatedIpPool::class)
            ],
            targetClass: GetDedicatedIpPoolResponse::class
        );
    }

    public static function getDedicatedIpRequest(): Schema
    {
        if (isset(self::$GetDedicatedIpRequest)) {
            return self::$GetDedicatedIpRequest;
        }

        return self::$GetDedicatedIpRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetDedicatedIpRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpRequest$Ip', type: ShapeType::String_, memberName: 'Ip', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetDedicatedIpRequest::class
        );
    }

    public static function getDedicatedIpResponse(): Schema
    {
        if (isset(self::$GetDedicatedIpResponse)) {
            return self::$GetDedicatedIpResponse;
        }

        return self::$GetDedicatedIpResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetDedicatedIpResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpResponse$DedicatedIp', type: ShapeType::Structure, memberName: 'DedicatedIp', memberIndex: 0, members: self::dedicatedIp()->getMembers(), targetClass: DedicatedIp::class)
            ],
            targetClass: GetDedicatedIpResponse::class
        );
    }

    public static function getDedicatedIpsRequest(): Schema
    {
        if (isset(self::$GetDedicatedIpsRequest)) {
            return self::$GetDedicatedIpsRequest;
        }

        return self::$GetDedicatedIpsRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetDedicatedIpsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpsRequest$PoolName', type: ShapeType::String_, memberName: 'PoolName', memberIndex: 0, traits: [9 => 'PoolName']),
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1, traits: [9 => 'NextToken']),
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2, traits: [9 => 'PageSize'])
            ],
            targetClass: GetDedicatedIpsRequest::class
        );
    }

    public static function getDedicatedIpsResponse(): Schema
    {
        if (isset(self::$GetDedicatedIpsResponse)) {
            return self::$GetDedicatedIpsResponse;
        }

        return self::$GetDedicatedIpsResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetDedicatedIpsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpsResponse$DedicatedIps', type: ShapeType::List_, memberName: 'DedicatedIps', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DedicatedIpList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DedicatedIpList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::dedicatedIp()->getMembers(), targetClass: DedicatedIp::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetDedicatedIpsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: GetDedicatedIpsResponse::class
        );
    }

    public static function getDeliverabilityDashboardOptionsRequest(): Schema
    {
        if (isset(self::$GetDeliverabilityDashboardOptionsRequest)) {
            return self::$GetDeliverabilityDashboardOptionsRequest;
        }

        return self::$GetDeliverabilityDashboardOptionsRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: GetDeliverabilityDashboardOptionsRequest::class
        );
    }

    public static function getDeliverabilityDashboardOptionsResponse(): Schema
    {
        if (isset(self::$GetDeliverabilityDashboardOptionsResponse)) {
            return self::$GetDeliverabilityDashboardOptionsResponse;
        }

        return self::$GetDeliverabilityDashboardOptionsResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsResponse$DashboardEnabled', type: ShapeType::Boolean, memberName: 'DashboardEnabled', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsResponse$SubscriptionExpiryDate', type: ShapeType::Timestamp, memberName: 'SubscriptionExpiryDate', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsResponse$AccountStatus', type: ShapeType::Enum, memberName: 'AccountStatus', memberIndex: 2, targetClass: DeliverabilityDashboardAccountStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsResponse$ActiveSubscribedDomains', type: ShapeType::List_, memberName: 'ActiveSubscribedDomains', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DomainDeliverabilityTrackingOptions$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityTrackingOptions$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::domainDeliverabilityTrackingOption()->getMembers(), targetClass: DomainDeliverabilityTrackingOption::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityDashboardOptionsResponse$PendingExpirationSubscribedDomains', type: ShapeType::List_, memberName: 'PendingExpirationSubscribedDomains', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DomainDeliverabilityTrackingOptions$member'])
            ],
            targetClass: GetDeliverabilityDashboardOptionsResponse::class
        );
    }

    public static function getDeliverabilityTestReportRequest(): Schema
    {
        if (isset(self::$GetDeliverabilityTestReportRequest)) {
            return self::$GetDeliverabilityTestReportRequest;
        }

        return self::$GetDeliverabilityTestReportRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetDeliverabilityTestReportRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityTestReportRequest$ReportId', type: ShapeType::String_, memberName: 'ReportId', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetDeliverabilityTestReportRequest::class
        );
    }

    public static function getDeliverabilityTestReportResponse(): Schema
    {
        if (isset(self::$GetDeliverabilityTestReportResponse)) {
            return self::$GetDeliverabilityTestReportResponse;
        }

        return self::$GetDeliverabilityTestReportResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetDeliverabilityTestReportResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityTestReportResponse$DeliverabilityTestReport', type: ShapeType::Structure, memberName: 'DeliverabilityTestReport', memberIndex: 0, members: self::deliverabilityTestReport()->getMembers(), traits: [14 => true], targetClass: DeliverabilityTestReport::class),
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityTestReportResponse$OverallPlacement', type: ShapeType::Structure, memberName: 'OverallPlacement', memberIndex: 1, members: self::placementStatistics()->getMembers(), traits: [14 => true], targetClass: PlacementStatistics::class),
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityTestReportResponse$IspPlacements', type: ShapeType::List_, memberName: 'IspPlacements', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#IspPlacements$member'] ??= new Schema(id: 'com.amazonaws.sesv2#IspPlacements$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::ispPlacement()->getMembers(), targetClass: IspPlacement::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityTestReportResponse$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#GetDeliverabilityTestReportResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: GetDeliverabilityTestReportResponse::class
        );
    }

    public static function getDomainDeliverabilityCampaignRequest(): Schema
    {
        if (isset(self::$GetDomainDeliverabilityCampaignRequest)) {
            return self::$GetDomainDeliverabilityCampaignRequest;
        }

        return self::$GetDomainDeliverabilityCampaignRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetDomainDeliverabilityCampaignRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDomainDeliverabilityCampaignRequest$CampaignId', type: ShapeType::String_, memberName: 'CampaignId', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetDomainDeliverabilityCampaignRequest::class
        );
    }

    public static function getDomainDeliverabilityCampaignResponse(): Schema
    {
        if (isset(self::$GetDomainDeliverabilityCampaignResponse)) {
            return self::$GetDomainDeliverabilityCampaignResponse;
        }

        return self::$GetDomainDeliverabilityCampaignResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetDomainDeliverabilityCampaignResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDomainDeliverabilityCampaignResponse$DomainDeliverabilityCampaign', type: ShapeType::Structure, memberName: 'DomainDeliverabilityCampaign', memberIndex: 0, members: self::domainDeliverabilityCampaign()->getMembers(), traits: [14 => true], targetClass: DomainDeliverabilityCampaign::class)
            ],
            targetClass: GetDomainDeliverabilityCampaignResponse::class
        );
    }

    public static function getDomainStatisticsReportRequest(): Schema
    {
        if (isset(self::$GetDomainStatisticsReportRequest)) {
            return self::$GetDomainStatisticsReportRequest;
        }

        return self::$GetDomainStatisticsReportRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetDomainStatisticsReportRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDomainStatisticsReportRequest$Domain', type: ShapeType::String_, memberName: 'Domain', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetDomainStatisticsReportRequest$StartDate', type: ShapeType::Timestamp, memberName: 'StartDate', memberIndex: 1, traits: [9 => 'StartDate', 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetDomainStatisticsReportRequest$EndDate', type: ShapeType::Timestamp, memberName: 'EndDate', memberIndex: 2, traits: [9 => 'EndDate', 14 => true])
            ],
            targetClass: GetDomainStatisticsReportRequest::class
        );
    }

    public static function getDomainStatisticsReportResponse(): Schema
    {
        if (isset(self::$GetDomainStatisticsReportResponse)) {
            return self::$GetDomainStatisticsReportResponse;
        }

        return self::$GetDomainStatisticsReportResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetDomainStatisticsReportResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetDomainStatisticsReportResponse$OverallVolume', type: ShapeType::Structure, memberName: 'OverallVolume', memberIndex: 0, members: self::overallVolume()->getMembers(), traits: [14 => true], targetClass: OverallVolume::class),
                new Schema(id: 'com.amazonaws.sesv2#GetDomainStatisticsReportResponse$DailyVolumes', type: ShapeType::List_, memberName: 'DailyVolumes', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DailyVolumes$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DailyVolumes$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::dailyVolume()->getMembers(), targetClass: DailyVolume::class), traits: [14 => true])
            ],
            targetClass: GetDomainStatisticsReportResponse::class
        );
    }

    public static function getEmailAddressInsightsRequest(): Schema
    {
        if (isset(self::$GetEmailAddressInsightsRequest)) {
            return self::$GetEmailAddressInsightsRequest;
        }

        return self::$GetEmailAddressInsightsRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetEmailAddressInsightsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetEmailAddressInsightsRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetEmailAddressInsightsRequest::class
        );
    }

    public static function getEmailAddressInsightsResponse(): Schema
    {
        if (isset(self::$GetEmailAddressInsightsResponse)) {
            return self::$GetEmailAddressInsightsResponse;
        }

        return self::$GetEmailAddressInsightsResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetEmailAddressInsightsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetEmailAddressInsightsResponse$MailboxValidation', type: ShapeType::Structure, memberName: 'MailboxValidation', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#MailboxValidation$IsValid', type: ShapeType::Structure, memberName: 'IsValid', memberIndex: 0, targetClass: EmailAddressInsightsVerdict::class), new Schema(id: 'com.amazonaws.sesv2#MailboxValidation$Evaluations', type: ShapeType::Structure, memberName: 'Evaluations', memberIndex: 1, targetClass: EmailAddressInsightsMailboxEvaluations::class)], targetClass: MailboxValidation::class)
            ],
            targetClass: GetEmailAddressInsightsResponse::class
        );
    }

    public static function getEmailIdentityPoliciesRequest(): Schema
    {
        if (isset(self::$GetEmailIdentityPoliciesRequest)) {
            return self::$GetEmailIdentityPoliciesRequest;
        }

        return self::$GetEmailIdentityPoliciesRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetEmailIdentityPoliciesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityPoliciesRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetEmailIdentityPoliciesRequest::class
        );
    }

    public static function getEmailIdentityPoliciesResponse(): Schema
    {
        if (isset(self::$GetEmailIdentityPoliciesResponse)) {
            return self::$GetEmailIdentityPoliciesResponse;
        }

        return self::$GetEmailIdentityPoliciesResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetEmailIdentityPoliciesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityPoliciesResponse$Policies', type: ShapeType::Map, memberName: 'Policies', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#PolicyMap$key'] ??= new Schema(id: 'com.amazonaws.sesv2#PolicyMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#PolicyMap$value'] ??= new Schema(id: 'com.amazonaws.sesv2#PolicyMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetEmailIdentityPoliciesResponse::class
        );
    }

    public static function getEmailIdentityRequest(): Schema
    {
        if (isset(self::$GetEmailIdentityRequest)) {
            return self::$GetEmailIdentityRequest;
        }

        return self::$GetEmailIdentityRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetEmailIdentityRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetEmailIdentityRequest::class
        );
    }

    public static function getEmailIdentityResponse(): Schema
    {
        if (isset(self::$GetEmailIdentityResponse)) {
            return self::$GetEmailIdentityResponse;
        }

        return self::$GetEmailIdentityResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetEmailIdentityResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$FeedbackForwardingStatus', type: ShapeType::Boolean, memberName: 'FeedbackForwardingStatus', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$VerifiedForSendingStatus', type: ShapeType::Boolean, memberName: 'VerifiedForSendingStatus', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$IdentityType', type: ShapeType::Enum, memberName: 'IdentityType', memberIndex: 2, targetClass: IdentityType::class),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$DkimAttributes', type: ShapeType::Structure, memberName: 'DkimAttributes', memberIndex: 3, members: self::dkimAttributes()->getMembers(), targetClass: DkimAttributes::class),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$MailFromAttributes', type: ShapeType::Structure, memberName: 'MailFromAttributes', memberIndex: 4, members: self::mailFromAttributes()->getMembers(), targetClass: MailFromAttributes::class),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$Policies', type: ShapeType::Map, memberName: 'Policies', memberIndex: 5, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#PolicyMap$key'] ??= new Schema(id: 'com.amazonaws.sesv2#PolicyMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#PolicyMap$value'] ??= new Schema(id: 'com.amazonaws.sesv2#PolicyMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$VerificationStatus', type: ShapeType::Enum, memberName: 'VerificationStatus', memberIndex: 8, targetClass: VerificationStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailIdentityResponse$VerificationInfo', type: ShapeType::Structure, memberName: 'VerificationInfo', memberIndex: 9, members: self::verificationInfo()->getMembers(), targetClass: VerificationInfo::class)
            ],
            targetClass: GetEmailIdentityResponse::class
        );
    }

    public static function getEmailTemplateRequest(): Schema
    {
        if (isset(self::$GetEmailTemplateRequest)) {
            return self::$GetEmailTemplateRequest;
        }

        return self::$GetEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetEmailTemplateRequest::class
        );
    }

    public static function getEmailTemplateResponse(): Schema
    {
        if (isset(self::$GetEmailTemplateResponse)) {
            return self::$GetEmailTemplateResponse;
        }

        return self::$GetEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetEmailTemplateResponse$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailTemplateResponse$TemplateContent', type: ShapeType::Structure, memberName: 'TemplateContent', memberIndex: 1, members: self::emailTemplateContent()->getMembers(), traits: [14 => true], targetClass: EmailTemplateContent::class),
                new Schema(id: 'com.amazonaws.sesv2#GetEmailTemplateResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: GetEmailTemplateResponse::class
        );
    }

    public static function getExportJobRequest(): Schema
    {
        if (isset(self::$GetExportJobRequest)) {
            return self::$GetExportJobRequest;
        }

        return self::$GetExportJobRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetExportJobRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobRequest$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetExportJobRequest::class
        );
    }

    public static function getExportJobResponse(): Schema
    {
        if (isset(self::$GetExportJobResponse)) {
            return self::$GetExportJobResponse;
        }

        return self::$GetExportJobResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetExportJobResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$ExportSourceType', type: ShapeType::Enum, memberName: 'ExportSourceType', memberIndex: 1, targetClass: ExportSourceType::class),
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 2, targetClass: JobStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$ExportDestination', type: ShapeType::Structure, memberName: 'ExportDestination', memberIndex: 3, members: self::exportDestination()->getMembers(), targetClass: ExportDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$ExportDataSource', type: ShapeType::Structure, memberName: 'ExportDataSource', memberIndex: 4, members: [new Schema(id: 'com.amazonaws.sesv2#ExportDataSource$MetricsDataSource', type: ShapeType::Structure, memberName: 'MetricsDataSource', memberIndex: 0, targetClass: MetricsDataSource::class), new Schema(id: 'com.amazonaws.sesv2#ExportDataSource$MessageInsightsDataSource', type: ShapeType::Structure, memberName: 'MessageInsightsDataSource', memberIndex: 1, targetClass: MessageInsightsDataSource::class)], targetClass: ExportDataSource::class),
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$CompletedTimestamp', type: ShapeType::Timestamp, memberName: 'CompletedTimestamp', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$FailureInfo', type: ShapeType::Structure, memberName: 'FailureInfo', memberIndex: 7, members: self::failureInfo()->getMembers(), targetClass: FailureInfo::class),
                new Schema(id: 'com.amazonaws.sesv2#GetExportJobResponse$Statistics', type: ShapeType::Structure, memberName: 'Statistics', memberIndex: 8, members: self::exportStatistics()->getMembers(), targetClass: ExportStatistics::class)
            ],
            targetClass: GetExportJobResponse::class
        );
    }

    public static function getHealthRequest(): Schema
    {
        if (isset(self::$GetHealthRequest)) {
            return self::$GetHealthRequest;
        }

        return self::$GetHealthRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetHealthRequest',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: GetHealthRequest::class
        );
    }

    public static function getHealthResponse(): Schema
    {
        if (isset(self::$GetHealthResponse)) {
            return self::$GetHealthResponse;
        }

        return self::$GetHealthResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetHealthResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetHealthResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, traits: [14 => true], targetClass: HealthStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#GetHealthResponse$Vitals', type: ShapeType::List_, memberName: 'Vitals', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#HealthVitalList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#HealthVitalList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::healthVital()->getMembers(), targetClass: HealthVital::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetHealthResponse$Score', type: ShapeType::Integer, memberName: 'Score', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#GetHealthResponse$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 3)
            ],
            targetClass: GetHealthResponse::class
        );
    }

    public static function getImportJobRequest(): Schema
    {
        if (isset(self::$GetImportJobRequest)) {
            return self::$GetImportJobRequest;
        }

        return self::$GetImportJobRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetImportJobRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobRequest$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetImportJobRequest::class
        );
    }

    public static function getImportJobResponse(): Schema
    {
        if (isset(self::$GetImportJobResponse)) {
            return self::$GetImportJobResponse;
        }

        return self::$GetImportJobResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetImportJobResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$ImportDestination', type: ShapeType::Structure, memberName: 'ImportDestination', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#ImportDestination$SuppressionListDestination', type: ShapeType::Structure, memberName: 'SuppressionListDestination', memberIndex: 0, targetClass: SuppressionListDestination::class), new Schema(id: 'com.amazonaws.sesv2#ImportDestination$ContactListDestination', type: ShapeType::Structure, memberName: 'ContactListDestination', memberIndex: 1, targetClass: ContactListDestination::class)], targetClass: ImportDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$ImportDataSource', type: ShapeType::Structure, memberName: 'ImportDataSource', memberIndex: 2, members: self::importDataSource()->getMembers(), targetClass: ImportDataSource::class),
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$FailureInfo', type: ShapeType::Structure, memberName: 'FailureInfo', memberIndex: 3, members: self::failureInfo()->getMembers(), targetClass: FailureInfo::class),
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 4, targetClass: JobStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$CompletedTimestamp', type: ShapeType::Timestamp, memberName: 'CompletedTimestamp', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$ProcessedRecordsCount', type: ShapeType::Integer, memberName: 'ProcessedRecordsCount', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sesv2#GetImportJobResponse$FailedRecordsCount', type: ShapeType::Integer, memberName: 'FailedRecordsCount', memberIndex: 8)
            ],
            targetClass: GetImportJobResponse::class
        );
    }

    public static function getMessageInsightsRequest(): Schema
    {
        if (isset(self::$GetMessageInsightsRequest)) {
            return self::$GetMessageInsightsRequest;
        }

        return self::$GetMessageInsightsRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetMessageInsightsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetMessageInsightsRequest$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetMessageInsightsRequest::class
        );
    }

    public static function getMessageInsightsResponse(): Schema
    {
        if (isset(self::$GetMessageInsightsResponse)) {
            return self::$GetMessageInsightsResponse;
        }

        return self::$GetMessageInsightsResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetMessageInsightsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetMessageInsightsResponse$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetMessageInsightsResponse$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetMessageInsightsResponse$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 2, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetMessageInsightsResponse$EmailTags', type: ShapeType::List_, memberName: 'EmailTags', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageTagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageTagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageTag()->getMembers(), targetClass: MessageTag::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetMessageInsightsResponse$Insights', type: ShapeType::List_, memberName: 'Insights', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailInsightsList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EmailInsightsList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#EmailInsights$Destination', type: ShapeType::String_, memberName: 'Destination', memberIndex: 0, traits: [20 => true]), new Schema(id: 'com.amazonaws.sesv2#EmailInsights$Isp', type: ShapeType::String_, memberName: 'Isp', memberIndex: 1), new Schema(id: 'com.amazonaws.sesv2#EmailInsights$Events', type: ShapeType::List_, memberName: 'Events', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#InsightsEvents$member'] ??= new Schema(id: 'com.amazonaws.sesv2#InsightsEvents$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Timestamp', type: ShapeType::Timestamp, memberName: 'Timestamp', memberIndex: 0), new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, targetClass: EventType::class), new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Details', type: ShapeType::Structure, memberName: 'Details', memberIndex: 2, targetClass: EventDetails::class)], targetClass: InsightsEvent::class))], targetClass: EmailInsights::class))
            ],
            targetClass: GetMessageInsightsResponse::class
        );
    }

    public static function getMultiRegionEndpointRequest(): Schema
    {
        if (isset(self::$GetMultiRegionEndpointRequest)) {
            return self::$GetMultiRegionEndpointRequest;
        }

        return self::$GetMultiRegionEndpointRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetMultiRegionEndpointRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetMultiRegionEndpointRequest$EndpointName', type: ShapeType::String_, memberName: 'EndpointName', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetMultiRegionEndpointRequest::class
        );
    }

    public static function getMultiRegionEndpointResponse(): Schema
    {
        if (isset(self::$GetMultiRegionEndpointResponse)) {
            return self::$GetMultiRegionEndpointResponse;
        }

        return self::$GetMultiRegionEndpointResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetMultiRegionEndpointResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetMultiRegionEndpointResponse$EndpointName', type: ShapeType::String_, memberName: 'EndpointName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#GetMultiRegionEndpointResponse$EndpointId', type: ShapeType::String_, memberName: 'EndpointId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#GetMultiRegionEndpointResponse$Routes', type: ShapeType::List_, memberName: 'Routes', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#Routes$member'] ??= new Schema(id: 'com.amazonaws.sesv2#Routes$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::route()->getMembers(), targetClass: Route::class)),
                new Schema(id: 'com.amazonaws.sesv2#GetMultiRegionEndpointResponse$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 3, targetClass: Status::class),
                new Schema(id: 'com.amazonaws.sesv2#GetMultiRegionEndpointResponse$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sesv2#GetMultiRegionEndpointResponse$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 5)
            ],
            targetClass: GetMultiRegionEndpointResponse::class
        );
    }

    public static function getRecommendationRequest(): Schema
    {
        if (isset(self::$GetRecommendationRequest)) {
            return self::$GetRecommendationRequest;
        }

        return self::$GetRecommendationRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetRecommendationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetRecommendationRequest$RecommendationId', type: ShapeType::String_, memberName: 'RecommendationId', memberIndex: 0, traits: [6 => true, 14 => true])
            ],
            targetClass: GetRecommendationRequest::class
        );
    }

    public static function getRecommendationResponse(): Schema
    {
        if (isset(self::$GetRecommendationResponse)) {
            return self::$GetRecommendationResponse;
        }

        return self::$GetRecommendationResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetRecommendationResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetRecommendationResponse$Recommendation', type: ShapeType::Structure, memberName: 'Recommendation', memberIndex: 0, members: self::recommendationDetails()->getMembers(), traits: [14 => true], targetClass: RecommendationDetails::class)
            ],
            targetClass: GetRecommendationResponse::class
        );
    }

    public static function getReputationEntityRequest(): Schema
    {
        if (isset(self::$GetReputationEntityRequest)) {
            return self::$GetReputationEntityRequest;
        }

        return self::$GetReputationEntityRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetReputationEntityRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetReputationEntityRequest$ReputationEntityReference', type: ShapeType::String_, memberName: 'ReputationEntityReference', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetReputationEntityRequest$ReputationEntityType', type: ShapeType::Enum, memberName: 'ReputationEntityType', memberIndex: 1, traits: [6 => true, 14 => true], targetClass: ReputationEntityType::class)
            ],
            targetClass: GetReputationEntityRequest::class
        );
    }

    public static function getReputationEntityResponse(): Schema
    {
        if (isset(self::$GetReputationEntityResponse)) {
            return self::$GetReputationEntityResponse;
        }

        return self::$GetReputationEntityResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetReputationEntityResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetReputationEntityResponse$ReputationEntity', type: ShapeType::Structure, memberName: 'ReputationEntity', memberIndex: 0, members: self::reputationEntity()->getMembers(), targetClass: ReputationEntity::class)
            ],
            targetClass: GetReputationEntityResponse::class
        );
    }

    public static function getSuppressedDestinationRequest(): Schema
    {
        if (isset(self::$GetSuppressedDestinationRequest)) {
            return self::$GetSuppressedDestinationRequest;
        }

        return self::$GetSuppressedDestinationRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetSuppressedDestinationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetSuppressedDestinationRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#GetSuppressedDestinationRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 1, traits: [9 => 'TenantName'])
            ],
            targetClass: GetSuppressedDestinationRequest::class
        );
    }

    public static function getSuppressedDestinationResponse(): Schema
    {
        if (isset(self::$GetSuppressedDestinationResponse)) {
            return self::$GetSuppressedDestinationResponse;
        }

        return self::$GetSuppressedDestinationResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetSuppressedDestinationResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetSuppressedDestinationResponse$SuppressedDestination', type: ShapeType::Structure, memberName: 'SuppressedDestination', memberIndex: 0, members: self::suppressedDestination()->getMembers(), traits: [14 => true], targetClass: SuppressedDestination::class)
            ],
            targetClass: GetSuppressedDestinationResponse::class
        );
    }

    public static function getTenantRequest(): Schema
    {
        if (isset(self::$GetTenantRequest)) {
            return self::$GetTenantRequest;
        }

        return self::$GetTenantRequest = new Schema(
            id: 'com.amazonaws.sesv2#GetTenantRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetTenantRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetTenantRequest::class
        );
    }

    public static function getTenantResponse(): Schema
    {
        if (isset(self::$GetTenantResponse)) {
            return self::$GetTenantResponse;
        }

        return self::$GetTenantResponse = new Schema(
            id: 'com.amazonaws.sesv2#GetTenantResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GetTenantResponse$Tenant', type: ShapeType::Structure, memberName: 'Tenant', memberIndex: 0, members: self::tenant()->getMembers(), targetClass: Tenant::class)
            ],
            targetClass: GetTenantResponse::class
        );
    }

    public static function guardianAttributes(): Schema
    {
        if (isset(self::$GuardianAttributes)) {
            return self::$GuardianAttributes;
        }

        return self::$GuardianAttributes = new Schema(
            id: 'com.amazonaws.sesv2#GuardianAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GuardianAttributes$OptimizedSharedDelivery', type: ShapeType::Enum, memberName: 'OptimizedSharedDelivery', memberIndex: 0, targetClass: FeatureStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#GuardianAttributes$ActionMode', type: ShapeType::Enum, memberName: 'ActionMode', memberIndex: 1, targetClass: RecommendationActionMode::class)
            ],
            targetClass: GuardianAttributes::class
        );
    }

    public static function guardianOptions(): Schema
    {
        if (isset(self::$GuardianOptions)) {
            return self::$GuardianOptions;
        }

        return self::$GuardianOptions = new Schema(
            id: 'com.amazonaws.sesv2#GuardianOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#GuardianOptions$OptimizedSharedDelivery', type: ShapeType::Enum, memberName: 'OptimizedSharedDelivery', memberIndex: 0, targetClass: FeatureStatus::class)
            ],
            targetClass: GuardianOptions::class
        );
    }

    public static function healthIssue(): Schema
    {
        if (isset(self::$HealthIssue)) {
            return self::$HealthIssue;
        }

        return self::$HealthIssue = new Schema(
            id: 'com.amazonaws.sesv2#HealthIssue',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#HealthIssue$Title', type: ShapeType::String_, memberName: 'Title', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#HealthIssue$Points', type: ShapeType::Integer, memberName: 'Points', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#HealthIssue$RecommendationIds', type: ShapeType::List_, memberName: 'RecommendationIds', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#RecommendationIdList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#RecommendationIdList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: HealthIssue::class
        );
    }

    public static function healthVital(): Schema
    {
        if (isset(self::$HealthVital)) {
            return self::$HealthVital;
        }

        return self::$HealthVital = new Schema(
            id: 'com.amazonaws.sesv2#HealthVital',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#HealthVital$VitalName', type: ShapeType::Enum, memberName: 'VitalName', memberIndex: 0, traits: [14 => true], targetClass: HealthVitalName::class),
                new Schema(id: 'com.amazonaws.sesv2#HealthVital$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: HealthStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#HealthVital$Issues', type: ShapeType::List_, memberName: 'Issues', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#HealthIssueList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#HealthIssueList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::healthIssue()->getMembers(), targetClass: HealthIssue::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#HealthVital$Reason', type: ShapeType::Enum, memberName: 'Reason', memberIndex: 3, targetClass: HealthStatusReason::class),
                new Schema(id: 'com.amazonaws.sesv2#HealthVital$Score', type: ShapeType::Integer, memberName: 'Score', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sesv2#HealthVital$MaxScore', type: ShapeType::Integer, memberName: 'MaxScore', memberIndex: 5)
            ],
            targetClass: HealthVital::class
        );
    }

    public static function identityCertificate(): Schema
    {
        if (isset(self::$IdentityCertificate)) {
            return self::$IdentityCertificate;
        }

        return self::$IdentityCertificate = new Schema(
            id: 'com.amazonaws.sesv2#IdentityCertificate',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#IdentityCertificate$FromAddress', type: ShapeType::String_, memberName: 'FromAddress', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#IdentityCertificate$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, targetClass: IdentityCertificateStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#IdentityCertificate$CertificateArn', type: ShapeType::String_, memberName: 'CertificateArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#IdentityCertificate$CertificateExpiryTime', type: ShapeType::Timestamp, memberName: 'CertificateExpiryTime', memberIndex: 3)
            ],
            targetClass: IdentityCertificate::class
        );
    }

    public static function identityInfo(): Schema
    {
        if (isset(self::$IdentityInfo)) {
            return self::$IdentityInfo;
        }

        return self::$IdentityInfo = new Schema(
            id: 'com.amazonaws.sesv2#IdentityInfo',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#IdentityInfo$SendingEnabled', type: ShapeType::Boolean, memberName: 'SendingEnabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#IdentityInfo$IdentityType', type: ShapeType::Enum, memberName: 'IdentityType', memberIndex: 1, targetClass: IdentityType::class),
                new Schema(id: 'com.amazonaws.sesv2#IdentityInfo$IdentityName', type: ShapeType::String_, memberName: 'IdentityName', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#IdentityInfo$VerificationStatus', type: ShapeType::Enum, memberName: 'VerificationStatus', memberIndex: 3, targetClass: VerificationStatus::class)
            ],
            targetClass: IdentityInfo::class
        );
    }

    public static function importDataSource(): Schema
    {
        if (isset(self::$ImportDataSource)) {
            return self::$ImportDataSource;
        }

        return self::$ImportDataSource = new Schema(
            id: 'com.amazonaws.sesv2#ImportDataSource',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ImportDataSource$S3Url', type: ShapeType::String_, memberName: 'S3Url', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ImportDataSource$DataFormat', type: ShapeType::Enum, memberName: 'DataFormat', memberIndex: 1, traits: [14 => true], targetClass: DataFormat::class)
            ],
            targetClass: ImportDataSource::class
        );
    }

    public static function importDestination(): Schema
    {
        if (isset(self::$ImportDestination)) {
            return self::$ImportDestination;
        }

        return self::$ImportDestination = new Schema(
            id: 'com.amazonaws.sesv2#ImportDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ImportDestination$SuppressionListDestination', type: ShapeType::Structure, memberName: 'SuppressionListDestination', memberIndex: 0, members: self::suppressionListDestination()->getMembers(), targetClass: SuppressionListDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#ImportDestination$ContactListDestination', type: ShapeType::Structure, memberName: 'ContactListDestination', memberIndex: 1, members: self::contactListDestination()->getMembers(), targetClass: ContactListDestination::class)
            ],
            targetClass: ImportDestination::class
        );
    }

    public static function importJobSummary(): Schema
    {
        if (isset(self::$ImportJobSummary)) {
            return self::$ImportJobSummary;
        }

        return self::$ImportJobSummary = new Schema(
            id: 'com.amazonaws.sesv2#ImportJobSummary',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ImportJobSummary$JobId', type: ShapeType::String_, memberName: 'JobId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#ImportJobSummary$ImportDestination', type: ShapeType::Structure, memberName: 'ImportDestination', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#ImportDestination$SuppressionListDestination', type: ShapeType::Structure, memberName: 'SuppressionListDestination', memberIndex: 0, targetClass: SuppressionListDestination::class), new Schema(id: 'com.amazonaws.sesv2#ImportDestination$ContactListDestination', type: ShapeType::Structure, memberName: 'ContactListDestination', memberIndex: 1, targetClass: ContactListDestination::class)], targetClass: ImportDestination::class),
                new Schema(id: 'com.amazonaws.sesv2#ImportJobSummary$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 2, targetClass: JobStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#ImportJobSummary$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#ImportJobSummary$ProcessedRecordsCount', type: ShapeType::Integer, memberName: 'ProcessedRecordsCount', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sesv2#ImportJobSummary$FailedRecordsCount', type: ShapeType::Integer, memberName: 'FailedRecordsCount', memberIndex: 5)
            ],
            targetClass: ImportJobSummary::class
        );
    }

    public static function inboxPlacementTrackingOption(): Schema
    {
        if (isset(self::$InboxPlacementTrackingOption)) {
            return self::$InboxPlacementTrackingOption;
        }

        return self::$InboxPlacementTrackingOption = new Schema(
            id: 'com.amazonaws.sesv2#InboxPlacementTrackingOption',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#InboxPlacementTrackingOption$Global', type: ShapeType::Boolean, memberName: 'Global', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#InboxPlacementTrackingOption$TrackedIsps', type: ShapeType::List_, memberName: 'TrackedIsps', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#IspNameList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#IspNameList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: InboxPlacementTrackingOption::class
        );
    }

    public static function insightsEvent(): Schema
    {
        if (isset(self::$InsightsEvent)) {
            return self::$InsightsEvent;
        }

        return self::$InsightsEvent = new Schema(
            id: 'com.amazonaws.sesv2#InsightsEvent',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Timestamp', type: ShapeType::Timestamp, memberName: 'Timestamp', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, targetClass: EventType::class),
                new Schema(id: 'com.amazonaws.sesv2#InsightsEvent$Details', type: ShapeType::Structure, memberName: 'Details', memberIndex: 2, members: [new Schema(id: 'com.amazonaws.sesv2#EventDetails$Bounce', type: ShapeType::Structure, memberName: 'Bounce', memberIndex: 0, targetClass: Bounce::class), new Schema(id: 'com.amazonaws.sesv2#EventDetails$Complaint', type: ShapeType::Structure, memberName: 'Complaint', memberIndex: 1, targetClass: Complaint::class)], targetClass: EventDetails::class)
            ],
            targetClass: InsightsEvent::class
        );
    }

    public static function internalServiceErrorException(): Schema
    {
        if (isset(self::$InternalServiceErrorException)) {
            return self::$InternalServiceErrorException;
        }

        return self::$InternalServiceErrorException = new Schema(
            id: 'com.amazonaws.sesv2#InternalServiceErrorException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#InternalServiceErrorException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'server'],
            targetClass: InternalServiceErrorException::class
        );
    }

    public static function invalidNextTokenException(): Schema
    {
        if (isset(self::$InvalidNextTokenException)) {
            return self::$InvalidNextTokenException;
        }

        return self::$InvalidNextTokenException = new Schema(
            id: 'com.amazonaws.sesv2#InvalidNextTokenException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#InvalidNextTokenException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidNextTokenException::class
        );
    }

    public static function ispPlacement(): Schema
    {
        if (isset(self::$IspPlacement)) {
            return self::$IspPlacement;
        }

        return self::$IspPlacement = new Schema(
            id: 'com.amazonaws.sesv2#IspPlacement',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#IspPlacement$IspName', type: ShapeType::String_, memberName: 'IspName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#IspPlacement$PlacementStatistics', type: ShapeType::Structure, memberName: 'PlacementStatistics', memberIndex: 1, members: self::placementStatistics()->getMembers(), targetClass: PlacementStatistics::class)
            ],
            targetClass: IspPlacement::class
        );
    }

    public static function kinesisFirehoseDestination(): Schema
    {
        if (isset(self::$KinesisFirehoseDestination)) {
            return self::$KinesisFirehoseDestination;
        }

        return self::$KinesisFirehoseDestination = new Schema(
            id: 'com.amazonaws.sesv2#KinesisFirehoseDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#KinesisFirehoseDestination$IamRoleArn', type: ShapeType::String_, memberName: 'IamRoleArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#KinesisFirehoseDestination$DeliveryStreamArn', type: ShapeType::String_, memberName: 'DeliveryStreamArn', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: KinesisFirehoseDestination::class
        );
    }

    public static function limitExceededException(): Schema
    {
        if (isset(self::$LimitExceededException)) {
            return self::$LimitExceededException;
        }

        return self::$LimitExceededException = new Schema(
            id: 'com.amazonaws.sesv2#LimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#LimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: LimitExceededException::class
        );
    }

    public static function listConfigurationSetsRequest(): Schema
    {
        if (isset(self::$ListConfigurationSetsRequest)) {
            return self::$ListConfigurationSetsRequest;
        }

        return self::$ListConfigurationSetsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListConfigurationSetsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListConfigurationSetsRequest$Filter', type: ShapeType::Map, memberName: 'Filter', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ConfigurationSetFilter$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ConfigurationSetFilter$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ConfigurationSetFilter$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ConfigurationSetFilter$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sesv2#ListConfigurationSetsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListConfigurationSetsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2)
            ],
            targetClass: ListConfigurationSetsRequest::class
        );
    }

    public static function listConfigurationSetsResponse(): Schema
    {
        if (isset(self::$ListConfigurationSetsResponse)) {
            return self::$ListConfigurationSetsResponse;
        }

        return self::$ListConfigurationSetsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListConfigurationSetsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListConfigurationSetsResponse$ConfigurationSets', type: ShapeType::List_, memberName: 'ConfigurationSets', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ConfigurationSetNameList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ConfigurationSetNameList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#ListConfigurationSetsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListConfigurationSetsResponse::class
        );
    }

    public static function listContactListsRequest(): Schema
    {
        if (isset(self::$ListContactListsRequest)) {
            return self::$ListContactListsRequest;
        }

        return self::$ListContactListsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListContactListsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListContactListsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 0, traits: [9 => 'PageSize']),
                new Schema(id: 'com.amazonaws.sesv2#ListContactListsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1, traits: [9 => 'NextToken'])
            ],
            targetClass: ListContactListsRequest::class
        );
    }

    public static function listContactListsResponse(): Schema
    {
        if (isset(self::$ListContactListsResponse)) {
            return self::$ListContactListsResponse;
        }

        return self::$ListContactListsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListContactListsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListContactListsResponse$ContactLists', type: ShapeType::List_, memberName: 'ContactLists', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ListOfContactLists$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ListOfContactLists$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::contactList()->getMembers(), targetClass: ContactList::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListContactListsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListContactListsResponse::class
        );
    }

    public static function listContactsFilter(): Schema
    {
        if (isset(self::$ListContactsFilter)) {
            return self::$ListContactsFilter;
        }

        return self::$ListContactsFilter = new Schema(
            id: 'com.amazonaws.sesv2#ListContactsFilter',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListContactsFilter$FilteredStatus', type: ShapeType::Enum, memberName: 'FilteredStatus', memberIndex: 0, targetClass: SubscriptionStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#ListContactsFilter$TopicFilter', type: ShapeType::Structure, memberName: 'TopicFilter', memberIndex: 1, members: self::topicFilter()->getMembers(), targetClass: TopicFilter::class),
                new Schema(id: 'com.amazonaws.sesv2#ListContactsFilter$AttributeFilter', type: ShapeType::Structure, memberName: 'AttributeFilter', memberIndex: 2, members: [new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilter$LogicalOperator', type: ShapeType::Enum, memberName: 'LogicalOperator', memberIndex: 0, traits: [14 => true], targetClass: ContactAttributeLogicalOperator::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilter$FilterGroups', type: ShapeType::List_, memberName: 'FilterGroups', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributeFilterGroups$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilterGroups$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilterGroup$LogicalOperator', type: ShapeType::Enum, memberName: 'LogicalOperator', memberIndex: 0, traits: [14 => true], targetClass: ContactAttributeLogicalOperator::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeFilterGroup$Expressions', type: ShapeType::List_, memberName: 'Expressions', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributeExpressions$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpressions$member', type: ShapeType::Union, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$StringExpression', type: ShapeType::Structure, memberName: 'StringExpression', memberIndex: 0, targetClass: ContactAttributeStringExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$NumberExpression', type: ShapeType::Structure, memberName: 'NumberExpression', memberIndex: 1, targetClass: ContactAttributeNumberExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$BooleanExpression', type: ShapeType::Structure, memberName: 'BooleanExpression', memberIndex: 2, targetClass: ContactAttributeBooleanExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$DateExpression', type: ShapeType::Structure, memberName: 'DateExpression', memberIndex: 3, targetClass: ContactAttributeDateExpression::class), new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$ExistenceExpression', type: ShapeType::Structure, memberName: 'ExistenceExpression', memberIndex: 4, targetClass: ContactAttributeExistenceExpression::class)], targetClass: ContactAttributeExpression::class), traits: [14 => true])], targetClass: ContactAttributeFilterGroup::class), traits: [14 => true])], targetClass: ContactAttributeFilter::class)
            ],
            targetClass: ListContactsFilter::class
        );
    }

    public static function listContactsRequest(): Schema
    {
        if (isset(self::$ListContactsRequest)) {
            return self::$ListContactsRequest;
        }

        return self::$ListContactsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListContactsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListContactsRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListContactsRequest$Filter', type: ShapeType::Structure, memberName: 'Filter', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#ListContactsFilter$FilteredStatus', type: ShapeType::Enum, memberName: 'FilteredStatus', memberIndex: 0, targetClass: SubscriptionStatus::class), new Schema(id: 'com.amazonaws.sesv2#ListContactsFilter$TopicFilter', type: ShapeType::Structure, memberName: 'TopicFilter', memberIndex: 1, targetClass: TopicFilter::class), new Schema(id: 'com.amazonaws.sesv2#ListContactsFilter$AttributeFilter', type: ShapeType::Structure, memberName: 'AttributeFilter', memberIndex: 2, targetClass: ContactAttributeFilter::class)], targetClass: ListContactsFilter::class),
                new Schema(id: 'com.amazonaws.sesv2#ListContactsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#ListContactsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#ListContactsRequest$AttributesToGet', type: ShapeType::List_, memberName: 'AttributesToGet', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributesToGet$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributesToGet$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: ListContactsRequest::class
        );
    }

    public static function listContactsResponse(): Schema
    {
        if (isset(self::$ListContactsResponse)) {
            return self::$ListContactsResponse;
        }

        return self::$ListContactsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListContactsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListContactsResponse$Contacts', type: ShapeType::List_, memberName: 'Contacts', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ListOfContacts$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ListOfContacts$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::contact()->getMembers(), targetClass: Contact::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListContactsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListContactsResponse::class
        );
    }

    public static function listCustomVerificationEmailTemplatesRequest(): Schema
    {
        if (isset(self::$ListCustomVerificationEmailTemplatesRequest)) {
            return self::$ListCustomVerificationEmailTemplatesRequest;
        }

        return self::$ListCustomVerificationEmailTemplatesRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListCustomVerificationEmailTemplatesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListCustomVerificationEmailTemplatesRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0, traits: [9 => 'NextToken']),
                new Schema(id: 'com.amazonaws.sesv2#ListCustomVerificationEmailTemplatesRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 1, traits: [9 => 'PageSize'])
            ],
            targetClass: ListCustomVerificationEmailTemplatesRequest::class
        );
    }

    public static function listCustomVerificationEmailTemplatesResponse(): Schema
    {
        if (isset(self::$ListCustomVerificationEmailTemplatesResponse)) {
            return self::$ListCustomVerificationEmailTemplatesResponse;
        }

        return self::$ListCustomVerificationEmailTemplatesResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListCustomVerificationEmailTemplatesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListCustomVerificationEmailTemplatesResponse$CustomVerificationEmailTemplates', type: ShapeType::List_, memberName: 'CustomVerificationEmailTemplates', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#CustomVerificationEmailTemplatesList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#CustomVerificationEmailTemplatesList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::customVerificationEmailTemplateMetadata()->getMembers(), targetClass: CustomVerificationEmailTemplateMetadata::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListCustomVerificationEmailTemplatesResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListCustomVerificationEmailTemplatesResponse::class
        );
    }

    public static function listDedicatedIpPoolsRequest(): Schema
    {
        if (isset(self::$ListDedicatedIpPoolsRequest)) {
            return self::$ListDedicatedIpPoolsRequest;
        }

        return self::$ListDedicatedIpPoolsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListDedicatedIpPoolsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListDedicatedIpPoolsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0, traits: [9 => 'NextToken']),
                new Schema(id: 'com.amazonaws.sesv2#ListDedicatedIpPoolsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 1, traits: [9 => 'PageSize'])
            ],
            targetClass: ListDedicatedIpPoolsRequest::class
        );
    }

    public static function listDedicatedIpPoolsResponse(): Schema
    {
        if (isset(self::$ListDedicatedIpPoolsResponse)) {
            return self::$ListDedicatedIpPoolsResponse;
        }

        return self::$ListDedicatedIpPoolsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListDedicatedIpPoolsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListDedicatedIpPoolsResponse$DedicatedIpPools', type: ShapeType::List_, memberName: 'DedicatedIpPools', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ListOfDedicatedIpPools$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ListOfDedicatedIpPools$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#ListDedicatedIpPoolsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListDedicatedIpPoolsResponse::class
        );
    }

    public static function listDeliverabilityTestReportsRequest(): Schema
    {
        if (isset(self::$ListDeliverabilityTestReportsRequest)) {
            return self::$ListDeliverabilityTestReportsRequest;
        }

        return self::$ListDeliverabilityTestReportsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListDeliverabilityTestReportsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListDeliverabilityTestReportsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0, traits: [9 => 'NextToken']),
                new Schema(id: 'com.amazonaws.sesv2#ListDeliverabilityTestReportsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 1, traits: [9 => 'PageSize'])
            ],
            targetClass: ListDeliverabilityTestReportsRequest::class
        );
    }

    public static function listDeliverabilityTestReportsResponse(): Schema
    {
        if (isset(self::$ListDeliverabilityTestReportsResponse)) {
            return self::$ListDeliverabilityTestReportsResponse;
        }

        return self::$ListDeliverabilityTestReportsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListDeliverabilityTestReportsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListDeliverabilityTestReportsResponse$DeliverabilityTestReports', type: ShapeType::List_, memberName: 'DeliverabilityTestReports', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DeliverabilityTestReports$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DeliverabilityTestReports$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::deliverabilityTestReport()->getMembers(), targetClass: DeliverabilityTestReport::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListDeliverabilityTestReportsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListDeliverabilityTestReportsResponse::class
        );
    }

    public static function listDomainDeliverabilityCampaignsRequest(): Schema
    {
        if (isset(self::$ListDomainDeliverabilityCampaignsRequest)) {
            return self::$ListDomainDeliverabilityCampaignsRequest;
        }

        return self::$ListDomainDeliverabilityCampaignsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsRequest$StartDate', type: ShapeType::Timestamp, memberName: 'StartDate', memberIndex: 0, traits: [9 => 'StartDate', 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsRequest$EndDate', type: ShapeType::Timestamp, memberName: 'EndDate', memberIndex: 1, traits: [9 => 'EndDate', 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsRequest$SubscribedDomain', type: ShapeType::String_, memberName: 'SubscribedDomain', memberIndex: 2, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 3, traits: [9 => 'NextToken']),
                new Schema(id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 4, traits: [9 => 'PageSize'])
            ],
            targetClass: ListDomainDeliverabilityCampaignsRequest::class
        );
    }

    public static function listDomainDeliverabilityCampaignsResponse(): Schema
    {
        if (isset(self::$ListDomainDeliverabilityCampaignsResponse)) {
            return self::$ListDomainDeliverabilityCampaignsResponse;
        }

        return self::$ListDomainDeliverabilityCampaignsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsResponse$DomainDeliverabilityCampaigns', type: ShapeType::List_, memberName: 'DomainDeliverabilityCampaigns', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DomainDeliverabilityCampaignList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityCampaignList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::domainDeliverabilityCampaign()->getMembers(), targetClass: DomainDeliverabilityCampaign::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListDomainDeliverabilityCampaignsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListDomainDeliverabilityCampaignsResponse::class
        );
    }

    public static function listEmailIdentitiesRequest(): Schema
    {
        if (isset(self::$ListEmailIdentitiesRequest)) {
            return self::$ListEmailIdentitiesRequest;
        }

        return self::$ListEmailIdentitiesRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListEmailIdentitiesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentitiesRequest$Filter', type: ShapeType::Map, memberName: 'Filter', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#IdentityFilter$key'] ??= new Schema(id: 'com.amazonaws.sesv2#IdentityFilter$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#IdentityFilter$value'] ??= new Schema(id: 'com.amazonaws.sesv2#IdentityFilter$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentitiesRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentitiesRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2)
            ],
            targetClass: ListEmailIdentitiesRequest::class
        );
    }

    public static function listEmailIdentitiesResponse(): Schema
    {
        if (isset(self::$ListEmailIdentitiesResponse)) {
            return self::$ListEmailIdentitiesResponse;
        }

        return self::$ListEmailIdentitiesResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListEmailIdentitiesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentitiesResponse$EmailIdentities', type: ShapeType::List_, memberName: 'EmailIdentities', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#IdentityInfoList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#IdentityInfoList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::identityInfo()->getMembers(), targetClass: IdentityInfo::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentitiesResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListEmailIdentitiesResponse::class
        );
    }

    public static function listEmailIdentityCertificatesRequest(): Schema
    {
        if (isset(self::$ListEmailIdentityCertificatesRequest)) {
            return self::$ListEmailIdentityCertificatesRequest;
        }

        return self::$ListEmailIdentityCertificatesRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListEmailIdentityCertificatesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentityCertificatesRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentityCertificatesRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentityCertificatesRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2)
            ],
            targetClass: ListEmailIdentityCertificatesRequest::class
        );
    }

    public static function listEmailIdentityCertificatesResponse(): Schema
    {
        if (isset(self::$ListEmailIdentityCertificatesResponse)) {
            return self::$ListEmailIdentityCertificatesResponse;
        }

        return self::$ListEmailIdentityCertificatesResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListEmailIdentityCertificatesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentityCertificatesResponse$Certificates', type: ShapeType::List_, memberName: 'Certificates', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#IdentityCertificateList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#IdentityCertificateList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::identityCertificate()->getMembers(), targetClass: IdentityCertificate::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListEmailIdentityCertificatesResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListEmailIdentityCertificatesResponse::class
        );
    }

    public static function listEmailTemplatesRequest(): Schema
    {
        if (isset(self::$ListEmailTemplatesRequest)) {
            return self::$ListEmailTemplatesRequest;
        }

        return self::$ListEmailTemplatesRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListEmailTemplatesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListEmailTemplatesRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0, traits: [9 => 'NextToken']),
                new Schema(id: 'com.amazonaws.sesv2#ListEmailTemplatesRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 1, traits: [9 => 'PageSize'])
            ],
            targetClass: ListEmailTemplatesRequest::class
        );
    }

    public static function listEmailTemplatesResponse(): Schema
    {
        if (isset(self::$ListEmailTemplatesResponse)) {
            return self::$ListEmailTemplatesResponse;
        }

        return self::$ListEmailTemplatesResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListEmailTemplatesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListEmailTemplatesResponse$TemplatesMetadata', type: ShapeType::List_, memberName: 'TemplatesMetadata', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailTemplateMetadataList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EmailTemplateMetadataList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::emailTemplateMetadata()->getMembers(), targetClass: EmailTemplateMetadata::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListEmailTemplatesResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListEmailTemplatesResponse::class
        );
    }

    public static function listExportJobsRequest(): Schema
    {
        if (isset(self::$ListExportJobsRequest)) {
            return self::$ListExportJobsRequest;
        }

        return self::$ListExportJobsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListExportJobsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListExportJobsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#ListExportJobsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListExportJobsRequest$ExportSourceType', type: ShapeType::Enum, memberName: 'ExportSourceType', memberIndex: 2, targetClass: ExportSourceType::class),
                new Schema(id: 'com.amazonaws.sesv2#ListExportJobsRequest$JobStatus', type: ShapeType::Enum, memberName: 'JobStatus', memberIndex: 3, targetClass: JobStatus::class)
            ],
            targetClass: ListExportJobsRequest::class
        );
    }

    public static function listExportJobsResponse(): Schema
    {
        if (isset(self::$ListExportJobsResponse)) {
            return self::$ListExportJobsResponse;
        }

        return self::$ListExportJobsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListExportJobsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListExportJobsResponse$ExportJobs', type: ShapeType::List_, memberName: 'ExportJobs', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ExportJobSummaryList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ExportJobSummaryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::exportJobSummary()->getMembers(), targetClass: ExportJobSummary::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListExportJobsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListExportJobsResponse::class
        );
    }

    public static function listImportJobsRequest(): Schema
    {
        if (isset(self::$ListImportJobsRequest)) {
            return self::$ListImportJobsRequest;
        }

        return self::$ListImportJobsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListImportJobsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListImportJobsRequest$ImportDestinationType', type: ShapeType::Enum, memberName: 'ImportDestinationType', memberIndex: 0, targetClass: ImportDestinationType::class),
                new Schema(id: 'com.amazonaws.sesv2#ListImportJobsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListImportJobsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2)
            ],
            targetClass: ListImportJobsRequest::class
        );
    }

    public static function listImportJobsResponse(): Schema
    {
        if (isset(self::$ListImportJobsResponse)) {
            return self::$ListImportJobsResponse;
        }

        return self::$ListImportJobsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListImportJobsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListImportJobsResponse$ImportJobs', type: ShapeType::List_, memberName: 'ImportJobs', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ImportJobSummaryList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ImportJobSummaryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::importJobSummary()->getMembers(), targetClass: ImportJobSummary::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListImportJobsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListImportJobsResponse::class
        );
    }

    public static function listManagementOptions(): Schema
    {
        if (isset(self::$ListManagementOptions)) {
            return self::$ListManagementOptions;
        }

        return self::$ListManagementOptions = new Schema(
            id: 'com.amazonaws.sesv2#ListManagementOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListManagementOptions$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListManagementOptions$TopicName', type: ShapeType::String_, memberName: 'TopicName', memberIndex: 1)
            ],
            targetClass: ListManagementOptions::class
        );
    }

    public static function listMultiRegionEndpointsRequest(): Schema
    {
        if (isset(self::$ListMultiRegionEndpointsRequest)) {
            return self::$ListMultiRegionEndpointsRequest;
        }

        return self::$ListMultiRegionEndpointsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListMultiRegionEndpointsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListMultiRegionEndpointsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0, traits: [9 => 'NextToken']),
                new Schema(id: 'com.amazonaws.sesv2#ListMultiRegionEndpointsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 1, traits: [9 => 'PageSize'])
            ],
            targetClass: ListMultiRegionEndpointsRequest::class
        );
    }

    public static function listMultiRegionEndpointsResponse(): Schema
    {
        if (isset(self::$ListMultiRegionEndpointsResponse)) {
            return self::$ListMultiRegionEndpointsResponse;
        }

        return self::$ListMultiRegionEndpointsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListMultiRegionEndpointsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListMultiRegionEndpointsResponse$MultiRegionEndpoints', type: ShapeType::List_, memberName: 'MultiRegionEndpoints', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MultiRegionEndpoints$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MultiRegionEndpoints$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::multiRegionEndpoint()->getMembers(), targetClass: MultiRegionEndpoint::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListMultiRegionEndpointsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListMultiRegionEndpointsResponse::class
        );
    }

    public static function listRecommendationEventsRequest(): Schema
    {
        if (isset(self::$ListRecommendationEventsRequest)) {
            return self::$ListRecommendationEventsRequest;
        }

        return self::$ListRecommendationEventsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListRecommendationEventsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationEventsRequest$RecommendationId', type: ShapeType::String_, memberName: 'RecommendationId', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationEventsRequest$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, targetClass: RecommendationEventType::class),
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationEventsRequest$SortOrder', type: ShapeType::Enum, memberName: 'SortOrder', memberIndex: 2, targetClass: SortOrder::class),
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationEventsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationEventsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 4)
            ],
            targetClass: ListRecommendationEventsRequest::class
        );
    }

    public static function listRecommendationEventsResponse(): Schema
    {
        if (isset(self::$ListRecommendationEventsResponse)) {
            return self::$ListRecommendationEventsResponse;
        }

        return self::$ListRecommendationEventsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListRecommendationEventsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationEventsResponse$Events', type: ShapeType::List_, memberName: 'Events', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#RecommendationEventList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#RecommendationEventList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::recommendationEvent()->getMembers(), targetClass: RecommendationEvent::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationEventsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListRecommendationEventsResponse::class
        );
    }

    public static function listRecommendationsRequest(): Schema
    {
        if (isset(self::$ListRecommendationsRequest)) {
            return self::$ListRecommendationsRequest;
        }

        return self::$ListRecommendationsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListRecommendationsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationsRequest$Filter', type: ShapeType::Map, memberName: 'Filter', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ListRecommendationsFilter$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ListRecommendationsFilter$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ListRecommendationsFilter$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ListRecommendationsFilter$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2)
            ],
            targetClass: ListRecommendationsRequest::class
        );
    }

    public static function listRecommendationsResponse(): Schema
    {
        if (isset(self::$ListRecommendationsResponse)) {
            return self::$ListRecommendationsResponse;
        }

        return self::$ListRecommendationsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListRecommendationsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationsResponse$Recommendations', type: ShapeType::List_, memberName: 'Recommendations', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#RecommendationsList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#RecommendationsList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::recommendation()->getMembers(), targetClass: Recommendation::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListRecommendationsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListRecommendationsResponse::class
        );
    }

    public static function listReputationEntitiesRequest(): Schema
    {
        if (isset(self::$ListReputationEntitiesRequest)) {
            return self::$ListReputationEntitiesRequest;
        }

        return self::$ListReputationEntitiesRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListReputationEntitiesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListReputationEntitiesRequest$Filter', type: ShapeType::Map, memberName: 'Filter', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ReputationEntityFilter$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ReputationEntityFilter$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ReputationEntityFilter$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ReputationEntityFilter$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sesv2#ListReputationEntitiesRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListReputationEntitiesRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2)
            ],
            targetClass: ListReputationEntitiesRequest::class
        );
    }

    public static function listReputationEntitiesResponse(): Schema
    {
        if (isset(self::$ListReputationEntitiesResponse)) {
            return self::$ListReputationEntitiesResponse;
        }

        return self::$ListReputationEntitiesResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListReputationEntitiesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListReputationEntitiesResponse$ReputationEntities', type: ShapeType::List_, memberName: 'ReputationEntities', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ReputationEntitiesList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ReputationEntitiesList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::reputationEntity()->getMembers(), targetClass: ReputationEntity::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListReputationEntitiesResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListReputationEntitiesResponse::class
        );
    }

    public static function listResourceTenantsRequest(): Schema
    {
        if (isset(self::$ListResourceTenantsRequest)) {
            return self::$ListResourceTenantsRequest;
        }

        return self::$ListResourceTenantsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListResourceTenantsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListResourceTenantsRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListResourceTenantsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListResourceTenantsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 2)
            ],
            targetClass: ListResourceTenantsRequest::class
        );
    }

    public static function listResourceTenantsResponse(): Schema
    {
        if (isset(self::$ListResourceTenantsResponse)) {
            return self::$ListResourceTenantsResponse;
        }

        return self::$ListResourceTenantsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListResourceTenantsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListResourceTenantsResponse$ResourceTenants', type: ShapeType::List_, memberName: 'ResourceTenants', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ResourceTenantMetadataList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ResourceTenantMetadataList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::resourceTenantMetadata()->getMembers(), targetClass: ResourceTenantMetadata::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListResourceTenantsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListResourceTenantsResponse::class
        );
    }

    public static function listSuppressedDestinationsRequest(): Schema
    {
        if (isset(self::$ListSuppressedDestinationsRequest)) {
            return self::$ListSuppressedDestinationsRequest;
        }

        return self::$ListSuppressedDestinationsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListSuppressedDestinationsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListSuppressedDestinationsRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0, traits: [9 => 'TenantName']),
                new Schema(id: 'com.amazonaws.sesv2#ListSuppressedDestinationsRequest$Reasons', type: ShapeType::List_, memberName: 'Reasons', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class), traits: [9 => 'Reason']),
                new Schema(id: 'com.amazonaws.sesv2#ListSuppressedDestinationsRequest$StartDate', type: ShapeType::Timestamp, memberName: 'StartDate', memberIndex: 2, traits: [9 => 'StartDate']),
                new Schema(id: 'com.amazonaws.sesv2#ListSuppressedDestinationsRequest$EndDate', type: ShapeType::Timestamp, memberName: 'EndDate', memberIndex: 3, traits: [9 => 'EndDate']),
                new Schema(id: 'com.amazonaws.sesv2#ListSuppressedDestinationsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 4, traits: [9 => 'NextToken']),
                new Schema(id: 'com.amazonaws.sesv2#ListSuppressedDestinationsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 5, traits: [9 => 'PageSize'])
            ],
            targetClass: ListSuppressedDestinationsRequest::class
        );
    }

    public static function listSuppressedDestinationsResponse(): Schema
    {
        if (isset(self::$ListSuppressedDestinationsResponse)) {
            return self::$ListSuppressedDestinationsResponse;
        }

        return self::$ListSuppressedDestinationsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListSuppressedDestinationsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListSuppressedDestinationsResponse$SuppressedDestinationSummaries', type: ShapeType::List_, memberName: 'SuppressedDestinationSummaries', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressedDestinationSummaries$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressedDestinationSummaries$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::suppressedDestinationSummary()->getMembers(), targetClass: SuppressedDestinationSummary::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListSuppressedDestinationsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListSuppressedDestinationsResponse::class
        );
    }

    public static function listTagsForResourceRequest(): Schema
    {
        if (isset(self::$ListTagsForResourceRequest)) {
            return self::$ListTagsForResourceRequest;
        }

        return self::$ListTagsForResourceRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListTagsForResourceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListTagsForResourceRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [9 => 'ResourceArn', 14 => true])
            ],
            targetClass: ListTagsForResourceRequest::class
        );
    }

    public static function listTagsForResourceResponse(): Schema
    {
        if (isset(self::$ListTagsForResourceResponse)) {
            return self::$ListTagsForResourceResponse;
        }

        return self::$ListTagsForResourceResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListTagsForResourceResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListTagsForResourceResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: ListTagsForResourceResponse::class
        );
    }

    public static function listTenantResourcesRequest(): Schema
    {
        if (isset(self::$ListTenantResourcesRequest)) {
            return self::$ListTenantResourcesRequest;
        }

        return self::$ListTenantResourcesRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListTenantResourcesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListTenantResourcesRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#ListTenantResourcesRequest$Filter', type: ShapeType::Map, memberName: 'Filter', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ListTenantResourcesFilter$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ListTenantResourcesFilter$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ListTenantResourcesFilter$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ListTenantResourcesFilter$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sesv2#ListTenantResourcesRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#ListTenantResourcesRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 3)
            ],
            targetClass: ListTenantResourcesRequest::class
        );
    }

    public static function listTenantResourcesResponse(): Schema
    {
        if (isset(self::$ListTenantResourcesResponse)) {
            return self::$ListTenantResourcesResponse;
        }

        return self::$ListTenantResourcesResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListTenantResourcesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListTenantResourcesResponse$TenantResources', type: ShapeType::List_, memberName: 'TenantResources', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TenantResourceList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TenantResourceList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tenantResource()->getMembers(), targetClass: TenantResource::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListTenantResourcesResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListTenantResourcesResponse::class
        );
    }

    public static function listTenantsRequest(): Schema
    {
        if (isset(self::$ListTenantsRequest)) {
            return self::$ListTenantsRequest;
        }

        return self::$ListTenantsRequest = new Schema(
            id: 'com.amazonaws.sesv2#ListTenantsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListTenantsRequest$Filter', type: ShapeType::Map, memberName: 'Filter', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ListTenantsFilter$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ListTenantsFilter$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ListTenantsFilter$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ListTenantsFilter$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sesv2#ListTenantsRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ListTenantsRequest$PageSize', type: ShapeType::Integer, memberName: 'PageSize', memberIndex: 2)
            ],
            targetClass: ListTenantsRequest::class
        );
    }

    public static function listTenantsResponse(): Schema
    {
        if (isset(self::$ListTenantsResponse)) {
            return self::$ListTenantsResponse;
        }

        return self::$ListTenantsResponse = new Schema(
            id: 'com.amazonaws.sesv2#ListTenantsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ListTenantsResponse$Tenants', type: ShapeType::List_, memberName: 'Tenants', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TenantInfoList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TenantInfoList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tenantInfo()->getMembers(), targetClass: TenantInfo::class)),
                new Schema(id: 'com.amazonaws.sesv2#ListTenantsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListTenantsResponse::class
        );
    }

    public static function mailFromAttributes(): Schema
    {
        if (isset(self::$MailFromAttributes)) {
            return self::$MailFromAttributes;
        }

        return self::$MailFromAttributes = new Schema(
            id: 'com.amazonaws.sesv2#MailFromAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MailFromAttributes$MailFromDomain', type: ShapeType::String_, memberName: 'MailFromDomain', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#MailFromAttributes$MailFromDomainStatus', type: ShapeType::Enum, memberName: 'MailFromDomainStatus', memberIndex: 1, traits: [14 => true], targetClass: MailFromDomainStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#MailFromAttributes$BehaviorOnMxFailure', type: ShapeType::Enum, memberName: 'BehaviorOnMxFailure', memberIndex: 2, traits: [14 => true], targetClass: BehaviorOnMxFailure::class)
            ],
            targetClass: MailFromAttributes::class
        );
    }

    public static function mailFromDomainNotVerifiedException(): Schema
    {
        if (isset(self::$MailFromDomainNotVerifiedException)) {
            return self::$MailFromDomainNotVerifiedException;
        }

        return self::$MailFromDomainNotVerifiedException = new Schema(
            id: 'com.amazonaws.sesv2#MailFromDomainNotVerifiedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MailFromDomainNotVerifiedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: MailFromDomainNotVerifiedException::class
        );
    }

    public static function mailboxValidation(): Schema
    {
        if (isset(self::$MailboxValidation)) {
            return self::$MailboxValidation;
        }

        return self::$MailboxValidation = new Schema(
            id: 'com.amazonaws.sesv2#MailboxValidation',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MailboxValidation$IsValid', type: ShapeType::Structure, memberName: 'IsValid', memberIndex: 0, members: self::emailAddressInsightsVerdict()->getMembers(), targetClass: EmailAddressInsightsVerdict::class),
                new Schema(id: 'com.amazonaws.sesv2#MailboxValidation$Evaluations', type: ShapeType::Structure, memberName: 'Evaluations', memberIndex: 1, members: self::emailAddressInsightsMailboxEvaluations()->getMembers(), targetClass: EmailAddressInsightsMailboxEvaluations::class)
            ],
            targetClass: MailboxValidation::class
        );
    }

    public static function message(): Schema
    {
        if (isset(self::$Message)) {
            return self::$Message;
        }

        return self::$Message = new Schema(
            id: 'com.amazonaws.sesv2#Message',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Message$Subject', type: ShapeType::Structure, memberName: 'Subject', memberIndex: 0, members: self::content()->getMembers(), traits: [14 => true], targetClass: Content::class),
                new Schema(id: 'com.amazonaws.sesv2#Message$Body', type: ShapeType::Structure, memberName: 'Body', memberIndex: 1, members: self::body()->getMembers(), traits: [14 => true], targetClass: Body::class),
                new Schema(id: 'com.amazonaws.sesv2#Message$Headers', type: ShapeType::List_, memberName: 'Headers', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageHeaderList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageHeaderList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageHeader()->getMembers(), targetClass: MessageHeader::class)),
                new Schema(id: 'com.amazonaws.sesv2#Message$Attachments', type: ShapeType::List_, memberName: 'Attachments', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#AttachmentList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#AttachmentList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachment()->getMembers(), targetClass: Attachment::class))
            ],
            targetClass: Message::class
        );
    }

    public static function messageHeader(): Schema
    {
        if (isset(self::$MessageHeader)) {
            return self::$MessageHeader;
        }

        return self::$MessageHeader = new Schema(
            id: 'com.amazonaws.sesv2#MessageHeader',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MessageHeader$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#MessageHeader$Value', type: ShapeType::String_, memberName: 'Value', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: MessageHeader::class
        );
    }

    public static function messageInsightsDataSource(): Schema
    {
        if (isset(self::$MessageInsightsDataSource)) {
            return self::$MessageInsightsDataSource;
        }

        return self::$MessageInsightsDataSource = new Schema(
            id: 'com.amazonaws.sesv2#MessageInsightsDataSource',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsDataSource$StartDate', type: ShapeType::Timestamp, memberName: 'StartDate', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsDataSource$EndDate', type: ShapeType::Timestamp, memberName: 'EndDate', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsDataSource$Include', type: ShapeType::Structure, memberName: 'Include', memberIndex: 2, members: self::messageInsightsFilters()->getMembers(), targetClass: MessageInsightsFilters::class),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsDataSource$Exclude', type: ShapeType::Structure, memberName: 'Exclude', memberIndex: 3, members: self::messageInsightsFilters()->getMembers(), targetClass: MessageInsightsFilters::class),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsDataSource$MaxResults', type: ShapeType::Integer, memberName: 'MaxResults', memberIndex: 4)
            ],
            targetClass: MessageInsightsDataSource::class
        );
    }

    public static function messageInsightsFilters(): Schema
    {
        if (isset(self::$MessageInsightsFilters)) {
            return self::$MessageInsightsFilters;
        }

        return self::$MessageInsightsFilters = new Schema(
            id: 'com.amazonaws.sesv2#MessageInsightsFilters',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsFilters$FromEmailAddress', type: ShapeType::List_, memberName: 'FromEmailAddress', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailAddressFilterList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EmailAddressFilterList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [20 => true])),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsFilters$Destination', type: ShapeType::List_, memberName: 'Destination', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailAddressFilterList$member']),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsFilters$Subject', type: ShapeType::List_, memberName: 'Subject', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailSubjectFilterList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EmailSubjectFilterList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [20 => true])),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsFilters$Isp', type: ShapeType::List_, memberName: 'Isp', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#IspFilterList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#IspFilterList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsFilters$TenantName', type: ShapeType::List_, memberName: 'TenantName', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TenantNameFilterList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TenantNameFilterList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsFilters$LastDeliveryEvent', type: ShapeType::List_, memberName: 'LastDeliveryEvent', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#LastDeliveryEventList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#LastDeliveryEventList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: DeliveryEventType::class)),
                new Schema(id: 'com.amazonaws.sesv2#MessageInsightsFilters$LastEngagementEvent', type: ShapeType::List_, memberName: 'LastEngagementEvent', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#LastEngagementEventList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#LastEngagementEventList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: EngagementEventType::class))
            ],
            targetClass: MessageInsightsFilters::class
        );
    }

    public static function messageRejectedException(): Schema
    {
        if (isset(self::$MessageRejectedException)) {
            return self::$MessageRejectedException;
        }

        return self::$MessageRejectedException = new Schema(
            id: 'com.amazonaws.sesv2#MessageRejected',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MessageRejected$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: MessageRejectedException::class
        );
    }

    public static function messageSecurityOptions(): Schema
    {
        if (isset(self::$MessageSecurityOptions)) {
            return self::$MessageSecurityOptions;
        }

        return self::$MessageSecurityOptions = new Schema(
            id: 'com.amazonaws.sesv2#MessageSecurityOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MessageSecurityOptions$SigningScheme', type: ShapeType::Union, memberName: 'SigningScheme', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#SigningScheme$DefaultScheme', type: ShapeType::Structure, memberName: 'DefaultScheme', memberIndex: 0, targetClass: DefaultSigningScheme::class), new Schema(id: 'com.amazonaws.sesv2#SigningScheme$SmimeScheme', type: ShapeType::Structure, memberName: 'SmimeScheme', memberIndex: 1, targetClass: SmimeSigningScheme::class)], targetClass: SigningScheme::class)
            ],
            targetClass: MessageSecurityOptions::class
        );
    }

    public static function messageTag(): Schema
    {
        if (isset(self::$MessageTag)) {
            return self::$MessageTag;
        }

        return self::$MessageTag = new Schema(
            id: 'com.amazonaws.sesv2#MessageTag',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MessageTag$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#MessageTag$Value', type: ShapeType::String_, memberName: 'Value', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: MessageTag::class
        );
    }

    public static function messageThreading(): Schema
    {
        if (isset(self::$MessageThreading)) {
            return self::$MessageThreading;
        }

        return self::$MessageThreading = new Schema(
            id: 'com.amazonaws.sesv2#MessageThreading',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MessageThreading$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, targetClass: FeatureStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#MessageThreading$ReplyToLocalPartPrefix', type: ShapeType::String_, memberName: 'ReplyToLocalPartPrefix', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#MessageThreading$ReplyToDisplayName', type: ShapeType::String_, memberName: 'ReplyToDisplayName', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#MessageThreading$ReplyRuleSetArn', type: ShapeType::String_, memberName: 'ReplyRuleSetArn', memberIndex: 3)
            ],
            targetClass: MessageThreading::class
        );
    }

    public static function metricDataError(): Schema
    {
        if (isset(self::$MetricDataError)) {
            return self::$MetricDataError;
        }

        return self::$MetricDataError = new Schema(
            id: 'com.amazonaws.sesv2#MetricDataError',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MetricDataError$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#MetricDataError$Code', type: ShapeType::Enum, memberName: 'Code', memberIndex: 1, targetClass: QueryErrorCode::class),
                new Schema(id: 'com.amazonaws.sesv2#MetricDataError$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 2)
            ],
            targetClass: MetricDataError::class
        );
    }

    public static function metricDataResult(): Schema
    {
        if (isset(self::$MetricDataResult)) {
            return self::$MetricDataResult;
        }

        return self::$MetricDataResult = new Schema(
            id: 'com.amazonaws.sesv2#MetricDataResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MetricDataResult$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#MetricDataResult$Timestamps', type: ShapeType::List_, memberName: 'Timestamps', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TimestampList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TimestampList$member', type: ShapeType::Timestamp, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#MetricDataResult$Values', type: ShapeType::List_, memberName: 'Values', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MetricValueList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MetricValueList$member', type: ShapeType::Long, memberName: 'member', memberIndex: 0))
            ],
            targetClass: MetricDataResult::class
        );
    }

    public static function metricsDataSource(): Schema
    {
        if (isset(self::$MetricsDataSource)) {
            return self::$MetricsDataSource;
        }

        return self::$MetricsDataSource = new Schema(
            id: 'com.amazonaws.sesv2#MetricsDataSource',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MetricsDataSource$Dimensions', type: ShapeType::Map, memberName: 'Dimensions', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ExportDimensions$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ExportDimensions$key', type: ShapeType::Enum, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ExportDimensions$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ExportDimensions$value', type: ShapeType::List_, memberName: 'value', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ExportDimensionValue$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ExportDimensionValue$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#MetricsDataSource$Namespace', type: ShapeType::Enum, memberName: 'Namespace', memberIndex: 1, traits: [14 => true], targetClass: MetricNamespace::class),
                new Schema(id: 'com.amazonaws.sesv2#MetricsDataSource$Metrics', type: ShapeType::List_, memberName: 'Metrics', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#ExportMetrics$member'] ??= new Schema(id: 'com.amazonaws.sesv2#ExportMetrics$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::exportMetric()->getMembers(), targetClass: ExportMetric::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#MetricsDataSource$StartDate', type: ShapeType::Timestamp, memberName: 'StartDate', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#MetricsDataSource$EndDate', type: ShapeType::Timestamp, memberName: 'EndDate', memberIndex: 4, traits: [14 => true])
            ],
            targetClass: MetricsDataSource::class
        );
    }

    public static function multiRegionEndpoint(): Schema
    {
        if (isset(self::$MultiRegionEndpoint)) {
            return self::$MultiRegionEndpoint;
        }

        return self::$MultiRegionEndpoint = new Schema(
            id: 'com.amazonaws.sesv2#MultiRegionEndpoint',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#MultiRegionEndpoint$EndpointName', type: ShapeType::String_, memberName: 'EndpointName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#MultiRegionEndpoint$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, targetClass: Status::class),
                new Schema(id: 'com.amazonaws.sesv2#MultiRegionEndpoint$EndpointId', type: ShapeType::String_, memberName: 'EndpointId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#MultiRegionEndpoint$Regions', type: ShapeType::List_, memberName: 'Regions', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#Regions$member'] ??= new Schema(id: 'com.amazonaws.sesv2#Regions$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#MultiRegionEndpoint$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sesv2#MultiRegionEndpoint$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 5)
            ],
            targetClass: MultiRegionEndpoint::class
        );
    }

    public static function noContactListOptions(): Schema
    {
        if (isset(self::$NoContactListOptions)) {
            return self::$NoContactListOptions;
        }

        return self::$NoContactListOptions = new Schema(
            id: 'com.amazonaws.sesv2#NoContactListOptions',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: NoContactListOptions::class
        );
    }

    public static function notFoundException(): Schema
    {
        if (isset(self::$NotFoundException)) {
            return self::$NotFoundException;
        }

        return self::$NotFoundException = new Schema(
            id: 'com.amazonaws.sesv2#NotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#NotFoundException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: NotFoundException::class
        );
    }

    public static function overallVolume(): Schema
    {
        if (isset(self::$OverallVolume)) {
            return self::$OverallVolume;
        }

        return self::$OverallVolume = new Schema(
            id: 'com.amazonaws.sesv2#OverallVolume',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#OverallVolume$VolumeStatistics', type: ShapeType::Structure, memberName: 'VolumeStatistics', memberIndex: 0, members: self::volumeStatistics()->getMembers(), targetClass: VolumeStatistics::class),
                new Schema(id: 'com.amazonaws.sesv2#OverallVolume$ReadRatePercent', type: ShapeType::Double, memberName: 'ReadRatePercent', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#OverallVolume$DomainIspPlacements', type: ShapeType::List_, memberName: 'DomainIspPlacements', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DomainIspPlacements$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DomainIspPlacements$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::domainIspPlacement()->getMembers(), targetClass: DomainIspPlacement::class))
            ],
            targetClass: OverallVolume::class
        );
    }

    public static function pinpointDestination(): Schema
    {
        if (isset(self::$PinpointDestination)) {
            return self::$PinpointDestination;
        }

        return self::$PinpointDestination = new Schema(
            id: 'com.amazonaws.sesv2#PinpointDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PinpointDestination$ApplicationArn', type: ShapeType::String_, memberName: 'ApplicationArn', memberIndex: 0)
            ],
            targetClass: PinpointDestination::class
        );
    }

    public static function placementStatistics(): Schema
    {
        if (isset(self::$PlacementStatistics)) {
            return self::$PlacementStatistics;
        }

        return self::$PlacementStatistics = new Schema(
            id: 'com.amazonaws.sesv2#PlacementStatistics',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PlacementStatistics$InboxPercentage', type: ShapeType::Double, memberName: 'InboxPercentage', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#PlacementStatistics$SpamPercentage', type: ShapeType::Double, memberName: 'SpamPercentage', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#PlacementStatistics$MissingPercentage', type: ShapeType::Double, memberName: 'MissingPercentage', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#PlacementStatistics$SpfPercentage', type: ShapeType::Double, memberName: 'SpfPercentage', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#PlacementStatistics$DkimPercentage', type: ShapeType::Double, memberName: 'DkimPercentage', memberIndex: 4)
            ],
            targetClass: PlacementStatistics::class
        );
    }

    public static function pricingAttributes(): Schema
    {
        if (isset(self::$PricingAttributes)) {
            return self::$PricingAttributes;
        }

        return self::$PricingAttributes = new Schema(
            id: 'com.amazonaws.sesv2#PricingAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PricingAttributes$CurrentPlan', type: ShapeType::Enum, memberName: 'CurrentPlan', memberIndex: 0, targetClass: PricingPlan::class),
                new Schema(id: 'com.amazonaws.sesv2#PricingAttributes$NextPlan', type: ShapeType::Enum, memberName: 'NextPlan', memberIndex: 1, targetClass: PricingPlan::class)
            ],
            targetClass: PricingAttributes::class
        );
    }

    public static function putAccountDedicatedIpWarmupAttributesRequest(): Schema
    {
        if (isset(self::$PutAccountDedicatedIpWarmupAttributesRequest)) {
            return self::$PutAccountDedicatedIpWarmupAttributesRequest;
        }

        return self::$PutAccountDedicatedIpWarmupAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountDedicatedIpWarmupAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutAccountDedicatedIpWarmupAttributesRequest$AutoWarmupEnabled', type: ShapeType::Boolean, memberName: 'AutoWarmupEnabled', memberIndex: 0)
            ],
            targetClass: PutAccountDedicatedIpWarmupAttributesRequest::class
        );
    }

    public static function putAccountDedicatedIpWarmupAttributesResponse(): Schema
    {
        if (isset(self::$PutAccountDedicatedIpWarmupAttributesResponse)) {
            return self::$PutAccountDedicatedIpWarmupAttributesResponse;
        }

        return self::$PutAccountDedicatedIpWarmupAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountDedicatedIpWarmupAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutAccountDedicatedIpWarmupAttributesResponse::class
        );
    }

    public static function putAccountDeliveryAttributesRequest(): Schema
    {
        if (isset(self::$PutAccountDeliveryAttributesRequest)) {
            return self::$PutAccountDeliveryAttributesRequest;
        }

        return self::$PutAccountDeliveryAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountDeliveryAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutAccountDeliveryAttributesRequest$SharedPoolDeliveryMode', type: ShapeType::Enum, memberName: 'SharedPoolDeliveryMode', memberIndex: 0, traits: [14 => true], targetClass: AccountSharedPoolDeliveryMode::class)
            ],
            targetClass: PutAccountDeliveryAttributesRequest::class
        );
    }

    public static function putAccountDeliveryAttributesResponse(): Schema
    {
        if (isset(self::$PutAccountDeliveryAttributesResponse)) {
            return self::$PutAccountDeliveryAttributesResponse;
        }

        return self::$PutAccountDeliveryAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountDeliveryAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutAccountDeliveryAttributesResponse::class
        );
    }

    public static function putAccountDetailsRequest(): Schema
    {
        if (isset(self::$PutAccountDetailsRequest)) {
            return self::$PutAccountDetailsRequest;
        }

        return self::$PutAccountDetailsRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountDetailsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutAccountDetailsRequest$MailType', type: ShapeType::Enum, memberName: 'MailType', memberIndex: 0, traits: [14 => true], targetClass: MailType::class),
                new Schema(id: 'com.amazonaws.sesv2#PutAccountDetailsRequest$WebsiteURL', type: ShapeType::String_, memberName: 'WebsiteURL', memberIndex: 1, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutAccountDetailsRequest$ContactLanguage', type: ShapeType::Enum, memberName: 'ContactLanguage', memberIndex: 2, targetClass: ContactLanguage::class),
                new Schema(id: 'com.amazonaws.sesv2#PutAccountDetailsRequest$UseCaseDescription', type: ShapeType::String_, memberName: 'UseCaseDescription', memberIndex: 3, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutAccountDetailsRequest$AdditionalContactEmailAddresses', type: ShapeType::List_, memberName: 'AdditionalContactEmailAddresses', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#AdditionalContactEmailAddresses$member'] ??= new Schema(id: 'com.amazonaws.sesv2#AdditionalContactEmailAddresses$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [20 => true]), traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutAccountDetailsRequest$ProductionAccessEnabled', type: ShapeType::Boolean, memberName: 'ProductionAccessEnabled', memberIndex: 5)
            ],
            targetClass: PutAccountDetailsRequest::class
        );
    }

    public static function putAccountDetailsResponse(): Schema
    {
        if (isset(self::$PutAccountDetailsResponse)) {
            return self::$PutAccountDetailsResponse;
        }

        return self::$PutAccountDetailsResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountDetailsResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutAccountDetailsResponse::class
        );
    }

    public static function putAccountPricingAttributesRequest(): Schema
    {
        if (isset(self::$PutAccountPricingAttributesRequest)) {
            return self::$PutAccountPricingAttributesRequest;
        }

        return self::$PutAccountPricingAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountPricingAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutAccountPricingAttributesRequest$Plan', type: ShapeType::Enum, memberName: 'Plan', memberIndex: 0, traits: [14 => true], targetClass: PricingPlan::class)
            ],
            targetClass: PutAccountPricingAttributesRequest::class
        );
    }

    public static function putAccountPricingAttributesResponse(): Schema
    {
        if (isset(self::$PutAccountPricingAttributesResponse)) {
            return self::$PutAccountPricingAttributesResponse;
        }

        return self::$PutAccountPricingAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountPricingAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutAccountPricingAttributesResponse::class
        );
    }

    public static function putAccountSendingAttributesRequest(): Schema
    {
        if (isset(self::$PutAccountSendingAttributesRequest)) {
            return self::$PutAccountSendingAttributesRequest;
        }

        return self::$PutAccountSendingAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountSendingAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutAccountSendingAttributesRequest$SendingEnabled', type: ShapeType::Boolean, memberName: 'SendingEnabled', memberIndex: 0)
            ],
            targetClass: PutAccountSendingAttributesRequest::class
        );
    }

    public static function putAccountSendingAttributesResponse(): Schema
    {
        if (isset(self::$PutAccountSendingAttributesResponse)) {
            return self::$PutAccountSendingAttributesResponse;
        }

        return self::$PutAccountSendingAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountSendingAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutAccountSendingAttributesResponse::class
        );
    }

    public static function putAccountSuppressionAttributesRequest(): Schema
    {
        if (isset(self::$PutAccountSuppressionAttributesRequest)) {
            return self::$PutAccountSuppressionAttributesRequest;
        }

        return self::$PutAccountSuppressionAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountSuppressionAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutAccountSuppressionAttributesRequest$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)),
                new Schema(id: 'com.amazonaws.sesv2#PutAccountSuppressionAttributesRequest$ValidationAttributes', type: ShapeType::Structure, memberName: 'ValidationAttributes', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#SuppressionValidationAttributes$ConditionThreshold', type: ShapeType::Structure, memberName: 'ConditionThreshold', memberIndex: 0, traits: [14 => true], targetClass: SuppressionConditionThreshold::class)], targetClass: SuppressionValidationAttributes::class)
            ],
            targetClass: PutAccountSuppressionAttributesRequest::class
        );
    }

    public static function putAccountSuppressionAttributesResponse(): Schema
    {
        if (isset(self::$PutAccountSuppressionAttributesResponse)) {
            return self::$PutAccountSuppressionAttributesResponse;
        }

        return self::$PutAccountSuppressionAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountSuppressionAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutAccountSuppressionAttributesResponse::class
        );
    }

    public static function putAccountVdmAttributesRequest(): Schema
    {
        if (isset(self::$PutAccountVdmAttributesRequest)) {
            return self::$PutAccountVdmAttributesRequest;
        }

        return self::$PutAccountVdmAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountVdmAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutAccountVdmAttributesRequest$VdmAttributes', type: ShapeType::Structure, memberName: 'VdmAttributes', memberIndex: 0, members: self::vdmAttributes()->getMembers(), traits: [14 => true], targetClass: VdmAttributes::class)
            ],
            targetClass: PutAccountVdmAttributesRequest::class
        );
    }

    public static function putAccountVdmAttributesResponse(): Schema
    {
        if (isset(self::$PutAccountVdmAttributesResponse)) {
            return self::$PutAccountVdmAttributesResponse;
        }

        return self::$PutAccountVdmAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutAccountVdmAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutAccountVdmAttributesResponse::class
        );
    }

    public static function putConfigurationSetArchivingOptionsRequest(): Schema
    {
        if (isset(self::$PutConfigurationSetArchivingOptionsRequest)) {
            return self::$PutConfigurationSetArchivingOptionsRequest;
        }

        return self::$PutConfigurationSetArchivingOptionsRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetArchivingOptionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetArchivingOptionsRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetArchivingOptionsRequest$ArchiveArn', type: ShapeType::String_, memberName: 'ArchiveArn', memberIndex: 1)
            ],
            targetClass: PutConfigurationSetArchivingOptionsRequest::class
        );
    }

    public static function putConfigurationSetArchivingOptionsResponse(): Schema
    {
        if (isset(self::$PutConfigurationSetArchivingOptionsResponse)) {
            return self::$PutConfigurationSetArchivingOptionsResponse;
        }

        return self::$PutConfigurationSetArchivingOptionsResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetArchivingOptionsResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutConfigurationSetArchivingOptionsResponse::class
        );
    }

    public static function putConfigurationSetDeliveryOptionsRequest(): Schema
    {
        if (isset(self::$PutConfigurationSetDeliveryOptionsRequest)) {
            return self::$PutConfigurationSetDeliveryOptionsRequest;
        }

        return self::$PutConfigurationSetDeliveryOptionsRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetDeliveryOptionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetDeliveryOptionsRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetDeliveryOptionsRequest$TlsPolicy', type: ShapeType::Enum, memberName: 'TlsPolicy', memberIndex: 1, targetClass: TlsPolicy::class),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetDeliveryOptionsRequest$SendingPoolName', type: ShapeType::String_, memberName: 'SendingPoolName', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetDeliveryOptionsRequest$MaxDeliverySeconds', type: ShapeType::Long, memberName: 'MaxDeliverySeconds', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetDeliveryOptionsRequest$SharedPoolDeliveryMode', type: ShapeType::Enum, memberName: 'SharedPoolDeliveryMode', memberIndex: 4, targetClass: SharedPoolDeliveryMode::class)
            ],
            targetClass: PutConfigurationSetDeliveryOptionsRequest::class
        );
    }

    public static function putConfigurationSetDeliveryOptionsResponse(): Schema
    {
        if (isset(self::$PutConfigurationSetDeliveryOptionsResponse)) {
            return self::$PutConfigurationSetDeliveryOptionsResponse;
        }

        return self::$PutConfigurationSetDeliveryOptionsResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetDeliveryOptionsResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutConfigurationSetDeliveryOptionsResponse::class
        );
    }

    public static function putConfigurationSetReputationOptionsRequest(): Schema
    {
        if (isset(self::$PutConfigurationSetReputationOptionsRequest)) {
            return self::$PutConfigurationSetReputationOptionsRequest;
        }

        return self::$PutConfigurationSetReputationOptionsRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetReputationOptionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetReputationOptionsRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetReputationOptionsRequest$ReputationMetricsEnabled', type: ShapeType::Boolean, memberName: 'ReputationMetricsEnabled', memberIndex: 1)
            ],
            targetClass: PutConfigurationSetReputationOptionsRequest::class
        );
    }

    public static function putConfigurationSetReputationOptionsResponse(): Schema
    {
        if (isset(self::$PutConfigurationSetReputationOptionsResponse)) {
            return self::$PutConfigurationSetReputationOptionsResponse;
        }

        return self::$PutConfigurationSetReputationOptionsResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetReputationOptionsResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutConfigurationSetReputationOptionsResponse::class
        );
    }

    public static function putConfigurationSetSendingOptionsRequest(): Schema
    {
        if (isset(self::$PutConfigurationSetSendingOptionsRequest)) {
            return self::$PutConfigurationSetSendingOptionsRequest;
        }

        return self::$PutConfigurationSetSendingOptionsRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetSendingOptionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetSendingOptionsRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetSendingOptionsRequest$SendingEnabled', type: ShapeType::Boolean, memberName: 'SendingEnabled', memberIndex: 1)
            ],
            targetClass: PutConfigurationSetSendingOptionsRequest::class
        );
    }

    public static function putConfigurationSetSendingOptionsResponse(): Schema
    {
        if (isset(self::$PutConfigurationSetSendingOptionsResponse)) {
            return self::$PutConfigurationSetSendingOptionsResponse;
        }

        return self::$PutConfigurationSetSendingOptionsResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetSendingOptionsResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutConfigurationSetSendingOptionsResponse::class
        );
    }

    public static function putConfigurationSetSuppressionOptionsRequest(): Schema
    {
        if (isset(self::$PutConfigurationSetSuppressionOptionsRequest)) {
            return self::$PutConfigurationSetSuppressionOptionsRequest;
        }

        return self::$PutConfigurationSetSuppressionOptionsRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetSuppressionOptionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetSuppressionOptionsRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetSuppressionOptionsRequest$SuppressionScope', type: ShapeType::Enum, memberName: 'SuppressionScope', memberIndex: 1, targetClass: SuppressionListScope::class),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetSuppressionOptionsRequest$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetSuppressionOptionsRequest$ValidationOptions', type: ShapeType::Structure, memberName: 'ValidationOptions', memberIndex: 3, members: [new Schema(id: 'com.amazonaws.sesv2#SuppressionValidationOptions$ConditionThreshold', type: ShapeType::Structure, memberName: 'ConditionThreshold', memberIndex: 0, traits: [14 => true], targetClass: SuppressionConditionThreshold::class)], targetClass: SuppressionValidationOptions::class)
            ],
            targetClass: PutConfigurationSetSuppressionOptionsRequest::class
        );
    }

    public static function putConfigurationSetSuppressionOptionsResponse(): Schema
    {
        if (isset(self::$PutConfigurationSetSuppressionOptionsResponse)) {
            return self::$PutConfigurationSetSuppressionOptionsResponse;
        }

        return self::$PutConfigurationSetSuppressionOptionsResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetSuppressionOptionsResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutConfigurationSetSuppressionOptionsResponse::class
        );
    }

    public static function putConfigurationSetTrackingOptionsRequest(): Schema
    {
        if (isset(self::$PutConfigurationSetTrackingOptionsRequest)) {
            return self::$PutConfigurationSetTrackingOptionsRequest;
        }

        return self::$PutConfigurationSetTrackingOptionsRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetTrackingOptionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetTrackingOptionsRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetTrackingOptionsRequest$CustomRedirectDomain', type: ShapeType::String_, memberName: 'CustomRedirectDomain', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetTrackingOptionsRequest$HttpsPolicy', type: ShapeType::Enum, memberName: 'HttpsPolicy', memberIndex: 2, targetClass: HttpsPolicy::class)
            ],
            targetClass: PutConfigurationSetTrackingOptionsRequest::class
        );
    }

    public static function putConfigurationSetTrackingOptionsResponse(): Schema
    {
        if (isset(self::$PutConfigurationSetTrackingOptionsResponse)) {
            return self::$PutConfigurationSetTrackingOptionsResponse;
        }

        return self::$PutConfigurationSetTrackingOptionsResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetTrackingOptionsResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutConfigurationSetTrackingOptionsResponse::class
        );
    }

    public static function putConfigurationSetVdmOptionsRequest(): Schema
    {
        if (isset(self::$PutConfigurationSetVdmOptionsRequest)) {
            return self::$PutConfigurationSetVdmOptionsRequest;
        }

        return self::$PutConfigurationSetVdmOptionsRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetVdmOptionsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetVdmOptionsRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutConfigurationSetVdmOptionsRequest$VdmOptions', type: ShapeType::Structure, memberName: 'VdmOptions', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#VdmOptions$DashboardOptions', type: ShapeType::Structure, memberName: 'DashboardOptions', memberIndex: 0, targetClass: DashboardOptions::class), new Schema(id: 'com.amazonaws.sesv2#VdmOptions$GuardianOptions', type: ShapeType::Structure, memberName: 'GuardianOptions', memberIndex: 1, targetClass: GuardianOptions::class)], targetClass: VdmOptions::class)
            ],
            targetClass: PutConfigurationSetVdmOptionsRequest::class
        );
    }

    public static function putConfigurationSetVdmOptionsResponse(): Schema
    {
        if (isset(self::$PutConfigurationSetVdmOptionsResponse)) {
            return self::$PutConfigurationSetVdmOptionsResponse;
        }

        return self::$PutConfigurationSetVdmOptionsResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutConfigurationSetVdmOptionsResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutConfigurationSetVdmOptionsResponse::class
        );
    }

    public static function putDedicatedIpInPoolRequest(): Schema
    {
        if (isset(self::$PutDedicatedIpInPoolRequest)) {
            return self::$PutDedicatedIpInPoolRequest;
        }

        return self::$PutDedicatedIpInPoolRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutDedicatedIpInPoolRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutDedicatedIpInPoolRequest$Ip', type: ShapeType::String_, memberName: 'Ip', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutDedicatedIpInPoolRequest$DestinationPoolName', type: ShapeType::String_, memberName: 'DestinationPoolName', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutDedicatedIpInPoolRequest::class
        );
    }

    public static function putDedicatedIpInPoolResponse(): Schema
    {
        if (isset(self::$PutDedicatedIpInPoolResponse)) {
            return self::$PutDedicatedIpInPoolResponse;
        }

        return self::$PutDedicatedIpInPoolResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutDedicatedIpInPoolResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutDedicatedIpInPoolResponse::class
        );
    }

    public static function putDedicatedIpPoolScalingAttributesRequest(): Schema
    {
        if (isset(self::$PutDedicatedIpPoolScalingAttributesRequest)) {
            return self::$PutDedicatedIpPoolScalingAttributesRequest;
        }

        return self::$PutDedicatedIpPoolScalingAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutDedicatedIpPoolScalingAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutDedicatedIpPoolScalingAttributesRequest$PoolName', type: ShapeType::String_, memberName: 'PoolName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutDedicatedIpPoolScalingAttributesRequest$ScalingMode', type: ShapeType::Enum, memberName: 'ScalingMode', memberIndex: 1, traits: [14 => true], targetClass: ScalingMode::class)
            ],
            targetClass: PutDedicatedIpPoolScalingAttributesRequest::class
        );
    }

    public static function putDedicatedIpPoolScalingAttributesResponse(): Schema
    {
        if (isset(self::$PutDedicatedIpPoolScalingAttributesResponse)) {
            return self::$PutDedicatedIpPoolScalingAttributesResponse;
        }

        return self::$PutDedicatedIpPoolScalingAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutDedicatedIpPoolScalingAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutDedicatedIpPoolScalingAttributesResponse::class
        );
    }

    public static function putDedicatedIpWarmupAttributesRequest(): Schema
    {
        if (isset(self::$PutDedicatedIpWarmupAttributesRequest)) {
            return self::$PutDedicatedIpWarmupAttributesRequest;
        }

        return self::$PutDedicatedIpWarmupAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutDedicatedIpWarmupAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutDedicatedIpWarmupAttributesRequest$Ip', type: ShapeType::String_, memberName: 'Ip', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutDedicatedIpWarmupAttributesRequest$WarmupPercentage', type: ShapeType::Integer, memberName: 'WarmupPercentage', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutDedicatedIpWarmupAttributesRequest::class
        );
    }

    public static function putDedicatedIpWarmupAttributesResponse(): Schema
    {
        if (isset(self::$PutDedicatedIpWarmupAttributesResponse)) {
            return self::$PutDedicatedIpWarmupAttributesResponse;
        }

        return self::$PutDedicatedIpWarmupAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutDedicatedIpWarmupAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutDedicatedIpWarmupAttributesResponse::class
        );
    }

    public static function putDeliverabilityDashboardOptionRequest(): Schema
    {
        if (isset(self::$PutDeliverabilityDashboardOptionRequest)) {
            return self::$PutDeliverabilityDashboardOptionRequest;
        }

        return self::$PutDeliverabilityDashboardOptionRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutDeliverabilityDashboardOptionRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutDeliverabilityDashboardOptionRequest$DashboardEnabled', type: ShapeType::Boolean, memberName: 'DashboardEnabled', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutDeliverabilityDashboardOptionRequest$SubscribedDomains', type: ShapeType::List_, memberName: 'SubscribedDomains', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DomainDeliverabilityTrackingOptions$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DomainDeliverabilityTrackingOptions$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::domainDeliverabilityTrackingOption()->getMembers(), targetClass: DomainDeliverabilityTrackingOption::class))
            ],
            targetClass: PutDeliverabilityDashboardOptionRequest::class
        );
    }

    public static function putDeliverabilityDashboardOptionResponse(): Schema
    {
        if (isset(self::$PutDeliverabilityDashboardOptionResponse)) {
            return self::$PutDeliverabilityDashboardOptionResponse;
        }

        return self::$PutDeliverabilityDashboardOptionResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutDeliverabilityDashboardOptionResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutDeliverabilityDashboardOptionResponse::class
        );
    }

    public static function putEmailIdentityConfigurationSetAttributesRequest(): Schema
    {
        if (isset(self::$PutEmailIdentityConfigurationSetAttributesRequest)) {
            return self::$PutEmailIdentityConfigurationSetAttributesRequest;
        }

        return self::$PutEmailIdentityConfigurationSetAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityConfigurationSetAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityConfigurationSetAttributesRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityConfigurationSetAttributesRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 1)
            ],
            targetClass: PutEmailIdentityConfigurationSetAttributesRequest::class
        );
    }

    public static function putEmailIdentityConfigurationSetAttributesResponse(): Schema
    {
        if (isset(self::$PutEmailIdentityConfigurationSetAttributesResponse)) {
            return self::$PutEmailIdentityConfigurationSetAttributesResponse;
        }

        return self::$PutEmailIdentityConfigurationSetAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityConfigurationSetAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutEmailIdentityConfigurationSetAttributesResponse::class
        );
    }

    public static function putEmailIdentityDkimAttributesRequest(): Schema
    {
        if (isset(self::$PutEmailIdentityDkimAttributesRequest)) {
            return self::$PutEmailIdentityDkimAttributesRequest;
        }

        return self::$PutEmailIdentityDkimAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityDkimAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityDkimAttributesRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityDkimAttributesRequest$SigningEnabled', type: ShapeType::Boolean, memberName: 'SigningEnabled', memberIndex: 1)
            ],
            targetClass: PutEmailIdentityDkimAttributesRequest::class
        );
    }

    public static function putEmailIdentityDkimAttributesResponse(): Schema
    {
        if (isset(self::$PutEmailIdentityDkimAttributesResponse)) {
            return self::$PutEmailIdentityDkimAttributesResponse;
        }

        return self::$PutEmailIdentityDkimAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityDkimAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutEmailIdentityDkimAttributesResponse::class
        );
    }

    public static function putEmailIdentityDkimSigningAttributesRequest(): Schema
    {
        if (isset(self::$PutEmailIdentityDkimSigningAttributesRequest)) {
            return self::$PutEmailIdentityDkimSigningAttributesRequest;
        }

        return self::$PutEmailIdentityDkimSigningAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesRequest$SigningAttributesOrigin', type: ShapeType::Enum, memberName: 'SigningAttributesOrigin', memberIndex: 1, traits: [14 => true], targetClass: DkimSigningAttributesOrigin::class),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesRequest$SigningAttributes', type: ShapeType::Structure, memberName: 'SigningAttributes', memberIndex: 2, members: self::dkimSigningAttributes()->getMembers(), targetClass: DkimSigningAttributes::class)
            ],
            targetClass: PutEmailIdentityDkimSigningAttributesRequest::class
        );
    }

    public static function putEmailIdentityDkimSigningAttributesResponse(): Schema
    {
        if (isset(self::$PutEmailIdentityDkimSigningAttributesResponse)) {
            return self::$PutEmailIdentityDkimSigningAttributesResponse;
        }

        return self::$PutEmailIdentityDkimSigningAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesResponse$DkimStatus', type: ShapeType::Enum, memberName: 'DkimStatus', memberIndex: 0, targetClass: DkimStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesResponse$DkimTokens', type: ShapeType::List_, memberName: 'DkimTokens', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#DnsTokenList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#DnsTokenList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityDkimSigningAttributesResponse$SigningHostedZone', type: ShapeType::String_, memberName: 'SigningHostedZone', memberIndex: 2)
            ],
            targetClass: PutEmailIdentityDkimSigningAttributesResponse::class
        );
    }

    public static function putEmailIdentityFeedbackAttributesRequest(): Schema
    {
        if (isset(self::$PutEmailIdentityFeedbackAttributesRequest)) {
            return self::$PutEmailIdentityFeedbackAttributesRequest;
        }

        return self::$PutEmailIdentityFeedbackAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityFeedbackAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityFeedbackAttributesRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityFeedbackAttributesRequest$EmailForwardingEnabled', type: ShapeType::Boolean, memberName: 'EmailForwardingEnabled', memberIndex: 1)
            ],
            targetClass: PutEmailIdentityFeedbackAttributesRequest::class
        );
    }

    public static function putEmailIdentityFeedbackAttributesResponse(): Schema
    {
        if (isset(self::$PutEmailIdentityFeedbackAttributesResponse)) {
            return self::$PutEmailIdentityFeedbackAttributesResponse;
        }

        return self::$PutEmailIdentityFeedbackAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityFeedbackAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutEmailIdentityFeedbackAttributesResponse::class
        );
    }

    public static function putEmailIdentityMailFromAttributesRequest(): Schema
    {
        if (isset(self::$PutEmailIdentityMailFromAttributesRequest)) {
            return self::$PutEmailIdentityMailFromAttributesRequest;
        }

        return self::$PutEmailIdentityMailFromAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityMailFromAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityMailFromAttributesRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityMailFromAttributesRequest$MailFromDomain', type: ShapeType::String_, memberName: 'MailFromDomain', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#PutEmailIdentityMailFromAttributesRequest$BehaviorOnMxFailure', type: ShapeType::Enum, memberName: 'BehaviorOnMxFailure', memberIndex: 2, targetClass: BehaviorOnMxFailure::class)
            ],
            targetClass: PutEmailIdentityMailFromAttributesRequest::class
        );
    }

    public static function putEmailIdentityMailFromAttributesResponse(): Schema
    {
        if (isset(self::$PutEmailIdentityMailFromAttributesResponse)) {
            return self::$PutEmailIdentityMailFromAttributesResponse;
        }

        return self::$PutEmailIdentityMailFromAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutEmailIdentityMailFromAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutEmailIdentityMailFromAttributesResponse::class
        );
    }

    public static function putSuppressedDestinationRequest(): Schema
    {
        if (isset(self::$PutSuppressedDestinationRequest)) {
            return self::$PutSuppressedDestinationRequest;
        }

        return self::$PutSuppressedDestinationRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutSuppressedDestinationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutSuppressedDestinationRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutSuppressedDestinationRequest$Reason', type: ShapeType::Enum, memberName: 'Reason', memberIndex: 1, traits: [14 => true], targetClass: SuppressionListReason::class),
                new Schema(id: 'com.amazonaws.sesv2#PutSuppressedDestinationRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 2)
            ],
            targetClass: PutSuppressedDestinationRequest::class
        );
    }

    public static function putSuppressedDestinationResponse(): Schema
    {
        if (isset(self::$PutSuppressedDestinationResponse)) {
            return self::$PutSuppressedDestinationResponse;
        }

        return self::$PutSuppressedDestinationResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutSuppressedDestinationResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutSuppressedDestinationResponse::class
        );
    }

    public static function putTenantSuppressionAttributesRequest(): Schema
    {
        if (isset(self::$PutTenantSuppressionAttributesRequest)) {
            return self::$PutTenantSuppressionAttributesRequest;
        }

        return self::$PutTenantSuppressionAttributesRequest = new Schema(
            id: 'com.amazonaws.sesv2#PutTenantSuppressionAttributesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#PutTenantSuppressionAttributesRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#PutTenantSuppressionAttributesRequest$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)),
                new Schema(id: 'com.amazonaws.sesv2#PutTenantSuppressionAttributesRequest$SuppressionScope', type: ShapeType::Enum, memberName: 'SuppressionScope', memberIndex: 2, targetClass: SuppressionListScope::class)
            ],
            targetClass: PutTenantSuppressionAttributesRequest::class
        );
    }

    public static function putTenantSuppressionAttributesResponse(): Schema
    {
        if (isset(self::$PutTenantSuppressionAttributesResponse)) {
            return self::$PutTenantSuppressionAttributesResponse;
        }

        return self::$PutTenantSuppressionAttributesResponse = new Schema(
            id: 'com.amazonaws.sesv2#PutTenantSuppressionAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: PutTenantSuppressionAttributesResponse::class
        );
    }

    public static function rawMessage(): Schema
    {
        if (isset(self::$RawMessage)) {
            return self::$RawMessage;
        }

        return self::$RawMessage = new Schema(
            id: 'com.amazonaws.sesv2#RawMessage',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#RawMessage$Data', type: ShapeType::Blob, memberName: 'Data', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: RawMessage::class
        );
    }

    public static function recommendation(): Schema
    {
        if (isset(self::$Recommendation)) {
            return self::$Recommendation;
        }

        return self::$Recommendation = new Schema(
            id: 'com.amazonaws.sesv2#Recommendation',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, targetClass: RecommendationType::class),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 3, targetClass: RecommendationStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$Impact', type: ShapeType::Enum, memberName: 'Impact', memberIndex: 6, targetClass: RecommendationImpact::class),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$RecommendationId', type: ShapeType::String_, memberName: 'RecommendationId', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$Title', type: ShapeType::String_, memberName: 'Title', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sesv2#Recommendation$Vital', type: ShapeType::Enum, memberName: 'Vital', memberIndex: 9, targetClass: HealthVitalName::class)
            ],
            targetClass: Recommendation::class
        );
    }

    public static function recommendationAction(): Schema
    {
        if (isset(self::$RecommendationAction)) {
            return self::$RecommendationAction;
        }

        return self::$RecommendationAction = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationAction',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#RecommendationAction$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationAction$ActionType', type: ShapeType::Enum, memberName: 'ActionType', memberIndex: 1, traits: [14 => true], targetClass: RecommendationActionType::class),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationAction$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 2, traits: [14 => true], targetClass: RecommendationActionStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationAction$Reversibility', type: ShapeType::Enum, memberName: 'Reversibility', memberIndex: 3, targetClass: RecommendationActionReversibility::class)
            ],
            targetClass: RecommendationAction::class
        );
    }

    public static function recommendationDetails(): Schema
    {
        if (isset(self::$RecommendationDetails)) {
            return self::$RecommendationDetails;
        }

        return self::$RecommendationDetails = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$RecommendationId', type: ShapeType::String_, memberName: 'RecommendationId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, traits: [14 => true], targetClass: RecommendationStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$Title', type: ShapeType::String_, memberName: 'Title', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 4, targetClass: RecommendationType::class),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$Impact', type: ShapeType::Enum, memberName: 'Impact', memberIndex: 6, targetClass: RecommendationImpact::class),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$Vital', type: ShapeType::Enum, memberName: 'Vital', memberIndex: 7, targetClass: HealthVitalName::class),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$SuccessCondition', type: ShapeType::String_, memberName: 'SuccessCondition', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 9),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 10),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationDetails$Action', type: ShapeType::Structure, memberName: 'Action', memberIndex: 11, members: self::recommendationAction()->getMembers(), targetClass: RecommendationAction::class)
            ],
            targetClass: RecommendationDetails::class
        );
    }

    public static function recommendationEvent(): Schema
    {
        if (isset(self::$RecommendationEvent)) {
            return self::$RecommendationEvent;
        }

        return self::$RecommendationEvent = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationEvent',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#RecommendationEvent$EventId', type: ShapeType::String_, memberName: 'EventId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationEvent$Type', type: ShapeType::Enum, memberName: 'Type', memberIndex: 1, traits: [14 => true], targetClass: RecommendationEventType::class),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationEvent$Timestamp', type: ShapeType::Timestamp, memberName: 'Timestamp', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationEvent$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#RecommendationEvent$Metadata', type: ShapeType::Map, memberName: 'Metadata', memberIndex: 4, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#RecommendationEventMetadata$key'] ??= new Schema(id: 'com.amazonaws.sesv2#RecommendationEventMetadata$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#RecommendationEventMetadata$value'] ??= new Schema(id: 'com.amazonaws.sesv2#RecommendationEventMetadata$value', type: ShapeType::List_, memberName: 'value', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#RecommendationEventMetadataValues$member'] ??= new Schema(id: 'com.amazonaws.sesv2#RecommendationEventMetadataValues$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [20 => true])))
            ],
            targetClass: RecommendationEvent::class
        );
    }

    public static function replacementEmailContent(): Schema
    {
        if (isset(self::$ReplacementEmailContent)) {
            return self::$ReplacementEmailContent;
        }

        return self::$ReplacementEmailContent = new Schema(
            id: 'com.amazonaws.sesv2#ReplacementEmailContent',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ReplacementEmailContent$ReplacementTemplate', type: ShapeType::Structure, memberName: 'ReplacementTemplate', memberIndex: 0, members: self::replacementTemplate()->getMembers(), targetClass: ReplacementTemplate::class)
            ],
            targetClass: ReplacementEmailContent::class
        );
    }

    public static function replacementTemplate(): Schema
    {
        if (isset(self::$ReplacementTemplate)) {
            return self::$ReplacementTemplate;
        }

        return self::$ReplacementTemplate = new Schema(
            id: 'com.amazonaws.sesv2#ReplacementTemplate',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ReplacementTemplate$ReplacementTemplateData', type: ShapeType::String_, memberName: 'ReplacementTemplateData', memberIndex: 0)
            ],
            targetClass: ReplacementTemplate::class
        );
    }

    public static function reputationEntity(): Schema
    {
        if (isset(self::$ReputationEntity)) {
            return self::$ReputationEntity;
        }

        return self::$ReputationEntity = new Schema(
            id: 'com.amazonaws.sesv2#ReputationEntity',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ReputationEntity$ReputationEntityReference', type: ShapeType::String_, memberName: 'ReputationEntityReference', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#ReputationEntity$ReputationEntityType', type: ShapeType::Enum, memberName: 'ReputationEntityType', memberIndex: 1, targetClass: ReputationEntityType::class),
                new Schema(id: 'com.amazonaws.sesv2#ReputationEntity$ReputationManagementPolicy', type: ShapeType::String_, memberName: 'ReputationManagementPolicy', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#ReputationEntity$CustomerManagedStatus', type: ShapeType::Structure, memberName: 'CustomerManagedStatus', memberIndex: 3, members: self::statusRecord()->getMembers(), targetClass: StatusRecord::class),
                new Schema(id: 'com.amazonaws.sesv2#ReputationEntity$AwsSesManagedStatus', type: ShapeType::Structure, memberName: 'AwsSesManagedStatus', memberIndex: 4, members: self::statusRecord()->getMembers(), targetClass: StatusRecord::class),
                new Schema(id: 'com.amazonaws.sesv2#ReputationEntity$SendingStatusAggregate', type: ShapeType::Enum, memberName: 'SendingStatusAggregate', memberIndex: 5, targetClass: SendingStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#ReputationEntity$ReputationImpact', type: ShapeType::Enum, memberName: 'ReputationImpact', memberIndex: 6, targetClass: RecommendationImpact::class)
            ],
            targetClass: ReputationEntity::class
        );
    }

    public static function reputationOptions(): Schema
    {
        if (isset(self::$ReputationOptions)) {
            return self::$ReputationOptions;
        }

        return self::$ReputationOptions = new Schema(
            id: 'com.amazonaws.sesv2#ReputationOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ReputationOptions$ReputationMetricsEnabled', type: ShapeType::Boolean, memberName: 'ReputationMetricsEnabled', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#ReputationOptions$LastFreshStart', type: ShapeType::Timestamp, memberName: 'LastFreshStart', memberIndex: 1)
            ],
            targetClass: ReputationOptions::class
        );
    }

    public static function resourceTenantMetadata(): Schema
    {
        if (isset(self::$ResourceTenantMetadata)) {
            return self::$ResourceTenantMetadata;
        }

        return self::$ResourceTenantMetadata = new Schema(
            id: 'com.amazonaws.sesv2#ResourceTenantMetadata',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ResourceTenantMetadata$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#ResourceTenantMetadata$TenantId', type: ShapeType::String_, memberName: 'TenantId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#ResourceTenantMetadata$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#ResourceTenantMetadata$AssociatedTimestamp', type: ShapeType::Timestamp, memberName: 'AssociatedTimestamp', memberIndex: 3)
            ],
            targetClass: ResourceTenantMetadata::class
        );
    }

    public static function reviewDetails(): Schema
    {
        if (isset(self::$ReviewDetails)) {
            return self::$ReviewDetails;
        }

        return self::$ReviewDetails = new Schema(
            id: 'com.amazonaws.sesv2#ReviewDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ReviewDetails$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, targetClass: ReviewStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#ReviewDetails$CaseId', type: ShapeType::String_, memberName: 'CaseId', memberIndex: 1)
            ],
            targetClass: ReviewDetails::class
        );
    }

    public static function route(): Schema
    {
        if (isset(self::$Route)) {
            return self::$Route;
        }

        return self::$Route = new Schema(
            id: 'com.amazonaws.sesv2#Route',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Route$Region', type: ShapeType::String_, memberName: 'Region', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: Route::class
        );
    }

    public static function routeDetails(): Schema
    {
        if (isset(self::$RouteDetails)) {
            return self::$RouteDetails;
        }

        return self::$RouteDetails = new Schema(
            id: 'com.amazonaws.sesv2#RouteDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#RouteDetails$Region', type: ShapeType::String_, memberName: 'Region', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: RouteDetails::class
        );
    }

    public static function sOARecord(): Schema
    {
        if (isset(self::$SOARecord)) {
            return self::$SOARecord;
        }

        return self::$SOARecord = new Schema(
            id: 'com.amazonaws.sesv2#SOARecord',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SOARecord$SerialNumber', type: ShapeType::Long, memberName: 'SerialNumber', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#SOARecord$PrimaryNameServer', type: ShapeType::String_, memberName: 'PrimaryNameServer', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#SOARecord$AdminEmail', type: ShapeType::String_, memberName: 'AdminEmail', memberIndex: 2)
            ],
            targetClass: SOARecord::class
        );
    }

    public static function sendBulkEmailRequest(): Schema
    {
        if (isset(self::$SendBulkEmailRequest)) {
            return self::$SendBulkEmailRequest;
        }

        return self::$SendBulkEmailRequest = new Schema(
            id: 'com.amazonaws.sesv2#SendBulkEmailRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$DefaultContent', type: ShapeType::Structure, memberName: 'DefaultContent', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#BulkEmailContent$Template', type: ShapeType::Structure, memberName: 'Template', memberIndex: 0, targetClass: Template::class)], traits: [14 => true], targetClass: BulkEmailContent::class),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$BulkEmailEntries', type: ShapeType::List_, memberName: 'BulkEmailEntries', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#BulkEmailEntryList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntry$Destination', type: ShapeType::Structure, memberName: 'Destination', memberIndex: 0, traits: [14 => true], targetClass: Destination::class), new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntry$ReplacementTags', type: ShapeType::List_, memberName: 'ReplacementTags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageTagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageTagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageTag()->getMembers(), targetClass: MessageTag::class)), new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntry$ReplacementEmailContent', type: ShapeType::Structure, memberName: 'ReplacementEmailContent', memberIndex: 2, targetClass: ReplacementEmailContent::class), new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntry$ReplacementHeaders', type: ShapeType::List_, memberName: 'ReplacementHeaders', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageHeaderList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageHeaderList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageHeader()->getMembers(), targetClass: MessageHeader::class))], targetClass: BulkEmailEntry::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$FromEmailAddressIdentityArn', type: ShapeType::String_, memberName: 'FromEmailAddressIdentityArn', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$ReplyToAddresses', type: ShapeType::List_, memberName: 'ReplyToAddresses', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailAddressList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EmailAddressList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$FeedbackForwardingEmailAddress', type: ShapeType::String_, memberName: 'FeedbackForwardingEmailAddress', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$FeedbackForwardingEmailAddressIdentityArn', type: ShapeType::String_, memberName: 'FeedbackForwardingEmailAddressIdentityArn', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$DefaultEmailTags', type: ShapeType::List_, memberName: 'DefaultEmailTags', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageTagList$member']),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$EndpointId', type: ShapeType::String_, memberName: 'EndpointId', memberIndex: 9, directTraitsById: ['smithy.rules#contextParam' => ['name' => 'EndpointId']]),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 10),
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailRequest$ConfigurationOverrides', type: ShapeType::Structure, memberName: 'ConfigurationOverrides', memberIndex: 11, members: [new Schema(id: 'com.amazonaws.sesv2#ConfigurationOverrides$Tracking', type: ShapeType::Structure, memberName: 'Tracking', memberIndex: 0, targetClass: TrackingConfigurationOverrides::class)], targetClass: ConfigurationOverrides::class)
            ],
            targetClass: SendBulkEmailRequest::class
        );
    }

    public static function sendBulkEmailResponse(): Schema
    {
        if (isset(self::$SendBulkEmailResponse)) {
            return self::$SendBulkEmailResponse;
        }

        return self::$SendBulkEmailResponse = new Schema(
            id: 'com.amazonaws.sesv2#SendBulkEmailResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendBulkEmailResponse$BulkEmailEntryResults', type: ShapeType::List_, memberName: 'BulkEmailEntryResults', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#BulkEmailEntryResultList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#BulkEmailEntryResultList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::bulkEmailEntryResult()->getMembers(), targetClass: BulkEmailEntryResult::class), traits: [14 => true])
            ],
            targetClass: SendBulkEmailResponse::class
        );
    }

    public static function sendCustomVerificationEmailRequest(): Schema
    {
        if (isset(self::$SendCustomVerificationEmailRequest)) {
            return self::$SendCustomVerificationEmailRequest;
        }

        return self::$SendCustomVerificationEmailRequest = new Schema(
            id: 'com.amazonaws.sesv2#SendCustomVerificationEmailRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendCustomVerificationEmailRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#SendCustomVerificationEmailRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#SendCustomVerificationEmailRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 2)
            ],
            targetClass: SendCustomVerificationEmailRequest::class
        );
    }

    public static function sendCustomVerificationEmailResponse(): Schema
    {
        if (isset(self::$SendCustomVerificationEmailResponse)) {
            return self::$SendCustomVerificationEmailResponse;
        }

        return self::$SendCustomVerificationEmailResponse = new Schema(
            id: 'com.amazonaws.sesv2#SendCustomVerificationEmailResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendCustomVerificationEmailResponse$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 0)
            ],
            targetClass: SendCustomVerificationEmailResponse::class
        );
    }

    public static function sendEmailRequest(): Schema
    {
        if (isset(self::$SendEmailRequest)) {
            return self::$SendEmailRequest;
        }

        return self::$SendEmailRequest = new Schema(
            id: 'com.amazonaws.sesv2#SendEmailRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$Content', type: ShapeType::Structure, memberName: 'Content', memberIndex: 0, members: [new Schema(id: 'com.amazonaws.sesv2#EmailContent$Simple', type: ShapeType::Structure, memberName: 'Simple', memberIndex: 0, targetClass: Message::class), new Schema(id: 'com.amazonaws.sesv2#EmailContent$Raw', type: ShapeType::Structure, memberName: 'Raw', memberIndex: 1, targetClass: RawMessage::class), new Schema(id: 'com.amazonaws.sesv2#EmailContent$Template', type: ShapeType::Structure, memberName: 'Template', memberIndex: 2, targetClass: Template::class)], traits: [14 => true], targetClass: EmailContent::class),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$FromEmailAddressIdentityArn', type: ShapeType::String_, memberName: 'FromEmailAddressIdentityArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$Destination', type: ShapeType::Structure, memberName: 'Destination', memberIndex: 3, members: self::destination()->getMembers(), targetClass: Destination::class),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$ReplyToAddresses', type: ShapeType::List_, memberName: 'ReplyToAddresses', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#EmailAddressList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#EmailAddressList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$FeedbackForwardingEmailAddress', type: ShapeType::String_, memberName: 'FeedbackForwardingEmailAddress', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$FeedbackForwardingEmailAddressIdentityArn', type: ShapeType::String_, memberName: 'FeedbackForwardingEmailAddressIdentityArn', memberIndex: 6),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$EmailTags', type: ShapeType::List_, memberName: 'EmailTags', memberIndex: 7, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageTagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageTagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageTag()->getMembers(), targetClass: MessageTag::class)),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 8),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$EndpointId', type: ShapeType::String_, memberName: 'EndpointId', memberIndex: 9, directTraitsById: ['smithy.rules#contextParam' => ['name' => 'EndpointId']]),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 10),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$ListManagementOptions', type: ShapeType::Structure, memberName: 'ListManagementOptions', memberIndex: 11, members: self::listManagementOptions()->getMembers(), targetClass: ListManagementOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#SendEmailRequest$ConfigurationOverrides', type: ShapeType::Structure, memberName: 'ConfigurationOverrides', memberIndex: 12, members: [new Schema(id: 'com.amazonaws.sesv2#ConfigurationOverrides$Tracking', type: ShapeType::Structure, memberName: 'Tracking', memberIndex: 0, targetClass: TrackingConfigurationOverrides::class)], targetClass: ConfigurationOverrides::class)
            ],
            targetClass: SendEmailRequest::class
        );
    }

    public static function sendEmailResponse(): Schema
    {
        if (isset(self::$SendEmailResponse)) {
            return self::$SendEmailResponse;
        }

        return self::$SendEmailResponse = new Schema(
            id: 'com.amazonaws.sesv2#SendEmailResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendEmailResponse$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 0)
            ],
            targetClass: SendEmailResponse::class
        );
    }

    public static function sendQuota(): Schema
    {
        if (isset(self::$SendQuota)) {
            return self::$SendQuota;
        }

        return self::$SendQuota = new Schema(
            id: 'com.amazonaws.sesv2#SendQuota',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendQuota$Max24HourSend', type: ShapeType::Double, memberName: 'Max24HourSend', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#SendQuota$MaxSendRate', type: ShapeType::Double, memberName: 'MaxSendRate', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#SendQuota$SentLast24Hours', type: ShapeType::Double, memberName: 'SentLast24Hours', memberIndex: 2)
            ],
            targetClass: SendQuota::class
        );
    }

    public static function sendingOptions(): Schema
    {
        if (isset(self::$SendingOptions)) {
            return self::$SendingOptions;
        }

        return self::$SendingOptions = new Schema(
            id: 'com.amazonaws.sesv2#SendingOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendingOptions$SendingEnabled', type: ShapeType::Boolean, memberName: 'SendingEnabled', memberIndex: 0)
            ],
            targetClass: SendingOptions::class
        );
    }

    public static function sendingPausedException(): Schema
    {
        if (isset(self::$SendingPausedException)) {
            return self::$SendingPausedException;
        }

        return self::$SendingPausedException = new Schema(
            id: 'com.amazonaws.sesv2#SendingPausedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SendingPausedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: SendingPausedException::class
        );
    }

    public static function smimeSigningScheme(): Schema
    {
        if (isset(self::$SmimeSigningScheme)) {
            return self::$SmimeSigningScheme;
        }

        return self::$SmimeSigningScheme = new Schema(
            id: 'com.amazonaws.sesv2#SmimeSigningScheme',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SmimeSigningScheme$SignatureFormat', type: ShapeType::Enum, memberName: 'SignatureFormat', memberIndex: 0, targetClass: SignatureFormat::class)
            ],
            targetClass: SmimeSigningScheme::class
        );
    }

    public static function snsDestination(): Schema
    {
        if (isset(self::$SnsDestination)) {
            return self::$SnsDestination;
        }

        return self::$SnsDestination = new Schema(
            id: 'com.amazonaws.sesv2#SnsDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SnsDestination$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: SnsDestination::class
        );
    }

    public static function statusRecord(): Schema
    {
        if (isset(self::$StatusRecord)) {
            return self::$StatusRecord;
        }

        return self::$StatusRecord = new Schema(
            id: 'com.amazonaws.sesv2#StatusRecord',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#StatusRecord$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 0, targetClass: SendingStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#StatusRecord$Cause', type: ShapeType::String_, memberName: 'Cause', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#StatusRecord$LastUpdatedTimestamp', type: ShapeType::Timestamp, memberName: 'LastUpdatedTimestamp', memberIndex: 2)
            ],
            targetClass: StatusRecord::class
        );
    }

    public static function suppressedDestination(): Schema
    {
        if (isset(self::$SuppressedDestination)) {
            return self::$SuppressedDestination;
        }

        return self::$SuppressedDestination = new Schema(
            id: 'com.amazonaws.sesv2#SuppressedDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestination$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestination$Reason', type: ShapeType::Enum, memberName: 'Reason', memberIndex: 1, traits: [14 => true], targetClass: SuppressionListReason::class),
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestination$LastUpdateTime', type: ShapeType::Timestamp, memberName: 'LastUpdateTime', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestination$Attributes', type: ShapeType::Structure, memberName: 'Attributes', memberIndex: 3, members: self::suppressedDestinationAttributes()->getMembers(), targetClass: SuppressedDestinationAttributes::class),
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestination$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 4)
            ],
            targetClass: SuppressedDestination::class
        );
    }

    public static function suppressedDestinationAttributes(): Schema
    {
        if (isset(self::$SuppressedDestinationAttributes)) {
            return self::$SuppressedDestinationAttributes;
        }

        return self::$SuppressedDestinationAttributes = new Schema(
            id: 'com.amazonaws.sesv2#SuppressedDestinationAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestinationAttributes$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestinationAttributes$FeedbackId', type: ShapeType::String_, memberName: 'FeedbackId', memberIndex: 1)
            ],
            targetClass: SuppressedDestinationAttributes::class
        );
    }

    public static function suppressedDestinationSummary(): Schema
    {
        if (isset(self::$SuppressedDestinationSummary)) {
            return self::$SuppressedDestinationSummary;
        }

        return self::$SuppressedDestinationSummary = new Schema(
            id: 'com.amazonaws.sesv2#SuppressedDestinationSummary',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestinationSummary$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestinationSummary$Reason', type: ShapeType::Enum, memberName: 'Reason', memberIndex: 1, traits: [14 => true], targetClass: SuppressionListReason::class),
                new Schema(id: 'com.amazonaws.sesv2#SuppressedDestinationSummary$LastUpdateTime', type: ShapeType::Timestamp, memberName: 'LastUpdateTime', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: SuppressedDestinationSummary::class
        );
    }

    public static function suppressionAttributes(): Schema
    {
        if (isset(self::$SuppressionAttributes)) {
            return self::$SuppressionAttributes;
        }

        return self::$SuppressionAttributes = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressionAttributes$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)),
                new Schema(id: 'com.amazonaws.sesv2#SuppressionAttributes$ValidationAttributes', type: ShapeType::Structure, memberName: 'ValidationAttributes', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#SuppressionValidationAttributes$ConditionThreshold', type: ShapeType::Structure, memberName: 'ConditionThreshold', memberIndex: 0, traits: [14 => true], targetClass: SuppressionConditionThreshold::class)], targetClass: SuppressionValidationAttributes::class)
            ],
            targetClass: SuppressionAttributes::class
        );
    }

    public static function suppressionConditionThreshold(): Schema
    {
        if (isset(self::$SuppressionConditionThreshold)) {
            return self::$SuppressionConditionThreshold;
        }

        return self::$SuppressionConditionThreshold = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionConditionThreshold',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressionConditionThreshold$ConditionThresholdEnabled', type: ShapeType::Enum, memberName: 'ConditionThresholdEnabled', memberIndex: 0, traits: [14 => true], targetClass: FeatureStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#SuppressionConditionThreshold$OverallConfidenceThreshold', type: ShapeType::Structure, memberName: 'OverallConfidenceThreshold', memberIndex: 1, members: self::suppressionConfidenceThreshold()->getMembers(), targetClass: SuppressionConfidenceThreshold::class)
            ],
            targetClass: SuppressionConditionThreshold::class
        );
    }

    public static function suppressionConfidenceThreshold(): Schema
    {
        if (isset(self::$SuppressionConfidenceThreshold)) {
            return self::$SuppressionConfidenceThreshold;
        }

        return self::$SuppressionConfidenceThreshold = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionConfidenceThreshold',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressionConfidenceThreshold$ConfidenceVerdictThreshold', type: ShapeType::Enum, memberName: 'ConfidenceVerdictThreshold', memberIndex: 0, traits: [14 => true], targetClass: SuppressionConfidenceVerdictThreshold::class)
            ],
            targetClass: SuppressionConfidenceThreshold::class
        );
    }

    public static function suppressionListDestination(): Schema
    {
        if (isset(self::$SuppressionListDestination)) {
            return self::$SuppressionListDestination;
        }

        return self::$SuppressionListDestination = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionListDestination',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressionListDestination$SuppressionListImportAction', type: ShapeType::Enum, memberName: 'SuppressionListImportAction', memberIndex: 0, traits: [14 => true], targetClass: SuppressionListImportAction::class)
            ],
            targetClass: SuppressionListDestination::class
        );
    }

    public static function suppressionOptions(): Schema
    {
        if (isset(self::$SuppressionOptions)) {
            return self::$SuppressionOptions;
        }

        return self::$SuppressionOptions = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)),
                new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$SuppressionScope', type: ShapeType::Enum, memberName: 'SuppressionScope', memberIndex: 1, targetClass: SuppressionListScope::class),
                new Schema(id: 'com.amazonaws.sesv2#SuppressionOptions$ValidationOptions', type: ShapeType::Structure, memberName: 'ValidationOptions', memberIndex: 2, members: [new Schema(id: 'com.amazonaws.sesv2#SuppressionValidationOptions$ConditionThreshold', type: ShapeType::Structure, memberName: 'ConditionThreshold', memberIndex: 0, traits: [14 => true], targetClass: SuppressionConditionThreshold::class)], targetClass: SuppressionValidationOptions::class)
            ],
            targetClass: SuppressionOptions::class
        );
    }

    public static function suppressionValidationAttributes(): Schema
    {
        if (isset(self::$SuppressionValidationAttributes)) {
            return self::$SuppressionValidationAttributes;
        }

        return self::$SuppressionValidationAttributes = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionValidationAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressionValidationAttributes$ConditionThreshold', type: ShapeType::Structure, memberName: 'ConditionThreshold', memberIndex: 0, members: self::suppressionConditionThreshold()->getMembers(), traits: [14 => true], targetClass: SuppressionConditionThreshold::class)
            ],
            targetClass: SuppressionValidationAttributes::class
        );
    }

    public static function suppressionValidationOptions(): Schema
    {
        if (isset(self::$SuppressionValidationOptions)) {
            return self::$SuppressionValidationOptions;
        }

        return self::$SuppressionValidationOptions = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionValidationOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SuppressionValidationOptions$ConditionThreshold', type: ShapeType::Structure, memberName: 'ConditionThreshold', memberIndex: 0, members: self::suppressionConditionThreshold()->getMembers(), traits: [14 => true], targetClass: SuppressionConditionThreshold::class)
            ],
            targetClass: SuppressionValidationOptions::class
        );
    }

    public static function tag(): Schema
    {
        if (isset(self::$Tag)) {
            return self::$Tag;
        }

        return self::$Tag = new Schema(
            id: 'com.amazonaws.sesv2#Tag',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Tag$Key', type: ShapeType::String_, memberName: 'Key', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#Tag$Value', type: ShapeType::String_, memberName: 'Value', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: Tag::class
        );
    }

    public static function tagResourceRequest(): Schema
    {
        if (isset(self::$TagResourceRequest)) {
            return self::$TagResourceRequest;
        }

        return self::$TagResourceRequest = new Schema(
            id: 'com.amazonaws.sesv2#TagResourceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TagResourceRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#TagResourceRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
            ],
            targetClass: TagResourceRequest::class
        );
    }

    public static function tagResourceResponse(): Schema
    {
        if (isset(self::$TagResourceResponse)) {
            return self::$TagResourceResponse;
        }

        return self::$TagResourceResponse = new Schema(
            id: 'com.amazonaws.sesv2#TagResourceResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: TagResourceResponse::class
        );
    }

    public static function template(): Schema
    {
        if (isset(self::$Template)) {
            return self::$Template;
        }

        return self::$Template = new Schema(
            id: 'com.amazonaws.sesv2#Template',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Template$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#Template$TemplateArn', type: ShapeType::String_, memberName: 'TemplateArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#Template$TemplateContent', type: ShapeType::Structure, memberName: 'TemplateContent', memberIndex: 2, members: self::emailTemplateContent()->getMembers(), targetClass: EmailTemplateContent::class),
                new Schema(id: 'com.amazonaws.sesv2#Template$TemplateData', type: ShapeType::String_, memberName: 'TemplateData', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#Template$Headers', type: ShapeType::List_, memberName: 'Headers', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#MessageHeaderList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#MessageHeaderList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::messageHeader()->getMembers(), targetClass: MessageHeader::class)),
                new Schema(id: 'com.amazonaws.sesv2#Template$Attachments', type: ShapeType::List_, memberName: 'Attachments', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#AttachmentList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#AttachmentList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::attachment()->getMembers(), targetClass: Attachment::class))
            ],
            targetClass: Template::class
        );
    }

    public static function tenant(): Schema
    {
        if (isset(self::$Tenant)) {
            return self::$Tenant;
        }

        return self::$Tenant = new Schema(
            id: 'com.amazonaws.sesv2#Tenant',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Tenant$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#Tenant$TenantId', type: ShapeType::String_, memberName: 'TenantId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#Tenant$TenantArn', type: ShapeType::String_, memberName: 'TenantArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#Tenant$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#Tenant$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sesv2#Tenant$SendingStatus', type: ShapeType::Enum, memberName: 'SendingStatus', memberIndex: 5, targetClass: SendingStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#Tenant$SuppressionAttributes', type: ShapeType::Structure, memberName: 'SuppressionAttributes', memberIndex: 6, members: self::tenantSuppressionAttributes()->getMembers(), targetClass: TenantSuppressionAttributes::class)
            ],
            targetClass: Tenant::class
        );
    }

    public static function tenantInfo(): Schema
    {
        if (isset(self::$TenantInfo)) {
            return self::$TenantInfo;
        }

        return self::$TenantInfo = new Schema(
            id: 'com.amazonaws.sesv2#TenantInfo',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TenantInfo$TenantName', type: ShapeType::String_, memberName: 'TenantName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#TenantInfo$TenantId', type: ShapeType::String_, memberName: 'TenantId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#TenantInfo$TenantArn', type: ShapeType::String_, memberName: 'TenantArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#TenantInfo$CreatedTimestamp', type: ShapeType::Timestamp, memberName: 'CreatedTimestamp', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#TenantInfo$SendingStatus', type: ShapeType::Enum, memberName: 'SendingStatus', memberIndex: 4, targetClass: SendingStatus::class)
            ],
            targetClass: TenantInfo::class
        );
    }

    public static function tenantResource(): Schema
    {
        if (isset(self::$TenantResource)) {
            return self::$TenantResource;
        }

        return self::$TenantResource = new Schema(
            id: 'com.amazonaws.sesv2#TenantResource',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TenantResource$ResourceType', type: ShapeType::Enum, memberName: 'ResourceType', memberIndex: 0, targetClass: ResourceType::class),
                new Schema(id: 'com.amazonaws.sesv2#TenantResource$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 1)
            ],
            targetClass: TenantResource::class
        );
    }

    public static function tenantSuppressionAttributes(): Schema
    {
        if (isset(self::$TenantSuppressionAttributes)) {
            return self::$TenantSuppressionAttributes;
        }

        return self::$TenantSuppressionAttributes = new Schema(
            id: 'com.amazonaws.sesv2#TenantSuppressionAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TenantSuppressionAttributes$SuppressedReasons', type: ShapeType::List_, memberName: 'SuppressedReasons', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#SuppressionListReasons$member'] ??= new Schema(id: 'com.amazonaws.sesv2#SuppressionListReasons$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: SuppressionListReason::class)),
                new Schema(id: 'com.amazonaws.sesv2#TenantSuppressionAttributes$SuppressionScope', type: ShapeType::Enum, memberName: 'SuppressionScope', memberIndex: 1, targetClass: SuppressionListScope::class)
            ],
            targetClass: TenantSuppressionAttributes::class
        );
    }

    public static function testRenderEmailTemplateRequest(): Schema
    {
        if (isset(self::$TestRenderEmailTemplateRequest)) {
            return self::$TestRenderEmailTemplateRequest;
        }

        return self::$TestRenderEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#TestRenderEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TestRenderEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#TestRenderEmailTemplateRequest$TemplateData', type: ShapeType::String_, memberName: 'TemplateData', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: TestRenderEmailTemplateRequest::class
        );
    }

    public static function testRenderEmailTemplateResponse(): Schema
    {
        if (isset(self::$TestRenderEmailTemplateResponse)) {
            return self::$TestRenderEmailTemplateResponse;
        }

        return self::$TestRenderEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#TestRenderEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TestRenderEmailTemplateResponse$RenderedTemplate', type: ShapeType::String_, memberName: 'RenderedTemplate', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: TestRenderEmailTemplateResponse::class
        );
    }

    public static function tooManyRequestsException(): Schema
    {
        if (isset(self::$TooManyRequestsException)) {
            return self::$TooManyRequestsException;
        }

        return self::$TooManyRequestsException = new Schema(
            id: 'com.amazonaws.sesv2#TooManyRequestsException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TooManyRequestsException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: TooManyRequestsException::class
        );
    }

    public static function topic(): Schema
    {
        if (isset(self::$Topic)) {
            return self::$Topic;
        }

        return self::$Topic = new Schema(
            id: 'com.amazonaws.sesv2#Topic',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#Topic$TopicName', type: ShapeType::String_, memberName: 'TopicName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#Topic$DisplayName', type: ShapeType::String_, memberName: 'DisplayName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#Topic$DefaultSubscriptionStatus', type: ShapeType::Enum, memberName: 'DefaultSubscriptionStatus', memberIndex: 2, traits: [14 => true], targetClass: SubscriptionStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#Topic$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#Topic$SubscriptionManagement', type: ShapeType::Enum, memberName: 'SubscriptionManagement', memberIndex: 4, targetClass: FeatureStatus::class)
            ],
            targetClass: Topic::class
        );
    }

    public static function topicFilter(): Schema
    {
        if (isset(self::$TopicFilter)) {
            return self::$TopicFilter;
        }

        return self::$TopicFilter = new Schema(
            id: 'com.amazonaws.sesv2#TopicFilter',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TopicFilter$UseDefaultIfPreferenceUnavailable', type: ShapeType::Boolean, memberName: 'UseDefaultIfPreferenceUnavailable', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#TopicFilter$TopicName', type: ShapeType::String_, memberName: 'TopicName', memberIndex: 1)
            ],
            targetClass: TopicFilter::class
        );
    }

    public static function topicPreference(): Schema
    {
        if (isset(self::$TopicPreference)) {
            return self::$TopicPreference;
        }

        return self::$TopicPreference = new Schema(
            id: 'com.amazonaws.sesv2#TopicPreference',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TopicPreference$TopicName', type: ShapeType::String_, memberName: 'TopicName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#TopicPreference$SubscriptionStatus', type: ShapeType::Enum, memberName: 'SubscriptionStatus', memberIndex: 1, traits: [14 => true], targetClass: SubscriptionStatus::class)
            ],
            targetClass: TopicPreference::class
        );
    }

    public static function trackingConfigurationOverrides(): Schema
    {
        if (isset(self::$TrackingConfigurationOverrides)) {
            return self::$TrackingConfigurationOverrides;
        }

        return self::$TrackingConfigurationOverrides = new Schema(
            id: 'com.amazonaws.sesv2#TrackingConfigurationOverrides',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TrackingConfigurationOverrides$OpenTrackingEnabled', type: ShapeType::Enum, memberName: 'OpenTrackingEnabled', memberIndex: 0, targetClass: FeatureStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#TrackingConfigurationOverrides$ClickTrackingEnabled', type: ShapeType::Enum, memberName: 'ClickTrackingEnabled', memberIndex: 1, targetClass: FeatureStatus::class)
            ],
            targetClass: TrackingConfigurationOverrides::class
        );
    }

    public static function trackingOptions(): Schema
    {
        if (isset(self::$TrackingOptions)) {
            return self::$TrackingOptions;
        }

        return self::$TrackingOptions = new Schema(
            id: 'com.amazonaws.sesv2#TrackingOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#TrackingOptions$CustomRedirectDomain', type: ShapeType::String_, memberName: 'CustomRedirectDomain', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#TrackingOptions$HttpsPolicy', type: ShapeType::Enum, memberName: 'HttpsPolicy', memberIndex: 1, targetClass: HttpsPolicy::class),
                new Schema(id: 'com.amazonaws.sesv2#TrackingOptions$MessageThreading', type: ShapeType::Structure, memberName: 'MessageThreading', memberIndex: 2, members: self::messageThreading()->getMembers(), targetClass: MessageThreading::class)
            ],
            targetClass: TrackingOptions::class
        );
    }

    public static function untagResourceRequest(): Schema
    {
        if (isset(self::$UntagResourceRequest)) {
            return self::$UntagResourceRequest;
        }

        return self::$UntagResourceRequest = new Schema(
            id: 'com.amazonaws.sesv2#UntagResourceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UntagResourceRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [9 => 'ResourceArn', 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UntagResourceRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TagKeyList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TagKeyList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [9 => 'TagKeys', 14 => true])
            ],
            targetClass: UntagResourceRequest::class
        );
    }

    public static function untagResourceResponse(): Schema
    {
        if (isset(self::$UntagResourceResponse)) {
            return self::$UntagResourceResponse;
        }

        return self::$UntagResourceResponse = new Schema(
            id: 'com.amazonaws.sesv2#UntagResourceResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UntagResourceResponse::class
        );
    }

    public static function updateConfigurationSetEventDestinationRequest(): Schema
    {
        if (isset(self::$UpdateConfigurationSetEventDestinationRequest)) {
            return self::$UpdateConfigurationSetEventDestinationRequest;
        }

        return self::$UpdateConfigurationSetEventDestinationRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateConfigurationSetEventDestinationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateConfigurationSetEventDestinationRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateConfigurationSetEventDestinationRequest$EventDestinationName', type: ShapeType::String_, memberName: 'EventDestinationName', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateConfigurationSetEventDestinationRequest$EventDestination', type: ShapeType::Structure, memberName: 'EventDestination', memberIndex: 2, members: self::eventDestinationDefinition()->getMembers(), traits: [14 => true], targetClass: EventDestinationDefinition::class)
            ],
            targetClass: UpdateConfigurationSetEventDestinationRequest::class
        );
    }

    public static function updateConfigurationSetEventDestinationResponse(): Schema
    {
        if (isset(self::$UpdateConfigurationSetEventDestinationResponse)) {
            return self::$UpdateConfigurationSetEventDestinationResponse;
        }

        return self::$UpdateConfigurationSetEventDestinationResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateConfigurationSetEventDestinationResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateConfigurationSetEventDestinationResponse::class
        );
    }

    public static function updateConfigurationSetRequest(): Schema
    {
        if (isset(self::$UpdateConfigurationSetRequest)) {
            return self::$UpdateConfigurationSetRequest;
        }

        return self::$UpdateConfigurationSetRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateConfigurationSetRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateConfigurationSetRequest$ConfigurationSetName', type: ShapeType::String_, memberName: 'ConfigurationSetName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateConfigurationSetRequest$MessageSecurityOptions', type: ShapeType::Structure, memberName: 'MessageSecurityOptions', memberIndex: 1, members: [new Schema(id: 'com.amazonaws.sesv2#MessageSecurityOptions$SigningScheme', type: ShapeType::Union, memberName: 'SigningScheme', memberIndex: 0, targetClass: SigningScheme::class)], targetClass: MessageSecurityOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#UpdateConfigurationSetRequest$TrackingOptions', type: ShapeType::Structure, memberName: 'TrackingOptions', memberIndex: 2, members: self::trackingOptions()->getMembers(), targetClass: TrackingOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#UpdateConfigurationSetRequest$ContactListOptions', type: ShapeType::Union, memberName: 'ContactListOptions', memberIndex: 3, members: [new Schema(id: 'com.amazonaws.sesv2#ContactListOptions$NoContactListOptions', type: ShapeType::Structure, memberName: 'NoContactListOptions', memberIndex: 0, targetClass: NoContactListOptions::class), new Schema(id: 'com.amazonaws.sesv2#ContactListOptions$ListManagementOptions', type: ShapeType::Structure, memberName: 'ListManagementOptions', memberIndex: 1, targetClass: ConfigurationSetListManagementOptions::class)], targetClass: ContactListOptions::class)
            ],
            targetClass: UpdateConfigurationSetRequest::class
        );
    }

    public static function updateConfigurationSetResponse(): Schema
    {
        if (isset(self::$UpdateConfigurationSetResponse)) {
            return self::$UpdateConfigurationSetResponse;
        }

        return self::$UpdateConfigurationSetResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateConfigurationSetResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateConfigurationSetResponse::class
        );
    }

    public static function updateContactListRequest(): Schema
    {
        if (isset(self::$UpdateContactListRequest)) {
            return self::$UpdateContactListRequest;
        }

        return self::$UpdateContactListRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateContactListRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactListRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactListRequest$Topics', type: ShapeType::List_, memberName: 'Topics', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#Topics$member'] ??= new Schema(id: 'com.amazonaws.sesv2#Topics$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::topic()->getMembers(), targetClass: Topic::class)),
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactListRequest$Description', type: ShapeType::String_, memberName: 'Description', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactListRequest$AttributesSchema', type: ShapeType::Map, memberName: 'AttributesSchema', memberIndex: 3, mapKey: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributesSchema$key'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributesSchema$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sesv2#ContactAttributesSchema$value'] ??= new Schema(id: 'com.amazonaws.sesv2#ContactAttributesSchema$value', type: ShapeType::Enum, memberName: 'value', memberIndex: 1, targetClass: ContactAttributeType::class))
            ],
            targetClass: UpdateContactListRequest::class
        );
    }

    public static function updateContactListResponse(): Schema
    {
        if (isset(self::$UpdateContactListResponse)) {
            return self::$UpdateContactListResponse;
        }

        return self::$UpdateContactListResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateContactListResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateContactListResponse::class
        );
    }

    public static function updateContactRequest(): Schema
    {
        if (isset(self::$UpdateContactRequest)) {
            return self::$UpdateContactRequest;
        }

        return self::$UpdateContactRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateContactRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactRequest$ContactListName', type: ShapeType::String_, memberName: 'ContactListName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactRequest$EmailAddress', type: ShapeType::String_, memberName: 'EmailAddress', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactRequest$TopicPreferences', type: ShapeType::List_, memberName: 'TopicPreferences', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sesv2#TopicPreferenceList$member'] ??= new Schema(id: 'com.amazonaws.sesv2#TopicPreferenceList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::topicPreference()->getMembers(), targetClass: TopicPreference::class)),
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactRequest$UnsubscribeAll', type: ShapeType::Boolean, memberName: 'UnsubscribeAll', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactRequest$AttributesData', type: ShapeType::String_, memberName: 'AttributesData', memberIndex: 4, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateContactRequest$DefaultSubscriptionStatus', type: ShapeType::Enum, memberName: 'DefaultSubscriptionStatus', memberIndex: 5, targetClass: DefaultContactSubscriptionStatus::class)
            ],
            targetClass: UpdateContactRequest::class
        );
    }

    public static function updateContactResponse(): Schema
    {
        if (isset(self::$UpdateContactResponse)) {
            return self::$UpdateContactResponse;
        }

        return self::$UpdateContactResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateContactResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateContactResponse::class
        );
    }

    public static function updateCustomVerificationEmailTemplateRequest(): Schema
    {
        if (isset(self::$UpdateCustomVerificationEmailTemplateRequest)) {
            return self::$UpdateCustomVerificationEmailTemplateRequest;
        }

        return self::$UpdateCustomVerificationEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateCustomVerificationEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateCustomVerificationEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateCustomVerificationEmailTemplateRequest$FromEmailAddress', type: ShapeType::String_, memberName: 'FromEmailAddress', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateCustomVerificationEmailTemplateRequest$TemplateSubject', type: ShapeType::String_, memberName: 'TemplateSubject', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateCustomVerificationEmailTemplateRequest$TemplateContent', type: ShapeType::String_, memberName: 'TemplateContent', memberIndex: 3, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateCustomVerificationEmailTemplateRequest$SuccessRedirectionURL', type: ShapeType::String_, memberName: 'SuccessRedirectionURL', memberIndex: 4, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateCustomVerificationEmailTemplateRequest$FailureRedirectionURL', type: ShapeType::String_, memberName: 'FailureRedirectionURL', memberIndex: 5, traits: [14 => true])
            ],
            targetClass: UpdateCustomVerificationEmailTemplateRequest::class
        );
    }

    public static function updateCustomVerificationEmailTemplateResponse(): Schema
    {
        if (isset(self::$UpdateCustomVerificationEmailTemplateResponse)) {
            return self::$UpdateCustomVerificationEmailTemplateResponse;
        }

        return self::$UpdateCustomVerificationEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateCustomVerificationEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateCustomVerificationEmailTemplateResponse::class
        );
    }

    public static function updateEmailIdentityPolicyRequest(): Schema
    {
        if (isset(self::$UpdateEmailIdentityPolicyRequest)) {
            return self::$UpdateEmailIdentityPolicyRequest;
        }

        return self::$UpdateEmailIdentityPolicyRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateEmailIdentityPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateEmailIdentityPolicyRequest$EmailIdentity', type: ShapeType::String_, memberName: 'EmailIdentity', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateEmailIdentityPolicyRequest$PolicyName', type: ShapeType::String_, memberName: 'PolicyName', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateEmailIdentityPolicyRequest$Policy', type: ShapeType::String_, memberName: 'Policy', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: UpdateEmailIdentityPolicyRequest::class
        );
    }

    public static function updateEmailIdentityPolicyResponse(): Schema
    {
        if (isset(self::$UpdateEmailIdentityPolicyResponse)) {
            return self::$UpdateEmailIdentityPolicyResponse;
        }

        return self::$UpdateEmailIdentityPolicyResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateEmailIdentityPolicyResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateEmailIdentityPolicyResponse::class
        );
    }

    public static function updateEmailTemplateRequest(): Schema
    {
        if (isset(self::$UpdateEmailTemplateRequest)) {
            return self::$UpdateEmailTemplateRequest;
        }

        return self::$UpdateEmailTemplateRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateEmailTemplateRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateEmailTemplateRequest$TemplateName', type: ShapeType::String_, memberName: 'TemplateName', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateEmailTemplateRequest$TemplateContent', type: ShapeType::Structure, memberName: 'TemplateContent', memberIndex: 1, members: self::emailTemplateContent()->getMembers(), traits: [14 => true], targetClass: EmailTemplateContent::class)
            ],
            targetClass: UpdateEmailTemplateRequest::class
        );
    }

    public static function updateEmailTemplateResponse(): Schema
    {
        if (isset(self::$UpdateEmailTemplateResponse)) {
            return self::$UpdateEmailTemplateResponse;
        }

        return self::$UpdateEmailTemplateResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateEmailTemplateResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateEmailTemplateResponse::class
        );
    }

    public static function updateRecommendationRequest(): Schema
    {
        if (isset(self::$UpdateRecommendationRequest)) {
            return self::$UpdateRecommendationRequest;
        }

        return self::$UpdateRecommendationRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateRecommendationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateRecommendationRequest$RecommendationId', type: ShapeType::String_, memberName: 'RecommendationId', memberIndex: 0, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateRecommendationRequest$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, targetClass: RecommendationDecision::class)
            ],
            targetClass: UpdateRecommendationRequest::class
        );
    }

    public static function updateRecommendationResponse(): Schema
    {
        if (isset(self::$UpdateRecommendationResponse)) {
            return self::$UpdateRecommendationResponse;
        }

        return self::$UpdateRecommendationResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateRecommendationResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateRecommendationResponse::class
        );
    }

    public static function updateReputationEntityCustomerManagedStatusRequest(): Schema
    {
        if (isset(self::$UpdateReputationEntityCustomerManagedStatusRequest)) {
            return self::$UpdateReputationEntityCustomerManagedStatusRequest;
        }

        return self::$UpdateReputationEntityCustomerManagedStatusRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateReputationEntityCustomerManagedStatusRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateReputationEntityCustomerManagedStatusRequest$ReputationEntityType', type: ShapeType::Enum, memberName: 'ReputationEntityType', memberIndex: 0, traits: [6 => true, 14 => true], targetClass: ReputationEntityType::class),
                new Schema(id: 'com.amazonaws.sesv2#UpdateReputationEntityCustomerManagedStatusRequest$ReputationEntityReference', type: ShapeType::String_, memberName: 'ReputationEntityReference', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateReputationEntityCustomerManagedStatusRequest$SendingStatus', type: ShapeType::Enum, memberName: 'SendingStatus', memberIndex: 2, traits: [14 => true], targetClass: SendingStatus::class)
            ],
            targetClass: UpdateReputationEntityCustomerManagedStatusRequest::class
        );
    }

    public static function updateReputationEntityCustomerManagedStatusResponse(): Schema
    {
        if (isset(self::$UpdateReputationEntityCustomerManagedStatusResponse)) {
            return self::$UpdateReputationEntityCustomerManagedStatusResponse;
        }

        return self::$UpdateReputationEntityCustomerManagedStatusResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateReputationEntityCustomerManagedStatusResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateReputationEntityCustomerManagedStatusResponse::class
        );
    }

    public static function updateReputationEntityPolicyRequest(): Schema
    {
        if (isset(self::$UpdateReputationEntityPolicyRequest)) {
            return self::$UpdateReputationEntityPolicyRequest;
        }

        return self::$UpdateReputationEntityPolicyRequest = new Schema(
            id: 'com.amazonaws.sesv2#UpdateReputationEntityPolicyRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#UpdateReputationEntityPolicyRequest$ReputationEntityType', type: ShapeType::Enum, memberName: 'ReputationEntityType', memberIndex: 0, traits: [6 => true, 14 => true], targetClass: ReputationEntityType::class),
                new Schema(id: 'com.amazonaws.sesv2#UpdateReputationEntityPolicyRequest$ReputationEntityReference', type: ShapeType::String_, memberName: 'ReputationEntityReference', memberIndex: 1, traits: [6 => true, 14 => true]),
                new Schema(id: 'com.amazonaws.sesv2#UpdateReputationEntityPolicyRequest$ReputationEntityPolicy', type: ShapeType::String_, memberName: 'ReputationEntityPolicy', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: UpdateReputationEntityPolicyRequest::class
        );
    }

    public static function updateReputationEntityPolicyResponse(): Schema
    {
        if (isset(self::$UpdateReputationEntityPolicyResponse)) {
            return self::$UpdateReputationEntityPolicyResponse;
        }

        return self::$UpdateReputationEntityPolicyResponse = new Schema(
            id: 'com.amazonaws.sesv2#UpdateReputationEntityPolicyResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UpdateReputationEntityPolicyResponse::class
        );
    }

    public static function vdmAttributes(): Schema
    {
        if (isset(self::$VdmAttributes)) {
            return self::$VdmAttributes;
        }

        return self::$VdmAttributes = new Schema(
            id: 'com.amazonaws.sesv2#VdmAttributes',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#VdmAttributes$VdmEnabled', type: ShapeType::Enum, memberName: 'VdmEnabled', memberIndex: 0, traits: [14 => true], targetClass: FeatureStatus::class),
                new Schema(id: 'com.amazonaws.sesv2#VdmAttributes$DashboardAttributes', type: ShapeType::Structure, memberName: 'DashboardAttributes', memberIndex: 1, members: self::dashboardAttributes()->getMembers(), targetClass: DashboardAttributes::class),
                new Schema(id: 'com.amazonaws.sesv2#VdmAttributes$GuardianAttributes', type: ShapeType::Structure, memberName: 'GuardianAttributes', memberIndex: 2, members: self::guardianAttributes()->getMembers(), targetClass: GuardianAttributes::class)
            ],
            targetClass: VdmAttributes::class
        );
    }

    public static function vdmOptions(): Schema
    {
        if (isset(self::$VdmOptions)) {
            return self::$VdmOptions;
        }

        return self::$VdmOptions = new Schema(
            id: 'com.amazonaws.sesv2#VdmOptions',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#VdmOptions$DashboardOptions', type: ShapeType::Structure, memberName: 'DashboardOptions', memberIndex: 0, members: self::dashboardOptions()->getMembers(), targetClass: DashboardOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#VdmOptions$GuardianOptions', type: ShapeType::Structure, memberName: 'GuardianOptions', memberIndex: 1, members: self::guardianOptions()->getMembers(), targetClass: GuardianOptions::class)
            ],
            targetClass: VdmOptions::class
        );
    }

    public static function verificationInfo(): Schema
    {
        if (isset(self::$VerificationInfo)) {
            return self::$VerificationInfo;
        }

        return self::$VerificationInfo = new Schema(
            id: 'com.amazonaws.sesv2#VerificationInfo',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#VerificationInfo$LastCheckedTimestamp', type: ShapeType::Timestamp, memberName: 'LastCheckedTimestamp', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#VerificationInfo$LastSuccessTimestamp', type: ShapeType::Timestamp, memberName: 'LastSuccessTimestamp', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#VerificationInfo$ErrorType', type: ShapeType::Enum, memberName: 'ErrorType', memberIndex: 2, targetClass: VerificationError::class),
                new Schema(id: 'com.amazonaws.sesv2#VerificationInfo$SOARecord', type: ShapeType::Structure, memberName: 'SOARecord', memberIndex: 3, members: self::sOARecord()->getMembers(), targetClass: SOARecord::class)
            ],
            targetClass: VerificationInfo::class
        );
    }

    public static function volumeStatistics(): Schema
    {
        if (isset(self::$VolumeStatistics)) {
            return self::$VolumeStatistics;
        }

        return self::$VolumeStatistics = new Schema(
            id: 'com.amazonaws.sesv2#VolumeStatistics',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#VolumeStatistics$InboxRawCount', type: ShapeType::Long, memberName: 'InboxRawCount', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sesv2#VolumeStatistics$SpamRawCount', type: ShapeType::Long, memberName: 'SpamRawCount', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sesv2#VolumeStatistics$ProjectedInbox', type: ShapeType::Long, memberName: 'ProjectedInbox', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sesv2#VolumeStatistics$ProjectedSpam', type: ShapeType::Long, memberName: 'ProjectedSpam', memberIndex: 3)
            ],
            targetClass: VolumeStatistics::class
        );
    }

    public static function contactAttributeExpression(): Schema
    {
        if (isset(self::$ContactAttributeExpression)) {
            return self::$ContactAttributeExpression;
        }

        return self::$ContactAttributeExpression = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeExpression',
            type: ShapeType::Union,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$StringExpression', type: ShapeType::Structure, memberName: 'StringExpression', memberIndex: 0, members: self::contactAttributeStringExpression()->getMembers(), targetClass: ContactAttributeStringExpression::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$NumberExpression', type: ShapeType::Structure, memberName: 'NumberExpression', memberIndex: 1, members: self::contactAttributeNumberExpression()->getMembers(), targetClass: ContactAttributeNumberExpression::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$BooleanExpression', type: ShapeType::Structure, memberName: 'BooleanExpression', memberIndex: 2, members: self::contactAttributeBooleanExpression()->getMembers(), targetClass: ContactAttributeBooleanExpression::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$DateExpression', type: ShapeType::Structure, memberName: 'DateExpression', memberIndex: 3, members: self::contactAttributeDateExpression()->getMembers(), targetClass: ContactAttributeDateExpression::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactAttributeExpression$ExistenceExpression', type: ShapeType::Structure, memberName: 'ExistenceExpression', memberIndex: 4, members: self::contactAttributeExistenceExpression()->getMembers(), targetClass: ContactAttributeExistenceExpression::class)
            ],
            targetClass: ContactAttributeExpression::class
        );
    }

    public static function contactListOptions(): Schema
    {
        if (isset(self::$ContactListOptions)) {
            return self::$ContactListOptions;
        }

        return self::$ContactListOptions = new Schema(
            id: 'com.amazonaws.sesv2#ContactListOptions',
            type: ShapeType::Union,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#ContactListOptions$NoContactListOptions', type: ShapeType::Structure, memberName: 'NoContactListOptions', memberIndex: 0, targetClass: NoContactListOptions::class),
                new Schema(id: 'com.amazonaws.sesv2#ContactListOptions$ListManagementOptions', type: ShapeType::Structure, memberName: 'ListManagementOptions', memberIndex: 1, members: self::configurationSetListManagementOptions()->getMembers(), targetClass: ConfigurationSetListManagementOptions::class)
            ],
            targetClass: ContactListOptions::class
        );
    }

    public static function signingScheme(): Schema
    {
        if (isset(self::$SigningScheme)) {
            return self::$SigningScheme;
        }

        return self::$SigningScheme = new Schema(
            id: 'com.amazonaws.sesv2#SigningScheme',
            type: ShapeType::Union,
            members: [
                new Schema(id: 'com.amazonaws.sesv2#SigningScheme$DefaultScheme', type: ShapeType::Structure, memberName: 'DefaultScheme', memberIndex: 0, targetClass: DefaultSigningScheme::class),
                new Schema(id: 'com.amazonaws.sesv2#SigningScheme$SmimeScheme', type: ShapeType::Structure, memberName: 'SmimeScheme', memberIndex: 1, members: self::smimeSigningScheme()->getMembers(), targetClass: SmimeSigningScheme::class)
            ],
            targetClass: SigningScheme::class
        );
    }

    public static function accountSharedPoolDeliveryMode(): Schema
    {
        if (isset(self::$AccountSharedPoolDeliveryMode)) {
            return self::$AccountSharedPoolDeliveryMode;
        }

        return self::$AccountSharedPoolDeliveryMode = new Schema(
            id: 'com.amazonaws.sesv2#AccountSharedPoolDeliveryMode',
            type: ShapeType::Enum,
            targetClass: AccountSharedPoolDeliveryMode::class
        );
    }

    public static function attachmentContentDisposition(): Schema
    {
        if (isset(self::$AttachmentContentDisposition)) {
            return self::$AttachmentContentDisposition;
        }

        return self::$AttachmentContentDisposition = new Schema(
            id: 'com.amazonaws.sesv2#AttachmentContentDisposition',
            type: ShapeType::Enum,
            targetClass: AttachmentContentDisposition::class
        );
    }

    public static function attachmentContentTransferEncoding(): Schema
    {
        if (isset(self::$AttachmentContentTransferEncoding)) {
            return self::$AttachmentContentTransferEncoding;
        }

        return self::$AttachmentContentTransferEncoding = new Schema(
            id: 'com.amazonaws.sesv2#AttachmentContentTransferEncoding',
            type: ShapeType::Enum,
            targetClass: AttachmentContentTransferEncoding::class
        );
    }

    public static function behaviorOnMxFailure(): Schema
    {
        if (isset(self::$BehaviorOnMxFailure)) {
            return self::$BehaviorOnMxFailure;
        }

        return self::$BehaviorOnMxFailure = new Schema(
            id: 'com.amazonaws.sesv2#BehaviorOnMxFailure',
            type: ShapeType::Enum,
            targetClass: BehaviorOnMxFailure::class
        );
    }

    public static function bounceType(): Schema
    {
        if (isset(self::$BounceType)) {
            return self::$BounceType;
        }

        return self::$BounceType = new Schema(
            id: 'com.amazonaws.sesv2#BounceType',
            type: ShapeType::Enum,
            targetClass: BounceType::class
        );
    }

    public static function bulkEmailStatus(): Schema
    {
        if (isset(self::$BulkEmailStatus)) {
            return self::$BulkEmailStatus;
        }

        return self::$BulkEmailStatus = new Schema(
            id: 'com.amazonaws.sesv2#BulkEmailStatus',
            type: ShapeType::Enum,
            targetClass: BulkEmailStatus::class
        );
    }

    public static function configurationSetFilterKey(): Schema
    {
        if (isset(self::$ConfigurationSetFilterKey)) {
            return self::$ConfigurationSetFilterKey;
        }

        return self::$ConfigurationSetFilterKey = new Schema(
            id: 'com.amazonaws.sesv2#ConfigurationSetFilterKey',
            type: ShapeType::Enum,
            targetClass: ConfigurationSetFilterKey::class
        );
    }

    public static function contactAttributeBooleanOperator(): Schema
    {
        if (isset(self::$ContactAttributeBooleanOperator)) {
            return self::$ContactAttributeBooleanOperator;
        }

        return self::$ContactAttributeBooleanOperator = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeBooleanOperator',
            type: ShapeType::Enum,
            targetClass: ContactAttributeBooleanOperator::class
        );
    }

    public static function contactAttributeDateOperator(): Schema
    {
        if (isset(self::$ContactAttributeDateOperator)) {
            return self::$ContactAttributeDateOperator;
        }

        return self::$ContactAttributeDateOperator = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeDateOperator',
            type: ShapeType::Enum,
            targetClass: ContactAttributeDateOperator::class
        );
    }

    public static function contactAttributeExistenceOperator(): Schema
    {
        if (isset(self::$ContactAttributeExistenceOperator)) {
            return self::$ContactAttributeExistenceOperator;
        }

        return self::$ContactAttributeExistenceOperator = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeExistenceOperator',
            type: ShapeType::Enum,
            targetClass: ContactAttributeExistenceOperator::class
        );
    }

    public static function contactAttributeLogicalOperator(): Schema
    {
        if (isset(self::$ContactAttributeLogicalOperator)) {
            return self::$ContactAttributeLogicalOperator;
        }

        return self::$ContactAttributeLogicalOperator = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeLogicalOperator',
            type: ShapeType::Enum,
            targetClass: ContactAttributeLogicalOperator::class
        );
    }

    public static function contactAttributeNumberOperator(): Schema
    {
        if (isset(self::$ContactAttributeNumberOperator)) {
            return self::$ContactAttributeNumberOperator;
        }

        return self::$ContactAttributeNumberOperator = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeNumberOperator',
            type: ShapeType::Enum,
            targetClass: ContactAttributeNumberOperator::class
        );
    }

    public static function contactAttributeStringOperator(): Schema
    {
        if (isset(self::$ContactAttributeStringOperator)) {
            return self::$ContactAttributeStringOperator;
        }

        return self::$ContactAttributeStringOperator = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeStringOperator',
            type: ShapeType::Enum,
            targetClass: ContactAttributeStringOperator::class
        );
    }

    public static function contactAttributeType(): Schema
    {
        if (isset(self::$ContactAttributeType)) {
            return self::$ContactAttributeType;
        }

        return self::$ContactAttributeType = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributeType',
            type: ShapeType::Enum,
            targetClass: ContactAttributeType::class
        );
    }

    public static function contactAttributesSchemaStatus(): Schema
    {
        if (isset(self::$ContactAttributesSchemaStatus)) {
            return self::$ContactAttributesSchemaStatus;
        }

        return self::$ContactAttributesSchemaStatus = new Schema(
            id: 'com.amazonaws.sesv2#ContactAttributesSchemaStatus',
            type: ShapeType::Enum,
            targetClass: ContactAttributesSchemaStatus::class
        );
    }

    public static function contactLanguage(): Schema
    {
        if (isset(self::$ContactLanguage)) {
            return self::$ContactLanguage;
        }

        return self::$ContactLanguage = new Schema(
            id: 'com.amazonaws.sesv2#ContactLanguage',
            type: ShapeType::Enum,
            targetClass: ContactLanguage::class
        );
    }

    public static function contactListImportAction(): Schema
    {
        if (isset(self::$ContactListImportAction)) {
            return self::$ContactListImportAction;
        }

        return self::$ContactListImportAction = new Schema(
            id: 'com.amazonaws.sesv2#ContactListImportAction',
            type: ShapeType::Enum,
            targetClass: ContactListImportAction::class
        );
    }

    public static function dataFormat(): Schema
    {
        if (isset(self::$DataFormat)) {
            return self::$DataFormat;
        }

        return self::$DataFormat = new Schema(
            id: 'com.amazonaws.sesv2#DataFormat',
            type: ShapeType::Enum,
            targetClass: DataFormat::class
        );
    }

    public static function defaultContactSubscriptionStatus(): Schema
    {
        if (isset(self::$DefaultContactSubscriptionStatus)) {
            return self::$DefaultContactSubscriptionStatus;
        }

        return self::$DefaultContactSubscriptionStatus = new Schema(
            id: 'com.amazonaws.sesv2#DefaultContactSubscriptionStatus',
            type: ShapeType::Enum,
            targetClass: DefaultContactSubscriptionStatus::class
        );
    }

    public static function deliverabilityDashboardAccountStatus(): Schema
    {
        if (isset(self::$DeliverabilityDashboardAccountStatus)) {
            return self::$DeliverabilityDashboardAccountStatus;
        }

        return self::$DeliverabilityDashboardAccountStatus = new Schema(
            id: 'com.amazonaws.sesv2#DeliverabilityDashboardAccountStatus',
            type: ShapeType::Enum,
            targetClass: DeliverabilityDashboardAccountStatus::class
        );
    }

    public static function deliverabilityTestStatus(): Schema
    {
        if (isset(self::$DeliverabilityTestStatus)) {
            return self::$DeliverabilityTestStatus;
        }

        return self::$DeliverabilityTestStatus = new Schema(
            id: 'com.amazonaws.sesv2#DeliverabilityTestStatus',
            type: ShapeType::Enum,
            targetClass: DeliverabilityTestStatus::class
        );
    }

    public static function deliveryEventType(): Schema
    {
        if (isset(self::$DeliveryEventType)) {
            return self::$DeliveryEventType;
        }

        return self::$DeliveryEventType = new Schema(
            id: 'com.amazonaws.sesv2#DeliveryEventType',
            type: ShapeType::Enum,
            targetClass: DeliveryEventType::class
        );
    }

    public static function dimensionValueSource(): Schema
    {
        if (isset(self::$DimensionValueSource)) {
            return self::$DimensionValueSource;
        }

        return self::$DimensionValueSource = new Schema(
            id: 'com.amazonaws.sesv2#DimensionValueSource',
            type: ShapeType::Enum,
            targetClass: DimensionValueSource::class
        );
    }

    public static function dkimSigningAttributesOrigin(): Schema
    {
        if (isset(self::$DkimSigningAttributesOrigin)) {
            return self::$DkimSigningAttributesOrigin;
        }

        return self::$DkimSigningAttributesOrigin = new Schema(
            id: 'com.amazonaws.sesv2#DkimSigningAttributesOrigin',
            type: ShapeType::Enum,
            targetClass: DkimSigningAttributesOrigin::class
        );
    }

    public static function dkimSigningKeyLength(): Schema
    {
        if (isset(self::$DkimSigningKeyLength)) {
            return self::$DkimSigningKeyLength;
        }

        return self::$DkimSigningKeyLength = new Schema(
            id: 'com.amazonaws.sesv2#DkimSigningKeyLength',
            type: ShapeType::Enum,
            targetClass: DkimSigningKeyLength::class
        );
    }

    public static function dkimStatus(): Schema
    {
        if (isset(self::$DkimStatus)) {
            return self::$DkimStatus;
        }

        return self::$DkimStatus = new Schema(
            id: 'com.amazonaws.sesv2#DkimStatus',
            type: ShapeType::Enum,
            targetClass: DkimStatus::class
        );
    }

    public static function dnsSetupRecordsOutcome(): Schema
    {
        if (isset(self::$DnsSetupRecordsOutcome)) {
            return self::$DnsSetupRecordsOutcome;
        }

        return self::$DnsSetupRecordsOutcome = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupRecordsOutcome',
            type: ShapeType::Enum,
            targetClass: DnsSetupRecordsOutcome::class
        );
    }

    public static function dnsSetupSkipReason(): Schema
    {
        if (isset(self::$DnsSetupSkipReason)) {
            return self::$DnsSetupSkipReason;
        }

        return self::$DnsSetupSkipReason = new Schema(
            id: 'com.amazonaws.sesv2#DnsSetupSkipReason',
            type: ShapeType::Enum,
            targetClass: DnsSetupSkipReason::class
        );
    }

    public static function emailAddressInsightsConfidenceVerdict(): Schema
    {
        if (isset(self::$EmailAddressInsightsConfidenceVerdict)) {
            return self::$EmailAddressInsightsConfidenceVerdict;
        }

        return self::$EmailAddressInsightsConfidenceVerdict = new Schema(
            id: 'com.amazonaws.sesv2#EmailAddressInsightsConfidenceVerdict',
            type: ShapeType::Enum,
            targetClass: EmailAddressInsightsConfidenceVerdict::class
        );
    }

    public static function emailAddressValidationConfidenceVerdictThreshold(): Schema
    {
        if (isset(self::$EmailAddressValidationConfidenceVerdictThreshold)) {
            return self::$EmailAddressValidationConfidenceVerdictThreshold;
        }

        return self::$EmailAddressValidationConfidenceVerdictThreshold = new Schema(
            id: 'com.amazonaws.sesv2#EmailAddressValidationConfidenceVerdictThreshold',
            type: ShapeType::Enum,
            targetClass: EmailAddressValidationConfidenceVerdictThreshold::class
        );
    }

    public static function engagementEventType(): Schema
    {
        if (isset(self::$EngagementEventType)) {
            return self::$EngagementEventType;
        }

        return self::$EngagementEventType = new Schema(
            id: 'com.amazonaws.sesv2#EngagementEventType',
            type: ShapeType::Enum,
            targetClass: EngagementEventType::class
        );
    }

    public static function eventType(): Schema
    {
        if (isset(self::$EventType)) {
            return self::$EventType;
        }

        return self::$EventType = new Schema(
            id: 'com.amazonaws.sesv2#EventType',
            type: ShapeType::Enum,
            targetClass: EventType::class
        );
    }

    public static function exportSourceType(): Schema
    {
        if (isset(self::$ExportSourceType)) {
            return self::$ExportSourceType;
        }

        return self::$ExportSourceType = new Schema(
            id: 'com.amazonaws.sesv2#ExportSourceType',
            type: ShapeType::Enum,
            targetClass: ExportSourceType::class
        );
    }

    public static function featureStatus(): Schema
    {
        if (isset(self::$FeatureStatus)) {
            return self::$FeatureStatus;
        }

        return self::$FeatureStatus = new Schema(
            id: 'com.amazonaws.sesv2#FeatureStatus',
            type: ShapeType::Enum,
            targetClass: FeatureStatus::class
        );
    }

    public static function healthStatus(): Schema
    {
        if (isset(self::$HealthStatus)) {
            return self::$HealthStatus;
        }

        return self::$HealthStatus = new Schema(
            id: 'com.amazonaws.sesv2#HealthStatus',
            type: ShapeType::Enum,
            targetClass: HealthStatus::class
        );
    }

    public static function healthStatusReason(): Schema
    {
        if (isset(self::$HealthStatusReason)) {
            return self::$HealthStatusReason;
        }

        return self::$HealthStatusReason = new Schema(
            id: 'com.amazonaws.sesv2#HealthStatusReason',
            type: ShapeType::Enum,
            targetClass: HealthStatusReason::class
        );
    }

    public static function healthVitalName(): Schema
    {
        if (isset(self::$HealthVitalName)) {
            return self::$HealthVitalName;
        }

        return self::$HealthVitalName = new Schema(
            id: 'com.amazonaws.sesv2#HealthVitalName',
            type: ShapeType::Enum,
            targetClass: HealthVitalName::class
        );
    }

    public static function httpsPolicy(): Schema
    {
        if (isset(self::$HttpsPolicy)) {
            return self::$HttpsPolicy;
        }

        return self::$HttpsPolicy = new Schema(
            id: 'com.amazonaws.sesv2#HttpsPolicy',
            type: ShapeType::Enum,
            targetClass: HttpsPolicy::class
        );
    }

    public static function identityCertificateStatus(): Schema
    {
        if (isset(self::$IdentityCertificateStatus)) {
            return self::$IdentityCertificateStatus;
        }

        return self::$IdentityCertificateStatus = new Schema(
            id: 'com.amazonaws.sesv2#IdentityCertificateStatus',
            type: ShapeType::Enum,
            targetClass: IdentityCertificateStatus::class
        );
    }

    public static function identityFilterKey(): Schema
    {
        if (isset(self::$IdentityFilterKey)) {
            return self::$IdentityFilterKey;
        }

        return self::$IdentityFilterKey = new Schema(
            id: 'com.amazonaws.sesv2#IdentityFilterKey',
            type: ShapeType::Enum,
            targetClass: IdentityFilterKey::class
        );
    }

    public static function identityType(): Schema
    {
        if (isset(self::$IdentityType)) {
            return self::$IdentityType;
        }

        return self::$IdentityType = new Schema(
            id: 'com.amazonaws.sesv2#IdentityType',
            type: ShapeType::Enum,
            targetClass: IdentityType::class
        );
    }

    public static function importDestinationType(): Schema
    {
        if (isset(self::$ImportDestinationType)) {
            return self::$ImportDestinationType;
        }

        return self::$ImportDestinationType = new Schema(
            id: 'com.amazonaws.sesv2#ImportDestinationType',
            type: ShapeType::Enum,
            targetClass: ImportDestinationType::class
        );
    }

    public static function jobStatus(): Schema
    {
        if (isset(self::$JobStatus)) {
            return self::$JobStatus;
        }

        return self::$JobStatus = new Schema(
            id: 'com.amazonaws.sesv2#JobStatus',
            type: ShapeType::Enum,
            targetClass: JobStatus::class
        );
    }

    public static function listRecommendationsFilterKey(): Schema
    {
        if (isset(self::$ListRecommendationsFilterKey)) {
            return self::$ListRecommendationsFilterKey;
        }

        return self::$ListRecommendationsFilterKey = new Schema(
            id: 'com.amazonaws.sesv2#ListRecommendationsFilterKey',
            type: ShapeType::Enum,
            targetClass: ListRecommendationsFilterKey::class
        );
    }

    public static function listTenantResourcesFilterKey(): Schema
    {
        if (isset(self::$ListTenantResourcesFilterKey)) {
            return self::$ListTenantResourcesFilterKey;
        }

        return self::$ListTenantResourcesFilterKey = new Schema(
            id: 'com.amazonaws.sesv2#ListTenantResourcesFilterKey',
            type: ShapeType::Enum,
            targetClass: ListTenantResourcesFilterKey::class
        );
    }

    public static function listTenantsFilterKey(): Schema
    {
        if (isset(self::$ListTenantsFilterKey)) {
            return self::$ListTenantsFilterKey;
        }

        return self::$ListTenantsFilterKey = new Schema(
            id: 'com.amazonaws.sesv2#ListTenantsFilterKey',
            type: ShapeType::Enum,
            targetClass: ListTenantsFilterKey::class
        );
    }

    public static function mailFromDomainStatus(): Schema
    {
        if (isset(self::$MailFromDomainStatus)) {
            return self::$MailFromDomainStatus;
        }

        return self::$MailFromDomainStatus = new Schema(
            id: 'com.amazonaws.sesv2#MailFromDomainStatus',
            type: ShapeType::Enum,
            targetClass: MailFromDomainStatus::class
        );
    }

    public static function mailType(): Schema
    {
        if (isset(self::$MailType)) {
            return self::$MailType;
        }

        return self::$MailType = new Schema(
            id: 'com.amazonaws.sesv2#MailType',
            type: ShapeType::Enum,
            targetClass: MailType::class
        );
    }

    public static function metric(): Schema
    {
        if (isset(self::$Metric)) {
            return self::$Metric;
        }

        return self::$Metric = new Schema(
            id: 'com.amazonaws.sesv2#Metric',
            type: ShapeType::Enum,
            targetClass: Metric::class
        );
    }

    public static function metricAggregation(): Schema
    {
        if (isset(self::$MetricAggregation)) {
            return self::$MetricAggregation;
        }

        return self::$MetricAggregation = new Schema(
            id: 'com.amazonaws.sesv2#MetricAggregation',
            type: ShapeType::Enum,
            targetClass: MetricAggregation::class
        );
    }

    public static function metricDimensionName(): Schema
    {
        if (isset(self::$MetricDimensionName)) {
            return self::$MetricDimensionName;
        }

        return self::$MetricDimensionName = new Schema(
            id: 'com.amazonaws.sesv2#MetricDimensionName',
            type: ShapeType::Enum,
            targetClass: MetricDimensionName::class
        );
    }

    public static function metricNamespace(): Schema
    {
        if (isset(self::$MetricNamespace)) {
            return self::$MetricNamespace;
        }

        return self::$MetricNamespace = new Schema(
            id: 'com.amazonaws.sesv2#MetricNamespace',
            type: ShapeType::Enum,
            targetClass: MetricNamespace::class
        );
    }

    public static function pricingPlan(): Schema
    {
        if (isset(self::$PricingPlan)) {
            return self::$PricingPlan;
        }

        return self::$PricingPlan = new Schema(
            id: 'com.amazonaws.sesv2#PricingPlan',
            type: ShapeType::Enum,
            targetClass: PricingPlan::class
        );
    }

    public static function queryErrorCode(): Schema
    {
        if (isset(self::$QueryErrorCode)) {
            return self::$QueryErrorCode;
        }

        return self::$QueryErrorCode = new Schema(
            id: 'com.amazonaws.sesv2#QueryErrorCode',
            type: ShapeType::Enum,
            targetClass: QueryErrorCode::class
        );
    }

    public static function recommendationActionMode(): Schema
    {
        if (isset(self::$RecommendationActionMode)) {
            return self::$RecommendationActionMode;
        }

        return self::$RecommendationActionMode = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationActionMode',
            type: ShapeType::Enum,
            targetClass: RecommendationActionMode::class
        );
    }

    public static function recommendationActionReversibility(): Schema
    {
        if (isset(self::$RecommendationActionReversibility)) {
            return self::$RecommendationActionReversibility;
        }

        return self::$RecommendationActionReversibility = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationActionReversibility',
            type: ShapeType::Enum,
            targetClass: RecommendationActionReversibility::class
        );
    }

    public static function recommendationActionStatus(): Schema
    {
        if (isset(self::$RecommendationActionStatus)) {
            return self::$RecommendationActionStatus;
        }

        return self::$RecommendationActionStatus = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationActionStatus',
            type: ShapeType::Enum,
            targetClass: RecommendationActionStatus::class
        );
    }

    public static function recommendationActionType(): Schema
    {
        if (isset(self::$RecommendationActionType)) {
            return self::$RecommendationActionType;
        }

        return self::$RecommendationActionType = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationActionType',
            type: ShapeType::Enum,
            targetClass: RecommendationActionType::class
        );
    }

    public static function recommendationDecision(): Schema
    {
        if (isset(self::$RecommendationDecision)) {
            return self::$RecommendationDecision;
        }

        return self::$RecommendationDecision = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationDecision',
            type: ShapeType::Enum,
            targetClass: RecommendationDecision::class
        );
    }

    public static function recommendationEventType(): Schema
    {
        if (isset(self::$RecommendationEventType)) {
            return self::$RecommendationEventType;
        }

        return self::$RecommendationEventType = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationEventType',
            type: ShapeType::Enum,
            targetClass: RecommendationEventType::class
        );
    }

    public static function recommendationImpact(): Schema
    {
        if (isset(self::$RecommendationImpact)) {
            return self::$RecommendationImpact;
        }

        return self::$RecommendationImpact = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationImpact',
            type: ShapeType::Enum,
            targetClass: RecommendationImpact::class
        );
    }

    public static function recommendationStatus(): Schema
    {
        if (isset(self::$RecommendationStatus)) {
            return self::$RecommendationStatus;
        }

        return self::$RecommendationStatus = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationStatus',
            type: ShapeType::Enum,
            targetClass: RecommendationStatus::class
        );
    }

    public static function recommendationType(): Schema
    {
        if (isset(self::$RecommendationType)) {
            return self::$RecommendationType;
        }

        return self::$RecommendationType = new Schema(
            id: 'com.amazonaws.sesv2#RecommendationType',
            type: ShapeType::Enum,
            targetClass: RecommendationType::class
        );
    }

    public static function reputationEntityFilterKey(): Schema
    {
        if (isset(self::$ReputationEntityFilterKey)) {
            return self::$ReputationEntityFilterKey;
        }

        return self::$ReputationEntityFilterKey = new Schema(
            id: 'com.amazonaws.sesv2#ReputationEntityFilterKey',
            type: ShapeType::Enum,
            targetClass: ReputationEntityFilterKey::class
        );
    }

    public static function reputationEntityType(): Schema
    {
        if (isset(self::$ReputationEntityType)) {
            return self::$ReputationEntityType;
        }

        return self::$ReputationEntityType = new Schema(
            id: 'com.amazonaws.sesv2#ReputationEntityType',
            type: ShapeType::Enum,
            targetClass: ReputationEntityType::class
        );
    }

    public static function resourceType(): Schema
    {
        if (isset(self::$ResourceType)) {
            return self::$ResourceType;
        }

        return self::$ResourceType = new Schema(
            id: 'com.amazonaws.sesv2#ResourceType',
            type: ShapeType::Enum,
            targetClass: ResourceType::class
        );
    }

    public static function reviewStatus(): Schema
    {
        if (isset(self::$ReviewStatus)) {
            return self::$ReviewStatus;
        }

        return self::$ReviewStatus = new Schema(
            id: 'com.amazonaws.sesv2#ReviewStatus',
            type: ShapeType::Enum,
            targetClass: ReviewStatus::class
        );
    }

    public static function scalingMode(): Schema
    {
        if (isset(self::$ScalingMode)) {
            return self::$ScalingMode;
        }

        return self::$ScalingMode = new Schema(
            id: 'com.amazonaws.sesv2#ScalingMode',
            type: ShapeType::Enum,
            targetClass: ScalingMode::class
        );
    }

    public static function sendingStatus(): Schema
    {
        if (isset(self::$SendingStatus)) {
            return self::$SendingStatus;
        }

        return self::$SendingStatus = new Schema(
            id: 'com.amazonaws.sesv2#SendingStatus',
            type: ShapeType::Enum,
            targetClass: SendingStatus::class
        );
    }

    public static function sharedPoolDeliveryMode(): Schema
    {
        if (isset(self::$SharedPoolDeliveryMode)) {
            return self::$SharedPoolDeliveryMode;
        }

        return self::$SharedPoolDeliveryMode = new Schema(
            id: 'com.amazonaws.sesv2#SharedPoolDeliveryMode',
            type: ShapeType::Enum,
            targetClass: SharedPoolDeliveryMode::class
        );
    }

    public static function signatureFormat(): Schema
    {
        if (isset(self::$SignatureFormat)) {
            return self::$SignatureFormat;
        }

        return self::$SignatureFormat = new Schema(
            id: 'com.amazonaws.sesv2#SignatureFormat',
            type: ShapeType::Enum,
            targetClass: SignatureFormat::class
        );
    }

    public static function sortOrder(): Schema
    {
        if (isset(self::$SortOrder)) {
            return self::$SortOrder;
        }

        return self::$SortOrder = new Schema(
            id: 'com.amazonaws.sesv2#SortOrder',
            type: ShapeType::Enum,
            targetClass: SortOrder::class
        );
    }

    public static function status(): Schema
    {
        if (isset(self::$Status)) {
            return self::$Status;
        }

        return self::$Status = new Schema(
            id: 'com.amazonaws.sesv2#Status',
            type: ShapeType::Enum,
            targetClass: Status::class
        );
    }

    public static function subscriptionStatus(): Schema
    {
        if (isset(self::$SubscriptionStatus)) {
            return self::$SubscriptionStatus;
        }

        return self::$SubscriptionStatus = new Schema(
            id: 'com.amazonaws.sesv2#SubscriptionStatus',
            type: ShapeType::Enum,
            targetClass: SubscriptionStatus::class
        );
    }

    public static function suppressionConfidenceVerdictThreshold(): Schema
    {
        if (isset(self::$SuppressionConfidenceVerdictThreshold)) {
            return self::$SuppressionConfidenceVerdictThreshold;
        }

        return self::$SuppressionConfidenceVerdictThreshold = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionConfidenceVerdictThreshold',
            type: ShapeType::Enum,
            targetClass: SuppressionConfidenceVerdictThreshold::class
        );
    }

    public static function suppressionListImportAction(): Schema
    {
        if (isset(self::$SuppressionListImportAction)) {
            return self::$SuppressionListImportAction;
        }

        return self::$SuppressionListImportAction = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionListImportAction',
            type: ShapeType::Enum,
            targetClass: SuppressionListImportAction::class
        );
    }

    public static function suppressionListReason(): Schema
    {
        if (isset(self::$SuppressionListReason)) {
            return self::$SuppressionListReason;
        }

        return self::$SuppressionListReason = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionListReason',
            type: ShapeType::Enum,
            targetClass: SuppressionListReason::class
        );
    }

    public static function suppressionListScope(): Schema
    {
        if (isset(self::$SuppressionListScope)) {
            return self::$SuppressionListScope;
        }

        return self::$SuppressionListScope = new Schema(
            id: 'com.amazonaws.sesv2#SuppressionListScope',
            type: ShapeType::Enum,
            targetClass: SuppressionListScope::class
        );
    }

    public static function tlsPolicy(): Schema
    {
        if (isset(self::$TlsPolicy)) {
            return self::$TlsPolicy;
        }

        return self::$TlsPolicy = new Schema(
            id: 'com.amazonaws.sesv2#TlsPolicy',
            type: ShapeType::Enum,
            targetClass: TlsPolicy::class
        );
    }

    public static function verificationError(): Schema
    {
        if (isset(self::$VerificationError)) {
            return self::$VerificationError;
        }

        return self::$VerificationError = new Schema(
            id: 'com.amazonaws.sesv2#VerificationError',
            type: ShapeType::Enum,
            targetClass: VerificationError::class
        );
    }

    public static function verificationStatus(): Schema
    {
        if (isset(self::$VerificationStatus)) {
            return self::$VerificationStatus;
        }

        return self::$VerificationStatus = new Schema(
            id: 'com.amazonaws.sesv2#VerificationStatus',
            type: ShapeType::Enum,
            targetClass: VerificationStatus::class
        );
    }

    public static function warmupStatus(): Schema
    {
        if (isset(self::$WarmupStatus)) {
            return self::$WarmupStatus;
        }

        return self::$WarmupStatus = new Schema(
            id: 'com.amazonaws.sesv2#WarmupStatus',
            type: ShapeType::Enum,
            targetClass: WarmupStatus::class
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
