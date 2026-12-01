<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Operation;

use Aws\Services\Sns\Exception\AuthorizationErrorException;
use Aws\Services\Sns\Exception\ConcurrentAccessException;
use Aws\Services\Sns\Exception\InternalErrorException;
use Aws\Services\Sns\Exception\InvalidParameterException;
use Aws\Services\Sns\Exception\InvalidSecurityException;
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Exception\StaleTagException;
use Aws\Services\Sns\Exception\TagLimitExceededException;
use Aws\Services\Sns\Exception\TagPolicyException;
use Aws\Services\Sns\Exception\TopicLimitExceededException;
use Aws\Services\Sns\Input\CreateTopicInput;
use Aws\Services\Sns\Output\CreateTopicResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a topic to which notifications can be published. Users can create at most 100,000 standard topics (at most
 * 1,000 FIFO topics). For more information, see Creating an Amazon SNS topic in the Amazon SNS Developer Guide. This
 * action is idempotent, so if the requester already owns a topic with the specified name, that topic's ARN is returned
 * without creating a new topic.
 */
final class CreateTopicOperation implements OperationInterface
{
    public const NAME = 'CreateTopic';
    public const ID = 'com.amazonaws.sns#CreateTopic';
    public const SERVICE_ID = 'com.amazonaws.sns#AmazonSimpleNotificationService';
    public const INPUT_CLASS = CreateTopicInput::class;
    public const OUTPUT_CLASS = CreateTopicResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sns#AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationError' => 'com.amazonaws.sns#AuthorizationErrorException',
        'com.amazonaws.sns#ConcurrentAccessException' => 'com.amazonaws.sns#ConcurrentAccessException',
        'ConcurrentAccessException' => 'com.amazonaws.sns#ConcurrentAccessException',
        'ConcurrentAccess' => 'com.amazonaws.sns#ConcurrentAccessException',
        'com.amazonaws.sns#InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'InternalError' => 'com.amazonaws.sns#InternalErrorException',
        'com.amazonaws.sns#InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameter' => 'com.amazonaws.sns#InvalidParameterException',
        'com.amazonaws.sns#InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'InvalidSecurity' => 'com.amazonaws.sns#InvalidSecurityException',
        'com.amazonaws.sns#StaleTagException' => 'com.amazonaws.sns#StaleTagException',
        'StaleTagException' => 'com.amazonaws.sns#StaleTagException',
        'StaleTag' => 'com.amazonaws.sns#StaleTagException',
        'com.amazonaws.sns#TagLimitExceededException' => 'com.amazonaws.sns#TagLimitExceededException',
        'TagLimitExceededException' => 'com.amazonaws.sns#TagLimitExceededException',
        'TagLimitExceeded' => 'com.amazonaws.sns#TagLimitExceededException',
        'com.amazonaws.sns#TagPolicyException' => 'com.amazonaws.sns#TagPolicyException',
        'TagPolicyException' => 'com.amazonaws.sns#TagPolicyException',
        'TagPolicy' => 'com.amazonaws.sns#TagPolicyException',
        'com.amazonaws.sns#TopicLimitExceededException' => 'com.amazonaws.sns#TopicLimitExceededException',
        'TopicLimitExceededException' => 'com.amazonaws.sns#TopicLimitExceededException',
        'TopicLimitExceeded' => 'com.amazonaws.sns#TopicLimitExceededException'
    ];
    public const TARGET = 'CreateTopic';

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
            id: 'com.amazonaws.sns#CreateTopic',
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
        return CreateTopicInput::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateTopicResponse::schema();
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
            ConcurrentAccessException::schema(),
            InternalErrorException::schema(),
            InvalidParameterException::schema(),
            InvalidSecurityException::schema(),
            StaleTagException::schema(),
            TagLimitExceededException::schema(),
            TagPolicyException::schema(),
            TopicLimitExceededException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CreateTopicInput::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateTopicResponse::fromMembers($members);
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
            'com.amazonaws.sns#ConcurrentAccessException' => ConcurrentAccessException::schema(),
            'ConcurrentAccessException' => ConcurrentAccessException::schema(),
            'ConcurrentAccess' => ConcurrentAccessException::schema(),
            'com.amazonaws.sns#InternalErrorException' => InternalErrorException::schema(),
            'InternalErrorException' => InternalErrorException::schema(),
            'InternalError' => InternalErrorException::schema(),
            'com.amazonaws.sns#InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameter' => InvalidParameterException::schema(),
            'com.amazonaws.sns#InvalidSecurityException' => InvalidSecurityException::schema(),
            'InvalidSecurityException' => InvalidSecurityException::schema(),
            'InvalidSecurity' => InvalidSecurityException::schema(),
            'com.amazonaws.sns#StaleTagException' => StaleTagException::schema(),
            'StaleTagException' => StaleTagException::schema(),
            'StaleTag' => StaleTagException::schema(),
            'com.amazonaws.sns#TagLimitExceededException' => TagLimitExceededException::schema(),
            'TagLimitExceededException' => TagLimitExceededException::schema(),
            'TagLimitExceeded' => TagLimitExceededException::schema(),
            'com.amazonaws.sns#TagPolicyException' => TagPolicyException::schema(),
            'TagPolicyException' => TagPolicyException::schema(),
            'TagPolicy' => TagPolicyException::schema(),
            'com.amazonaws.sns#TopicLimitExceededException' => TopicLimitExceededException::schema(),
            'TopicLimitExceededException' => TopicLimitExceededException::schema(),
            'TopicLimitExceeded' => TopicLimitExceededException::schema(),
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
