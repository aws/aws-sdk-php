<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Operation;

use Aws\Services\Sns\Exception\AuthorizationErrorException;
use Aws\Services\Sns\Exception\ConcurrentAccessException;
use Aws\Services\Sns\Exception\InvalidParameterException;
use Aws\Services\Sns\Exception\ResourceNotFoundException;
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Exception\StaleTagException;
use Aws\Services\Sns\Exception\TagLimitExceededException;
use Aws\Services\Sns\Exception\TagPolicyException;
use Aws\Services\Sns\Input\TagResourceRequest;
use Aws\Services\Sns\Output\TagResourceResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Add tags to the specified Amazon SNS topic. For an overview, see Amazon SNS Tags in the Amazon SNS Developer Guide.
 * When you use topic tags, keep the following guidelines in mind: Adding more than 50 tags to a topic isn't
 * recommended. Tags don't have any semantic meaning. Amazon SNS interprets tags as character strings. Tags are
 * case-sensitive. A new tag with a key identical to that of an existing tag overwrites the existing tag. Tagging
 * actions are limited to 10 TPS per Amazon Web Services account, per Amazon Web Services Region. If your application
 * requires a higher throughput, file a technical support request.
 */
final class TagResourceOperation implements OperationInterface
{
    public const NAME = 'TagResource';
    public const ID = 'com.amazonaws.sns#TagResource';
    public const SERVICE_ID = 'com.amazonaws.sns#AmazonSimpleNotificationService';
    public const INPUT_CLASS = TagResourceRequest::class;
    public const OUTPUT_CLASS = TagResourceResponse::class;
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
        'com.amazonaws.sns#InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameter' => 'com.amazonaws.sns#InvalidParameterException',
        'com.amazonaws.sns#ResourceNotFoundException' => 'com.amazonaws.sns#ResourceNotFoundException',
        'ResourceNotFoundException' => 'com.amazonaws.sns#ResourceNotFoundException',
        'ResourceNotFound' => 'com.amazonaws.sns#ResourceNotFoundException',
        'com.amazonaws.sns#StaleTagException' => 'com.amazonaws.sns#StaleTagException',
        'StaleTagException' => 'com.amazonaws.sns#StaleTagException',
        'StaleTag' => 'com.amazonaws.sns#StaleTagException',
        'com.amazonaws.sns#TagLimitExceededException' => 'com.amazonaws.sns#TagLimitExceededException',
        'TagLimitExceededException' => 'com.amazonaws.sns#TagLimitExceededException',
        'TagLimitExceeded' => 'com.amazonaws.sns#TagLimitExceededException',
        'com.amazonaws.sns#TagPolicyException' => 'com.amazonaws.sns#TagPolicyException',
        'TagPolicyException' => 'com.amazonaws.sns#TagPolicyException',
        'TagPolicy' => 'com.amazonaws.sns#TagPolicyException'
    ];
    public const TARGET = 'TagResource';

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
            id: 'com.amazonaws.sns#TagResource',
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
        return TagResourceRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return TagResourceResponse::schema();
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
            InvalidParameterException::schema(),
            ResourceNotFoundException::schema(),
            StaleTagException::schema(),
            TagLimitExceededException::schema(),
            TagPolicyException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return TagResourceRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return TagResourceResponse::fromMembers($members);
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
            'com.amazonaws.sns#InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameter' => InvalidParameterException::schema(),
            'com.amazonaws.sns#ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFound' => ResourceNotFoundException::schema(),
            'com.amazonaws.sns#StaleTagException' => StaleTagException::schema(),
            'StaleTagException' => StaleTagException::schema(),
            'StaleTag' => StaleTagException::schema(),
            'com.amazonaws.sns#TagLimitExceededException' => TagLimitExceededException::schema(),
            'TagLimitExceededException' => TagLimitExceededException::schema(),
            'TagLimitExceeded' => TagLimitExceededException::schema(),
            'com.amazonaws.sns#TagPolicyException' => TagPolicyException::schema(),
            'TagPolicyException' => TagPolicyException::schema(),
            'TagPolicy' => TagPolicyException::schema(),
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
