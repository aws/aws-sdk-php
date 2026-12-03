<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Sns;

use Aws\Services\Sns\Exception\NotFoundException;
use Aws\Services\Sns\Exception\SnsException;
use Aws\Services\Sns\Input\CreateTopicInput;
use Aws\Services\Sns\Input\GetTopicAttributesInput;
use Aws\Services\Sns\Input\ListTopicsInput;
use Aws\Services\Sns\Input\PublishInput;
use Aws\Services\Sns\Shape\MessageAttributeValue;
use Aws\Services\Sns\Shape\Tag;
use Aws\Services\Sns\SnsClient;
use Aws\Services\Sns\SnsClientConfig;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Auth\Aws\AwsCredentials;

/**
 * Verify the generated SNS client against an in-memory HTTP client.
 *
 * Covers awsQuery request serialization (Action and Version, `entry.N`
 * maps, `member.N` lists), `<...Result>` and `<ResponseMetadata>` response
 * unwrapping, the `<ErrorResponse>` error body, pagination, SigV4 signing,
 * and endpoint selection.
 */
final class SnsClientTest extends TestCase
{
    private const NS = 'http://sns.amazonaws.com/doc/2010-03-31/';
    private const TOPIC_ARN = 'arn:aws:sns:us-west-2:123456789012:my-topic';

    public function testCreateTopicSerializesMapsAndListsAsForm(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->response(
            'CreateTopic',
            '<TopicArn>' . self::TOPIC_ARN . '</TopicArn>'
        ));

