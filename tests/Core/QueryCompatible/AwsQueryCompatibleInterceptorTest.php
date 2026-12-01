<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\QueryCompatible;

use Aws\Core\Client\AwsDynamicClient;
use Aws\Core\QueryCompatible\AwsQueryCompatibleInterceptor;
use Aws\Tests\Core\QueryCompatible\Utils\QueryCompatibleTestModel;
use PHPUnit\Framework\Attributes\{
    CoversClass,
    DataProvider
};
use PHPUnit\Framework\TestCase;
use Smithy\Client\Dynamic\DynamicOperation;
use Smithy\Client\Interceptor\{
    OutputContext,
    RequestContext
};
use Smithy\Core\Exception\{
    ApiException,
    ErrorFault
};
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Http\Message\{
    HttpTransportRequest,
    HttpTransportResponse,
    Request,
    Response
};
use Smithy\Protocol\Aws\AwsErrorInterface;

/**
 * Verify the query-compatible request header and error metadata.
 */
#[CoversClass(AwsQueryCompatibleInterceptor::class)]
final class AwsQueryCompatibleInterceptorTest extends TestCase
{
    private const MODELED_BODY = '{"__type":"example#QueueDoesNotExist",'
        . '"message":"Some user-visible message"}';

    private const UNMODELED_BODY = '{"__type":"example#InternalFailure",'
        . '"message":"Something failed"}';

    private AwsDynamicClient $client;

    protected function setUp(): void
    {
        $this->client = QueryCompatibleTestModel::client();
    }

    public function testAddsTheQueryModeHeaderBeforeSigning(): void
    {
        $operation = $this->operation();
        $request = AwsQueryCompatibleInterceptor::instance()
            ->modifyBeforeSigning(new RequestContext(
                $operation,
                $operation->createInputFromValue([]),
                $this->client->getConfig(),
                new HttpTransportRequest(new Request('POST', '/'))
            ));

        self::assertSame(
            'true',
            HttpTransportRequest::expect($request)->request
                ->getHeaderLine('x-amzn-query-mode')
        );
    }

    /**
     * @param array<string, string> $headers
     */
    #[DataProvider('errorCases')]
    public function testAppliesTheQueryErrorHeader(
        int $status,
        array $headers,
        string $body,
        bool $modeled,
        string $code,
        ErrorFault $fault
    ): void
    {
        $error = $this->complete(new Response($status, $headers, $body));

        self::assertSame($modeled, $error instanceof SerializableStructInterface);
        self::assertSame($code, $error->getAwsErrorCode());
        self::assertSame($fault, $error->fault);
        self::assertSame($status, $error->getHttpStatusCode());
    }

    /**
     * @return iterable<string, array{
     *     int,
     *     array<string, string>,
     *     string,
     *     bool,
     *     string,
     *     ErrorFault
     * }>
     */
    public static function errorCases(): iterable
    {
        $query = static fn(string $value): array => [
            'x-amzn-query-error' => $value
        ];

        yield 'code from the header' => [
            400,
            $query('AWS.SimpleQueueService.NonExistentQueue;Sender'),
            self::MODELED_BODY,
            true,
            'AWS.SimpleQueueService.NonExistentQueue',
            ErrorFault::Client
        ];
        yield 'missing header keeps the error type' => [
            400,
            [],
            self::MODELED_BODY,
            true,
            'QueueDoesNotExist',
            ErrorFault::Client
        ];
        yield 'Sender type sets a client fault' => [
            500,
            $query('AWS.Queue.Failure;Sender'),
            self::UNMODELED_BODY,
            false,
            'AWS.Queue.Failure',
            ErrorFault::Client
        ];
        yield 'Receiver type sets a server fault' => [
            400,
            $query('AWS.Queue.Failure;Receiver'),
            self::UNMODELED_BODY,
            false,
            'AWS.Queue.Failure',
            ErrorFault::Server
        ];
        yield 'other type keeps the status fault' => [
            400,
            $query('AWS.Queue.Failure;Other'),
            self::UNMODELED_BODY,
            false,
            'AWS.Queue.Failure',
            ErrorFault::Client
        ];
        yield 'value without a separator is ignored' => [
            400,
            $query('AWS.Queue.Failure'),
            self::UNMODELED_BODY,
            false,
            'InternalFailure',
            ErrorFault::Client
        ];
        yield 'empty code is ignored' => [
            500,
            $query(';Sender'),
            self::UNMODELED_BODY,
            false,
            'InternalFailure',
            ErrorFault::Server
        ];
        yield 'empty type is ignored' => [
            400,
            $query('AWS.Queue.Failure;'),
            self::UNMODELED_BODY,
            false,
            'InternalFailure',
            ErrorFault::Client
        ];
        yield 'three parts are ignored' => [
            400,
            $query('AWS.Queue.Failure;Sender;Extra'),
            self::UNMODELED_BODY,
            false,
            'InternalFailure',
            ErrorFault::Client
        ];
    }

