<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Operation;

use Aws\Services\SsoOidc\Exception\AccessDeniedException;
use Aws\Services\SsoOidc\Exception\AuthorizationPendingException;
use Aws\Services\SsoOidc\Exception\ExpiredTokenException;
use Aws\Services\SsoOidc\Exception\InternalServerException;
use Aws\Services\SsoOidc\Exception\InvalidClientException;
use Aws\Services\SsoOidc\Exception\InvalidGrantException;
use Aws\Services\SsoOidc\Exception\InvalidRequestException;
use Aws\Services\SsoOidc\Exception\InvalidScopeException;
use Aws\Services\SsoOidc\Exception\SlowDownException;
use Aws\Services\SsoOidc\Exception\SsoOidcException;
use Aws\Services\SsoOidc\Exception\UnauthorizedClientException;
use Aws\Services\SsoOidc\Exception\UnsupportedGrantTypeException;
use Aws\Services\SsoOidc\Input\CreateTokenRequest;
use Aws\Services\SsoOidc\Output\CreateTokenResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates and returns access and refresh tokens for clients that are authenticated using client secrets. The access
 * token can be used to fetch short-lived credentials for the assigned AWS accounts or to access application APIs using
 * bearer authentication.
 */
final class CreateTokenOperation implements OperationInterface
{
    public const NAME = 'CreateToken';
    public const ID = 'com.amazonaws.ssooidc#CreateToken';
    public const SERVICE_ID = 'com.amazonaws.ssooidc#AWSSSOOIDCService';
    public const INPUT_CLASS = CreateTokenRequest::class;
    public const OUTPUT_CLASS = CreateTokenResponse::class;
    public const AUTH_SCHEMES = [
        'smithy.api#noAuth'
    ];
    public const ERRORS = [
        'com.amazonaws.ssooidc#AccessDeniedException' => 'com.amazonaws.ssooidc#AccessDeniedException',
        'AccessDeniedException' => 'com.amazonaws.ssooidc#AccessDeniedException',
        'com.amazonaws.ssooidc#AuthorizationPendingException' => 'com.amazonaws.ssooidc#AuthorizationPendingException',
        'AuthorizationPendingException' => 'com.amazonaws.ssooidc#AuthorizationPendingException',
        'com.amazonaws.ssooidc#ExpiredTokenException' => 'com.amazonaws.ssooidc#ExpiredTokenException',
        'ExpiredTokenException' => 'com.amazonaws.ssooidc#ExpiredTokenException',
        'com.amazonaws.ssooidc#InternalServerException' => 'com.amazonaws.ssooidc#InternalServerException',
        'InternalServerException' => 'com.amazonaws.ssooidc#InternalServerException',
        'com.amazonaws.ssooidc#InvalidClientException' => 'com.amazonaws.ssooidc#InvalidClientException',
        'InvalidClientException' => 'com.amazonaws.ssooidc#InvalidClientException',
        'com.amazonaws.ssooidc#InvalidGrantException' => 'com.amazonaws.ssooidc#InvalidGrantException',
        'InvalidGrantException' => 'com.amazonaws.ssooidc#InvalidGrantException',
        'com.amazonaws.ssooidc#InvalidRequestException' => 'com.amazonaws.ssooidc#InvalidRequestException',
        'InvalidRequestException' => 'com.amazonaws.ssooidc#InvalidRequestException',
        'com.amazonaws.ssooidc#InvalidScopeException' => 'com.amazonaws.ssooidc#InvalidScopeException',
        'InvalidScopeException' => 'com.amazonaws.ssooidc#InvalidScopeException',
        'com.amazonaws.ssooidc#SlowDownException' => 'com.amazonaws.ssooidc#SlowDownException',
        'SlowDownException' => 'com.amazonaws.ssooidc#SlowDownException',
        'com.amazonaws.ssooidc#UnauthorizedClientException' => 'com.amazonaws.ssooidc#UnauthorizedClientException',
        'UnauthorizedClientException' => 'com.amazonaws.ssooidc#UnauthorizedClientException',
        'com.amazonaws.ssooidc#UnsupportedGrantTypeException' => 'com.amazonaws.ssooidc#UnsupportedGrantTypeException',
        'UnsupportedGrantTypeException' => 'com.amazonaws.ssooidc#UnsupportedGrantTypeException'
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
        return SsoOidcException::class;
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
            id: 'com.amazonaws.ssooidc#CreateToken',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/token',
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
        return CreateTokenRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateTokenResponse::schema();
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
            AccessDeniedException::schema(),
            AuthorizationPendingException::schema(),
            ExpiredTokenException::schema(),
            InternalServerException::schema(),
            InvalidClientException::schema(),
            InvalidGrantException::schema(),
            InvalidRequestException::schema(),
            InvalidScopeException::schema(),
            SlowDownException::schema(),
            UnauthorizedClientException::schema(),
            UnsupportedGrantTypeException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return CreateTokenRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateTokenResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.ssooidc#AccessDeniedException' => AccessDeniedException::schema(),
            'AccessDeniedException' => AccessDeniedException::schema(),
            'com.amazonaws.ssooidc#AuthorizationPendingException' => AuthorizationPendingException::schema(),
            'AuthorizationPendingException' => AuthorizationPendingException::schema(),
            'com.amazonaws.ssooidc#ExpiredTokenException' => ExpiredTokenException::schema(),
            'ExpiredTokenException' => ExpiredTokenException::schema(),
            'com.amazonaws.ssooidc#InternalServerException' => InternalServerException::schema(),
            'InternalServerException' => InternalServerException::schema(),
            'com.amazonaws.ssooidc#InvalidClientException' => InvalidClientException::schema(),
            'InvalidClientException' => InvalidClientException::schema(),
            'com.amazonaws.ssooidc#InvalidGrantException' => InvalidGrantException::schema(),
            'InvalidGrantException' => InvalidGrantException::schema(),
            'com.amazonaws.ssooidc#InvalidRequestException' => InvalidRequestException::schema(),
            'InvalidRequestException' => InvalidRequestException::schema(),
            'com.amazonaws.ssooidc#InvalidScopeException' => InvalidScopeException::schema(),
            'InvalidScopeException' => InvalidScopeException::schema(),
            'com.amazonaws.ssooidc#SlowDownException' => SlowDownException::schema(),
            'SlowDownException' => SlowDownException::schema(),
            'com.amazonaws.ssooidc#UnauthorizedClientException' => UnauthorizedClientException::schema(),
            'UnauthorizedClientException' => UnauthorizedClientException::schema(),
            'com.amazonaws.ssooidc#UnsupportedGrantTypeException' => UnsupportedGrantTypeException::schema(),
            'UnsupportedGrantTypeException' => UnsupportedGrantTypeException::schema(),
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
