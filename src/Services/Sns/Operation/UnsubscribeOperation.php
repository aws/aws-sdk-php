<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Operation;

use Aws\Services\Sns\Exception\AuthorizationErrorException;
use Aws\Services\Sns\Exception\InternalErrorException;
use Aws\Services\Sns\Exception\InvalidParameterException;
use Aws\Services\Sns\Exception\InvalidSecurityException;
use Aws\Services\Sns\Exception\NotFoundException;
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Input\UnsubscribeInput;
use Aws\Services\Sns\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Deletes a subscription. If the subscription requires authentication for deletion, only the owner of the subscription
 * or the topic's owner can unsubscribe, and an Amazon Web Services signature is required. If the Unsubscribe call does
 * not require authentication and the requester is not the subscription owner, a final cancellation message is delivered
 * to the endpoint, so that the endpoint owner can easily resubscribe to the topic if the Unsubscribe request was
 * unintended. This action is throttled at 100 transactions per second (TPS).
 */
final class UnsubscribeOperation implements OperationInterface
{
    public const NAME = 'Unsubscribe';
    public const ID = 'com.amazonaws.sns#Unsubscribe';
    public const SERVICE_ID = 'com.amazonaws.sns#AmazonSimpleNotificationService';
    public const INPUT_CLASS = UnsubscribeInput::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sns#AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationError' => 'com.amazonaws.sns#AuthorizationErrorException',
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
        'NotFound' => 'com.amazonaws.sns#NotFoundException'
    ];
    public const TARGET = 'Unsubscribe';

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
            id: 'com.amazonaws.sns#Unsubscribe',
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
        return UnsubscribeInput::schema();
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
            AuthorizationErrorException::schema(),
            InternalErrorException::schema(),
            InvalidParameterException::schema(),
            InvalidSecurityException::schema(),
            NotFoundException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return UnsubscribeInput::fromMembers($members);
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
            'com.amazonaws.sns#AuthorizationErrorException' => AuthorizationErrorException::schema(),
            'AuthorizationErrorException' => AuthorizationErrorException::schema(),
            'AuthorizationError' => AuthorizationErrorException::schema(),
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
