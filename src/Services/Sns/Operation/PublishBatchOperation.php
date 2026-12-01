<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Operation;

use Aws\Services\Sns\Exception\AuthorizationErrorException;
use Aws\Services\Sns\Exception\BatchEntryIdsNotDistinctException;
use Aws\Services\Sns\Exception\BatchRequestTooLongException;
use Aws\Services\Sns\Exception\EmptyBatchRequestException;
use Aws\Services\Sns\Exception\EndpointDisabledException;
use Aws\Services\Sns\Exception\InternalErrorException;
use Aws\Services\Sns\Exception\InvalidBatchEntryIdException;
use Aws\Services\Sns\Exception\InvalidParameterException;
use Aws\Services\Sns\Exception\InvalidParameterValueException;
use Aws\Services\Sns\Exception\InvalidSecurityException;
use Aws\Services\Sns\Exception\KMSAccessDeniedException;
use Aws\Services\Sns\Exception\KMSDisabledException;
use Aws\Services\Sns\Exception\KMSInvalidStateException;
use Aws\Services\Sns\Exception\KMSNotFoundException;
use Aws\Services\Sns\Exception\KMSOptInRequiredException;
use Aws\Services\Sns\Exception\KMSThrottlingException;
use Aws\Services\Sns\Exception\NotFoundException;
use Aws\Services\Sns\Exception\PlatformApplicationDisabledException;
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Exception\TooManyEntriesInBatchRequestException;
use Aws\Services\Sns\Exception\ValidationException;
use Aws\Services\Sns\Input\PublishBatchInput;
use Aws\Services\Sns\Output\PublishBatchResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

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
 */
