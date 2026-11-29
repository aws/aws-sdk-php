<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Services\S3;

use Aws\Services\S3\Exception\NoSuchBucketException;
use Aws\Services\S3\Exception\NoSuchKeyException;
use Aws\Services\S3\Exception\NoSuchUploadException;
use Aws\Services\S3\Exception\NotFoundException;
use Aws\Services\S3\Exception\S3Exception;
use Aws\Services\S3\Input\AbortMultipartUploadRequest;
use Aws\Services\S3\Input\CompleteMultipartUploadRequest;
use Aws\Services\S3\Input\CopyObjectRequest;
use Aws\Services\S3\Input\CreateMultipartUploadRequest;
use Aws\Services\S3\Input\DeleteBucketCorsRequest;
use Aws\Services\S3\Input\DeleteBucketLifecycleRequest;
use Aws\Services\S3\Input\DeleteBucketRequest;
use Aws\Services\S3\Input\DeleteBucketTaggingRequest;
use Aws\Services\S3\Input\DeleteObjectRequest;
use Aws\Services\S3\Input\DeleteObjectsRequest;
use Aws\Services\S3\Input\GetBucketCorsRequest;
use Aws\Services\S3\Input\GetBucketLifecycleConfigurationRequest;
use Aws\Services\S3\Input\GetBucketLocationRequest;
use Aws\Services\S3\Input\GetBucketTaggingRequest;
use Aws\Services\S3\Input\GetObjectRequest;
use Aws\Services\S3\Input\HeadBucketRequest;
use Aws\Services\S3\Input\HeadObjectRequest;
use Aws\Services\S3\Input\ListMultipartUploadsRequest;
use Aws\Services\S3\Input\ListObjectsRequest;
use Aws\Services\S3\Input\ListObjectsV2Request;
use Aws\Services\S3\Input\ListPartsRequest;
use Aws\Services\S3\Input\PutBucketCorsRequest;
use Aws\Services\S3\Input\PutBucketLifecycleConfigurationRequest;
use Aws\Services\S3\Input\PutBucketTaggingRequest;
use Aws\Services\S3\Input\PutObjectRequest;
use Aws\Services\S3\Input\UploadPartRequest;
use Aws\Services\S3\Output\HeadObjectOutput;
use Aws\Services\S3\S3Client;
use Aws\Services\S3\S3ClientConfig;
use Aws\Services\S3\Shape\BucketLifecycleConfiguration;
use Aws\Services\S3\Shape\ChecksumAlgorithm;
use Aws\Services\S3\Shape\ChecksumMode;
use Aws\Services\S3\Shape\CompletedMultipartUpload;
use Aws\Services\S3\Shape\CompletedPart;
use Aws\Services\S3\Shape\CORSConfiguration;
use Aws\Services\S3\Shape\CORSRule;
use Aws\Services\S3\Shape\Delete;
use Aws\Services\S3\Shape\LifecycleRule;
use Aws\Services\S3\Shape\LifecycleRuleFilter;
use Aws\Services\S3\Shape\ObjectIdentifier;
use Aws\Services\S3\Shape\Tag;
use Aws\Services\S3\Shape\Tagging;
use Aws\Services\S3\Shape\Transition;
use Aws\Tests\Integ\Utils\IntegBucket;
use Aws\Tests\Integ\Utils\IntegEnvironment;
use Aws\Tests\Integ\Utils\RecordingHttpClient;
use Aws\Tests\Integ\Utils\TempFile;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Smithy\Http\Message\Stream;

/**
 * Run the S3 client against real S3.
 *
 * Uses the default credential chain and `AWS_REGION` (default us-west-2).
 * Every test is skipped when no credentials are found. Every test creates
 * the buckets it needs and removes them, with their contents, in a
 * `finally` block, so a failed test leaves nothing behind.
 */
final class S3ClientTest extends TestCase
{
    private const MIB = 1024 * 1024;

    private static string $region;

    public static function setUpBeforeClass(): void
    {
        $missing = IntegEnvironment::missingCredentials();
        if ($missing !== null) {
            self::markTestSkipped('No AWS credentials for S3 integration tests: ' . $missing);
        }

        self::$region = IntegEnvironment::region();
    }

    public static function tearDownAfterClass(): void
    {
        if (isset(self::$region)) {
            IntegBucket::destroyAll();
        }
    }

    // PutObject

