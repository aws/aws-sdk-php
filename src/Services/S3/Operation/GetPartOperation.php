<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\S3\Operation;

use Aws\Services\S3\Exception\InvalidObjectStateException;
use Aws\Services\S3\Exception\NoSuchBucketException;
use Aws\Services\S3\Exception\NoSuchPartException;
use Aws\Services\S3\Exception\NoSuchUploadException;
use Aws\Services\S3\Exception\S3Exception;
use Aws\Services\S3\Input\GetPartRequest;
use Aws\Services\S3\Output\GetPartOutput;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Retrieves a single part of an in-progress or completed multipart upload. Before retrieving any part corresponding to
 * an upload ID, a multipart upload must be initiated (see CreateMultipartUpload). In response to the initiate request,
 * S3 returns an upload ID, a unique identifier that must be included in the GetPart request. Part numbers can be any
 * number from 1 to 10,000, inclusive. A part number uniquely identifies a part and also defines its position within the
 * object being created. The GetPart request must specify the full key name for the object. To retrieve a specific range
 * of bytes from a part, use the Range header to specify the byte range (for example, bytes=0-9). Both the
 * virtual-hosted-style requests and the path-style requests are supported. For a virtual hosted-style request example,
 * the object photos/2006/February/sample.jpg is specified as /photos/2006/February/sample.jpg. For a path-style request
 * example, the object photos/2006/February/sample.jpg in the bucket named examplebucket is specified as
 * /examplebucket/photos/2006/February/sample.jpg. For more information about request types, see HTTP Host Header Bucket
 * Specification in the Amazon S3 User Guide. Permissions General purpose bucket permissions - The s3:GetObject
 * permission is required to use GetPart for unversioned objects or uploads. For versioned objects or uploads, the
 * s3:GetObjectVersion permission is required instead. For all requests to in-progress multipart uploads, the
 * s3:GetIncompleteUpload permission is also required. For more information, see Specifying permissions in a policy in
 * the Amazon S3 User Guide. Storage classes For completed multipart uploads, GetPart does not support retrieving a part
 * from an object that is stored in the S3 Glacier Flexible Retrieval storage class, the S3 Glacier Deep Archive storage
 * class, or objects in the Archive Access tier or Deep Archive Access tier of the S3 Intelligent-Tiering storage class.
 * Such requests will return an InvalidObjectState error. Restoring is not supported for GetPart. For more information
 * about storage classes, see Using Amazon S3 storage classes in the Amazon S3 User Guide. Encryption Encryption request
 * headers, like x-amz-server-side-encryption, should not be sent for the GetPart requests, if your object uses
 * server-side encryption with Amazon S3 managed encryption keys (SSE-S3), server-side encryption with Key Management
 * Service (KMS) keys (SSE-KMS), or dual-layer server-side encryption with Amazon Web Services KMS keys (DSSE-KMS). If
 * you include the header in your GetPart requests for the object that uses these types of keys, you’ll get an HTTP
 * 400 Bad Request error. Server-side encryption with customer-provided keys (SSE-C) is not supported for GetPart.
 * GetPart is only supported for Amazon S3 general purpose buckets. It is not supported for Amazon S3 on Outposts, S3
 * directory buckets, and S3 Access Points. GetPart is only supported for multipart uploads that were initiated after
 * November 29, 2026, 00:00 UTC. GetPart is also not supported for multipart uploads completed with non-consecutive part
 * numbers. Use GetObject instead. The following operations are related to GetPart: CreateMultipartUpload UploadPart
 * CompleteMultipartUpload AbortMultipartUpload ListParts ListMultipartUploads You must URL encode any signed header
 * values that contain spaces. For example, if your header value is my file.txt, containing two spaces after my, you
 * must URL encode this value to my%20%20file.txt.
 */