final class PublishBatchOperation implements OperationInterface
{
    public const NAME = 'PublishBatch';
    public const ID = 'com.amazonaws.sns#PublishBatch';
    public const SERVICE_ID = 'com.amazonaws.sns#AmazonSimpleNotificationService';
    public const INPUT_CLASS = PublishBatchInput::class;
    public const OUTPUT_CLASS = PublishBatchResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sns#AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationError' => 'com.amazonaws.sns#AuthorizationErrorException',
        'com.amazonaws.sns#BatchEntryIdsNotDistinctException' => 'com.amazonaws.sns#BatchEntryIdsNotDistinctException',
        'BatchEntryIdsNotDistinctException' => 'com.amazonaws.sns#BatchEntryIdsNotDistinctException',
        'BatchEntryIdsNotDistinct' => 'com.amazonaws.sns#BatchEntryIdsNotDistinctException',
        'com.amazonaws.sns#BatchRequestTooLongException' => 'com.amazonaws.sns#BatchRequestTooLongException',
        'BatchRequestTooLongException' => 'com.amazonaws.sns#BatchRequestTooLongException',
        'BatchRequestTooLong' => 'com.amazonaws.sns#BatchRequestTooLongException',
        'com.amazonaws.sns#EmptyBatchRequestException' => 'com.amazonaws.sns#EmptyBatchRequestException',
        'EmptyBatchRequestException' => 'com.amazonaws.sns#EmptyBatchRequestException',
        'EmptyBatchRequest' => 'com.amazonaws.sns#EmptyBatchRequestException',
        'com.amazonaws.sns#EndpointDisabledException' => 'com.amazonaws.sns#EndpointDisabledException',
        'EndpointDisabledException' => 'com.amazonaws.sns#EndpointDisabledException',
        'EndpointDisabled' => 'com.amazonaws.sns#EndpointDisabledException',
        'com.amazonaws.sns#InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'InternalError' => 'com.amazonaws.sns#InternalErrorException',
        'com.amazonaws.sns#InvalidBatchEntryIdException' => 'com.amazonaws.sns#InvalidBatchEntryIdException',
        'InvalidBatchEntryIdException' => 'com.amazonaws.sns#InvalidBatchEntryIdException',
        'InvalidBatchEntryId' => 'com.amazonaws.sns#InvalidBatchEntryIdException',
        'com.amazonaws.sns#InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameter' => 'com.amazonaws.sns#InvalidParameterException',
        'com.amazonaws.sns#InvalidParameterValueException' => 'com.amazonaws.sns#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.sns#InvalidParameterValueException',
        'ParameterValueInvalid' => 'com.amazonaws.sns#InvalidParameterValueException',
        'com.amazonaws.sns#InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'InvalidSecurity' => 'com.amazonaws.sns#InvalidSecurityException',
        'com.amazonaws.sns#KMSAccessDeniedException' => 'com.amazonaws.sns#KMSAccessDeniedException',
        'KMSAccessDeniedException' => 'com.amazonaws.sns#KMSAccessDeniedException',
        'KMSAccessDenied' => 'com.amazonaws.sns#KMSAccessDeniedException',
        'com.amazonaws.sns#KMSDisabledException' => 'com.amazonaws.sns#KMSDisabledException',
        'KMSDisabledException' => 'com.amazonaws.sns#KMSDisabledException',
        'KMSDisabled' => 'com.amazonaws.sns#KMSDisabledException',
        'com.amazonaws.sns#KMSInvalidStateException' => 'com.amazonaws.sns#KMSInvalidStateException',
        'KMSInvalidStateException' => 'com.amazonaws.sns#KMSInvalidStateException',
        'KMSInvalidState' => 'com.amazonaws.sns#KMSInvalidStateException',
        'com.amazonaws.sns#KMSNotFoundException' => 'com.amazonaws.sns#KMSNotFoundException',
        'KMSNotFoundException' => 'com.amazonaws.sns#KMSNotFoundException',
        'KMSNotFound' => 'com.amazonaws.sns#KMSNotFoundException',
        'com.amazonaws.sns#KMSOptInRequired' => 'com.amazonaws.sns#KMSOptInRequired',
        'KMSOptInRequired' => 'com.amazonaws.sns#KMSOptInRequired',
        'com.amazonaws.sns#KMSThrottlingException' => 'com.amazonaws.sns#KMSThrottlingException',
        'KMSThrottlingException' => 'com.amazonaws.sns#KMSThrottlingException',
        'KMSThrottling' => 'com.amazonaws.sns#KMSThrottlingException',
        'com.amazonaws.sns#NotFoundException' => 'com.amazonaws.sns#NotFoundException',
        'NotFoundException' => 'com.amazonaws.sns#NotFoundException',
        'NotFound' => 'com.amazonaws.sns#NotFoundException',
        'com.amazonaws.sns#PlatformApplicationDisabledException' => 'com.amazonaws.sns#PlatformApplicationDisabledException',
        'PlatformApplicationDisabledException' => 'com.amazonaws.sns#PlatformApplicationDisabledException',
        'PlatformApplicationDisabled' => 'com.amazonaws.sns#PlatformApplicationDisabledException',
        'com.amazonaws.sns#TooManyEntriesInBatchRequestException' => 'com.amazonaws.sns#TooManyEntriesInBatchRequestException',
        'TooManyEntriesInBatchRequestException' => 'com.amazonaws.sns#TooManyEntriesInBatchRequestException',
        'TooManyEntriesInBatchRequest' => 'com.amazonaws.sns#TooManyEntriesInBatchRequestException',
        'com.amazonaws.sns#ValidationException' => 'com.amazonaws.sns#ValidationException',
        'ValidationException' => 'com.amazonaws.sns#ValidationException'
    ];
    public const TARGET = 'PublishBatch';

    private static ?self $INSTANCE = null;
    private static ?Schema $SCHEMA = null;

    public static function instance(): self
    {
        return self::$INSTANCE ??= new self();
    }

    private function __construct() {}

    public function getName(): string
    {
        return self::NAME;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function getServiceId(): string
    {
        return self::SERVICE_ID;
    }

    public function getServiceExceptionClass(): string
    {
        return SnsException::class;
    }

    public function getRuntimeIdentity(): string
    {
        return self::class;
    }

    public function getEffectiveAuthSchemes(): array
    {
        return self::AUTH_SCHEMES;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.sns#PublishBatch',
            type: ShapeType::Operation,
            traits: [
                Schema::T_ERRORS => self::ERRORS
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return PublishBatchInput::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return PublishBatchResponse::schema();
    }

    public function getOutputSchema(): Schema
    {
        return self::outputSchema();
    }

    /**
     * @return list<Schema> Modeled error schemas.
     */
    public function getErrorSchemas(): array
    {
        return [
            AuthorizationErrorException::schema(),
            BatchEntryIdsNotDistinctException::schema(),
            BatchRequestTooLongException::schema(),
            EmptyBatchRequestException::schema(),
            EndpointDisabledException::schema(),
            InternalErrorException::schema(),
            InvalidBatchEntryIdException::schema(),
            InvalidParameterException::schema(),
            InvalidParameterValueException::schema(),
            InvalidSecurityException::schema(),
            KMSAccessDeniedException::schema(),
            KMSDisabledException::schema(),
            KMSInvalidStateException::schema(),
            KMSNotFoundException::schema(),
            KMSOptInRequiredException::schema(),
            KMSThrottlingException::schema(),
            NotFoundException::schema(),
            PlatformApplicationDisabledException::schema(),
            TooManyEntriesInBatchRequestException::schema(),
            ValidationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return PublishBatchInput::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return PublishBatchResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sns#AuthorizationErrorException' => AuthorizationErrorException::schema(),
            'AuthorizationErrorException' => AuthorizationErrorException::schema(),
            'AuthorizationError' => AuthorizationErrorException::schema(),
            'com.amazonaws.sns#BatchEntryIdsNotDistinctException' => BatchEntryIdsNotDistinctException::schema(),
            'BatchEntryIdsNotDistinctException' => BatchEntryIdsNotDistinctException::schema(),
            'BatchEntryIdsNotDistinct' => BatchEntryIdsNotDistinctException::schema(),
            'com.amazonaws.sns#BatchRequestTooLongException' => BatchRequestTooLongException::schema(),
            'BatchRequestTooLongException' => BatchRequestTooLongException::schema(),
            'BatchRequestTooLong' => BatchRequestTooLongException::schema(),
            'com.amazonaws.sns#EmptyBatchRequestException' => EmptyBatchRequestException::schema(),
            'EmptyBatchRequestException' => EmptyBatchRequestException::schema(),
            'EmptyBatchRequest' => EmptyBatchRequestException::schema(),
            'com.amazonaws.sns#EndpointDisabledException' => EndpointDisabledException::schema(),
            'EndpointDisabledException' => EndpointDisabledException::schema(),
            'EndpointDisabled' => EndpointDisabledException::schema(),
            'com.amazonaws.sns#InternalErrorException' => InternalErrorException::schema(),
            'InternalErrorException' => InternalErrorException::schema(),
            'InternalError' => InternalErrorException::schema(),
            'com.amazonaws.sns#InvalidBatchEntryIdException' => InvalidBatchEntryIdException::schema(),
            'InvalidBatchEntryIdException' => InvalidBatchEntryIdException::schema(),
            'InvalidBatchEntryId' => InvalidBatchEntryIdException::schema(),
            'com.amazonaws.sns#InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameter' => InvalidParameterException::schema(),
            'com.amazonaws.sns#InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'ParameterValueInvalid' => InvalidParameterValueException::schema(),
            'com.amazonaws.sns#InvalidSecurityException' => InvalidSecurityException::schema(),
            'InvalidSecurityException' => InvalidSecurityException::schema(),
            'InvalidSecurity' => InvalidSecurityException::schema(),
            'com.amazonaws.sns#KMSAccessDeniedException' => KMSAccessDeniedException::schema(),
            'KMSAccessDeniedException' => KMSAccessDeniedException::schema(),
            'KMSAccessDenied' => KMSAccessDeniedException::schema(),
            'com.amazonaws.sns#KMSDisabledException' => KMSDisabledException::schema(),
            'KMSDisabledException' => KMSDisabledException::schema(),
            'KMSDisabled' => KMSDisabledException::schema(),
            'com.amazonaws.sns#KMSInvalidStateException' => KMSInvalidStateException::schema(),
            'KMSInvalidStateException' => KMSInvalidStateException::schema(),
            'KMSInvalidState' => KMSInvalidStateException::schema(),
            'com.amazonaws.sns#KMSNotFoundException' => KMSNotFoundException::schema(),
            'KMSNotFoundException' => KMSNotFoundException::schema(),
            'KMSNotFound' => KMSNotFoundException::schema(),
            'com.amazonaws.sns#KMSOptInRequired' => KMSOptInRequiredException::schema(),
            'KMSOptInRequired' => KMSOptInRequiredException::schema(),
            'com.amazonaws.sns#KMSThrottlingException' => KMSThrottlingException::schema(),
            'KMSThrottlingException' => KMSThrottlingException::schema(),
            'KMSThrottling' => KMSThrottlingException::schema(),
            'com.amazonaws.sns#NotFoundException' => NotFoundException::schema(),
            'NotFoundException' => NotFoundException::schema(),
            'NotFound' => NotFoundException::schema(),
            'com.amazonaws.sns#PlatformApplicationDisabledException' => PlatformApplicationDisabledException::schema(),
            'PlatformApplicationDisabledException' => PlatformApplicationDisabledException::schema(),
            'PlatformApplicationDisabled' => PlatformApplicationDisabledException::schema(),
            'com.amazonaws.sns#TooManyEntriesInBatchRequestException' => TooManyEntriesInBatchRequestException::schema(),
            'TooManyEntriesInBatchRequestException' => TooManyEntriesInBatchRequestException::schema(),
            'TooManyEntriesInBatchRequest' => TooManyEntriesInBatchRequestException::schema(),
            'com.amazonaws.sns#ValidationException' => ValidationException::schema(),
            'ValidationException' => ValidationException::schema(),
            default => null
        };
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): ?Schema
    {
        return null;
    }
}
