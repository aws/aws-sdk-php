<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc;

use Aws\Services\SsoOidc\Exception\AccessDeniedException;
use Aws\Services\SsoOidc\Exception\AuthorizationPendingException;
use Aws\Services\SsoOidc\Exception\ExpiredTokenException;
use Aws\Services\SsoOidc\Exception\InternalServerException;
use Aws\Services\SsoOidc\Exception\InvalidClientException;
use Aws\Services\SsoOidc\Exception\InvalidClientMetadataException;
use Aws\Services\SsoOidc\Exception\InvalidGrantException;
use Aws\Services\SsoOidc\Exception\InvalidRedirectUriException;
use Aws\Services\SsoOidc\Exception\InvalidRequestException;
use Aws\Services\SsoOidc\Exception\InvalidRequestRegionException;
use Aws\Services\SsoOidc\Exception\InvalidScopeException;
use Aws\Services\SsoOidc\Exception\SlowDownException;
use Aws\Services\SsoOidc\Exception\UnauthorizedClientException;
use Aws\Services\SsoOidc\Exception\UnsupportedGrantTypeException;
use Aws\Services\SsoOidc\Input\CreateTokenRequest;
use Aws\Services\SsoOidc\Input\CreateTokenWithIAMRequest;
use Aws\Services\SsoOidc\Input\RegisterClientRequest;
use Aws\Services\SsoOidc\Input\StartDeviceAuthorizationRequest;
use Aws\Services\SsoOidc\Output\CreateTokenResponse;
use Aws\Services\SsoOidc\Output\CreateTokenWithIAMResponse;
use Aws\Services\SsoOidc\Output\RegisterClientResponse;
use Aws\Services\SsoOidc\Output\StartDeviceAuthorizationResponse;
use Aws\Services\SsoOidc\Shape\AccessDeniedExceptionReason;
use Aws\Services\SsoOidc\Shape\AwsAdditionalDetails;
use Aws\Services\SsoOidc\Shape\InvalidRequestExceptionReason;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Shape\ShapeType;

/**
 * Centralized schema registry for all shapes in this service.
 *
 * Stores Schema objects as lazy public static properties.
 * Each structure has a dedicated member initializer.
 */
final class Schemas
{
    public static Schema $AccessDeniedException;
    public static Schema $AuthorizationPendingException;
    public static Schema $AwsAdditionalDetails;
    public static Schema $CreateTokenRequest;
    public static Schema $CreateTokenResponse;
    public static Schema $CreateTokenWithIAMRequest;
    public static Schema $CreateTokenWithIAMResponse;
    public static Schema $ExpiredTokenException;
    public static Schema $InternalServerException;
    public static Schema $InvalidClientException;
    public static Schema $InvalidClientMetadataException;
    public static Schema $InvalidGrantException;
    public static Schema $InvalidRedirectUriException;
    public static Schema $InvalidRequestException;
    public static Schema $InvalidRequestRegionException;
    public static Schema $InvalidScopeException;
    public static Schema $RegisterClientRequest;
    public static Schema $RegisterClientResponse;
    public static Schema $SlowDownException;
    public static Schema $StartDeviceAuthorizationRequest;
    public static Schema $StartDeviceAuthorizationResponse;
    public static Schema $UnauthorizedClientException;
    public static Schema $UnsupportedGrantTypeException;
    public static Schema $AccessDeniedExceptionReason;
    public static Schema $InvalidRequestExceptionReason;

