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
use Aws\Services\Sqs\Exception\OverLimitException;
use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Exception\RequestThrottledException;
use Aws\Services\Sqs\Exception\SqsException;
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\SetQueueAttributesRequest;
use Aws\Services\Sqs\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Sets the value of one or more queue attributes, like a policy. When you change a queue's attributes, the change can
 * take up to 60 seconds for most of the attributes to propagate throughout the Amazon SQS system. Changes made to the
 * MessageRetentionPeriod attribute can take up to 15 minutes and will impact existing messages in the queue potentially
 * causing them to be expired and deleted if the MessageRetentionPeriod is reduced below the age of existing messages.
 * In the future, new attributes might be added. If you write code that calls this action, we recommend that you
 * structure your code so that it can handle new attributes gracefully. Cross-account permissions don't apply to this
 * action. For more information, see Grant cross-account permissions to a role and a username in the Amazon SQS
 * Developer Guide. To remove the ability to change queue permissions, you must deny permission to the AddPermission,
 * RemovePermission, and SetQueueAttributes actions in your IAM policy.
 */
final class SetQueueAttributesOperation implements OperationInterface
{
    public const NAME = 'SetQueueAttributes';
    public const ID = 'com.amazonaws.sqs#SetQueueAttributes';
    public const SERVICE_ID = 'com.amazonaws.sqs#AmazonSQS';
    public const INPUT_CLASS = SetQueueAttributesRequest::class;
    public const OUTPUT_CLASS = Unit::class;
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
    public const TARGET = 'AmazonSQS.SetQueueAttributes';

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
            id: 'com.amazonaws.sqs#SetQueueAttributes',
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
        return SetQueueAttributesRequest::schema();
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
            InvalidAttributeNameException::schema(),
            InvalidAttributeValueException::schema(),
            InvalidSecurityException::schema(),
            OverLimitException::schema(),
            QueueDoesNotExistException::schema(),
            RequestThrottledException::schema(),
            UnsupportedOperationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return SetQueueAttributesRequest::fromMembers($members);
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
            'com.amazonaws.sqs#InvalidAttributeName' => InvalidAttributeNameException::schema(),
            'InvalidAttributeName' => InvalidAttributeNameException::schema(),
            'com.amazonaws.sqs#InvalidAttributeValue' => InvalidAttributeValueException::schema(),
            'InvalidAttributeValue' => InvalidAttributeValueException::schema(),
            'com.amazonaws.sqs#InvalidSecurity' => InvalidSecurityException::schema(),
            'InvalidSecurity' => InvalidSecurityException::schema(),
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
