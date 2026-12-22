<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2;

use Aws\Core\Client\AwsClientInterface;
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
use Aws\Services\Sesv2\Exception\Sesv2Exception;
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
use Smithy\Client\Pagination\ItemPaginator;
use Smithy\Client\Pagination\Paginator;
use Smithy\Client\RequestOverrideConfig;

/**
 * Public contract for the Sesv2 service client.
 */
interface Sesv2ClientInterface extends AwsClientInterface
{
    /**
     * Associates an S/MIME certificate with an email identity. After the certificate is active, Amazon SES API v2 can add
     * an S/MIME signature to messages that you send from the associated address when signing is enabled on the
     * configuration set used to send the message. The certificate is an X.509 certificate that you manage in Certificate
     * Manager (ACM). You identify it by its Amazon Resource Name (ARN). If the email identity is a domain, you must specify
     * a FromAddress that belongs to that domain or one of its subdomains. The certificate applies to messages sent from
     * that address. If the email identity is an email address, FromAddress is optional. If you specify it, it must exactly
     * match the email identity. When the association is created, the certificate begins provisioning and its status is
     * PROVISIONING. The status changes to ACTIVE when the certificate is ready to use for signing. Each email address can
     * have only one certificate association. If an association already exists for the address, this operation returns an
     * error, unless the existing association is in the DEPROVISIONING state.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function associateEmailIdentityCertificate(
        AssociateEmailIdentityCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): AssociateEmailIdentityCertificateResponse;

    /**
     * Retrieves batches of metric data collected based on your sending activity. You can execute this operation no more
     * than 16 times per second, and with at most 160 queries from the batches per second (cumulative).
     *
     * @throws BadRequestException
     * @throws InternalServiceErrorException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function batchGetMetricData(
        BatchGetMetricDataRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): BatchGetMetricDataResponse;

    /**
     * Cancels an export job.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function cancelExportJob(
        CancelExportJobRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CancelExportJobResponse;

    /**
     * Create a configuration set. Configuration sets are groups of rules that you can apply to the emails that you send.
     * You apply a configuration set to an email by specifying the name of the configuration set when you call the Amazon
     * SES API v2. When you apply a configuration set to an email, all of the rules in that configuration set are applied to
     * the email.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws LimitExceededException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createConfigurationSet(
        CreateConfigurationSetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateConfigurationSetResponse;

    /**
     * Create an event destination. Events include message sends, deliveries, opens, clicks, bounces, and complaints. Event
     * destinations are places that you can send information about these events to. For example, you can send event data to
     * Amazon EventBridge and associate a rule to send the event to the specified target. A single configuration set can
     * include more than one event destination.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createConfigurationSetEventDestination(
        CreateConfigurationSetEventDestinationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateConfigurationSetEventDestinationResponse;

    /**
     * Creates a contact, which is an end-user who is receiving the email, and adds them to a contact list.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createContact(
        CreateContactRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateContactResponse;

    /**
     * Creates a contact list.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createContactList(
        CreateContactListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateContactListResponse;

    /**
     * Creates a new custom verification email template. For more information about custom verification email templates, see
     * Using custom verification email templates in the Amazon SES Developer Guide. You can execute this operation no more
     * than once per second.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createCustomVerificationEmailTemplate(
        CreateCustomVerificationEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateCustomVerificationEmailTemplateResponse;

    /**
     * Create a new pool of dedicated IP addresses. A pool can include one or more dedicated IP addresses that are
     * associated with your Amazon Web Services account. You can associate a pool with a configuration set. When you send an
     * email that uses that configuration set, the message is sent from one of the addresses in the associated pool.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws LimitExceededException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createDedicatedIpPool(
        CreateDedicatedIpPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateDedicatedIpPoolResponse;

    /**
     * Create a new predictive inbox placement test. Predictive inbox placement tests can help you predict how your messages
     * will be handled by various email providers around the world. When you perform a predictive inbox placement test, you
     * provide a sample message that contains the content that you plan to send to your customers. Amazon SES then sends
     * that message to special email addresses spread across several major email providers. After about 24 hours, the test
     * is complete, and you can use the GetDeliverabilityTestReport operation to view the results of the test.
     *
     * @throws AccountSuspendedException
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws LimitExceededException
     * @throws MailFromDomainNotVerifiedException
     * @throws MessageRejectedException
     * @throws NotFoundException
     * @throws SendingPausedException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createDeliverabilityTestReport(
        CreateDeliverabilityTestReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateDeliverabilityTestReportResponse;

    /**
     * Returns a DNS setup URL that you open at the DNS provider of a domain identity to review and approve the DNS records
     * that Amazon SES recommends. Amazon SES doesn't write any DNS records itself. Your DNS provider publishes them only
     * after you approve them there. To choose which record sets to request, supply the matching block in the request. You
     * can request the following record sets: Dkim – Easy DKIM. MailFrom – A custom MAIL FROM domain. Dmarc –
     * Domain-based Message Authentication, Reporting, and Conformance (DMARC). Tracking – Open and click tracking. Bimi
     * – Brand Indicators for Message Identification (BIMI). You must supply at least one of these blocks. If you don't,
     * the request returns a BadRequestException. For each record set that you request, the SetupRecords field in the
     * response reports whether that set was INCLUDED in the URL or SKIPPED. When a set is skipped, the field also reports
     * the reason. Amazon SES skips a record set for one of the following reasons: The records already exist, and Amazon SES
     * keeps them. The records would conflict with records that Amazon SES manages, or Amazon SES can't resolve the DNS
     * name. The identity has nothing to publish for the set. The identity doesn't use Easy DKIM for signing. The response
     * includes SetupUrl only when at least one requested record set is INCLUDED. When no record set is included, the
     * response omits SetupUrl and reports the outcome for each requested set. For manual setup, get the DKIM tokens and
     * MAIL FROM domain from GetEmailIdentity. The EmailIdentity that you specify must be a domain identity in your account.
     * If you specify an email address identity, the request returns a BadRequestException. If the domain identity doesn't
     * exist in your account, the request returns a NotFoundException. If the domain's DNS provider doesn't support
     * automatic setup, the request returns a DnsSetupNotSupportedException.
     *
     * @throws BadRequestException
     * @throws DnsSetupNotSupportedException
     * @throws InternalServiceErrorException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createDnsSetupUrl(
        CreateDnsSetupUrlRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateDnsSetupUrlResponse;

    /**
     * Starts the process of verifying an email identity. An identity is an email address or domain that you use when you
     * send email. Before you can use an identity to send email, you first have to verify it. By verifying an identity, you
     * demonstrate that you're the owner of the identity, and that you've given Amazon SES API v2 permission to send email
     * from the identity. When you verify an email address, Amazon SES sends an email to the address. Your email address is
     * verified as soon as you follow the link in the verification email. When you verify a domain without specifying the
     * DkimSigningAttributes object, this operation provides a set of DKIM tokens. You can convert these tokens into CNAME
     * records, which you then add to the DNS configuration for your domain. Your domain is verified when Amazon SES detects
     * these records in the DNS configuration for your domain. This verification method is known as Easy DKIM.
     * Alternatively, you can perform the verification process by providing your own public-private key pair. This
     * verification method is known as Bring Your Own DKIM (BYODKIM). To use BYODKIM, your call to the CreateEmailIdentity
     * operation has to include the DkimSigningAttributes object. When you specify this object, you provide a selector (a
     * component of the DNS record name that identifies the public key to use for DKIM authentication) and a private key.
     * When you verify a domain, this operation provides a set of DKIM tokens, which you can convert into CNAME tokens. You
     * add these CNAME tokens to the DNS configuration for your domain. Your domain is verified when Amazon SES detects
     * these records in the DNS configuration for your domain. For some DNS providers, it can take 72 hours or more to
     * complete the domain verification process. Additionally, you can associate an existing configuration set with the
     * email identity that you're verifying.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws LimitExceededException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createEmailIdentity(
        CreateEmailIdentityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateEmailIdentityResponse;

    /**
     * Creates the specified sending authorization policy for the given identity (an email address or a domain). This API is
     * for the identity owner only. If you have not verified the identity, this API will return an error. Sending
     * authorization is a feature that enables an identity owner to authorize other senders to use its identities. For
     * information about using sending authorization, see the Amazon SES Developer Guide. You can execute this operation no
     * more than once per second.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createEmailIdentityPolicy(
        CreateEmailIdentityPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateEmailIdentityPolicyResponse;

    /**
     * Creates an email template. Email templates enable you to send personalized email to one or more destinations in a
     * single API operation. For more information, see the Amazon SES Developer Guide. You can execute this operation no
     * more than once per second.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createEmailTemplate(
        CreateEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateEmailTemplateResponse;

    /**
     * Creates an export job for a data source and destination. Export jobs run asynchronously. This operation returns a
     * JobId. Call GetExportJob with that ID until JobStatus is COMPLETED, FAILED, or CANCELLED. When the status is
     * COMPLETED, download the export file from the pre-signed URL in ExportDestination.S3Url. When the status is FAILED,
     * see FailureInfo. To store a copy in your own bucket, upload the downloaded file to your bucket. Do not include S3Url
     * in the request. You can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createExportJob(
        CreateExportJobRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateExportJobResponse;

    /**
     * Creates an import job for a data destination.
     *
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createImportJob(
        CreateImportJobRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateImportJobResponse;

    /**
     * Creates a multi-region endpoint (global-endpoint). The primary region is going to be the AWS-Region where the
     * operation is executed. The secondary region has to be provided in request's parameters. From the data flow standpoint
     * there is no difference between primary and secondary regions - sending traffic is divided between the two. The
     * primary region is the region where the resource has been created and where it can be managed.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createMultiRegionEndpoint(
        CreateMultiRegionEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateMultiRegionEndpointResponse;

    /**
     * Create a tenant. Tenants are logical containers that group related SES resources together. Each tenant can have its
     * own set of resources like email identities, configuration sets, and templates, along with reputation metrics and
     * sending status. This helps isolate and manage email sending for different customers or business units within your
     * Amazon SES API v2 account. You can optionally specify SuppressionAttributes to configure tenant-level suppression at
     * creation time. When tenant-level suppression is enabled, Amazon SES maintains a separate suppression list for the
     * tenant instead of using the account-level suppression list.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createTenant(
        CreateTenantRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTenantResponse;

    /**
     * Associate a resource with a tenant. Resources can be email identities, configuration sets, or email templates. When
     * you associate a resource with a tenant, you can use that resource when sending emails on behalf of that tenant. A
     * single resource can be associated with multiple tenants, allowing for resource sharing across different tenants while
     * maintaining isolation in email sending operations.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function createTenantResourceAssociation(
        CreateTenantResourceAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTenantResourceAssociationResponse;

    /**
     * Delete an existing configuration set. Configuration sets are groups of rules that you can apply to the emails you
     * send. You apply a configuration set to an email by including a reference to the configuration set in the headers of
     * the email. When you apply a configuration set to an email, all of the rules in that configuration set are applied to
     * the email.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteConfigurationSet(
        DeleteConfigurationSetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteConfigurationSetResponse;

    /**
     * Delete an event destination. Events include message sends, deliveries, opens, clicks, bounces, and complaints. Event
     * destinations are places that you can send information about these events to. For example, you can send event data to
     * Amazon EventBridge and associate a rule to send the event to the specified target.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteConfigurationSetEventDestination(
        DeleteConfigurationSetEventDestinationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteConfigurationSetEventDestinationResponse;

    /**
     * Removes a contact from a contact list.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteContact(
        DeleteContactRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteContactResponse;

    /**
     * Deletes a contact list and all of the contacts on that list. While a configuration set uses the contact list in its
     * ContactListOptions, the request fails.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteContactList(
        DeleteContactListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteContactListResponse;

    /**
     * Deletes an existing custom verification email template. For more information about custom verification email
     * templates, see Using custom verification email templates in the Amazon SES Developer Guide. You can execute this
     * operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteCustomVerificationEmailTemplate(
        DeleteCustomVerificationEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteCustomVerificationEmailTemplateResponse;

    /**
     * Delete a dedicated IP pool.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteDedicatedIpPool(
        DeleteDedicatedIpPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteDedicatedIpPoolResponse;

    /**
     * Deletes an email identity. An identity can be either an email address or a domain name.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteEmailIdentity(
        DeleteEmailIdentityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteEmailIdentityResponse;

    /**
     * Deletes the specified sending authorization policy for the given identity (an email address or a domain). This API
     * returns successfully even if a policy with the specified name does not exist. This API is for the identity owner
     * only. If you have not verified the identity, this API will return an error. Sending authorization is a feature that
     * enables an identity owner to authorize other senders to use its identities. For information about using sending
     * authorization, see the Amazon SES Developer Guide. You can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteEmailIdentityPolicy(
        DeleteEmailIdentityPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteEmailIdentityPolicyResponse;

    /**
     * Deletes an email template. You can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteEmailTemplate(
        DeleteEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteEmailTemplateResponse;

    /**
     * Deletes a multi-region endpoint (global-endpoint). Only multi-region endpoints (global-endpoints) whose primary
     * region is the AWS-Region where operation is executed can be deleted.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteMultiRegionEndpoint(
        DeleteMultiRegionEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteMultiRegionEndpointResponse;

    /**
     * Removes an email address from the suppression list for your account or for a specific tenant. To target a tenant's
     * suppression list, specify the TenantName parameter. If you omit TenantName, the address is removed from the
     * account-level suppression list.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteSuppressedDestination(
        DeleteSuppressedDestinationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteSuppressedDestinationResponse;

    /**
     * Delete an existing tenant. When you delete a tenant, its associations with resources are removed, but the resources
     * themselves are not deleted.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteTenant(
        DeleteTenantRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTenantResponse;

    /**
     * Delete an association between a tenant and a resource. When you delete a tenant-resource association, the resource
     * itself is not deleted, only its association with the specific tenant is removed. After removal, the resource will no
     * longer be available for use with that tenant's email sending operations.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function deleteTenantResourceAssociation(
        DeleteTenantResourceAssociationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteTenantResourceAssociationResponse;

    /**
     * Removes the association between an S/MIME certificate and an email identity. After the association is removed, Amazon
     * SES API v2 stops adding an S/MIME signature to messages sent from that address. If the email identity is a domain,
     * specify the FromAddress whose certificate association you want to remove. This operation is idempotent. If the
     * specified email identity exists but there's no matching certificate association, the operation succeeds without
     * making any changes. Amazon SES API v2 returns a NotFoundException only when the specified email identity doesn't
     * exist.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function disassociateEmailIdentityCertificate(
        DisassociateEmailIdentityCertificateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): DisassociateEmailIdentityCertificateResponse;

    /**
     * Obtain information about the email-sending status and capabilities of your Amazon SES account in the current Amazon
     * Web Services Region.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getAccount(
        ?GetAccountRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetAccountResponse;

    /**
     * Retrieve a list of the blacklists that your dedicated IP addresses appear on.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getBlacklistReports(
        GetBlacklistReportsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetBlacklistReportsResponse;

    /**
     * Get information about an existing configuration set, including the dedicated IP pool that it's associated with,
     * whether or not it's enabled for sending email, and more. Configuration sets are groups of rules that you can apply to
     * the emails you send. You apply a configuration set to an email by including a reference to the configuration set in
     * the headers of the email. When you apply a configuration set to an email, all of the rules in that configuration set
     * are applied to the email.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getConfigurationSet(
        GetConfigurationSetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetConfigurationSetResponse;

    /**
     * Retrieve a list of event destinations that are associated with a configuration set. Events include message sends,
     * deliveries, opens, clicks, bounces, and complaints. Event destinations are places that you can send information about
     * these events to. For example, you can send event data to Amazon EventBridge and associate a rule to send the event to
     * the specified target.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getConfigurationSetEventDestinations(
        GetConfigurationSetEventDestinationsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetConfigurationSetEventDestinationsResponse;

    /**
     * Returns a contact from a contact list.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getContact(GetContactRequest $input, ?RequestOverrideConfig $overrides = null): GetContactResponse;

    /**
     * Returns contact list metadata. It does not return any information about the contacts present in the list.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getContactList(
        GetContactListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetContactListResponse;

    /**
     * Returns the custom email verification template for the template name you specify. For more information about custom
     * verification email templates, see Using custom verification email templates in the Amazon SES Developer Guide. You
     * can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getCustomVerificationEmailTemplate(
        GetCustomVerificationEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetCustomVerificationEmailTemplateResponse;

    /**
     * Get information about a dedicated IP address, including the name of the dedicated IP pool that it's associated with,
     * as well information about the automatic warm-up process for the address.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getDedicatedIp(
        GetDedicatedIpRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDedicatedIpResponse;

    /**
     * Retrieve information about the dedicated pool.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getDedicatedIpPool(
        GetDedicatedIpPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDedicatedIpPoolResponse;

    /**
     * List the dedicated IP addresses that are associated with your Amazon Web Services account.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getDedicatedIps(
        ?GetDedicatedIpsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetDedicatedIpsResponse;

    /**
     * Create a paginator for {@see self::getDedicatedIps()}.
     *
     * @return Paginator<GetDedicatedIpsResponse>
     */
    public function getDedicatedIpsPaginated(?GetDedicatedIpsRequest $input = null): Paginator;

