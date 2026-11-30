<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Sso;

use Aws\Services\Sso\Exception\ResourceNotFoundException;
use Aws\Services\Sso\Exception\SsoException;
use Aws\Services\Sso\Exception\UnauthorizedException;
use Aws\Services\Sso\Input\GetRoleCredentialsRequest;
use Aws\Services\Sso\Input\ListAccountsRequest;
use Aws\Services\Sso\Input\LogoutRequest;
use Aws\Services\Sso\SsoClient;
use Aws\Services\Sso\SsoClientConfig;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * Verify the generated SSO portal client against an in-memory HTTP client.
 *
 * Covers restJson1 request binding (path, query and bearer-token header),
 * response parsing, pagination, modeled error mapping, endpoint selection,
 * and that the unsigned operations carry no SigV4 signature.
 */
final class SsoClientTest extends TestCase
{
    private const TOKEN = 'test-access-token';

    public function testGetRoleCredentialsBindsQueryAndTokenHeader(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->roleCredentialsJson());

        $this->client($http)->getRoleCredentials(new GetRoleCredentialsRequest(
            roleName: 'ReadOnly',
            accountId: '123456789012',
            accessToken: self::TOKEN
        ));

        $request = $this->lastRequest($http);
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/federation/credentials', $request->getUri()->getPath());
        self::assertSame(
            ['account_id' => '123456789012', 'role_name' => 'ReadOnly'],
            $this->query($request)
        );
        self::assertSame(self::TOKEN, $request->getHeaderLine('x-amz-sso_bearer_token'));
    }

    public function testGetRoleCredentialsParsesTheResponse(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->roleCredentialsJson());

        $result = $this->client($http)->getRoleCredentials(new GetRoleCredentialsRequest(
            roleName: 'ReadOnly',
            accountId: '123456789012',
            accessToken: self::TOKEN
        ));

        $credentials = $result->roleCredentials;
        self::assertNotNull($credentials);
        self::assertSame('ASIAEXAMPLE', $credentials->accessKeyId);
        self::assertSame('secret', $credentials->secretAccessKey);
        self::assertSame('token', $credentials->sessionToken);
        self::assertSame(1893456000000, $credentials->expiration);
    }

    public function testUnsignedOperationsSendNoSignature(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->roleCredentialsJson());

        $this->client($http)->getRoleCredentials(new GetRoleCredentialsRequest(
            roleName: 'ReadOnly',
            accountId: '123456789012',
            accessToken: self::TOKEN
        ));

        $request = $this->lastRequest($http);
        self::assertFalse($request->hasHeader('authorization'));
        self::assertFalse($request->hasHeader('x-amz-security-token'));
    }

    public function testListAccountsPaginatedFollowsNextToken(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"accountList":[{"accountId":"111111111111","accountName":"one"}],"nextToken":"page-2"}');
        $http->willReturn('{"accountList":[{"accountId":"222222222222","accountName":"two"}]}');

        $ids = [];
        foreach ($this->client($http)->listAccountsPaginated(
            new ListAccountsRequest(accessToken: self::TOKEN, maxResults: 1)
        ) as $page) {
            foreach ($page->accountList ?? [] as $account) {
                $ids[] = $account->accountId;
            }
        }

        self::assertSame(['111111111111', '222222222222'], $ids);
        $requests = $http->getSentRequests();
        self::assertCount(2, $requests);
        self::assertSame('/assignment/accounts', $requests[0]->getUri()->getPath());
        self::assertSame(['max_result' => '1'], $this->query($requests[0]));
        self::assertSame(['max_result' => '1', 'next_token' => 'page-2'], $this->query($requests[1]));
    }

    public function testLogoutPostsToLogout(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('');

        $this->client($http)->logout(new LogoutRequest(accessToken: self::TOKEN));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/logout', $request->getUri()->getPath());
        self::assertSame(self::TOKEN, $request->getHeaderLine('x-amz-sso_bearer_token'));
    }

    public function testModeledErrorMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"message":"Session token not found or invalid"}',
            401,
            ['x-amzn-errortype' => 'UnauthorizedException', 'x-amzn-requestid' => 'req-1234']
        );

        try {
            $this->client($http)->listAccounts(new ListAccountsRequest(accessToken: self::TOKEN));
            self::fail('Expected an UnauthorizedException.');
        } catch (UnauthorizedException $e) {
            self::assertSame('UnauthorizedException', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(401, $e->getHttpStatusCode());
            self::assertSame('Session token not found or invalid', $e->getMessage());
        }
    }

    public function testErrorTypeInTheBodyMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"__type":"ResourceNotFoundException","message":"no such role"}', 404);

        $this->expectException(ResourceNotFoundException::class);

        $this->client($http)->getRoleCredentials(new GetRoleCredentialsRequest(
            roleName: 'Missing',
            accountId: '123456789012',
            accessToken: self::TOKEN
        ));
    }

    public function testUnmodeledErrorMapsToTheBaseException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"message":"boom"}', 400, ['x-amzn-errortype' => 'SomethingNew']);

        try {
            $this->client($http)->listAccounts(new ListAccountsRequest(accessToken: self::TOKEN));
            self::fail('Expected an SsoException.');
        } catch (SsoException $e) {
            self::assertNotInstanceOf(UnauthorizedException::class, $e);
            self::assertSame('SomethingNew', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function endpointProvider(): iterable
    {
        yield 'us-west-2' => ['us-west-2', 'portal.sso.us-west-2.amazonaws.com'];
        yield 'us-east-1' => ['us-east-1', 'portal.sso.us-east-1.amazonaws.com'];
        yield 'eu-west-1' => ['eu-west-1', 'portal.sso.eu-west-1.amazonaws.com'];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(string $region, string $host): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"accountList":[]}');

        $this->client($http, $region)->listAccounts(new ListAccountsRequest(accessToken: self::TOKEN));

        self::assertSame($host, $this->lastRequest($http)->getUri()->getHost());
    }

    private function client(MockHttpClient $http, string $region = 'us-west-2'): SsoClient
    {
        return TemporaryAwsEnvironment::run(
            static fn(): SsoClient => new SsoClient(new SsoClientConfig(
                region: $region,
                httpClient: $http
            ))
        );
    }

    private function lastRequest(MockHttpClient $http): RequestInterface
    {
        $request = $http->getLastRequest();
        self::assertNotNull($request);

        return $request;
    }

    /**
     * Decode the query string, sorted by name.
     *
     * @return array<string, string>
     */
    private function query(RequestInterface $request): array
    {
        \parse_str($request->getUri()->getQuery(), $fields);
        $query = [];
        foreach ($fields as $name => $value) {
            $query[(string) $name] = \is_string($value) ? $value : '';
        }
        \ksort($query);

        return $query;
    }

    private function roleCredentialsJson(): string
    {
        return '{"roleCredentials":{"accessKeyId":"ASIAEXAMPLE","secretAccessKey":"secret",'
            . '"sessionToken":"token","expiration":1893456000000}}';
    }
}
