<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Services\S3;

use Aws\Core\Checksum\RequestChecksumCalculation;
use Aws\Services\S3\Exception\S3Exception;
use Aws\Services\S3\Input\CopyObjectRequest;
use Aws\Services\S3\Input\HeadObjectRequest;
use Aws\Services\S3\Input\PutObjectRequest;
use Aws\Services\S3\S3Client;
use Aws\Services\S3\S3ClientConfig;
use Aws\Services\S3\Shape\ChecksumAlgorithm;
use Aws\Tests\Utils\Http\MockHttpClient;
use Aws\Tests\Utils\TemporaryAwsEnvironment;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Smithy\Auth\Aws\AwsCredentials;
use Smithy\Client\Retry\StandardRetryStrategy;

/**
 * Verify default request checksums and error request IDs on the generated
 * S3 client.
 *
 * With the default configuration a string body is hashed up front, so the
 * checksum travels as a header (not as an `aws-chunked` trailer). Every S3
 * error, retried or not, carries the request ID and the extended request ID.
 */
final class S3ClientTest extends TestCase
{
    private const BODY = 'hello checksum';

    /** Request ID headers S3 sends on every response. */
    private const ERROR_HEADERS = [
        'x-amz-request-id' => 'req-1',
        'x-amz-id-2' => 'host-1'
    ];

    public function testPutObjectSendsCrc32ByDefault(): void
    {
        $request = $this->putObject();

        self::assertSame(
            [\base64_encode(\pack('N', \crc32(self::BODY)))],
            $request->getHeader('x-amz-checksum-crc32')
        );
        self::assertSame(['CRC32'], $request->getHeader('x-amz-sdk-checksum-algorithm'));
        self::assertSame([], $request->getHeader('x-amz-trailer'));
    }

    public function testPutObjectSendsNoChecksumWhenRequired(): void
    {
        $request = $this->putObject(
            ['requestChecksumCalculation' => RequestChecksumCalculation::WHEN_REQUIRED]
        );

        self::assertSame([], $this->checksumHeaderNames($request));
    }

    public function testPutObjectSendsOnlyTheRequestedAlgorithm(): void
    {
        $request = $this->putObject([], ChecksumAlgorithm::sha256());

        self::assertSame(['x-amz-checksum-sha256'], $this->checksumHeaderNames($request));
        self::assertSame(
            [\base64_encode(\hash('sha256', self::BODY, true))],
            $request->getHeader('x-amz-checksum-sha256')
        );
    }

    public function testPutObjectWithAnEmptyBodySendsContentLengthZero(): void
    {
        $request = $this->putObject(body: '');

        self::assertSame(['0'], $request->getHeader('content-length'));
    }

    public function testRecordsExtendedRequestIdOnNonRetryableError(): void
    {
        $http = self::errorResponses(
            '<Error><Code>AccessDenied</Code>'
                . '<Message>Access Denied</Message></Error>',
            403
        );

        $error = self::headObjectError($http);

        self::assertSame(1, $http->sendCallCount);
        self::assertSame('AccessDenied', $error->getAwsErrorCode());
        self::assertSame('req-1', $error->getAwsRequestId());
        self::assertSame('host-1', $error->getExtendedRequestId());
    }

    /**
     * @return array<string, array{string, int}>
     */
    public static function retryableErrors(): array
    {
        return [
            'SlowDown 503' => ['SlowDown', 503],
            'InternalError 500' => ['InternalError', 500]
        ];
    }

    #[DataProvider('retryableErrors')]
    public function testRecordsExtendedRequestIdAfterRetriesRunOut(
        string $code,
        int $status
    ): void
    {
        $http = self::errorResponses(
            "<Error><Code>{$code}</Code><Message>m</Message></Error>",
            $status
        );

        $error = self::headObjectError($http);

        self::assertSame(3, $http->sendCallCount);
        self::assertSame($code, $error->getAwsErrorCode());
        self::assertSame('req-1', $error->getAwsRequestId());
        self::assertSame('host-1', $error->getExtendedRequestId());
    }

