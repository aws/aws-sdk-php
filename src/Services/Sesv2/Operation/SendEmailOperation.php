<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\AccountSuspendedException;
use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\LimitExceededException;
use Aws\Services\Sesv2\Exception\MailFromDomainNotVerifiedException;
use Aws\Services\Sesv2\Exception\MessageRejectedException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\SendingPausedException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\SendEmailRequest;
use Aws\Services\Sesv2\Output\SendEmailResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Sends an email message. You can use the Amazon SES API v2 to send the following types of messages: Simple – A
 * standard email message. When you create this type of message, you specify the sender, the recipient, and the message
 * body, and Amazon SES assembles the message for you. Raw – A raw, MIME-formatted email message. When you send this
 * type of email, you have to specify all of the message headers, as well as the message body. You can use this message
 * type to send messages that contain attachments. The message that you specify has to be a valid MIME message.
 * Templated – A message that contains personalization tags. When you send this type of email, Amazon SES API v2
 * automatically replaces the tags with values that you specify.
 */
final class SendEmailOperation implements OperationInterface
{
    public const NAME = 'SendEmail';
    public const ID = 'com.amazonaws.sesv2#SendEmail';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = SendEmailRequest::class;
    public const OUTPUT_CLASS = SendEmailResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#AccountSuspendedException' => 'com.amazonaws.sesv2#AccountSuspendedException',
        'AccountSuspendedException' => 'com.amazonaws.sesv2#AccountSuspendedException',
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
            id: 'com.amazonaws.sesv2#SendEmail',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/v2/email/outbound-emails',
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
        return SendEmailRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return SendEmailResponse::schema();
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
            AccountSuspendedException::schema(),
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
        return SendEmailRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return SendEmailResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sesv2#AccountSuspendedException' => AccountSuspendedException::schema(),
            'AccountSuspendedException' => AccountSuspendedException::schema(),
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
