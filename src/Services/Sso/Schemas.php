<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sso;

use Aws\Services\Sso\Exception\InvalidRequestException;
use Aws\Services\Sso\Exception\ResourceNotFoundException;
use Aws\Services\Sso\Exception\TooManyRequestsException;
use Aws\Services\Sso\Exception\UnauthorizedException;
use Aws\Services\Sso\Input\GetRoleCredentialsRequest;
use Aws\Services\Sso\Input\ListAccountRolesRequest;
use Aws\Services\Sso\Input\ListAccountsRequest;
use Aws\Services\Sso\Input\LogoutRequest;
use Aws\Services\Sso\Output\GetRoleCredentialsResponse;
use Aws\Services\Sso\Output\ListAccountRolesResponse;
use Aws\Services\Sso\Output\ListAccountsResponse;
use Aws\Services\Sso\Shape\AccountInfo;
use Aws\Services\Sso\Shape\RoleCredentials;
use Aws\Services\Sso\Shape\RoleInfo;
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
    public static Schema $AccountInfo;
    public static Schema $GetRoleCredentialsRequest;
    public static Schema $GetRoleCredentialsResponse;
    public static Schema $InvalidRequestException;
    public static Schema $ListAccountRolesRequest;
    public static Schema $ListAccountRolesResponse;
    public static Schema $ListAccountsRequest;
    public static Schema $ListAccountsResponse;
    public static Schema $LogoutRequest;
    public static Schema $ResourceNotFoundException;
    public static Schema $RoleCredentials;
    public static Schema $RoleInfo;
    public static Schema $TooManyRequestsException;
    public static Schema $UnauthorizedException;

    public static function accountInfo(): Schema
    {
        if (isset(self::$AccountInfo)) {
            return self::$AccountInfo;
        }

        return self::$AccountInfo = new Schema(
            id: 'com.amazonaws.sso#AccountInfo',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#AccountInfo$accountId', type: ShapeType::String_, memberName: 'accountId', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sso#AccountInfo$accountName', type: ShapeType::String_, memberName: 'accountName', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sso#AccountInfo$emailAddress', type: ShapeType::String_, memberName: 'emailAddress', memberIndex: 2)
            ],
            targetClass: AccountInfo::class
        );
    }

    public static function getRoleCredentialsRequest(): Schema
    {
        if (isset(self::$GetRoleCredentialsRequest)) {
            return self::$GetRoleCredentialsRequest;
        }

        return self::$GetRoleCredentialsRequest = new Schema(
            id: 'com.amazonaws.sso#GetRoleCredentialsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#GetRoleCredentialsRequest$roleName', type: ShapeType::String_, memberName: 'roleName', memberIndex: 0, traits: [9 => 'role_name', 14 => true]),
                new Schema(id: 'com.amazonaws.sso#GetRoleCredentialsRequest$accountId', type: ShapeType::String_, memberName: 'accountId', memberIndex: 1, traits: [9 => 'account_id', 14 => true]),
                new Schema(id: 'com.amazonaws.sso#GetRoleCredentialsRequest$accessToken', type: ShapeType::String_, memberName: 'accessToken', memberIndex: 2, traits: [5 => 'x-amz-sso_bearer_token', 14 => true, 20 => true])
            ],
            targetClass: GetRoleCredentialsRequest::class
        );
    }

    public static function getRoleCredentialsResponse(): Schema
    {
        if (isset(self::$GetRoleCredentialsResponse)) {
            return self::$GetRoleCredentialsResponse;
        }

        return self::$GetRoleCredentialsResponse = new Schema(
            id: 'com.amazonaws.sso#GetRoleCredentialsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#GetRoleCredentialsResponse$roleCredentials', type: ShapeType::Structure, memberName: 'roleCredentials', memberIndex: 0, members: self::roleCredentials()->getMembers(), targetClass: RoleCredentials::class)
            ],
            targetClass: GetRoleCredentialsResponse::class
        );
    }

    public static function invalidRequestException(): Schema
    {
        if (isset(self::$InvalidRequestException)) {
            return self::$InvalidRequestException;
        }

        return self::$InvalidRequestException = new Schema(
            id: 'com.amazonaws.sso#InvalidRequestException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#InvalidRequestException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: InvalidRequestException::class
        );
    }

    public static function listAccountRolesRequest(): Schema
    {
        if (isset(self::$ListAccountRolesRequest)) {
            return self::$ListAccountRolesRequest;
        }

        return self::$ListAccountRolesRequest = new Schema(
            id: 'com.amazonaws.sso#ListAccountRolesRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#ListAccountRolesRequest$accessToken', type: ShapeType::String_, memberName: 'accessToken', memberIndex: 0, traits: [5 => 'x-amz-sso_bearer_token', 14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.sso#ListAccountRolesRequest$accountId', type: ShapeType::String_, memberName: 'accountId', memberIndex: 1, traits: [9 => 'account_id', 14 => true]),
                new Schema(id: 'com.amazonaws.sso#ListAccountRolesRequest$nextToken', type: ShapeType::String_, memberName: 'nextToken', memberIndex: 2, traits: [9 => 'next_token']),
                new Schema(id: 'com.amazonaws.sso#ListAccountRolesRequest$maxResults', type: ShapeType::Integer, memberName: 'maxResults', memberIndex: 3, traits: [9 => 'max_result'])
            ],
            targetClass: ListAccountRolesRequest::class
        );
    }

    public static function listAccountRolesResponse(): Schema
    {
        if (isset(self::$ListAccountRolesResponse)) {
            return self::$ListAccountRolesResponse;
        }

        return self::$ListAccountRolesResponse = new Schema(
            id: 'com.amazonaws.sso#ListAccountRolesResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#ListAccountRolesResponse$nextToken', type: ShapeType::String_, memberName: 'nextToken', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sso#ListAccountRolesResponse$roleList', type: ShapeType::List_, memberName: 'roleList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sso#RoleListType$member'] ??= new Schema(id: 'com.amazonaws.sso#RoleListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::roleInfo()->getMembers(), targetClass: RoleInfo::class))
            ],
            targetClass: ListAccountRolesResponse::class
        );
    }

    public static function listAccountsRequest(): Schema
    {
        if (isset(self::$ListAccountsRequest)) {
            return self::$ListAccountsRequest;
        }

        return self::$ListAccountsRequest = new Schema(
            id: 'com.amazonaws.sso#ListAccountsRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#ListAccountsRequest$accessToken', type: ShapeType::String_, memberName: 'accessToken', memberIndex: 0, traits: [5 => 'x-amz-sso_bearer_token', 14 => true, 20 => true]),
                new Schema(id: 'com.amazonaws.sso#ListAccountsRequest$nextToken', type: ShapeType::String_, memberName: 'nextToken', memberIndex: 1, traits: [9 => 'next_token']),
                new Schema(id: 'com.amazonaws.sso#ListAccountsRequest$maxResults', type: ShapeType::Integer, memberName: 'maxResults', memberIndex: 2, traits: [9 => 'max_result'])
            ],
            targetClass: ListAccountsRequest::class
        );
    }

    public static function listAccountsResponse(): Schema
    {
        if (isset(self::$ListAccountsResponse)) {
            return self::$ListAccountsResponse;
        }

        return self::$ListAccountsResponse = new Schema(
            id: 'com.amazonaws.sso#ListAccountsResponse',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#ListAccountsResponse$nextToken', type: ShapeType::String_, memberName: 'nextToken', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sso#ListAccountsResponse$accountList', type: ShapeType::List_, memberName: 'accountList', memberIndex: 1, listMember: SchemasMembers::$shared['com.amazonaws.sso#AccountListType$member'] ??= new Schema(id: 'com.amazonaws.sso#AccountListType$member', type: ShapeType::Structure, memberName: 'member', memberIndex: 0, members: self::accountInfo()->getMembers(), targetClass: AccountInfo::class))
            ],
            targetClass: ListAccountsResponse::class
        );
    }

    public static function logoutRequest(): Schema
    {
        if (isset(self::$LogoutRequest)) {
            return self::$LogoutRequest;
        }

        return self::$LogoutRequest = new Schema(
            id: 'com.amazonaws.sso#LogoutRequest',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#LogoutRequest$accessToken', type: ShapeType::String_, memberName: 'accessToken', memberIndex: 0, traits: [5 => 'x-amz-sso_bearer_token', 14 => true, 20 => true])
            ],
            targetClass: LogoutRequest::class
        );
    }

    public static function resourceNotFoundException(): Schema
    {
        if (isset(self::$ResourceNotFoundException)) {
            return self::$ResourceNotFoundException;
        }

        return self::$ResourceNotFoundException = new Schema(
            id: 'com.amazonaws.sso#ResourceNotFoundException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#ResourceNotFoundException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: ResourceNotFoundException::class
        );
    }

    public static function roleCredentials(): Schema
    {
        if (isset(self::$RoleCredentials)) {
            return self::$RoleCredentials;
        }

        return self::$RoleCredentials = new Schema(
            id: 'com.amazonaws.sso#RoleCredentials',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#RoleCredentials$expiration', type: ShapeType::Long, memberName: 'expiration', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sso#RoleCredentials$accessKeyId', type: ShapeType::String_, memberName: 'accessKeyId', memberIndex: 1),
                new Schema(id: 'com.amazonaws.sso#RoleCredentials$secretAccessKey', type: ShapeType::String_, memberName: 'secretAccessKey', memberIndex: 2, traits: [20 => true]),
                new Schema(id: 'com.amazonaws.sso#RoleCredentials$sessionToken', type: ShapeType::String_, memberName: 'sessionToken', memberIndex: 3, traits: [20 => true])
            ],
            targetClass: RoleCredentials::class
        );
    }

    public static function roleInfo(): Schema
    {
        if (isset(self::$RoleInfo)) {
            return self::$RoleInfo;
        }

        return self::$RoleInfo = new Schema(
            id: 'com.amazonaws.sso#RoleInfo',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#RoleInfo$roleName', type: ShapeType::String_, memberName: 'roleName', memberIndex: 0),
                new Schema(id: 'com.amazonaws.sso#RoleInfo$accountId', type: ShapeType::String_, memberName: 'accountId', memberIndex: 1)
            ],
            targetClass: RoleInfo::class
        );
    }

    public static function tooManyRequestsException(): Schema
    {
        if (isset(self::$TooManyRequestsException)) {
            return self::$TooManyRequestsException;
        }

        return self::$TooManyRequestsException = new Schema(
            id: 'com.amazonaws.sso#TooManyRequestsException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#TooManyRequestsException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: TooManyRequestsException::class
        );
    }

    public static function unauthorizedException(): Schema
    {
        if (isset(self::$UnauthorizedException)) {
            return self::$UnauthorizedException;
        }

        return self::$UnauthorizedException = new Schema(
            id: 'com.amazonaws.sso#UnauthorizedException',
            type: ShapeType::Structure,
            members: [
                new Schema(id: 'com.amazonaws.sso#UnauthorizedException$message', type: ShapeType::String_, memberName: 'message', memberIndex: 0)
            ], traits: [23 => 'client'],
            targetClass: UnauthorizedException::class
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
