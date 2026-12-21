<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\DnsSetupNotSupportedException;
use Aws\Services\Sesv2\Exception\InternalServiceErrorException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\CreateDnsSetupUrlRequest;
use Aws\Services\Sesv2\Output\CreateDnsSetupUrlResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns a DNS setup URL that you open at the DNS provider of a domain identity to review and approve the DNS records
 * that Amazon SES recommends. Amazon SES doesn't write any DNS records itself. Your DNS provider publishes them only
 * after you approve them there. To choose which record sets to request, supply the matching block in the request. You
 * can request the following record sets: Dkim – Easy DKIM. MailFrom – A custom MAIL FROM domain. Dmarc –
 * Domain-based Message Authentication, Reporting, and Conformance (DMARC). Tracking – Open and click tracking. Bimi
 * – Brand Indicators for Message Identification (BIMI). You must supply at least one of these blocks. If you don't,
 * the request returns a BadRequestException. For each record set that you request, the SetupRecords field in the
 * response reports whether that set was INCLUDED in the URL or SKIPPED. When a set is skipped, the field also reports
 * the reason. Amazon SES skips a record set for one of the following reasons: The records already exist, and Amazon SES
 * keeps them. The records would conflict with records that Amazon SES manages, or Amazon SES can't resolve the DNS
 * name. The identity has nothing to publish for the set. The identity doesn't use Easy DKIM for signing. The response
 * includes SetupUrl only when at least one requested record set is INCLUDED. When no record set is included, the
 * response omits SetupUrl and reports the outcome for each requested set. For manual setup, get the DKIM tokens and
 * MAIL FROM domain from GetEmailIdentity. The EmailIdentity that you specify must be a domain identity in your account.
 * If you specify an email address identity, the request returns a BadRequestException. If the domain identity doesn't
 * exist in your account, the request returns a NotFoundException. If the domain's DNS provider doesn't support
 * automatic setup, the request returns a DnsSetupNotSupportedException.
 */
final class CreateDnsSetupUrlOperation implements OperationInterface
{
    public const NAME = 'CreateDnsSetupUrl';
    public const ID = 'com.amazonaws.sesv2#CreateDnsSetupUrl';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = CreateDnsSetupUrlRequest::class;
    public const OUTPUT_CLASS = CreateDnsSetupUrlResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'com.amazonaws.sesv2#DnsSetupNotSupportedException' => 'com.amazonaws.sesv2#DnsSetupNotSupportedException',
        'DnsSetupNotSupportedException' => 'com.amazonaws.sesv2#DnsSetupNotSupportedException',
        'com.amazonaws.sesv2#InternalServiceErrorException' => 'com.amazonaws.sesv2#InternalServiceErrorException',
        'InternalServiceErrorException' => 'com.amazonaws.sesv2#InternalServiceErrorException',
        'com.amazonaws.sesv2#NotFoundException' => 'com.amazonaws.sesv2#NotFoundException',
        'NotFoundException' => 'com.amazonaws.sesv2#NotFoundException',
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
            id: 'com.amazonaws.sesv2#CreateDnsSetupUrl',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/v2/email/identities/{EmailIdentity}/dns-setup-url',
                    'code' => 200,
                    'pathSegments' => [['/v2/email/identities/', null, false], [null, 0, false], ['/dns-setup-url', null, false]]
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
        return CreateDnsSetupUrlRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateDnsSetupUrlResponse::schema();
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
            DnsSetupNotSupportedException::schema(),
            InternalServiceErrorException::schema(),
            NotFoundException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CreateDnsSetupUrlRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateDnsSetupUrlResponse::fromMembers($members);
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
            'com.amazonaws.sesv2#DnsSetupNotSupportedException' => DnsSetupNotSupportedException::schema(),
            'DnsSetupNotSupportedException' => DnsSetupNotSupportedException::schema(),
            'com.amazonaws.sesv2#InternalServiceErrorException' => InternalServiceErrorException::schema(),
            'InternalServiceErrorException' => InternalServiceErrorException::schema(),
            'com.amazonaws.sesv2#NotFoundException' => NotFoundException::schema(),
            'NotFoundException' => NotFoundException::schema(),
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
