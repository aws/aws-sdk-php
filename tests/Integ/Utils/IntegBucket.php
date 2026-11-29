<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Tests\Integ\Utils;

use Aws\Services\S3\Exception\S3Exception;
use Aws\Services\S3\Input\AbortMultipartUploadRequest;
use Aws\Services\S3\Input\CreateBucketRequest;
use Aws\Services\S3\Input\DeleteBucketRequest;
use Aws\Services\S3\Input\DeleteObjectRequest;
use Aws\Services\S3\Input\HeadBucketRequest;
use Aws\Services\S3\Input\ListMultipartUploadsRequest;
use Aws\Services\S3\Input\ListObjectsV2Request;
use Aws\Services\S3\S3Client;
use Aws\Services\S3\Shape\BucketLocationConstraint;
use Aws\Services\S3\Shape\CreateBucketConfiguration;

/**
 * A test bucket that is always removed, with everything in it.
 *
 * {@see self::create()} registers the bucket before it calls S3, so a bucket
 * that was created but not confirmed is still cleaned up. {@see self::destroy()}
 * accepts any partial state: missing bucket, missing objects, open uploads.
 * {@see self::deletePrefix()} cleans one test's keys out of a shared bucket.
 * Waits use the generated BucketExists and BucketNotExists waiters.
 */
final class IntegBucket
{
    private const WAIT_SECONDS = 60.0;

    /** @var array<string, self> */
    private static array $live = [];

    private function __construct(
        public readonly string $name,
        private readonly S3Client $owner
    ) {}

    /**
     * Create the bucket and wait until it exists.
     *
     * @param S3Client $client Client that sends CreateBucket.
     * @param string $region Region the bucket is created in.
     * @param string $short Short label for the bucket name.
     * @param S3Client|null $owner Client in the bucket's region, used to wait
     *     and to clean up. Defaults to `$client`.
     */
    public static function create(
        S3Client $client,
        string $region,
        string $short,
        ?S3Client $owner = null
    ): self
    {
        $bucket = new self(IntegEnvironment::bucketName($short), $owner ?? $client);
        self::$live[$bucket->name] = $bucket;

        try {
            $client->createBucket(new CreateBucketRequest(
                bucket: $bucket->name,
                createBucketConfiguration: $region === 'us-east-1'
                    ? null
                    : new CreateBucketConfiguration(
                        locationConstraint: BucketLocationConstraint::fromValue($region)
                    )
            ));
            $bucket->owner->waitUntilBucketExists(
                new HeadBucketRequest(bucket: $bucket->name),
                self::WAIT_SECONDS
            );
        } catch (\Throwable $e) {
            $bucket->destroy();
            throw $e;
        }

        return $bucket;
    }

    /**
     * Remove every bucket this run created and did not already remove.
     */
    public static function destroyAll(): void
    {
        foreach (self::$live as $bucket) {
            $bucket->destroy();
        }
    }

    /**
     * Abort open uploads, delete every object, then delete the bucket.
     *
     * Never throws, so a failed delete does not hide a test failure. A
     * failure is written to STDERR with the bucket name. Pass `true` to wait
     * until the bucket is gone, for a test that asserts it.
     */
    public function destroy(bool $waitUntilGone = false): void
    {
        unset(self::$live[$this->name]);

        try {
            $uploads = $this->owner->listMultipartUploads(
                new ListMultipartUploadsRequest(bucket: $this->name)
            );
            foreach ($uploads->uploads ?? [] as $upload) {
                $this->owner->abortMultipartUpload(new AbortMultipartUploadRequest(
                    bucket: $this->name,
                    key: (string) $upload->key,
                    uploadId: (string) $upload->uploadId
                ));
            }

            $token = null;
            do {
                $page = $this->owner->listObjectsV2(new ListObjectsV2Request(
                    bucket: $this->name,
                    continuationToken: $token
                ));
                foreach ($page->contents ?? [] as $object) {
                    $this->owner->deleteObject(new DeleteObjectRequest(
                        bucket: $this->name,
                        key: (string) $object->key
                    ));
                }
                $token = $page->isTruncated === true ? $page->nextContinuationToken : null;
            } while ($token !== null);

            $this->owner->deleteBucket(new DeleteBucketRequest(bucket: $this->name));
            if ($waitUntilGone) {
                $this->owner->waitUntilBucketNotExists(
                    new HeadBucketRequest(bucket: $this->name),
                    self::WAIT_SECONDS
                );
            }
        } catch (S3Exception $e) {
            if ($e->getAwsErrorCode() !== 'NoSuchBucket') {
                $this->report($e);
            }
        } catch (\Throwable $e) {
            $this->report($e);
        }
    }

    /**
     * Abort the open uploads and delete the objects whose key starts with
     * `$prefix`, and keep the bucket.
     *
     * Never throws, so one failed delete does not hide a test failure. A
     * failure is written to STDERR with the bucket name and prefix.
     */
    public function deletePrefix(string $prefix): void
    {
        try {
            $uploads = $this->owner->listMultipartUploads(new ListMultipartUploadsRequest(
                bucket: $this->name,
                prefix: $prefix
            ));
            foreach ($uploads->uploads ?? [] as $upload) {
                $this->owner->abortMultipartUpload(new AbortMultipartUploadRequest(
                    bucket: $this->name,
                    key: (string) $upload->key,
                    uploadId: (string) $upload->uploadId
                ));
            }

            $token = null;
            do {
                $page = $this->owner->listObjectsV2(new ListObjectsV2Request(
                    bucket: $this->name,
                    prefix: $prefix,
                    continuationToken: $token
                ));
                foreach ($page->contents ?? [] as $object) {
                    $this->owner->deleteObject(new DeleteObjectRequest(
                        bucket: $this->name,
                        key: (string) $object->key
                    ));
                }
                $token = $page->isTruncated === true ? $page->nextContinuationToken : null;
            } while ($token !== null);
        } catch (\Throwable $e) {
            \fwrite(
                \STDERR,
                "Could not delete {$prefix}* in test bucket {$this->name}: " . $e::class . "\n"
            );
        }
    }

    private function report(\Throwable $e): void
    {
        \fwrite(\STDERR, "Could not delete test bucket {$this->name}: " . $e::class . "\n");
    }
}
