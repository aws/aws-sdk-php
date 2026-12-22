<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc;

use Aws\Core\Client\AwsClientInterface;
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
use Aws\Services\SsoOidc\Exception\SsoOidcException;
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
use Smithy\Client\RequestOverrideConfig;

/**
 * Public contract for the SsoOidc service client.
 */
interface SsoOidcClientInterface extends AwsClientInterface
{
    /**
     * Creates and returns access and refresh tokens for clients that are authenticated using client secrets. The access
     * token can be used to fetch short-lived credentials for the assigned AWS accounts or to access application APIs using
     * bearer authentication.
     *
     * @throws AccessDeniedException
     * @throws AuthorizationPendingException
     * @throws ExpiredTokenException
     * @throws InternalServerException
     * @throws InvalidClientException
     * @throws InvalidGrantException
     * @throws InvalidRequestException
     * @throws InvalidScopeException
     * @throws SlowDownException
     * @throws UnauthorizedClientException
     * @throws UnsupportedGrantTypeException
     * @throws SsoOidcException
     */
    public function createToken(
        CreateTokenRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTokenResponse;

    /**
     * Creates and returns access and refresh tokens for authorized client applications that are authenticated using any IAM
     * entity, such as a service role or user. These tokens might contain defined scopes that specify permissions such as
     * read:profile or write:data. Through downscoping, you can use the scopes parameter to request tokens with reduced
     * permissions compared to the original client application's permissions or, if applicable, the refresh token's scopes.
     * The access token can be used to fetch short-lived credentials for the assigned Amazon Web Services accounts or to
     * access application APIs using bearer authentication. This API is used with Signature Version 4. For more information,
     * see Amazon Web Services Signature Version 4 for API Requests.
     *
     * @throws AccessDeniedException
     * @throws AuthorizationPendingException
     * @throws ExpiredTokenException
     * @throws InternalServerException
     * @throws InvalidClientException
     * @throws InvalidGrantException
     * @throws InvalidRequestException
     * @throws InvalidRequestRegionException
     * @throws InvalidScopeException
     * @throws SlowDownException
     * @throws UnauthorizedClientException
     * @throws UnsupportedGrantTypeException
     * @throws SsoOidcException
     */
    public function createTokenWithIAM(
        CreateTokenWithIAMRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): CreateTokenWithIAMResponse;

    /**
     * Registers a public client with IAM Identity Center. This allows clients to perform authorization using
     * the authorization code grant with Proof Key for Code Exchange (PKCE) or the device code grant.
     *
     * @throws InternalServerException
     * @throws InvalidClientMetadataException
     * @throws InvalidRedirectUriException
     * @throws InvalidRequestException
     * @throws InvalidScopeException
     * @throws SlowDownException
     * @throws UnsupportedGrantTypeException
     * @throws SsoOidcException
     */
    public function registerClient(
        RegisterClientRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): RegisterClientResponse;

    /**
     * Initiates device authorization by requesting a pair of verification codes from the authorization service.
     *
     * @throws InternalServerException
     * @throws InvalidClientException
     * @throws InvalidRequestException
     * @throws SlowDownException
     * @throws UnauthorizedClientException
     * @throws SsoOidcException
     */
    public function startDeviceAuthorization(
        StartDeviceAuthorizationRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): StartDeviceAuthorizationResponse;
}