    /**
     * Retrieve information about the status of the Deliverability dashboard for your account. When the Deliverability
     * dashboard is enabled, you gain access to reputation, deliverability, and other metrics for the domains that you use
     * to send email. You also gain the ability to perform predictive inbox placement tests. When you use the Deliverability
     * dashboard, you pay a monthly subscription charge, in addition to any other fees that you accrue by using Amazon SES
     * and other Amazon Web Services services. For more information about the features and cost of a Deliverability
     * dashboard subscription, see Amazon SES Pricing.
     *
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getDeliverabilityDashboardOptions(
        ?GetDeliverabilityDashboardOptionsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetDeliverabilityDashboardOptionsResponse;

    /**
     * Retrieve the results of a predictive inbox placement test.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getDeliverabilityTestReport(
        GetDeliverabilityTestReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDeliverabilityTestReportResponse;

    /**
     * Retrieve all the deliverability data for a specific campaign. This data is available for a campaign only if the
     * campaign sent email by using a domain that the Deliverability dashboard is enabled for.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getDomainDeliverabilityCampaign(
        GetDomainDeliverabilityCampaignRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDomainDeliverabilityCampaignResponse;

    /**
     * Retrieve inbox placement and engagement rates for the domains that you use to send email.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getDomainStatisticsReport(
        GetDomainStatisticsReportRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDomainStatisticsReportResponse;

    /**
     * Provides validation insights about a specific email address, including syntax validation, DNS record checks, mailbox
     * existence, and other deliverability factors.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getEmailAddressInsights(
        GetEmailAddressInsightsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetEmailAddressInsightsResponse;

    /**
     * Provides information about a specific identity, including the identity's verification status, sending authorization
     * policies, its DKIM authentication status, and its custom Mail-From settings.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getEmailIdentity(
        GetEmailIdentityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetEmailIdentityResponse;

    /**
     * Returns the requested sending authorization policies for the given identity (an email address or a domain). The
     * policies are returned as a map of policy names to policy contents. You can retrieve a maximum of 20 policies at a
     * time. This API is for the identity owner only. If you have not verified the identity, this API will return an error.
     * Sending authorization is a feature that enables an identity owner to authorize other senders to use its identities.
     * For information about using sending authorization, see the Amazon SES Developer Guide. You can execute this operation
     * no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getEmailIdentityPolicies(
        GetEmailIdentityPoliciesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetEmailIdentityPoliciesResponse;

    /**
     * Displays the template object (which includes the subject line, HTML part and text part) for the template you specify.
     * You can execute this operation no more than 50 times per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getEmailTemplate(
        GetEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetEmailTemplateResponse;

    /**
     * Provides information about an export job. When the job status is COMPLETED, the response includes a pre-signed URL in
     * ExportDestination.S3Url that you use to download the export file.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getExportJob(
        GetExportJobRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetExportJobResponse;

    /**
     * Retrieves the health of your Amazon SES account in the current Amazon Web Services Region: a score out of 100, its
     * status, and the state of each vital. For each vital, the response lists the issues that lower its score and the
     * recommendations that fix them.
     *
     * @throws BadRequestException
     * @throws InternalServiceErrorException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getHealth(
        ?GetHealthRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetHealthResponse;

    /**
     * Provides information about an import job.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getImportJob(
        GetImportJobRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetImportJobResponse;

    /**
     * Provides information about a specific message, including the from address, the subject, the recipient address, email
     * tags, as well as events associated with the message. You can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getMessageInsights(
        GetMessageInsightsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetMessageInsightsResponse;

    /**
     * Displays the multi-region endpoint (global-endpoint) configuration. Only multi-region endpoints (global-endpoints)
     * whose primary region is the AWS-Region where operation is executed can be displayed.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getMultiRegionEndpoint(
        GetMultiRegionEndpointRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetMultiRegionEndpointResponse;

    /**
     * Retrieves details about a recommendation for your Amazon SES account in the current Amazon Web Services Region.
     *
     * @throws BadRequestException
     * @throws InternalServiceErrorException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getRecommendation(
        GetRecommendationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetRecommendationResponse;

    /**
     * Retrieve information about a specific reputation entity, including its reputation management policy, customer-managed
     * status, Amazon Web Services Amazon SES-managed status, and aggregate sending status. Reputation entities represent
     * resources in your Amazon SES account that have reputation tracking and management capabilities. The reputation impact
     * reflects the highest impact reputation finding for the entity. Reputation findings can be retrieved using the
     * ListRecommendations operation.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getReputationEntity(
        GetReputationEntityRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetReputationEntityResponse;

    /**
     * Retrieves information about a specific email address that's on the suppression list for your account or for a
     * specific tenant. To target a tenant's suppression list, specify the TenantName parameter. If you omit TenantName, the
     * operation targets the account-level suppression list.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getSuppressedDestination(
        GetSuppressedDestinationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetSuppressedDestinationResponse;

    /**
     * Get information about a specific tenant, including the tenant's name, ID, ARN, creation timestamp, tags, sending
     * status, and suppression attributes.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function getTenant(GetTenantRequest $input, ?RequestOverrideConfig $overrides = null): GetTenantResponse;

    /**
     * List all of the configuration sets associated with your account in the current region. Configuration sets are groups
     * of rules that you can apply to the emails you send. You apply a configuration set to an email by including a
     * reference to the configuration set in the headers of the email. When you apply a configuration set to an email, all
     * of the rules in that configuration set are applied to the email.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listConfigurationSets(
        ?ListConfigurationSetsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListConfigurationSetsResponse;

    /**
     * Create a paginator for {@see self::listConfigurationSets()}.
     *
     * @return Paginator<ListConfigurationSetsResponse>
     */
    public function listConfigurationSetsPaginated(?ListConfigurationSetsRequest $input = null): Paginator;

