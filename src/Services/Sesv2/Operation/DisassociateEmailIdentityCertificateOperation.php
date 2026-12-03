<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\DisassociateEmailIdentityCertificateRequest;
use Aws\Services\Sesv2\Output\DisassociateEmailIdentityCertificateResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Removes the association between an S/MIME certificate and an email identity. After the association is removed, Amazon
 * SES API v2 stops adding an S/MIME signature to messages sent from that address. If the email identity is a domain,
 * specify the FromAddress whose certificate association you want to remove. This operation is idempotent. If the
 * specified email identity exists but there's no matching certificate association, the operation succeeds without
 * making any changes. Amazon SES API v2 returns a NotFoundException only when the specified email identity doesn't
 * exist.
 */
final class DisassociateEmailIdentityCertificateOperation implements OperationInterface
{
    public const NAME = 'DisassociateEmailIdentityCertificate';
    public const ID = 'com.amazonaws.sesv2#DisassociateEmailIdentityCertificate';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = DisassociateEmailIdentityCertificateRequest::class;
    public const OUTPUT_CLASS = DisassociateEmailIdentityCertificateResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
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
            id: 'com.amazonaws.sesv2#DisassociateEmailIdentityCertificate',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/v2/email/identity/certificates/delete',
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
        return DisassociateEmailIdentityCertificateRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DisassociateEmailIdentityCertificateResponse::schema();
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
            NotFoundException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return DisassociateEmailIdentityCertificateRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DisassociateEmailIdentityCertificateResponse::fromMembers($members);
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
