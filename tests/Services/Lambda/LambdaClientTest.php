<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\Lambda;

use Aws\Services\Lambda\Exception\LambdaException;
use Aws\Services\Lambda\Exception\ResourceNotFoundException;
use Aws\Services\Lambda\Input\CreateFunctionRequest;
use Aws\Services\Lambda\Input\GetFunctionRequest;
use Aws\Services\Lambda\Input\InvocationRequest;
use Aws\Services\Lambda\Input\ListFunctionsRequest;
use Aws\Services\Lambda\Input\ListTagsRequest;
use Aws\Services\Lambda\LambdaClient;
use Aws\Services\Lambda\LambdaClientConfig;
use Aws\Services\Lambda\Shape\FunctionCode;
use Aws\Services\Lambda\Shape\InvocationType;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Http\Message\Stream;

/**
 * Verify the generated Lambda client against an in-memory HTTP client.
 *
 * Covers restJson1 request binding, the Invoke operation (blob payload,
 * invocation types, FunctionError and LogResult headers), pagination, modeled
 * error mapping, SigV4 signing, and endpoint selection.
 */
final class LambdaClientTest extends TestCase
{
    private const FUNCTION_ARN = 'arn:aws:lambda:us-west-2:123456789012:function:my-function';

    public function testInvokeSendsThePayloadAsTheRequestBody(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"echo":true}', 200, ['x-amz-executed-version' => '$LATEST']);

