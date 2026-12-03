<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Sqs;

use Aws\Services\Sqs\Exception\QueueDoesNotExistException;
use Aws\Services\Sqs\Exception\SqsException;
use Aws\Services\Sqs\Input\CreateQueueRequest;
use Aws\Services\Sqs\Input\ReceiveMessageRequest;
use Aws\Services\Sqs\Input\SendMessageRequest;
use Aws\Services\Sqs\SqsClient;
use Aws\Services\Sqs\SqsClientConfig;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Auth\Aws\AwsCredentials;

/**
 * Verify the generated SQS client against an in-memory HTTP client.
 *
 * Covers awsJson1_0 request serialization, response parsing, and the
 * awsQueryCompatible error path, which is on without any user setup.
 */
final class SqsClientTest extends TestCase
{
    private const QUEUE_URL = 'https://sqs.us-west-2.amazonaws.com/123456789012/my-queue';

    public function testCreateQueueSerializesAnAwsJson10Request(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"QueueUrl":"' . self::QUEUE_URL . '"}',
            200,
            ['content-type' => 'application/x-amz-json-1.0']
        );

        $result = $this->client($http)->createQueue(new CreateQueueRequest(
            queueName: 'my-queue',
            attributes: ['VisibilityTimeout' => '60']
        ));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame('sqs.us-west-2.amazonaws.com', $request->getUri()->getHost());
        self::assertSame(['application/x-amz-json-1.0'], $request->getHeader('content-type'));
        self::assertSame(['AmazonSQS.CreateQueue'], $request->getHeader('x-amz-target'));
        self::assertSame(
            ['QueueName' => 'my-queue', 'Attributes' => ['VisibilityTimeout' => '60']],
            \json_decode((string) $request->getBody(), true)
        );
        self::assertSame(self::QUEUE_URL, $result->queueUrl);
    }

    public function testSendMessageParsesTheResponse(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"MessageId":"msg-1","MD5OfMessageBody":"abc"}',
            200,
            ['content-type' => 'application/x-amz-json-1.0']
        );

        $result = $this->client($http)->sendMessage(new SendMessageRequest(
            queueUrl: self::QUEUE_URL,
            messageBody: 'hello'
        ));

        self::assertSame('msg-1', $result->messageId);
        self::assertSame('abc', $result->mD5OfMessageBody);
        self::assertSame(
            ['QueueUrl' => self::QUEUE_URL, 'MessageBody' => 'hello'],
            \json_decode((string) $this->lastRequest($http)->getBody(), true)
        );
    }

    public function testReceiveMessageParsesMessages(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"Messages":[{"MessageId":"msg-1","ReceiptHandle":"rh-1","Body":"hello"}]}',
            200,
            ['content-type' => 'application/x-amz-json-1.0']
        );

        $result = $this->client($http)->receiveMessage(new ReceiveMessageRequest(
            queueUrl: self::QUEUE_URL,
            maxNumberOfMessages: 1
        ));

        $messages = $result->messages ?? [];
        self::assertCount(1, $messages);
        self::assertSame('hello', $messages[0]->body);
        self::assertSame('rh-1', $messages[0]->receiptHandle);
    }

    public function testQueryErrorHeaderGivesTheLegacyErrorCode(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"__type":"com.amazonaws.sqs#QueueDoesNotExist","message":"The specified queue does not exist."}',
            400,
            [
                'content-type' => 'application/x-amz-json-1.0',
                'x-amzn-query-error' => 'AWS.SimpleQueueService.NonExistentQueue;Sender',
                'x-amzn-requestid' => 'req-1234',
            ]
        );

        try {
            $this->client($http)->receiveMessage(new ReceiveMessageRequest(queueUrl: self::QUEUE_URL));
            self::fail('Expected a QueueDoesNotExistException.');
        } catch (QueueDoesNotExistException $e) {
            self::assertSame('AWS.SimpleQueueService.NonExistentQueue', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(400, $e->getHttpStatusCode());
            self::assertSame('The specified queue does not exist.', $e->getMessage());
        }
    }

    public function testUnmodeledQueryErrorHeaderGivesTheLegacyErrorCode(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"__type":"com.amazon.coral.service#SomethingNew","message":"nope"}',
            400,
            [
                'content-type' => 'application/x-amz-json-1.0',
                'x-amzn-query-error' => 'AWS.SimpleQueueService.SomethingNew;Sender',
            ]
        );

        try {
            $this->client($http)->receiveMessage(new ReceiveMessageRequest(queueUrl: self::QUEUE_URL));
            self::fail('Expected an SqsException.');
        } catch (SqsException $e) {
            self::assertSame('AWS.SimpleQueueService.SomethingNew', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    public function testErrorWithoutTheQueryHeaderKeepsTheJsonErrorCode(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"__type":"com.amazonaws.sqs#QueueDoesNotExist","message":"gone"}',
            400,
            ['content-type' => 'application/x-amz-json-1.0']
        );

        try {
            $this->client($http)->receiveMessage(new ReceiveMessageRequest(queueUrl: self::QUEUE_URL));
            self::fail('Expected a QueueDoesNotExistException.');
        } catch (QueueDoesNotExistException $e) {
            self::assertSame('QueueDoesNotExist', $e->getAwsErrorCode());
        }
    }

    private function client(MockHttpClient $http): SqsClient
    {
        return TemporaryAwsEnvironment::run(
            static fn(): SqsClient => new SqsClient(new SqsClientConfig(
                region: 'us-west-2',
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
}
