<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\SsoOidc;

use Aws\Services\SsoOidc\Exception\AuthorizationPendingException;
use Aws\Services\SsoOidc\Exception\InvalidClientException;
use Aws\Services\SsoOidc\Exception\SsoOidcException;
use Aws\Services\SsoOidc\Input\CreateTokenRequest;
use Aws\Services\SsoOidc\Input\RegisterClientRequest;
use Aws\Services\SsoOidc\Input\StartDeviceAuthorizationRequest;
use Aws\Services\SsoOidc\SsoOidcClient;
use Aws\Services\SsoOidc\SsoOidcClientConfig;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * Verify the generated SSO OIDC client against an in-memory HTTP client.
 *
 * Covers restJson1 request bodies, response parsing, modeled error mapping
 * (including the OAuth `error` members), endpoint selection, and that the
 * unsigned operations carry no SigV4 signature.
 */
final class SsoOidcClientTest extends TestCase
{
    private const DEVICE_CODE_GRANT = 'urn:ietf:params:oauth:grant-type:device_code';

    public function testRegisterClientSerializesAJsonBody(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->registerClientJson());

        $this->client($http)->registerClient(new RegisterClientRequest(
            clientName: 'test-client',
            clientType: 'public',
            scopes: ['sso:account:access']
        ));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/client/register', $request->getUri()->getPath());
        self::assertSame(
            ['clientName' => 'test-client', 'clientType' => 'public', 'scopes' => ['sso:account:access']],
            $this->body($request)
        );
    }

    public function testRegisterClientParsesTheResponse(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->registerClientJson());

        $result = $this->client($http)->registerClient(new RegisterClientRequest(
            clientName: 'test-client',
            clientType: 'public'
        ));

        self::assertSame('client-id', $result->clientId);
        self::assertSame('client-secret', $result->clientSecret);
        self::assertSame(1700000000, $result->clientIdIssuedAt);
        self::assertSame(1707776000, $result->clientSecretExpiresAt);
    }

    public function testStartDeviceAuthorizationRoundTrip(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"deviceCode":"device-code","userCode":"ABCD-EFGH","verificationUri":"https://device.example",'
            . '"verificationUriComplete":"https://device.example?user_code=ABCD-EFGH","expiresIn":600,"interval":5}'
        );

        $result = $this->client($http)->startDeviceAuthorization(new StartDeviceAuthorizationRequest(
            clientId: 'client-id',
            clientSecret: 'client-secret',
            startUrl: 'https://example.awsapps.com/start'
        ));

        $request = $this->lastRequest($http);
        self::assertSame('/device_authorization', $request->getUri()->getPath());
        self::assertSame(
            [
                'clientId' => 'client-id',
                'clientSecret' => 'client-secret',
                'startUrl' => 'https://example.awsapps.com/start',
            ],
            $this->body($request)
        );
        self::assertSame('device-code', $result->deviceCode);
        self::assertSame('ABCD-EFGH', $result->userCode);
        self::assertSame(600, $result->expiresIn);
        self::assertSame(5, $result->interval);
    }

    public function testCreateTokenRoundTrip(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"accessToken":"access","tokenType":"Bearer","expiresIn":3600,"refreshToken":"refresh"}'
        );

        $result = $this->client($http)->createToken(new CreateTokenRequest(
            clientId: 'client-id',
            clientSecret: 'client-secret',
            grantType: self::DEVICE_CODE_GRANT,
            deviceCode: 'device-code'
        ));

        $request = $this->lastRequest($http);
        self::assertSame('/token', $request->getUri()->getPath());
        self::assertSame(
            [
                'clientId' => 'client-id',
                'clientSecret' => 'client-secret',
                'grantType' => self::DEVICE_CODE_GRANT,
                'deviceCode' => 'device-code',
            ],
            $this->body($request)
        );
        self::assertSame('access', $result->accessToken);
        self::assertSame('Bearer', $result->tokenType);
        self::assertSame(3600, $result->expiresIn);
        self::assertSame('refresh', $result->refreshToken);
    }

    public function testUnsignedOperationsSendNoSignature(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->registerClientJson());

        $this->client($http)->registerClient(new RegisterClientRequest(
            clientName: 'test-client',
            clientType: 'public'
        ));

        $request = $this->lastRequest($http);
        self::assertFalse($request->hasHeader('authorization'));
        self::assertFalse($request->hasHeader('x-amz-security-token'));
    }

    public function testModeledErrorMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"error":"authorization_pending","error_description":"waiting for approval"}',
            400,
            ['x-amzn-errortype' => 'AuthorizationPendingException', 'x-amzn-requestid' => 'req-1234']
        );

        try {
            $this->client($http)->createToken(new CreateTokenRequest(
                clientId: 'client-id',
                clientSecret: 'client-secret',
                grantType: self::DEVICE_CODE_GRANT,
                deviceCode: 'device-code'
            ));
            self::fail('Expected an AuthorizationPendingException.');
        } catch (AuthorizationPendingException $e) {
            self::assertSame('AuthorizationPendingException', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertSame('authorization_pending', $e->error);
            self::assertSame('waiting for approval', $e->error_description);
        }
    }

    public function testAnotherModeledErrorMapsToItsOwnException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"__type":"InvalidClientException","error":"invalid_client"}',
            401
        );

        try {
            $this->client($http)->createToken(new CreateTokenRequest(
                clientId: 'unknown',
                clientSecret: 'unknown',
                grantType: self::DEVICE_CODE_GRANT,
                deviceCode: 'device-code'
            ));
            self::fail('Expected an InvalidClientException.');
        } catch (InvalidClientException $e) {
            self::assertSame('invalid_client', $e->error);
            self::assertSame(401, $e->getHttpStatusCode());
        }
    }

    public function testUnmodeledErrorMapsToTheBaseException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"message":"boom"}', 400, ['x-amzn-errortype' => 'SomethingNew']);

        try {
            $this->client($http)->registerClient(new RegisterClientRequest(
                clientName: 'test-client',
                clientType: 'public'
            ));
            self::fail('Expected an SsoOidcException.');
        } catch (SsoOidcException $e) {
            self::assertNotInstanceOf(InvalidClientException::class, $e);
            self::assertSame('SomethingNew', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function endpointProvider(): iterable
    {
        yield 'us-west-2' => ['us-west-2', 'oidc.us-west-2.amazonaws.com'];
        yield 'us-east-1' => ['us-east-1', 'oidc.us-east-1.amazonaws.com'];
        yield 'eu-west-1' => ['eu-west-1', 'oidc.eu-west-1.amazonaws.com'];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(string $region, string $host): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->registerClientJson());

        $this->client($http, $region)->registerClient(new RegisterClientRequest(
            clientName: 'test-client',
            clientType: 'public'
        ));

        self::assertSame($host, $this->lastRequest($http)->getUri()->getHost());
    }

    private function client(MockHttpClient $http, string $region = 'us-west-2'): SsoOidcClient
    {
        return TemporaryAwsEnvironment::run(
            static fn(): SsoOidcClient => new SsoOidcClient(new SsoOidcClientConfig(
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
     * Decode a JSON request body.
     *
     * @return array<mixed>
     */
    private function body(RequestInterface $request): array
    {
        $body = \json_decode((string) $request->getBody(), true, flags: \JSON_THROW_ON_ERROR);
        self::assertIsArray($body);

        return $body;
    }

    private function registerClientJson(): string
    {
        return '{"clientId":"client-id","clientSecret":"client-secret",'
            . '"clientIdIssuedAt":1700000000,"clientSecretExpiresAt":1707776000}';
    }
}
