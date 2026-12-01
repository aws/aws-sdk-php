<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AttachVolumeRequest;
use Aws\Services\Ec2\Output\VolumeAttachment;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Attaches an Amazon EBS volume to a running or stopped instance, and exposes it to the instance with the specified
 * device name. The maximum number of Amazon EBS volumes that you can attach to an instance depends on the instance
 * type. If you exceed the volume attachment limit for an instance type, the attachment request fails with the
 * AttachmentLimitExceeded error. For more information, see Instance volume limits. After you attach an EBS volume, you
 * must make it available for use. For more information, see Make an EBS volume available for use. If a volume has an
 * Amazon Web Services Marketplace product code: The volume can be attached only to a stopped instance. Amazon Web
 * Services Marketplace product codes are copied from the volume to the instance. You must be subscribed to the product.
 * The instance type and operating system of the instance must support the product. For example, you can't detach a
 * volume from a Windows instance and attach it to a Linux instance. For more information, see Attach an Amazon EBS
 * volume to an instance in the Amazon EBS User Guide.
 */
final class AttachVolumeOperation implements OperationInterface
{
    public const NAME = 'AttachVolume';
    public const ID = 'com.amazonaws.ec2#AttachVolume';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AttachVolumeRequest::class;
    public const OUTPUT_CLASS = VolumeAttachment::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AttachVolume';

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
            id: 'com.amazonaws.ec2#AttachVolume',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AttachVolumeRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return VolumeAttachment::schema();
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
        return AttachVolumeRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return VolumeAttachment::fromMembers($members);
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
