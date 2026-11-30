<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Sts\Operation;

use Aws\Services\Sts\Exception\ExpiredTokenException;
use Aws\Services\Sts\Exception\RegionDisabledException;
use Aws\Services\Sts\Exception\StsException;
use Aws\Services\Sts\Input\AssumeRootRequest;
use Aws\Services\Sts\Output\AssumeRootResponse;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns a set of short term credentials you can use to perform privileged tasks on a member account in your
 * organization. You must use credentials from an Organizations management account or a delegated administrator account
 * for IAM to call AssumeRoot. You cannot use root user credentials to make this call. Before you can launch a
 * privileged session, you must have centralized root access in your organization. For steps to enable this feature, see
 * Centralize root access for member accounts in the IAM User Guide. The STS global endpoint is not supported for
 * AssumeRoot. You must send this request to a Regional STS endpoint. For more information, see Endpoints. You can track
 * AssumeRoot in CloudTrail logs to determine what actions were performed in a session. For more information, see Track
 * privileged tasks in CloudTrail in the IAM User Guide. When granting access to privileged tasks you should only grant
 * the necessary permissions required to perform that task. For more information, see Security best practices in IAM. In
 * addition, you can use service control policies (SCPs) to manage and limit permissions in your organization. See
 * General examples in the Organizations User Guide for more information on SCPs.
 */
final class AssumeRootOperation implements OperationInterface
{
    public const NAME = 'AssumeRoot';
    public const ID = 'com.amazonaws.sts#AssumeRoot';
    public const SERVICE_ID = 'com.amazonaws.sts#AWSSecurityTokenServiceV20110615';
    public const INPUT_CLASS = AssumeRootRequest::class;
    public const OUTPUT_CLASS = AssumeRootResponse::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4',
        'aws.auth#sigv4a'
    ];
    public const ERRORS = [
        'com.amazonaws.sts#ExpiredTokenException' => 'com.amazonaws.sts#ExpiredTokenException',
        'ExpiredTokenException' => 'com.amazonaws.sts#ExpiredTokenException',
        'com.amazonaws.sts#RegionDisabledException' => 'com.amazonaws.sts#RegionDisabledException',
        'RegionDisabledException' => 'com.amazonaws.sts#RegionDisabledException'
    ];
    public const TARGET = 'AssumeRoot';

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
            id: 'com.amazonaws.sts#AssumeRoot',
            type: ShapeType::Operation,
            traits: [
                Schema::T_ERRORS => self::ERRORS
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AssumeRootRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssumeRootResponse::schema();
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
            ExpiredTokenException::schema(),
            RegionDisabledException::schema()
        ];
    }

    public function createInput(array $members): SerializableStructInterface
    {
        return AssumeRootRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssumeRootResponse::fromMembers($members);
    }

    public function getRequestTarget(): string
    {
        return self::TARGET;
    }

    public function resolveErrorSchema(string $discriminator): ?Schema
    {
        return match ($discriminator) {
            'com.amazonaws.sts#ExpiredTokenException' => ExpiredTokenException::schema(),
            'ExpiredTokenException' => ExpiredTokenException::schema(),
            'com.amazonaws.sts#RegionDisabledException' => RegionDisabledException::schema(),
            'RegionDisabledException' => RegionDisabledException::schema(),
            default => null
        };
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
