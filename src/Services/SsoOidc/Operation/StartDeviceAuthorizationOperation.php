<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc\Operation;

use Aws\Services\SsoOidc\Exception\InternalServerException;
use Aws\Services\SsoOidc\Exception\InvalidClientException;
use Aws\Services\SsoOidc\Exception\InvalidRequestException;
use Aws\Services\SsoOidc\Exception\SlowDownException;
use Aws\Services\SsoOidc\Exception\SsoOidcException;
use Aws\Services\SsoOidc\Exception\UnauthorizedClientException;
use Aws\Services\SsoOidc\Input\StartDeviceAuthorizationRequest;
use Aws\Services\SsoOidc\Output\StartDeviceAuthorizationResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Initiates device authorization by requesting a pair of verification codes from the authorization service.
 */
final class StartDeviceAuthorizationOperation implements OperationInterface
{
    public const NAME = 'StartDeviceAuthorization';
    public const ID = 'com.amazonaws.ssooidc#StartDeviceAuthorization';
    public const SERVICE_ID = 'com.amazonaws.ssooidc#AWSSSOOIDCService';
    public const INPUT_CLASS = StartDeviceAuthorizationRequest::class;
    public const OUTPUT_CLASS = StartDeviceAuthorizationResponse::class;
    public const AUTH_SCHEMES = [
        'smithy.api#noAuth'
    ];
    public const ERRORS = [
        'com.amazonaws.ssooidc#InternalServerException' => 'com.amazonaws.ssooidc#InternalServerException',
        'InternalServerException' => 'com.amazonaws.ssooidc#InternalServerException',
        'com.amazonaws.ssooidc#InvalidClientException' => 'com.amazonaws.ssooidc#InvalidClientException',
        'InvalidClientException' => 'com.amazonaws.ssooidc#InvalidClientException',
        'com.amazonaws.ssooidc#InvalidRequestException' => 'com.amazonaws.ssooidc#InvalidRequestException',
        'InvalidRequestException' => 'com.amazonaws.ssooidc#InvalidRequestException',
        'com.amazonaws.ssooidc#SlowDownException' => 'com.amazonaws.ssooidc#SlowDownException',
        'SlowDownException' => 'com.amazonaws.ssooidc#SlowDownException',
        'com.amazonaws.ssooidc#UnauthorizedClientException' => 'com.amazonaws.ssooidc#UnauthorizedClientException',
        'UnauthorizedClientException' => 'com.amazonaws.ssooidc#UnauthorizedClientException'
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
            id: 'com.amazonaws.ssooidc#StartDeviceAuthorization',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'POST',
                    'uri' => '/device_authorization',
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
        return StartDeviceAuthorizationRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return StartDeviceAuthorizationResponse::schema();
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
            InvalidClientException::schema(),
            InvalidRequestException::schema(),
            SlowDownException::schema(),
            UnauthorizedClientException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return StartDeviceAuthorizationRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return StartDeviceAuthorizationResponse::fromMembers($members);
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
            'com.amazonaws.ssooidc#InvalidClientException' => InvalidClientException::schema(),
            'InvalidClientException' => InvalidClientException::schema(),
            'com.amazonaws.ssooidc#InvalidRequestException' => InvalidRequestException::schema(),
            'InvalidRequestException' => InvalidRequestException::schema(),
            'com.amazonaws.ssooidc#SlowDownException' => SlowDownException::schema(),
            'SlowDownException' => SlowDownException::schema(),
            'com.amazonaws.ssooidc#UnauthorizedClientException' => UnauthorizedClientException::schema(),
            'UnauthorizedClientException' => UnauthorizedClientException::schema(),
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
