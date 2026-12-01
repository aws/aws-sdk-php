<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\Sso;

use Aws\Services\Sso\Exception\UnauthorizedException;
use Aws\Services\Sso\Input\GetRoleCredentialsRequest;
use Aws\Services\Sso\Input\ListAccountRolesRequest;
use Aws\Services\Sso\Input\ListAccountsRequest;
use Aws\Services\Sso\SsoClient;
use Aws\Services\Sso\SsoClientConfig;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Run the SSO portal client against the real SSO portal.
 *
 * Uses `AWS_REGION` (default us-west-2). Every SSO portal operation is
 * unsigned and takes a bearer token instead, so these tests need no AWS
 * credentials. They send a made-up token and check that the portal's
 * UnauthorizedException comes back as the generated exception class, and
 * that the request carries no SigV4 signature. Nothing is created, so there
 * is nothing to clean up.
 */
final class SsoClientTest extends TestCase
{
    private const BAD_TOKEN = 'aws-sdk-php-v4-integ-not-a-real-token';

    private const ACCOUNT_ID = '123456789012';

    public function testGetRoleCredentialsWithABadTokenFails(): void
    {
        $http = new RecordingHttpClient();

        try {
            self::client($http)->getRoleCredentials(new GetRoleCredentialsRequest(
                roleName: 'aws-sdk-php-v4-integ',
                accountId: self::ACCOUNT_ID,
                accessToken: self::BAD_TOKEN
            ));
            self::fail('GetRoleCredentials with a bad token should fail.');
        } catch (UnauthorizedException $e) {
            self::assertUnauthorized($e);
        }

        self::assertUnsigned($http);
        self::assertSame('/federation/credentials', $http->lastPath());
    }

    public function testListAccountsWithABadTokenFails(): void
    {
        $http = new RecordingHttpClient();

        try {
            self::client($http)->listAccounts(new ListAccountsRequest(accessToken: self::BAD_TOKEN));
            self::fail('ListAccounts with a bad token should fail.');
        } catch (UnauthorizedException $e) {
            self::assertUnauthorized($e);
        }

        self::assertUnsigned($http);
        self::assertSame('/assignment/accounts', $http->lastPath());
    }

    public function testListAccountRolesWithABadTokenFails(): void
    {
        $http = new RecordingHttpClient();

        try {
            self::client($http)->listAccountRoles(new ListAccountRolesRequest(
                accessToken: self::BAD_TOKEN,
                accountId: self::ACCOUNT_ID
            ));
            self::fail('ListAccountRoles with a bad token should fail.');
        } catch (UnauthorizedException $e) {
            self::assertUnauthorized($e);
        }

        self::assertUnsigned($http);
        self::assertSame('/assignment/roles', $http->lastPath());
    }

    public function testRegionalEndpoint(): void
    {
        $http = new RecordingHttpClient();

        try {
            self::client($http)->listAccounts(new ListAccountsRequest(accessToken: self::BAD_TOKEN));
            self::fail('ListAccounts with a bad token should fail.');
        } catch (UnauthorizedException) {
            // The host is what this test checks.
        }

        self::assertSame('portal.sso.' . IntegEnvironment::region() . '.amazonaws.com', $http->lastHost());
    }

    private static function assertUnauthorized(UnauthorizedException $e): void
    {
        self::assertSame('UnauthorizedException', $e->getAwsErrorCode());
        self::assertSame(401, $e->getHttpStatusCode());
        self::assertNotSame('', (string) $e->getAwsRequestId());
    }

    private static function assertUnsigned(RecordingHttpClient $http): void
    {
        $headers = $http->lastHeaderNames();
        self::assertContains('x-amz-sso_bearer_token', $headers);
        self::assertNotContains('authorization', $headers);
        self::assertNotContains('x-amz-security-token', $headers);
    }

    private static function client(RecordingHttpClient $http): SsoClient
    {
        return new SsoClient(new SsoClientConfig(
            region: IntegEnvironment::region(),
            httpClient: $http
        ));
    }
}
