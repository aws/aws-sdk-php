<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Sts;

use Aws\Services\Sts\Exception\ExpiredTokenException;
use Aws\Services\Sts\Exception\MalformedPolicyDocumentException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Input\GetCallerIdentityRequest;
use Aws\Services\Sts\Input\GetSessionTokenRequest;
use Aws\Services\Sts\Shape\PolicyDescriptorType;
use Aws\Services\Sts\StsClient;
use Aws\Services\Sts\StsClientConfig;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Auth\Aws\AwsCredentials;

/**
 * Verify the generated STS client against an in-memory HTTP client.
 *
 * Covers awsQuery request serialization, response parsing, modeled error
 * mapping, and regional versus global endpoint selection.
 */
final class StsClientTest extends TestCase
{
    private const NS = 'https://sts.amazonaws.com/doc/2011-06-15/';

    public function testGetCallerIdentitySerializesAnAwsQueryRequest(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->identityXml());

        $this->client($http)->getCallerIdentity(new GetCallerIdentityRequest());

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame(['application/x-www-form-urlencoded'], $request->getHeader('content-type'));
        self::assertSame(
            ['Action' => 'GetCallerIdentity', 'Version' => '2011-06-15'],
            $this->form($request)
        );
    }

    public function testGetCallerIdentityParsesTheResponse(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->identityXml());

        $result = $this->client($http)->getCallerIdentity();

        self::assertSame('123456789012', $result->account);
        self::assertSame('arn:aws:iam::123456789012:user/test', $result->arn);
        self::assertSame('AIDEXAMPLE', $result->userId);
    }

    public function testAssumeRoleSerializesScalarsAndLists(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->assumeRoleXml());

        $result = $this->client($http)->assumeRole(new AssumeRoleRequest(
            roleArn: 'arn:aws:iam::123456789012:role/test',
            roleSessionName: 'session',
            policyArns: [new PolicyDescriptorType('arn:aws:iam::aws:policy/ReadOnlyAccess')],
            durationSeconds: 900
        ));

        self::assertSame(
            [
                'Action' => 'AssumeRole',
                'Version' => '2011-06-15',
                'RoleArn' => 'arn:aws:iam::123456789012:role/test',
                'RoleSessionName' => 'session',
                'PolicyArns.member.1.arn' => 'arn:aws:iam::aws:policy/ReadOnlyAccess',
                'DurationSeconds' => '900',
            ],
            $this->form($this->lastRequest($http))
        );
        self::assertSame('ASIAEXAMPLE', $result->credentials?->accessKeyId);
        self::assertSame('arn:aws:sts::123456789012:assumed-role/test/session', $result->assumedRoleUser?->arn);
    }

    public function testGetSessionTokenOmitsUnsetMembers(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->sessionTokenXml());

        $result = $this->client($http)->getSessionToken(new GetSessionTokenRequest(durationSeconds: 900));

        self::assertSame(
            ['Action' => 'GetSessionToken', 'Version' => '2011-06-15', 'DurationSeconds' => '900'],
            $this->form($this->lastRequest($http))
        );
        self::assertSame('ASIAEXAMPLE', $result->credentials?->accessKeyId);
    }

    public function testModeledErrorMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->errorXml('ExpiredTokenException', 'token expired'), 400);

        try {
            $this->client($http)->assumeRole(new AssumeRoleRequest(
                roleArn: 'arn:aws:iam::123456789012:role/test',
                roleSessionName: 'session'
            ));
            self::fail('Expected an ExpiredTokenException.');
        } catch (ExpiredTokenException $e) {
            self::assertSame('ExpiredTokenException', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertSame('token expired', $e->getMessage());
        }
    }

    public function testAnotherModeledErrorMapsToItsOwnException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->errorXml('MalformedPolicyDocument', 'bad policy'), 400);

        $this->expectException(MalformedPolicyDocumentException::class);

        $this->client($http)->assumeRole(new AssumeRoleRequest(
            roleArn: 'arn:aws:iam::123456789012:role/test',
            roleSessionName: 'session',
            policy: '{'
        ));
    }

    public function testUnmodeledErrorMapsToTheBaseException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->errorXml('AccessDenied', 'denied'), 403);

        try {
            $this->client($http)->getCallerIdentity();
            self::fail('Expected an StsException.');
        } catch (StsException $e) {
            self::assertSame('AccessDenied', $e->getAwsErrorCode());
            self::assertSame(403, $e->getHttpStatusCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
        }
    }

    /**
     * @return iterable<string, array{string, bool, string}>
     */
    public static function endpointProvider(): iterable
    {
        yield 'regional us-west-2' => ['us-west-2', false, 'sts.us-west-2.amazonaws.com'];
        yield 'regional us-east-1' => ['us-east-1', false, 'sts.us-east-1.amazonaws.com'];
        yield 'global us-east-1' => ['us-east-1', true, 'sts.amazonaws.com'];
        yield 'regional eu-west-1' => ['eu-west-1', false, 'sts.eu-west-1.amazonaws.com'];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(string $region, bool $global, string $host): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->identityXml());

        $this->client($http, $region, $global)->getCallerIdentity();

        self::assertSame($host, $this->lastRequest($http)->getUri()->getHost());
    }

    public function testRequestIsSignedForSts(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->identityXml());

        $this->client($http, 'us-west-2')->getCallerIdentity();

        $authorization = $this->lastRequest($http)->getHeaderLine('authorization');
        self::assertStringContainsString('/us-west-2/sts/aws4_request', $authorization);
    }

    private function client(
        MockHttpClient $http,
        string $region = 'us-west-2',
        bool $global = false
    ): StsClient
    {
        return TemporaryAwsEnvironment::run(
            static fn(): StsClient => new StsClient(new StsClientConfig(
                useGlobalEndpoint: $global,
                region: $region,
                credentials: new AwsCredentials('AKID', 'SECRET'),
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
     * Decode a form-encoded request body.
     *
     * @return array<string, string>
     */
    private function form(RequestInterface $request): array
    {
        $fields = [];
        foreach (\explode('&', (string) $request->getBody()) as $pair) {
            [$name, $value] = \explode('=', $pair, 2) + [1 => ''];
            $fields[\urldecode($name)] = \urldecode($value);
        }

        return $fields;
    }

    private function identityXml(): string
    {
        return '<GetCallerIdentityResponse xmlns="' . self::NS . '"><GetCallerIdentityResult>'
            . '<Arn>arn:aws:iam::123456789012:user/test</Arn><UserId>AIDEXAMPLE</UserId>'
            . '<Account>123456789012</Account></GetCallerIdentityResult>'
            . '<ResponseMetadata><RequestId>req-1234</RequestId></ResponseMetadata>'
            . '</GetCallerIdentityResponse>';
    }

    private function credentialsXml(): string
    {
        return '<Credentials><AccessKeyId>ASIAEXAMPLE</AccessKeyId>'
            . '<SecretAccessKey>secret</SecretAccessKey><SessionToken>token</SessionToken>'
            . '<Expiration>2030-01-01T00:00:00Z</Expiration></Credentials>';
    }

    private function assumeRoleXml(): string
    {
        return '<AssumeRoleResponse xmlns="' . self::NS . '"><AssumeRoleResult>'
            . $this->credentialsXml()
            . '<AssumedRoleUser><AssumedRoleId>AROAEXAMPLE:session</AssumedRoleId>'
            . '<Arn>arn:aws:sts::123456789012:assumed-role/test/session</Arn></AssumedRoleUser>'
            . '</AssumeRoleResult><ResponseMetadata><RequestId>req-1234</RequestId></ResponseMetadata>'
            . '</AssumeRoleResponse>';
    }

    private function sessionTokenXml(): string
    {
        return '<GetSessionTokenResponse xmlns="' . self::NS . '"><GetSessionTokenResult>'
            . $this->credentialsXml()
            . '</GetSessionTokenResult><ResponseMetadata><RequestId>req-1234</RequestId></ResponseMetadata>'
            . '</GetSessionTokenResponse>';
    }

    private function errorXml(string $code, string $message): string
    {
        return '<ErrorResponse xmlns="' . self::NS . '"><Error><Type>Sender</Type>'
            . '<Code>' . $code . '</Code><Message>' . $message . '</Message></Error>'
            . '<RequestId>req-1234</RequestId></ErrorResponse>';
    }
}