    public static function accessDeniedException(): Schema
    {
        if (isset(self::$AccessDeniedException)) {
            return self::$AccessDeniedException;
        }

        return self::$AccessDeniedException = new Schema(
            id: 'com.amazonaws.ssooidc#AccessDeniedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#AccessDeniedException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#AccessDeniedException$reason', type: ShapeType::Enum, memberName: 'reason', memberIndex: 1, targetClass: AccessDeniedExceptionReason::class),
                new Schema(id: 'com.amazonaws.ssooidc#AccessDeniedException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 2)
            ], traits: [23 => 'client'],
            targetClass: AccessDeniedException::class
        );
    }

    public static function authorizationPendingException(): Schema
    {
        if (isset(self::$AuthorizationPendingException)) {
            return self::$AuthorizationPendingException;
        }

        return self::$AuthorizationPendingException = new Schema(
            id: 'com.amazonaws.ssooidc#AuthorizationPendingException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#AuthorizationPendingException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#AuthorizationPendingException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: AuthorizationPendingException::class
        );
    }

    public static function awsAdditionalDetails(): Schema
    {
        if (isset(self::$AwsAdditionalDetails)) {
            return self::$AwsAdditionalDetails;
        }

        return self::$AwsAdditionalDetails = new Schema(
            id: 'com.amazonaws.ssooidc#AwsAdditionalDetails',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#AwsAdditionalDetails$identityContext', type: ShapeType::String_, memberName: 'identityContext', memberIndex: 0)
            ],
            targetClass: AwsAdditionalDetails::class
        );
    }

    public static function createTokenRequest(): Schema
    {
        if (isset(self::$CreateTokenRequest)) {
            return self::$CreateTokenRequest;
        }

        return self::$CreateTokenRequest = new Schema(
            id: 'com.amazonaws.ssooidc#CreateTokenRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$clientId', type: ShapeType::String_, memberName: 'clientId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$clientSecret', type: ShapeType::String_, memberName: 'clientSecret', memberIndex: 1, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$grantType', type: ShapeType::String_, memberName: 'grantType', memberIndex: 2, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$deviceCode', type: ShapeType::String_, memberName: 'deviceCode', memberIndex: 3),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$code', type: ShapeType::String_, memberName: 'code', memberIndex: 4),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$refreshToken', type: ShapeType::String_, memberName: 'refreshToken', memberIndex: 5, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$scope', type: ShapeType::List_, memberName: 'scope', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.ssooidc#Scopes$member'] ??= new Schema(id: 'com.amazonaws.ssooidc#Scopes$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$redirectUri', type: ShapeType::String_, memberName: 'redirectUri', memberIndex: 7),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenRequest$codeVerifier', type: ShapeType::String_, memberName: 'codeVerifier', memberIndex: 8, traits: [20 => true])
            ],
            targetClass: CreateTokenRequest::class
        );
    }

    public static function createTokenResponse(): Schema
    {
        if (isset(self::$CreateTokenResponse)) {
            return self::$CreateTokenResponse;
        }

        return self::$CreateTokenResponse = new Schema(
            id: 'com.amazonaws.ssooidc#CreateTokenResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenResponse$expiresIn', type: ShapeType::Integer, memberName: 'expiresIn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenResponse$accessToken', type: ShapeType::String_, memberName: 'accessToken', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenResponse$tokenType', type: ShapeType::String_, memberName: 'tokenType', memberIndex: 2),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenResponse$refreshToken', type: ShapeType::String_, memberName: 'refreshToken', memberIndex: 3, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenResponse$idToken', type: ShapeType::String_, memberName: 'idToken', memberIndex: 4, traits: [20 => true])
            ],
            targetClass: CreateTokenResponse::class
        );
    }

    public static function createTokenWithIAMRequest(): Schema
    {
        if (isset(self::$CreateTokenWithIAMRequest)) {
            return self::$CreateTokenWithIAMRequest;
        }

        return self::$CreateTokenWithIAMRequest = new Schema(
            id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$clientId', type: ShapeType::String_, memberName: 'clientId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$grantType', type: ShapeType::String_, memberName: 'grantType', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$code', type: ShapeType::String_, memberName: 'code', memberIndex: 2),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$refreshToken', type: ShapeType::String_, memberName: 'refreshToken', memberIndex: 3, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$assertion', type: ShapeType::String_, memberName: 'assertion', memberIndex: 4, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$scope', type: ShapeType::List_, memberName: 'scope', memberIndex: 5, listMember: SchemasMembers::$shared['com.amazonaws.ssooidc#Scopes$member'] ??= new Schema(id: 'com.amazonaws.ssooidc#Scopes$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$redirectUri', type: ShapeType::String_, memberName: 'redirectUri', memberIndex: 6),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$subjectToken', type: ShapeType::String_, memberName: 'subjectToken', memberIndex: 7, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$subjectTokenType', type: ShapeType::String_, memberName: 'subjectTokenType', memberIndex: 8),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$requestedTokenType', type: ShapeType::String_, memberName: 'requestedTokenType', memberIndex: 9),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMRequest$codeVerifier', type: ShapeType::String_, memberName: 'codeVerifier', memberIndex: 10, traits: [20 => true])
            ],
            targetClass: CreateTokenWithIAMRequest::class
        );
    }

    public static function createTokenWithIAMResponse(): Schema
    {
        if (isset(self::$CreateTokenWithIAMResponse)) {
            return self::$CreateTokenWithIAMResponse;
        }

        return self::$CreateTokenWithIAMResponse = new Schema(
            id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse$expiresIn', type: ShapeType::Integer, memberName: 'expiresIn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse$accessToken', type: ShapeType::String_, memberName: 'accessToken', memberIndex: 1, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse$tokenType', type: ShapeType::String_, memberName: 'tokenType', memberIndex: 2),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse$refreshToken', type: ShapeType::String_, memberName: 'refreshToken', memberIndex: 3, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse$idToken', type: ShapeType::String_, memberName: 'idToken', memberIndex: 4, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse$issuedTokenType', type: ShapeType::String_, memberName: 'issuedTokenType', memberIndex: 5),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse$scope', type: ShapeType::List_, memberName: 'scope', memberIndex: 6, listMember: SchemasMembers::$shared['com.amazonaws.ssooidc#Scopes$member'] ??= new Schema(id: 'com.amazonaws.ssooidc#Scopes$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.ssooidc#CreateTokenWithIAMResponse$awsAdditionalDetails', type: ShapeType::Structure, memberName: 'awsAdditionalDetails', memberIndex: 7, members: self::awsAdditionalDetails()->getMembers(), targetClass: AwsAdditionalDetails::class)
            ],
            targetClass: CreateTokenWithIAMResponse::class
        );
    }

    public static function expiredTokenException(): Schema
    {
        if (isset(self::$ExpiredTokenException)) {
            return self::$ExpiredTokenException;
        }

        return self::$ExpiredTokenException = new Schema(
            id: 'com.amazonaws.ssooidc#ExpiredTokenException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#ExpiredTokenException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#ExpiredTokenException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: ExpiredTokenException::class
        );
    }

    public static function internalServerException(): Schema
    {
        if (isset(self::$InternalServerException)) {
            return self::$InternalServerException;
        }

        return self::$InternalServerException = new Schema(
            id: 'com.amazonaws.ssooidc#InternalServerException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#InternalServerException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#InternalServerException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'server'],
            targetClass: InternalServerException::class
        );
    }

    public static function invalidClientException(): Schema
    {
        if (isset(self::$InvalidClientException)) {
            return self::$InvalidClientException;
        }

        return self::$InvalidClientException = new Schema(
            id: 'com.amazonaws.ssooidc#InvalidClientException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#InvalidClientException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidClientException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: InvalidClientException::class
        );
    }

    public static function invalidClientMetadataException(): Schema
    {
        if (isset(self::$InvalidClientMetadataException)) {
            return self::$InvalidClientMetadataException;
        }

        return self::$InvalidClientMetadataException = new Schema(
            id: 'com.amazonaws.ssooidc#InvalidClientMetadataException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#InvalidClientMetadataException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidClientMetadataException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: InvalidClientMetadataException::class
        );
    }

    public static function invalidGrantException(): Schema
    {
        if (isset(self::$InvalidGrantException)) {
            return self::$InvalidGrantException;
        }

        return self::$InvalidGrantException = new Schema(
            id: 'com.amazonaws.ssooidc#InvalidGrantException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#InvalidGrantException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidGrantException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: InvalidGrantException::class
        );
    }

    public static function invalidRedirectUriException(): Schema
    {
        if (isset(self::$InvalidRedirectUriException)) {
            return self::$InvalidRedirectUriException;
        }

        return self::$InvalidRedirectUriException = new Schema(
            id: 'com.amazonaws.ssooidc#InvalidRedirectUriException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRedirectUriException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRedirectUriException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: InvalidRedirectUriException::class
        );
    }

    public static function invalidRequestException(): Schema
    {
        if (isset(self::$InvalidRequestException)) {
            return self::$InvalidRequestException;
        }

        return self::$InvalidRequestException = new Schema(
            id: 'com.amazonaws.ssooidc#InvalidRequestException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRequestException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRequestException$reason', type: ShapeType::Enum, memberName: 'reason', memberIndex: 1, targetClass: InvalidRequestExceptionReason::class),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRequestException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 2)
            ], traits: [23 => 'client'],
            targetClass: InvalidRequestException::class
        );
    }

    public static function invalidRequestRegionException(): Schema
    {
        if (isset(self::$InvalidRequestRegionException)) {
            return self::$InvalidRequestRegionException;
        }

        return self::$InvalidRequestRegionException = new Schema(
            id: 'com.amazonaws.ssooidc#InvalidRequestRegionException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRequestRegionException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRequestRegionException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRequestRegionException$endpoint', type: ShapeType::String_, memberName: 'endpoint', memberIndex: 2),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidRequestRegionException$region', type: ShapeType::String_, memberName: 'region', memberIndex: 3)
            ], traits: [23 => 'client'],
            targetClass: InvalidRequestRegionException::class
        );
    }

    public static function invalidScopeException(): Schema
    {
        if (isset(self::$InvalidScopeException)) {
            return self::$InvalidScopeException;
        }

        return self::$InvalidScopeException = new Schema(
            id: 'com.amazonaws.ssooidc#InvalidScopeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#InvalidScopeException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#InvalidScopeException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: InvalidScopeException::class
        );
    }

    public static function registerClientRequest(): Schema
    {
        if (isset(self::$RegisterClientRequest)) {
            return self::$RegisterClientRequest;
        }

        return self::$RegisterClientRequest = new Schema(
            id: 'com.amazonaws.ssooidc#RegisterClientRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientRequest$clientName', type: ShapeType::String_, memberName: 'clientName', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientRequest$clientType', type: ShapeType::String_, memberName: 'clientType', memberIndex: 1, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientRequest$scopes', type: ShapeType::List_, memberName: 'scopes', memberIndex: 2, listMember: SchemasMembers::$shared['com.amazonaws.ssooidc#Scopes$member'] ??= new Schema(id: 'com.amazonaws.ssooidc#Scopes$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientRequest$redirectUris', type: ShapeType::List_, memberName: 'redirectUris', memberIndex: 3, listMember: SchemasMembers::$shared['com.amazonaws.ssooidc#RedirectUris$member'] ??= new Schema(id: 'com.amazonaws.ssooidc#RedirectUris$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientRequest$grantTypes', type: ShapeType::List_, memberName: 'grantTypes', memberIndex: 4, listMember: SchemasMembers::$shared['com.amazonaws.ssooidc#GrantTypes$member'] ??= new Schema(id: 'com.amazonaws.ssooidc#GrantTypes$member', type: ShapeType::String_, memberName: 'member', memberIndex: 0)),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientRequest$issuerUrl', type: ShapeType::String_, memberName: 'issuerUrl', memberIndex: 5),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientRequest$entitledApplicationArn', type: ShapeType::String_, memberName: 'entitledApplicationArn', memberIndex: 6)
            ],
            targetClass: RegisterClientRequest::class
        );
    }

    public static function registerClientResponse(): Schema
    {
        if (isset(self::$RegisterClientResponse)) {
            return self::$RegisterClientResponse;
        }

        return self::$RegisterClientResponse = new Schema(
            id: 'com.amazonaws.ssooidc#RegisterClientResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientResponse$clientIdIssuedAt', type: ShapeType::Long, memberName: 'clientIdIssuedAt', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientResponse$clientSecretExpiresAt', type: ShapeType::Long, memberName: 'clientSecretExpiresAt', memberIndex: 1),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientResponse$clientId', type: ShapeType::String_, memberName: 'clientId', memberIndex: 2),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientResponse$clientSecret', type: ShapeType::String_, memberName: 'clientSecret', memberIndex: 3, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientResponse$authorizationEndpoint', type: ShapeType::String_, memberName: 'authorizationEndpoint', memberIndex: 4),
                new Schema(id: 'com.amazonaws.ssooidc#RegisterClientResponse$tokenEndpoint', type: ShapeType::String_, memberName: 'tokenEndpoint', memberIndex: 5)
            ],
            targetClass: RegisterClientResponse::class
        );
    }

    public static function slowDownException(): Schema
    {
        if (isset(self::$SlowDownException)) {
            return self::$SlowDownException;
        }

        return self::$SlowDownException = new Schema(
            id: 'com.amazonaws.ssooidc#SlowDownException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#SlowDownException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#SlowDownException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: SlowDownException::class
        );
    }

    public static function startDeviceAuthorizationRequest(): Schema
    {
        if (isset(self::$StartDeviceAuthorizationRequest)) {
            return self::$StartDeviceAuthorizationRequest;
        }

        return self::$StartDeviceAuthorizationRequest = new Schema(
            id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationRequest$clientId', type: ShapeType::String_, memberName: 'clientId', memberIndex: 0, traits: [14 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationRequest$clientSecret', type: ShapeType::String_, memberName: 'clientSecret', memberIndex: 1, traits: [14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationRequest$startUrl', type: ShapeType::String_, memberName: 'startUrl', memberIndex: 2, traits: [14 => true])
            ],
            targetClass: StartDeviceAuthorizationRequest::class
        );
    }

    public static function startDeviceAuthorizationResponse(): Schema
    {
        if (isset(self::$StartDeviceAuthorizationResponse)) {
            return self::$StartDeviceAuthorizationResponse;
        }

        return self::$StartDeviceAuthorizationResponse = new Schema(
            id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse$expiresIn', type: ShapeType::Integer, memberName: 'expiresIn', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse$interval', type: ShapeType::Integer, memberName: 'interval', memberIndex: 1),
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse$deviceCode', type: ShapeType::String_, memberName: 'deviceCode', memberIndex: 2),
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse$userCode', type: ShapeType::String_, memberName: 'userCode', memberIndex: 3),
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse$verificationUri', type: ShapeType::String_, memberName: 'verificationUri', memberIndex: 4),
                new Schema(id: 'com.amazonaws.ssooidc#StartDeviceAuthorizationResponse$verificationUriComplete', type: ShapeType::String_, memberName: 'verificationUriComplete', memberIndex: 5)
            ],
            targetClass: StartDeviceAuthorizationResponse::class
        );
    }

    public static function unauthorizedClientException(): Schema
    {
        if (isset(self::$UnauthorizedClientException)) {
            return self::$UnauthorizedClientException;
        }

        return self::$UnauthorizedClientException = new Schema(
            id: 'com.amazonaws.ssooidc#UnauthorizedClientException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#UnauthorizedClientException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#UnauthorizedClientException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: UnauthorizedClientException::class
        );
    }

    public static function unsupportedGrantTypeException(): Schema
    {
        if (isset(self::$UnsupportedGrantTypeException)) {
            return self::$UnsupportedGrantTypeException;
        }

        return self::$UnsupportedGrantTypeException = new Schema(
            id: 'com.amazonaws.ssooidc#UnsupportedGrantTypeException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.ssooidc#UnsupportedGrantTypeException$error', type: ShapeType::String_, memberName: 'error', memberIndex: 0),
                new Schema(id: 'com.amazonaws.ssooidc#UnsupportedGrantTypeException$error_description', type: ShapeType::String_, memberName: 'error_description', memberIndex: 1)
            ], traits: [23 => 'client'],
            targetClass: UnsupportedGrantTypeException::class
        );
    }

    public static function accessDeniedExceptionReason(): Schema
    {
        if (isset(self::$AccessDeniedExceptionReason)) {
            return self::$AccessDeniedExceptionReason;
        }

        return self::$AccessDeniedExceptionReason = new Schema(
            id: 'com.amazonaws.ssooidc#AccessDeniedExceptionReason',
            type: ShapeType::Enum,
            targetClass: AccessDeniedExceptionReason::class
        );
    }

    public static function invalidRequestExceptionReason(): Schema
    {
        if (isset(self::$InvalidRequestExceptionReason)) {
            return self::$InvalidRequestExceptionReason;
        }

        return self::$InvalidRequestExceptionReason = new Schema(
            id: 'com.amazonaws.ssooidc#InvalidRequestExceptionReason',
            type: ShapeType::Enum,
            targetClass: InvalidRequestExceptionReason::class
        );
    }

}

/**
 * Shared list and map member schemas for this service, keyed by member ID.
 *
 * Held here rather than on Schemas so no generated shape property can collide with it.
 */
final class SchemasMembers
{
    /** @var array<string, Schema> */
    public static array $shared = [];
}
