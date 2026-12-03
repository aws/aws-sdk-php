<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\LimitExceededException;
use Aws\Services\Sesv2\Exception\MailFromDomainNotVerifiedException;
use Aws\Services\Sesv2\Exception\MessageRejectedException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\SendingPausedException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\SendCustomVerificationEmailRequest;
use Aws\Services\Sesv2\Output\SendCustomVerificationEmailResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Adds an email address to the list of identities for your Amazon SES account in the current Amazon Web Services Region
 * and attempts to verify it. As a result of executing this operation, a customized verification email is sent to the
 * specified address. To use this operation, you must first create a custom verification email template. For more
 * information about creating and using custom verification email templates, see Using custom verification email
 * templates in the Amazon SES Developer Guide. You can execute this operation no more than once per second.
 */
final class SendCustomVerificationEmailOperation implements OperationInterface
{
    public const NAME = 'SendCustomVerificationEmail';
    public const ID = 'com.amazonaws.sesv2#SendCustomVerificationEmail';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = SendCustomVerificationEmailRequest::class;
    public const OUTPUT_CLASS = SendCustomVerificationEmailResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'com.amazonaws.sesv2#LimitExceededException' => 'com.amazonaws.sesv2#LimitExceededException',
        'LimitExceededException' => 'com.amazonaws.sesv2#LimitExceededException',
        'com.amazonaws.sesv2#MailFromDomainNotVerifiedException' => 'com.amazonaws.sesv2#MailFromDomainNotVerifiedException',
        'MailFromDomainNotVerifiedException' => 'com.amazonaws.sesv2#MailFromDomainNotVerifiedException',
        'com.amazonaws.sesv2#MessageRejected' => 'com.amazonaws.sesv2#MessageRejected',
        'MessageRejected' => 'com.amazonaws.sesv2#MessageRejected',
        'com.amazonaws.sesv2#NotFoundException' => 'com.amazonaws.sesv2#NotFoundException',
        'NotFoundException' => 'com.amazonaws.sesv2#NotFoundException',
        'com.amazonaws.sesv2#SendingPausedException' => 'com.amazonaws.sesv2#SendingPausedException',
        'SendingPausedException' => 'com.amazonaws.sesv2#SendingPausedException',
        'com.amazonaws.sesv2#TooManyRequestsException' => 'com.amazonaws.sesv2#TooManyRequestsException',
        'TooManyRequestsException' => 'com.amazonaws.sesv2#TooManyRequestsException'
    ];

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
        return Sesv2Exception::class;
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
            id: 'com.amazonaws.sesv2#SendCustomVerificationEmail',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/v2/email/outbound-custom-verification-emails',
                    'code' => 200
                ],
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
        return SendCustomVerificationEmailRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return SendCustomVerificationEmailResponse::schema();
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
            BadRequestException::schema(),
            LimitExceededException::schema(),
            MailFromDomainNotVerifiedException::schema(),
            MessageRejectedException::schema(),
            NotFoundException::schema(),
            SendingPausedException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return SendCustomVerificationEmailRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return SendCustomVerificationEmailResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sesv2#BadRequestException' => BadRequestException::schema(),
            'BadRequestException' => BadRequestException::schema(),
            'com.amazonaws.sesv2#LimitExceededException' => LimitExceededException::schema(),
            'LimitExceededException' => LimitExceededException::schema(),
            'com.amazonaws.sesv2#MailFromDomainNotVerifiedException' => MailFromDomainNotVerifiedException::schema(),
            'MailFromDomainNotVerifiedException' => MailFromDomainNotVerifiedException::schema(),
            'com.amazonaws.sesv2#MessageRejected' => MessageRejectedException::schema(),
            'MessageRejected' => MessageRejectedException::schema(),
            'com.amazonaws.sesv2#NotFoundException' => NotFoundException::schema(),
            'NotFoundException' => NotFoundException::schema(),
            'com.amazonaws.sesv2#SendingPausedException' => SendingPausedException::schema(),
            'SendingPausedException' => SendingPausedException::schema(),
            'com.amazonaws.sesv2#TooManyRequestsException' => TooManyRequestsException::schema(),
            'TooManyRequestsException' => TooManyRequestsException::schema(),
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
