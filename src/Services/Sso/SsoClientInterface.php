<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso;

use Aws\Core\Client\AwsClientInterface;
use Aws\Services\Sso\Exception\InvalidRequestException;
use Aws\Services\Sso\Exception\ResourceNotFoundException;
use Aws\Services\Sso\Exception\SsoException;
use Aws\Services\Sso\Exception\TooManyRequestsException;
use Aws\Services\Sso\Exception\UnauthorizedException;
use Aws\Services\Sso\Input\GetRoleCredentialsRequest;
use Aws\Services\Sso\Input\ListAccountRolesRequest;
use Aws\Services\Sso\Input\ListAccountsRequest;
use Aws\Services\Sso\Input\LogoutRequest;
use Aws\Services\Sso\Output\GetRoleCredentialsResponse;
use Aws\Services\Sso\Output\ListAccountRolesResponse;
use Aws\Services\Sso\Output\ListAccountsResponse;
use Smithy\Client\Pagination\ItemPaginator;
use Smithy\Client\RequestOverrideConfig;
use Smithy\Core\Unit;

/**
 * Public contract for the Sso service client.
 */
interface SsoClientInterface extends AwsClientInterface
{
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
    ): GetRoleCredentialsResponse;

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
    ): ListAccountRolesResponse;

    /**
     * Create a paginator for {@see self::listAccountRoles()}.
     *
     * @return ItemPaginator<ListAccountRolesResponse>
     */
    public function listAccountRolesPaginated(ListAccountRolesRequest $input): ItemPaginator;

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
    ): ListAccountsResponse;

    /**
     * Create a paginator for {@see self::listAccounts()}.
     *
     * @return ItemPaginator<ListAccountsResponse>
     */
    public function listAccountsPaginated(ListAccountsRequest $input): ItemPaginator;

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
    public function logout(LogoutRequest $input, ?RequestOverrideConfig $overrides = null): Unit;
}
