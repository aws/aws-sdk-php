<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Operation;

use Aws\Services\Sqs\Exception\InvalidAddressException;
use Aws\Services\Sqs\Exception\InvalidSecurityException;
use Aws\Services\Sqs\Exception\KmsAccessDeniedException;
use Aws\Services\Sqs\Exception\KmsDisabledException;
use Aws\Services\Sqs\Exception\KmsInvalidKeyUsageException;
use Aws\Services\Sqs\Exception\KmsInvalidStateException;
use Aws\Services\Sqs\Exception\KmsNotFoundException;
use Aws\Services\Sqs\Exception\KmsOptInRequiredException;
use Aws\Services\Sqs\Exception\KmsThrottledException;
use Aws\Services\Sqs\Exception\OverLimitException;
use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Exception\RequestThrottledException;
use Aws\Services\Sqs\Exception\SqsException;
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\ReceiveMessageRequest;
use Aws\Services\Sqs\Output\ReceiveMessageResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Retrieves one or more messages (up to 10), from the specified queue. Using the WaitTimeSeconds parameter enables
 * long-poll support. For more information, see Amazon SQS Long Polling in the Amazon SQS Developer Guide. Short poll is
 * the default behavior where a weighted random set of machines is sampled on a ReceiveMessage call. Therefore, only the
 * messages on the sampled machines are returned. If the number of messages in the queue is small (fewer than 1,000),
 * you most likely get fewer messages than you requested per ReceiveMessage call. If the number of messages in the queue
 * is extremely small, you might not receive any messages in a particular ReceiveMessage response. If this happens,
 * repeat the request. For each message returned, the response includes the following: The message body. An MD5 digest
 * of the message body. For information about MD5, see RFC1321. The MessageId you received when you sent the message to
 * the queue. The receipt handle. The message attributes. An MD5 digest of the message attributes. The receipt handle is
 * the identifier you must provide when deleting the message. For more information, see Queue and Message Identifiers in
 * the Amazon SQS Developer Guide. You can provide the VisibilityTimeout parameter in your request. The parameter is
 * applied to the messages that Amazon SQS returns in the response. If you don't include the parameter, the overall
 * visibility timeout for the queue is used for the returned messages. The default visibility timeout for a queue is 30
 * seconds. In the future, new attributes might be added. If you write code that calls this action, we recommend that
 * you structure your code so that it can handle new attributes gracefully.
 */
final class ReceiveMessageOperation implements OperationInterface
{
    public const NAME = 'ReceiveMessage';
    public const ID = 'com.amazonaws.sqs#ReceiveMessage';
    public const SERVICE_ID = 'com.amazonaws.sqs#AmazonSQS';
    public const INPUT_CLASS = ReceiveMessageRequest::class;
    public const OUTPUT_CLASS = ReceiveMessageResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sqs#InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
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
        'com.amazonaws.sqs#OverLimit' => 'com.amazonaws.sqs#OverLimit',
        'OverLimit' => 'com.amazonaws.sqs#OverLimit',
        'com.amazonaws.sqs#QueueDoesNotExist' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'QueueDoesNotExist' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'AWS.SimpleQueueService.NonExistentQueue' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'com.amazonaws.sqs#RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'com.amazonaws.sqs#UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'AWS.SimpleQueueService.UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation'
    ];
    public const TARGET = 'AmazonSQS.ReceiveMessage';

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
            id: 'com.amazonaws.sqs#ReceiveMessage',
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
        return ReceiveMessageRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ReceiveMessageResult::schema();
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
            KmsAccessDeniedException::schema(),
            KmsDisabledException::schema(),
            KmsInvalidKeyUsageException::schema(),
            KmsInvalidStateException::schema(),
            KmsNotFoundException::schema(),
            KmsOptInRequiredException::schema(),
            KmsThrottledException::schema(),
            OverLimitException::schema(),
            QueueDoesNotExistException::schema(),
            RequestThrottledException::schema(),
            UnsupportedOperationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ReceiveMessageRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ReceiveMessageResult::fromMembers($members);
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
            'com.amazonaws.sqs#OverLimit' => OverLimitException::schema(),
            'OverLimit' => OverLimitException::schema(),
            'com.amazonaws.sqs#QueueDoesNotExist' => QueueDoesNotExistException::schema(),
            'QueueDoesNotExist' => QueueDoesNotExistException::schema(),
            'AWS.SimpleQueueService.NonExistentQueue' => QueueDoesNotExistException::schema(),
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
