<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso\Operation;

use Aws\Services\Sso\Exception\InvalidRequestException;
use Aws\Services\Sso\Exception\SsoException;
use Aws\Services\Sso\Exception\TooManyRequestsException;
use Aws\Services\Sso\Exception\UnauthorizedException;
use Aws\Services\Sso\Input\LogoutRequest;
use Aws\Services\Sso\Shape\Unit;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Removes the locally stored SSO tokens from the client-side cache and sends an API call to the IAM Identity Center
 * service to invalidate the corresponding server-side IAM Identity Center sign in session. If a user uses IAM Identity
 * Center to access the AWS CLI, the user’s IAM Identity Center sign in session is used to obtain an IAM session, as
 * specified in the corresponding IAM Identity Center permission set. More specifically, IAM Identity Center assumes an
 * IAM role in the target account on behalf of the user, and the corresponding temporary AWS credentials are returned to
 * the client. After user logout, any existing IAM role sessions that were created by using IAM Identity Center
 * permission sets continue based on the duration configured in the permission set. For more information, see User
 * authentications in the IAM Identity Center User Guide.
 */
final class LogoutOperation implements OperationInterface
{
    public const NAME = 'Logout';
    public const ID = 'com.amazonaws.sso#Logout';
    public const SERVICE_ID = 'com.amazonaws.sso#SWBPortalService';
    public const INPUT_CLASS = LogoutRequest::class;
    public const OUTPUT_CLASS = Unit::class;
    public const AUTH_SCHEMES = [
        'smithy.api#noAuth'
    ];
    public const ERRORS = [
        'com.amazonaws.sso#InvalidRequestException' => 'com.amazonaws.sso#InvalidRequestException',
        'InvalidRequestException' => 'com.amazonaws.sso#InvalidRequestException',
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
            id: 'com.amazonaws.sso#Logout',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/logout',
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
        return LogoutRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return Unit::schema();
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
            TooManyRequestsException::schema(),
            UnauthorizedException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return LogoutRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return Unit::fromMembers($members);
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
