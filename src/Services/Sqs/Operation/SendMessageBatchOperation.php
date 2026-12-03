<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Operation;

use Aws\Services\Sqs\Exception\BatchEntryIdsNotDistinctException;
use Aws\Services\Sqs\Exception\BatchRequestTooLongException;
use Aws\Services\Sqs\Exception\EmptyBatchRequestException;
use Aws\Services\Sqs\Exception\InvalidAddressException;
use Aws\Services\Sqs\Exception\InvalidBatchEntryIdException;
use Aws\Services\Sqs\Exception\InvalidSecurityException;
use Aws\Services\Sqs\Exception\KmsAccessDeniedException;
use Aws\Services\Sqs\Exception\KmsDisabledException;
use Aws\Services\Sqs\Exception\KmsInvalidKeyUsageException;
use Aws\Services\Sqs\Exception\KmsInvalidStateException;
use Aws\Services\Sqs\Exception\KmsNotFoundException;
use Aws\Services\Sqs\Exception\KmsOptInRequiredException;
use Aws\Services\Sqs\Exception\KmsThrottledException;
use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Exception\RequestThrottledException;
use Aws\Services\Sqs\Exception\SqsException;
use Aws\Services\Sqs\Exception\TooManyEntriesInBatchRequestException;
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\SendMessageBatchRequest;
use Aws\Services\Sqs\Output\SendMessageBatchResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * You can use SendMessageBatch to send up to 10 messages to the specified queue by assigning either identical or
 * different values to each message (or by not assigning values at all). This is a batch version of SendMessage. For a
 * FIFO queue, multiple messages within a single batch are enqueued in the order they are sent. The result of sending
 * each message is reported individually in the response. Because the batch request can result in a combination of
 * successful and unsuccessful actions, you should check for batch errors even when the call returns an HTTP status code
 * of 200. The maximum allowed individual message size and the maximum total payload size (the sum of the individual
 * lengths of all of the batched messages) are both 1 MiB 1,048,576 bytes. A message can include only XML, JSON, and
 * unformatted text. The following Unicode characters are allowed. For more information, see the W3C specification for
 * characters. #x9 | #xA | #xD | #x20 to #xD7FF | #xE000 to #xFFFD | #x10000 to #x10FFFF If a message contains
 * characters outside the allowed set, Amazon SQS rejects the message and returns an InvalidMessageContents error.
 * Ensure that your message body includes only valid characters to avoid this exception. If you don't specify the
 * DelaySeconds parameter for an entry, Amazon SQS uses the default value for the queue.
 */
