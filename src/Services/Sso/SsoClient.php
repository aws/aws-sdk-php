<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso;

use Aws\Core\Client\AbstractAwsClient;
use Aws\Core\Client\AbstractAwsClientConfig;
use Aws\Services\Sso\Exception\InvalidRequestException;
use Aws\Services\Sso\Exception\ResourceNotFoundException;
use Aws\Services\Sso\Exception\SsoException;
use Aws\Services\Sso\Exception\TooManyRequestsException;
use Aws\Services\Sso\Exception\UnauthorizedException;
use Aws\Services\Sso\Input\GetRoleCredentialsRequest;
use Aws\Services\Sso\Input\ListAccountRolesRequest;
use Aws\Services\Sso\Input\ListAccountsRequest;
use Aws\Services\Sso\Input\LogoutRequest;
use Aws\Services\Sso\Operation\GetRoleCredentialsOperation;
use Aws\Services\Sso\Operation\ListAccountRolesOperation;
use Aws\Services\Sso\Operation\ListAccountsOperation;
use Aws\Services\Sso\Operation\LogoutOperation;
use Aws\Services\Sso\Output\GetRoleCredentialsResponse;
use Aws\Services\Sso\Output\ListAccountRolesResponse;
use Aws\Services\Sso\Output\ListAccountsResponse;
use Smithy\Client\Pagination\ItemPaginator;
use Smithy\Client\Plugin\PluginCollection;
use Smithy\Client\RequestOverrideConfig;
use Smithy\Core\Unit;

/**
 * Client for the Sso service.
 *
 * Emitted by ClientGenerator. Every operation method is a thin
 * typed wrapper around AbstractAwsClient::executeOperation().
 * the pipeline, retry loop, endpoint resolver, signer, and
 * transport all live on the base class.
 *
 * AWS IAM Identity Center (successor to AWS Single Sign-On) Portal is a web service that makes it easy for you to
 * assign user access to IAM Identity Center resources such as the AWS access portal. Users can get AWS account
 * applications and roles assigned to them and get federated into the application. Although AWS Single Sign-On was
 * renamed, the sso and identitystore API namespaces will continue to retain their original name for backward
 * compatibility purposes. For more information, see IAM Identity Center rename. This reference guide describes the IAM
 * Identity Center Portal operations that you can call programatically and includes detailed information on data types
 * and errors. AWS provides SDKs that consist of libraries and sample code for various programming languages and
 * platforms, such as Java, Ruby, .Net, iOS, or Android. The SDKs provide a convenient way to create programmatic access
 * to IAM Identity Center and other AWS services. For more information about the AWS SDKs, including how to download and
 * install them, see Tools for Amazon Web Services.
 */
final class SsoClient extends AbstractAwsClient implements SsoClientInterface
{
    public function __construct(
        AbstractAwsClientConfig $config,
        PluginCollection $plugins = new PluginCollection()
    )
    {
        parent::__construct(
            $config->withService(SsoService::instance()),
            $plugins
        );
    }

    /**
     * Returns the STS short-term credentials for a given role name that is assigned to the user.
     *
     * @throws InvalidRequestException
     * @throws ResourceNotFoundException
     * @throws TooManyRequestsException
     * @throws UnauthorizedException
     * @throws SsoException
     */
    public function getRoleCredentials(
        GetRoleCredentialsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): GetRoleCredentialsResponse
    {
        /** @var GetRoleCredentialsResponse */
        return $this->executeOperation(
            GetRoleCredentialsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Lists all roles that are assigned to the user for a given AWS account.
     *
     * @throws InvalidRequestException
     * @throws ResourceNotFoundException
     * @throws TooManyRequestsException
     * @throws UnauthorizedException
     * @throws SsoException
     */
    public function listAccountRoles(
        ListAccountRolesRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListAccountRolesResponse
    {
        /** @var ListAccountRolesResponse */
        return $this->executeOperation(
            ListAccountRolesOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listAccountRoles()}.
     *
     * @return ItemPaginator<ListAccountRolesResponse>
     */
    public function listAccountRolesPaginated(ListAccountRolesRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListAccountRolesOperation::instance(),
            $input,
            ListAccountRolesResponse::class
        );
    }

    /**
     * Lists all AWS accounts assigned to the user. These AWS accounts are assigned by the administrator of the account. For
     * more information, see Assign User Access in the IAM Identity Center User Guide. This operation returns a paginated
     * response.
     *
     * @throws InvalidRequestException
     * @throws ResourceNotFoundException
     * @throws TooManyRequestsException
     * @throws UnauthorizedException
     * @throws SsoException
     */
    public function listAccounts(
        ListAccountsRequest $input,
        ?RequestOverrideConfig $overrides = null
    ): ListAccountsResponse
    {
        /** @var ListAccountsResponse */
        return $this->executeOperation(
            ListAccountsOperation::instance(),
            $input,
            $overrides
        );
    }

    /**
     * Create a paginator for {@see self::listAccounts()}.
     *
     * @return ItemPaginator<ListAccountsResponse>
     */
    public function listAccountsPaginated(ListAccountsRequest $input): ItemPaginator
    {
        return $this->createItemPaginator(
            ListAccountsOperation::instance(),
            $input,
            ListAccountsResponse::class
        );
    }

    /**
     * Removes the locally stored SSO tokens from the client-side cache and sends an API call to the IAM Identity Center
     * service to invalidate the corresponding server-side IAM Identity Center sign in session. If a user uses IAM Identity
     * Center to access the AWS CLI, the user’s IAM Identity Center sign in session is used to obtain an IAM session, as
     * specified in the corresponding IAM Identity Center permission set. More specifically, IAM Identity Center assumes an
     * IAM role in the target account on behalf of the user, and the corresponding temporary AWS credentials are returned to
     * the client. After user logout, any existing IAM role sessions that were created by using IAM Identity Center
     * permission sets continue based on the duration configured in the permission set. For more information, see User
     * authentications in the IAM Identity Center User Guide.
     *
     * @throws InvalidRequestException
     * @throws TooManyRequestsException
     * @throws UnauthorizedException
     * @throws SsoException
     */
    public function logout(LogoutRequest $input, ?RequestOverrideConfig $overrides = null): Unit
    {
        /** @var Unit */
        return $this->executeOperation(
            LogoutOperation::instance(),
            $input,
            $overrides
        );
    }
}
