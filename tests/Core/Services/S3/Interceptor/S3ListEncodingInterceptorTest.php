<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Core\Services\S3\Interceptor;

use Aws\Core\Services\S3\Interceptor\S3ListEncodingInterceptor;
use Aws\Services\S3\Input\ListMultipartUploadsRequest;
use Aws\Services\S3\Input\ListObjectsRequest;
use Aws\Services\S3\Input\ListObjectsV2Request;
use Aws\Services\S3\Input\ListObjectVersionsRequest;
use Aws\Services\S3\Operation\GetObjectOperation;
use Aws\Services\S3\Operation\ListMultipartUploadsOperation;
use Aws\Services\S3\Operation\ListObjectsOperation;
use Aws\Services\S3\Operation\ListObjectsV2Operation;
use Aws\Services\S3\Operation\ListObjectVersionsOperation;
use Aws\Services\S3\S3Client;
use Aws\Services\S3\S3ClientConfig;
use Aws\Tests\Utils\Http\MockHttpClient;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Smithy\Auth\Aws\AwsCredentials;

#[CoversClass(S3ListEncodingInterceptor::class)]
final class S3ListEncodingInterceptorTest extends TestCase
{
    private const NAMESPACE_URI = 'http://s3.amazonaws.com/doc/2006-03-01/';

    public function testAppliesToTheListOperationsWithAnEncodingType(): void
    {
        $interceptor = new S3ListEncodingInterceptor();

        self::assertTrue($interceptor->appliesTo(ListObjectsOperation::instance()));
        self::assertTrue($interceptor->appliesTo(ListObjectsV2Operation::instance()));
        self::assertTrue($interceptor->appliesTo(ListObjectVersionsOperation::instance()));
        self::assertTrue($interceptor->appliesTo(ListMultipartUploadsOperation::instance()));
        self::assertFalse($interceptor->appliesTo(GetObjectOperation::instance()));
    }

    public function testListObjectsRequestsUrlEncodingAndDecodesTheOutput(): void
    {
        $http = $this->respondWith(
            '<ListBucketResult xmlns="' . self::NAMESPACE_URI . '">'
            . '<Name>bucket</Name><Prefix>special_c0_</Prefix><Marker>a%20b</Marker>'
            . '<NextMarker>special_c0_%15</NextMarker><Delimiter>%2F</Delimiter>'
            . '<MaxKeys>1000</MaxKeys><EncodingType>url</EncodingType><IsTruncated>false</IsTruncated>'
            . '<Contents><Key>special_c0_%15%15+x%2By</Key><Size>1</Size></Contents>'
            . '<CommonPrefixes><Prefix>dir%2F%C3%A5%2F</Prefix></CommonPrefixes>'
            . '</ListBucketResult>'
        );

        $output = $this->client($http)->listObjects(
            new ListObjectsRequest(bucket: 'bucket', prefix: 'special_c0_')
        );

        self::assertStringContainsString('encoding-type=url', (string) $http->sentRequests[0]->getUri());
        self::assertSame("special_c0_\x15\x15 x+y", $output->contents[0]->key ?? null);
        self::assertSame('dir/å/', $output->commonPrefixes[0]->prefix ?? null);
        self::assertSame('a b', $output->marker);
        self::assertSame("special_c0_\x15", $output->nextMarker);
        self::assertSame('/', $output->delimiter);
        self::assertSame('special_c0_', $output->prefix);
        self::assertNull($output->encodingType);
    }

    public function testListObjectsV2DecodesKeysAndLeavesTheContinuationTokenAlone(): void
    {
        $http = $this->respondWith(
            '<ListBucketResult xmlns="' . self::NAMESPACE_URI . '">'
            . '<Name>bucket</Name><Prefix></Prefix><StartAfter>a%20b</StartAfter><KeyCount>1</KeyCount>'
            . '<MaxKeys>1</MaxKeys><EncodingType>url</EncodingType><IsTruncated>true</IsTruncated>'
            . '<NextContinuationToken>token%20raw</NextContinuationToken>'
            . '<Contents><Key>%15</Key><Size>1</Size></Contents></ListBucketResult>'
        );

        $output = $this->client($http)->listObjectsV2(new ListObjectsV2Request(bucket: 'bucket'));

        self::assertStringContainsString('encoding-type=url', (string) $http->sentRequests[0]->getUri());
        self::assertSame("\x15", $output->contents[0]->key ?? null);
        self::assertSame('a b', $output->startAfter);
        self::assertSame('token%20raw', $output->nextContinuationToken);
    }

    public function testListObjectVersionsDecodesVersionsAndDeleteMarkers(): void
    {
        $http = $this->respondWith(
            '<ListVersionsResult xmlns="' . self::NAMESPACE_URI . '">'
            . '<Name>bucket</Name><Prefix></Prefix><KeyMarker>k%20m</KeyMarker><NextKeyMarker>n%20m</NextKeyMarker>'
            . '<MaxKeys>1000</MaxKeys><EncodingType>url</EncodingType><IsTruncated>false</IsTruncated>'
            . '<Version><Key>v%15</Key><VersionId>1</VersionId></Version>'
            . '<DeleteMarker><Key>d%15</Key><VersionId>2</VersionId></DeleteMarker>'
            . '</ListVersionsResult>'
        );

        $output = $this->client($http)->listObjectVersions(new ListObjectVersionsRequest(bucket: 'bucket'));

        self::assertSame("v\x15", $output->versions[0]->key ?? null);
        self::assertSame("d\x15", $output->deleteMarkers[0]->key ?? null);
        self::assertSame('k m', $output->keyMarker);
        self::assertSame('n m', $output->nextKeyMarker);
    }

    public function testListMultipartUploadsDecodesUploadKeys(): void
    {
        $http = $this->respondWith(
            '<ListMultipartUploadsResult xmlns="' . self::NAMESPACE_URI . '">'
            . '<Bucket>bucket</Bucket><KeyMarker></KeyMarker><NextKeyMarker>n%15</NextKeyMarker>'
            . '<MaxUploads>1000</MaxUploads><EncodingType>url</EncodingType><IsTruncated>false</IsTruncated>'
            . '<Upload><Key>u%15</Key><UploadId>1</UploadId></Upload>'
            . '</ListMultipartUploadsResult>'
        );

        $output = $this->client($http)->listMultipartUploads(new ListMultipartUploadsRequest(bucket: 'bucket'));

        self::assertSame("u\x15", $output->uploads[0]->key ?? null);
        self::assertSame("n\x15", $output->nextKeyMarker);
    }

    public function testAnEncodingTypeSetByTheCallerIsLeftAlone(): void
    {
        $http = $this->respondWith(
            '<ListBucketResult xmlns="' . self::NAMESPACE_URI . '">'
            . '<Name>bucket</Name><Prefix></Prefix><MaxKeys>1000</MaxKeys>'
            . '<EncodingType>url</EncodingType><IsTruncated>false</IsTruncated>'
            . '<Contents><Key>a%20b</Key><Size>1</Size></Contents></ListBucketResult>'
        );

        $output = $this->client($http)->listObjectsV2(
            new ListObjectsV2Request(bucket: 'bucket', encodingType: 'url')
        );

        self::assertSame('a%20b', $output->contents[0]->key ?? null);
        self::assertSame('url', $output->encodingType?->getValue());
    }

    private function respondWith(string $body): MockHttpClient
    {
        $http = new MockHttpClient();
        $http->willReturn(
            '<?xml version="1.0" encoding="UTF-8"?>' . $body,
            200,
            ['Content-Type' => 'application/xml']
        );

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
