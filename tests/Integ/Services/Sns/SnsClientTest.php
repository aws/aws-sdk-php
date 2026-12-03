<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\Sns;

use Aws\Services\Sns\Exception\NotFoundException;
use Aws\Services\Sns\Input\CreateTopicInput;
use Aws\Services\Sns\Input\DeleteTopicInput;
use Aws\Services\Sns\Input\GetTopicAttributesInput;
use Aws\Services\Sns\Input\ListTopicsInput;
use Aws\Services\Sns\Input\PublishInput;
use Aws\Services\Sns\Shape\MessageAttributeValue;
use Aws\Services\Sns\Shape\Tag;
use Aws\Services\Sns\SnsClient;
use Aws\Services\Sns\SnsClientConfig;
use Aws\Services\Sts\StsClient;
use Aws\Services\Sts\StsClientConfig;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use PHPUnit\Framework\TestCase;

/**
 * Run the SNS client against real SNS.
 *
 * Uses the default credential chain and `AWS_REGION` (default us-west-2).
 * Every test is skipped when no credentials are found.
 *
 * Each test that creates a topic deletes it in a `finally` block, so a
 * failed test leaves nothing behind. Publishing goes to a topic with no
 * subscriptions, so no message is delivered anywhere.
 */
final class SnsClientTest extends TestCase
{
    private static string $region;

    public static function setUpBeforeClass(): void
    {
        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for SNS integration tests: ' . $missing);
        }

        self::$region = IntegEnvironment::region();
    }

    public function testCreateListPublishAndDeleteATopic(): void
    {
        $http = new RecordingHttpClient();
        $client = self::client($http);
        $name = self::topicName();
        $topicArn = null;

        try {
            $topicArn = $client->createTopic(new CreateTopicInput(
                name: $name,
                attributes: ['DisplayName' => 'v4 integ'],
                tags: [new Tag(key: 'aws-sdk-php-v4-integ', value: 'true')]
            ))->topicArn;
            self::assertIsString($topicArn);
            self::assertStringEndsWith(':' . $name, $topicArn);
            self::assertSame('sns.' . self::$region . '.amazonaws.com', $http->lastHost());

            $attributes = $client->getTopicAttributes(new GetTopicAttributesInput(topicArn: $topicArn))->attributes;
            self::assertSame($topicArn, $attributes['TopicArn'] ?? null);
            self::assertSame('v4 integ', $attributes['DisplayName'] ?? null);

            self::assertContains($topicArn, self::listTopicArns($client));

            $messageId = $client->publish(new PublishInput(
                message: 'hello from the v4 integration tests',
                topicArn: $topicArn,
                subject: 'v4 integ',
                messageAttributes: [
                    'color' => new MessageAttributeValue(dataType: 'String', stringValue: 'blue'),
                ]
            ))->messageId;
            self::assertNotSame('', (string) $messageId);
        } finally {
            if ($topicArn !== null) {
                $client->deleteTopic(new DeleteTopicInput(topicArn: $topicArn));
            }
        }
    }

    public function testMissingTopicRaisesNotFound(): void
    {
        $topicArn = 'arn:aws:sns:' . self::$region . ':' . self::accountId() . ':' . self::topicName();

        try {
            self::client()->getTopicAttributes(new GetTopicAttributesInput(topicArn: $topicArn));
            self::fail('GetTopicAttributes for a missing topic should fail.');
        } catch (NotFoundException $e) {
            self::assertSame('NotFound', $e->getAwsErrorCode());
            self::assertSame(404, $e->getHttpStatusCode());
            self::assertNotSame('', (string) $e->getAwsRequestId());
        }
    }

    /**
     * @return list<string>
     */
    private static function listTopicArns(SnsClient $client): array
    {
        $arns = [];
        foreach ($client->listTopicsPaginated(new ListTopicsInput()) as $page) {
            foreach ($page->topics ?? [] as $topic) {
                $arns[] = (string) $topic->topicArn;
            }
        }

        return $arns;
    }

    private static function accountId(): string
    {
        $account = (new StsClient(new StsClientConfig(region: self::$region)))->getCallerIdentity()->account;
        self::assertIsString($account);

        return $account;
    }

    private static function topicName(): string
    {
        return 'aws-sdk-php-v4-integ-' . \bin2hex(\random_bytes(4));
    }

    private static function client(?RecordingHttpClient $http = null): SnsClient
    {
        return new SnsClient(new SnsClientConfig(
            region: self::$region,
            httpClient: $http
        ));
    }
}
