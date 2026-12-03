<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns;

use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\TypeRegistryDeserializeTrait;
use Smithy\Core\Serde\TypeRegistryInterface;

/**
 * Shape-ID registry for the Sns service.
 *
 * Populated once at codegen time from the service closure. Callers
 * use `schemaFor` for lazy schema resolution, `classFor` for the
 * class name when they need to reflect on the generated type, and
 * `shapeIdFor` for the inverse lookup keyed by class. `deserialize`
 * builds the registered shape that a document's discriminator names.
 */
final class SnsTypeRegistry implements TypeRegistryInterface
{
    use TypeRegistryDeserializeTrait;

    /**
     * @var array<string, class-string>
     */
    private const CLASSES_BY_SHAPE_ID = [
        'com.amazonaws.sns#AddPermissionInput' => 'Aws\\Services\\Sns\\Input\\AddPermissionInput',
        'com.amazonaws.sns#AuthorizationErrorException' => 'Aws\\Services\\Sns\\Exception\\AuthorizationErrorException',
        'com.amazonaws.sns#BatchEntryIdsNotDistinctException' => 'Aws\\Services\\Sns\\Exception\\BatchEntryIdsNotDistinctException',
        'com.amazonaws.sns#BatchRequestTooLongException' => 'Aws\\Services\\Sns\\Exception\\BatchRequestTooLongException',
        'com.amazonaws.sns#BatchResultErrorEntry' => 'Aws\\Services\\Sns\\Shape\\BatchResultErrorEntry',
        'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutInput' => 'Aws\\Services\\Sns\\Input\\CheckIfPhoneNumberIsOptedOutInput',
        'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutResponse' => 'Aws\\Services\\Sns\\Output\\CheckIfPhoneNumberIsOptedOutResponse',
        'com.amazonaws.sns#ConcurrentAccessException' => 'Aws\\Services\\Sns\\Exception\\ConcurrentAccessException',
        'com.amazonaws.sns#ConfirmSubscriptionInput' => 'Aws\\Services\\Sns\\Input\\ConfirmSubscriptionInput',
        'com.amazonaws.sns#ConfirmSubscriptionResponse' => 'Aws\\Services\\Sns\\Output\\ConfirmSubscriptionResponse',
        'com.amazonaws.sns#CreateEndpointResponse' => 'Aws\\Services\\Sns\\Output\\CreateEndpointResponse',
        'com.amazonaws.sns#CreatePlatformApplicationInput' => 'Aws\\Services\\Sns\\Input\\CreatePlatformApplicationInput',
        'com.amazonaws.sns#CreatePlatformApplicationResponse' => 'Aws\\Services\\Sns\\Output\\CreatePlatformApplicationResponse',
        'com.amazonaws.sns#CreatePlatformEndpointInput' => 'Aws\\Services\\Sns\\Input\\CreatePlatformEndpointInput',
        'com.amazonaws.sns#CreateSMSSandboxPhoneNumberInput' => 'Aws\\Services\\Sns\\Input\\CreateSMSSandboxPhoneNumberInput',
        'com.amazonaws.sns#CreateSMSSandboxPhoneNumberResult' => 'Aws\\Services\\Sns\\Output\\CreateSMSSandboxPhoneNumberResult',
        'com.amazonaws.sns#CreateTopicInput' => 'Aws\\Services\\Sns\\Input\\CreateTopicInput',
        'com.amazonaws.sns#CreateTopicResponse' => 'Aws\\Services\\Sns\\Output\\CreateTopicResponse',
        'com.amazonaws.sns#DeleteEndpointInput' => 'Aws\\Services\\Sns\\Input\\DeleteEndpointInput',
        'com.amazonaws.sns#DeletePlatformApplicationInput' => 'Aws\\Services\\Sns\\Input\\DeletePlatformApplicationInput',
        'com.amazonaws.sns#DeleteSMSSandboxPhoneNumberInput' => 'Aws\\Services\\Sns\\Input\\DeleteSMSSandboxPhoneNumberInput',
        'com.amazonaws.sns#DeleteSMSSandboxPhoneNumberResult' => 'Aws\\Services\\Sns\\Output\\DeleteSMSSandboxPhoneNumberResult',
        'com.amazonaws.sns#DeleteTopicInput' => 'Aws\\Services\\Sns\\Input\\DeleteTopicInput',
        'com.amazonaws.sns#EmptyBatchRequestException' => 'Aws\\Services\\Sns\\Exception\\EmptyBatchRequestException',
        'com.amazonaws.sns#Endpoint' => 'Aws\\Services\\Sns\\Shape\\Endpoint',
        'com.amazonaws.sns#EndpointDisabledException' => 'Aws\\Services\\Sns\\Exception\\EndpointDisabledException',
        'com.amazonaws.sns#FilterPolicyLimitExceededException' => 'Aws\\Services\\Sns\\Exception\\FilterPolicyLimitExceededException',
        'com.amazonaws.sns#GetDataProtectionPolicyInput' => 'Aws\\Services\\Sns\\Input\\GetDataProtectionPolicyInput',
        'com.amazonaws.sns#GetDataProtectionPolicyResponse' => 'Aws\\Services\\Sns\\Output\\GetDataProtectionPolicyResponse',
        'com.amazonaws.sns#GetEndpointAttributesInput' => 'Aws\\Services\\Sns\\Input\\GetEndpointAttributesInput',
        'com.amazonaws.sns#GetEndpointAttributesResponse' => 'Aws\\Services\\Sns\\Output\\GetEndpointAttributesResponse',
        'com.amazonaws.sns#GetPlatformApplicationAttributesInput' => 'Aws\\Services\\Sns\\Input\\GetPlatformApplicationAttributesInput',
        'com.amazonaws.sns#GetPlatformApplicationAttributesResponse' => 'Aws\\Services\\Sns\\Output\\GetPlatformApplicationAttributesResponse',
        'com.amazonaws.sns#GetSMSAttributesInput' => 'Aws\\Services\\Sns\\Input\\GetSMSAttributesInput',
        'com.amazonaws.sns#GetSMSAttributesResponse' => 'Aws\\Services\\Sns\\Output\\GetSMSAttributesResponse',
        'com.amazonaws.sns#GetSMSSandboxAccountStatusInput' => 'Aws\\Services\\Sns\\Input\\GetSMSSandboxAccountStatusInput',
        'com.amazonaws.sns#GetSMSSandboxAccountStatusResult' => 'Aws\\Services\\Sns\\Output\\GetSMSSandboxAccountStatusResult',
        'com.amazonaws.sns#GetSubscriptionAttributesInput' => 'Aws\\Services\\Sns\\Input\\GetSubscriptionAttributesInput',
        'com.amazonaws.sns#GetSubscriptionAttributesResponse' => 'Aws\\Services\\Sns\\Output\\GetSubscriptionAttributesResponse',
        'com.amazonaws.sns#GetTopicAttributesInput' => 'Aws\\Services\\Sns\\Input\\GetTopicAttributesInput',
        'com.amazonaws.sns#GetTopicAttributesResponse' => 'Aws\\Services\\Sns\\Output\\GetTopicAttributesResponse',
        'com.amazonaws.sns#InternalErrorException' => 'Aws\\Services\\Sns\\Exception\\InternalErrorException',
        'com.amazonaws.sns#InvalidBatchEntryIdException' => 'Aws\\Services\\Sns\\Exception\\InvalidBatchEntryIdException',
        'com.amazonaws.sns#InvalidParameterException' => 'Aws\\Services\\Sns\\Exception\\InvalidParameterException',
        'com.amazonaws.sns#InvalidParameterValueException' => 'Aws\\Services\\Sns\\Exception\\InvalidParameterValueException',
        'com.amazonaws.sns#InvalidSecurityException' => 'Aws\\Services\\Sns\\Exception\\InvalidSecurityException',
        'com.amazonaws.sns#InvalidStateException' => 'Aws\\Services\\Sns\\Exception\\InvalidStateException',
        'com.amazonaws.sns#KMSAccessDeniedException' => 'Aws\\Services\\Sns\\Exception\\KMSAccessDeniedException',
        'com.amazonaws.sns#KMSDisabledException' => 'Aws\\Services\\Sns\\Exception\\KMSDisabledException',
        'com.amazonaws.sns#KMSInvalidStateException' => 'Aws\\Services\\Sns\\Exception\\KMSInvalidStateException',
        'com.amazonaws.sns#KMSNotFoundException' => 'Aws\\Services\\Sns\\Exception\\KMSNotFoundException',
        'com.amazonaws.sns#KMSOptInRequired' => 'Aws\\Services\\Sns\\Exception\\KMSOptInRequiredException',
        'com.amazonaws.sns#KMSThrottlingException' => 'Aws\\Services\\Sns\\Exception\\KMSThrottlingException',
        'com.amazonaws.sns#LanguageCodeString' => 'Aws\\Services\\Sns\\Shape\\LanguageCodeString',
        'com.amazonaws.sns#ListEndpointsByPlatformApplicationInput' => 'Aws\\Services\\Sns\\Input\\ListEndpointsByPlatformApplicationInput',
        'com.amazonaws.sns#ListEndpointsByPlatformApplicationResponse' => 'Aws\\Services\\Sns\\Output\\ListEndpointsByPlatformApplicationResponse',
        'com.amazonaws.sns#ListOriginationNumbersRequest' => 'Aws\\Services\\Sns\\Input\\ListOriginationNumbersRequest',
        'com.amazonaws.sns#ListOriginationNumbersResult' => 'Aws\\Services\\Sns\\Output\\ListOriginationNumbersResult',
        'com.amazonaws.sns#ListPhoneNumbersOptedOutInput' => 'Aws\\Services\\Sns\\Input\\ListPhoneNumbersOptedOutInput',
        'com.amazonaws.sns#ListPhoneNumbersOptedOutResponse' => 'Aws\\Services\\Sns\\Output\\ListPhoneNumbersOptedOutResponse',
        'com.amazonaws.sns#ListPlatformApplicationsInput' => 'Aws\\Services\\Sns\\Input\\ListPlatformApplicationsInput',
        'com.amazonaws.sns#ListPlatformApplicationsResponse' => 'Aws\\Services\\Sns\\Output\\ListPlatformApplicationsResponse',
        'com.amazonaws.sns#ListSMSSandboxPhoneNumbersInput' => 'Aws\\Services\\Sns\\Input\\ListSMSSandboxPhoneNumbersInput',
        'com.amazonaws.sns#ListSMSSandboxPhoneNumbersResult' => 'Aws\\Services\\Sns\\Output\\ListSMSSandboxPhoneNumbersResult',
        'com.amazonaws.sns#ListSubscriptionsByTopicInput' => 'Aws\\Services\\Sns\\Input\\ListSubscriptionsByTopicInput',
        'com.amazonaws.sns#ListSubscriptionsByTopicResponse' => 'Aws\\Services\\Sns\\Output\\ListSubscriptionsByTopicResponse',
        'com.amazonaws.sns#ListSubscriptionsInput' => 'Aws\\Services\\Sns\\Input\\ListSubscriptionsInput',
        'com.amazonaws.sns#ListSubscriptionsResponse' => 'Aws\\Services\\Sns\\Output\\ListSubscriptionsResponse',
        'com.amazonaws.sns#ListTagsForResourceRequest' => 'Aws\\Services\\Sns\\Input\\ListTagsForResourceRequest',
        'com.amazonaws.sns#ListTagsForResourceResponse' => 'Aws\\Services\\Sns\\Output\\ListTagsForResourceResponse',
        'com.amazonaws.sns#ListTopicsInput' => 'Aws\\Services\\Sns\\Input\\ListTopicsInput',
        'com.amazonaws.sns#ListTopicsResponse' => 'Aws\\Services\\Sns\\Output\\ListTopicsResponse',
        'com.amazonaws.sns#MessageAttributeValue' => 'Aws\\Services\\Sns\\Shape\\MessageAttributeValue',
        'com.amazonaws.sns#NotFoundException' => 'Aws\\Services\\Sns\\Exception\\NotFoundException',
        'com.amazonaws.sns#NumberCapability' => 'Aws\\Services\\Sns\\Shape\\NumberCapability',
        'com.amazonaws.sns#OptInPhoneNumberInput' => 'Aws\\Services\\Sns\\Input\\OptInPhoneNumberInput',
        'com.amazonaws.sns#OptInPhoneNumberResponse' => 'Aws\\Services\\Sns\\Output\\OptInPhoneNumberResponse',
        'com.amazonaws.sns#OptedOutException' => 'Aws\\Services\\Sns\\Exception\\OptedOutException',
        'com.amazonaws.sns#PhoneNumberInformation' => 'Aws\\Services\\Sns\\Shape\\PhoneNumberInformation',
        'com.amazonaws.sns#PlatformApplication' => 'Aws\\Services\\Sns\\Shape\\PlatformApplication',
        'com.amazonaws.sns#PlatformApplicationDisabledException' => 'Aws\\Services\\Sns\\Exception\\PlatformApplicationDisabledException',
        'com.amazonaws.sns#PublishBatchInput' => 'Aws\\Services\\Sns\\Input\\PublishBatchInput',
        'com.amazonaws.sns#PublishBatchRequestEntry' => 'Aws\\Services\\Sns\\Shape\\PublishBatchRequestEntry',
        'com.amazonaws.sns#PublishBatchResponse' => 'Aws\\Services\\Sns\\Output\\PublishBatchResponse',
        'com.amazonaws.sns#PublishBatchResultEntry' => 'Aws\\Services\\Sns\\Shape\\PublishBatchResultEntry',
        'com.amazonaws.sns#PublishInput' => 'Aws\\Services\\Sns\\Input\\PublishInput',
        'com.amazonaws.sns#PublishResponse' => 'Aws\\Services\\Sns\\Output\\PublishResponse',
        'com.amazonaws.sns#PutDataProtectionPolicyInput' => 'Aws\\Services\\Sns\\Input\\PutDataProtectionPolicyInput',
        'com.amazonaws.sns#RemovePermissionInput' => 'Aws\\Services\\Sns\\Input\\RemovePermissionInput',
        'com.amazonaws.sns#ReplayLimitExceededException' => 'Aws\\Services\\Sns\\Exception\\ReplayLimitExceededException',
        'com.amazonaws.sns#ResourceNotFoundException' => 'Aws\\Services\\Sns\\Exception\\ResourceNotFoundException',
        'com.amazonaws.sns#RouteType' => 'Aws\\Services\\Sns\\Shape\\RouteType',
        'com.amazonaws.sns#SMSSandboxPhoneNumber' => 'Aws\\Services\\Sns\\Shape\\SMSSandboxPhoneNumber',
        'com.amazonaws.sns#SMSSandboxPhoneNumberVerificationStatus' => 'Aws\\Services\\Sns\\Shape\\SMSSandboxPhoneNumberVerificationStatus',
        'com.amazonaws.sns#SetEndpointAttributesInput' => 'Aws\\Services\\Sns\\Input\\SetEndpointAttributesInput',
        'com.amazonaws.sns#SetPlatformApplicationAttributesInput' => 'Aws\\Services\\Sns\\Input\\SetPlatformApplicationAttributesInput',
        'com.amazonaws.sns#SetSMSAttributesInput' => 'Aws\\Services\\Sns\\Input\\SetSMSAttributesInput',
        'com.amazonaws.sns#SetSMSAttributesResponse' => 'Aws\\Services\\Sns\\Output\\SetSMSAttributesResponse',
        'com.amazonaws.sns#SetSubscriptionAttributesInput' => 'Aws\\Services\\Sns\\Input\\SetSubscriptionAttributesInput',
        'com.amazonaws.sns#SetTopicAttributesInput' => 'Aws\\Services\\Sns\\Input\\SetTopicAttributesInput',
        'com.amazonaws.sns#StaleTagException' => 'Aws\\Services\\Sns\\Exception\\StaleTagException',
        'com.amazonaws.sns#SubscribeInput' => 'Aws\\Services\\Sns\\Input\\SubscribeInput',
        'com.amazonaws.sns#SubscribeResponse' => 'Aws\\Services\\Sns\\Output\\SubscribeResponse',
        'com.amazonaws.sns#Subscription' => 'Aws\\Services\\Sns\\Shape\\Subscription',
        'com.amazonaws.sns#SubscriptionLimitExceededException' => 'Aws\\Services\\Sns\\Exception\\SubscriptionLimitExceededException',
        'com.amazonaws.sns#Tag' => 'Aws\\Services\\Sns\\Shape\\Tag',
        'com.amazonaws.sns#TagLimitExceededException' => 'Aws\\Services\\Sns\\Exception\\TagLimitExceededException',
        'com.amazonaws.sns#TagPolicyException' => 'Aws\\Services\\Sns\\Exception\\TagPolicyException',
        'com.amazonaws.sns#TagResourceRequest' => 'Aws\\Services\\Sns\\Input\\TagResourceRequest',
        'com.amazonaws.sns#TagResourceResponse' => 'Aws\\Services\\Sns\\Output\\TagResourceResponse',
        'com.amazonaws.sns#ThrottledException' => 'Aws\\Services\\Sns\\Exception\\ThrottledException',
        'com.amazonaws.sns#TooManyEntriesInBatchRequestException' => 'Aws\\Services\\Sns\\Exception\\TooManyEntriesInBatchRequestException',
        'com.amazonaws.sns#Topic' => 'Aws\\Services\\Sns\\Shape\\Topic',
        'com.amazonaws.sns#TopicLimitExceededException' => 'Aws\\Services\\Sns\\Exception\\TopicLimitExceededException',
        'com.amazonaws.sns#UnsubscribeInput' => 'Aws\\Services\\Sns\\Input\\UnsubscribeInput',
        'com.amazonaws.sns#UntagResourceRequest' => 'Aws\\Services\\Sns\\Input\\UntagResourceRequest',
        'com.amazonaws.sns#UntagResourceResponse' => 'Aws\\Services\\Sns\\Output\\UntagResourceResponse',
        'com.amazonaws.sns#UserErrorException' => 'Aws\\Services\\Sns\\Exception\\UserErrorException',
        'com.amazonaws.sns#ValidationException' => 'Aws\\Services\\Sns\\Exception\\ValidationException',
        'com.amazonaws.sns#VerificationException' => 'Aws\\Services\\Sns\\Exception\\VerificationException',
        'com.amazonaws.sns#VerifySMSSandboxPhoneNumberInput' => 'Aws\\Services\\Sns\\Input\\VerifySMSSandboxPhoneNumberInput',
        'com.amazonaws.sns#VerifySMSSandboxPhoneNumberResult' => 'Aws\\Services\\Sns\\Output\\VerifySMSSandboxPhoneNumberResult'
    ];

