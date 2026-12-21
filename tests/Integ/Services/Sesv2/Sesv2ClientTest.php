<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\Sesv2;

use Aws\Services\Sesv2\Exception\NotFoundException;
use Aws\Services\Sesv2\Input\GetEmailIdentityRequest;
use Aws\Services\Sesv2\Input\ListEmailIdentitiesRequest;
use Aws\Services\Sesv2\Sesv2Client;
use Aws\Services\Sesv2\Sesv2ClientConfig;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Run the SESv2 client against real SES.
 *
 * Uses the default credential chain and `AWS_REGION` (default us-west-2).
 * Every test is skipped when no credentials are found.
 *
 * Only read calls are made, so the tests create nothing, send no email,
 * and work for accounts in the SES sandbox.
 */
final class Sesv2ClientTest extends TestCase
{
    private static string $region;

    public static function setUpBeforeClass(): void
    {
        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for SESv2 integration tests: ' . $missing);
        }

        self::$region = IntegEnvironment::region();
    }

    public function testGetAccount(): void
    {
        $http = new RecordingHttpClient();

        $result = self::client($http)->getAccount();

        self::assertNotNull($result->sendQuota);
        self::assertGreaterThanOrEqual(0.0, $result->sendQuota->max24HourSend);
        self::assertGreaterThanOrEqual(0.0, $result->sendQuota->maxSendRate);
        self::assertSame('email.' . self::$region . '.amazonaws.com', $http->lastHost());
        self::assertSame('/v2/email/account', $http->lastPath());
        self::assertContains('authorization', $http->lastHeaderNames());
    }

    public function testListEmailIdentitiesPaginated(): void
    {
        $pages = 0;
        $names = [];
        $paginator = self::client()->listEmailIdentitiesPaginated(new ListEmailIdentitiesRequest(pageSize: 5));
        // ListEmailIdentities models no pagination items, so cap pages.
        foreach ($paginator as $page) {
            $pages++;
            foreach ($page->emailIdentities ?? [] as $identity) {
                self::assertNotSame('', (string) $identity->identityName);
                $names[] = (string) $identity->identityName;
            }
            if ($pages === 4) {
                break;
            }
        }

        self::assertGreaterThanOrEqual(1, $pages);
        self::assertSame(\array_values(\array_unique($names)), $names);
    }

    public function testMissingIdentityRaisesNotFound(): void
    {
        $identity = 'aws-sdk-php-v4-integ-' . \bin2hex(\random_bytes(4)) . '@example.com';

        try {
            self::client()->getEmailIdentity(new GetEmailIdentityRequest(emailIdentity: $identity));
            self::fail('GetEmailIdentity for a missing identity should fail.');
        } catch (NotFoundException $e) {
            self::assertSame('NotFoundException', $e->getAwsErrorCode());
            self::assertSame(404, $e->getHttpStatusCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
        }
    }

    private static function client(?RecordingHttpClient $http = null): Sesv2Client
    {
        return new Sesv2Client(new Sesv2ClientConfig(
            region: self::$region,
            httpClient: $http
        ));
    }
}
