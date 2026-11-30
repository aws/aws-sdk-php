<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\SsoOidc;

use Aws\Services\SsoOidc\Exception\AuthorizationPendingException;
use Aws\Services\SsoOidc\Exception\InvalidClientMetadataException;
use Aws\Services\SsoOidc\Exception\InvalidGrantException;
use Aws\Services\SsoOidc\Exception\InvalidRequestException;
use Aws\Services\SsoOidc\Input\CreateTokenRequest;
use Aws\Services\SsoOidc\Input\RegisterClientRequest;
use Aws\Services\SsoOidc\Input\StartDeviceAuthorizationRequest;
use Aws\Services\SsoOidc\Output\RegisterClientResponse;
use Aws\Services\SsoOidc\SsoOidcClient;
use Aws\Services\SsoOidc\SsoOidcClientConfig;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Run the SSO OIDC client against real SSO OIDC.
 *
 * Uses `AWS_REGION` (default us-west-2). RegisterClient,
 * StartDeviceAuthorization and CreateToken are unsigned, so these tests need
 * no AWS credentials. They register a public client and check that each
 * service error comes back as its generated exception class.
 *
 * StartDeviceAuthorization only accepts the start URL of a real IAM Identity
 * Center instance. The two device authorization tests read it from
 * `SMITHY_IT_SSO_START_URL` and are skipped without it; nobody approves the
 * authorization, so CreateToken reports it as pending.
 *
 * A registered public client has no delete call and expires on its own after
 * 90 days; nothing else is created. Client secrets and device codes are
 * never printed.
 */
final class SsoOidcClientTest extends TestCase
{
    private const DEVICE_CODE_GRANT = 'urn:ietf:params:oauth:grant-type:device_code';

    private const UNKNOWN_START_URL = 'https://aws-sdk-php-v4-integ.awsapps.com/start';

    private static ?RegisterClientResponse $registered = null;

    public function testRegisterClient(): void
    {
        $http = new RecordingHttpClient();

        $result = self::client($http)->registerClient(new RegisterClientRequest(
            clientName: self::clientName(),
            clientType: 'public'
        ));

        self::assertNotSame('', (string) $result->clientId);
        self::assertTrue((string) $result->clientSecret !== '', 'RegisterClient returned no client secret.');
        self::assertGreaterThan(\time(), $result->clientSecretExpiresAt);
        self::assertLessThanOrEqual(\time() + 60, $result->clientIdIssuedAt);
        self::assertNotContains('authorization', $http->lastHeaderNames());
        self::assertSame('oidc.' . IntegEnvironment::region() . '.amazonaws.com', $http->lastHost());
        self::assertSame('/client/register', $http->lastPath());
    }

