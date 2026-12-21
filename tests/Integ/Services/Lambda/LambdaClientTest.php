<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\Lambda;

use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Input\CreateFunctionRequest;
use Aws\Services\Lambda\Input\DeleteFunctionRequest;
use Aws\Services\Lambda\Input\GetFunctionRequest;
use Aws\Services\Lambda\Input\InvocationRequest;
use Aws\Services\Lambda\Input\ListFunctionsRequest;
use Aws\Services\Lambda\Input\ListTagsRequest;
use Aws\Services\Lambda\Input\TagResourceRequest;
use Aws\Services\Lambda\Input\UntagResourceRequest;
use Aws\Services\Lambda\LambdaClient;
use Aws\Services\Lambda\LambdaClientConfig;
use Aws\Services\Lambda\Output\FunctionConfiguration;
use Aws\Services\Lambda\Output\GetFunctionResponse;
use Aws\Services\Lambda\Shape\FunctionCode;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\LambdaZip;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Run the Lambda client against real Lambda.
 *
 * Uses the default credential chain and `AWS_REGION` (default us-west-2).
 * Every test is skipped when no credentials are found.
 *
 * The function tests need an existing execution role that Lambda can assume,
 * read from `SMITHY_IT_LAMBDA_ROLE_ARN`; they are skipped without it. Each
 * of them creates its own small Python function, waits for it to be active,
 * and deletes it in a `finally` block, so a failed test leaves nothing
 * behind. The other tests only read.
 */
final class LambdaClientTest extends TestCase
{
    private const TAG_KEY = 'aws-sdk-php-v4-integ';

    private static string $region;

    public static function setUpBeforeClass(): void
    {
        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for Lambda integration tests: ' . $missing);
        }

