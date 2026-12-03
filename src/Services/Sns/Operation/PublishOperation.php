<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sns\Operation;

use Aws\Services\Sns\Exception\AuthorizationErrorException;
use Aws\Services\Sns\Exception\EndpointDisabledException;
use Aws\Services\Sns\Exception\InternalErrorException;
use Aws\Services\Sns\Exception\InvalidParameterException;
use Aws\Services\Sns\Exception\InvalidParameterValueException;
use Aws\Services\Sns\Exception\InvalidSecurityException;
use Aws\Services\Sns\Exception\KMSAccessDeniedException;
use Aws\Services\Sns\Exception\KMSDisabledException;
use Aws\Services\Sns\Exception\KMSInvalidStateException;
use Aws\Services\Sns\Exception\KMSNotFoundException;
use Aws\Services\Sns\Exception\KMSOptInRequiredException;
use Aws\Services\Sns\Exception\KMSThrottlingException;
use Aws\Services\Sns\Exception\NotFoundException;
use Aws\Services\Sns\Exception\PlatformApplicationDisabledException;
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Exception\ValidationException;
use Aws\Services\Sns\Input\PublishInput;
use Aws\Services\Sns\Output\PublishResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Sends a message to an Amazon SNS topic, a text message (SMS message) directly to a phone number, or a message to a
 * mobile platform endpoint (when you specify the TargetArn). If you send a message to a topic, Amazon SNS delivers the
 * message to each endpoint that is subscribed to the topic. The format of the message depends on the notification
 * protocol for each subscribed endpoint. When a messageId is returned, the message is saved and Amazon SNS immediately
 * delivers it to subscribers. To use the Publish action for publishing a message to a mobile endpoint, such as an app
 * on a Kindle device or mobile phone, you must specify the EndpointArn for the TargetArn parameter. The EndpointArn is
 * returned when making a call with the CreatePlatformEndpoint action. For more information about formatting messages,
 * see Send Custom Platform-Specific Payloads in Messages to Mobile Devices. You can publish messages only to topics and
 * endpoints in the same Amazon Web Services Region.
 */