final class SendMessageBatchOperation implements OperationInterface
{
    public const NAME = 'SendMessageBatch';
    public const ID = 'com.amazonaws.sqs#SendMessageBatch';
    public const SERVICE_ID = 'com.amazonaws.sqs#AmazonSQS';
    public const INPUT_CLASS = SendMessageBatchRequest::class;
    public const OUTPUT_CLASS = SendMessageBatchResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sqs#BatchEntryIdsNotDistinct' => 'com.amazonaws.sqs#BatchEntryIdsNotDistinct',
        'BatchEntryIdsNotDistinct' => 'com.amazonaws.sqs#BatchEntryIdsNotDistinct',
        'AWS.SimpleQueueService.BatchEntryIdsNotDistinct' => 'com.amazonaws.sqs#BatchEntryIdsNotDistinct',
        'com.amazonaws.sqs#BatchRequestTooLong' => 'com.amazonaws.sqs#BatchRequestTooLong',
        'BatchRequestTooLong' => 'com.amazonaws.sqs#BatchRequestTooLong',
        'AWS.SimpleQueueService.BatchRequestTooLong' => 'com.amazonaws.sqs#BatchRequestTooLong',
        'com.amazonaws.sqs#EmptyBatchRequest' => 'com.amazonaws.sqs#EmptyBatchRequest',
        'EmptyBatchRequest' => 'com.amazonaws.sqs#EmptyBatchRequest',
        'AWS.SimpleQueueService.EmptyBatchRequest' => 'com.amazonaws.sqs#EmptyBatchRequest',
        'com.amazonaws.sqs#InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'com.amazonaws.sqs#InvalidBatchEntryId' => 'com.amazonaws.sqs#InvalidBatchEntryId',
        'InvalidBatchEntryId' => 'com.amazonaws.sqs#InvalidBatchEntryId',
        'AWS.SimpleQueueService.InvalidBatchEntryId' => 'com.amazonaws.sqs#InvalidBatchEntryId',
        'com.amazonaws.sqs#InvalidSecurity' => 'com.amazonaws.sqs#InvalidSecurity',
        'InvalidSecurity' => 'com.amazonaws.sqs#InvalidSecurity',
        'com.amazonaws.sqs#KmsAccessDenied' => 'com.amazonaws.sqs#KmsAccessDenied',
        'KmsAccessDenied' => 'com.amazonaws.sqs#KmsAccessDenied',
        'KMS.AccessDeniedException' => 'com.amazonaws.sqs#KmsAccessDenied',
        'com.amazonaws.sqs#KmsDisabled' => 'com.amazonaws.sqs#KmsDisabled',
        'KmsDisabled' => 'com.amazonaws.sqs#KmsDisabled',
        'KMS.DisabledException' => 'com.amazonaws.sqs#KmsDisabled',
        'com.amazonaws.sqs#KmsInvalidKeyUsage' => 'com.amazonaws.sqs#KmsInvalidKeyUsage',
        'KmsInvalidKeyUsage' => 'com.amazonaws.sqs#KmsInvalidKeyUsage',
        'KMS.InvalidKeyUsageException' => 'com.amazonaws.sqs#KmsInvalidKeyUsage',
        'com.amazonaws.sqs#KmsInvalidState' => 'com.amazonaws.sqs#KmsInvalidState',
        'KmsInvalidState' => 'com.amazonaws.sqs#KmsInvalidState',
        'KMS.InvalidStateException' => 'com.amazonaws.sqs#KmsInvalidState',
        'com.amazonaws.sqs#KmsNotFound' => 'com.amazonaws.sqs#KmsNotFound',
        'KmsNotFound' => 'com.amazonaws.sqs#KmsNotFound',
        'KMS.NotFoundException' => 'com.amazonaws.sqs#KmsNotFound',
        'com.amazonaws.sqs#KmsOptInRequired' => 'com.amazonaws.sqs#KmsOptInRequired',
        'KmsOptInRequired' => 'com.amazonaws.sqs#KmsOptInRequired',
        'KMS.OptInRequired' => 'com.amazonaws.sqs#KmsOptInRequired',
        'com.amazonaws.sqs#KmsThrottled' => 'com.amazonaws.sqs#KmsThrottled',
        'KmsThrottled' => 'com.amazonaws.sqs#KmsThrottled',
        'KMS.ThrottlingException' => 'com.amazonaws.sqs#KmsThrottled',
        'com.amazonaws.sqs#QueueDoesNotExist' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'QueueDoesNotExist' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'AWS.SimpleQueueService.NonExistentQueue' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'com.amazonaws.sqs#RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'com.amazonaws.sqs#TooManyEntriesInBatchRequest' => 'com.amazonaws.sqs#TooManyEntriesInBatchRequest',
        'TooManyEntriesInBatchRequest' => 'com.amazonaws.sqs#TooManyEntriesInBatchRequest',
        'AWS.SimpleQueueService.TooManyEntriesInBatchRequest' => 'com.amazonaws.sqs#TooManyEntriesInBatchRequest',
        'com.amazonaws.sqs#UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'AWS.SimpleQueueService.UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation'
    ];
    public const TARGET = 'AmazonSQS.SendMessageBatch';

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
        return SqsException::class;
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
            id: 'com.amazonaws.sqs#SendMessageBatch',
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
        return SendMessageBatchRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return SendMessageBatchResult::schema();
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
            BatchEntryIdsNotDistinctException::schema(),
            BatchRequestTooLongException::schema(),
            EmptyBatchRequestException::schema(),
            InvalidAddressException::schema(),
            InvalidBatchEntryIdException::schema(),
            InvalidSecurityException::schema(),
            KmsAccessDeniedException::schema(),
            KmsDisabledException::schema(),
            KmsInvalidKeyUsageException::schema(),
            KmsInvalidStateException::schema(),
            KmsNotFoundException::schema(),
            KmsOptInRequiredException::schema(),
            KmsThrottledException::schema(),
            QueueDoesNotExistException::schema(),
            RequestThrottledException::schema(),
            TooManyEntriesInBatchRequestException::schema(),
            UnsupportedOperationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return SendMessageBatchRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return SendMessageBatchResult::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sqs#BatchEntryIdsNotDistinct' => BatchEntryIdsNotDistinctException::schema(),
            'BatchEntryIdsNotDistinct' => BatchEntryIdsNotDistinctException::schema(),
            'AWS.SimpleQueueService.BatchEntryIdsNotDistinct' => BatchEntryIdsNotDistinctException::schema(),
            'com.amazonaws.sqs#BatchRequestTooLong' => BatchRequestTooLongException::schema(),
            'BatchRequestTooLong' => BatchRequestTooLongException::schema(),
            'AWS.SimpleQueueService.BatchRequestTooLong' => BatchRequestTooLongException::schema(),
            'com.amazonaws.sqs#EmptyBatchRequest' => EmptyBatchRequestException::schema(),
            'EmptyBatchRequest' => EmptyBatchRequestException::schema(),
            'AWS.SimpleQueueService.EmptyBatchRequest' => EmptyBatchRequestException::schema(),
            'com.amazonaws.sqs#InvalidAddress' => InvalidAddressException::schema(),
            'InvalidAddress' => InvalidAddressException::schema(),
            'com.amazonaws.sqs#InvalidBatchEntryId' => InvalidBatchEntryIdException::schema(),
            'InvalidBatchEntryId' => InvalidBatchEntryIdException::schema(),
            'AWS.SimpleQueueService.InvalidBatchEntryId' => InvalidBatchEntryIdException::schema(),
            'com.amazonaws.sqs#InvalidSecurity' => InvalidSecurityException::schema(),
            'InvalidSecurity' => InvalidSecurityException::schema(),
            'com.amazonaws.sqs#KmsAccessDenied' => KmsAccessDeniedException::schema(),
            'KmsAccessDenied' => KmsAccessDeniedException::schema(),
            'KMS.AccessDeniedException' => KmsAccessDeniedException::schema(),
            'com.amazonaws.sqs#KmsDisabled' => KmsDisabledException::schema(),
            'KmsDisabled' => KmsDisabledException::schema(),
            'KMS.DisabledException' => KmsDisabledException::schema(),
            'com.amazonaws.sqs#KmsInvalidKeyUsage' => KmsInvalidKeyUsageException::schema(),
            'KmsInvalidKeyUsage' => KmsInvalidKeyUsageException::schema(),
            'KMS.InvalidKeyUsageException' => KmsInvalidKeyUsageException::schema(),
            'com.amazonaws.sqs#KmsInvalidState' => KmsInvalidStateException::schema(),
            'KmsInvalidState' => KmsInvalidStateException::schema(),
            'KMS.InvalidStateException' => KmsInvalidStateException::schema(),
            'com.amazonaws.sqs#KmsNotFound' => KmsNotFoundException::schema(),
            'KmsNotFound' => KmsNotFoundException::schema(),
            'KMS.NotFoundException' => KmsNotFoundException::schema(),
            'com.amazonaws.sqs#KmsOptInRequired' => KmsOptInRequiredException::schema(),
            'KmsOptInRequired' => KmsOptInRequiredException::schema(),
            'KMS.OptInRequired' => KmsOptInRequiredException::schema(),
            'com.amazonaws.sqs#KmsThrottled' => KmsThrottledException::schema(),
            'KmsThrottled' => KmsThrottledException::schema(),
            'KMS.ThrottlingException' => KmsThrottledException::schema(),
            'com.amazonaws.sqs#QueueDoesNotExist' => QueueDoesNotExistException::schema(),
            'QueueDoesNotExist' => QueueDoesNotExistException::schema(),
            'AWS.SimpleQueueService.NonExistentQueue' => QueueDoesNotExistException::schema(),
            'com.amazonaws.sqs#RequestThrottled' => RequestThrottledException::schema(),
            'RequestThrottled' => RequestThrottledException::schema(),
            'com.amazonaws.sqs#TooManyEntriesInBatchRequest' => TooManyEntriesInBatchRequestException::schema(),
            'TooManyEntriesInBatchRequest' => TooManyEntriesInBatchRequestException::schema(),
            'AWS.SimpleQueueService.TooManyEntriesInBatchRequest' => TooManyEntriesInBatchRequestException::schema(),
            'com.amazonaws.sqs#UnsupportedOperation' => UnsupportedOperationException::schema(),
            'UnsupportedOperation' => UnsupportedOperationException::schema(),
            'AWS.SimpleQueueService.UnsupportedOperation' => UnsupportedOperationException::schema(),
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
