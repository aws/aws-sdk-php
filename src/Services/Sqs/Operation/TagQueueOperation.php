<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sqs\Operation;

use Aws\Services\Sqs\Exception\InvalidAddressException;
use Aws\Services\Sqs\Exception\InvalidSecurityException;
use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Exception\RequestThrottledException;
use Aws\Services\Sqs\Exception\SqsException;
use Aws\Services\Sqs\Exception\UnsupportedOperationException;
use Aws\Services\Sqs\Input\TagQueueRequest;
use Aws\Services\Sqs\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Add cost allocation tags to the specified Amazon SQS queue. For an overview, see Tagging Your Amazon SQS Queues in
 * the Amazon SQS Developer Guide. When you use queue tags, keep the following guidelines in mind: Adding more than 50
 * tags to a queue isn't recommended. Tags don't have any semantic meaning. Amazon SQS interprets tags as character
 * strings. Tags are case-sensitive. A new tag with a key identical to that of an existing tag overwrites the existing
 * tag. For a full list of tag restrictions, see Quotas related to queues in the Amazon SQS Developer Guide.
 * Cross-account permissions don't apply to this action. For more information, see Grant cross-account permissions to a
 * role and a username in the Amazon SQS Developer Guide.
 */
final class TagQueueOperation implements OperationInterface
{
    public const NAME = 'TagQueue';
    public const ID = 'com.amazonaws.sqs#TagQueue';
    public const SERVICE_ID = 'com.amazonaws.sqs#AmazonSQS';
    public const INPUT_CLASS = TagQueueRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sqs#InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'InvalidAddress' => 'com.amazonaws.sqs#InvalidAddress',
        'com.amazonaws.sqs#InvalidSecurity' => 'com.amazonaws.sqs#InvalidSecurity',
        'InvalidSecurity' => 'com.amazonaws.sqs#InvalidSecurity',
        'com.amazonaws.sqs#QueueDoesNotExist' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'QueueDoesNotExist' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'AWS.SimpleQueueService.NonExistentQueue' => 'com.amazonaws.sqs#QueueDoesNotExist',
        'com.amazonaws.sqs#RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'RequestThrottled' => 'com.amazonaws.sqs#RequestThrottled',
        'com.amazonaws.sqs#UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation',
        'AWS.SimpleQueueService.UnsupportedOperation' => 'com.amazonaws.sqs#UnsupportedOperation'
    ];
    public const TARGET = 'AmazonSQS.TagQueue';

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
            id: 'com.amazonaws.sqs#TagQueue',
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
        return TagQueueRequest::schema();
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
            QueueDoesNotExistException::schema(),
            RequestThrottledException::schema(),
            UnsupportedOperationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return TagQueueRequest::fromMembers($members);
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
