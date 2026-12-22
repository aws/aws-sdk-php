<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\SsoOidc;

use Aws\Core\Client\AbstractAwsClient;
use Aws\Core\Client\AbstractAwsClientConfig;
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
use Aws\Services\SsoOidc\Operation\CreateTokenOperation;
use Aws\Services\SsoOidc\Operation\CreateTokenWithIAMOperation;
use Aws\Services\SsoOidc\Operation\RegisterClientOperation;
use Aws\Services\SsoOidc\Operation\StartDeviceAuthorizationOperation;
use Aws\Services\SsoOidc\Output\CreateTokenResponse;
use Aws\Services\SsoOidc\Output\CreateTokenWithIAMResponse;
use Aws\Services\SsoOidc\Output\RegisterClientResponse;
use Aws\Services\SsoOidc\Output\StartDeviceAuthorizationResponse;
use Smithy\Client\Plugin\PluginCollection;
use Smithy\Client\RequestOverrideConfig;

/**
 * Client for the SsoOidc service.
 *
 * Emitted by ClientGenerator. Every operation method is a thin
 * typed wrapper around AbstractAwsClient::executeOperation().
 * the pipeline, retry loop, endpoint resolver, signer, and
 * transport all live on the base class.
 *
 * IAM Identity Center OpenID Connect (OIDC) is a web service that enables a client (such as CLI or a native
 * application) to register with IAM Identity Center. The service also enables the client to fetch the user’s access
 * token upon successful authentication and authorization with IAM Identity Center. API namespaces IAM Identity Center
 * uses the sso and identitystore API namespaces. IAM Identity Center OpenID Connect uses the sso-oauth namespace.
 * Considerations for using this guide Before you begin using this guide, we recommend that you first review the
 * following important information about how the IAM Identity Center OIDC service works. The IAM Identity Center OIDC
 * service currently implements only the portions of the OAuth 2.0 Device Authorization Grant standard
 * (https://tools.ietf.org/html/rfc8628) that are necessary to enable single sign-on authentication with the CLI. With
 * older versions of the CLI, the service only emits OIDC access tokens, so to obtain a new token, users must explicitly
 * re-authenticate. To access the OIDC flow that supports token refresh and doesn’t require re-authentication, update
 * to the latest CLI version (1.27.10 for CLI V1 and 2.9.0 for CLI V2) with support for OIDC token refresh and
 * configurable IAM Identity Center session durations. For more information, see Configure Amazon Web Services access
 * portal session duration . The access tokens provided by this service grant access to all Amazon Web Services account
 * entitlements assigned to an IAM Identity Center user, not just a particular application. The documentation in this
 * guide does not describe the mechanism to convert the access token into Amazon Web Services Auth (“sigv4”)
 * credentials for use with IAM-protected Amazon Web Services service endpoints. For more information, see
 * GetRoleCredentials in the IAM Identity Center Portal API Reference Guide. For general information about IAM Identity
 * Center, see What is IAM Identity Center? in the IAM Identity Center User Guide.
 */
final class SsoOidcClient extends AbstractAwsClient implements SsoOidcClientInterface
{
    public function __construct(
        AbstractAwsClientConfig $config,
        PluginCollection $plugins = new PluginCollection()
    )
    {
        parent::__construct(
            $config->withService(SsoOidcService::instance()),
            $plugins
        );
    }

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
    ): CreateTokenResponse
    {
        /** @var CreateTokenResponse */
        return $this->executeOperation(
            CreateTokenOperation::instance(),
            $input,
            $overrides
        );
    }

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
    ): CreateTokenWithIAMResponse
    {
        /** @var CreateTokenWithIAMResponse */
        return $this->executeOperation(
            CreateTokenWithIAMOperation::instance(),
            $input,
            $overrides
        );
    }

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
    ): RegisterClientResponse
    {
        /** @var RegisterClientResponse */
        return $this->executeOperation(
            RegisterClientOperation::instance(),
            $input,
            $overrides
        );
    }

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
    ): StartDeviceAuthorizationResponse
    {
        /** @var StartDeviceAuthorizationResponse */
        return $this->executeOperation(
            StartDeviceAuthorizationOperation::instance(),
            $input,
            $overrides
        );
    }
}