    /**
     * @var array<class-string, string>
     */
    private const SHAPE_IDS_BY_CLASS = [
        'Aws\\Services\\Sns\\Input\\AddPermissionInput' => 'com.amazonaws.sns#AddPermissionInput',
        'Aws\\Services\\Sns\\Exception\\AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'Aws\\Services\\Sns\\Exception\\BatchEntryIdsNotDistinctException' => 'com.amazonaws.sns#BatchEntryIdsNotDistinctException',
        'Aws\\Services\\Sns\\Exception\\BatchRequestTooLongException' => 'com.amazonaws.sns#BatchRequestTooLongException',
        'Aws\\Services\\Sns\\Shape\\BatchResultErrorEntry' => 'com.amazonaws.sns#BatchResultErrorEntry',
        'Aws\\Services\\Sns\\Input\\CheckIfPhoneNumberIsOptedOutInput' => 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutInput',
        'Aws\\Services\\Sns\\Output\\CheckIfPhoneNumberIsOptedOutResponse' => 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutResponse',
        'Aws\\Services\\Sns\\Exception\\ConcurrentAccessException' => 'com.amazonaws.sns#ConcurrentAccessException',
        'Aws\\Services\\Sns\\Input\\ConfirmSubscriptionInput' => 'com.amazonaws.sns#ConfirmSubscriptionInput',
        'Aws\\Services\\Sns\\Output\\ConfirmSubscriptionResponse' => 'com.amazonaws.sns#ConfirmSubscriptionResponse',
        'Aws\\Services\\Sns\\Output\\CreateEndpointResponse' => 'com.amazonaws.sns#CreateEndpointResponse',
        'Aws\\Services\\Sns\\Input\\CreatePlatformApplicationInput' => 'com.amazonaws.sns#CreatePlatformApplicationInput',
        'Aws\\Services\\Sns\\Output\\CreatePlatformApplicationResponse' => 'com.amazonaws.sns#CreatePlatformApplicationResponse',
        'Aws\\Services\\Sns\\Input\\CreatePlatformEndpointInput' => 'com.amazonaws.sns#CreatePlatformEndpointInput',
        'Aws\\Services\\Sns\\Input\\CreateSMSSandboxPhoneNumberInput' => 'com.amazonaws.sns#CreateSMSSandboxPhoneNumberInput',
        'Aws\\Services\\Sns\\Output\\CreateSMSSandboxPhoneNumberResult' => 'com.amazonaws.sns#CreateSMSSandboxPhoneNumberResult',
        'Aws\\Services\\Sns\\Input\\CreateTopicInput' => 'com.amazonaws.sns#CreateTopicInput',
        'Aws\\Services\\Sns\\Output\\CreateTopicResponse' => 'com.amazonaws.sns#CreateTopicResponse',
        'Aws\\Services\\Sns\\Input\\DeleteEndpointInput' => 'com.amazonaws.sns#DeleteEndpointInput',
        'Aws\\Services\\Sns\\Input\\DeletePlatformApplicationInput' => 'com.amazonaws.sns#DeletePlatformApplicationInput',
        'Aws\\Services\\Sns\\Input\\DeleteSMSSandboxPhoneNumberInput' => 'com.amazonaws.sns#DeleteSMSSandboxPhoneNumberInput',
        'Aws\\Services\\Sns\\Output\\DeleteSMSSandboxPhoneNumberResult' => 'com.amazonaws.sns#DeleteSMSSandboxPhoneNumberResult',
        'Aws\\Services\\Sns\\Input\\DeleteTopicInput' => 'com.amazonaws.sns#DeleteTopicInput',
        'Aws\\Services\\Sns\\Exception\\EmptyBatchRequestException' => 'com.amazonaws.sns#EmptyBatchRequestException',
        'Aws\\Services\\Sns\\Shape\\Endpoint' => 'com.amazonaws.sns#Endpoint',
        'Aws\\Services\\Sns\\Exception\\EndpointDisabledException' => 'com.amazonaws.sns#EndpointDisabledException',
        'Aws\\Services\\Sns\\Exception\\FilterPolicyLimitExceededException' => 'com.amazonaws.sns#FilterPolicyLimitExceededException',
        'Aws\\Services\\Sns\\Input\\GetDataProtectionPolicyInput' => 'com.amazonaws.sns#GetDataProtectionPolicyInput',
        'Aws\\Services\\Sns\\Output\\GetDataProtectionPolicyResponse' => 'com.amazonaws.sns#GetDataProtectionPolicyResponse',
        'Aws\\Services\\Sns\\Input\\GetEndpointAttributesInput' => 'com.amazonaws.sns#GetEndpointAttributesInput',
        'Aws\\Services\\Sns\\Output\\GetEndpointAttributesResponse' => 'com.amazonaws.sns#GetEndpointAttributesResponse',
        'Aws\\Services\\Sns\\Input\\GetPlatformApplicationAttributesInput' => 'com.amazonaws.sns#GetPlatformApplicationAttributesInput',
        'Aws\\Services\\Sns\\Output\\GetPlatformApplicationAttributesResponse' => 'com.amazonaws.sns#GetPlatformApplicationAttributesResponse',
        'Aws\\Services\\Sns\\Input\\GetSMSAttributesInput' => 'com.amazonaws.sns#GetSMSAttributesInput',
        'Aws\\Services\\Sns\\Output\\GetSMSAttributesResponse' => 'com.amazonaws.sns#GetSMSAttributesResponse',
        'Aws\\Services\\Sns\\Input\\GetSMSSandboxAccountStatusInput' => 'com.amazonaws.sns#GetSMSSandboxAccountStatusInput',
        'Aws\\Services\\Sns\\Output\\GetSMSSandboxAccountStatusResult' => 'com.amazonaws.sns#GetSMSSandboxAccountStatusResult',
        'Aws\\Services\\Sns\\Input\\GetSubscriptionAttributesInput' => 'com.amazonaws.sns#GetSubscriptionAttributesInput',
        'Aws\\Services\\Sns\\Output\\GetSubscriptionAttributesResponse' => 'com.amazonaws.sns#GetSubscriptionAttributesResponse',
        'Aws\\Services\\Sns\\Input\\GetTopicAttributesInput' => 'com.amazonaws.sns#GetTopicAttributesInput',
        'Aws\\Services\\Sns\\Output\\GetTopicAttributesResponse' => 'com.amazonaws.sns#GetTopicAttributesResponse',
        'Aws\\Services\\Sns\\Exception\\InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'Aws\\Services\\Sns\\Exception\\InvalidBatchEntryIdException' => 'com.amazonaws.sns#InvalidBatchEntryIdException',
        'Aws\\Services\\Sns\\Exception\\InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'Aws\\Services\\Sns\\Exception\\InvalidParameterValueException' => 'com.amazonaws.sns#InvalidParameterValueException',
        'Aws\\Services\\Sns\\Exception\\InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'Aws\\Services\\Sns\\Exception\\InvalidStateException' => 'com.amazonaws.sns#InvalidStateException',
        'Aws\\Services\\Sns\\Exception\\KMSAccessDeniedException' => 'com.amazonaws.sns#KMSAccessDeniedException',
        'Aws\\Services\\Sns\\Exception\\KMSDisabledException' => 'com.amazonaws.sns#KMSDisabledException',
        'Aws\\Services\\Sns\\Exception\\KMSInvalidStateException' => 'com.amazonaws.sns#KMSInvalidStateException',
        'Aws\\Services\\Sns\\Exception\\KMSNotFoundException' => 'com.amazonaws.sns#KMSNotFoundException',
        'Aws\\Services\\Sns\\Exception\\KMSOptInRequiredException' => 'com.amazonaws.sns#KMSOptInRequired',
        'Aws\\Services\\Sns\\Exception\\KMSThrottlingException' => 'com.amazonaws.sns#KMSThrottlingException',
        'Aws\\Services\\Sns\\Shape\\LanguageCodeString' => 'com.amazonaws.sns#LanguageCodeString',
        'Aws\\Services\\Sns\\Input\\ListEndpointsByPlatformApplicationInput' => 'com.amazonaws.sns#ListEndpointsByPlatformApplicationInput',
        'Aws\\Services\\Sns\\Output\\ListEndpointsByPlatformApplicationResponse' => 'com.amazonaws.sns#ListEndpointsByPlatformApplicationResponse',
        'Aws\\Services\\Sns\\Input\\ListOriginationNumbersRequest' => 'com.amazonaws.sns#ListOriginationNumbersRequest',
        'Aws\\Services\\Sns\\Output\\ListOriginationNumbersResult' => 'com.amazonaws.sns#ListOriginationNumbersResult',
        'Aws\\Services\\Sns\\Input\\ListPhoneNumbersOptedOutInput' => 'com.amazonaws.sns#ListPhoneNumbersOptedOutInput',
        'Aws\\Services\\Sns\\Output\\ListPhoneNumbersOptedOutResponse' => 'com.amazonaws.sns#ListPhoneNumbersOptedOutResponse',
        'Aws\\Services\\Sns\\Input\\ListPlatformApplicationsInput' => 'com.amazonaws.sns#ListPlatformApplicationsInput',
        'Aws\\Services\\Sns\\Output\\ListPlatformApplicationsResponse' => 'com.amazonaws.sns#ListPlatformApplicationsResponse',
        'Aws\\Services\\Sns\\Input\\ListSMSSandboxPhoneNumbersInput' => 'com.amazonaws.sns#ListSMSSandboxPhoneNumbersInput',
        'Aws\\Services\\Sns\\Output\\ListSMSSandboxPhoneNumbersResult' => 'com.amazonaws.sns#ListSMSSandboxPhoneNumbersResult',
        'Aws\\Services\\Sns\\Input\\ListSubscriptionsByTopicInput' => 'com.amazonaws.sns#ListSubscriptionsByTopicInput',
        'Aws\\Services\\Sns\\Output\\ListSubscriptionsByTopicResponse' => 'com.amazonaws.sns#ListSubscriptionsByTopicResponse',
        'Aws\\Services\\Sns\\Input\\ListSubscriptionsInput' => 'com.amazonaws.sns#ListSubscriptionsInput',
        'Aws\\Services\\Sns\\Output\\ListSubscriptionsResponse' => 'com.amazonaws.sns#ListSubscriptionsResponse',
        'Aws\\Services\\Sns\\Input\\ListTagsForResourceRequest' => 'com.amazonaws.sns#ListTagsForResourceRequest',
        'Aws\\Services\\Sns\\Output\\ListTagsForResourceResponse' => 'com.amazonaws.sns#ListTagsForResourceResponse',
        'Aws\\Services\\Sns\\Input\\ListTopicsInput' => 'com.amazonaws.sns#ListTopicsInput',
        'Aws\\Services\\Sns\\Output\\ListTopicsResponse' => 'com.amazonaws.sns#ListTopicsResponse',
        'Aws\\Services\\Sns\\Shape\\MessageAttributeValue' => 'com.amazonaws.sns#MessageAttributeValue',
        'Aws\\Services\\Sns\\Exception\\NotFoundException' => 'com.amazonaws.sns#NotFoundException',
        'Aws\\Services\\Sns\\Shape\\NumberCapability' => 'com.amazonaws.sns#NumberCapability',
        'Aws\\Services\\Sns\\Input\\OptInPhoneNumberInput' => 'com.amazonaws.sns#OptInPhoneNumberInput',
        'Aws\\Services\\Sns\\Output\\OptInPhoneNumberResponse' => 'com.amazonaws.sns#OptInPhoneNumberResponse',
        'Aws\\Services\\Sns\\Exception\\OptedOutException' => 'com.amazonaws.sns#OptedOutException',
        'Aws\\Services\\Sns\\Shape\\PhoneNumberInformation' => 'com.amazonaws.sns#PhoneNumberInformation',
        'Aws\\Services\\Sns\\Shape\\PlatformApplication' => 'com.amazonaws.sns#PlatformApplication',
        'Aws\\Services\\Sns\\Exception\\PlatformApplicationDisabledException' => 'com.amazonaws.sns#PlatformApplicationDisabledException',
        'Aws\\Services\\Sns\\Input\\PublishBatchInput' => 'com.amazonaws.sns#PublishBatchInput',
        'Aws\\Services\\Sns\\Shape\\PublishBatchRequestEntry' => 'com.amazonaws.sns#PublishBatchRequestEntry',
        'Aws\\Services\\Sns\\Output\\PublishBatchResponse' => 'com.amazonaws.sns#PublishBatchResponse',
        'Aws\\Services\\Sns\\Shape\\PublishBatchResultEntry' => 'com.amazonaws.sns#PublishBatchResultEntry',
        'Aws\\Services\\Sns\\Input\\PublishInput' => 'com.amazonaws.sns#PublishInput',
        'Aws\\Services\\Sns\\Output\\PublishResponse' => 'com.amazonaws.sns#PublishResponse',
        'Aws\\Services\\Sns\\Input\\PutDataProtectionPolicyInput' => 'com.amazonaws.sns#PutDataProtectionPolicyInput',
        'Aws\\Services\\Sns\\Input\\RemovePermissionInput' => 'com.amazonaws.sns#RemovePermissionInput',
        'Aws\\Services\\Sns\\Exception\\ReplayLimitExceededException' => 'com.amazonaws.sns#ReplayLimitExceededException',
        'Aws\\Services\\Sns\\Exception\\ResourceNotFoundException' => 'com.amazonaws.sns#ResourceNotFoundException',
        'Aws\\Services\\Sns\\Shape\\RouteType' => 'com.amazonaws.sns#RouteType',
        'Aws\\Services\\Sns\\Shape\\SMSSandboxPhoneNumber' => 'com.amazonaws.sns#SMSSandboxPhoneNumber',
        'Aws\\Services\\Sns\\Shape\\SMSSandboxPhoneNumberVerificationStatus' => 'com.amazonaws.sns#SMSSandboxPhoneNumberVerificationStatus',
        'Aws\\Services\\Sns\\Input\\SetEndpointAttributesInput' => 'com.amazonaws.sns#SetEndpointAttributesInput',
        'Aws\\Services\\Sns\\Input\\SetPlatformApplicationAttributesInput' => 'com.amazonaws.sns#SetPlatformApplicationAttributesInput',
        'Aws\\Services\\Sns\\Input\\SetSMSAttributesInput' => 'com.amazonaws.sns#SetSMSAttributesInput',
        'Aws\\Services\\Sns\\Output\\SetSMSAttributesResponse' => 'com.amazonaws.sns#SetSMSAttributesResponse',
        'Aws\\Services\\Sns\\Input\\SetSubscriptionAttributesInput' => 'com.amazonaws.sns#SetSubscriptionAttributesInput',
        'Aws\\Services\\Sns\\Input\\SetTopicAttributesInput' => 'com.amazonaws.sns#SetTopicAttributesInput',
        'Aws\\Services\\Sns\\Exception\\StaleTagException' => 'com.amazonaws.sns#StaleTagException',
        'Aws\\Services\\Sns\\Input\\SubscribeInput' => 'com.amazonaws.sns#SubscribeInput',
        'Aws\\Services\\Sns\\Output\\SubscribeResponse' => 'com.amazonaws.sns#SubscribeResponse',
        'Aws\\Services\\Sns\\Shape\\Subscription' => 'com.amazonaws.sns#Subscription',
        'Aws\\Services\\Sns\\Exception\\SubscriptionLimitExceededException' => 'com.amazonaws.sns#SubscriptionLimitExceededException',
        'Aws\\Services\\Sns\\Shape\\Tag' => 'com.amazonaws.sns#Tag',
        'Aws\\Services\\Sns\\Exception\\TagLimitExceededException' => 'com.amazonaws.sns#TagLimitExceededException',
        'Aws\\Services\\Sns\\Exception\\TagPolicyException' => 'com.amazonaws.sns#TagPolicyException',
        'Aws\\Services\\Sns\\Input\\TagResourceRequest' => 'com.amazonaws.sns#TagResourceRequest',
        'Aws\\Services\\Sns\\Output\\TagResourceResponse' => 'com.amazonaws.sns#TagResourceResponse',
        'Aws\\Services\\Sns\\Exception\\ThrottledException' => 'com.amazonaws.sns#ThrottledException',
        'Aws\\Services\\Sns\\Exception\\TooManyEntriesInBatchRequestException' => 'com.amazonaws.sns#TooManyEntriesInBatchRequestException',
        'Aws\\Services\\Sns\\Shape\\Topic' => 'com.amazonaws.sns#Topic',
        'Aws\\Services\\Sns\\Exception\\TopicLimitExceededException' => 'com.amazonaws.sns#TopicLimitExceededException',
        'Aws\\Services\\Sns\\Input\\UnsubscribeInput' => 'com.amazonaws.sns#UnsubscribeInput',
        'Aws\\Services\\Sns\\Input\\UntagResourceRequest' => 'com.amazonaws.sns#UntagResourceRequest',
        'Aws\\Services\\Sns\\Output\\UntagResourceResponse' => 'com.amazonaws.sns#UntagResourceResponse',
        'Aws\\Services\\Sns\\Exception\\UserErrorException' => 'com.amazonaws.sns#UserErrorException',
        'Aws\\Services\\Sns\\Exception\\ValidationException' => 'com.amazonaws.sns#ValidationException',
        'Aws\\Services\\Sns\\Exception\\VerificationException' => 'com.amazonaws.sns#VerificationException',
        'Aws\\Services\\Sns\\Input\\VerifySMSSandboxPhoneNumberInput' => 'com.amazonaws.sns#VerifySMSSandboxPhoneNumberInput',
        'Aws\\Services\\Sns\\Output\\VerifySMSSandboxPhoneNumberResult' => 'com.amazonaws.sns#VerifySMSSandboxPhoneNumberResult'
    ];

