<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AttachImageWatermarkRequest;
use Aws\Services\Ec2\Output\AttachImageWatermarkResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Attaches a watermark to a non-public AMI. The watermark is a structured identifier that automatically propagates to
 * all derivative images created through CreateImage, and CopyImage. Only the AMI owner can attach watermarks.
 * Watermarks cannot be added to public AMIs.
 */
final class AttachImageWatermarkOperation implements OperationInterface
{
    public const NAME = 'AttachImageWatermark';
    public const ID = 'com.amazonaws.ec2#AttachImageWatermark';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AttachImageWatermarkRequest::class;
    public const OUTPUT_CLASS = AttachImageWatermarkResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AttachImageWatermark';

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
        return Ec2Exception::class;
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
            id: 'com.amazonaws.ec2#AttachImageWatermark',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AttachImageWatermarkRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AttachImageWatermarkResult::schema();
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
        return AttachImageWatermarkRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AttachImageWatermarkResult::fromMembers($members);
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
