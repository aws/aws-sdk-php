<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Operation;

use Aws\Services\Sqs\Exception\InvalidAddressException;
use Aws\Services\Sqs\Exception\InvalidAttributeNameException;
use Aws\Services\Sqs\Exception\InvalidAttributeValueException;
use Aws\Services\Sqs\Exception\InvalidSecurityException;
use Aws\Services\Sqs\Exception\QueueDeletedRecentlyException;
use Aws\Services\Sqs\Exception\QueueNameExistsException;
use Aws\Services\Sqs\Exception\RequestThrottledException;
use Aws\Services\Sqs\Exception\SqsException;
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\CreateQueueRequest;
use Aws\Services\Sqs\Output\CreateQueueResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a new standard or FIFO queue. You can pass one or more attributes in the request. Keep the following in mind:
 * If you don't specify the FifoQueue attribute, Amazon SQS creates a standard queue. You can't change the queue type
 * after you create it and you can't convert an existing standard queue into a FIFO queue. You must either create a new
 * FIFO queue for your application or delete your existing standard queue and recreate it as a FIFO queue. For more
 * information, see Moving From a standard queue to a FIFO queue in the Amazon SQS Developer Guide. If you don't provide
 * a value for an attribute, the queue is created with the default value for the attribute. If you delete a queue, you
 * must wait at least 60 seconds before creating a queue with the same name. To successfully create a new queue, you
 * must provide a queue name that adheres to the limits related to queues and is unique within the scope of your queues.
 * After you create a queue, you must wait at least one second after the queue is created to be able to use the queue.
 * To retrieve the URL of a queue, use the GetQueueUrl action. This action only requires the QueueName parameter. When
 * creating queues, keep the following points in mind: If you specify the name of an existing queue and provide the
 * exact same names and values for all its attributes, the CreateQueue action will return the URL of the existing queue
 * instead of creating a new one. If you attempt to create a queue with a name that already exists but with different
 * attribute names or values, the CreateQueue action will return an error. This ensures that existing queues are not
 * inadvertently altered. Cross-account permissions don't apply to this action. For more information, see Grant
 * cross-account permissions to a role and a username in the Amazon SQS Developer Guide.
 */
final class CreateQueueOperation implements OperationInterface
{
    public const NAME = 'CreateQueue';
    public const ID = 'com.amazonaws.sqs#CreateQueue';
    public const SERVICE_ID = 'com.amazonaws.sqs#AmazonSQS';
    public const INPUT_CLASS = CreateQueueRequest::class;
    public const OUTPUT_CLASS = CreateQueueResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sqs#InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'com.amazonaws.sqs#InvalidAttributeName' => 'com.amazonaws.sqs#InvalidAttributeName',
        'InvalidAttributeName' => 'com.amazonaws.sqs#InvalidAttributeName',
        'com.amazonaws.sqs#InvalidAttributeValue' => 'com.amazonaws.sqs#InvalidAttributeValue',
        'InvalidAttributeValue' => 'com.amazonaws.sqs#InvalidAttributeValue',
        'com.amazonaws.sqs#InvalidSecurity' => 'com.amazonaws.sqs#InvalidSecurity',
        'InvalidSecurity' => 'com.amazonaws.sqs#InvalidSecurity',
        'com.amazonaws.sqs#QueueDeletedRecently' => 'com.amazonaws.sqs#QueueDeletedRecently',
        'QueueDeletedRecently' => 'com.amazonaws.sqs#QueueDeletedRecently',
        'AWS.SimpleQueueService.QueueDeletedRecently' => 'com.amazonaws.sqs#QueueDeletedRecently',
        'com.amazonaws.sqs#QueueNameExists' => 'com.amazonaws.sqs#QueueNameExists',
        'QueueNameExists' => 'com.amazonaws.sqs#QueueNameExists',
        'QueueAlreadyExists' => 'com.amazonaws.sqs#QueueNameExists',
        'com.amazonaws.sqs#RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'com.amazonaws.sqs#UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'AWS.SimpleQueueService.UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation'
    ];
    public const TARGET = 'AmazonSQS.CreateQueue';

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
            id: 'com.amazonaws.sqs#CreateQueue',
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
        return CreateQueueRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateQueueResult::schema();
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
            InvalidAddressException::schema(),
            InvalidAttributeNameException::schema(),
            InvalidAttributeValueException::schema(),
            InvalidSecurityException::schema(),
            QueueDeletedRecentlyException::schema(),
            QueueNameExistsException::schema(),
            RequestThrottledException::schema(),
            UnsupportedOperationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CreateQueueRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateQueueResult::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sqs#InvalidAddress' => InvalidAddressException::schema(),
            'InvalidAddress' => InvalidAddressException::schema(),
            'com.amazonaws.sqs#InvalidAttributeName' => InvalidAttributeNameException::schema(),
            'InvalidAttributeName' => InvalidAttributeNameException::schema(),
            'com.amazonaws.sqs#InvalidAttributeValue' => InvalidAttributeValueException::schema(),
            'InvalidAttributeValue' => InvalidAttributeValueException::schema(),
            'com.amazonaws.sqs#InvalidSecurity' => InvalidSecurityException::schema(),
            'InvalidSecurity' => InvalidSecurityException::schema(),
            'com.amazonaws.sqs#QueueDeletedRecently' => QueueDeletedRecentlyException::schema(),
            'QueueDeletedRecently' => QueueDeletedRecentlyException::schema(),
            'AWS.SimpleQueueService.QueueDeletedRecently' => QueueDeletedRecentlyException::schema(),
            'com.amazonaws.sqs#QueueNameExists' => QueueNameExistsException::schema(),
            'QueueNameExists' => QueueNameExistsException::schema(),
            'QueueAlreadyExists' => QueueNameExistsException::schema(),
            'com.amazonaws.sqs#RequestThrottled' => RequestThrottledException::schema(),
            'RequestThrottled' => RequestThrottledException::schema(),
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
