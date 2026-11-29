<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\GetCallerIdentityRequest;
use Aws\Services\Sts\Output\GetCallerIdentityResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns details about the IAM user or role whose credentials are used to call the operation. No permissions are
 * required to perform this operation. If an administrator attaches a policy to your identity that explicitly denies
 * access to the sts:GetCallerIdentity action, you can still perform this operation. Permissions are not required
 * because the same information is returned when access is denied. To view an example response, see I Am Not Authorized
 * to Perform: iam:DeleteVirtualMFADevice in the IAM User Guide.
 */
final class GetCallerIdentityOperation implements OperationInterface
{
    public const NAME = 'GetCallerIdentity';
    public const ID = 'com.amazonaws.sts#GetCallerIdentity';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = GetCallerIdentityRequest::class;
    public const OUTPUT_CLASS = GetCallerIdentityResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [];
    public const TARGET = 'GetCallerIdentity';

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
            id: 'com.amazonaws.sts#GetCallerIdentity',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetCallerIdentityRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetCallerIdentityResponse::schema();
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
        return GetCallerIdentityRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetCallerIdentityResponse::fromMembers($members);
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