    /**
     * Lists all of the contact lists available. If your output includes a "NextToken" field with a string value, this
     * indicates there may be additional contacts on the filtered list - regardless of the number of contacts returned.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listContactLists(
        ?ListContactListsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListContactListsResponse;

    /**
     * Create a paginator for {@see self::listContactLists()}.
     *
     * @return Paginator<ListContactListsResponse>
     */
    public function listContactListsPaginated(?ListContactListsRequest $input = null): Paginator;

    /**
     * Lists the contacts present in a specific contact list.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listContacts(
        ListContactsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListContactsResponse;

    /**
     * Create a paginator for {@see self::listContacts()}.
     *
     * @return Paginator<ListContactsResponse>
     */
    public function listContactsPaginated(ListContactsRequest $input): Paginator;

    /**
     * Lists the existing custom verification email templates for your account in the current Amazon Web Services Region.
     * For more information about custom verification email templates, see Using custom verification email templates in the
     * Amazon SES Developer Guide. You can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listCustomVerificationEmailTemplates(
        ?ListCustomVerificationEmailTemplatesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListCustomVerificationEmailTemplatesResponse;

    /**
     * Create a paginator for {@see self::listCustomVerificationEmailTemplates()}.
     *
     * @return Paginator<ListCustomVerificationEmailTemplatesResponse>
     */
    public function listCustomVerificationEmailTemplatesPaginated(
        ?ListCustomVerificationEmailTemplatesRequest $input = null
    ): Paginator;

