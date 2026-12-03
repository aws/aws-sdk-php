<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Operation;

use Aws\Services\Sqs\Exception\InvalidAddressException;
use Aws\Services\Sqs\Exception\InvalidSecurityException;
use Aws\Services\Sqs\Exception\MessageNotInflightException;
use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Exception\ReceiptHandleIsInvalidException;
use Aws\Services\Sqs\Exception\RequestThrottledException;
use Aws\Services\Sqs\Exception\SqsException;
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\ChangeMessageVisibilityRequest;
use Aws\Services\Sqs\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Changes the visibility timeout of a specified message in a queue to a new value. The default visibility timeout for a
 * message is 30 seconds. The minimum is 0 seconds. The maximum is 12 hours. For more information, see Visibility
 * Timeout in the Amazon SQS Developer Guide. For example, if the default timeout for a queue is 60 seconds, 15 seconds
 * have elapsed since you received the message, and you send a ChangeMessageVisibility call with VisibilityTimeout set
 * to 10 seconds, the 10 seconds begin to count from the time that you make the ChangeMessageVisibility call. Thus, any
 * attempt to change the visibility timeout or to delete that message 10 seconds after you initially change the
 * visibility timeout (a total of 25 seconds) might result in an error. An Amazon SQS message has three basic states:
 * Sent to a queue by a producer. Received from the queue by a consumer. Deleted from the queue. A message is considered
 * to be stored after it is sent to a queue by a producer, but not yet received from the queue by a consumer (that is,
 * between states 1 and 2). There is no limit to the number of stored messages. A message is considered to be in flight
 * after it is received from a queue by a consumer, but not yet deleted from the queue (that is, between states 2 and
 * 3). There is a limit to the number of in flight messages. Limits that apply to in flight messages are unrelated to
 * the unlimited number of stored messages. For most standard queues (depending on queue traffic and message backlog),
 * there can be a maximum of approximately 120,000 in flight messages (received from a queue by a consumer, but not yet
 * deleted from the queue). If you reach this limit, Amazon SQS returns the OverLimit error message. To avoid reaching
 * the limit, you should delete messages from the queue after they're processed. You can also increase the number of
 * queues you use to process your messages. To request a limit increase, file a support request. For FIFO queues, there
 * can be a maximum of 120,000 in flight messages (received from a queue by a consumer, but not yet deleted from the
 * queue). If you reach this limit, Amazon SQS returns no error messages. If you attempt to set the VisibilityTimeout to
 * a value greater than the maximum time left, Amazon SQS returns an error. Amazon SQS doesn't automatically recalculate
 * and increase the timeout to the maximum remaining time. Unlike with a queue, when you change the visibility timeout
 * for a specific message the timeout value is applied immediately but isn't saved in memory for that message. If you
 * don't delete a message after it is received, the visibility timeout for the message reverts to the original timeout
 * value (not to the value you set using the ChangeMessageVisibility action) the next time the message is received.
 */
final class ChangeMessageVisibilityOperation implements OperationInterface
{
    public const NAME = 'ChangeMessageVisibility';
    public const ID = 'com.amazonaws.sqs#ChangeMessageVisibility';
    public const SERVICE_ID = 'com.amazonaws.sqs#AmazonSQS';
    public const INPUT_CLASS = ChangeMessageVisibilityRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sqs#InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'com.amazonaws.sqs#InvalidSecurity' => 'com.amazonaws.sqs#InvalidSecurity',
        'InvalidSecurity' => 'com.amazonaws.sqs#InvalidSecurity',
        'com.amazonaws.sqs#MessageNotInflight' => 'com.amazonaws.sqs#MessageNotInflight',
        'MessageNotInflight' => 'com.amazonaws.sqs#MessageNotInflight',
        'AWS.SimpleQueueService.MessageNotInflight' => 'com.amazonaws.sqs#MessageNotInflight',
        'com.amazonaws.sqs#QueueDoesNotExist' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'QueueDoesNotExist' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'AWS.SimpleQueueService.NonExistentQueue' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'com.amazonaws.sqs#ReceiptHandleIsInvalid' => 'com.amazonaws.sqs#ReceiptHandleIsInvalid',
        'ReceiptHandleIsInvalid' => 'com.amazonaws.sqs#ReceiptHandleIsInvalid',
        'com.amazonaws.sqs#RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'com.amazonaws.sqs#UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'AWS.SimpleQueueService.UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation'
    ];
    public const TARGET = 'AmazonSQS.ChangeMessageVisibility';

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
            id: 'com.amazonaws.sqs#ChangeMessageVisibility',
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
        return ChangeMessageVisibilityRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return Unit::schema();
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
            InvalidSecurityException::schema(),
            MessageNotInflightException::schema(),
            QueueDoesNotExistException::schema(),
            ReceiptHandleIsInvalidException::schema(),
            RequestThrottledException::schema(),
            UnsupportedOperationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ChangeMessageVisibilityRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return Unit::fromMembers($members);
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
            'com.amazonaws.sqs#InvalidSecurity' => InvalidSecurityException::schema(),
            'InvalidSecurity' => InvalidSecurityException::schema(),
            'com.amazonaws.sqs#MessageNotInflight' => MessageNotInflightException::schema(),
            'MessageNotInflight' => MessageNotInflightException::schema(),
            'AWS.SimpleQueueService.MessageNotInflight' => MessageNotInflightException::schema(),
            'com.amazonaws.sqs#QueueDoesNotExist' => QueueDoesNotExistException::schema(),
            'QueueDoesNotExist' => QueueDoesNotExistException::schema(),
            'AWS.SimpleQueueService.NonExistentQueue' => QueueDoesNotExistException::schema(),
            'com.amazonaws.sqs#ReceiptHandleIsInvalid' => ReceiptHandleIsInvalidException::schema(),
            'ReceiptHandleIsInvalid' => ReceiptHandleIsInvalidException::schema(),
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
