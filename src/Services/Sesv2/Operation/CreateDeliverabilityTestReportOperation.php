<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\AccountSuspendedException;
use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\ConcurrentModificationException;
use Aws\Services\Sesv2\Exception\LimitExceededException;
use Aws\Services\Sesv2\Exception\MailFromDomainNotVerifiedException;
use Aws\Services\Sesv2\Exception\MessageRejectedException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\SendingPausedException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\CreateDeliverabilityTestReportRequest;
use Aws\Services\Sesv2\Output\CreateDeliverabilityTestReportResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Create a new predictive inbox placement test. Predictive inbox placement tests can help you predict how your messages
 * will be handled by various email providers around the world. When you perform a predictive inbox placement test, you
 * provide a sample message that contains the content that you plan to send to your customers. Amazon SES then sends
 * that message to special email addresses spread across several major email providers. After about 24 hours, the test
 * is complete, and you can use the GetDeliverabilityTestReport operation to view the results of the test.
 */
final class CreateDeliverabilityTestReportOperation implements OperationInterface
{
    public const NAME = 'CreateDeliverabilityTestReport';
    public const ID = 'com.amazonaws.sesv2#CreateDeliverabilityTestReport';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = CreateDeliverabilityTestReportRequest::class;
    public const OUTPUT_CLASS = CreateDeliverabilityTestReportResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#AccountSuspendedException' => 'com.amazonaws.sesv2#AccountSuspendedException',
        'AccountSuspendedException' => 'com.amazonaws.sesv2#AccountSuspendedException',
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'com.amazonaws.sesv2#ConcurrentModificationException' => 'com.amazonaws.sesv2#ConcurrentModificationException',
        'ConcurrentModificationException' => 'com.amazonaws.sesv2#ConcurrentModificationException',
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
            id: 'com.amazonaws.sesv2#CreateDeliverabilityTestReport',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/v2/email/deliverability-dashboard/test',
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
        return CreateDeliverabilityTestReportRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateDeliverabilityTestReportResponse::schema();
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
            ConcurrentModificationException::schema(),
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
        return CreateDeliverabilityTestReportRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateDeliverabilityTestReportResponse::fromMembers($members);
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
            'com.amazonaws.sesv2#ConcurrentModificationException' => ConcurrentModificationException::schema(),
            'ConcurrentModificationException' => ConcurrentModificationException::schema(),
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