    /**
     * Return the generated class name for a Smithy shape ID,
     * or null when the ID is unknown to this service.
     */
    public function classFor(string $shapeId): ?string
    {
        return self::CLASSES_BY_SHAPE_ID[$shapeId] ?? null;
    }

    /**
     * Return the Smithy shape ID for a generated class.
     * Returns null when this codegen run did not produce the class.
     *
     * @param class-string $class
     */
    public function shapeIdFor(string $class): ?string
    {
        return self::SHAPE_IDS_BY_CLASS[$class] ?? null;
    }

    /**
     * Resolve a shape ID to its `Schema` object. Uses the generated
     * class's lazy `schema()` static, so schemas are only built the
     * first time they are accessed.
     *
     * Returns null when the shape ID is not registered.
     */
    public function schemaFor(string $shapeId): ?Schema
    {
        $class = self::CLASSES_BY_SHAPE_ID[$shapeId] ?? null;
        if ($class === null) {
            return null;
        }
        return \method_exists($class, 'schema') ? $class::schema() : null;
    }

    /**
     * Iterate every registered (shape ID, class-string) pair. Useful
     * for building higher-level indexes on top of the registry (a
     * category-scoped subset, a namespace filter, etc.).
     *
     * @return array<string, class-string>
     */
    public function all(): array
    {
        return self::CLASSES_BY_SHAPE_ID;
    }
}
