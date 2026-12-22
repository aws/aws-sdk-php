<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns;

use Aws\Core\Client\AbstractAwsClient;
use Aws\Core\Client\AbstractAwsClientConfig;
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
use Aws\Services\Sns\Exception\SnsException;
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
use Aws\Services\Sns\Operation\AddPermissionOperation;
use Aws\Services\Sns\Operation\CheckIfPhoneNumberIsOptedOutOperation;
use Aws\Services\Sns\Operation\ConfirmSubscriptionOperation;
use Aws\Services\Sns\Operation\CreatePlatformApplicationOperation;
use Aws\Services\Sns\Operation\CreatePlatformEndpointOperation;
use Aws\Services\Sns\Operation\CreateSMSSandboxPhoneNumberOperation;
use Aws\Services\Sns\Operation\CreateTopicOperation;
use Aws\Services\Sns\Operation\DeleteEndpointOperation;
use Aws\Services\Sns\Operation\DeletePlatformApplicationOperation;
use Aws\Services\Sns\Operation\DeleteSMSSandboxPhoneNumberOperation;
use Aws\Services\Sns\Operation\DeleteTopicOperation;
use Aws\Services\Sns\Operation\GetDataProtectionPolicyOperation;
use Aws\Services\Sns\Operation\GetEndpointAttributesOperation;
use Aws\Services\Sns\Operation\GetPlatformApplicationAttributesOperation;
use Aws\Services\Sns\Operation\GetSMSAttributesOperation;
use Aws\Services\Sns\Operation\GetSMSSandboxAccountStatusOperation;
use Aws\Services\Sns\Operation\GetSubscriptionAttributesOperation;
use Aws\Services\Sns\Operation\GetTopicAttributesOperation;
use Aws\Services\Sns\Operation\ListEndpointsByPlatformApplicationOperation;
use Aws\Services\Sns\Operation\ListOriginationNumbersOperation;
use Aws\Services\Sns\Operation\ListPhoneNumbersOptedOutOperation;
use Aws\Services\Sns\Operation\ListPlatformApplicationsOperation;
use Aws\Services\Sns\Operation\ListSMSSandboxPhoneNumbersOperation;
use Aws\Services\Sns\Operation\ListSubscriptionsByTopicOperation;
use Aws\Services\Sns\Operation\ListSubscriptionsOperation;
use Aws\Services\Sns\Operation\ListTagsForResourceOperation;
use Aws\Services\Sns\Operation\ListTopicsOperation;
use Aws\Services\Sns\Operation\OptInPhoneNumberOperation;
use Aws\Services\Sns\Operation\PublishBatchOperation;
use Aws\Services\Sns\Operation\PublishOperation;
use Aws\Services\Sns\Operation\PutDataProtectionPolicyOperation;
use Aws\Services\Sns\Operation\RemovePermissionOperation;
use Aws\Services\Sns\Operation\SetEndpointAttributesOperation;
use Aws\Services\Sns\Operation\SetPlatformApplicationAttributesOperation;
use Aws\Services\Sns\Operation\SetSMSAttributesOperation;
use Aws\Services\Sns\Operation\SetSubscriptionAttributesOperation;
use Aws\Services\Sns\Operation\SetTopicAttributesOperation;
use Aws\Services\Sns\Operation\SubscribeOperation;
use Aws\Services\Sns\Operation\TagResourceOperation;
use Aws\Services\Sns\Operation\UnsubscribeOperation;
use Aws\Services\Sns\Operation\UntagResourceOperation;
use Aws\Services\Sns\Operation\VerifySMSSandboxPhoneNumberOperation;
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
use Smithy\Client\Pagination\ItemPaginator;
use Smithy\Client\Pagination\Paginator;
use Smithy\Client\Plugin\PluginCollection;
use Smithy\Client\RequestOverrideConfig;
use Smithy\Core\Unit;

/**
 * Client for the Sns service.
 *
 * Emitted by ClientGenerator. Every operation method is a thin
 * typed wrapper around AbstractAwsClient::executeOperation().
 * the pipeline, retry loop, endpoint resolver, signer, and
 * transport all live on the base class.
 *
 * Amazon Simple Notification Service Amazon Simple Notification Service (Amazon SNS) is a web service that enables you
 * to build distributed web-enabled applications. Applications can use Amazon SNS to easily push real-time notification
 * messages to interested subscribers over multiple delivery protocols. For more information about this product see the
 * Amazon SNS product page. For detailed information about Amazon SNS features and their associated API calls, see the
 * Amazon SNS Developer Guide. For information on the permissions you need to use this API, see Identity and access
 * management in Amazon SNS in the Amazon SNS Developer Guide. We also provide SDKs that enable you to access Amazon SNS
 * from your preferred programming language. The SDKs contain functionality that automatically takes care of tasks such
 * as: cryptographically signing your service requests, retrying requests, and handling error responses. For a list of
 * available SDKs, go to Tools for Amazon Web Services.
 */