    public function testSucceedsAfterRetryableError(): void
    {
        $http = (new MockHttpClient())
            ->queueResponse(
                '<Error><Code>SlowDown</Code><Message>m</Message></Error>',
                503,
                self::ERROR_HEADERS
            )
            ->queueResponse('', 200, self::ERROR_HEADERS);

        self::errorTestClient($http)->headObject(
            new HeadObjectRequest(bucket: 'bucket', key: 'key')
        );

        self::assertSame(2, $http->sendCallCount);
    }

    public function testRecordsExtendedRequestIdAfterRetried200Error(): void
    {
        $http = self::errorResponses(
            '<Error><Code>InternalError</Code><Message>m</Message>'
                . '<RequestId>req-1</RequestId></Error>',
            200
        );

        try {
            self::errorTestClient($http)->copyObject(new CopyObjectRequest(
                bucket: 'bucket',
                copySource: 'source/key',
                key: 'key'
            ));
            self::fail('Expected an InternalError error.');
        } catch (S3Exception $error) {
        }

        self::assertSame(3, $http->sendCallCount);
        self::assertSame('InternalError', $error->getAwsErrorCode());
        self::assertSame('req-1', $error->getAwsRequestId());
        self::assertSame('host-1', $error->getExtendedRequestId());
    }

    /**
     * Create an HTTP client that answers three attempts with the same S3
     * error, each with a fresh body stream and the S3 request ID headers.
     */
    private static function errorResponses(
        string $body,
        int $status
    ): MockHttpClient
    {
        $http = new MockHttpClient();
        for ($attempt = 0; $attempt < 3; ++$attempt) {
            $http->queueResponse($body, $status, self::ERROR_HEADERS);
        }

        return $http;
    }

    /**
     * Call `HeadObject` and return the S3 error it throws.
     */
    private static function headObjectError(MockHttpClient $http): S3Exception
    {
        try {
            self::errorTestClient($http)->headObject(
                new HeadObjectRequest(bucket: 'bucket', key: 'key')
            );
        } catch (S3Exception $error) {
            return $error;
        }

        self::fail('Expected an S3 error.');
    }

    /**
     * Create an S3 client with a three-attempt retry strategy that never
     * waits.
     */
    private static function errorTestClient(MockHttpClient $http): S3Client
    {
        return new S3Client(new S3ClientConfig(
            region: 'us-east-1',
            credentials: new AwsCredentials('AKID', 'SECRET'),
            retryStrategy: new StandardRetryStrategy(
                maxAttempts: 3,
                baseDelay: 0.0,
                throttlingBaseDelay: 0.0,
                maxBackoff: 0.0
            ),
            httpClient: $http
        ));
    }

    /**
     * Return the names of the `x-amz-checksum-*` headers on a request.
     *
     * @return list<string>
     */
    private function checksumHeaderNames(RequestInterface $request): array
    {
        $names = [];
        foreach (\array_keys($request->getHeaders()) as $name) {
            if (\str_starts_with(\strtolower((string) $name), 'x-amz-checksum-')) {
                $names[] = \strtolower((string) $name);
            }
        }

        return $names;
    }

    /**
     * Send a small PutObject and return the request the transport saw.
     *
     * @param array<string, mixed> $config
     */
    private function putObject(
        array $config = [],
        ?ChecksumAlgorithm $algorithm = null,
        string $body = self::BODY
    ): RequestInterface
    {
        $http = new MockHttpClient();
        $http->willReturn('');

        TemporaryAwsEnvironment::run(
            static function () use ($http, $config, $algorithm, $body): void {
                $client = new S3Client(new S3ClientConfig(...[
                    'region' => 'us-west-2',
                    'credentials' => new AwsCredentials('AKID', 'SECRET'),
                    'httpClient' => $http,
                    ...$config
                ]));
                $client->putObject(new PutObjectRequest(
                    bucket: 'bucket',
                    key: 'key',
                    body: $body,
                    checksumAlgorithm: $algorithm
                ));
            }
        );

        $request = $http->sentRequests[0] ?? null;
        self::assertNotNull($request);

        return $request;
    }
}
