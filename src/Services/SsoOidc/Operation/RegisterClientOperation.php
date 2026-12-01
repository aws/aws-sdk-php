<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Operation;

use Aws\Services\SsoOidc\Exception\InternalServerException;
use Aws\Services\SsoOidc\Exception\InvalidClientMetadataException;
use Aws\Services\SsoOidc\Exception\InvalidRedirectUriException;
use Aws\Services\SsoOidc\Exception\InvalidRequestException;
use Aws\Services\SsoOidc\Exception\InvalidScopeException;
use Aws\Services\SsoOidc\Exception\SlowDownException;
use Aws\Services\SsoOidc\Exception\SsoOidcException;
use Aws\Services\SsoOidc\Exception\UnsupportedGrantTypeException;
use Aws\Services\SsoOidc\Input\RegisterClientRequest;
use Aws\Services\SsoOidc\Output\RegisterClientResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Registers a public client with IAM Identity Center. This allows clients to perform authorization using
 * the authorization code grant with Proof Key for Code Exchange (PKCE) or the device code grant.
 */
final class RegisterClientOperation implements OperationInterface
{
    public const NAME = 'RegisterClient';
    public const ID = 'com.amazonaws.ssooidc#RegisterClient';
    public const SERVICE_ID = 'com.amazonaws.ssooidc#AWSSSOOIDCService';
    public const INPUT_CLASS = RegisterClientRequest::class;
    public const OUTPUT_CLASS = RegisterClientResponse::class;
    public const AUTH_SCHEMES = [
        'smithy.api#noAuth'
    ];
    public const ERRORS = [
        'com.amazonaws.ssooidc#InternalServerException' => 'com.amazonaws.ssooidc#InternalServerException',
        'InternalServerException' => 'com.amazonaws.ssooidc#InternalServerException',
        'com.amazonaws.ssooidc#InvalidClientMetadataException' => 'com.amazonaws.ssooidc#InvalidClientMetadataException',
        'InvalidClientMetadataException' => 'com.amazonaws.ssooidc#InvalidClientMetadataException',
        'com.amazonaws.ssooidc#InvalidRedirectUriException' => 'com.amazonaws.ssooidc#InvalidRedirectUriException',
        'InvalidRedirectUriException' => 'com.amazonaws.ssooidc#InvalidRedirectUriException',
        'com.amazonaws.ssooidc#InvalidRequestException' => 'com.amazonaws.ssooidc#InvalidRequestException',
        'InvalidRequestException' => 'com.amazonaws.ssooidc#InvalidRequestException',
        'com.amazonaws.ssooidc#InvalidScopeException' => 'com.amazonaws.ssooidc#InvalidScopeException',
        'InvalidScopeException' => 'com.amazonaws.ssooidc#InvalidScopeException',
        'com.amazonaws.ssooidc#SlowDownException' => 'com.amazonaws.ssooidc#SlowDownException',
        'SlowDownException' => 'com.amazonaws.ssooidc#SlowDownException',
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
            id: 'com.amazonaws.ssooidc#RegisterClient',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/client/register',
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
        return RegisterClientRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return RegisterClientResponse::schema();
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
            InternalServerException::schema(),
            InvalidClientMetadataException::schema(),
            InvalidRedirectUriException::schema(),
            InvalidRequestException::schema(),
            InvalidScopeException::schema(),
            SlowDownException::schema(),
            UnsupportedGrantTypeException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return RegisterClientRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return RegisterClientResponse::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.ssooidc#InternalServerException' => InternalServerException::schema(),
            'InternalServerException' => InternalServerException::schema(),
            'com.amazonaws.ssooidc#InvalidClientMetadataException' => InvalidClientMetadataException::schema(),
            'InvalidClientMetadataException' => InvalidClientMetadataException::schema(),
            'com.amazonaws.ssooidc#InvalidRedirectUriException' => InvalidRedirectUriException::schema(),
            'InvalidRedirectUriException' => InvalidRedirectUriException::schema(),
            'com.amazonaws.ssooidc#InvalidRequestException' => InvalidRequestException::schema(),
            'InvalidRequestException' => InvalidRequestException::schema(),
            'com.amazonaws.ssooidc#InvalidScopeException' => InvalidScopeException::schema(),
            'InvalidScopeException' => InvalidScopeException::schema(),
            'com.amazonaws.ssooidc#SlowDownException' => SlowDownException::schema(),
            'SlowDownException' => SlowDownException::schema(),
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
