<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\Sqs;

use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Input\CreateQueueRequest;
use Aws\Services\Sqs\Input\DeleteMessageRequest;
use Aws\Services\Sqs\Input\DeleteQueueRequest;
use Aws\Services\Sqs\Input\GetQueueUrlRequest;
use Aws\Services\Sqs\Input\ReceiveMessageRequest;
use Aws\Services\Sqs\Input\SendMessageRequest;
use Aws\Services\Sqs\SqsClient;
use Aws\Services\Sqs\SqsClientConfig;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Run the SQS client against real SQS.
 *
 * Uses the default credential chain and `AWS_REGION` (default us-west-2).
 * Every test is skipped when no credentials are found.
 *
 * Each test that creates a queue deletes it in a `finally` block, so a
 * failed test leaves nothing behind. Queue names are unique per test.
 */
final class SqsClientTest extends TestCase
{
    private static string $region;

    public static function setUpBeforeClass(): void
    {
        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for SQS integration tests: ' . $missing);
        }

        self::$region = IntegEnvironment::region();
    }

    public function testCreateSendReceiveAndDeleteAMessage(): void
    {
        $http = new RecordingHttpClient();
        $client = self::client($http);
        $queueUrl = null;

        try {
            $queueUrl = $client->createQueue(new CreateQueueRequest(
                queueName: self::queueName(),
                tags: ['aws-sdk-php-v4-integ' => 'true']
            ))->queueUrl;
            self::assertIsString($queueUrl);
            self::assertSame('sqs.' . self::$region . '.amazonaws.com', $http->lastHost());

            $sent = $client->sendMessage(new SendMessageRequest(
                queueUrl: $queueUrl,
                messageBody: 'hello from the v4 integration tests'
            ));
            self::assertNotSame('', (string) $sent->messageId);

            $received = null;
            for ($attempt = 0; $attempt < 5 && $received === null; $attempt++) {
                $messages = $client->receiveMessage(new ReceiveMessageRequest(
                    queueUrl: $queueUrl,
                    maxNumberOfMessages: 1,
                    waitTimeSeconds: 5
                ))->messages ?? [];
                $received = $messages[0] ?? null;
            }

            self::assertNotNull($received);
            self::assertSame($sent->messageId, $received->messageId);
            self::assertSame('hello from the v4 integration tests', $received->body);
            self::assertIsString($received->receiptHandle);

            $client->deleteMessage(new DeleteMessageRequest(
                queueUrl: $queueUrl,
                receiptHandle: $received->receiptHandle
            ));
        } finally {
            if ($queueUrl !== null) {
                $client->deleteQueue(new DeleteQueueRequest(queueUrl: $queueUrl));
            }
        }
    }

    public function testMissingQueueRaisesTheLegacyQueryErrorCode(): void
    {
        try {
            self::client()->getQueueUrl(new GetQueueUrlRequest(queueName: self::queueName()));
            self::fail('GetQueueUrl for a missing queue should fail.');
        } catch (QueueDoesNotExistException $e) {
            self::assertSame('AWS.SimpleQueueService.NonExistentQueue', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
        }
    }

    private static function queueName(): string
    {
        return 'aws-sdk-php-v4-integ-' . \bin2hex(\random_bytes(4));
    }

    private static function client(?RecordingHttpClient $http = null): SqsClient
    {
        return new SqsClient(new SqsClientConfig(
            region: self::$region,
            httpClient: $http
        ));
    }
}