final class GetPartOperation implements OperationInterface
{
    public const NAME = 'GetPart';
    public const ID = 'com.amazonaws.s3#GetPart';
    public const SERVICE_ID = 'com.amazonaws.s3#AmazonS3';
    public const INPUT_CLASS = GetPartRequest::class;
    public const OUTPUT_CLASS = GetPartOutput::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [
        'com.amazonaws.s3#InvalidObjectState' => 'com.amazonaws.s3#InvalidObjectState',
        'InvalidObjectState' => 'com.amazonaws.s3#InvalidObjectState',
        'com.amazonaws.s3#NoSuchBucket' => 'com.amazonaws.s3#NoSuchBucket',
        'NoSuchBucket' => 'com.amazonaws.s3#NoSuchBucket',
        'com.amazonaws.s3#NoSuchPart' => 'com.amazonaws.s3#NoSuchPart',
        'NoSuchPart' => 'com.amazonaws.s3#NoSuchPart',
        'com.amazonaws.s3#NoSuchUpload' => 'com.amazonaws.s3#NoSuchUpload',
        'NoSuchUpload' => 'com.amazonaws.s3#NoSuchUpload'
    ];

    private static ?self $INSTANCE = null;
    private static ?Schema $SCHEMA = null;

    public static function instance(): self
    {
        return self::$INSTANCE ??= new self();
    }

    private function __construct() {}

    public function getName(): string
    {
        return self::NAME;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function getServiceId(): string
    {
        return self::SERVICE_ID;
    }

    public function getServiceExceptionClass(): string
    {
        return S3Exception::class;
    }

    public function getRuntimeIdentity(): string
    {
        return self::class;
    }

    public function getEffectiveAuthSchemes(): array
    {
        return self::AUTH_SCHEMES;
    }

    /**
     * Get the shape schema.
     */
    public static function schema(): Schema
    {
        return self::$SCHEMA ??= new Schema(
            id: 'com.amazonaws.s3#GetPart',
            type: ShapeType::Operation,
            traits: [
                Schema::T_HTTP => [
                    'method' => 'GET',
                    'uri' => '/{Key+}?part',
                    'code' => 200,
                    'pathSegments' => [['/', null, false], [null, 1, true]],
                    'pathQueryString' => 'part'
                ],
                Schema::T_ERRORS => self::ERRORS,
                28 => ['requestValidationModeMember' => 'ChecksumMode', 'responseAlgorithms' => ['CRC64NVME', 'CRC32', 'CRC32C', 'SHA256', 'SHA1', 'SHA512', 'MD5', 'XXHASH64', 'XXHASH3', 'XXHASH128']]
            ],
            traitsById: [
                'aws.protocols#httpChecksum' => ['requestValidationModeMember' => 'ChecksumMode', 'responseAlgorithms' => ['CRC64NVME', 'CRC32', 'CRC32C', 'SHA256', 'SHA1', 'SHA512', 'MD5', 'XXHASH64', 'XXHASH3', 'XXHASH128']]
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetPartRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetPartOutput::schema();
    }

    public function getOutputSchema(): Schema
    {
        return self::outputSchema();
    }

    /**
     * @return list<Schema> Modeled error schemas.
     */
    public function getErrorSchemas(): array
    {
        return [
            InvalidObjectStateException::schema(),
            NoSuchBucketException::schema(),
            NoSuchPartException::schema(),
            NoSuchUploadException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetPartRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetPartOutput::fromMembers($members);
    }

    public function getRequestTarget(): ?string
    {
        return null;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.s3#InvalidObjectState' => InvalidObjectStateException::schema(),
            'InvalidObjectState' => InvalidObjectStateException::schema(),
            'com.amazonaws.s3#NoSuchBucket' => NoSuchBucketException::schema(),
            'NoSuchBucket' => NoSuchBucketException::schema(),
            'com.amazonaws.s3#NoSuchPart' => NoSuchPartException::schema(),
            'NoSuchPart' => NoSuchPartException::schema(),
            'com.amazonaws.s3#NoSuchUpload' => NoSuchUploadException::schema(),
            'NoSuchUpload' => NoSuchUploadException::schema(),
            default => null
        };
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): Schema
    {
        return GetPartOutput::schema()->getMembersByIndex()[0];
    }
}