        $result = $this->client($http)->invoke(new InvocationRequest(
            functionName: 'my-function',
            logType: 'Tail',
            clientContext: 'e30=',
            payload: '{"hello":"world"}'
        ));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/2015-03-31/functions/my-function/invocations', $request->getUri()->getPath());
        self::assertSame('{"hello":"world"}', (string) $request->getBody());
        self::assertSame('Tail', $request->getHeaderLine('x-amz-log-type'));
        self::assertSame('e30=', $request->getHeaderLine('x-amz-client-context'));
        self::assertSame(200, $result->statusCode);
        self::assertSame('{"echo":true}', (string) $result->payload);
        self::assertSame('$LATEST', $result->executedVersion);
        self::assertNull($result->functionError);
    }

    public function testInvokeAcceptsAStreamPayloadAndQualifier(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{}');

        $this->client($http)->invoke(new InvocationRequest(
            functionName: 'my-function',
            payload: Stream::create('{"streamed":1}'),
            qualifier: 'prod'
        ));

        $request = $this->lastRequest($http);
        self::assertSame('{"streamed":1}', (string) $request->getBody());
        self::assertSame(['Qualifier' => 'prod'], $this->query($request));
    }

    public function testInvokeReturnsTheFunctionErrorAndLogResultHeaders(): void
    {
        $log = \base64_encode("START RequestId: abc\nEND RequestId: abc\n");
        $http = new MockHttpClient();
        $http->willReturn(
            '{"errorMessage":"boom","errorType":"ValueError"}',
            200,
            ['x-amz-function-error' => 'Unhandled', 'x-amz-log-result' => $log]
        );

        $result = $this->client($http)->invoke(new InvocationRequest(functionName: 'my-function', logType: 'Tail'));

        self::assertSame(200, $result->statusCode);
        self::assertSame('Unhandled', $result->functionError);
        self::assertSame($log, $result->logResult);
        self::assertSame("START RequestId: abc\nEND RequestId: abc\n", \base64_decode((string) $result->logResult, true));
        self::assertSame('{"errorMessage":"boom","errorType":"ValueError"}', (string) $result->payload);
    }

    public function testInvokeEventReturnsAcceptedWithNoPayload(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('', 202);

        $result = $this->client($http)->invoke(new InvocationRequest(
            functionName: 'my-function',
            invocationType: InvocationType::event(),
            payload: '{}'
        ));

        self::assertSame('Event', $this->lastRequest($http)->getHeaderLine('x-amz-invocation-type'));
        self::assertSame(202, $result->statusCode);
        self::assertSame('', (string) $result->payload);
    }

    public function testInvokeDryRunReturnsNoContent(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('', 204);

        $result = $this->client($http)->invoke(new InvocationRequest(
            functionName: 'my-function',
            invocationType: 'DryRun'
        ));

        self::assertSame('DryRun', $this->lastRequest($http)->getHeaderLine('x-amz-invocation-type'));
        self::assertSame(204, $result->statusCode);
    }

    public function testGetFunctionBindsPathAndQualifier(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"Configuration":{"FunctionName":"my-function","FunctionArn":"' . self::FUNCTION_ARN . '",'
            . '"Runtime":"python3.12","State":"Active","MemorySize":128},"Tags":{"team":"sdk"}}'
        );

        $result = $this->client($http)->getFunction(new GetFunctionRequest(
            functionName: 'my-function',
            qualifier: '1'
        ));

        $request = $this->lastRequest($http);
        self::assertSame('GET', $request->getMethod());
        self::assertSame('/2015-03-31/functions/my-function', $request->getUri()->getPath());
        self::assertSame(['Qualifier' => '1'], $this->query($request));
        $configuration = $result->configuration;
        self::assertNotNull($configuration);
        self::assertSame('my-function', $configuration->functionName);
        self::assertSame(self::FUNCTION_ARN, $configuration->functionArn);
        self::assertSame('python3.12', $configuration->runtime?->value);
        self::assertSame('Active', $configuration->state?->value);
        self::assertSame(128, $configuration->memorySize);
        self::assertSame(['team' => 'sdk'], $result->tags);
    }

    public function testCreateFunctionSerializesAJsonBody(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"FunctionName":"my-function","Runtime":"python3.12"}', 201);

        $this->client($http)->createFunction(new CreateFunctionRequest(
            functionName: 'my-function',
            role: 'arn:aws:iam::123456789012:role/test',
            code: new FunctionCode(zipFile: 'zip-bytes'),
            runtime: 'python3.12',
            handler: 'index.handler',
            timeout: 10,
            tags: ['team' => 'sdk']
        ));

        $request = $this->lastRequest($http);
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/2015-03-31/functions', $request->getUri()->getPath());
        $body = \json_decode((string) $request->getBody(), true);
        self::assertIsArray($body);
        self::assertSame('my-function', $body['FunctionName']);
        self::assertSame('arn:aws:iam::123456789012:role/test', $body['Role']);
        self::assertSame('python3.12', $body['Runtime']);
        self::assertSame('index.handler', $body['Handler']);
        self::assertSame(10, $body['Timeout']);
        self::assertSame(['team' => 'sdk'], $body['Tags']);
        self::assertSame(\base64_encode('zip-bytes'), $body['Code']['ZipFile']);
    }

    public function testListTagsEncodesTheArnInThePath(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"Tags":{"team":"sdk"}}');

        $result = $this->client($http)->listTags(new ListTagsRequest(resource: self::FUNCTION_ARN));

        self::assertSame('GET', $this->lastRequest($http)->getMethod());
        self::assertStringEndsWith(
            '/2017-03-31/tags/arn%3Aaws%3Alambda%3Aus-west-2%3A123456789012%3Afunction%3Amy-function',
            $this->lastRequest($http)->getUri()->getPath()
        );
        self::assertSame(['team' => 'sdk'], $result->tags);
    }

    public function testListFunctionsPaginatedFollowsNextMarker(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"Functions":[{"FunctionName":"one"}],"NextMarker":"page-2"}');
        $http->willReturn('{"Functions":[{"FunctionName":"two"}]}');

        $names = [];
        foreach ($this->client($http)->listFunctionsPaginated(new ListFunctionsRequest(maxItems: 1)) as $page) {
            foreach ($page->functions ?? [] as $function) {
                $names[] = $function->functionName;
            }
        }

        self::assertSame(['one', 'two'], $names);
        $requests = $http->getSentRequests();
        self::assertCount(2, $requests);
        self::assertSame('/2015-03-31/functions', $requests[0]->getUri()->getPath());
        self::assertSame(['MaxItems' => '1'], $this->query($requests[0]));
        self::assertSame(['Marker' => 'page-2', 'MaxItems' => '1'], $this->query($requests[1]));
    }

    public function testRequestsAreSignedForTheLambdaService(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"Functions":[]}');

        $this->client($http)->listFunctions();

        $authorization = $this->lastRequest($http)->getHeaderLine('authorization');
        self::assertStringStartsWith('AWS4-HMAC-SHA256 Credential=AKID/', $authorization);
        self::assertStringContainsString('/us-west-2/lambda/aws4_request', $authorization);
    }

    public function testModeledErrorMapsToATypedException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '{"Type":"User","Message":"Function not found: ' . self::FUNCTION_ARN . '"}',
            404,
            ['x-amzn-errortype' => 'ResourceNotFoundException', 'x-amzn-requestid' => 'req-1234']
        );

        try {
            $this->client($http)->invoke(new InvocationRequest(functionName: 'missing', payload: '{}'));
            self::fail('Expected a ResourceNotFoundException.');
        } catch (ResourceNotFoundException $e) {
            self::assertSame('ResourceNotFoundException', $e->getAwsErrorCode());
            self::assertSame('req-1234', $e->getAwsRequestId());
            self::assertSame(404, $e->getHttpStatusCode());
        }
    }

    public function testUnmodeledErrorMapsToTheBaseException(): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"Message":"boom"}', 400, ['x-amzn-errortype' => 'SomethingNew']);

        try {
            $this->client($http)->getFunction(new GetFunctionRequest(functionName: 'my-function'));
            self::fail('Expected a LambdaException.');
        } catch (LambdaException $e) {
            self::assertNotInstanceOf(ResourceNotFoundException::class, $e);
            self::assertSame('SomethingNew', $e->getAwsErrorCode());
            self::assertSame(400, $e->getHttpStatusCode());
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function endpointProvider(): iterable
    {
        yield 'us-west-2' => ['us-west-2', 'lambda.us-west-2.amazonaws.com'];
        yield 'eu-west-1' => ['eu-west-1', 'lambda.eu-west-1.amazonaws.com'];
        yield 'cn-north-1' => ['cn-north-1', 'lambda.cn-north-1.amazonaws.com.cn'];
    }

    #[DataProvider('endpointProvider')]
    public function testEndpointSelection(string $region, string $host): void
    {
        $http = new MockHttpClient();
        $http->willReturn('{"Functions":[]}');

        $this->client($http, $region)->listFunctions();

        self::assertSame($host, $this->lastRequest($http)->getUri()->getHost());
    }

    private function client(MockHttpClient $http, string $region = 'us-west-2'): LambdaClient
    {
        return TemporaryAwsEnvironment::run(
            static fn(): LambdaClient => new LambdaClient(new LambdaClientConfig(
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
     * Decode the query string, sorted by name.
     *
     * @return array<string, string>
     */
    private function query(RequestInterface $request): array
    {
        \parse_str($request->getUri()->getQuery(), $fields);
        $query = [];
        foreach ($fields as $name => $value) {
            $query[(string) $name] = \is_string($value) ? $value : '';
        }
        \ksort($query);

        return $query;
    }
}