final class SnsClient extends AbstractAwsClient implements SnsClientInterface
{
    public function __construct(
        AbstractAwsClientConfig $config,
        PluginCollection $plugins = new PluginCollection()
    )
    {
        parent::__construct(
            $config->withService(SnsService::instance()),
            $plugins
        );
    }

    /**
     * Adds a statement to a topic's access control policy, granting access for the specified Amazon Web Services accounts
     * to the specified actions. To remove the ability to change topic permissions, you must deny permissions to the
     * AddPermission, RemovePermission, and SetTopicAttributes actions in your IAM policy.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function addPermission(AddPermissionInput $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            AddPermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Accepts a phone number and indicates whether the phone holder has opted out of receiving SMS messages from your
     * Amazon Web Services account. You cannot send SMS messages to a number that is opted out. To resume sending messages,
     * you can opt in the number by using the OptInPhoneNumber action.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ThrottledException
     * @throws SnsException
     */
    public function checkIfPhoneNumberIsOptedOut(
        CheckIfPhoneNumberIsOptedOutInput $input,
        ?RequestOverrideConfig $overrides = null
    ): CheckIfPhoneNumberIsOptedOutResponse
    {
        /** @var CheckIfPhoneNumberIsOptedOutResponse */
        return $this->executeOperation(
            CheckIfPhoneNumberIsOptedOutOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Verifies an endpoint owner's intent to receive messages by validating the token sent to the endpoint by an earlier
     * Subscribe action. If the token is valid, the action creates a new subscription and returns its Amazon Resource Name
     * (ARN). This call requires an AWS signature only when the AuthenticateOnUnsubscribe flag is set to "true".
     *
     * @throws AuthorizationErrorException
     * @throws FilterPolicyLimitExceededException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws ReplayLimitExceededException
     * @throws SubscriptionLimitExceededException
     * @throws SnsException
     */
    public function confirmSubscription(
        ConfirmSubscriptionInput $input,
        ?RequestOverrideConfig $overrides = null
    ): ConfirmSubscriptionResponse
    {
        /** @var ConfirmSubscriptionResponse */
        return $this->executeOperation(
            ConfirmSubscriptionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a platform application object for one of the supported push notification services, such as APNS and GCM
     * (Firebase Cloud Messaging), to which devices and mobile apps may register. You must specify PlatformPrincipal and
     * PlatformCredential attributes when using the CreatePlatformApplication action. PlatformPrincipal and
     * PlatformCredential are received from the notification service. For ADM, PlatformPrincipal is client id and
     * PlatformCredential is client secret. For APNS and APNS_SANDBOX using certificate credentials, PlatformPrincipal is
     * SSL certificate and PlatformCredential is private key. For APNS and APNS_SANDBOX using token credentials,
     * PlatformPrincipal is signing key ID and PlatformCredential is signing key. For Baidu, PlatformPrincipal is API key
     * and PlatformCredential is secret key. For GCM (Firebase Cloud Messaging) using key credentials, there is no
     * PlatformPrincipal. The PlatformCredential is API key. For GCM (Firebase Cloud Messaging) using token credentials,
     * there is no PlatformPrincipal. The PlatformCredential is a JSON formatted private key file. When using the Amazon Web
     * Services CLI or Amazon Web Services SDKs, the file must be in string format and special characters must be ignored.
     * To format the file correctly, Amazon SNS recommends using the following command: SERVICE_JSON=$(jq @json <
     * service.json). For MPNS, PlatformPrincipal is TLS certificate and PlatformCredential is private key. For WNS,
     * PlatformPrincipal is Package Security Identifier and PlatformCredential is secret key. You can use the returned
     * PlatformApplicationArn as an attribute for the CreatePlatformEndpoint action.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws SnsException
     */
    public function createPlatformApplication(
        CreatePlatformApplicationInput $input,
        ?RequestOverrideConfig $overrides = null
    ): CreatePlatformApplicationResponse
    {
        /** @var CreatePlatformApplicationResponse */
        return $this->executeOperation(
            CreatePlatformApplicationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates an endpoint for a device and mobile app on one of the supported push notification services, such as GCM
     * (Firebase Cloud Messaging) and APNS. CreatePlatformEndpoint requires the PlatformApplicationArn that is returned from
     * CreatePlatformApplication. You can use the returned EndpointArn to send a message to a mobile app or by the Subscribe
     * action for subscription to a topic. The CreatePlatformEndpoint action is idempotent, so if the requester already owns
     * an endpoint with the same device token and attributes, that endpoint's ARN is returned without creating a new
     * endpoint. For more information, see Using Amazon SNS Mobile Push Notifications. When using CreatePlatformEndpoint
     * with Baidu, two attributes must be provided: ChannelId and UserId. The token field must also contain the ChannelId.
     * For more information, see Creating an Amazon SNS Endpoint for Baidu.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function createPlatformEndpoint(
        CreatePlatformEndpointInput $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateEndpointResponse
    {
        /** @var CreateEndpointResponse */
        return $this->executeOperation(
            CreatePlatformEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Adds a destination phone number to an Amazon Web Services account in the SMS sandbox and sends a one-time password
     * (OTP) to that phone number. When you start using Amazon SNS to send SMS messages, your Amazon Web Services account is
     * in the SMS sandbox. The SMS sandbox provides a safe environment for you to try Amazon SNS features without risking
     * your reputation as an SMS sender. While your Amazon Web Services account is in the SMS sandbox, you can use all of
     * the features of Amazon SNS. However, you can send SMS messages only to verified destination phone numbers. For more
     * information, including how to move out of the sandbox to send messages without restrictions, see SMS sandbox in the
     * Amazon SNS Developer Guide.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws OptedOutException
     * @throws ThrottledException
     * @throws UserErrorException
     * @throws SnsException
     */
    public function createSMSSandboxPhoneNumber(
        CreateSMSSandboxPhoneNumberInput $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateSMSSandboxPhoneNumberResult
    {
        /** @var CreateSMSSandboxPhoneNumberResult */
        return $this->executeOperation(
            CreateSMSSandboxPhoneNumberOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Creates a topic to which notifications can be published. Users can create at most 100,000 standard topics (at most
     * 1,000 FIFO topics). For more information, see Creating an Amazon SNS topic in the Amazon SNS Developer Guide. This
     * action is idempotent, so if the requester already owns a topic with the specified name, that topic's ARN is returned
     * without creating a new topic.
     *
     * @throws AuthorizationErrorException
     * @throws ConcurrentAccessException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidSecurityException
     * @throws StaleTagException
     * @throws TagLimitExceededException
     * @throws TagPolicyException
     * @throws TopicLimitExceededException
     * @throws SnsException
     */
    public function createTopic(CreateTopicInput $input, ?RequestOverrideConfig $overrides = null): CreateTopicResponse
    {
        /** @var CreateTopicResponse */
        return $this->executeOperation(
            CreateTopicOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes the endpoint for a device and mobile app from Amazon SNS. This action is idempotent. For more information,
     * see Using Amazon SNS Mobile Push Notifications. When you delete an endpoint that is also subscribed to a topic, then
     * you must also unsubscribe the endpoint from the topic.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws SnsException
     */
    public function deleteEndpoint(DeleteEndpointInput $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteEndpointOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a platform application object for one of the supported push notification services, such as APNS and GCM
     * (Firebase Cloud Messaging). For more information, see Using Amazon SNS Mobile Push Notifications.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws SnsException
     */
    public function deletePlatformApplication(
        DeletePlatformApplicationInput $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeletePlatformApplicationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes an Amazon Web Services account's verified or pending phone number from the SMS sandbox. When you start using
     * Amazon SNS to send SMS messages, your Amazon Web Services account is in the SMS sandbox. The SMS sandbox provides a
     * safe environment for you to try Amazon SNS features without risking your reputation as an SMS sender. While your
     * Amazon Web Services account is in the SMS sandbox, you can use all of the features of Amazon SNS. However, you can
     * send SMS messages only to verified destination phone numbers. For more information, including how to move out of the
     * sandbox to send messages without restrictions, see SMS sandbox in the Amazon SNS Developer Guide.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ResourceNotFoundException
     * @throws ThrottledException
     * @throws UserErrorException
     * @throws SnsException
     */
    public function deleteSMSSandboxPhoneNumber(
        DeleteSMSSandboxPhoneNumberInput $input,
        ?RequestOverrideConfig $overrides = null
    ): DeleteSMSSandboxPhoneNumberResult
    {
        /** @var DeleteSMSSandboxPhoneNumberResult */
        return $this->executeOperation(
            DeleteSMSSandboxPhoneNumberOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a topic and all its subscriptions. Deleting a topic might prevent some messages previously sent to the topic
     * from being delivered to subscribers. This action is idempotent, so deleting a topic that does not exist does not
     * result in an error.
     *
     * @throws AuthorizationErrorException
     * @throws ConcurrentAccessException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidStateException
     * @throws NotFoundException
     * @throws StaleTagException
     * @throws TagPolicyException
     * @throws SnsException
     */
    public function deleteTopic(DeleteTopicInput $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            DeleteTopicOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Amazon SNS message data protection is no longer available to new customers. For more information and guidance on
     * alternatives, see Amazon SNS message data protection availability change. Retrieves the specified inline
     * DataProtectionPolicy document that is stored in the specified Amazon SNS topic.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidSecurityException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function getDataProtectionPolicy(
        GetDataProtectionPolicyInput $input,
        ?RequestOverrideConfig $overrides = null
    ): GetDataProtectionPolicyResponse
    {
        /** @var GetDataProtectionPolicyResponse */
        return $this->executeOperation(
            GetDataProtectionPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the endpoint attributes for a device on one of the supported push notification services, such as GCM
     * (Firebase Cloud Messaging) and APNS. For more information, see Using Amazon SNS Mobile Push Notifications.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function getEndpointAttributes(
        GetEndpointAttributesInput $input,
        ?RequestOverrideConfig $overrides = null
    ): GetEndpointAttributesResponse
    {
        /** @var GetEndpointAttributesResponse */
        return $this->executeOperation(
            GetEndpointAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Retrieves the attributes of the platform application object for the supported push notification services, such as
     * APNS and GCM (Firebase Cloud Messaging). For more information, see Using Amazon SNS Mobile Push Notifications.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function getPlatformApplicationAttributes(
        GetPlatformApplicationAttributesInput $input,
        ?RequestOverrideConfig $overrides = null
    ): GetPlatformApplicationAttributesResponse
    {
        /** @var GetPlatformApplicationAttributesResponse */
        return $this->executeOperation(
            GetPlatformApplicationAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns the settings for sending SMS messages from your Amazon Web Services account. These settings are set with the
     * SetSMSAttributes action.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ThrottledException
     * @throws SnsException
     */
    public function getSMSAttributes(
        ?GetSMSAttributesInput $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetSMSAttributesResponse
    {
        /** @var GetSMSAttributesResponse */
        return $this->executeOperation(
            GetSMSAttributesOperation::instance(),
            $input ?? new GetSMSAttributesInput(),
            $overrides
        );
    }

    /**
     * Retrieves the SMS sandbox status for the calling Amazon Web Services account in the target Amazon Web Services
     * Region. When you start using Amazon SNS to send SMS messages, your Amazon Web Services account is in the SMS sandbox.
     * The SMS sandbox provides a safe environment for you to try Amazon SNS features without risking your reputation as an
     * SMS sender. While your Amazon Web Services account is in the SMS sandbox, you can use all of the features of Amazon
     * SNS. However, you can send SMS messages only to verified destination phone numbers. For more information, including
     * how to move out of the sandbox to send messages without restrictions, see SMS sandbox in the Amazon SNS Developer
     * Guide.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws ThrottledException
     * @throws SnsException
     */
    public function getSMSSandboxAccountStatus(
        ?GetSMSSandboxAccountStatusInput $input = null,
        ?RequestOverrideConfig $overrides = null
    ): GetSMSSandboxAccountStatusResult
    {
        /** @var GetSMSSandboxAccountStatusResult */
        return $this->executeOperation(
            GetSMSSandboxAccountStatusOperation::instance(),
            $input ?? new GetSMSSandboxAccountStatusInput(),
            $overrides
        );
    }

    /**
     * Returns all of the properties of a subscription.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function getSubscriptionAttributes(
        GetSubscriptionAttributesInput $input,
        ?RequestOverrideConfig $overrides = null
    ): GetSubscriptionAttributesResponse
    {
        /** @var GetSubscriptionAttributesResponse */
        return $this->executeOperation(
            GetSubscriptionAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns all of the properties of a topic. Topic properties returned might differ based on the authorization of the
     * user.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidSecurityException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function getTopicAttributes(
        GetTopicAttributesInput $input,
        ?RequestOverrideConfig $overrides = null
    ): GetTopicAttributesResponse
    {
        /** @var GetTopicAttributesResponse */
        return $this->executeOperation(
            GetTopicAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Lists the endpoints and endpoint attributes for devices in a supported push notification service, such as GCM
     * (Firebase Cloud Messaging) and APNS. The results for ListEndpointsByPlatformApplication are paginated and return a
     * limited list of endpoints, up to 100. If additional records are available after the first page results, then a
     * NextToken string will be returned. To receive the next page, you call ListEndpointsByPlatformApplication again using
     * the NextToken string received from the previous call. When there are no more records to return, NextToken will be
     * null. For more information, see Using Amazon SNS Mobile Push Notifications. This action is throttled at 30
     * transactions per second (TPS).
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function listEndpointsByPlatformApplication(
        ListEndpointsByPlatformApplicationInput $input,
        ?RequestOverrideConfig $overrides = null
    ): ListEndpointsByPlatformApplicationResponse
    {
        /** @var ListEndpointsByPlatformApplicationResponse */
        return $this->executeOperation(
            ListEndpointsByPlatformApplicationOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listEndpointsByPlatformApplication()}.
     *
     * @return Paginator<ListEndpointsByPlatformApplicationResponse>
     */
    public function listEndpointsByPlatformApplicationPaginated(
        ListEndpointsByPlatformApplicationInput $input
    ): Paginator
    {
        return $this->createPaginator(
            ListEndpointsByPlatformApplicationOperation::instance(),
            $input,
            ListEndpointsByPlatformApplicationResponse::class
        );
    }

    /**
     * Lists the calling Amazon Web Services account's dedicated origination numbers and their metadata. For more
     * information about origination numbers, see Origination numbers in the Amazon SNS Developer Guide.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ThrottledException
     * @throws ValidationException
     * @throws SnsException
     */
    public function listOriginationNumbers(
        ?ListOriginationNumbersRequest $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListOriginationNumbersResult
    {
        /** @var ListOriginationNumbersResult */
        return $this->executeOperation(
            ListOriginationNumbersOperation::instance(),
            $input ?? new ListOriginationNumbersRequest(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listOriginationNumbers()}.
     *
     * @return ItemPaginator<ListOriginationNumbersResult>
     */
    public function listOriginationNumbersPaginated(?ListOriginationNumbersRequest $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListOriginationNumbersOperation::instance(),
            $input ?? new ListOriginationNumbersRequest(),
            ListOriginationNumbersResult::class
        );
    }

    /**
     * Returns a list of phone numbers that are opted out, meaning you cannot send SMS messages to them. The results for
     * ListPhoneNumbersOptedOut are paginated, and each page returns up to 100 phone numbers. If additional phone numbers
     * are available after the first page of results, then a NextToken string will be returned. To receive the next page,
     * you call ListPhoneNumbersOptedOut again using the NextToken string received from the previous call. When there are no
     * more records to return, NextToken will be null.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ThrottledException
     * @throws SnsException
     */
    public function listPhoneNumbersOptedOut(
        ?ListPhoneNumbersOptedOutInput $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListPhoneNumbersOptedOutResponse
    {
        /** @var ListPhoneNumbersOptedOutResponse */
        return $this->executeOperation(
            ListPhoneNumbersOptedOutOperation::instance(),
            $input ?? new ListPhoneNumbersOptedOutInput(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listPhoneNumbersOptedOut()}.
     *
     * @return Paginator<ListPhoneNumbersOptedOutResponse>
     */
    public function listPhoneNumbersOptedOutPaginated(?ListPhoneNumbersOptedOutInput $input = null): Paginator
    {
        return $this->createPaginator(
            ListPhoneNumbersOptedOutOperation::instance(),
            $input ?? new ListPhoneNumbersOptedOutInput(),
            ListPhoneNumbersOptedOutResponse::class
        );
    }

    /**
     * Lists the platform application objects for the supported push notification services, such as APNS and GCM (Firebase
     * Cloud Messaging). The results for ListPlatformApplications are paginated and return a limited list of applications,
     * up to 100. If additional records are available after the first page results, then a NextToken string will be
     * returned. To receive the next page, you call ListPlatformApplications using the NextToken string received from the
     * previous call. When there are no more records to return, NextToken will be null. For more information, see Using
     * Amazon SNS Mobile Push Notifications. This action is throttled at 15 transactions per second (TPS).
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws SnsException
     */
    public function listPlatformApplications(
        ?ListPlatformApplicationsInput $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListPlatformApplicationsResponse
    {
        /** @var ListPlatformApplicationsResponse */
        return $this->executeOperation(
            ListPlatformApplicationsOperation::instance(),
            $input ?? new ListPlatformApplicationsInput(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listPlatformApplications()}.
     *
     * @return Paginator<ListPlatformApplicationsResponse>
     */
    public function listPlatformApplicationsPaginated(?ListPlatformApplicationsInput $input = null): Paginator
    {
        return $this->createPaginator(
            ListPlatformApplicationsOperation::instance(),
            $input ?? new ListPlatformApplicationsInput(),
            ListPlatformApplicationsResponse::class
        );
    }

    /**
     * Lists the calling Amazon Web Services account's current verified and pending destination phone numbers in the SMS
     * sandbox. When you start using Amazon SNS to send SMS messages, your Amazon Web Services account is in the SMS
     * sandbox. The SMS sandbox provides a safe environment for you to try Amazon SNS features without risking your
     * reputation as an SMS sender. While your Amazon Web Services account is in the SMS sandbox, you can use all of the
     * features of Amazon SNS. However, you can send SMS messages only to verified destination phone numbers. For more
     * information, including how to move out of the sandbox to send messages without restrictions, see SMS sandbox in the
     * Amazon SNS Developer Guide.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ResourceNotFoundException
     * @throws ThrottledException
     * @throws SnsException
     */
    public function listSMSSandboxPhoneNumbers(
        ?ListSMSSandboxPhoneNumbersInput $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListSMSSandboxPhoneNumbersResult
    {
        /** @var ListSMSSandboxPhoneNumbersResult */
        return $this->executeOperation(
            ListSMSSandboxPhoneNumbersOperation::instance(),
            $input ?? new ListSMSSandboxPhoneNumbersInput(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listSMSSandboxPhoneNumbers()}.
     *
     * @return ItemPaginator<ListSMSSandboxPhoneNumbersResult>
     */
    public function listSMSSandboxPhoneNumbersPaginated(?ListSMSSandboxPhoneNumbersInput $input = null): ItemPaginator
    {
        return $this->createItemPaginator(
            ListSMSSandboxPhoneNumbersOperation::instance(),
            $input ?? new ListSMSSandboxPhoneNumbersInput(),
            ListSMSSandboxPhoneNumbersResult::class
        );
    }

    /**
     * Returns a list of the requester's subscriptions. Each call returns a limited list of subscriptions, up to 100. If
     * there are more subscriptions, a NextToken is also returned. Use the NextToken parameter in a new ListSubscriptions
     * call to get further results. This action is throttled at 30 transactions per second (TPS).
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws SnsException
     */
    public function listSubscriptions(
        ?ListSubscriptionsInput $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListSubscriptionsResponse
    {
        /** @var ListSubscriptionsResponse */
        return $this->executeOperation(
            ListSubscriptionsOperation::instance(),
            $input ?? new ListSubscriptionsInput(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listSubscriptions()}.
     *
     * @return Paginator<ListSubscriptionsResponse>
     */
    public function listSubscriptionsPaginated(?ListSubscriptionsInput $input = null): Paginator
    {
        return $this->createPaginator(
            ListSubscriptionsOperation::instance(),
            $input ?? new ListSubscriptionsInput(),
            ListSubscriptionsResponse::class
        );
    }

    /**
     * Returns a list of the subscriptions to a specific topic. Each call returns a limited list of subscriptions, up to
     * 100. If there are more subscriptions, a NextToken is also returned. Use the NextToken parameter in a new
     * ListSubscriptionsByTopic call to get further results. This action is throttled at 30 transactions per second (TPS).
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function listSubscriptionsByTopic(
        ListSubscriptionsByTopicInput $input,
        ?RequestOverrideConfig $overrides = null
    ): ListSubscriptionsByTopicResponse
    {
        /** @var ListSubscriptionsByTopicResponse */
        return $this->executeOperation(
            ListSubscriptionsByTopicOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listSubscriptionsByTopic()}.
     *
     * @return Paginator<ListSubscriptionsByTopicResponse>
     */
    public function listSubscriptionsByTopicPaginated(ListSubscriptionsByTopicInput $input): Paginator
    {
        return $this->createPaginator(
            ListSubscriptionsByTopicOperation::instance(),
            $input,
            ListSubscriptionsByTopicResponse::class
        );
    }

    /**
     * List all tags added to the specified Amazon SNS topic. For an overview, see Amazon SNS Tags in the Amazon Simple
     * Notification Service Developer Guide.
     *
     * @throws AuthorizationErrorException
     * @throws ConcurrentAccessException
     * @throws InvalidParameterException
     * @throws ResourceNotFoundException
     * @throws TagPolicyException
     * @throws SnsException
     */
    public function listTagsForResource(
        ListTagsForResourceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListTagsForResourceResponse
    {
        /** @var ListTagsForResourceResponse */
        return $this->executeOperation(
            ListTagsForResourceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Returns a list of the requester's topics. Each call returns a limited list of topics, up to 100. If there are more
     * topics, a NextToken is also returned. Use the NextToken parameter in a new ListTopics call to get further results.
     * This action is throttled at 30 transactions per second (TPS).
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws SnsException
     */
    public function listTopics(
        ?ListTopicsInput $input = null,
        ?RequestOverrideConfig $overrides = null
    ): ListTopicsResponse
    {
        /** @var ListTopicsResponse */
        return $this->executeOperation(
            ListTopicsOperation::instance(),
            $input ?? new ListTopicsInput(),
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listTopics()}.
     *
     * @return Paginator<ListTopicsResponse>
     */
    public function listTopicsPaginated(?ListTopicsInput $input = null): Paginator
    {
        return $this->createPaginator(
            ListTopicsOperation::instance(),
            $input ?? new ListTopicsInput(),
            ListTopicsResponse::class
        );
    }

    /**
     * Use this request to opt in a phone number that is opted out, which enables you to resume sending SMS messages to the
     * number. You can opt in a phone number only once every 30 days.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ThrottledException
     * @throws SnsException
     */
    public function optInPhoneNumber(
        OptInPhoneNumberInput $input,
        ?RequestOverrideConfig $overrides = null
    ): OptInPhoneNumberResponse
    {
        /** @var OptInPhoneNumberResponse */
        return $this->executeOperation(
            OptInPhoneNumberOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sends a message to an Amazon SNS topic, a text message (SMS message) directly to a phone number, or a message to a
     * mobile platform endpoint (when you specify the TargetArn). If you send a message to a topic, Amazon SNS delivers the
     * message to each endpoint that is subscribed to the topic. The format of the message depends on the notification
     * protocol for each subscribed endpoint. When a messageId is returned, the message is saved and Amazon SNS immediately
     * delivers it to subscribers. To use the Publish action for publishing a message to a mobile endpoint, such as an app
     * on a Kindle device or mobile phone, you must specify the EndpointArn for the TargetArn parameter. The EndpointArn is
     * returned when making a call with the CreatePlatformEndpoint action. For more information about formatting messages,
     * see Send Custom Platform-Specific Payloads in Messages to Mobile Devices. You can publish messages only to topics and
     * endpoints in the same Amazon Web Services Region.
     *
     * @throws AuthorizationErrorException
     * @throws EndpointDisabledException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidParameterValueException
     * @throws InvalidSecurityException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws KMSOptInRequiredException
     * @throws KMSThrottlingException
     * @throws NotFoundException
     * @throws PlatformApplicationDisabledException
     * @throws ValidationException
     * @throws SnsException
     */
    public function publish(PublishInput $input, ?RequestOverrideConfig $overrides = null): PublishResponse
    {
        /** @var PublishResponse */
        return $this->executeOperation(
            PublishOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Publishes up to 10 messages to the specified topic in a single batch. This is a batch version of the Publish API. If
     * you try to send more than 10 messages in a single batch request, you will receive a TooManyEntriesInBatchRequest
     * exception. For FIFO topics, multiple messages within a single batch are published in the order they are sent, and
     * messages are deduplicated within the batch and across batches for five minutes. The result of publishing each message
     * is reported individually in the response. Because the batch request can result in a combination of successful and
     * unsuccessful actions, you should check for batch errors even when the call returns an HTTP status code of 200. By
     * default, the maximum allowed individual message size and the maximum total payload size (the sum of the individual
     * lengths of all of the batched messages) are both 256 KiB (262,144 bytes). To publish larger batches, set the topic's
     * MaximumMessageSize attribute, which supports values up to 1 MiB (1,048,576 bytes). The combined size of all messages
     * in the batch, including each message's body and attributes, must not exceed the topic's MaximumMessageSize. For more
     * information, see Large message payloads in the Amazon SNS Developer Guide. The PublishBatch API can send up to 10
     * messages at a time. If you attempt to send more than 10 messages in one request, you will encounter a
     * TooManyEntriesInBatchRequest exception. In such cases, split your messages into multiple requests, each containing no
     * more than 10 messages. Some actions take lists of parameters. These lists are specified using the param.n notation.
     * Values of n are integers starting from 1. For example, a parameter list with two elements looks like this:
     * &AttributeName.1=first &AttributeName.2=second If you send a batch message to a topic, Amazon SNS publishes the batch
     * message to each endpoint that is subscribed to the topic. The format of the batch message depends on the notification
     * protocol for each subscribed endpoint. When a messageId is returned, the batch message is saved, and Amazon SNS
     * immediately delivers the message to subscribers.
     *
     * @throws AuthorizationErrorException
     * @throws BatchEntryIdsNotDistinctException
     * @throws BatchRequestTooLongException
     * @throws EmptyBatchRequestException
     * @throws EndpointDisabledException
     * @throws InternalErrorException
     * @throws InvalidBatchEntryIdException
     * @throws InvalidParameterException
     * @throws InvalidParameterValueException
     * @throws InvalidSecurityException
     * @throws KMSAccessDeniedException
     * @throws KMSDisabledException
     * @throws KMSInvalidStateException
     * @throws KMSNotFoundException
     * @throws KMSOptInRequiredException
     * @throws KMSThrottlingException
     * @throws NotFoundException
     * @throws PlatformApplicationDisabledException
     * @throws TooManyEntriesInBatchRequestException
     * @throws ValidationException
     * @throws SnsException
     */
    public function publishBatch(
        PublishBatchInput $input,
        ?RequestOverrideConfig $overrides = null
    ): PublishBatchResponse
    {
        /** @var PublishBatchResponse */
        return $this->executeOperation(
            PublishBatchOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Amazon SNS message data protection is no longer available to new customers. For more information and guidance on
     * alternatives, see Amazon SNS message data protection availability change. Adds or updates an inline policy document
     * that is stored in the specified Amazon SNS topic.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidSecurityException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function putDataProtectionPolicy(
        PutDataProtectionPolicyInput $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            PutDataProtectionPolicyOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Removes a statement from a topic's access control policy. To remove the ability to change topic permissions, you must
     * deny permissions to the AddPermission, RemovePermission, and SetTopicAttributes actions in your IAM policy.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function removePermission(RemovePermissionInput $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            RemovePermissionOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the attributes for an endpoint for a device on one of the supported push notification services, such as GCM
     * (Firebase Cloud Messaging) and APNS. For more information, see Using Amazon SNS Mobile Push Notifications.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function setEndpointAttributes(
        SetEndpointAttributesInput $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            SetEndpointAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Sets the attributes of the platform application object for the supported push notification services, such as APNS and
     * GCM (Firebase Cloud Messaging). For more information, see Using Amazon SNS Mobile Push Notifications. For information
     * on configuring attributes for message delivery status, see Using Amazon SNS Application Attributes for Message
     * Delivery Status.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function setPlatformApplicationAttributes(
        SetPlatformApplicationAttributesInput $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            SetPlatformApplicationAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Use this request to set the default settings for sending SMS messages and receiving daily SMS usage reports. You can
     * override some of these settings for a single message when you use the Publish action with the
     * MessageAttributes.entry.N parameter. For more information, see Publishing to a mobile phone in the Amazon SNS
     * Developer Guide. To use this operation, you must grant the Amazon SNS service principal (sns.amazonaws.com)
     * permission to perform the s3:ListBucket action.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ThrottledException
     * @throws SnsException
     */
    public function setSMSAttributes(
        SetSMSAttributesInput $input,
        ?RequestOverrideConfig $overrides = null
    ): SetSMSAttributesResponse
    {
        /** @var SetSMSAttributesResponse */
        return $this->executeOperation(
            SetSMSAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Allows a subscription owner to set an attribute of the subscription to a new value.
     *
     * @throws AuthorizationErrorException
     * @throws FilterPolicyLimitExceededException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws NotFoundException
     * @throws ReplayLimitExceededException
     * @throws SnsException
     */
    public function setSubscriptionAttributes(
        SetSubscriptionAttributesInput $input,
        ?RequestOverrideConfig $overrides = null
    ): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            SetSubscriptionAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Allows a topic owner to set an attribute of the topic to a new value. To remove the ability to change topic
     * permissions, you must deny permissions to the AddPermission, RemovePermission, and SetTopicAttributes actions in your
     * IAM policy.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidSecurityException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function setTopicAttributes(SetTopicAttributesInput $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            SetTopicAttributesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Subscribes an endpoint to an Amazon SNS topic. If the endpoint type is HTTP/S or email, or if the endpoint and the
     * topic are not in the same Amazon Web Services account, the endpoint owner must run the ConfirmSubscription action to
     * confirm the subscription. You call the ConfirmSubscription action with the token from the subscription response.
     * Confirmation tokens are valid for two days. This action is throttled at 100 transactions per second (TPS).
     *
     * @throws AuthorizationErrorException
     * @throws FilterPolicyLimitExceededException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidSecurityException
     * @throws NotFoundException
     * @throws ReplayLimitExceededException
     * @throws SubscriptionLimitExceededException
     * @throws SnsException
     */
    public function subscribe(SubscribeInput $input, ?RequestOverrideConfig $overrides = null): SubscribeResponse
    {
        /** @var SubscribeResponse */
        return $this->executeOperation(
            SubscribeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Add tags to the specified Amazon SNS topic. For an overview, see Amazon SNS Tags in the Amazon SNS Developer Guide.
     * When you use topic tags, keep the following guidelines in mind: Adding more than 50 tags to a topic isn't
     * recommended. Tags don't have any semantic meaning. Amazon SNS interprets tags as character strings. Tags are
     * case-sensitive. A new tag with a key identical to that of an existing tag overwrites the existing tag. Tagging
     * actions are limited to 10 TPS per Amazon Web Services account, per Amazon Web Services Region. If your application
     * requires a higher throughput, file a technical support request.
     *
     * @throws AuthorizationErrorException
     * @throws ConcurrentAccessException
     * @throws InvalidParameterException
     * @throws ResourceNotFoundException
     * @throws StaleTagException
     * @throws TagLimitExceededException
     * @throws TagPolicyException
     * @throws SnsException
     */
    public function tagResource(
        TagResourceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): TagResourceResponse
    {
        /** @var TagResourceResponse */
        return $this->executeOperation(
            TagResourceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Deletes a subscription. If the subscription requires authentication for deletion, only the owner of the subscription
     * or the topic's owner can unsubscribe, and an Amazon Web Services signature is required. If the Unsubscribe call does
     * not require authentication and the requester is not the subscription owner, a final cancellation message is delivered
     * to the endpoint, so that the endpoint owner can easily resubscribe to the topic if the Unsubscribe request was
     * unintended. This action is throttled at 100 transactions per second (TPS).
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws InvalidSecurityException
     * @throws NotFoundException
     * @throws SnsException
     */
    public function unsubscribe(UnsubscribeInput $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            UnsubscribeOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Remove tags from the specified Amazon SNS topic. For an overview, see Amazon SNS Tags in the Amazon SNS Developer
     * Guide.
     *
     * @throws AuthorizationErrorException
     * @throws ConcurrentAccessException
     * @throws InvalidParameterException
     * @throws ResourceNotFoundException
     * @throws StaleTagException
     * @throws TagLimitExceededException
     * @throws TagPolicyException
     * @throws SnsException
     */
    public function untagResource(
        UntagResourceRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): UntagResourceResponse
    {
        /** @var UntagResourceResponse */
        return $this->executeOperation(
            UntagResourceOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Verifies a destination phone number with a one-time password (OTP) for the calling Amazon Web Services account. When
     * you start using Amazon SNS to send SMS messages, your Amazon Web Services account is in the SMS sandbox. The SMS
     * sandbox provides a safe environment for you to try Amazon SNS features without risking your reputation as an SMS
     * sender. While your Amazon Web Services account is in the SMS sandbox, you can use all of the features of Amazon SNS.
     * However, you can send SMS messages only to verified destination phone numbers. For more information, including how to
     * move out of the sandbox to send messages without restrictions, see SMS sandbox in the Amazon SNS Developer Guide.
     *
     * @throws AuthorizationErrorException
     * @throws InternalErrorException
     * @throws InvalidParameterException
     * @throws ResourceNotFoundException
     * @throws ThrottledException
     * @throws VerificationException
     * @throws SnsException
     */
    public function verifySMSSandboxPhoneNumber(
        VerifySMSSandboxPhoneNumberInput $input,
        ?RequestOverrideConfig $overrides = null
    ): VerifySMSSandboxPhoneNumberResult
    {
        /** @var VerifySMSSandboxPhoneNumberResult */
        return $this->executeOperation(
            VerifySMSSandboxPhoneNumberOperation::instance(),
            $input,
            $overrides
        );
    }
}