        self::$region = IntegEnvironment::region();
    }

    public function testGetAccountSettings(): void
    {
        $http = new RecordingHttpClient();

        $result = self::client($http)->getAccountSettings();

        self::assertNotNull($result->accountLimit);
        self::assertGreaterThan(0, $result->accountLimit->totalCodeSize);
        self::assertGreaterThan(0, $result->accountLimit->concurrentExecutions);
        self::assertNotNull($result->accountUsage);
        self::assertSame('lambda.' . self::$region . '.amazonaws.com', $http->lastHost());
        self::assertContains('authorization', $http->lastHeaderNames());
    }

    public function testListFunctions(): void
    {
        $result = self::client()->listFunctions(new ListFunctionsRequest(maxItems: 5));

        self::assertIsArray($result->functions);
        self::assertLessThanOrEqual(5, \count($result->functions));
        foreach ($result->functions as $function) {
            self::assertInstanceOf(FunctionConfiguration::class, $function);
            self::assertStringStartsWith('arn:', (string) $function->functionArn);
        }
    }

    public function testListFunctionsPaginated(): void
    {
        $pages = 0;
        $arns = [];
        foreach (self::client()->listFunctionsPaginated(new ListFunctionsRequest(maxItems: 1))->withMaxItems(3) as $page) {
            $pages++;
            foreach ($page->functions ?? [] as $function) {
                $arns[] = (string) $function->functionArn;
            }
        }

        self::assertGreaterThanOrEqual(1, $pages);
        self::assertSame(\array_values(\array_unique($arns)), $arns);
    }

    public function testGetFunctionThatDoesNotExistFails(): void
    {
        try {
            self::client()->getFunction(new GetFunctionRequest(functionName: self::functionName('missing')));
            self::fail('GetFunction for a missing function should fail.');
        } catch (ResourceNotFoundException $e) {
            self::assertSame('ResourceNotFoundException', $e->getAwsErrorCode());
            self::assertSame(404, $e->getHttpStatusCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
        }
    }

    public function testInvokeFunctionThatDoesNotExistFails(): void
    {
        try {
            self::client()->invoke(new InvocationRequest(
                functionName: self::functionName('missing'),
                payload: '{}'
            ));
            self::fail('Invoke for a missing function should fail.');
        } catch (ResourceNotFoundException $e) {
            self::assertSame('ResourceNotFoundException', $e->getAwsErrorCode());
            self::assertSame(404, $e->getHttpStatusCode());
        }
    }

    public function testCreateInvokeAndDeleteFunction(): void
    {
        $this->withFunction('invoke', static function (LambdaClient $client, GetFunctionResponse $function): void {
            $configuration = $function->configuration;
            self::assertNotNull($configuration);
            self::assertSame('Active', $configuration->state?->value);
            self::assertSame(LambdaZip::RUNTIME, $configuration->runtime?->value);
            self::assertSame(LambdaZip::HANDLER, $configuration->handler);

            $result = $client->invoke(new InvocationRequest(
                functionName: $configuration->functionName,
                logType: 'Tail',
                payload: '{"hello":"world"}'
            ));

            self::assertSame(200, $result->statusCode);
            self::assertNull($result->functionError);
            self::assertSame('$LATEST', $result->executedVersion);
            self::assertSame(['echo' => ['hello' => 'world']], \json_decode((string) $result->payload, true));
            $log = \base64_decode((string) $result->logResult, true);
            self::assertIsString($log);
            self::assertStringContainsString('aws-sdk-php-v4-integ log line', $log);
        });
    }

    public function testInvokeReportsAFunctionError(): void
    {
        $this->withFunction('error', static function (LambdaClient $client, GetFunctionResponse $function): void {
            $result = $client->invoke(new InvocationRequest(
                functionName: $function->configuration?->functionName,
                payload: '{"fail":true}'
            ));

            self::assertSame(200, $result->statusCode);
            self::assertSame('Unhandled', $result->functionError);
            $payload = \json_decode((string) $result->payload, true);
            self::assertIsArray($payload);
            self::assertSame('aws-sdk-php-v4-integ failure', $payload['errorMessage'] ?? null);
            self::assertSame('ValueError', $payload['errorType'] ?? null);
        });
    }

    public function testInvokeTypes(): void
    {
        $this->withFunction('types', static function (LambdaClient $client, GetFunctionResponse $function): void {
            $name = $function->configuration?->functionName;

            $dryRun = $client->invoke(new InvocationRequest(
                functionName: $name,
                invocationType: 'DryRun',
                payload: '{}'
            ));
            self::assertSame(204, $dryRun->statusCode);

            $event = $client->invoke(new InvocationRequest(
                functionName: $name,
                invocationType: 'Event',
                payload: '{}'
            ));
            self::assertSame(202, $event->statusCode);
        });
    }

    public function testTagFunction(): void
    {
        $this->withFunction('tags', static function (LambdaClient $client, GetFunctionResponse $function): void {
            $arn = (string) $function->configuration?->functionArn;
            self::assertSame('created', $function->tags[self::TAG_KEY] ?? null);

            $client->tagResource(new TagResourceRequest(resource: $arn, tags: ['extra' => 'value']));
            $tags = self::listTags($client, $arn);
            self::assertSame('created', $tags[self::TAG_KEY] ?? null);
            self::assertSame('value', $tags['extra'] ?? null);

            $client->untagResource(new UntagResourceRequest(resource: $arn, tagKeys: ['extra']));
            self::assertArrayNotHasKey('extra', self::listTags($client, $arn));
        });
    }

    /**
     * Create a function, wait for it to be active, run the test, then delete
     * the function whatever the test did.
     *
     * @param callable(LambdaClient, GetFunctionResponse): void $test
     */
    private function withFunction(string $label, callable $test): void
    {
        $roleArn = \getenv('SMITHY_IT_LAMBDA_ROLE_ARN');
        if (!\is_string($roleArn) || $roleArn === '') {
            self::markTestSkipped('Set SMITHY_IT_LAMBDA_ROLE_ARN to a role Lambda can assume.');
        }

        $client = self::client();
        $name = self::functionName($label);
        try {
            $client->createFunction(new CreateFunctionRequest(
                functionName: $name,
                role: $roleArn,
                code: new FunctionCode(zipFile: LambdaZip::bytes()),
                runtime: LambdaZip::RUNTIME,
                handler: LambdaZip::HANDLER,
                timeout: 10,
                memorySize: 128,
                tags: [self::TAG_KEY => 'created']
            ));

            $active = $client->waitUntilFunctionActiveV2(new GetFunctionRequest(functionName: $name), 120);
            self::assertInstanceOf(GetFunctionResponse::class, $active->output);

            $test($client, $active->output);
        } finally {
            // Delete even when CreateFunction failed part way; a function
            // that was never created is not an error here.
            try {
                $client->deleteFunction(new DeleteFunctionRequest(functionName: $name));
            } catch (ResourceNotFoundException) {
            }
        }
    }

    /**
     * @return array<string, string>
     */
    private static function listTags(LambdaClient $client, string $arn): array
    {
        return $client->listTags(new ListTagsRequest(resource: $arn))->tags ?? [];
    }

    private static function functionName(string $label): string
    {
        return 'aws-sdk-php-v4-integ-' . $label . '-' . \bin2hex(\random_bytes(4));
    }

    private static function client(?RecordingHttpClient $http = null): LambdaClient
    {
        return new LambdaClient(new LambdaClientConfig(
            region: self::$region,
            httpClient: $http
        ));
    }
}
