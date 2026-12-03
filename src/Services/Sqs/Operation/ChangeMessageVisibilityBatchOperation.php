<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Operation;

use Aws\Services\Sqs\Exception\BatchEntryIdsNotDistinctException;
use Aws\Services\Sqs\Exception\EmptyBatchRequestException;
use Aws\Services\Sqs\Exception\InvalidAddressException;
use Aws\Services\Sqs\Exception\InvalidBatchEntryIdException;
use Aws\Services\Sqs\Exception\InvalidSecurityException;
use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Exception\RequestThrottledException;
use Aws\Services\Sqs\Exception\SqsException;
use Aws\Services\Sqs\Exception\TooManyEntriesInBatchRequestException;
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\ChangeMessageVisibilityBatchRequest;
use Aws\Services\Sqs\Output\ChangeMessageVisibilityBatchResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Changes the visibility timeout of multiple messages. This is a batch version of ChangeMessageVisibility. The result
 * of the action on each message is reported individually in the response. You can send up to 10 ChangeMessageVisibility
 * requests with each ChangeMessageVisibilityBatch action. Because the batch request can result in a combination of
 * successful and unsuccessful actions, you should check for batch errors even when the call returns an HTTP status code
 * of 200.
 */
final class ChangeMessageVisibilityBatchOperation implements OperationInterface
{
    public const NAME = 'ChangeMessageVisibilityBatch';
    public const ID = 'com.amazonaws.sqs#ChangeMessageVisibilityBatch';
    public const SERVICE_ID = 'com.amazonaws.sqs#AmazonSQS';
    public const INPUT_CLASS = ChangeMessageVisibilityBatchRequest::class;
    public const OUTPUT_CLASS = ChangeMessageVisibilityBatchResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sqs#BatchEntryIdsNotDistinct' => 'com.amazonaws.sqs#BatchEntryIdsNotDistinct',
        'BatchEntryIdsNotDistinct' => 'com.amazonaws.sqs#BatchEntryIdsNotDistinct',
        'AWS.SimpleQueueService.BatchEntryIdsNotDistinct' => 'com.amazonaws.sqs#BatchEntryIdsNotDistinct',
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
    public const TARGET = 'AmazonSQS.ChangeMessageVisibilityBatch';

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
            id: 'com.amazonaws.sqs#ChangeMessageVisibilityBatch',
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
        return ChangeMessageVisibilityBatchRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ChangeMessageVisibilityBatchResult::schema();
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
            EmptyBatchRequestException::schema(),
            InvalidAddressException::schema(),
            InvalidBatchEntryIdException::schema(),
            InvalidSecurityException::schema(),
            QueueDoesNotExistException::schema(),
            RequestThrottledException::schema(),
            TooManyEntriesInBatchRequestException::schema(),
            UnsupportedOperationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ChangeMessageVisibilityBatchRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ChangeMessageVisibilityBatchResult::fromMembers($members);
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