    public function testPutObjectFromStream(): void
    {
        $this->withBucket('stream', static function (S3Client $client, string $bucket): void {
            $resource = \fopen('php://temp', 'w+b');
            self::assertIsResource($resource);
            \fwrite($resource, \str_repeat('x', 100 * 1024));
            \rewind($resource);

            $client->putObject(new PutObjectRequest(
                bucket: $bucket,
                key: 'stream.txt',
                body: new Stream($resource),
                contentLength: 100 * 1024
            ));

            $head = $client->headObject(new HeadObjectRequest(bucket: $bucket, key: 'stream.txt'));
            self::assertSame(100 * 1024, $head->contentLength);
        });
    }

    public function testPutObjectFromEmptyStream(): void
    {
        $this->withBucket('empty-stream', static function (S3Client $client, string $bucket): void {
            $resource = \fopen('php://temp', 'w+b');
            self::assertIsResource($resource);

            $client->putObject(new PutObjectRequest(
                bucket: $bucket,
                key: 'empty-from-stream',
                body: new Stream($resource),
                contentLength: 0
            ));

            $head = $client->headObject(new HeadObjectRequest(bucket: $bucket, key: 'empty-from-stream'));
            self::assertSame(0, $head->contentLength);
        });
    }

    public function testLargeStreamedBodyRoundTrips(): void
    {
        $this->withBucket('large-stream', static function (S3Client $client, string $bucket): void {
            $resource = \fopen('php://temp', 'w+b');
            self::assertIsResource($resource);
            $context = \hash_init('sha256');
            for ($i = 0; $i < 12; $i++) {
                $chunk = \str_repeat(\chr(65 + $i), self::MIB);
                \fwrite($resource, $chunk);
                \hash_update($context, $chunk);
            }
            \rewind($resource);

            $client->putObject(new PutObjectRequest(
                bucket: $bucket,
                key: 'large/streamed.bin',
                body: new Stream($resource),
                contentLength: 12 * self::MIB
            ));

            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'large/streamed.bin'));
            $data = (string) $get->body;
            self::assertSame(12 * self::MIB, \strlen($data));
            self::assertSame(\hash_final($context), \hash('sha256', $data));
        });
    }

    // Object CRUD

    public function testObjectCrud(): void
    {
        $this->withBucket('crud', static function (S3Client $client, string $bucket): void {
            $client->putObject(new PutObjectRequest(
                bucket: $bucket,
                key: 'hello',
                body: 'world',
                contentType: 'text/plain'
            ));
            $client->waitUntilObjectExists(new HeadObjectRequest(bucket: $bucket, key: 'hello'), 60);

            $head = $client->headObject(new HeadObjectRequest(bucket: $bucket, key: 'hello'));
            self::assertNotNull($head->eTag);
            self::assertSame('text/plain', $head->contentType);
            self::assertSame('world', (string) $client->getObject(
                new GetObjectRequest(bucket: $bucket, key: 'hello')
            )->body);

            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'hello', body: 'new world'));
            self::assertSame('new world', (string) $client->getObject(
                new GetObjectRequest(bucket: $bucket, key: 'hello')
            )->body);

            $client->deleteObject(new DeleteObjectRequest(bucket: $bucket, key: 'hello'));
            $client->waitUntilObjectNotExists(new HeadObjectRequest(bucket: $bucket, key: 'hello'), 30);
        });
    }

    public function testCopyObject(): void
    {
        $this->withBucket('copy', static function (S3Client $client, string $bucket): void {
            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'hello', body: 'world'));

            $copy = $client->copyObject(new CopyObjectRequest(
                bucket: $bucket,
                copySource: "{$bucket}/hello",
                key: 'byebye'
            ));

            self::assertNotNull($copy->copyObjectResult?->eTag);
            self::assertSame('world', (string) $client->getObject(
                new GetObjectRequest(bucket: $bucket, key: 'byebye')
            )->body);
        });
    }

    public function testContentLengthOnPutHeadAndGet(): void
    {
        $this->withBucket('length', static function (S3Client $client, string $bucket): void {
            $client->putObject(new PutObjectRequest(
                bucket: $bucket,
                key: 'contentlength',
                body: 'foo',
                contentLength: 3
            ));

            $head = $client->headObject(new HeadObjectRequest(bucket: $bucket, key: 'contentlength'));
            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'contentlength'));

            self::assertSame(3, $head->contentLength);
            self::assertSame(3, $get->contentLength);
            self::assertSame('foo', (string) $get->body);
        });
    }

    public function testMultiByteStringBody(): void
    {
        $this->withBucket('multibyte', static function (S3Client $client, string $bucket): void {
            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'multi', body: 'åß∂ƒ©'));

            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'multi'));
            $text = (string) $get->body;

            self::assertSame('åß∂ƒ©', $text);
            self::assertSame(5, \mb_strlen($text));
            self::assertSame(11, $get->contentLength);
        });
    }

    public function testEmptyStringBody(): void
    {
        $this->withBucket('blank', static function (S3Client $client, string $bucket): void {
            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'blank', body: ''));

            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'blank'));

            self::assertSame('', (string) $get->body);
            self::assertSame(0, $get->contentLength);
        });
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function bodySizes(): iterable
    {
        yield 'empty' => [0];
        yield 'small (1 MiB)' => [self::MIB];
        yield 'large (20 MiB)' => [20 * self::MIB];
    }

    #[DataProvider('bodySizes')]
    public function testStringBufferRoundTrips(int $size): void
    {
        $this->withBucket('buffer', static function (S3Client $client, string $bucket) use ($size): void {
            $client->putObject(new PutObjectRequest(
                bucket: $bucket,
                key: 'buffer',
                body: \str_repeat('b', $size)
            ));

            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'buffer'));

            self::assertSame($size, \strlen((string) $get->body));
        });
    }

    #[DataProvider('bodySizes')]
    public function testFileRoundTrips(int $size): void
    {
        $file = TempFile::create($size);
        try {
            $expectedMd5 = \md5_file($file->path);
            $this->withBucket('file', static function (S3Client $client, string $bucket) use ($file, $size, $expectedMd5): void {
                self::assertSame($size, \filesize($file->path), 'The local file has the wrong size before upload.');

                $client->putObject(new PutObjectRequest(
                    bucket: $bucket,
                    key: 'file',
                    body: $file->open(),
                    contentLength: $size
                ));

                $head = $client->headObject(new HeadObjectRequest(bucket: $bucket, key: 'file'));
                self::assertSame($size, $head->contentLength, 'S3 stored a different number of bytes.');

                $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'file'));

                // Read the body once: a large response streams, and a stream cannot be read twice.
                $downloaded = (string) $get->body;

                self::assertSame($size, \strlen($downloaded), 'The download has the wrong size.');
                self::assertSame($expectedMd5, \md5($downloaded), 'The download differs from the uploaded file.');
            });
        } finally {
            $file->remove();
        }
    }

    public function testDataIntegrity(): void
    {
        $this->withBucket('integrity', static function (S3Client $client, string $bucket): void {
            $data = 'SOME SAMPLE DATA';
            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'checksummed_data', body: $data));

            $text = (string) $client->getObject(
                new GetObjectRequest(bucket: $bucket, key: 'checksummed_data')
            )->body;

            self::assertSame($data, $text);
            self::assertSame(16, \strlen($text));
            self::assertSame(\hash('sha256', $data), \hash('sha256', $text));
        });
    }

    // Keys with special characters

    /**
     * @return list<string>
     */
    private static function printableSpecialKeys(): array
    {
        return [
            'with space.txt',
            'unicode-åß∂ƒ©-日本語-😀.txt',
            'plus+sign.txt',
            'percent%25-sign.txt',
            'folder/sub folder/nested.txt',
            'question?mark.txt',
            'hash#tag.txt',
            'amp&ersand.txt',
            'equals=sign.txt',
            'tilde~.txt',
            "quote'single\".txt",
            'comma,semi;colon:at@dollar$.txt',
            '(parens)[brackets]{braces}.txt',
            '*star!bang.txt',
        ];
    }

    public function testPrintableSpecialCharacterKeys(): void
    {
        $this->withBucket('special', function (S3Client $client, string $bucket): void {
            $keys = self::printableSpecialKeys();
            foreach ($keys as $key) {
                $client->putObject(new PutObjectRequest(bucket: $bucket, key: $key, body: $key));
            }

            $listed = [];
            foreach ($client->listObjectsV2Paginated(new ListObjectsV2Request(bucket: $bucket)) as $page) {
                foreach ($page->contents ?? [] as $object) {
                    $listed[] = $object->key;
                }
            }
            \sort($keys);
            \sort($listed);
            self::assertSame($keys, $listed);

            foreach ($keys as $key) {
                self::assertSame($key, (string) $client->getObject(
                    new GetObjectRequest(bucket: $bucket, key: $key)
                )->body);
            }

            $client->deleteObject(new DeleteObjectRequest(bucket: $bucket, key: $keys[0]));
            $client->deleteObjects(new DeleteObjectsRequest(
                bucket: $bucket,
                delete: new Delete(objects: \array_map(
                    static fn (string $key): ObjectIdentifier => new ObjectIdentifier(key: $key),
                    \array_slice($keys, 1)
                ))
            ));

            $after = $client->listObjectsV2(new ListObjectsV2Request(bucket: $bucket));
            self::assertSame([], $after->contents ?? []);
        });
    }

    public function testControlCharacterKeys(): void
    {
        $prefix = 's3-object-features-';
        $specialKey = $prefix . "special_c0_\x15\x15\x15\x15";
        $keys = [
            $prefix . "\r",
            $prefix . "\n",
            $prefix . "\u{85}",
            $prefix . "\u{2028}",
            $prefix . "\n \n",
            $prefix . "a\r\n b\n c\r",
            $prefix . "a\r\u{85} b\u{85}",
            $prefix . "a\r\u{2028} b\u{85} c\u{2028} d\x15",
            $specialKey,
        ];

        $this->withBucket('control', static function (S3Client $client, string $bucket) use ($keys, $prefix, $specialKey): void {
            try {
                foreach ($keys as $key) {
                    $client->putObject(new PutObjectRequest(bucket: $bucket, key: $key, body: $key));
                }

                $listed = $client->listObjects(new ListObjectsRequest(
                    bucket: $bucket,
                    prefix: $prefix . 'special_c0_'
                ));
                $names = \array_map(
                    static fn ($object): ?string => $object->key,
                    $listed->contents ?? []
                );
                self::assertContains($specialKey, $names);

                // DeleteObjects cannot carry the \x15 control character in its XML body.
                $client->deleteObjects(new DeleteObjectsRequest(
                    bucket: $bucket,
                    delete: new Delete(objects: \array_map(
                        static fn (string $key): ObjectIdentifier => new ObjectIdentifier(key: $key),
                        \array_slice($keys, 0, 4)
                    ))
                ));
                foreach (\array_slice($keys, 4) as $key) {
                    $client->deleteObject(new DeleteObjectRequest(bucket: $bucket, key: $key));
                }

                foreach ($keys as $key) {
                    try {
                        $client->headObject(new HeadObjectRequest(bucket: $bucket, key: $key));
                        self::fail('Key still exists after delete.');
                    } catch (NotFoundException $e) {
                        self::assertSame(404, $e->getHttpStatusCode());
                    }
                }
            } finally {
                // Remove by key, because a listing can fail on control characters.
                foreach ($keys as $key) {
                    try {
                        $client->deleteObject(new DeleteObjectRequest(bucket: $bucket, key: $key));
                    } catch (\Throwable) {
                        // The bucket cleanup reports anything left behind.
                    }
                }
            }
        });
    }

    // Listing, pagination and waiters

    public function testListObjectsReturnsContents(): void
    {
        $this->withBucket('list-v1', static function (S3Client $client, string $bucket): void {
            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'foo', body: 'foo'));

            $result = $client->listObjects(new ListObjectsRequest(bucket: $bucket));

            self::assertSame(['foo'], \array_map(
                static fn ($object): ?string => $object->key,
                $result->contents ?? []
            ));
        });
    }

    public function testListObjectsPaginates(): void
    {
        $this->withBucket('paginate', static function (S3Client $client, string $bucket): void {
            $keys = [];
            for ($i = 1; $i <= 5; $i++) {
                $keys[] = "list/object-{$i}.txt";
                $client->putObject(new PutObjectRequest(
                    bucket: $bucket,
                    key: "list/object-{$i}.txt",
                    body: (string) $i
                ));
            }

            $listed = [];
            $pages = 0;
            $token = null;
            do {
                $page = $client->listObjectsV2(new ListObjectsV2Request(
                    bucket: $bucket,
                    prefix: 'list/',
                    maxKeys: 2,
                    continuationToken: $token
                ));
                $pages++;
                foreach ($page->contents ?? [] as $object) {
                    $listed[] = $object->key;
                }
                $token = $page->isTruncated === true ? $page->nextContinuationToken : null;
            } while ($token !== null);

            self::assertSame(3, $pages);
            self::assertSame($keys, $listed);
        });
    }

    public function testListObjectsV2Paginator(): void
    {
        $this->withBucket('paginator', static function (S3Client $client, string $bucket): void {
            $keys = [];
            for ($i = 1; $i <= 5; $i++) {
                $keys[] = "paged/object-{$i}.txt";
                $client->putObject(new PutObjectRequest(
                    bucket: $bucket,
                    key: "paged/object-{$i}.txt",
                    body: (string) $i
                ));
            }

            $listed = [];
            $pages = 0;
            $paginator = $client->listObjectsV2Paginated(new ListObjectsV2Request(
                bucket: $bucket,
                prefix: 'paged/',
                maxKeys: 2
            ));
            foreach ($paginator as $page) {
                $pages++;
                foreach ($page->contents ?? [] as $object) {
                    $listed[] = $object->key;
                }
            }

            self::assertSame(3, $pages);
            self::assertSame($keys, $listed);
        });
    }

    public function testObjectWaiters(): void
    {
        $this->withBucket('waiters', static function (S3Client $client, string $bucket): void {
            $head = new HeadObjectRequest(bucket: $bucket, key: 'waitable');
            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'waitable', body: 'jit'));

            $exists = $client->waitUntilObjectExists($head, 60);
            self::assertInstanceOf(HeadObjectOutput::class, $exists->output);
            self::assertSame(3, $exists->output->contentLength);

            $client->deleteObject(new DeleteObjectRequest(bucket: $bucket, key: 'waitable'));
            $client->waitUntilObjectNotExists($head, 30);
        });
    }

    // Multipart uploads

    public function testMultipartUploadCompletes(): void
    {
        $this->withBucket('multipart', function (S3Client $client, string $bucket): void {
            $key = 'multipart/complete.bin';
            $part1 = \str_repeat('a', 5 * self::MIB);
            $part2 = \str_repeat('b', self::MIB);

            $create = $client->createMultipartUpload(new CreateMultipartUploadRequest(
                bucket: $bucket,
                key: $key
            ));
            $uploadId = (string) $create->uploadId;
            self::assertNotSame('', $uploadId);

            $parts = [];
            foreach ([1 => $part1, 2 => $part2] as $number => $data) {
                $uploaded = $client->uploadPart(new UploadPartRequest(
                    bucket: $bucket,
                    key: $key,
                    partNumber: $number,
                    uploadId: $uploadId,
                    body: $data
                ));
                $parts[] = new CompletedPart(eTag: $uploaded->eTag, partNumber: $number);
            }

            $open = $client->listMultipartUploads(new ListMultipartUploadsRequest(bucket: $bucket));
            self::assertContains($uploadId, \array_map(
                static fn ($upload): ?string => $upload->uploadId,
                $open->uploads ?? []
            ));

            $listed = $client->listParts(new ListPartsRequest(bucket: $bucket, key: $key, uploadId: $uploadId));
            self::assertSame(
                \array_map(static fn (CompletedPart $part): ?string => $part->eTag, $parts),
                \array_map(static fn ($part): ?string => $part->eTag, $listed->parts ?? [])
            );

            $client->completeMultipartUpload(new CompleteMultipartUploadRequest(
                bucket: $bucket,
                key: $key,
                uploadId: $uploadId,
                multipartUpload: new CompletedMultipartUpload(parts: $parts)
            ));

            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: $key));
            self::assertSame(
                \hash('sha256', $part1 . $part2),
                \hash('sha256', (string) $get->body)
            );
        });
    }

    public function testMultipartUploadCanBeAborted(): void
    {
        $this->withBucket('abort', static function (S3Client $client, string $bucket): void {
            $key = 'multipart/abort.bin';

            $create = $client->createMultipartUpload(new CreateMultipartUploadRequest(
                bucket: $bucket,
                key: $key
            ));
            $uploadId = (string) $create->uploadId;
            self::assertNotSame('', $uploadId);

            $client->abortMultipartUpload(new AbortMultipartUploadRequest(
                bucket: $bucket,
                key: $key,
                uploadId: $uploadId
            ));

            $open = $client->listMultipartUploads(new ListMultipartUploadsRequest(bucket: $bucket));
            self::assertNotContains($uploadId, \array_map(
                static fn ($upload): ?string => $upload->uploadId,
                $open->uploads ?? []
            ));
        });
    }

    public function testAbortUnknownUploadThrowsNoSuchUpload(): void
    {
        $this->withBucket('no-upload', static function (S3Client $client, string $bucket): void {
            try {
                $client->abortMultipartUpload(new AbortMultipartUploadRequest(
                    bucket: $bucket,
                    key: 'nonexistent-key',
                    uploadId: 'uploadId'
                ));
                self::fail('Abort of an unknown upload should fail.');
            } catch (NoSuchUploadException $e) {
                self::assertSame('NoSuchUpload', $e->getAwsErrorCode());
                self::assertSame(404, $e->getHttpStatusCode());
            }
        });
    }

    // Checksums

    /**
     * @return iterable<string, array{ChecksumAlgorithm, string, string}>
     */
    public static function checksumCases(): iterable
    {
        $body = \str_repeat("flexible checksum body\n", 64);

        yield 'CRC32' => [
            ChecksumAlgorithm::crc32(),
            'crc32',
            \base64_encode(\pack('N', \crc32($body)))
        ];
        yield 'SHA256' => [
            ChecksumAlgorithm::sha256(),
            'sha256',
            \base64_encode(\hash('sha256', $body, true))
        ];
    }

    #[DataProvider('checksumCases')]
    public function testFlexibleChecksumIsSentAndValidated(
        ChecksumAlgorithm $algorithm,
        string $name,
        string $expected
    ): void
    {
        $http = new RecordingHttpClient();
        $this->withBucket('checksum', static function (S3Client $client, string $bucket) use ($algorithm, $name, $expected, $http): void {
            $key = "checksum/{$name}.txt";
            $body = \str_repeat("flexible checksum body\n", 64);

            $put = $client->putObject(new PutObjectRequest(
                bucket: $bucket,
                key: $key,
                body: $body,
                checksumAlgorithm: $algorithm
            ));
            self::assertContains("x-amz-checksum-{$name}", $http->lastChecksumHeaders());
            self::assertSame($expected, $name === 'crc32' ? $put->checksumCRC32 : $put->checksumSHA256);

            $get = $client->getObject(new GetObjectRequest(
                bucket: $bucket,
                key: $key,
                checksumMode: ChecksumMode::enabled()
            ));
            self::assertSame($body, (string) $get->body);
            self::assertSame($expected, $name === 'crc32' ? $get->checksumCRC32 : $get->checksumSHA256);
        }, http: $http);
    }

    public function testDefaultPutObjectStoresCrc32(): void
    {
        $this->withBucket('default-crc', static function (S3Client $client, string $bucket): void {
            $key = 'checksum/default.txt';
            $body = 'default checksum body';
            $expected = \base64_encode(\pack('N', \crc32($body)));

            $client->putObject(new PutObjectRequest(bucket: $bucket, key: $key, body: $body));

            $head = $client->headObject(new HeadObjectRequest(
                bucket: $bucket,
                key: $key,
                checksumMode: ChecksumMode::enabled()
            ));
            self::assertSame($expected, $head->checksumCRC32);

            $get = $client->getObject(new GetObjectRequest(
                bucket: $bucket,
                key: $key,
                checksumMode: ChecksumMode::enabled()
            ));
            self::assertSame($body, (string) $get->body);
            self::assertSame($expected, $get->checksumCRC32);
        });
    }

    public function testOneMebibyteBodyKeepsItsCrc32(): void
    {
        $http = new RecordingHttpClient();
        $this->withBucket('crc-1mib', static function (S3Client $client, string $bucket) use ($http): void {
            $body = \str_repeat('c', self::MIB);

            $client->putObject(new PutObjectRequest(
                bucket: $bucket,
                key: 'crc',
                body: $body,
                checksumAlgorithm: ChecksumAlgorithm::crc32()
            ));
            self::assertContains('x-amz-checksum-crc32', $http->lastChecksumHeaders());

            $get = $client->getObject(new GetObjectRequest(
                bucket: $bucket,
                key: 'crc',
                checksumMode: ChecksumMode::enabled()
            ));
            self::assertSame(\base64_encode(\pack('N', \crc32($body))), $get->checksumCRC32);
        }, http: $http);
    }

    // Addressing

    public function testVirtualHostStyleAddressing(): void
    {
        $http = new RecordingHttpClient();
        $this->withBucket('virtual', static function (S3Client $client, string $bucket) use ($http): void {
            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'addressing.txt', body: 'x'));

            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'addressing.txt'));

            self::assertSame('x', (string) $get->body);
            self::assertStringStartsWith($bucket . '.', $http->lastHost());
            self::assertSame('/addressing.txt', $http->lastPath());
        }, http: $http);
    }

    public function testPathStyleAddressing(): void
    {
        $http = new RecordingHttpClient();
        $this->withBucket('path-style', static function (S3Client $client, string $bucket) use ($http): void {
            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'hello', body: 'abc'));
            self::assertStringStartsNotWith($bucket . '.', $http->lastHost());
            self::assertSame("/{$bucket}/hello", $http->lastPath());

            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'hello'));
            self::assertSame('abc', (string) $get->body);
            self::assertSame("/{$bucket}/hello", $http->lastPath());

            $client->deleteObject(new DeleteObjectRequest(bucket: $bucket, key: 'hello'));
        }, forcePathStyle: true, http: $http);
    }

    public function testDottedBucketNameUsesPathStyle(): void
    {
        $http = new RecordingHttpClient();
        $this->withBucket('x.y.z', static function (S3Client $client, string $bucket) use ($http): void {
            self::assertStringContainsString('.', $bucket);

            $client->putObject(new PutObjectRequest(bucket: $bucket, key: 'dotted.txt', body: 'dots'));
            $get = $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'dotted.txt'));

            self::assertSame('dots', (string) $get->body);
            self::assertStringStartsNotWith($bucket . '.', $http->lastHost());
            self::assertSame("/{$bucket}/dotted.txt", $http->lastPath());
        }, http: $http);
    }

    // Buckets

    public function testBucketCrudOnClassicEndpointInUsEast1(): void
    {
        $this->withBucket('classic', static function (S3Client $client, string $bucket): void {
            $head = $client->headBucket(new HeadBucketRequest(bucket: $bucket));
            self::assertSame('us-east-1', $head->bucketRegion);

            $client->deleteBucket(new DeleteBucketRequest(bucket: $bucket));
            $client->waitUntilBucketNotExists(new HeadBucketRequest(bucket: $bucket), 60);
        }, region: 'us-east-1');
    }

    public function testBucketCrudOnRegionalEndpointInUsWest2(): void
    {
        $this->withBucket('regional', static function (S3Client $client, string $bucket): void {
            $head = $client->headBucket(new HeadBucketRequest(bucket: $bucket));
            self::assertSame('us-west-2', $head->bucketRegion);

            $client->deleteBucket(new DeleteBucketRequest(bucket: $bucket));
            $client->waitUntilBucketNotExists(new HeadBucketRequest(bucket: $bucket), 60);
        }, region: 'us-west-2');
    }

    public function testBucketCors(): void
    {
        $this->withBucket('cors', function (S3Client $client, string $bucket): void {
            $client->putBucketCors(new PutBucketCorsRequest(
                bucket: $bucket,
                cORSConfiguration: new CORSConfiguration(cORSRules: [
                    new CORSRule(
                        allowedMethods: ['DELETE', 'POST', 'PUT'],
                        allowedOrigins: ['http://example.com'],
                        allowedHeaders: ['*'],
                        exposeHeaders: ['x-amz-server-side-encryption'],
                        maxAgeSeconds: 5000
                    )
                ])
            ));

            $rule = $client->getBucketCors(new GetBucketCorsRequest(bucket: $bucket))->cORSRules[0] ?? null;
            self::assertNotNull($rule);
            self::assertEqualsCanonicalizing(['DELETE', 'POST', 'PUT'], $rule->allowedMethods);
            self::assertSame(['http://example.com'], $rule->allowedOrigins);
            self::assertSame(['*'], $rule->allowedHeaders);
            self::assertSame(['x-amz-server-side-encryption'], $rule->exposeHeaders);
            self::assertSame(5000, $rule->maxAgeSeconds);

            $client->deleteBucketCors(new DeleteBucketCorsRequest(bucket: $bucket));
            $this->expectException(S3Exception::class);
            $client->getBucketCors(new GetBucketCorsRequest(bucket: $bucket));
        });
    }

    public function testBucketLifecycle(): void
    {
        $this->withBucket('lifecycle', function (S3Client $client, string $bucket): void {
            $client->putBucketLifecycleConfiguration(new PutBucketLifecycleConfigurationRequest(
                bucket: $bucket,
                lifecycleConfiguration: new BucketLifecycleConfiguration(rules: [
                    new LifecycleRule(
                        status: 'Enabled',
                        filter: new LifecycleRuleFilter(prefix: '/'),
                        transitions: [new Transition(days: 0, storageClass: 'GLACIER')]
                    )
                ])
            ));

            $rules = $client->getBucketLifecycleConfiguration(
                new GetBucketLifecycleConfigurationRequest(bucket: $bucket)
            )->rules ?? [];
            $transition = $rules[0]->transitions[0] ?? null;
            self::assertNotNull($transition);
            self::assertSame(0, $transition->days);
            self::assertSame('GLACIER', $transition->storageClass?->getValue());

            $client->deleteBucketLifecycle(new DeleteBucketLifecycleRequest(bucket: $bucket));
            $this->expectException(S3Exception::class);
            $client->getBucketLifecycleConfiguration(new GetBucketLifecycleConfigurationRequest(bucket: $bucket));
        });
    }

    public function testBucketTagging(): void
    {
        $this->withBucket('tagging', function (S3Client $client, string $bucket): void {
            $client->putBucketTagging(new PutBucketTaggingRequest(
                bucket: $bucket,
                tagging: new Tagging(tagSet: [new Tag(key: 'KEY', value: 'VALUE')])
            ));

            $tag = $client->getBucketTagging(new GetBucketTaggingRequest(bucket: $bucket))->tagSet[0] ?? null;
            self::assertNotNull($tag);
            self::assertSame('KEY', $tag->key);
            self::assertSame('VALUE', $tag->value);

            $client->deleteBucketTagging(new DeleteBucketTaggingRequest(bucket: $bucket));
            $this->expectException(S3Exception::class);
            $client->getBucketTagging(new GetBucketTaggingRequest(bucket: $bucket));
        });
    }

    /**
     * The client does not follow region redirects. A bucket in another region
     * is created through a us-east-1 client, then used through a client in the
     * bucket's own region.
     */
    public function testBucketInAnotherRegion(): void
    {
        $east = self::client('us-east-1');
        $eu = self::client('eu-west-1');
        $bucket = IntegBucket::create($east, 'eu-west-1', 'loc-con', $eu);
        try {
            $head = $eu->headBucket(new HeadBucketRequest(bucket: $bucket->name));
            self::assertSame('eu-west-1', $head->bucketRegion);

            $location = $east->getBucketLocation(new GetBucketLocationRequest(bucket: $bucket->name));
            self::assertSame('eu-west-1', $location->locationConstraint?->getValue());

            $eu->putObject(new PutObjectRequest(bucket: $bucket->name, key: 'hello', body: 'eu'));
            self::assertSame('eu', (string) $eu->getObject(
                new GetObjectRequest(bucket: $bucket->name, key: 'hello')
            )->body);
        } finally {
            $bucket->destroy();
        }
    }

    // Errors

    public function testMissingKeyMapsToNoSuchKeyWithErrorMetadata(): void
    {
        $this->withBucket('no-key', static function (S3Client $client, string $bucket): void {
            try {
                $client->getObject(new GetObjectRequest(bucket: $bucket, key: 'missing-key.txt'));
                self::fail('GetObject of a missing key should fail.');
            } catch (NoSuchKeyException $e) {
                self::assertSame('NoSuchKey', $e->getAwsErrorCode());
                self::assertSame(404, $e->getHttpStatusCode());
                self::assertNotEmpty($e->getAwsRequestId());
                self::assertNotEmpty($e->getExtendedRequestId());
            }
        });
    }

    public function testMissingBucketMapsToNoSuchBucket(): void
    {
        $this->expectException(NoSuchBucketException::class);

        self::client()->listObjectsV2(new ListObjectsV2Request(
            bucket: IntegEnvironment::bucketName('missing')
        ));
    }

    public function testMissingBucketOnGetObjectHasErrorCode(): void
    {
        try {
            self::client()->getObject(new GetObjectRequest(
                bucket: IntegEnvironment::bucketName('missing'),
                key: 'any.txt'
            ));
            self::fail('GetObject on a missing bucket should fail.');
        } catch (S3Exception $e) {
            self::assertSame('NoSuchBucket', $e->getAwsErrorCode());
            self::assertSame(404, $e->getHttpStatusCode());
        }
    }

    /**
     * Create a bucket, run the test body with a client and the bucket name,
     * and always remove the bucket and its contents afterwards.
     *
     * @param callable(S3Client, string): void $test
     */
    private function withBucket(
        string $short,
        callable $test,
        ?string $region = null,
        bool $forcePathStyle = false,
        ?RecordingHttpClient $http = null
    ): void
    {
        $region ??= self::$region;
        $client = self::client($region, $forcePathStyle, $http);
        $bucket = IntegBucket::create($client, $region, $short);
        try {
            $test($client, $bucket->name);
        } finally {
            $bucket->destroy();
        }
    }

    private static function client(
        ?string $region = null,
        bool $forcePathStyle = false,
        ?RecordingHttpClient $http = null
    ): S3Client
    {
        return new S3Client(new S3ClientConfig(
            forcePathStyle: $forcePathStyle,
            region: $region ?? self::$region,
            httpClient: $http
        ));
    }
}
