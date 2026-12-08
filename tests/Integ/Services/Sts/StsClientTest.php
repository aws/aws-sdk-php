<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\Sts;

use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\AssumeRoleRequest;
use Aws\Services\Sts\Input\DecodeAuthorizationMessageRequest;
use Aws\Services\Sts\Input\GetSessionTokenRequest;
use Aws\Services\Sts\Shape\Credentials;
use Aws\Services\Sts\StsClient;
use Aws\Services\Sts\StsClientConfig;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;

/**
 * Run the STS client against real STS.
 *
 * Uses the default credential chain and `AWS_REGION` (default us-west-2).
 * Every test is skipped when no credentials are found. STS creates no
 * resources, so there is nothing to clean up. The AssumeRole test needs the
 * environment variable `SMITHY_IT_ROLE_ARN` and is skipped without it.
 * Credential values are never printed.
 */
final class StsClientTest extends TestCase
{
    private static string $region;

    public static function setUpBeforeClass(): void
    {
        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for STS integration tests: ' . $missing);
        }

        self::$region = IntegEnvironment::region();
    }

    public function testGetCallerIdentity(): void
    {
        $result = self::client()->getCallerIdentity();

        self::assertMatchesRegularExpression('/^\d{12}$/', (string) $result->account);
        self::assertStringStartsWith('arn:', (string) $result->arn);
        self::assertNotSame('', (string) $result->userId);
    }

    public function testGetSessionTokenCredentialsSignAnotherCall(): void
    {
        $caller = self::client()->getCallerIdentity();

        try {
            $token = self::client()->getSessionToken(new GetSessionTokenRequest(durationSeconds: 900));
        } catch (StsException $e) {
            // Role sessions cannot call GetSessionToken; only long-term users can.
            self::markTestSkipped('GetSessionToken is not allowed for these credentials: ' . $e->getAwsErrorCode());
        }

        $credentials = $token->credentials;
        self::assertNotNull($credentials);
        self::assertNotSame('', (string) $credentials->accessKeyId);
        self::assertNotSame('', (string) $credentials->secretAccessKey);
        self::assertNotSame('', (string) $credentials->sessionToken);
        self::assertGreaterThan(\time(), (int) $credentials->expiration);

        $again = self::clientWith($credentials)->getCallerIdentity();

        self::assertSame($caller->account, $again->account);
    }

    public function testAssumeRoleCredentialsSignAnotherCall(): void
    {
        $roleArn = \getenv('SMITHY_IT_ROLE_ARN');
        if (!\is_string($roleArn) || $roleArn === '') {
            self::markTestSkipped('Set SMITHY_IT_ROLE_ARN to a role these credentials can assume.');
        }

        $sessionName = 'aws-sdk-php-v4-integ-' . \bin2hex(\random_bytes(4));
        $result = self::client()->assumeRole(new AssumeRoleRequest(
            roleArn: $roleArn,
            roleSessionName: $sessionName,
            durationSeconds: 900
        ));

        $credentials = $result->credentials;
        self::assertNotNull($credentials);
        self::assertStringStartsWith('arn:', (string) $result->assumedRoleUser?->arn);

        $identity = self::clientWith($credentials)->getCallerIdentity();

        self::assertStringContainsString(':assumed-role/', (string) $identity->arn);
        self::assertStringEndsWith('/' . $sessionName, (string) $identity->arn);
    }

    public function testAssumeRoleWithAnInvalidRoleArnFails(): void
    {
        try {
            self::client()->assumeRole(new AssumeRoleRequest(
                roleArn: 'not-an-arn',
                roleSessionName: 'aws-sdk-php-v4-integ'
            ));
            self::fail('AssumeRole with an invalid ARN should fail.');
        } catch (StsException $e) {
            self::assertNotSame('', (string) $e->getAwsErrorCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    public function testDecodeAuthorizationMessageWithInvalidInputFails(): void
    {
        try {
            self::client()->decodeAuthorizationMessage(
                new DecodeAuthorizationMessageRequest(encodedMessage: 'not-a-real-message')
            );
            self::fail('DecodeAuthorizationMessage with invalid input should fail.');
        } catch (StsException $e) {
            // Either InvalidAuthorizationMessageException, or AccessDenied
            // when the caller lacks sts:DecodeAuthorizationMessage.
            self::assertNotSame('', (string) $e->getAwsErrorCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
            self::assertContains($e->getHttpStatusCode(), [400, 403]);
        }
    }

    public function testRegionalEndpoint(): void
    {
        $http = new RecordingHttpClient();
        $client = self::client('us-west-2', false, $http);

        $result = $client->getCallerIdentity();

        self::assertNotNull($result->account);
        self::assertSame('sts.us-west-2.amazonaws.com', $http->lastHost());
    }

    public function testGlobalEndpoint(): void
    {
        $http = new RecordingHttpClient();
        $client = self::client('us-east-1', true, $http);

        $result = $client->getCallerIdentity();

        self::assertNotNull($result->account);
        self::assertSame('sts.amazonaws.com', $http->lastHost());
    }

    private static function client(
        ?string $region = null,
        bool $useGlobalEndpoint = false,
        ?RecordingHttpClient $http = null
    ): StsClient
    {
        return new StsClient(new StsClientConfig(
            useGlobalEndpoint: $useGlobalEndpoint,
            region: $region ?? self::$region,
            httpClient: $http
        ));
    }

    private static function clientWith(Credentials $credentials): StsClient
    {
        return new StsClient(new StsClientConfig(
            region: self::$region,
            credentials: new AwsCredentials(
                (string) $credentials->accessKeyId,
                (string) $credentials->secretAccessKey,
                $credentials->sessionToken
            )
        ));
    }
}