        $result = $this->client($http)->createTopic(new CreateTopicInput(
            name: 'my-topic',
            attributes: ['DisplayName' => 'Mine', 'FifoTopic' => 'false'],
            tags: [new Tag(key: 'team', value: 'sdk'), new Tag(key: 'env', value: 'test')]
        ));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/', $request->getUri()->getPath());
        self::assertSame(['application/x-www-form-urlencoded'], $request->getHeader('content-type'));
        self::assertSame(
            [
                'Action' => 'CreateTopic',
                'Version' => '2010-03-31',
                'Name' => 'my-topic',
                'Attributes.entry.1.key' => 'DisplayName',
                'Attributes.entry.1.value' => 'Mine',
                'Attributes.entry.2.key' => 'FifoTopic',
                'Attributes.entry.2.value' => 'false',
                'Tags.member.1.Key' => 'team',
                'Tags.member.1.Value' => 'sdk',
                'Tags.member.2.Key' => 'env',
                'Tags.member.2.Value' => 'test',
            ],
            $this->form($request)
        );
        self::assertSame(self::TOPIC_ARN, $result->topicArn);
    }

    public function testPublishSerializesMessageAttributesWithNameAndValue(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->response('Publish', '<MessageId>msg-1</MessageId>'));

        $result = $this->client($http)->publish(new PublishInput(
            message: 'hello world',
            topicArn: self::TOPIC_ARN,
            subject: 'greeting',
            messageAttributes: [
                'color' => new MessageAttributeValue(dataType: 'String', stringValue: 'blue'),
            ]
        ));

        self::assertSame(
            [
                'Action' => 'Publish',
                'Version' => '2010-03-31',
                'Message' => 'hello world',
                'TopicArn' => self::TOPIC_ARN,
                'Subject' => 'greeting',
                'MessageAttributes.entry.1.Name' => 'color',
                'MessageAttributes.entry.1.Value.DataType' => 'String',
                'MessageAttributes.entry.1.Value.StringValue' => 'blue',
            ],
            $this->form($this->lastRequest($http))
        );
        self::assertSame('msg-1', $result->messageId);
    }

    public function testResponseMapParsesFromEntryElements(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->response(
            'GetTopicAttributes',
            '<Attributes>'
            . '<entry><key>TopicArn</key><value>' . self::TOPIC_ARN . '</value></entry>'
            . '<entry><key>DisplayName</key><value>Mine</value></entry>'
            . '</Attributes>'
        ));

        $result = $this->client($http)->getTopicAttributes(new GetTopicAttributesInput(topicArn: self::TOPIC_ARN));

        self::assertSame(
            ['Action' => 'GetTopicAttributes', 'Version' => '2010-03-31', 'TopicArn' => self::TOPIC_ARN],
            $this->form($this->lastRequest($http))
        );
        self::assertSame(['TopicArn' => self::TOPIC_ARN, 'DisplayName' => 'Mine'], $result->attributes);
    }

    public function testListTopicsPaginatedFollowsNextToken(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->topicsXml('arn:aws:sns:us-west-2:123456789012:one', 'page-2'));
        $http->willReturn($this->topicsXml('arn:aws:sns:us-west-2:123456789012:two', null));

        $arns = [];
        foreach ($this->client($http)->listTopicsPaginated(new ListTopicsInput()) as $page) {
            foreach ($page->topics ?? [] as $topic) {
                $arns[] = $topic->topicArn;
            }
        }

        self::assertSame(
            ['arn:aws:sns:us-west-2:123456789012:one', 'arn:aws:sns:us-west-2:123456789012:two'],
            $arns
        );
        $requests = $http->getSentRequests();
        self::assertCount(2, $requests);
        self::assertSame(['Action' => 'ListTopics', 'Version' => '2010-03-31'], $this->form($requests[0]));
        self::assertSame('page-2', $this->form($requests[1])['NextToken'] ?? null);
    }

    public function testModeledErrorCodeMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->errorXml('NotFound', 'Topic does not exist'), 404);

        try {
            $this->client($http)->getTopicAttributes(new GetTopicAttributesInput(topicArn: self::TOPIC_ARN));
            self::fail('Expected a NotFoundException.');
        } catch (NotFoundException $e) {
            self::assertSame('NotFound', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(404, $e->getHttpStatusCode());
            self::assertSame('Topic does not exist', $e->getMessage());
        }
    }

    public function testUnmodeledErrorCodeMapsToTheServiceException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->errorXml('SomethingNew', 'boom'), 400);

        try {
            $this->client($http)->listTopics();
            self::fail('Expected an SnsException.');
        } catch (SnsException $e) {
            self::assertNotInstanceOf(NotFoundException::class, $e);
            self::assertSame('SomethingNew', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    public function testRequestIsSignedForSns(): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->topicsXml(self::TOPIC_ARN, null));

        $this->client($http)->listTopics();

        $authorization = $this->lastRequest($http)->getHeaderLine('authorization');
        self::assertStringStartsWith('AWS4-HMAC-SHA256 Credential=AKID/', $authorization);
        self::assertStringContainsString('/us-west-2/sns/aws4_request', $authorization);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function endpointProvider(): iterable
    {
        yield 'us-west-2' => ['us-west-2', 'sns.us-west-2.amazonaws.com'];
        yield 'eu-west-1' => ['eu-west-1', 'sns.eu-west-1.amazonaws.com'];
        yield 'cn-north-1' => ['cn-north-1', 'sns.cn-north-1.amazonaws.com.cn'];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(string $region, string $host): void
    {
        $http = new MockHttpClient();
        $http->willReturn($this->topicsXml(self::TOPIC_ARN, null));

        $this->client($http, $region)->listTopics();

        self::assertSame($host, $this->lastRequest($http)->getUri()->getHost());
    }

    private function client(MockHttpClient $http, string $region = 'us-west-2'): SnsClient
    {
        return TemporaryAwsEnvironment::run(
            static fn(): SnsClient => new SnsClient(new SnsClientConfig(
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

    private function response(string $operation, string $result): string
    {
        return '<' . $operation . 'Response xmlns="' . self::NS . '">'
            . '<' . $operation . 'Result>' . $result . '</' . $operation . 'Result>'
            . '<ResponseMetadata><RequestId>req-1234</RequestId></ResponseMetadata>'
            . '</' . $operation . 'Response>';
    }

    private function topicsXml(string $topicArn, ?string $nextToken): string
    {
        return $this->response(
            'ListTopics',
            '<Topics><member><TopicArn>' . $topicArn . '</TopicArn></member></Topics>'
            . ($nextToken === null ? '' : '<NextToken>' . $nextToken . '</NextToken>')
        );
    }

    private function errorXml(string $code, string $message): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<ErrorResponse xmlns="' . self::NS . '"><Error><Type>Sender</Type>'
            . '<Code>' . $code . '</Code><Message>' . $message . '</Message></Error>'
            . '<RequestId>req-1234</RequestId></ErrorResponse>';
    }
}
