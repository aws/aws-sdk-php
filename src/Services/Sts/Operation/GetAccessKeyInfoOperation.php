<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\GetAccessKeyInfoRequest;
use Aws\Services\Sts\Output\GetAccessKeyInfoResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns the account identifier for the specified access key ID. Access keys consist of two parts: an access key ID
 * (for example, AKIAIOSFODNN7EXAMPLE) and a secret access key (for example, wJalrXUtnFEMI/K7MDENG/bPxRfiCYEXAMPLEKEY).
 * For more information about access keys, see Managing Access Keys for IAM Users in the IAM User Guide. When you pass
 * an access key ID to this operation, it returns the ID of the Amazon Web Services account to which the keys belong.
 * Access key IDs beginning with AKIA are long-term credentials for an IAM user or the Amazon Web Services account root
 * user. Access key IDs beginning with ASIA are temporary credentials that are created using STS operations. If the
 * account in the response belongs to you, you can sign in as the root user and review your root user access keys. Then,
 * you can pull a credentials report to learn which IAM user owns the keys. To learn who requested the temporary
 * credentials for an ASIA access key, view the STS events in your CloudTrail logs in the IAM User Guide. This operation
 * does not indicate the state of the access key. The key might be active, inactive, or deleted. Active keys might not
 * have permissions to perform an operation. Providing a deleted access key might return an error that the key doesn't
 * exist.
 */
final class GetAccessKeyInfoOperation implements OperationInterface
{
    public const NAME = 'GetAccessKeyInfo';
    public const ID = 'com.amazonaws.sts#GetAccessKeyInfo';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = GetAccessKeyInfoRequest::class;
    public const OUTPUT_CLASS = GetAccessKeyInfoResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [];
    public const TARGET = 'GetAccessKeyInfo';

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
        return StsException::class;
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
            id: 'com.amazonaws.sts#GetAccessKeyInfo',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetAccessKeyInfoRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetAccessKeyInfoResponse::schema();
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
        return [];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return GetAccessKeyInfoRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetAccessKeyInfoResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return null;
    }

    public function getInputStreamMember(): ?Schema
    {
        return null;
    }

    public function getOutputStreamMember(): ?Schema
    {
        return null;
    }
}
