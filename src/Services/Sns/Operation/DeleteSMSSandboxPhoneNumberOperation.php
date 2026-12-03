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
use Aws\Services\Sns\Exception\ResourceNotFoundException;
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Exception\ThrottledException;
use Aws\Services\Sns\Exception\UserErrorException;
use Aws\Services\Sns\Input\DeleteSMSSandboxPhoneNumberInput;
use Aws\Services\Sns\Output\DeleteSMSSandboxPhoneNumberResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Deletes an Amazon Web Services account's verified or pending phone number from the SMS sandbox. When you start using
 * Amazon SNS to send SMS messages, your Amazon Web Services account is in the SMS sandbox. The SMS sandbox provides a
 * safe environment for you to try Amazon SNS features without risking your reputation as an SMS sender. While your
 * Amazon Web Services account is in the SMS sandbox, you can use all of the features of Amazon SNS. However, you can
 * send SMS messages only to verified destination phone numbers. For more information, including how to move out of the
 * sandbox to send messages without restrictions, see SMS sandbox in the Amazon SNS Developer Guide.
 */
final class DeleteSMSSandboxPhoneNumberOperation implements OperationInterface
{
    public const NAME = 'DeleteSMSSandboxPhoneNumber';
    public const ID = 'com.amazonaws.sns#DeleteSMSSandboxPhoneNumber';
    public const SERVICE_ID = 'com.amazonaws.sns#AmazonSimpleNotificationService';
    public const INPUT_CLASS = DeleteSMSSandboxPhoneNumberInput::class;
    public const OUTPUT_CLASS = DeleteSMSSandboxPhoneNumberResult::class;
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
        'com.amazonaws.sns#ResourceNotFoundException' => 'com.amazonaws.sns#ResourceNotFoundException',
        'ResourceNotFoundException' => 'com.amazonaws.sns#ResourceNotFoundException',
        'ResourceNotFound' => 'com.amazonaws.sns#ResourceNotFoundException',
        'com.amazonaws.sns#ThrottledException' => 'com.amazonaws.sns#ThrottledException',
        'ThrottledException' => 'com.amazonaws.sns#ThrottledException',
        'Throttled' => 'com.amazonaws.sns#ThrottledException',
        'com.amazonaws.sns#UserErrorException' => 'com.amazonaws.sns#UserErrorException',
        'UserErrorException' => 'com.amazonaws.sns#UserErrorException',
        'UserError' => 'com.amazonaws.sns#UserErrorException'
    ];
    public const TARGET = 'DeleteSMSSandboxPhoneNumber';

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
            id: 'com.amazonaws.sns#DeleteSMSSandboxPhoneNumber',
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
        return DeleteSMSSandboxPhoneNumberInput::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DeleteSMSSandboxPhoneNumberResult::schema();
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
            ResourceNotFoundException::schema(),
            ThrottledException::schema(),
            UserErrorException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return DeleteSMSSandboxPhoneNumberInput::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DeleteSMSSandboxPhoneNumberResult::fromMembers($members);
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
            'com.amazonaws.sns#ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFound' => ResourceNotFoundException::schema(),
            'com.amazonaws.sns#ThrottledException' => ThrottledException::schema(),
            'ThrottledException' => ThrottledException::schema(),
            'Throttled' => ThrottledException::schema(),
            'com.amazonaws.sns#UserErrorException' => UserErrorException::schema(),
            'UserErrorException' => UserErrorException::schema(),
            'UserError' => UserErrorException::schema(),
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