    /**
     * List all of the dedicated IP pools that exist in your Amazon Web Services account in the current Region.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listDedicatedIpPools(
        ?ListDedicatedIpPoolsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListDedicatedIpPoolsResponse;

    /**
     * Create a paginator for {@see self::listDedicatedIpPools()}.
     *
     * @return Paginator<ListDedicatedIpPoolsResponse>
     */
    public function listDedicatedIpPoolsPaginated(?ListDedicatedIpPoolsRequest $input = null): Paginator;

    /**
     * Show a list of the predictive inbox placement tests that you've performed, regardless of their statuses. For
     * predictive inbox placement tests that are complete, you can use the GetDeliverabilityTestReport operation to view the
     * results.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listDeliverabilityTestReports(
        ?ListDeliverabilityTestReportsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListDeliverabilityTestReportsResponse;

    /**
     * Create a paginator for {@see self::listDeliverabilityTestReports()}.
     *
     * @return Paginator<ListDeliverabilityTestReportsResponse>
     */
    public function listDeliverabilityTestReportsPaginated(
        ?ListDeliverabilityTestReportsRequest $input = null
    ): Paginator;

    /**
     * Retrieve deliverability data for all the campaigns that used a specific domain to send email during a specified time
     * range. This data is available for a domain only if you enabled the Deliverability dashboard for the domain.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listDomainDeliverabilityCampaigns(
        ListDomainDeliverabilityCampaignsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListDomainDeliverabilityCampaignsResponse;

    /**
     * Create a paginator for {@see self::listDomainDeliverabilityCampaigns()}.
     *
     * @return Paginator<ListDomainDeliverabilityCampaignsResponse>
     */
    public function listDomainDeliverabilityCampaignsPaginated(
        ListDomainDeliverabilityCampaignsRequest $input
    ): Paginator;

