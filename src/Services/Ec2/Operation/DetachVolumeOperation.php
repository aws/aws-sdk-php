<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DetachVolumeRequest;
use Aws\Services\Ec2\Output\VolumeAttachment;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Detaches an EBS volume from an instance. Make sure to unmount any file systems on the device within your operating
 * system before detaching the volume. Failure to do so can result in the volume becoming stuck in the busy state while
 * detaching. If this happens, detachment can be delayed indefinitely until you unmount the volume, force detachment,
 * reboot the instance, or all three. If an EBS volume is the root device of an instance, it can't be detached while the
 * instance is running. To detach the root volume, stop the instance first. When a volume with an Amazon Web Services
 * Marketplace product code is detached from an instance, the product code is no longer associated with the instance.
 * You can't detach or force detach volumes that are attached to Amazon Web Services-managed resources. Attempting to do
 * this results in the UnsupportedOperationException exception. For more information, see Detach an Amazon EBS volume in
 * the Amazon EBS User Guide.
 */
final class DetachVolumeOperation implements OperationInterface
{
    public const NAME = 'DetachVolume';
    public const ID = 'com.amazonaws.ec2#DetachVolume';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DetachVolumeRequest::class;
    public const OUTPUT_CLASS = VolumeAttachment::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DetachVolume';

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
            id: 'com.amazonaws.ec2#DetachVolume',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DetachVolumeRequest::schema();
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
        return DetachVolumeRequest::fromMembers($members);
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
