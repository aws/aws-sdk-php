<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso\Operation;

use Aws\Services\Sso\Exception\InvalidRequestException;
use Aws\Services\Sso\Exception\ResourceNotFoundException;
use Aws\Services\Sso\Exception\SsoException;
use Aws\Services\Sso\Exception\TooManyRequestsException;
use Aws\Services\Sso\Exception\UnauthorizedException;
use Aws\Services\Sso\Input\ListAccountRolesRequest;
use Aws\Services\Sso\Output\ListAccountRolesResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Lists all roles that are assigned to the user for a given AWS account.
 */
final class ListAccountRolesOperation implements OperationInterface
{
    public const NAME = 'ListAccountRoles';
    public const ID = 'com.amazonaws.sso#ListAccountRoles';
    public const SERVICE_ID = 'com.amazonaws.sso#SWBPortalService';
    public const INPUT_CLASS = ListAccountRolesRequest::class;
    public const OUTPUT_CLASS = ListAccountRolesResponse::class;
    public const AUTH_SCHEMES = [
        'smithy.api#noAuth'
    ];
    public const ERRORS = [
        'com.amazonaws.sso#InvalidRequestException' => 'com.amazonaws.sso#InvalidRequestException',
        'InvalidRequestException' => 'com.amazonaws.sso#InvalidRequestException',
        'com.amazonaws.sso#ResourceNotFoundException' => 'com.amazonaws.sso#ResourceNotFoundException',
        'ResourceNotFoundException' => 'com.amazonaws.sso#ResourceNotFoundException',
        'com.amazonaws.sso#TooManyRequestsException' => 'com.amazonaws.sso#TooManyRequestsException',
        'TooManyRequestsException' => 'com.amazonaws.sso#TooManyRequestsException',
        'com.amazonaws.sso#UnauthorizedException' => 'com.amazonaws.sso#UnauthorizedException',
        'UnauthorizedException' => 'com.amazonaws.sso#UnauthorizedException'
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
        return SsoException::class;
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
            id: 'com.amazonaws.sso#ListAccountRoles',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'GET',
                    'uri' => '/assignment/roles',
                    'code' => 200
                ],
                Schema::T_PAGINATED => [
                    'inputToken' => 'nextToken',
                    'outputToken' => 'nextToken',
                    'items' => 'roleList',
                    'pageSize' => 'maxResults'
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
        return ListAccountRolesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ListAccountRolesResponse::schema();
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
            InvalidRequestException::schema(),
            ResourceNotFoundException::schema(),
            TooManyRequestsException::schema(),
            UnauthorizedException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return ListAccountRolesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ListAccountRolesResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sso#InvalidRequestException' => InvalidRequestException::schema(),
            'InvalidRequestException' => InvalidRequestException::schema(),
            'com.amazonaws.sso#ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'ResourceNotFoundException' => ResourceNotFoundException::schema(),
            'com.amazonaws.sso#TooManyRequestsException' => TooManyRequestsException::schema(),
            'TooManyRequestsException' => TooManyRequestsException::schema(),
            'com.amazonaws.sso#UnauthorizedException' => UnauthorizedException::schema(),
            'UnauthorizedException' => UnauthorizedException::schema(),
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