    /**
     * Returns a list of all of the email identities that are associated with your Amazon Web Services account. An identity
     * can be either an email address or a domain. This operation returns identities that are verified as well as those that
     * aren't. This operation returns identities that are associated with Amazon SES and Amazon Pinpoint.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listEmailIdentities(
        ?ListEmailIdentitiesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListEmailIdentitiesResponse;

    /**
     * Create a paginator for {@see self::listEmailIdentities()}.
     *
     * @return Paginator<ListEmailIdentitiesResponse>
     */
    public function listEmailIdentitiesPaginated(?ListEmailIdentitiesRequest $input = null): Paginator;

    /**
     * Lists the S/MIME certificates that are associated with the specified email identity. The results include certificates
     * in all states, such as PROVISIONING, ACTIVE, INACTIVE, DEPROVISIONING, and FAILED. If a certificate has passed its
     * expiration time, it's returned with a status of FAILED. We recommend using pagination to ensure that the operation
     * returns quickly and successfully. When there are more results than fit in a single response, the response includes a
     * NextToken value that you use in a subsequent call to retrieve the next set of results.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listEmailIdentityCertificates(
        ListEmailIdentityCertificatesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListEmailIdentityCertificatesResponse;

    /**
     * Create a paginator for {@see self::listEmailIdentityCertificates()}.
     *
     * @return ItemPaginator<ListEmailIdentityCertificatesResponse>
     */
    public function listEmailIdentityCertificatesPaginated(ListEmailIdentityCertificatesRequest $input): ItemPaginator;

    /**
     * Lists the email templates present in your Amazon SES account in the current Amazon Web Services Region. You can
     * execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listEmailTemplates(
        ?ListEmailTemplatesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListEmailTemplatesResponse;

    /**
     * Create a paginator for {@see self::listEmailTemplates()}.
     *
     * @return Paginator<ListEmailTemplatesResponse>
     */
    public function listEmailTemplatesPaginated(?ListEmailTemplatesRequest $input = null): Paginator;

    /**
     * Lists all of the export jobs.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listExportJobs(
        ?ListExportJobsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListExportJobsResponse;

    /**
     * Create a paginator for {@see self::listExportJobs()}.
     *
     * @return Paginator<ListExportJobsResponse>
     */
    public function listExportJobsPaginated(?ListExportJobsRequest $input = null): Paginator;

    /**
     * Lists all of the import jobs.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listImportJobs(
        ?ListImportJobsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListImportJobsResponse;

    /**
     * Create a paginator for {@see self::listImportJobs()}.
     *
     * @return Paginator<ListImportJobsResponse>
     */
    public function listImportJobsPaginated(?ListImportJobsRequest $input = null): Paginator;

    /**
     * List the multi-region endpoints (global-endpoints). Only multi-region endpoints (global-endpoints) whose primary
     * region is the AWS-Region where operation is executed will be listed.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listMultiRegionEndpoints(
        ?ListMultiRegionEndpointsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListMultiRegionEndpointsResponse;

    /**
     * Create a paginator for {@see self::listMultiRegionEndpoints()}.
     *
     * @return ItemPaginator<ListMultiRegionEndpointsResponse>
     */
    public function listMultiRegionEndpointsPaginated(?ListMultiRegionEndpointsRequest $input = null): ItemPaginator;

    /**
     * Lists the history of a recommendation in your Amazon SES account in the current Amazon Web Services Region: what
     * Amazon SES observed, each decision and change, and what Amazon SES observed after a change.
     *
     * @throws BadRequestException
     * @throws InternalServiceErrorException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listRecommendationEvents(
        ListRecommendationEventsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListRecommendationEventsResponse;

    /**
     * Create a paginator for {@see self::listRecommendationEvents()}.
     *
     * @return ItemPaginator<ListRecommendationEventsResponse>
     */
    public function listRecommendationEventsPaginated(ListRecommendationEventsRequest $input): ItemPaginator;

    /**
     * Lists the recommendations present in your Amazon SES account in the current Amazon Web Services Region. You can
     * execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listRecommendations(
        ?ListRecommendationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListRecommendationsResponse;

    /**
     * Create a paginator for {@see self::listRecommendations()}.
     *
     * @return Paginator<ListRecommendationsResponse>
     */
    public function listRecommendationsPaginated(?ListRecommendationsRequest $input = null): Paginator;

