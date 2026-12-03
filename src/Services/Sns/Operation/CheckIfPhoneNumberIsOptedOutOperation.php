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
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Exception\ThrottledException;
use Aws\Services\Sns\Input\CheckIfPhoneNumberIsOptedOutInput;
use Aws\Services\Sns\Output\CheckIfPhoneNumberIsOptedOutResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Accepts a phone number and indicates whether the phone holder has opted out of receiving SMS messages from your
 * Amazon Web Services account. You cannot send SMS messages to a number that is opted out. To resume sending messages,
 * you can opt in the number by using the OptInPhoneNumber action.
 */
final class CheckIfPhoneNumberIsOptedOutOperation implements OperationInterface
{
    public const NAME = 'CheckIfPhoneNumberIsOptedOut';
    public const ID = 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOut';
    public const SERVICE_ID = 'com.amazonaws.sns#AmazonSimpleNotificationService';
    public const INPUT_CLASS = CheckIfPhoneNumberIsOptedOutInput::class;
    public const OUTPUT_CLASS = CheckIfPhoneNumberIsOptedOutResponse::class;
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
        'com.amazonaws.sns#ThrottledException' => 'com.amazonaws.sns#ThrottledException',
        'ThrottledException' => 'com.amazonaws.sns#ThrottledException',
        'Throttled' => 'com.amazonaws.sns#ThrottledException'
    ];
    public const TARGET = 'CheckIfPhoneNumberIsOptedOut';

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
            id: 'com.amazonaws.sns#CheckIfPhoneNumberIsOptedOut',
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
        return CheckIfPhoneNumberIsOptedOutInput::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CheckIfPhoneNumberIsOptedOutResponse::schema();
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
            ThrottledException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CheckIfPhoneNumberIsOptedOutInput::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CheckIfPhoneNumberIsOptedOutResponse::fromMembers($members);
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
            'com.amazonaws.sns#ThrottledException' => ThrottledException::schema(),
            'ThrottledException' => ThrottledException::schema(),
            'Throttled' => ThrottledException::schema(),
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
