<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Operation;

use Aws\Services\Sns\Exception\AuthorizationErrorException;
use Aws\Services\Sns\Exception\FilterPolicyLimitExceededException;
use Aws\Services\Sns\Exception\InternalErrorException;
use Aws\Services\Sns\Exception\InvalidParameterException;
use Aws\Services\Sns\Exception\InvalidSecurityException;
use Aws\Services\Sns\Exception\NotFoundException;
use Aws\Services\Sns\Exception\ReplayLimitExceededException;
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Exception\SubscriptionLimitExceededException;
use Aws\Services\Sns\Input\SubscribeInput;
use Aws\Services\Sns\Output\SubscribeResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Subscribes an endpoint to an Amazon SNS topic. If the endpoint type is HTTP/S or email, or if the endpoint and the
 * topic are not in the same Amazon Web Services account, the endpoint owner must run the ConfirmSubscription action to
 * confirm the subscription. You call the ConfirmSubscription action with the token from the subscription response.
 * Confirmation tokens are valid for two days. This action is throttled at 100 transactions per second (TPS).
 */
final class SubscribeOperation implements OperationInterface
{
    public const NAME = 'Subscribe';
    public const ID = 'com.amazonaws.sns#Subscribe';
    public const SERVICE_ID = 'com.amazonaws.sns#AmazonSimpleNotificationService';
    public const INPUT_CLASS = SubscribeInput::class;
    public const OUTPUT_CLASS = SubscribeResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sns#AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationError' => 'com.amazonaws.sns#AuthorizationErrorException',
        'com.amazonaws.sns#FilterPolicyLimitExceededException' => 'com.amazonaws.sns#FilterPolicyLimitExceededException',
        'FilterPolicyLimitExceededException' => 'com.amazonaws.sns#FilterPolicyLimitExceededException',
        'FilterPolicyLimitExceeded' => 'com.amazonaws.sns#FilterPolicyLimitExceededException',
        'com.amazonaws.sns#InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'InternalError' => 'com.amazonaws.sns#InternalErrorException',
        'com.amazonaws.sns#InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameter' => 'com.amazonaws.sns#InvalidParameterException',
        'com.amazonaws.sns#InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'InvalidSecurity' => 'com.amazonaws.sns#InvalidSecurityException',
        'com.amazonaws.sns#NotFoundException' => 'com.amazonaws.sns#NotFoundException',
        'NotFoundException' => 'com.amazonaws.sns#NotFoundException',
        'NotFound' => 'com.amazonaws.sns#NotFoundException',
        'com.amazonaws.sns#ReplayLimitExceededException' => 'com.amazonaws.sns#ReplayLimitExceededException',
        'ReplayLimitExceededException' => 'com.amazonaws.sns#ReplayLimitExceededException',
        'ReplayLimitExceeded' => 'com.amazonaws.sns#ReplayLimitExceededException',
        'com.amazonaws.sns#SubscriptionLimitExceededException' => 'com.amazonaws.sns#SubscriptionLimitExceededException',
        'SubscriptionLimitExceededException' => 'com.amazonaws.sns#SubscriptionLimitExceededException',
        'SubscriptionLimitExceeded' => 'com.amazonaws.sns#SubscriptionLimitExceededException'
    ];
    public const TARGET = 'Subscribe';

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
            id: 'com.amazonaws.sns#Subscribe',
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
        return SubscribeInput::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return SubscribeResponse::schema();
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
            FilterPolicyLimitExceededException::schema(),
            InternalErrorException::schema(),
            InvalidParameterException::schema(),
            InvalidSecurityException::schema(),
            NotFoundException::schema(),
            ReplayLimitExceededException::schema(),
            SubscriptionLimitExceededException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return SubscribeInput::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return SubscribeResponse::fromMembers($members);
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
            'com.amazonaws.sns#FilterPolicyLimitExceededException' => FilterPolicyLimitExceededException::schema(),
            'FilterPolicyLimitExceededException' => FilterPolicyLimitExceededException::schema(),
            'FilterPolicyLimitExceeded' => FilterPolicyLimitExceededException::schema(),
            'com.amazonaws.sns#InternalErrorException' => InternalErrorException::schema(),
            'InternalErrorException' => InternalErrorException::schema(),
            'InternalError' => InternalErrorException::schema(),
            'com.amazonaws.sns#InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameter' => InvalidParameterException::schema(),
            'com.amazonaws.sns#InvalidSecurityException' => InvalidSecurityException::schema(),
            'InvalidSecurityException' => InvalidSecurityException::schema(),
            'InvalidSecurity' => InvalidSecurityException::schema(),
            'com.amazonaws.sns#NotFoundException' => NotFoundException::schema(),
            'NotFoundException' => NotFoundException::schema(),
            'NotFound' => NotFoundException::schema(),
            'com.amazonaws.sns#ReplayLimitExceededException' => ReplayLimitExceededException::schema(),
            'ReplayLimitExceededException' => ReplayLimitExceededException::schema(),
            'ReplayLimitExceeded' => ReplayLimitExceededException::schema(),
            'com.amazonaws.sns#SubscriptionLimitExceededException' => SubscriptionLimitExceededException::schema(),
            'SubscriptionLimitExceededException' => SubscriptionLimitExceededException::schema(),
            'SubscriptionLimitExceeded' => SubscriptionLimitExceededException::schema(),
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
