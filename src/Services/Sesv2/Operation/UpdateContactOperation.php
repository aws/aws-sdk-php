<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sesv2\Operation;

use Aws\Services\Sesv2\Exception\BadRequestException;
use Aws\Services\Sesv2\Exception\ConcurrentModificationException;
use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Exception\Sesv2Exception;
use Aws\Services\Sesv2\Exception\TooManyRequestsException;
use Aws\Services\Sesv2\Input\UpdateContactRequest;
use Aws\Services\Sesv2\Output\UpdateContactResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Updates a contact's preferences for a list. You must specify all existing topic preferences in the TopicPreferences
 * object, not just the ones that need updating; otherwise, all your existing preferences will be removed.
 */
final class UpdateContactOperation implements OperationInterface
{
    public const NAME = 'UpdateContact';
    public const ID = 'com.amazonaws.sesv2#UpdateContact';
    public const SERVICE_ID = 'com.amazonaws.sesv2#SimpleEmailService_v2';
    public const INPUT_CLASS = UpdateContactRequest::class;
    public const OUTPUT_CLASS = UpdateContactResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.sesv2#BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'BadRequestException' => 'com.amazonaws.sesv2#BadRequestException',
        'com.amazonaws.sesv2#ConcurrentModificationException' => 'com.amazonaws.sesv2#ConcurrentModificationException',
        'ConcurrentModificationException' => 'com.amazonaws.sesv2#ConcurrentModificationException',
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
            id: 'com.amazonaws.sesv2#UpdateContact',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'PUT',
                    'uri' => '/v2/email/contact-lists/{ContactListName}/contacts/{EmailAddress}',
                    'code' => 200,
                    'pathSegments' => [['/v2/email/contact-lists/', null, false], [null, 0, false], ['/contacts/', null, false], [null, 1, false]]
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
        return UpdateContactRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return UpdateContactResponse::schema();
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
            ConcurrentModificationException::schema(),
            NotFoundException::schema(),
            TooManyRequestsException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return UpdateContactRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return UpdateContactResponse::fromMembers($members);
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
            'com.amazonaws.sesv2#ConcurrentModificationException' => ConcurrentModificationException::schema(),
            'ConcurrentModificationException' => ConcurrentModificationException::schema(),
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
