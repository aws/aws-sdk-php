<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AttachClassicLinkVpcRequest;
use Aws\Services\Ec2\Output\AttachClassicLinkVpcResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * This action is deprecated. Links an EC2-Classic instance to a ClassicLink-enabled VPC through one or more of the VPC
 * security groups. You cannot link an EC2-Classic instance to more than one VPC at a time. You can only link an
 * instance that's in the running state. An instance is automatically unlinked from a VPC when it's stopped - you can
 * link it to the VPC again when you restart it. After you've linked an instance, you cannot change the VPC security
 * groups that are associated with it. To change the security groups, you must first unlink the instance, and then link
 * it again. Linking your instance to a VPC is sometimes referred to as attaching your instance.
 */
final class AttachClassicLinkVpcOperation implements OperationInterface
{
    public const NAME = 'AttachClassicLinkVpc';
    public const ID = 'com.amazonaws.ec2#AttachClassicLinkVpc';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AttachClassicLinkVpcRequest::class;
    public const OUTPUT_CLASS = AttachClassicLinkVpcResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AttachClassicLinkVpc';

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
            id: 'com.amazonaws.ec2#AttachClassicLinkVpc',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AttachClassicLinkVpcRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AttachClassicLinkVpcResult::schema();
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
        return AttachClassicLinkVpcRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AttachClassicLinkVpcResult::fromMembers($members);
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