final class PublishOperation implements OperationInterface
{
    public const NAME = 'Publish';
    public const ID = 'com.amazonaws.sns#Publish';
    public const SERVICE_ID = 'com.amazonaws.sns#AmazonSimpleNotificationService';
    public const INPUT_CLASS = PublishInput::class;
    public const OUTPUT_CLASS = PublishResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sns#AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationErrorException' => 'com.amazonaws.sns#AuthorizationErrorException',
        'AuthorizationError' => 'com.amazonaws.sns#AuthorizationErrorException',
        'com.amazonaws.sns#EndpointDisabledException' => 'com.amazonaws.sns#EndpointDisabledException',
        'EndpointDisabledException' => 'com.amazonaws.sns#EndpointDisabledException',
        'EndpointDisabled' => 'com.amazonaws.sns#EndpointDisabledException',
        'com.amazonaws.sns#InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'InternalErrorException' => 'com.amazonaws.sns#InternalErrorException',
        'InternalError' => 'com.amazonaws.sns#InternalErrorException',
        'com.amazonaws.sns#InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameterException' => 'com.amazonaws.sns#InvalidParameterException',
        'InvalidParameter' => 'com.amazonaws.sns#InvalidParameterException',
        'com.amazonaws.sns#InvalidParameterValueException' => 'com.amazonaws.sns#InvalidParameterValueException',
        'InvalidParameterValueException' => 'com.amazonaws.sns#InvalidParameterValueException',
        'ParameterValueInvalid' => 'com.amazonaws.sns#InvalidParameterValueException',
        'com.amazonaws.sns#InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'InvalidSecurityException' => 'com.amazonaws.sns#InvalidSecurityException',
        'InvalidSecurity' => 'com.amazonaws.sns#InvalidSecurityException',
        'com.amazonaws.sns#KMSAccessDeniedException' => 'com.amazonaws.sns#KMSAccessDeniedException',
        'KMSAccessDeniedException' => 'com.amazonaws.sns#KMSAccessDeniedException',
        'KMSAccessDenied' => 'com.amazonaws.sns#KMSAccessDeniedException',
        'com.amazonaws.sns#KMSDisabledException' => 'com.amazonaws.sns#KMSDisabledException',
        'KMSDisabledException' => 'com.amazonaws.sns#KMSDisabledException',
        'KMSDisabled' => 'com.amazonaws.sns#KMSDisabledException',
        'com.amazonaws.sns#KMSInvalidStateException' => 'com.amazonaws.sns#KMSInvalidStateException',
        'KMSInvalidStateException' => 'com.amazonaws.sns#KMSInvalidStateException',
        'KMSInvalidState' => 'com.amazonaws.sns#KMSInvalidStateException',
        'com.amazonaws.sns#KMSNotFoundException' => 'com.amazonaws.sns#KMSNotFoundException',
        'KMSNotFoundException' => 'com.amazonaws.sns#KMSNotFoundException',
        'KMSNotFound' => 'com.amazonaws.sns#KMSNotFoundException',
        'com.amazonaws.sns#KMSOptInRequired' => 'com.amazonaws.sns#KMSOptInRequired',
        'KMSOptInRequired' => 'com.amazonaws.sns#KMSOptInRequired',
        'com.amazonaws.sns#KMSThrottlingException' => 'com.amazonaws.sns#KMSThrottlingException',
        'KMSThrottlingException' => 'com.amazonaws.sns#KMSThrottlingException',
        'KMSThrottling' => 'com.amazonaws.sns#KMSThrottlingException',
        'com.amazonaws.sns#NotFoundException' => 'com.amazonaws.sns#NotFoundException',
        'NotFoundException' => 'com.amazonaws.sns#NotFoundException',
        'NotFound' => 'com.amazonaws.sns#NotFoundException',
        'com.amazonaws.sns#PlatformApplicationDisabledException' => 'com.amazonaws.sns#PlatformApplicationDisabledException',
        'PlatformApplicationDisabledException' => 'com.amazonaws.sns#PlatformApplicationDisabledException',
        'PlatformApplicationDisabled' => 'com.amazonaws.sns#PlatformApplicationDisabledException',
        'com.amazonaws.sns#ValidationException' => 'com.amazonaws.sns#ValidationException',
        'ValidationException' => 'com.amazonaws.sns#ValidationException'
    ];
    public const TARGET = 'Publish';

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
            id: 'com.amazonaws.sns#Publish',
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
        return PublishInput::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return PublishResponse::schema();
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
            EndpointDisabledException::schema(),
            InternalErrorException::schema(),
            InvalidParameterException::schema(),
            InvalidParameterValueException::schema(),
            InvalidSecurityException::schema(),
            KMSAccessDeniedException::schema(),
            KMSDisabledException::schema(),
            KMSInvalidStateException::schema(),
            KMSNotFoundException::schema(),
            KMSOptInRequiredException::schema(),
            KMSThrottlingException::schema(),
            NotFoundException::schema(),
            PlatformApplicationDisabledException::schema(),
            ValidationException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return PublishInput::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return PublishResponse::fromMembers($members);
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
            'com.amazonaws.sns#EndpointDisabledException' => EndpointDisabledException::schema(),
            'EndpointDisabledException' => EndpointDisabledException::schema(),
            'EndpointDisabled' => EndpointDisabledException::schema(),
            'com.amazonaws.sns#InternalErrorException' => InternalErrorException::schema(),
            'InternalErrorException' => InternalErrorException::schema(),
            'InternalError' => InternalErrorException::schema(),
            'com.amazonaws.sns#InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameterException' => InvalidParameterException::schema(),
            'InvalidParameter' => InvalidParameterException::schema(),
            'com.amazonaws.sns#InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'InvalidParameterValueException' => InvalidParameterValueException::schema(),
            'ParameterValueInvalid' => InvalidParameterValueException::schema(),
            'com.amazonaws.sns#InvalidSecurityException' => InvalidSecurityException::schema(),
            'InvalidSecurityException' => InvalidSecurityException::schema(),
            'InvalidSecurity' => InvalidSecurityException::schema(),
            'com.amazonaws.sns#KMSAccessDeniedException' => KMSAccessDeniedException::schema(),
            'KMSAccessDeniedException' => KMSAccessDeniedException::schema(),
            'KMSAccessDenied' => KMSAccessDeniedException::schema(),
            'com.amazonaws.sns#KMSDisabledException' => KMSDisabledException::schema(),
            'KMSDisabledException' => KMSDisabledException::schema(),
            'KMSDisabled' => KMSDisabledException::schema(),
            'com.amazonaws.sns#KMSInvalidStateException' => KMSInvalidStateException::schema(),
            'KMSInvalidStateException' => KMSInvalidStateException::schema(),
            'KMSInvalidState' => KMSInvalidStateException::schema(),
            'com.amazonaws.sns#KMSNotFoundException' => KMSNotFoundException::schema(),
            'KMSNotFoundException' => KMSNotFoundException::schema(),
            'KMSNotFound' => KMSNotFoundException::schema(),
            'com.amazonaws.sns#KMSOptInRequired' => KMSOptInRequiredException::schema(),
            'KMSOptInRequired' => KMSOptInRequiredException::schema(),
            'com.amazonaws.sns#KMSThrottlingException' => KMSThrottlingException::schema(),
            'KMSThrottlingException' => KMSThrottlingException::schema(),
            'KMSThrottling' => KMSThrottlingException::schema(),
            'com.amazonaws.sns#NotFoundException' => NotFoundException::schema(),
            'NotFoundException' => NotFoundException::schema(),
            'NotFound' => NotFoundException::schema(),
            'com.amazonaws.sns#PlatformApplicationDisabledException' => PlatformApplicationDisabledException::schema(),
            'PlatformApplicationDisabledException' => PlatformApplicationDisabledException::schema(),
            'PlatformApplicationDisabled' => PlatformApplicationDisabledException::schema(),
            'com.amazonaws.sns#ValidationException' => ValidationException::schema(),
            'ValidationException' => ValidationException::schema(),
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
