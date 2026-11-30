<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Services\S3\Interceptor;

use Aws\Core\Services\S3\Interceptor\S3LocationConstraintInterceptor;
use Aws\Services\S3\Exception\S3Exception;
use Aws\Services\S3\Input\GetBucketLocationRequest;
use Aws\Services\S3\Input\GetObjectRequest;
use Aws\Services\S3\Operation\GetBucketLocationOperation;
use Aws\Services\S3\Operation\GetObjectOperation;
use Aws\Services\S3\S3Client;
use Aws\Services\S3\S3ClientConfig;
use Aws\Tests\Utils\Http\MockHttpClient;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;

#[CoversClass(S3LocationConstraintInterceptor::class)]
final class S3LocationConstraintInterceptorTest extends TestCase
{
    private const NAMESPACE_URI = 'http://s3.amazonaws.com/doc/2006-03-01/';

    public function testAppliesOnlyToGetBucketLocation(): void
    {
        $interceptor = new S3LocationConstraintInterceptor();

        self::assertTrue($interceptor->appliesTo(GetBucketLocationOperation::instance()));
        self::assertFalse($interceptor->appliesTo(GetObjectOperation::instance()));
    }

    public function testReadsTheRegionFromTheRootElement(): void
    {
        $http = $this->respondWith($this->xml('eu-west-1'));

        $output = $this->client($http)->getBucketLocation(
            new GetBucketLocationRequest(bucket: 'bucket')
        );

        self::assertSame('eu-west-1', $output->locationConstraint?->getValue());
    }

    public function testAnEmptyRootElementMeansNoLocationConstraint(): void
    {
        $http = $this->respondWith(
            '<?xml version="1.0" encoding="UTF-8"?>'
            . '<LocationConstraint xmlns="' . self::NAMESPACE_URI . '"/>'
        );

        $output = $this->client($http)->getBucketLocation(
            new GetBucketLocationRequest(bucket: 'bucket')
        );

        self::assertNull($output->locationConstraint);
    }

    public function testAnErrorResponseKeepsItsOwnPath(): void
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '<?xml version="1.0" encoding="UTF-8"?><Error><Code>NoSuchBucket</Code>'
            . '<Message>The specified bucket does not exist</Message></Error>',
            404,
            ['Content-Type' => 'application/xml']
        );

        try {
            $this->client($http)->getBucketLocation(new GetBucketLocationRequest(bucket: 'bucket'));
            self::fail('A 404 response should raise an error.');
        } catch (S3Exception $e) {
            self::assertSame('NoSuchBucket', $e->getAwsErrorCode());
        }
    }

    public function testOtherOperationsAreNotRewritten(): void
    {
        $http = $this->respondWith('object bytes');

        $output = $this->client($http)->getObject(
            new GetObjectRequest(bucket: 'bucket', key: 'key')
        );

        self::assertSame('object bytes', (string) $output->body);
    }

    private function xml(string $region): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>'
            . '<LocationConstraint xmlns="' . self::NAMESPACE_URI . '">' . $region . '</LocationConstraint>';
    }

    private function respondWith(string $body): MockHttpClient
    {
        $http = new MockHttpClient();
        $http->willReturn($body, 200, ['Content-Type' => 'application/xml']);

        return $http;
    }

    private function client(MockHttpClient $http): S3Client
    {
        return new S3Client(new S3ClientConfig(
            region: 'us-west-2',
            credentials: new AwsCredentials('AKID', 'SECRET'),
            httpClient: $http
        ));
    }
}