    /**
     * List reputation entities in your Amazon SES account in the current Amazon Web Services Region. You can filter the
     * results by entity type, reputation impact, sending status, or entity reference prefix. Reputation entities represent
     * resources in your account that have reputation tracking and management capabilities. Use this operation to get an
     * overview of all entities and their current reputation status.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listReputationEntities(
        ?ListReputationEntitiesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListReputationEntitiesResponse;

    /**
     * Create a paginator for {@see self::listReputationEntities()}.
     *
     * @return ItemPaginator<ListReputationEntitiesResponse>
     */
    public function listReputationEntitiesPaginated(?ListReputationEntitiesRequest $input = null): ItemPaginator;

    /**
     * List all tenants associated with a specific resource. This operation returns a list of tenants that are associated
     * with the specified resource. This is useful for understanding which tenants are currently using a particular resource
     * such as an email identity, configuration set, or email template.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listResourceTenants(
        ListResourceTenantsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListResourceTenantsResponse;

    /**
     * Create a paginator for {@see self::listResourceTenants()}.
     *
     * @return ItemPaginator<ListResourceTenantsResponse>
     */
    public function listResourceTenantsPaginated(ListResourceTenantsRequest $input): ItemPaginator;

    /**
     * Retrieves a list of email addresses that are on the suppression list for your account or for a specific tenant. To
     * target a tenant's suppression list, specify the TenantName parameter. If you omit TenantName, the operation targets
     * the account-level suppression list.
     *
     * @throws BadRequestException
     * @throws InvalidNextTokenException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listSuppressedDestinations(
        ?ListSuppressedDestinationsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListSuppressedDestinationsResponse;

    /**
     * Create a paginator for {@see self::listSuppressedDestinations()}.
     *
     * @return Paginator<ListSuppressedDestinationsResponse>
     */
    public function listSuppressedDestinationsPaginated(?ListSuppressedDestinationsRequest $input = null): Paginator;

    /**
     * Retrieve a list of the tags (keys and values) that are associated with a specified resource. A tag is a label that
     * you optionally define and associate with a resource. Each tag consists of a required tag key and an optional
     * associated tag value. A tag key is a general label that acts as a category for more specific tag values. A tag value
     * acts as a descriptor within a tag key.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listTagsForResource(
        ListTagsForResourceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListTagsForResourceResponse;

    /**
     * List all resources associated with a specific tenant. This operation returns a list of resources (email identities,
     * configuration sets, or email templates) that are associated with the specified tenant. You can optionally filter the
     * results by resource type.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listTenantResources(
        ListTenantResourcesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListTenantResourcesResponse;

    /**
     * Create a paginator for {@see self::listTenantResources()}.
     *
     * @return ItemPaginator<ListTenantResourcesResponse>
     */
    public function listTenantResourcesPaginated(ListTenantResourcesRequest $input): ItemPaginator;

    /**
     * List all tenants associated with your account in the current Amazon Web Services Region. This operation returns basic
     * information about each tenant, such as tenant name, ID, ARN, and creation timestamp.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function listTenants(
        ?ListTenantsRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListTenantsResponse;

    /**
     * Create a paginator for {@see self::listTenants()}.
     *
     * @return ItemPaginator<ListTenantsResponse>
     */
    public function listTenantsPaginated(?ListTenantsRequest $input = null): ItemPaginator;

