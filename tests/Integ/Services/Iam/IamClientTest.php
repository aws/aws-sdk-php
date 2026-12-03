<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\Iam;

use Aws\Services\Iam\Exception\NoSuchEntityException;
use Aws\Services\Iam\IamClient;
use Aws\Services\Iam\IamClientConfig;
use Aws\Services\Iam\Input\GetRoleRequest;
use Aws\Services\Iam\Input\ListRolesRequest;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Run the IAM client against real IAM.
 *
 * Uses the default credential chain and `AWS_REGION` (default us-west-2).
 * Every test is skipped when no credentials are found.
 *
 * Only read calls are made, so the tests create and change nothing.
 */
final class IamClientTest extends TestCase
{
    private static string $region;

    public static function setUpBeforeClass(): void
    {
        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for IAM integration tests: ' . $missing);
        }

        self::$region = IntegEnvironment::region();
    }

    public function testGetAccountSummary(): void
    {
        $http = new RecordingHttpClient();

        $summary = self::client($http)->getAccountSummary()->summaryMap ?? [];

        self::assertArrayHasKey('Roles', $summary);
        self::assertArrayHasKey('Users', $summary);
        self::assertGreaterThanOrEqual(0, $summary['Roles']);
        self::assertSame('iam.amazonaws.com', $http->lastHost());
        self::assertContains('authorization', $http->lastHeaderNames());
    }

    public function testListRolesPaginated(): void
    {
        $pages = 0;
        $names = [];
        $paginator = self::client()->listRolesPaginated(new ListRolesRequest(maxItems: 5));
        foreach ($paginator->withMaxItems(20) as $page) {
            $pages++;
            foreach ($page->roles ?? [] as $role) {
                self::assertStringStartsWith('arn:', (string) $role->arn);
                $names[] = (string) $role->roleName;
            }
        }

        self::assertGreaterThanOrEqual(1, $pages);
        self::assertSame(\array_values(\array_unique($names)), $names);
    }

    public function testMissingRoleRaisesNoSuchEntity(): void
    {
        $name = 'aws-sdk-php-v4-integ-' . \bin2hex(\random_bytes(4));

        try {
            self::client()->getRole(new GetRoleRequest(roleName: $name));
            self::fail('GetRole for a missing role should fail.');
        } catch (NoSuchEntityException $e) {
            self::assertSame('NoSuchEntity', $e->getAwsErrorCode());
            self::assertSame(404, $e->getHttpStatusCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
        }
    }

    private static function client(?RecordingHttpClient $http = null): IamClient
    {
        return new IamClient(new IamClientConfig(
            region: self::$region,
            httpClient: $http
        ));
    }
}