    public function testFaultChangeKeepsTheErrorMetadata(): void
    {
        $response = new Response(
            500,
            [
                'x-amzn-query-error' => 'AWS.Queue.Failure;Sender',
                'x-amzn-requestid' => 'req-1',
                'x-amz-retry-after' => '1500'
            ],
            self::UNMODELED_BODY
        );
        $original = $this->deserialize($response);
        $error = $this->complete($response);

        self::assertSame($original::class, $error::class);
        self::assertSame('Something failed', $error->getMessage());
        self::assertSame('req-1', $error->getAwsRequestId());
        self::assertSame(1.5, $error->getRetryAfter());
        self::assertSame($original->getPrevious(), $error->getPrevious());
    }

    public function testReturnsOutputWhenThereIsNoError(): void
    {
        $operation = $this->operation();
        $output = $operation->createOutput([]);

        self::assertSame(
            $output,
            AwsQueryCompatibleInterceptor::instance()
                ->modifyBeforeAttemptCompletion(
                    new OutputContext(
                        $operation,
                        $operation->createInputFromValue([]),
                        $this->client->getConfig(),
                        null,
                        new HttpTransportResponse(new Response(200, [], '{}')),
                        $output
                    ),
                    null
                )
        );
    }

    public function testRethrowsOtherErrorsUnchanged(): void
    {
        $operation = $this->operation();
        $failure = new \RuntimeException('Transport failed.');

        try {
            AwsQueryCompatibleInterceptor::instance()
                ->modifyBeforeAttemptCompletion(
                    new OutputContext(
                        $operation,
                        $operation->createInputFromValue([]),
                        $this->client->getConfig(),
                        null,
                        new HttpTransportResponse(new Response(
                            400,
                            ['x-amzn-query-error' => 'Code;Sender'],
                            ''
                        )),
                        null
                    ),
                    $failure
                );
        } catch (\RuntimeException $error) {
            self::assertSame($failure, $error);

            return;
        }

        self::fail('Expected the hook to rethrow the error.');
    }

    private function operation(): DynamicOperation
    {
        return $this->client->getOperation('GetQueueUrl')
            ?? throw new \LogicException('Missing GetQueueUrl operation.');
    }

    /**
     * Deserialize `$response` with the client protocol and return its error.
     */
    private function deserialize(
        Response $response
    ): AwsErrorInterface&ApiException
    {
        try {
            $this->client->getConfig()->getProtocol()->deserializeResponse(
                $this->operation(),
                new HttpTransportResponse($response)
            );
        } catch (ApiException $error) {
            self::assertInstanceOf(AwsErrorInterface::class, $error);

            return $error;
        }

        self::fail('Expected an error response.');
    }

    /**
     * Deserialize `$response` and run the attempt completion hook on its
     * error.
     */
    private function complete(
        Response $response
    ): AwsErrorInterface&ApiException
    {
        $operation = $this->operation();
        $error = $this->deserialize($response);

        try {
            AwsQueryCompatibleInterceptor::instance()
                ->modifyBeforeAttemptCompletion(
                    new OutputContext(
                        $operation,
                        $operation->createInputFromValue([]),
                        $this->client->getConfig(),
                        null,
                        new HttpTransportResponse($response),
                        null
                    ),
                    $error
                );
        } catch (ApiException $completed) {
            self::assertInstanceOf(AwsErrorInterface::class, $completed);

            return $completed;
        }

        self::fail('Expected the hook to rethrow the error.');
    }
}