    public function testRegisterClientWithAnUnknownClientTypeFails(): void
    {
        try {
            self::client()->registerClient(new RegisterClientRequest(
                clientName: self::clientName(),
                clientType: 'aws-sdk-php-v4-integ'
            ));
            self::fail('RegisterClient with an unknown client type should fail.');
        } catch (InvalidClientMetadataException $e) {
            self::assertSame('InvalidClientMetadataException', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertSame('invalid_client_metadata', $e->error);
            self::assertNotSame('', (string) $e->error_description);
        }
    }

    public function testStartDeviceAuthorizationWithAnUnknownStartUrlFails(): void
    {
        $registered = self::registered();
        $http = new RecordingHttpClient();

        try {
            self::client($http)->startDeviceAuthorization(new StartDeviceAuthorizationRequest(
                clientId: $registered->clientId,
                clientSecret: $registered->clientSecret,
                startUrl: self::UNKNOWN_START_URL
            ));
            self::fail('StartDeviceAuthorization with an unknown start URL should fail.');
        } catch (InvalidRequestException $e) {
            self::assertSame('InvalidRequestException', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertSame('invalid_request', $e->error);
            self::assertNotSame('', (string) $e->getAwsRequestId());
        }

        self::assertNotContains('authorization', $http->lastHeaderNames());
        self::assertSame('/device_authorization', $http->lastPath());
    }

    public function testCreateTokenWithAnUnknownDeviceCodeFails(): void
    {
        $registered = self::registered();

        try {
            self::client()->createToken(new CreateTokenRequest(
                clientId: $registered->clientId,
                clientSecret: $registered->clientSecret,
                grantType: self::DEVICE_CODE_GRANT,
                deviceCode: 'aws-sdk-php-v4-integ-not-a-device-code'
            ));
            self::fail('CreateToken with an unknown device code should fail.');
        } catch (InvalidGrantException $e) {
            self::assertSame('InvalidGrantException', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertSame('invalid_grant', $e->error);
        }
    }

    public function testCreateTokenWithAnUnknownRefreshTokenFails(): void
    {
        $registered = self::registered();

        try {
            self::client()->createToken(new CreateTokenRequest(
                clientId: $registered->clientId,
                clientSecret: $registered->clientSecret,
                grantType: 'refresh_token',
                refreshToken: 'aws-sdk-php-v4-integ-not-a-refresh-token'
            ));
            self::fail('CreateToken with an unknown refresh token should fail.');
        } catch (InvalidGrantException $e) {
            self::assertSame('InvalidGrantException', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    public function testStartDeviceAuthorization(): void
    {
        $startUrl = self::startUrl();
        $registered = self::registered();

        $result = self::client()->startDeviceAuthorization(new StartDeviceAuthorizationRequest(
            clientId: $registered->clientId,
            clientSecret: $registered->clientSecret,
            startUrl: $startUrl
        ));

        self::assertTrue((string) $result->deviceCode !== '', 'StartDeviceAuthorization returned no device code.');
        self::assertNotSame('', (string) $result->userCode);
        self::assertStringStartsWith('https://', (string) $result->verificationUri);
        self::assertStringStartsWith('https://', (string) $result->verificationUriComplete);
        self::assertGreaterThan(0, $result->expiresIn);
        self::assertGreaterThan(0, $result->interval);
    }

    public function testCreateTokenBeforeApprovalIsPending(): void
    {
        $startUrl = self::startUrl();
        $registered = self::registered();
        $client = self::client();
        $device = $client->startDeviceAuthorization(new StartDeviceAuthorizationRequest(
            clientId: $registered->clientId,
            clientSecret: $registered->clientSecret,
            startUrl: $startUrl
        ));

        try {
            $client->createToken(new CreateTokenRequest(
                clientId: $registered->clientId,
                clientSecret: $registered->clientSecret,
                grantType: self::DEVICE_CODE_GRANT,
                deviceCode: $device->deviceCode
            ));
            self::fail('CreateToken before approval should fail.');
        } catch (AuthorizationPendingException $e) {
            self::assertSame('AuthorizationPendingException', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertSame('authorization_pending', $e->error);
        }
    }

    private static function startUrl(): string
    {
        $startUrl = \getenv('SMITHY_IT_SSO_START_URL');
        if (!\is_string($startUrl) || $startUrl === '') {
            self::markTestSkipped('Set SMITHY_IT_SSO_START_URL to an IAM Identity Center start URL.');
        }

        return $startUrl;
    }

    private static function registered(): RegisterClientResponse
    {
        return self::$registered ??= self::client()->registerClient(new RegisterClientRequest(
            clientName: self::clientName(),
            clientType: 'public'
        ));
    }

    private static function clientName(): string
    {
        return 'aws-sdk-php-v4-integ-' . \bin2hex(\random_bytes(4));
    }

    private static function client(?RecordingHttpClient $http = null): SsoOidcClient
    {
        return new SsoOidcClient(new SsoOidcClientConfig(
            region: IntegEnvironment::region(),
            httpClient: $http
        ));
    }
}