    /**
     * Enable or disable the automatic warm-up feature for dedicated IP addresses.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putAccountDedicatedIpWarmupAttributes(
        ?PutAccountDedicatedIpWarmupAttributesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): PutAccountDedicatedIpWarmupAttributesResponse;

    /**
     * Set the shared pool delivery mode for your Amazon SES account in the current Amazon Web Services Region. The mode
     * controls whether Amazon SES can deliver your email from shared IP addresses in other Amazon Web Services Regions
     * within the same Amazon Web Services partition. A change may take a few minutes to take effect. Messages that are
     * already queued for delivery keep the mode that they were sent with.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putAccountDeliveryAttributes(
        PutAccountDeliveryAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutAccountDeliveryAttributesResponse;

    /**
     * Update your Amazon SES account details.
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putAccountDetails(
        PutAccountDetailsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutAccountDetailsResponse;

    /**
     * Set the pricing plan for your Amazon SES account.
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putAccountPricingAttributes(
        PutAccountPricingAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutAccountPricingAttributesResponse;

    /**
     * Enable or disable the ability of your account to send email.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putAccountSendingAttributes(
        ?PutAccountSendingAttributesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): PutAccountSendingAttributesResponse;

    /**
     * Change the settings for the account-level suppression list.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putAccountSuppressionAttributes(
        ?PutAccountSuppressionAttributesRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): PutAccountSuppressionAttributesResponse;

    /**
     * Update your Amazon SES account VDM attributes. You can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putAccountVdmAttributes(
        PutAccountVdmAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutAccountVdmAttributesResponse;

    /**
     * Associate the configuration set with a MailManager archive. When you send email using the SendEmail or SendBulkEmail
     * operations the message as it will be given to the receiving SMTP server will be archived, along with the recipient
     * information.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putConfigurationSetArchivingOptions(
        PutConfigurationSetArchivingOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutConfigurationSetArchivingOptionsResponse;

    /**
     * Specify the delivery options for a configuration set. You can associate the configuration set with a dedicated IP
     * pool, and set its TLS policy, maximum delivery time, and shared pool delivery mode.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putConfigurationSetDeliveryOptions(
        PutConfigurationSetDeliveryOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutConfigurationSetDeliveryOptionsResponse;

    /**
     * Enable or disable collection of reputation metrics for emails that you send using a particular configuration set in a
     * specific Amazon Web Services Region.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putConfigurationSetReputationOptions(
        PutConfigurationSetReputationOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutConfigurationSetReputationOptionsResponse;

    /**
     * Enable or disable email sending for messages that use a particular configuration set in a specific Amazon Web
     * Services Region.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putConfigurationSetSendingOptions(
        PutConfigurationSetSendingOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutConfigurationSetSendingOptionsResponse;

    /**
     * Specify the suppression list preferences for a configuration set. You can also use this operation to specify a
     * SuppressionScope to override the suppression scope of the tenant or account for emails sent using this configuration
     * set.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putConfigurationSetSuppressionOptions(
        PutConfigurationSetSuppressionOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutConfigurationSetSuppressionOptionsResponse;

    /**
     * Specify a custom domain to use for open and click tracking elements in email that you send.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putConfigurationSetTrackingOptions(
        PutConfigurationSetTrackingOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutConfigurationSetTrackingOptionsResponse;

    /**
     * Specify VDM preferences for email that you send using the configuration set. You can execute this operation no more
     * than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putConfigurationSetVdmOptions(
        PutConfigurationSetVdmOptionsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutConfigurationSetVdmOptionsResponse;

    /**
     * Move a dedicated IP address to an existing dedicated IP pool. The dedicated IP address that you specify must already
     * exist, and must be associated with your Amazon Web Services account. The dedicated IP pool you specify must already
     * exist. You can create a new pool by using the CreateDedicatedIpPool operation.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putDedicatedIpInPool(
        PutDedicatedIpInPoolRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutDedicatedIpInPoolResponse;

    /**
     * Used to convert a dedicated IP pool to a different scaling mode. MANAGED pools cannot be converted to STANDARD
     * scaling mode.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putDedicatedIpPoolScalingAttributes(
        PutDedicatedIpPoolScalingAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutDedicatedIpPoolScalingAttributesResponse;

    /**
     *
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putDedicatedIpWarmupAttributes(
        PutDedicatedIpWarmupAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutDedicatedIpWarmupAttributesResponse;

    /**
     * Enable or disable the Deliverability dashboard. When you enable the Deliverability dashboard, you gain access to
     * reputation, deliverability, and other metrics for the domains that you use to send email. You also gain the ability
     * to perform predictive inbox placement tests. When you use the Deliverability dashboard, you pay a monthly
     * subscription charge, in addition to any other fees that you accrue by using Amazon SES and other Amazon Web Services
     * services. For more information about the features and cost of a Deliverability dashboard subscription, see Amazon SES
     * Pricing.
     *
     * @throws AlreadyExistsException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putDeliverabilityDashboardOption(
        PutDeliverabilityDashboardOptionRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutDeliverabilityDashboardOptionResponse;

    /**
     * Used to associate a configuration set with an email identity.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putEmailIdentityConfigurationSetAttributes(
        PutEmailIdentityConfigurationSetAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutEmailIdentityConfigurationSetAttributesResponse;

    /**
     * Used to enable or disable DKIM authentication for an email identity.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putEmailIdentityDkimAttributes(
        PutEmailIdentityDkimAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutEmailIdentityDkimAttributesResponse;

    /**
     * Used to configure or change the DKIM authentication settings for an email domain identity. You can use this operation
     * to do any of the following: Update the signing attributes for an identity that uses Bring Your Own DKIM (BYODKIM).
     * Update the key length that should be used for Easy DKIM. Change from using no DKIM authentication to using Easy DKIM.
     * Change from using no DKIM authentication to using BYODKIM. Change from using Easy DKIM to using BYODKIM. Change from
     * using BYODKIM to using Easy DKIM.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putEmailIdentityDkimSigningAttributes(
        PutEmailIdentityDkimSigningAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutEmailIdentityDkimSigningAttributesResponse;

    /**
     * Used to enable or disable feedback forwarding for an identity. This setting determines what happens when an identity
     * is used to send an email that results in a bounce or complaint event. If the value is true, you receive email
     * notifications when bounce or complaint events occur. These notifications are sent to the address that you specified
     * in the Return-Path header of the original email. You're required to have a method of tracking bounces and complaints.
     * If you haven't set up another mechanism for receiving bounce or complaint notifications (for example, by setting up
     * an event destination), you receive an email notification when these events occur (even if this setting is disabled).
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putEmailIdentityFeedbackAttributes(
        PutEmailIdentityFeedbackAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutEmailIdentityFeedbackAttributesResponse;

    /**
     * Used to enable or disable the custom Mail-From domain configuration for an email identity.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putEmailIdentityMailFromAttributes(
        PutEmailIdentityMailFromAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutEmailIdentityMailFromAttributesResponse;

    /**
     * Adds an email address to the suppression list for your account or for a specific tenant. To target a tenant's
     * suppression list, specify the TenantName parameter. If you omit TenantName, the address is added to the account-level
     * suppression list.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putSuppressedDestination(
        PutSuppressedDestinationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutSuppressedDestinationResponse;

    /**
     * Configure the suppression list preferences for a tenant. Use this operation to enable or disable tenant-level
     * suppression, or to change the suppressed reasons for a tenant. When you set the suppression scope to TENANT, Amazon
     * SES maintains a separate suppression list for the tenant. When you set the scope to ACCOUNT, the tenant uses the
     * account-level suppression list.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function putTenantSuppressionAttributes(
        PutTenantSuppressionAttributesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): PutTenantSuppressionAttributesResponse;

    /**
     * Composes an email message to multiple destinations.
     *
     * @throws AccountSuspendedException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws MailFromDomainNotVerifiedException
     * @throws MessageRejectedException
     * @throws NotFoundException
     * @throws SendingPausedException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function sendBulkEmail(
        SendBulkEmailRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SendBulkEmailResponse;

    /**
     * Adds an email address to the list of identities for your Amazon SES account in the current Amazon Web Services Region
     * and attempts to verify it. As a result of executing this operation, a customized verification email is sent to the
     * specified address. To use this operation, you must first create a custom verification email template. For more
     * information about creating and using custom verification email templates, see Using custom verification email
     * templates in the Amazon SES Developer Guide. You can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws MailFromDomainNotVerifiedException
     * @throws MessageRejectedException
     * @throws NotFoundException
     * @throws SendingPausedException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function sendCustomVerificationEmail(
        SendCustomVerificationEmailRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): SendCustomVerificationEmailResponse;

    /**
     * Sends an email message. You can use the Amazon SES API v2 to send the following types of messages: Simple – A
     * standard email message. When you create this type of message, you specify the sender, the recipient, and the message
     * body, and Amazon SES assembles the message for you. Raw – A raw, MIME-formatted email message. When you send this
     * type of email, you have to specify all of the message headers, as well as the message body. You can use this message
     * type to send messages that contain attachments. The message that you specify has to be a valid MIME message.
     * Templated – A message that contains personalization tags. When you send this type of email, Amazon SES API v2
     * automatically replaces the tags with values that you specify.
     *
     * @throws AccountSuspendedException
     * @throws BadRequestException
     * @throws LimitExceededException
     * @throws MailFromDomainNotVerifiedException
     * @throws MessageRejectedException
     * @throws NotFoundException
     * @throws SendingPausedException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function sendEmail(SendEmailRequest $input, ?RequestOverrideConfig $overrides = null): SendEmailResponse;

    /**
     * Add one or more tags (keys and values) to a specified resource. A tag is a label that you optionally define and
     * associate with a resource. Tags can help you categorize and manage resources in different ways, such as by purpose,
     * owner, environment, or other criteria. A resource can have as many as 50 tags. Each tag consists of a required tag
     * key and an associated tag value, both of which you define. A tag key is a general label that acts as a category for
     * more specific tag values. A tag value acts as a descriptor within a tag key.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function tagResource(
        TagResourceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): TagResourceResponse;

    /**
     * Creates a preview of the MIME content of an email when provided with a template and a set of replacement data. You
     * can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function testRenderEmailTemplate(
        TestRenderEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): TestRenderEmailTemplateResponse;

    /**
     * Remove one or more tags (keys and values) from a specified resource.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function untagResource(
        UntagResourceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UntagResourceResponse;

    /**
     * Updates an existing configuration set. This operation performs a partial update. Only the attributes that you include
     * in the request are updated; any omitted attribute is left unchanged.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateConfigurationSet(
        UpdateConfigurationSetRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateConfigurationSetResponse;

    /**
     * Update the configuration of an event destination for a configuration set. Events include message sends, deliveries,
     * opens, clicks, bounces, and complaints. Event destinations are places that you can send information about these
     * events to. For example, you can send event data to Amazon EventBridge and associate a rule to send the event to the
     * specified target.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateConfigurationSetEventDestination(
        UpdateConfigurationSetEventDestinationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateConfigurationSetEventDestinationResponse;

    /**
     * Updates a contact's preferences for a list. You must specify all existing topic preferences in the TopicPreferences
     * object, not just the ones that need updating; otherwise, all your existing preferences will be removed.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateContact(
        UpdateContactRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateContactResponse;

    /**
     * Updates contact list metadata. The request replaces the description and the topics of the contact list. If you don't
     * specify Description or Topics, Amazon SES API v2 removes it from the contact list. The contact attributes schema
     * changes only if you specify AttributesSchema. The request fails if it removes a topic that a configuration set uses
     * in its ContactListOptions, or if it specifies a different SubscriptionManagement value for an existing topic.
     *
     * @throws BadRequestException
     * @throws ConcurrentModificationException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateContactList(
        UpdateContactListRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateContactListResponse;

    /**
     * Updates an existing custom verification email template. For more information about custom verification email
     * templates, see Using custom verification email templates in the Amazon SES Developer Guide. You can execute this
     * operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateCustomVerificationEmailTemplate(
        UpdateCustomVerificationEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateCustomVerificationEmailTemplateResponse;

    /**
     * Updates the specified sending authorization policy for the given identity (an email address or a domain). This API
     * returns successfully even if a policy with the specified name does not exist. This API is for the identity owner
     * only. If you have not verified the identity, this API will return an error. Sending authorization is a feature that
     * enables an identity owner to authorize other senders to use its identities. For information about using sending
     * authorization, see the Amazon SES Developer Guide. You can execute this operation no more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateEmailIdentityPolicy(
        UpdateEmailIdentityPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateEmailIdentityPolicyResponse;

    /**
     * Updates an email template. Email templates enable you to send personalized email to one or more destinations in a
     * single API operation. For more information, see the Amazon SES Developer Guide. You can execute this operation no
     * more than once per second.
     *
     * @throws BadRequestException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateEmailTemplate(
        UpdateEmailTemplateRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateEmailTemplateResponse;

    /**
     * Records your decision on a recommendation in your Amazon SES account in the current Amazon Web Services Region.
     * ACCEPTED lets Amazon SES make the change that the recommendation's action describes. REJECTED declines the change. A
     * successful response confirms that your decision is recorded. Action execution is asynchronous. Use GetRecommendation
     * to check progress. An action status of SUCCESS means the action completed. A recommendation status of FIXED means the
     * success condition has been met. Retry a failed request with the same decision. Repeating a recorded decision
     * preserves it. Retrying ACCEPTED can resume action execution. ConflictException indicates that the decision conflicts
     * with the recommendation's current state. BadRequestException indicates a request with no decision to record, because
     * it omits the optional Status. NotFoundException indicates that the recommendation or action is unavailable.
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws InternalServiceErrorException
     * @throws NotFoundException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateRecommendation(
        UpdateRecommendationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateRecommendationResponse;

    /**
     * Update the customer-managed sending status for a reputation entity. This allows you to enable, disable, or reinstate
     * sending for the entity. The customer-managed status works in conjunction with the Amazon Web Services Amazon
     * SES-managed status to determine the overall sending capability. When you update the customer-managed status, the
     * Amazon Web Services Amazon SES-managed status remains unchanged. If Amazon Web Services Amazon SES has disabled the
     * entity, it will not be allowed to send regardless of the customer-managed status setting. When you reinstate an
     * entity through the customer-managed status, it can continue sending only if the Amazon Web Services Amazon
     * SES-managed status also permits sending, even if there are active reputation findings, until the findings are
     * resolved or new violations occur.
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateReputationEntityCustomerManagedStatus(
        UpdateReputationEntityCustomerManagedStatusRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateReputationEntityCustomerManagedStatusResponse;

    /**
     * Update the reputation management policy for a reputation entity. The policy determines how the entity responds to
     * reputation findings, such as automatically pausing sending when certain thresholds are exceeded. Reputation
     * management policies are Amazon Web Services Amazon SES-managed (predefined policies). You can select from none,
     * standard, and strict policies.
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws TooManyRequestsException
     * @throws Sesv2Exception
     */
    public function updateReputationEntityPolicy(
        UpdateReputationEntityPolicyRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UpdateReputationEntityPolicyResponse;
}
