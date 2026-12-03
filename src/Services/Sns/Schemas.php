<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns;

use Aws\Services\Sns\Exception\AuthorizationErrorException;
use Aws\Services\Sns\Exception\BatchEntryIdsNotDistinctException;
use Aws\Services\Sns\Exception\BatchRequestTooLongException;
use Aws\Services\Sns\Exception\ConcurrentAccessException;
use Aws\Services\Sns\Exception\EmptyBatchRequestException;
use Aws\Services\Sns\Exception\EndpointDisabledException;
use Aws\Services\Sns\Exception\FilterPolicyLimitExceededException;
use Aws\Services\Sns\Exception\InternalErrorException;
use Aws\Services\Sns\Exception\InvalidBatchEntryIdException;
use Aws\Services\Sns\Exception\InvalidParameterException;
use Aws\Services\Sns\Exception\InvalidParameterValueException;
use Aws\Services\Sns\Exception\InvalidSecurityException;
use Aws\Services\Sns\Exception\InvalidStateException;
use Aws\Services\Sns\Exception\KMSAccessDeniedException;
use Aws\Services\Sns\Exception\KMSDisabledException;
use Aws\Services\Sns\Exception\KMSInvalidStateException;
use Aws\Services\Sns\Exception\KMSNotFoundException;
use Aws\Services\Sns\Exception\KMSOptInRequiredException;
use Aws\Services\Sns\Exception\KMSThrottlingException;
use Aws\Services\Sns\Exception\NotFoundException;
use Aws\Services\Sns\Exception\OptedOutException;
use Aws\Services\Sns\Exception\PlatformApplicationDisabledException;
use Aws\Services\Sns\Exception\ReplayLimitExceededException;
use Aws\Services\Sns\Exception\ResourceNotFoundException;
use Aws\Services\Sns\Exception\StaleTagException;
use Aws\Services\Sns\Exception\SubscriptionLimitExceededException;
use Aws\Services\Sns\Exception\TagLimitExceededException;
use Aws\Services\Sns\Exception\TagPolicyException;
use Aws\Services\Sns\Exception\ThrottledException;
use Aws\Services\Sns\Exception\TooManyEntriesInBatchRequestException;
use Aws\Services\Sns\Exception\TopicLimitExceededException;
use Aws\Services\Sns\Exception\UserErrorException;
use Aws\Services\Sns\Exception\ValidationException;
use Aws\Services\Sns\Exception\VerificationException;
use Aws\Services\Sns\Input\AddPermissionInput;
use Aws\Services\Sns\Input\CheckIfPhoneNumberIsOptedOutInput;
use Aws\Services\Sns\Input\ConfirmSubscriptionInput;
use Aws\Services\Sns\Input\CreatePlatformApplicationInput;
use Aws\Services\Sns\Input\CreatePlatformEndpointInput;
use Aws\Services\Sns\Input\CreateSMSSandboxPhoneNumberInput;
use Aws\Services\Sns\Input\CreateTopicInput;
use Aws\Services\Sns\Input\DeleteEndpointInput;
use Aws\Services\Sns\Input\DeletePlatformApplicationInput;
use Aws\Services\Sns\Input\DeleteSMSSandboxPhoneNumberInput;
use Aws\Services\Sns\Input\DeleteTopicInput;
use Aws\Services\Sns\Input\GetDataProtectionPolicyInput;
use Aws\Services\Sns\Input\GetEndpointAttributesInput;
use Aws\Services\Sns\Input\GetPlatformApplicationAttributesInput;
use Aws\Services\Sns\Input\GetSMSAttributesInput;
use Aws\Services\Sns\Input\GetSMSSandboxAccountStatusInput;
use Aws\Services\Sns\Input\GetSubscriptionAttributesInput;
use Aws\Services\Sns\Input\GetTopicAttributesInput;
use Aws\Services\Sns\Input\ListEndpointsByPlatformApplicationInput;
use Aws\Services\Sns\Input\ListOriginationNumbersRequest;
use Aws\Services\Sns\Input\ListPhoneNumbersOptedOutInput;
use Aws\Services\Sns\Input\ListPlatformApplicationsInput;
use Aws\Services\Sns\Input\ListSMSSandboxPhoneNumbersInput;
use Aws\Services\Sns\Input\ListSubscriptionsByTopicInput;
use Aws\Services\Sns\Input\ListSubscriptionsInput;
use Aws\Services\Sns\Input\ListTagsForResourceRequest;
use Aws\Services\Sns\Input\ListTopicsInput;
use Aws\Services\Sns\Input\OptInPhoneNumberInput;
use Aws\Services\Sns\Input\PublishBatchInput;
use Aws\Services\Sns\Input\PublishInput;
use Aws\Services\Sns\Input\PutDataProtectionPolicyInput;
use Aws\Services\Sns\Input\RemovePermissionInput;
use Aws\Services\Sns\Input\SetEndpointAttributesInput;
use Aws\Services\Sns\Input\SetPlatformApplicationAttributesInput;
use Aws\Services\Sns\Input\SetSMSAttributesInput;
use Aws\Services\Sns\Input\SetSubscriptionAttributesInput;
use Aws\Services\Sns\Input\SetTopicAttributesInput;
use Aws\Services\Sns\Input\SubscribeInput;
use Aws\Services\Sns\Input\TagResourceRequest;
use Aws\Services\Sns\Input\UnsubscribeInput;
use Aws\Services\Sns\Input\UntagResourceRequest;
use Aws\Services\Sns\Input\VerifySMSSandboxPhoneNumberInput;
use Aws\Services\Sns\Output\CheckIfPhoneNumberIsOptedOutResponse;
use Aws\Services\Sns\Output\ConfirmSubscriptionResponse;
use Aws\Services\Sns\Output\CreateEndpointResponse;
use Aws\Services\Sns\Output\CreatePlatformApplicationResponse;
use Aws\Services\Sns\Output\CreateSMSSandboxPhoneNumberResult;
use Aws\Services\Sns\Output\CreateTopicResponse;
use Aws\Services\Sns\Output\DeleteSMSSandboxPhoneNumberResult;
use Aws\Services\Sns\Output\GetDataProtectionPolicyResponse;
use Aws\Services\Sns\Output\GetEndpointAttributesResponse;
use Aws\Services\Sns\Output\GetPlatformApplicationAttributesResponse;
use Aws\Services\Sns\Output\GetSMSAttributesResponse;
use Aws\Services\Sns\Output\GetSMSSandboxAccountStatusResult;
use Aws\Services\Sns\Output\GetSubscriptionAttributesResponse;
use Aws\Services\Sns\Output\GetTopicAttributesResponse;
use Aws\Services\Sns\Output\ListEndpointsByPlatformApplicationResponse;
use Aws\Services\Sns\Output\ListOriginationNumbersResult;
use Aws\Services\Sns\Output\ListPhoneNumbersOptedOutResponse;
use Aws\Services\Sns\Output\ListPlatformApplicationsResponse;
use Aws\Services\Sns\Output\ListSMSSandboxPhoneNumbersResult;
use Aws\Services\Sns\Output\ListSubscriptionsByTopicResponse;
use Aws\Services\Sns\Output\ListSubscriptionsResponse;
use Aws\Services\Sns\Output\ListTagsForResourceResponse;
use Aws\Services\Sns\Output\ListTopicsResponse;
use Aws\Services\Sns\Output\OptInPhoneNumberResponse;
use Aws\Services\Sns\Output\PublishBatchResponse;
use Aws\Services\Sns\Output\PublishResponse;
use Aws\Services\Sns\Output\SetSMSAttributesResponse;
use Aws\Services\Sns\Output\SubscribeResponse;
use Aws\Services\Sns\Output\TagResourceResponse;
use Aws\Services\Sns\Output\UntagResourceResponse;
use Aws\Services\Sns\Output\VerifySMSSandboxPhoneNumberResult;
use Aws\Services\Sns\Shape\BatchResultErrorEntry;
use Aws\Services\Sns\Shape\Endpoint;
use Aws\Services\Sns\Shape\LanguageCodeString;
use Aws\Services\Sns\Shape\MessageAttributeValue;
use Aws\Services\Sns\Shape\NumberCapability;
use Aws\Services\Sns\Shape\PhoneNumberInformation;
use Aws\Services\Sns\Shape\PlatformApplication;
use Aws\Services\Sns\Shape\PublishBatchRequestEntry;
use Aws\Services\Sns\Shape\PublishBatchResultEntry;
use Aws\Services\Sns\Shape\RouteType;
use Aws\Services\Sns\Shape\SMSSandboxPhoneNumber;
use Aws\Services\Sns\Shape\SMSSandboxPhoneNumberVerificationStatus;
use Aws\Services\Sns\Shape\Subscription;
use Aws\Services\Sns\Shape\Tag;
use Aws\Services\Sns\Shape\Topic;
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
    public static Schema $AddPermissionInput;
    public static Schema $AuthorizationErrorException;
    public static Schema $BatchEntryIdsNotDistinctException;
    public static Schema $BatchRequestTooLongException;
    public static Schema $BatchResultErrorEntry;
    public static Schema $CheckIfPhoneNumberIsOptedOutInput;
    public static Schema $CheckIfPhoneNumberIsOptedOutResponse;
    public static Schema $ConcurrentAccessException;
    public static Schema $ConfirmSubscriptionInput;
    public static Schema $ConfirmSubscriptionResponse;
    public static Schema $CreateEndpointResponse;
    public static Schema $CreatePlatformApplicationInput;
    public static Schema $CreatePlatformApplicationResponse;
    public static Schema $CreatePlatformEndpointInput;
    public static Schema $CreateSMSSandboxPhoneNumberInput;
    public static Schema $CreateSMSSandboxPhoneNumberResult;
    public static Schema $CreateTopicInput;
    public static Schema $CreateTopicResponse;
    public static Schema $DeleteEndpointInput;
    public static Schema $DeletePlatformApplicationInput;
    public static Schema $DeleteSMSSandboxPhoneNumberInput;
    public static Schema $DeleteSMSSandboxPhoneNumberResult;
    public static Schema $DeleteTopicInput;
    public static Schema $EmptyBatchRequestException;
    public static Schema $Endpoint;
    public static Schema $EndpointDisabledException;
    public static Schema $FilterPolicyLimitExceededException;
    public static Schema $GetDataProtectionPolicyInput;
    public static Schema $GetDataProtectionPolicyResponse;
    public static Schema $GetEndpointAttributesInput;
    public static Schema $GetEndpointAttributesResponse;
    public static Schema $GetPlatformApplicationAttributesInput;
    public static Schema $GetPlatformApplicationAttributesResponse;
    public static Schema $GetSMSAttributesInput;
    public static Schema $GetSMSAttributesResponse;
    public static Schema $GetSMSSandboxAccountStatusInput;
    public static Schema $GetSMSSandboxAccountStatusResult;
    public static Schema $GetSubscriptionAttributesInput;
    public static Schema $GetSubscriptionAttributesResponse;
    public static Schema $GetTopicAttributesInput;
    public static Schema $GetTopicAttributesResponse;
    public static Schema $InternalErrorException;
    public static Schema $InvalidBatchEntryIdException;
    public static Schema $InvalidParameterException;
    public static Schema $InvalidParameterValueException;
    public static Schema $InvalidSecurityException;
    public static Schema $InvalidStateException;
    public static Schema $KMSAccessDeniedException;
    public static Schema $KMSDisabledException;
    public static Schema $KMSInvalidStateException;
    public static Schema $KMSNotFoundException;
    public static Schema $KMSOptInRequiredException;
    public static Schema $KMSThrottlingException;
    public static Schema $ListEndpointsByPlatformApplicationInput;
    public static Schema $ListEndpointsByPlatformApplicationResponse;
    public static Schema $ListOriginationNumbersRequest;
    public static Schema $ListOriginationNumbersResult;
    public static Schema $ListPhoneNumbersOptedOutInput;
    public static Schema $ListPhoneNumbersOptedOutResponse;
    public static Schema $ListPlatformApplicationsInput;
    public static Schema $ListPlatformApplicationsResponse;
    public static Schema $ListSMSSandboxPhoneNumbersInput;
    public static Schema $ListSMSSandboxPhoneNumbersResult;
    public static Schema $ListSubscriptionsByTopicInput;
    public static Schema $ListSubscriptionsByTopicResponse;
    public static Schema $ListSubscriptionsInput;
    public static Schema $ListSubscriptionsResponse;
    public static Schema $ListTagsForResourceRequest;
    public static Schema $ListTagsForResourceResponse;
    public static Schema $ListTopicsInput;
    public static Schema $ListTopicsResponse;
    public static Schema $MessageAttributeValue;
    public static Schema $NotFoundException;
    public static Schema $OptInPhoneNumberInput;
    public static Schema $OptInPhoneNumberResponse;
    public static Schema $OptedOutException;
    public static Schema $PhoneNumberInformation;
    public static Schema $PlatformApplication;
    public static Schema $PlatformApplicationDisabledException;
    public static Schema $PublishBatchInput;
    public static Schema $PublishBatchRequestEntry;
    public static Schema $PublishBatchResponse;
    public static Schema $PublishBatchResultEntry;
    public static Schema $PublishInput;
    public static Schema $PublishResponse;
    public static Schema $PutDataProtectionPolicyInput;
    public static Schema $RemovePermissionInput;
    public static Schema $ReplayLimitExceededException;
    public static Schema $ResourceNotFoundException;
    public static Schema $SMSSandboxPhoneNumber;
    public static Schema $SetEndpointAttributesInput;
    public static Schema $SetPlatformApplicationAttributesInput;
    public static Schema $SetSMSAttributesInput;
    public static Schema $SetSMSAttributesResponse;
    public static Schema $SetSubscriptionAttributesInput;
    public static Schema $SetTopicAttributesInput;
    public static Schema $StaleTagException;
    public static Schema $SubscribeInput;
    public static Schema $SubscribeResponse;
    public static Schema $Subscription;
    public static Schema $SubscriptionLimitExceededException;
    public static Schema $Tag;
    public static Schema $TagLimitExceededException;
    public static Schema $TagPolicyException;
    public static Schema $TagResourceRequest;
    public static Schema $TagResourceResponse;
    public static Schema $ThrottledException;
    public static Schema $TooManyEntriesInBatchRequestException;
    public static Schema $Topic;
    public static Schema $TopicLimitExceededException;
    public static Schema $UnsubscribeInput;
    public static Schema $UntagResourceRequest;
    public static Schema $UntagResourceResponse;
    public static Schema $UserErrorException;
    public static Schema $ValidationException;
    public static Schema $VerificationException;
    public static Schema $VerifySMSSandboxPhoneNumberInput;
    public static Schema $VerifySMSSandboxPhoneNumberResult;
    public static Schema $LanguageCodeString;
    public static Schema $NumberCapability;
    public static Schema $RouteType;
    public static Schema $SMSSandboxPhoneNumberVerificationStatus;

    public static function addPermissionInput(): Schema
    {
        if (isset(self::$AddPermissionInput)) {
            return self::$AddPermissionInput;
        }

        return self::$AddPermissionInput = new Schema(
            id: 'com.amazonaws.sns#AddPermissionInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#AddPermissionInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#AddPermissionInput$Label', type: ShapeType::String_, memberName: 'Label', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#AddPermissionInput$AWSAccountId', type: ShapeType::List_, memberName: 'AWSAccountId', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sns#DelegatesList$member'] ??= new Schema(id: 'com.amazonaws.sns#DelegatesList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#AddPermissionInput$ActionName', type: ShapeType::List_, memberName: 'ActionName', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.sns#ActionsList$member'] ??= new Schema(id: 'com.amazonaws.sns#ActionsList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
            ],
            targetClass: AddPermissionInput::class
        );
    }

    public static function authorizationErrorException(): Schema
    {
        if (isset(self::$AuthorizationErrorException)) {
            return self::$AuthorizationErrorException;
        }

        return self::$AuthorizationErrorException = new Schema(
            id: 'com.amazonaws.sns#AuthorizationErrorException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#AuthorizationErrorException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: AuthorizationErrorException::class
        );
    }

    public static function batchEntryIdsNotDistinctException(): Schema
    {
        if (isset(self::$BatchEntryIdsNotDistinctException)) {
            return self::$BatchEntryIdsNotDistinctException;
        }

        return self::$BatchEntryIdsNotDistinctException = new Schema(
            id: 'com.amazonaws.sns#BatchEntryIdsNotDistinctException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#BatchEntryIdsNotDistinctException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: BatchEntryIdsNotDistinctException::class
        );
    }

    public static function batchRequestTooLongException(): Schema
    {
        if (isset(self::$BatchRequestTooLongException)) {
            return self::$BatchRequestTooLongException;
        }

        return self::$BatchRequestTooLongException = new Schema(
            id: 'com.amazonaws.sns#BatchRequestTooLongException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#BatchRequestTooLongException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: BatchRequestTooLongException::class
        );
    }

    public static function batchResultErrorEntry(): Schema
    {
        if (isset(self::$BatchResultErrorEntry)) {
            return self::$BatchResultErrorEntry;
        }

        return self::$BatchResultErrorEntry = new Schema(
            id: 'com.amazonaws.sns#BatchResultErrorEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#BatchResultErrorEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#BatchResultErrorEntry$Code', type: ShapeType::String_, memberName: 'Code', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#BatchResultErrorEntry$SenderFault', type: ShapeType::Boolean, memberName: 'SenderFault', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#BatchResultErrorEntry$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 3)
            ],
            targetClass: BatchResultErrorEntry::class
        );
    }

    public static function checkIfPhoneNumberIsOptedOutInput(): Schema
    {
        if (isset(self::$CheckIfPhoneNumberIsOptedOutInput)) {
            return self::$CheckIfPhoneNumberIsOptedOutInput;
        }

        return self::$CheckIfPhoneNumberIsOptedOutInput = new Schema(
            id: 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutInput$phoneNumber', type: ShapeType::String_, memberName: 'phoneNumber', memberIndex: 0, traits: [14 => true, 20 => true])
            ],
            targetClass: CheckIfPhoneNumberIsOptedOutInput::class
        );
    }

    public static function checkIfPhoneNumberIsOptedOutResponse(): Schema
    {
        if (isset(self::$CheckIfPhoneNumberIsOptedOutResponse)) {
            return self::$CheckIfPhoneNumberIsOptedOutResponse;
        }

        return self::$CheckIfPhoneNumberIsOptedOutResponse = new Schema(
            id: 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOutResponse$isOptedOut', type: ShapeType::Boolean, memberName: 'isOptedOut', memberIndex: 0)
            ],
            targetClass: CheckIfPhoneNumberIsOptedOutResponse::class
        );
    }

    public static function concurrentAccessException(): Schema
    {
        if (isset(self::$ConcurrentAccessException)) {
            return self::$ConcurrentAccessException;
        }

        return self::$ConcurrentAccessException = new Schema(
            id: 'com.amazonaws.sns#ConcurrentAccessException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ConcurrentAccessException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ConcurrentAccessException::class
        );
    }

    public static function confirmSubscriptionInput(): Schema
    {
        if (isset(self::$ConfirmSubscriptionInput)) {
            return self::$ConfirmSubscriptionInput;
        }

        return self::$ConfirmSubscriptionInput = new Schema(
            id: 'com.amazonaws.sns#ConfirmSubscriptionInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ConfirmSubscriptionInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#ConfirmSubscriptionInput$Token', type: ShapeType::String_, memberName: 'Token', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#ConfirmSubscriptionInput$AuthenticateOnUnsubscribe', type: ShapeType::String_, memberName: 'AuthenticateOnUnsubscribe', memberIndex: 2)
            ],
            targetClass: ConfirmSubscriptionInput::class
        );
    }

    public static function confirmSubscriptionResponse(): Schema
    {
        if (isset(self::$ConfirmSubscriptionResponse)) {
            return self::$ConfirmSubscriptionResponse;
        }

        return self::$ConfirmSubscriptionResponse = new Schema(
            id: 'com.amazonaws.sns#ConfirmSubscriptionResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ConfirmSubscriptionResponse$SubscriptionArn', type: ShapeType::String_, memberName: 'SubscriptionArn', memberIndex: 0)
            ],
            targetClass: ConfirmSubscriptionResponse::class
        );
    }

    public static function createEndpointResponse(): Schema
    {
        if (isset(self::$CreateEndpointResponse)) {
            return self::$CreateEndpointResponse;
        }

        return self::$CreateEndpointResponse = new Schema(
            id: 'com.amazonaws.sns#CreateEndpointResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CreateEndpointResponse$EndpointArn', type: ShapeType::String_, memberName: 'EndpointArn', memberIndex: 0)
            ],
            targetClass: CreateEndpointResponse::class
        );
    }

    public static function createPlatformApplicationInput(): Schema
    {
        if (isset(self::$CreatePlatformApplicationInput)) {
            return self::$CreatePlatformApplicationInput;
        }

        return self::$CreatePlatformApplicationInput = new Schema(
            id: 'com.amazonaws.sns#CreatePlatformApplicationInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CreatePlatformApplicationInput$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#CreatePlatformApplicationInput$Platform', type: ShapeType::String_, memberName: 'Platform', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#CreatePlatformApplicationInput$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 2, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1), traits: [14 => true])
            ],
            targetClass: CreatePlatformApplicationInput::class
        );
    }

    public static function createPlatformApplicationResponse(): Schema
    {
        if (isset(self::$CreatePlatformApplicationResponse)) {
            return self::$CreatePlatformApplicationResponse;
        }

        return self::$CreatePlatformApplicationResponse = new Schema(
            id: 'com.amazonaws.sns#CreatePlatformApplicationResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CreatePlatformApplicationResponse$PlatformApplicationArn', type: ShapeType::String_, memberName: 'PlatformApplicationArn', memberIndex: 0)
            ],
            targetClass: CreatePlatformApplicationResponse::class
        );
    }

    public static function createPlatformEndpointInput(): Schema
    {
        if (isset(self::$CreatePlatformEndpointInput)) {
            return self::$CreatePlatformEndpointInput;
        }

        return self::$CreatePlatformEndpointInput = new Schema(
            id: 'com.amazonaws.sns#CreatePlatformEndpointInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CreatePlatformEndpointInput$PlatformApplicationArn', type: ShapeType::String_, memberName: 'PlatformApplicationArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#CreatePlatformEndpointInput$Token', type: ShapeType::String_, memberName: 'Token', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#CreatePlatformEndpointInput$CustomUserData', type: ShapeType::String_, memberName: 'CustomUserData', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sns#CreatePlatformEndpointInput$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 3, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: CreatePlatformEndpointInput::class
        );
    }

    public static function createSMSSandboxPhoneNumberInput(): Schema
    {
        if (isset(self::$CreateSMSSandboxPhoneNumberInput)) {
            return self::$CreateSMSSandboxPhoneNumberInput;
        }

        return self::$CreateSMSSandboxPhoneNumberInput = new Schema(
            id: 'com.amazonaws.sns#CreateSMSSandboxPhoneNumberInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CreateSMSSandboxPhoneNumberInput$PhoneNumber', type: ShapeType::String_, memberName: 'PhoneNumber', memberIndex: 0, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.sns#CreateSMSSandboxPhoneNumberInput$LanguageCode', type: ShapeType::Enum, memberName: 'LanguageCode', memberIndex: 1, targetClass: LanguageCodeString::class)
            ],
            targetClass: CreateSMSSandboxPhoneNumberInput::class
        );
    }

    public static function createSMSSandboxPhoneNumberResult(): Schema
    {
        if (isset(self::$CreateSMSSandboxPhoneNumberResult)) {
            return self::$CreateSMSSandboxPhoneNumberResult;
        }

        return self::$CreateSMSSandboxPhoneNumberResult = new Schema(
            id: 'com.amazonaws.sns#CreateSMSSandboxPhoneNumberResult',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: CreateSMSSandboxPhoneNumberResult::class
        );
    }

    public static function createTopicInput(): Schema
    {
        if (isset(self::$CreateTopicInput)) {
            return self::$CreateTopicInput;
        }

        return self::$CreateTopicInput = new Schema(
            id: 'com.amazonaws.sns#CreateTopicInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CreateTopicInput$Name', type: ShapeType::String_, memberName: 'Name', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#CreateTopicInput$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sns#TopicAttributesMap$key'] ??= new Schema(id: 'com.amazonaws.sns#TopicAttributesMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#TopicAttributesMap$value'] ??= new Schema(id: 'com.amazonaws.sns#TopicAttributesMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sns#CreateTopicInput$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.sns#TagList$member'] ??= new Schema(id: 'com.amazonaws.sns#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class)),
                new Schema(id: 'com.amazonaws.sns#CreateTopicInput$DataProtectionPolicy', type: ShapeType::String_, memberName: 'DataProtectionPolicy', memberIndex: 3)
            ],
            targetClass: CreateTopicInput::class
        );
    }

    public static function createTopicResponse(): Schema
    {
        if (isset(self::$CreateTopicResponse)) {
            return self::$CreateTopicResponse;
        }

        return self::$CreateTopicResponse = new Schema(
            id: 'com.amazonaws.sns#CreateTopicResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#CreateTopicResponse$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0)
            ],
            targetClass: CreateTopicResponse::class
        );
    }

    public static function deleteEndpointInput(): Schema
    {
        if (isset(self::$DeleteEndpointInput)) {
            return self::$DeleteEndpointInput;
        }

        return self::$DeleteEndpointInput = new Schema(
            id: 'com.amazonaws.sns#DeleteEndpointInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#DeleteEndpointInput$EndpointArn', type: ShapeType::String_, memberName: 'EndpointArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteEndpointInput::class
        );
    }

    public static function deletePlatformApplicationInput(): Schema
    {
        if (isset(self::$DeletePlatformApplicationInput)) {
            return self::$DeletePlatformApplicationInput;
        }

        return self::$DeletePlatformApplicationInput = new Schema(
            id: 'com.amazonaws.sns#DeletePlatformApplicationInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#DeletePlatformApplicationInput$PlatformApplicationArn', type: ShapeType::String_, memberName: 'PlatformApplicationArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeletePlatformApplicationInput::class
        );
    }

    public static function deleteSMSSandboxPhoneNumberInput(): Schema
    {
        if (isset(self::$DeleteSMSSandboxPhoneNumberInput)) {
            return self::$DeleteSMSSandboxPhoneNumberInput;
        }

        return self::$DeleteSMSSandboxPhoneNumberInput = new Schema(
            id: 'com.amazonaws.sns#DeleteSMSSandboxPhoneNumberInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#DeleteSMSSandboxPhoneNumberInput$PhoneNumber', type: ShapeType::String_, memberName: 'PhoneNumber', memberIndex: 0, traits: [14 => true, 20 => true])
            ],
            targetClass: DeleteSMSSandboxPhoneNumberInput::class
        );
    }

    public static function deleteSMSSandboxPhoneNumberResult(): Schema
    {
        if (isset(self::$DeleteSMSSandboxPhoneNumberResult)) {
            return self::$DeleteSMSSandboxPhoneNumberResult;
        }

        return self::$DeleteSMSSandboxPhoneNumberResult = new Schema(
            id: 'com.amazonaws.sns#DeleteSMSSandboxPhoneNumberResult',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: DeleteSMSSandboxPhoneNumberResult::class
        );
    }

    public static function deleteTopicInput(): Schema
    {
        if (isset(self::$DeleteTopicInput)) {
            return self::$DeleteTopicInput;
        }

        return self::$DeleteTopicInput = new Schema(
            id: 'com.amazonaws.sns#DeleteTopicInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#DeleteTopicInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: DeleteTopicInput::class
        );
    }

    public static function emptyBatchRequestException(): Schema
    {
        if (isset(self::$EmptyBatchRequestException)) {
            return self::$EmptyBatchRequestException;
        }

        return self::$EmptyBatchRequestException = new Schema(
            id: 'com.amazonaws.sns#EmptyBatchRequestException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#EmptyBatchRequestException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: EmptyBatchRequestException::class
        );
    }

    public static function endpoint(): Schema
    {
        if (isset(self::$Endpoint)) {
            return self::$Endpoint;
        }

        return self::$Endpoint = new Schema(
            id: 'com.amazonaws.sns#Endpoint',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#Endpoint$EndpointArn', type: ShapeType::String_, memberName: 'EndpointArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#Endpoint$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: Endpoint::class
        );
    }

    public static function endpointDisabledException(): Schema
    {
        if (isset(self::$EndpointDisabledException)) {
            return self::$EndpointDisabledException;
        }

        return self::$EndpointDisabledException = new Schema(
            id: 'com.amazonaws.sns#EndpointDisabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#EndpointDisabledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: EndpointDisabledException::class
        );
    }

    public static function filterPolicyLimitExceededException(): Schema
    {
        if (isset(self::$FilterPolicyLimitExceededException)) {
            return self::$FilterPolicyLimitExceededException;
        }

        return self::$FilterPolicyLimitExceededException = new Schema(
            id: 'com.amazonaws.sns#FilterPolicyLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#FilterPolicyLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: FilterPolicyLimitExceededException::class
        );
    }

    public static function getDataProtectionPolicyInput(): Schema
    {
        if (isset(self::$GetDataProtectionPolicyInput)) {
            return self::$GetDataProtectionPolicyInput;
        }

        return self::$GetDataProtectionPolicyInput = new Schema(
            id: 'com.amazonaws.sns#GetDataProtectionPolicyInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetDataProtectionPolicyInput$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetDataProtectionPolicyInput::class
        );
    }

    public static function getDataProtectionPolicyResponse(): Schema
    {
        if (isset(self::$GetDataProtectionPolicyResponse)) {
            return self::$GetDataProtectionPolicyResponse;
        }

        return self::$GetDataProtectionPolicyResponse = new Schema(
            id: 'com.amazonaws.sns#GetDataProtectionPolicyResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetDataProtectionPolicyResponse$DataProtectionPolicy', type: ShapeType::String_, memberName: 'DataProtectionPolicy', memberIndex: 0)
            ],
            targetClass: GetDataProtectionPolicyResponse::class
        );
    }

    public static function getEndpointAttributesInput(): Schema
    {
        if (isset(self::$GetEndpointAttributesInput)) {
            return self::$GetEndpointAttributesInput;
        }

        return self::$GetEndpointAttributesInput = new Schema(
            id: 'com.amazonaws.sns#GetEndpointAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetEndpointAttributesInput$EndpointArn', type: ShapeType::String_, memberName: 'EndpointArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetEndpointAttributesInput::class
        );
    }

    public static function getEndpointAttributesResponse(): Schema
    {
        if (isset(self::$GetEndpointAttributesResponse)) {
            return self::$GetEndpointAttributesResponse;
        }

        return self::$GetEndpointAttributesResponse = new Schema(
            id: 'com.amazonaws.sns#GetEndpointAttributesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetEndpointAttributesResponse$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetEndpointAttributesResponse::class
        );
    }

    public static function getPlatformApplicationAttributesInput(): Schema
    {
        if (isset(self::$GetPlatformApplicationAttributesInput)) {
            return self::$GetPlatformApplicationAttributesInput;
        }

        return self::$GetPlatformApplicationAttributesInput = new Schema(
            id: 'com.amazonaws.sns#GetPlatformApplicationAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetPlatformApplicationAttributesInput$PlatformApplicationArn', type: ShapeType::String_, memberName: 'PlatformApplicationArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetPlatformApplicationAttributesInput::class
        );
    }

    public static function getPlatformApplicationAttributesResponse(): Schema
    {
        if (isset(self::$GetPlatformApplicationAttributesResponse)) {
            return self::$GetPlatformApplicationAttributesResponse;
        }

        return self::$GetPlatformApplicationAttributesResponse = new Schema(
            id: 'com.amazonaws.sns#GetPlatformApplicationAttributesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetPlatformApplicationAttributesResponse$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetPlatformApplicationAttributesResponse::class
        );
    }

    public static function getSMSAttributesInput(): Schema
    {
        if (isset(self::$GetSMSAttributesInput)) {
            return self::$GetSMSAttributesInput;
        }

        return self::$GetSMSAttributesInput = new Schema(
            id: 'com.amazonaws.sns#GetSMSAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetSMSAttributesInput$attributes', type: ShapeType::List_, memberName: 'attributes', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#ListString$member'] ??= new Schema(id: 'com.amazonaws.sns#ListString$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0))
            ],
            targetClass: GetSMSAttributesInput::class
        );
    }

    public static function getSMSAttributesResponse(): Schema
    {
        if (isset(self::$GetSMSAttributesResponse)) {
            return self::$GetSMSAttributesResponse;
        }

        return self::$GetSMSAttributesResponse = new Schema(
            id: 'com.amazonaws.sns#GetSMSAttributesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetSMSAttributesResponse$attributes', type: ShapeType::Map, memberName: 'attributes', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetSMSAttributesResponse::class
        );
    }

    public static function getSMSSandboxAccountStatusInput(): Schema
    {
        if (isset(self::$GetSMSSandboxAccountStatusInput)) {
            return self::$GetSMSSandboxAccountStatusInput;
        }

        return self::$GetSMSSandboxAccountStatusInput = new Schema(
            id: 'com.amazonaws.sns#GetSMSSandboxAccountStatusInput',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: GetSMSSandboxAccountStatusInput::class
        );
    }

    public static function getSMSSandboxAccountStatusResult(): Schema
    {
        if (isset(self::$GetSMSSandboxAccountStatusResult)) {
            return self::$GetSMSSandboxAccountStatusResult;
        }

        return self::$GetSMSSandboxAccountStatusResult = new Schema(
            id: 'com.amazonaws.sns#GetSMSSandboxAccountStatusResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetSMSSandboxAccountStatusResult$IsInSandbox', type: ShapeType::Boolean, memberName: 'IsInSandbox', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetSMSSandboxAccountStatusResult::class
        );
    }

    public static function getSubscriptionAttributesInput(): Schema
    {
        if (isset(self::$GetSubscriptionAttributesInput)) {
            return self::$GetSubscriptionAttributesInput;
        }

        return self::$GetSubscriptionAttributesInput = new Schema(
            id: 'com.amazonaws.sns#GetSubscriptionAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetSubscriptionAttributesInput$SubscriptionArn', type: ShapeType::String_, memberName: 'SubscriptionArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetSubscriptionAttributesInput::class
        );
    }

    public static function getSubscriptionAttributesResponse(): Schema
    {
        if (isset(self::$GetSubscriptionAttributesResponse)) {
            return self::$GetSubscriptionAttributesResponse;
        }

        return self::$GetSubscriptionAttributesResponse = new Schema(
            id: 'com.amazonaws.sns#GetSubscriptionAttributesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetSubscriptionAttributesResponse$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sns#SubscriptionAttributesMap$key'] ??= new Schema(id: 'com.amazonaws.sns#SubscriptionAttributesMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#SubscriptionAttributesMap$value'] ??= new Schema(id: 'com.amazonaws.sns#SubscriptionAttributesMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetSubscriptionAttributesResponse::class
        );
    }

    public static function getTopicAttributesInput(): Schema
    {
        if (isset(self::$GetTopicAttributesInput)) {
            return self::$GetTopicAttributesInput;
        }

        return self::$GetTopicAttributesInput = new Schema(
            id: 'com.amazonaws.sns#GetTopicAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetTopicAttributesInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: GetTopicAttributesInput::class
        );
    }

    public static function getTopicAttributesResponse(): Schema
    {
        if (isset(self::$GetTopicAttributesResponse)) {
            return self::$GetTopicAttributesResponse;
        }

        return self::$GetTopicAttributesResponse = new Schema(
            id: 'com.amazonaws.sns#GetTopicAttributesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#GetTopicAttributesResponse$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sns#TopicAttributesMap$key'] ??= new Schema(id: 'com.amazonaws.sns#TopicAttributesMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#TopicAttributesMap$value'] ??= new Schema(id: 'com.amazonaws.sns#TopicAttributesMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: GetTopicAttributesResponse::class
        );
    }

    public static function internalErrorException(): Schema
    {
        if (isset(self::$InternalErrorException)) {
            return self::$InternalErrorException;
        }

        return self::$InternalErrorException = new Schema(
            id: 'com.amazonaws.sns#InternalErrorException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#InternalErrorException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'server'],
            targetClass: InternalErrorException::class
        );
    }

    public static function invalidBatchEntryIdException(): Schema
    {
        if (isset(self::$InvalidBatchEntryIdException)) {
            return self::$InvalidBatchEntryIdException;
        }

        return self::$InvalidBatchEntryIdException = new Schema(
            id: 'com.amazonaws.sns#InvalidBatchEntryIdException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#InvalidBatchEntryIdException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidBatchEntryIdException::class
        );
    }

    public static function invalidParameterException(): Schema
    {
        if (isset(self::$InvalidParameterException)) {
            return self::$InvalidParameterException;
        }

        return self::$InvalidParameterException = new Schema(
            id: 'com.amazonaws.sns#InvalidParameterException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#InvalidParameterException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidParameterException::class
        );
    }

    public static function invalidParameterValueException(): Schema
    {
        if (isset(self::$InvalidParameterValueException)) {
            return self::$InvalidParameterValueException;
        }

        return self::$InvalidParameterValueException = new Schema(
            id: 'com.amazonaws.sns#InvalidParameterValueException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#InvalidParameterValueException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidParameterValueException::class
        );
    }

    public static function invalidSecurityException(): Schema
    {
        if (isset(self::$InvalidSecurityException)) {
            return self::$InvalidSecurityException;
        }

        return self::$InvalidSecurityException = new Schema(
            id: 'com.amazonaws.sns#InvalidSecurityException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#InvalidSecurityException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidSecurityException::class
        );
    }

    public static function invalidStateException(): Schema
    {
        if (isset(self::$InvalidStateException)) {
            return self::$InvalidStateException;
        }

        return self::$InvalidStateException = new Schema(
            id: 'com.amazonaws.sns#InvalidStateException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#InvalidStateException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidStateException::class
        );
    }

    public static function kMSAccessDeniedException(): Schema
    {
        if (isset(self::$KMSAccessDeniedException)) {
            return self::$KMSAccessDeniedException;
        }

        return self::$KMSAccessDeniedException = new Schema(
            id: 'com.amazonaws.sns#KMSAccessDeniedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#KMSAccessDeniedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KMSAccessDeniedException::class
        );
    }

    public static function kMSDisabledException(): Schema
    {
        if (isset(self::$KMSDisabledException)) {
            return self::$KMSDisabledException;
        }

        return self::$KMSDisabledException = new Schema(
            id: 'com.amazonaws.sns#KMSDisabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#KMSDisabledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KMSDisabledException::class
        );
    }

    public static function kMSInvalidStateException(): Schema
    {
        if (isset(self::$KMSInvalidStateException)) {
            return self::$KMSInvalidStateException;
        }

        return self::$KMSInvalidStateException = new Schema(
            id: 'com.amazonaws.sns#KMSInvalidStateException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#KMSInvalidStateException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KMSInvalidStateException::class
        );
    }

    public static function kMSNotFoundException(): Schema
    {
        if (isset(self::$KMSNotFoundException)) {
            return self::$KMSNotFoundException;
        }

        return self::$KMSNotFoundException = new Schema(
            id: 'com.amazonaws.sns#KMSNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#KMSNotFoundException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KMSNotFoundException::class
        );
    }

    public static function kMSOptInRequiredException(): Schema
    {
        if (isset(self::$KMSOptInRequiredException)) {
            return self::$KMSOptInRequiredException;
        }

        return self::$KMSOptInRequiredException = new Schema(
            id: 'com.amazonaws.sns#KMSOptInRequired',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#KMSOptInRequired$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KMSOptInRequiredException::class
        );
    }

    public static function kMSThrottlingException(): Schema
    {
        if (isset(self::$KMSThrottlingException)) {
            return self::$KMSThrottlingException;
        }

        return self::$KMSThrottlingException = new Schema(
            id: 'com.amazonaws.sns#KMSThrottlingException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#KMSThrottlingException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: KMSThrottlingException::class
        );
    }

    public static function listEndpointsByPlatformApplicationInput(): Schema
    {
        if (isset(self::$ListEndpointsByPlatformApplicationInput)) {
            return self::$ListEndpointsByPlatformApplicationInput;
        }

        return self::$ListEndpointsByPlatformApplicationInput = new Schema(
            id: 'com.amazonaws.sns#ListEndpointsByPlatformApplicationInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListEndpointsByPlatformApplicationInput$PlatformApplicationArn', type: ShapeType::String_, memberName: 'PlatformApplicationArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#ListEndpointsByPlatformApplicationInput$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListEndpointsByPlatformApplicationInput::class
        );
    }

    public static function listEndpointsByPlatformApplicationResponse(): Schema
    {
        if (isset(self::$ListEndpointsByPlatformApplicationResponse)) {
            return self::$ListEndpointsByPlatformApplicationResponse;
        }

        return self::$ListEndpointsByPlatformApplicationResponse = new Schema(
            id: 'com.amazonaws.sns#ListEndpointsByPlatformApplicationResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListEndpointsByPlatformApplicationResponse$Endpoints', type: ShapeType::List_, memberName: 'Endpoints', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#ListOfEndpoints$member'] ??= new Schema(id: 'com.amazonaws.sns#ListOfEndpoints$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::endpoint()->getMembers(), targetClass: Endpoint::class)),
                new Schema(id: 'com.amazonaws.sns#ListEndpointsByPlatformApplicationResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListEndpointsByPlatformApplicationResponse::class
        );
    }

    public static function listOriginationNumbersRequest(): Schema
    {
        if (isset(self::$ListOriginationNumbersRequest)) {
            return self::$ListOriginationNumbersRequest;
        }

        return self::$ListOriginationNumbersRequest = new Schema(
            id: 'com.amazonaws.sns#ListOriginationNumbersRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListOriginationNumbersRequest$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#ListOriginationNumbersRequest$MaxResults', type: ShapeType::Integer, memberName: 'MaxResults', memberIndex: 1)
            ],
            targetClass: ListOriginationNumbersRequest::class
        );
    }

    public static function listOriginationNumbersResult(): Schema
    {
        if (isset(self::$ListOriginationNumbersResult)) {
            return self::$ListOriginationNumbersResult;
        }

        return self::$ListOriginationNumbersResult = new Schema(
            id: 'com.amazonaws.sns#ListOriginationNumbersResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListOriginationNumbersResult$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#ListOriginationNumbersResult$PhoneNumbers', type: ShapeType::List_, memberName: 'PhoneNumbers', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sns#PhoneNumberInformationList$member'] ??= new Schema(id: 'com.amazonaws.sns#PhoneNumberInformationList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::phoneNumberInformation()->getMembers(), targetClass: PhoneNumberInformation::class))
            ],
            targetClass: ListOriginationNumbersResult::class
        );
    }

    public static function listPhoneNumbersOptedOutInput(): Schema
    {
        if (isset(self::$ListPhoneNumbersOptedOutInput)) {
            return self::$ListPhoneNumbersOptedOutInput;
        }

        return self::$ListPhoneNumbersOptedOutInput = new Schema(
            id: 'com.amazonaws.sns#ListPhoneNumbersOptedOutInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListPhoneNumbersOptedOutInput$nextToken', type: ShapeType::String_, memberName: 'nextToken', memberIndex: 0)
            ],
            targetClass: ListPhoneNumbersOptedOutInput::class
        );
    }

    public static function listPhoneNumbersOptedOutResponse(): Schema
    {
        if (isset(self::$ListPhoneNumbersOptedOutResponse)) {
            return self::$ListPhoneNumbersOptedOutResponse;
        }

        return self::$ListPhoneNumbersOptedOutResponse = new Schema(
            id: 'com.amazonaws.sns#ListPhoneNumbersOptedOutResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListPhoneNumbersOptedOutResponse$phoneNumbers', type: ShapeType::List_, memberName: 'phoneNumbers', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#PhoneNumberList$member'] ??= new Schema(id: 'com.amazonaws.sns#PhoneNumberList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0, traits: [20 => true])),
                new Schema(id: 'com.amazonaws.sns#ListPhoneNumbersOptedOutResponse$nextToken', type: ShapeType::String_, memberName: 'nextToken', memberIndex: 1)
            ],
            targetClass: ListPhoneNumbersOptedOutResponse::class
        );
    }

    public static function listPlatformApplicationsInput(): Schema
    {
        if (isset(self::$ListPlatformApplicationsInput)) {
            return self::$ListPlatformApplicationsInput;
        }

        return self::$ListPlatformApplicationsInput = new Schema(
            id: 'com.amazonaws.sns#ListPlatformApplicationsInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListPlatformApplicationsInput$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0)
            ],
            targetClass: ListPlatformApplicationsInput::class
        );
    }

    public static function listPlatformApplicationsResponse(): Schema
    {
        if (isset(self::$ListPlatformApplicationsResponse)) {
            return self::$ListPlatformApplicationsResponse;
        }

        return self::$ListPlatformApplicationsResponse = new Schema(
            id: 'com.amazonaws.sns#ListPlatformApplicationsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListPlatformApplicationsResponse$PlatformApplications', type: ShapeType::List_, memberName: 'PlatformApplications', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#ListOfPlatformApplications$member'] ??= new Schema(id: 'com.amazonaws.sns#ListOfPlatformApplications$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::platformApplication()->getMembers(), targetClass: PlatformApplication::class)),
                new Schema(id: 'com.amazonaws.sns#ListPlatformApplicationsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListPlatformApplicationsResponse::class
        );
    }

    public static function listSMSSandboxPhoneNumbersInput(): Schema
    {
        if (isset(self::$ListSMSSandboxPhoneNumbersInput)) {
            return self::$ListSMSSandboxPhoneNumbersInput;
        }

        return self::$ListSMSSandboxPhoneNumbersInput = new Schema(
            id: 'com.amazonaws.sns#ListSMSSandboxPhoneNumbersInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListSMSSandboxPhoneNumbersInput$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#ListSMSSandboxPhoneNumbersInput$MaxResults', type: ShapeType::Integer, memberName: 'MaxResults', memberIndex: 1)
            ],
            targetClass: ListSMSSandboxPhoneNumbersInput::class
        );
    }

    public static function listSMSSandboxPhoneNumbersResult(): Schema
    {
        if (isset(self::$ListSMSSandboxPhoneNumbersResult)) {
            return self::$ListSMSSandboxPhoneNumbersResult;
        }

        return self::$ListSMSSandboxPhoneNumbersResult = new Schema(
            id: 'com.amazonaws.sns#ListSMSSandboxPhoneNumbersResult',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListSMSSandboxPhoneNumbersResult$PhoneNumbers', type: ShapeType::List_, memberName: 'PhoneNumbers', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#SMSSandboxPhoneNumberList$member'] ??= new Schema(id: 'com.amazonaws.sns#SMSSandboxPhoneNumberList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::sMSSandboxPhoneNumber()->getMembers(), targetClass: SMSSandboxPhoneNumber::class), traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#ListSMSSandboxPhoneNumbersResult$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListSMSSandboxPhoneNumbersResult::class
        );
    }

    public static function listSubscriptionsByTopicInput(): Schema
    {
        if (isset(self::$ListSubscriptionsByTopicInput)) {
            return self::$ListSubscriptionsByTopicInput;
        }

        return self::$ListSubscriptionsByTopicInput = new Schema(
            id: 'com.amazonaws.sns#ListSubscriptionsByTopicInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListSubscriptionsByTopicInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#ListSubscriptionsByTopicInput$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListSubscriptionsByTopicInput::class
        );
    }

    public static function listSubscriptionsByTopicResponse(): Schema
    {
        if (isset(self::$ListSubscriptionsByTopicResponse)) {
            return self::$ListSubscriptionsByTopicResponse;
        }

        return self::$ListSubscriptionsByTopicResponse = new Schema(
            id: 'com.amazonaws.sns#ListSubscriptionsByTopicResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListSubscriptionsByTopicResponse$Subscriptions', type: ShapeType::List_, memberName: 'Subscriptions', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#SubscriptionsList$member'] ??= new Schema(id: 'com.amazonaws.sns#SubscriptionsList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::subscription()->getMembers(), targetClass: Subscription::class)),
                new Schema(id: 'com.amazonaws.sns#ListSubscriptionsByTopicResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListSubscriptionsByTopicResponse::class
        );
    }

    public static function listSubscriptionsInput(): Schema
    {
        if (isset(self::$ListSubscriptionsInput)) {
            return self::$ListSubscriptionsInput;
        }

        return self::$ListSubscriptionsInput = new Schema(
            id: 'com.amazonaws.sns#ListSubscriptionsInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListSubscriptionsInput$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0)
            ],
            targetClass: ListSubscriptionsInput::class
        );
    }

    public static function listSubscriptionsResponse(): Schema
    {
        if (isset(self::$ListSubscriptionsResponse)) {
            return self::$ListSubscriptionsResponse;
        }

        return self::$ListSubscriptionsResponse = new Schema(
            id: 'com.amazonaws.sns#ListSubscriptionsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListSubscriptionsResponse$Subscriptions', type: ShapeType::List_, memberName: 'Subscriptions', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#SubscriptionsList$member'] ??= new Schema(id: 'com.amazonaws.sns#SubscriptionsList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::subscription()->getMembers(), targetClass: Subscription::class)),
                new Schema(id: 'com.amazonaws.sns#ListSubscriptionsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListSubscriptionsResponse::class
        );
    }

    public static function listTagsForResourceRequest(): Schema
    {
        if (isset(self::$ListTagsForResourceRequest)) {
            return self::$ListTagsForResourceRequest;
        }

        return self::$ListTagsForResourceRequest = new Schema(
            id: 'com.amazonaws.sns#ListTagsForResourceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListTagsForResourceRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [14 => true])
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
            id: 'com.amazonaws.sns#ListTagsForResourceResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListTagsForResourceResponse$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#TagList$member'] ??= new Schema(id: 'com.amazonaws.sns#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class))
            ],
            targetClass: ListTagsForResourceResponse::class
        );
    }

    public static function listTopicsInput(): Schema
    {
        if (isset(self::$ListTopicsInput)) {
            return self::$ListTopicsInput;
        }

        return self::$ListTopicsInput = new Schema(
            id: 'com.amazonaws.sns#ListTopicsInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListTopicsInput$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 0)
            ],
            targetClass: ListTopicsInput::class
        );
    }

    public static function listTopicsResponse(): Schema
    {
        if (isset(self::$ListTopicsResponse)) {
            return self::$ListTopicsResponse;
        }

        return self::$ListTopicsResponse = new Schema(
            id: 'com.amazonaws.sns#ListTopicsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ListTopicsResponse$Topics', type: ShapeType::List_, memberName: 'Topics', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#TopicsList$member'] ??= new Schema(id: 'com.amazonaws.sns#TopicsList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::topic()->getMembers(), targetClass: Topic::class)),
                new Schema(id: 'com.amazonaws.sns#ListTopicsResponse$NextToken', type: ShapeType::String_, memberName: 'NextToken', memberIndex: 1)
            ],
            targetClass: ListTopicsResponse::class
        );
    }

    public static function messageAttributeValue(): Schema
    {
        if (isset(self::$MessageAttributeValue)) {
            return self::$MessageAttributeValue;
        }

        return self::$MessageAttributeValue = new Schema(
            id: 'com.amazonaws.sns#MessageAttributeValue',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#MessageAttributeValue$DataType', type: ShapeType::String_, memberName: 'DataType', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#MessageAttributeValue$StringValue', type: ShapeType::String_, memberName: 'StringValue', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sns#MessageAttributeValue$BinaryValue', type: ShapeType::Blob, memberName: 'BinaryValue', memberIndex: 2)
            ],
            targetClass: MessageAttributeValue::class
        );
    }

    public static function notFoundException(): Schema
    {
        if (isset(self::$NotFoundException)) {
            return self::$NotFoundException;
        }

        return self::$NotFoundException = new Schema(
            id: 'com.amazonaws.sns#NotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#NotFoundException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: NotFoundException::class
        );
    }

    public static function optInPhoneNumberInput(): Schema
    {
        if (isset(self::$OptInPhoneNumberInput)) {
            return self::$OptInPhoneNumberInput;
        }

        return self::$OptInPhoneNumberInput = new Schema(
            id: 'com.amazonaws.sns#OptInPhoneNumberInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#OptInPhoneNumberInput$phoneNumber', type: ShapeType::String_, memberName: 'phoneNumber', memberIndex: 0, traits: [14 => true, 20 => true])
            ],
            targetClass: OptInPhoneNumberInput::class
        );
    }

    public static function optInPhoneNumberResponse(): Schema
    {
        if (isset(self::$OptInPhoneNumberResponse)) {
            return self::$OptInPhoneNumberResponse;
        }

        return self::$OptInPhoneNumberResponse = new Schema(
            id: 'com.amazonaws.sns#OptInPhoneNumberResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: OptInPhoneNumberResponse::class
        );
    }

    public static function optedOutException(): Schema
    {
        if (isset(self::$OptedOutException)) {
            return self::$OptedOutException;
        }

        return self::$OptedOutException = new Schema(
            id: 'com.amazonaws.sns#OptedOutException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#OptedOutException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: OptedOutException::class
        );
    }

    public static function phoneNumberInformation(): Schema
    {
        if (isset(self::$PhoneNumberInformation)) {
            return self::$PhoneNumberInformation;
        }

        return self::$PhoneNumberInformation = new Schema(
            id: 'com.amazonaws.sns#PhoneNumberInformation',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PhoneNumberInformation$CreatedAt', type: ShapeType::Timestamp, memberName: 'CreatedAt', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#PhoneNumberInformation$PhoneNumber', type: ShapeType::String_, memberName: 'PhoneNumber', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sns#PhoneNumberInformation$Status', type: ShapeType::String_, memberName: 'Status', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sns#PhoneNumberInformation$Iso2CountryCode', type: ShapeType::String_, memberName: 'Iso2CountryCode', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sns#PhoneNumberInformation$RouteType', type: ShapeType::Enum, memberName: 'RouteType', memberIndex: 4, targetClass: RouteType::class),
                new Schema(id: 'com.amazonaws.sns#PhoneNumberInformation$NumberCapabilities', type: ShapeType::List_, memberName: 'NumberCapabilities', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.sns#NumberCapabilityList$member'] ??= new Schema(id: 'com.amazonaws.sns#NumberCapabilityList$member', type: ShapeType::Enum, memberName: 'member', memberIndex: 0, targetClass: NumberCapability::class))
            ],
            targetClass: PhoneNumberInformation::class
        );
    }

    public static function platformApplication(): Schema
    {
        if (isset(self::$PlatformApplication)) {
            return self::$PlatformApplication;
        }

        return self::$PlatformApplication = new Schema(
            id: 'com.amazonaws.sns#PlatformApplication',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PlatformApplication$PlatformApplicationArn', type: ShapeType::String_, memberName: 'PlatformApplicationArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#PlatformApplication$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1))
            ],
            targetClass: PlatformApplication::class
        );
    }

    public static function platformApplicationDisabledException(): Schema
    {
        if (isset(self::$PlatformApplicationDisabledException)) {
            return self::$PlatformApplicationDisabledException;
        }

        return self::$PlatformApplicationDisabledException = new Schema(
            id: 'com.amazonaws.sns#PlatformApplicationDisabledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PlatformApplicationDisabledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: PlatformApplicationDisabledException::class
        );
    }

    public static function publishBatchInput(): Schema
    {
        if (isset(self::$PublishBatchInput)) {
            return self::$PublishBatchInput;
        }

        return self::$PublishBatchInput = new Schema(
            id: 'com.amazonaws.sns#PublishBatchInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PublishBatchInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#PublishBatchInput$PublishBatchRequestEntries', type: ShapeType::List_, memberName: 'PublishBatchRequestEntries', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sns#PublishBatchRequestEntryList$member'] ??= new Schema(id: 'com.amazonaws.sns#PublishBatchRequestEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::publishBatchRequestEntry()->getMembers(), targetClass: PublishBatchRequestEntry::class), traits: [14 => true])
            ],
            targetClass: PublishBatchInput::class
        );
    }

    public static function publishBatchRequestEntry(): Schema
    {
        if (isset(self::$PublishBatchRequestEntry)) {
            return self::$PublishBatchRequestEntry;
        }

        return self::$PublishBatchRequestEntry = new Schema(
            id: 'com.amazonaws.sns#PublishBatchRequestEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PublishBatchRequestEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#PublishBatchRequestEntry$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#PublishBatchRequestEntry$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sns#PublishBatchRequestEntry$MessageStructure', type: ShapeType::String_, memberName: 'MessageStructure', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sns#PublishBatchRequestEntry$MessageAttributes', type: ShapeType::Map, memberName: 'MessageAttributes', memberIndex: 4, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MessageAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sns#MessageAttributeMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MessageAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sns#MessageAttributeMap$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::messageAttributeValue()->getMembers(), traits: [0 => 'Value'], targetClass: MessageAttributeValue::class)),
                new Schema(id: 'com.amazonaws.sns#PublishBatchRequestEntry$MessageDeduplicationId', type: ShapeType::String_, memberName: 'MessageDeduplicationId', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sns#PublishBatchRequestEntry$MessageGroupId', type: ShapeType::String_, memberName: 'MessageGroupId', memberIndex: 6)
            ],
            targetClass: PublishBatchRequestEntry::class
        );
    }

    public static function publishBatchResponse(): Schema
    {
        if (isset(self::$PublishBatchResponse)) {
            return self::$PublishBatchResponse;
        }

        return self::$PublishBatchResponse = new Schema(
            id: 'com.amazonaws.sns#PublishBatchResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PublishBatchResponse$Successful', type: ShapeType::List_, memberName: 'Successful', memberIndex: 0, listMember: SchemasMembers::$shared['com.amazonaws.sns#PublishBatchResultEntryList$member'] ??= new Schema(id: 'com.amazonaws.sns#PublishBatchResultEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::publishBatchResultEntry()->getMembers(), targetClass: PublishBatchResultEntry::class)),
                new Schema(id: 'com.amazonaws.sns#PublishBatchResponse$Failed', type: ShapeType::List_, memberName: 'Failed', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sns#BatchResultErrorEntryList$member'] ??= new Schema(id: 'com.amazonaws.sns#BatchResultErrorEntryList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::batchResultErrorEntry()->getMembers(), targetClass: BatchResultErrorEntry::class))
            ],
            targetClass: PublishBatchResponse::class
        );
    }

    public static function publishBatchResultEntry(): Schema
    {
        if (isset(self::$PublishBatchResultEntry)) {
            return self::$PublishBatchResultEntry;
        }

        return self::$PublishBatchResultEntry = new Schema(
            id: 'com.amazonaws.sns#PublishBatchResultEntry',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PublishBatchResultEntry$Id', type: ShapeType::String_, memberName: 'Id', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#PublishBatchResultEntry$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sns#PublishBatchResultEntry$SequenceNumber', type: ShapeType::String_, memberName: 'SequenceNumber', memberIndex: 2)
            ],
            targetClass: PublishBatchResultEntry::class
        );
    }

    public static function publishInput(): Schema
    {
        if (isset(self::$PublishInput)) {
            return self::$PublishInput;
        }

        return self::$PublishInput = new Schema(
            id: 'com.amazonaws.sns#PublishInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PublishInput$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#PublishInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sns#PublishInput$TargetArn', type: ShapeType::String_, memberName: 'TargetArn', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sns#PublishInput$PhoneNumber', type: ShapeType::String_, memberName: 'PhoneNumber', memberIndex: 3, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sns#PublishInput$Subject', type: ShapeType::String_, memberName: 'Subject', memberIndex: 4),
                new Schema(id: 'com.amazonaws.sns#PublishInput$MessageStructure', type: ShapeType::String_, memberName: 'MessageStructure', memberIndex: 5),
                new Schema(id: 'com.amazonaws.sns#PublishInput$MessageAttributes', type: ShapeType::Map, memberName: 'MessageAttributes', memberIndex: 6, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MessageAttributeMap$key'] ??= new Schema(id: 'com.amazonaws.sns#MessageAttributeMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0, traits: [0 => 'Name']), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MessageAttributeMap$value'] ??= new Schema(id: 'com.amazonaws.sns#MessageAttributeMap$value', type: ShapeType::Structure, memberName: 'value', memberIndex: 1, members: self::messageAttributeValue()->getMembers(), traits: [0 => 'Value'], targetClass: MessageAttributeValue::class)),
                new Schema(id: 'com.amazonaws.sns#PublishInput$MessageDeduplicationId', type: ShapeType::String_, memberName: 'MessageDeduplicationId', memberIndex: 7),
                new Schema(id: 'com.amazonaws.sns#PublishInput$MessageGroupId', type: ShapeType::String_, memberName: 'MessageGroupId', memberIndex: 8)
            ],
            targetClass: PublishInput::class
        );
    }

    public static function publishResponse(): Schema
    {
        if (isset(self::$PublishResponse)) {
            return self::$PublishResponse;
        }

        return self::$PublishResponse = new Schema(
            id: 'com.amazonaws.sns#PublishResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PublishResponse$MessageId', type: ShapeType::String_, memberName: 'MessageId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#PublishResponse$SequenceNumber', type: ShapeType::String_, memberName: 'SequenceNumber', memberIndex: 1)
            ],
            targetClass: PublishResponse::class
        );
    }

    public static function putDataProtectionPolicyInput(): Schema
    {
        if (isset(self::$PutDataProtectionPolicyInput)) {
            return self::$PutDataProtectionPolicyInput;
        }

        return self::$PutDataProtectionPolicyInput = new Schema(
            id: 'com.amazonaws.sns#PutDataProtectionPolicyInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#PutDataProtectionPolicyInput$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#PutDataProtectionPolicyInput$DataProtectionPolicy', type: ShapeType::String_, memberName: 'DataProtectionPolicy', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: PutDataProtectionPolicyInput::class
        );
    }

    public static function removePermissionInput(): Schema
    {
        if (isset(self::$RemovePermissionInput)) {
            return self::$RemovePermissionInput;
        }

        return self::$RemovePermissionInput = new Schema(
            id: 'com.amazonaws.sns#RemovePermissionInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#RemovePermissionInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#RemovePermissionInput$Label', type: ShapeType::String_, memberName: 'Label', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: RemovePermissionInput::class
        );
    }

    public static function replayLimitExceededException(): Schema
    {
        if (isset(self::$ReplayLimitExceededException)) {
            return self::$ReplayLimitExceededException;
        }

        return self::$ReplayLimitExceededException = new Schema(
            id: 'com.amazonaws.sns#ReplayLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ReplayLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ReplayLimitExceededException::class
        );
    }

    public static function resourceNotFoundException(): Schema
    {
        if (isset(self::$ResourceNotFoundException)) {
            return self::$ResourceNotFoundException;
        }

        return self::$ResourceNotFoundException = new Schema(
            id: 'com.amazonaws.sns#ResourceNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ResourceNotFoundException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ResourceNotFoundException::class
        );
    }

    public static function sMSSandboxPhoneNumber(): Schema
    {
        if (isset(self::$SMSSandboxPhoneNumber)) {
            return self::$SMSSandboxPhoneNumber;
        }

        return self::$SMSSandboxPhoneNumber = new Schema(
            id: 'com.amazonaws.sns#SMSSandboxPhoneNumber',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SMSSandboxPhoneNumber$PhoneNumber', type: ShapeType::String_, memberName: 'PhoneNumber', memberIndex: 0, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sns#SMSSandboxPhoneNumber$Status', type: ShapeType::Enum, memberName: 'Status', memberIndex: 1, targetClass: SMSSandboxPhoneNumberVerificationStatus::class)
            ],
            targetClass: SMSSandboxPhoneNumber::class
        );
    }

    public static function setEndpointAttributesInput(): Schema
    {
        if (isset(self::$SetEndpointAttributesInput)) {
            return self::$SetEndpointAttributesInput;
        }

        return self::$SetEndpointAttributesInput = new Schema(
            id: 'com.amazonaws.sns#SetEndpointAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SetEndpointAttributesInput$EndpointArn', type: ShapeType::String_, memberName: 'EndpointArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#SetEndpointAttributesInput$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1), traits: [14 => true])
            ],
            targetClass: SetEndpointAttributesInput::class
        );
    }

    public static function setPlatformApplicationAttributesInput(): Schema
    {
        if (isset(self::$SetPlatformApplicationAttributesInput)) {
            return self::$SetPlatformApplicationAttributesInput;
        }

        return self::$SetPlatformApplicationAttributesInput = new Schema(
            id: 'com.amazonaws.sns#SetPlatformApplicationAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SetPlatformApplicationAttributesInput$PlatformApplicationArn', type: ShapeType::String_, memberName: 'PlatformApplicationArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#SetPlatformApplicationAttributesInput$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 1, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1), traits: [14 => true])
            ],
            targetClass: SetPlatformApplicationAttributesInput::class
        );
    }

    public static function setSMSAttributesInput(): Schema
    {
        if (isset(self::$SetSMSAttributesInput)) {
            return self::$SetSMSAttributesInput;
        }

        return self::$SetSMSAttributesInput = new Schema(
            id: 'com.amazonaws.sns#SetSMSAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SetSMSAttributesInput$attributes', type: ShapeType::Map, memberName: 'attributes', memberIndex: 0, mapKey: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$key'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#MapStringToString$value'] ??= new Schema(id: 'com.amazonaws.sns#MapStringToString$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1), traits: [14 => true])
            ],
            targetClass: SetSMSAttributesInput::class
        );
    }

    public static function setSMSAttributesResponse(): Schema
    {
        if (isset(self::$SetSMSAttributesResponse)) {
            return self::$SetSMSAttributesResponse;
        }

        return self::$SetSMSAttributesResponse = new Schema(
            id: 'com.amazonaws.sns#SetSMSAttributesResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: SetSMSAttributesResponse::class
        );
    }

    public static function setSubscriptionAttributesInput(): Schema
    {
        if (isset(self::$SetSubscriptionAttributesInput)) {
            return self::$SetSubscriptionAttributesInput;
        }

        return self::$SetSubscriptionAttributesInput = new Schema(
            id: 'com.amazonaws.sns#SetSubscriptionAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SetSubscriptionAttributesInput$SubscriptionArn', type: ShapeType::String_, memberName: 'SubscriptionArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#SetSubscriptionAttributesInput$AttributeName', type: ShapeType::String_, memberName: 'AttributeName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#SetSubscriptionAttributesInput$AttributeValue', type: ShapeType::String_, memberName: 'AttributeValue', memberIndex: 2)
            ],
            targetClass: SetSubscriptionAttributesInput::class
        );
    }

    public static function setTopicAttributesInput(): Schema
    {
        if (isset(self::$SetTopicAttributesInput)) {
            return self::$SetTopicAttributesInput;
        }

        return self::$SetTopicAttributesInput = new Schema(
            id: 'com.amazonaws.sns#SetTopicAttributesInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SetTopicAttributesInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#SetTopicAttributesInput$AttributeName', type: ShapeType::String_, memberName: 'AttributeName', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#SetTopicAttributesInput$AttributeValue', type: ShapeType::String_, memberName: 'AttributeValue', memberIndex: 2)
            ],
            targetClass: SetTopicAttributesInput::class
        );
    }

    public static function staleTagException(): Schema
    {
        if (isset(self::$StaleTagException)) {
            return self::$StaleTagException;
        }

        return self::$StaleTagException = new Schema(
            id: 'com.amazonaws.sns#StaleTagException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#StaleTagException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: StaleTagException::class
        );
    }

    public static function subscribeInput(): Schema
    {
        if (isset(self::$SubscribeInput)) {
            return self::$SubscribeInput;
        }

        return self::$SubscribeInput = new Schema(
            id: 'com.amazonaws.sns#SubscribeInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SubscribeInput$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#SubscribeInput$Protocol', type: ShapeType::String_, memberName: 'Protocol', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#SubscribeInput$Endpoint', type: ShapeType::String_, memberName: 'Endpoint', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sns#SubscribeInput$Attributes', type: ShapeType::Map, memberName: 'Attributes', memberIndex: 3, mapKey: SchemasMembers::$shared['com.amazonaws.sns#SubscriptionAttributesMap$key'] ??= new Schema(id: 'com.amazonaws.sns#SubscriptionAttributesMap$key', type: ShapeType::String_, memberName: 'key', memberIndex: 0), mapValue: SchemasMembers::$shared['com.amazonaws.sns#SubscriptionAttributesMap$value'] ??= new Schema(id: 'com.amazonaws.sns#SubscriptionAttributesMap$value', type: ShapeType::String_, memberName: 'value', memberIndex: 1)),
                new Schema(id: 'com.amazonaws.sns#SubscribeInput$ReturnSubscriptionArn', type: ShapeType::Boolean, memberName: 'ReturnSubscriptionArn', memberIndex: 4)
            ],
            targetClass: SubscribeInput::class
        );
    }

    public static function subscribeResponse(): Schema
    {
        if (isset(self::$SubscribeResponse)) {
            return self::$SubscribeResponse;
        }

        return self::$SubscribeResponse = new Schema(
            id: 'com.amazonaws.sns#SubscribeResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SubscribeResponse$SubscriptionArn', type: ShapeType::String_, memberName: 'SubscriptionArn', memberIndex: 0)
            ],
            targetClass: SubscribeResponse::class
        );
    }

    public static function subscription(): Schema
    {
        if (isset(self::$Subscription)) {
            return self::$Subscription;
        }

        return self::$Subscription = new Schema(
            id: 'com.amazonaws.sns#Subscription',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#Subscription$SubscriptionArn', type: ShapeType::String_, memberName: 'SubscriptionArn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sns#Subscription$Owner', type: ShapeType::String_, memberName: 'Owner', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sns#Subscription$Protocol', type: ShapeType::String_, memberName: 'Protocol', memberIndex: 2),
                new Schema(id: 'com.amazonaws.sns#Subscription$Endpoint', type: ShapeType::String_, memberName: 'Endpoint', memberIndex: 3),
                new Schema(id: 'com.amazonaws.sns#Subscription$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 4)
            ],
            targetClass: Subscription::class
        );
    }

    public static function subscriptionLimitExceededException(): Schema
    {
        if (isset(self::$SubscriptionLimitExceededException)) {
            return self::$SubscriptionLimitExceededException;
        }

        return self::$SubscriptionLimitExceededException = new Schema(
            id: 'com.amazonaws.sns#SubscriptionLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#SubscriptionLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: SubscriptionLimitExceededException::class
        );
    }

    public static function tag(): Schema
    {
        if (isset(self::$Tag)) {
            return self::$Tag;
        }

        return self::$Tag = new Schema(
            id: 'com.amazonaws.sns#Tag',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#Tag$Key', type: ShapeType::String_, memberName: 'Key', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#Tag$Value', type: ShapeType::String_, memberName: 'Value', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: Tag::class
        );
    }

    public static function tagLimitExceededException(): Schema
    {
        if (isset(self::$TagLimitExceededException)) {
            return self::$TagLimitExceededException;
        }

        return self::$TagLimitExceededException = new Schema(
            id: 'com.amazonaws.sns#TagLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#TagLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: TagLimitExceededException::class
        );
    }

    public static function tagPolicyException(): Schema
    {
        if (isset(self::$TagPolicyException)) {
            return self::$TagPolicyException;
        }

        return self::$TagPolicyException = new Schema(
            id: 'com.amazonaws.sns#TagPolicyException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#TagPolicyException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: TagPolicyException::class
        );
    }

    public static function tagResourceRequest(): Schema
    {
        if (isset(self::$TagResourceRequest)) {
            return self::$TagResourceRequest;
        }

        return self::$TagResourceRequest = new Schema(
            id: 'com.amazonaws.sns#TagResourceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#TagResourceRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#TagResourceRequest$Tags', type: ShapeType::List_, memberName: 'Tags', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sns#TagList$member'] ??= new Schema(id: 'com.amazonaws.sns#TagList$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::tag()->getMembers(), targetClass: Tag::class), traits: [14 => true])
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
            id: 'com.amazonaws.sns#TagResourceResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: TagResourceResponse::class
        );
    }

    public static function throttledException(): Schema
    {
        if (isset(self::$ThrottledException)) {
            return self::$ThrottledException;
        }

        return self::$ThrottledException = new Schema(
            id: 'com.amazonaws.sns#ThrottledException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ThrottledException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ThrottledException::class
        );
    }

    public static function tooManyEntriesInBatchRequestException(): Schema
    {
        if (isset(self::$TooManyEntriesInBatchRequestException)) {
            return self::$TooManyEntriesInBatchRequestException;
        }

        return self::$TooManyEntriesInBatchRequestException = new Schema(
            id: 'com.amazonaws.sns#TooManyEntriesInBatchRequestException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#TooManyEntriesInBatchRequestException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: TooManyEntriesInBatchRequestException::class
        );
    }

    public static function topic(): Schema
    {
        if (isset(self::$Topic)) {
            return self::$Topic;
        }

        return self::$Topic = new Schema(
            id: 'com.amazonaws.sns#Topic',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#Topic$TopicArn', type: ShapeType::String_, memberName: 'TopicArn', memberIndex: 0)
            ],
            targetClass: Topic::class
        );
    }

    public static function topicLimitExceededException(): Schema
    {
        if (isset(self::$TopicLimitExceededException)) {
            return self::$TopicLimitExceededException;
        }

        return self::$TopicLimitExceededException = new Schema(
            id: 'com.amazonaws.sns#TopicLimitExceededException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#TopicLimitExceededException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: TopicLimitExceededException::class
        );
    }

    public static function unsubscribeInput(): Schema
    {
        if (isset(self::$UnsubscribeInput)) {
            return self::$UnsubscribeInput;
        }

        return self::$UnsubscribeInput = new Schema(
            id: 'com.amazonaws.sns#UnsubscribeInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#UnsubscribeInput$SubscriptionArn', type: ShapeType::String_, memberName: 'SubscriptionArn', memberIndex: 0, traits: [14 => true])
            ],
            targetClass: UnsubscribeInput::class
        );
    }

    public static function untagResourceRequest(): Schema
    {
        if (isset(self::$UntagResourceRequest)) {
            return self::$UntagResourceRequest;
        }

        return self::$UntagResourceRequest = new Schema(
            id: 'com.amazonaws.sns#UntagResourceRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#UntagResourceRequest$ResourceArn', type: ShapeType::String_, memberName: 'ResourceArn', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#UntagResourceRequest$TagKeys', type: ShapeType::List_, memberName: 'TagKeys', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sns#TagKeyList$member'] ??= new Schema(id: 'com.amazonaws.sns#TagKeyList$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0), traits: [14 => true])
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
            id: 'com.amazonaws.sns#UntagResourceResponse',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: UntagResourceResponse::class
        );
    }

    public static function userErrorException(): Schema
    {
        if (isset(self::$UserErrorException)) {
            return self::$UserErrorException;
        }

        return self::$UserErrorException = new Schema(
            id: 'com.amazonaws.sns#UserErrorException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#UserErrorException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: UserErrorException::class
        );
    }

    public static function validationException(): Schema
    {
        if (isset(self::$ValidationException)) {
            return self::$ValidationException;
        }

        return self::$ValidationException = new Schema(
            id: 'com.amazonaws.sns#ValidationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#ValidationException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0, traits: [14 => true])
            ], traits: [23 => 'client'],
            targetClass: ValidationException::class
        );
    }

    public static function verificationException(): Schema
    {
        if (isset(self::$VerificationException)) {
            return self::$VerificationException;
        }

        return self::$VerificationException = new Schema(
            id: 'com.amazonaws.sns#VerificationException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#VerificationException$Message', type: ShapeType::String_, memberName: 'Message', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.sns#VerificationException$Status', type: ShapeType::String_, memberName: 'Status', memberIndex: 1, traits: [14 => true])
            ], traits: [23 => 'client'],
            targetClass: VerificationException::class
        );
    }

    public static function verifySMSSandboxPhoneNumberInput(): Schema
    {
        if (isset(self::$VerifySMSSandboxPhoneNumberInput)) {
            return self::$VerifySMSSandboxPhoneNumberInput;
        }

        return self::$VerifySMSSandboxPhoneNumberInput = new Schema(
            id: 'com.amazonaws.sns#VerifySMSSandboxPhoneNumberInput',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sns#VerifySMSSandboxPhoneNumberInput$PhoneNumber', type: ShapeType::String_, memberName: 'PhoneNumber', memberIndex: 0, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.sns#VerifySMSSandboxPhoneNumberInput$OneTimePassword', type: ShapeType::String_, memberName: 'OneTimePassword', memberIndex: 1, traits: [14 => true])
            ],
            targetClass: VerifySMSSandboxPhoneNumberInput::class
        );
    }

    public static function verifySMSSandboxPhoneNumberResult(): Schema
    {
        if (isset(self::$VerifySMSSandboxPhoneNumberResult)) {
            return self::$VerifySMSSandboxPhoneNumberResult;
        }

        return self::$VerifySMSSandboxPhoneNumberResult = new Schema(
            id: 'com.amazonaws.sns#VerifySMSSandboxPhoneNumberResult',
            type: ShapeType::Structure,
            members: [
            ],
            targetClass: VerifySMSSandboxPhoneNumberResult::class
        );
    }

    public static function languageCodeString(): Schema
    {
        if (isset(self::$LanguageCodeString)) {
            return self::$LanguageCodeString;
        }

        return self::$LanguageCodeString = new Schema(
            id: 'com.amazonaws.sns#LanguageCodeString',
            type: ShapeType::Enum,
            targetClass: LanguageCodeString::class
        );
    }

    public static function numberCapability(): Schema
    {
        if (isset(self::$NumberCapability)) {
            return self::$NumberCapability;
        }

        return self::$NumberCapability = new Schema(
            id: 'com.amazonaws.sns#NumberCapability',
            type: ShapeType::Enum,
            targetClass: NumberCapability::class
        );
    }

    public static function routeType(): Schema
    {
        if (isset(self::$RouteType)) {
            return self::$RouteType;
        }

        return self::$RouteType = new Schema(
            id: 'com.amazonaws.sns#RouteType',
            type: ShapeType::Enum,
            targetClass: RouteType::class
        );
    }

    public static function sMSSandboxPhoneNumberVerificationStatus(): Schema
    {
        if (isset(self::$SMSSandboxPhoneNumberVerificationStatus)) {
            return self::$SMSSandboxPhoneNumberVerificationStatus;
        }

        return self::$SMSSandboxPhoneNumberVerificationStatus = new Schema(
            id: 'com.amazonaws.sns#SMSSandboxPhoneNumberVerificationStatus',
            type: ShapeType::Enum,
            targetClass: SMSSandboxPhoneNumberVerificationStatus::class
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
