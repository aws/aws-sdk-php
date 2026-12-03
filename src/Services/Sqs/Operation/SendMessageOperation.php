<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Operation;

use Aws\Services\Sqs\Exception\InvalidAddressException;
use Aws\Services\Sqs\Exception\InvalidMessageContentsException;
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
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\SendMessageRequest;
use Aws\Services\Sqs\Output\SendMessageResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Delivers a message to the specified queue. A message can include only XML, JSON, and unformatted text. The following
 * Unicode characters are allowed. For more information, see the W3C specification for characters. #x9 | #xA | #xD |
 * #x20 to #xD7FF | #xE000 to #xFFFD | #x10000 to #x10FFFF If a message contains characters outside the allowed set,
 * Amazon SQS rejects the message and returns an InvalidMessageContents error. Ensure that your message body includes
 * only valid characters to avoid this exception.
 */
final class SendMessageOperation implements OperationInterface
{
    public const NAME = 'SendMessage';
    public const ID = 'com.amazonaws.sqs#SendMessage';
    public const SERVICE_ID = 'com.amazonaws.sqs#AmazonSQS';
    public const INPUT_CLASS = SendMessageRequest::class;
    public const OUTPUT_CLASS = SendMessageResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sqs#InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'com.amazonaws.sqs#InvalidMessageContents' => 'com.amazonaws.sqs#InvalidMessageContents',
        'InvalidMessageContents' => 'com.amazonaws.sqs#InvalidMessageContents',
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
        'com.amazonaws.sqs#UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'AWS.SimpleQueueService.UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation'
    ];
    public const TARGET = 'AmazonSQS.SendMessage';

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
            id: 'com.amazonaws.sqs#SendMessage',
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
        return SendMessageRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return SendMessageResult::schema();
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
            InvalidMessageContentsException::schema(),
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
            UnsupportedOperationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return SendMessageRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return SendMessageResult::fromMembers($members);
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
            'com.amazonaws.sqs#InvalidMessageContents' => InvalidMessageContentsException::schema(),
            'InvalidMessageContents' => InvalidMessageContentsException::schema(),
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
