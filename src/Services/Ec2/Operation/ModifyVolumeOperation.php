<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyVolumeRequest;
use Aws\Services\Ec2\Output\ModifyVolumeResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * You can modify several parameters of an existing EBS volume, including volume size, volume type, and IOPS capacity.
 * If your EBS volume is attached to a current-generation EC2 instance type, you might be able to apply these changes
 * without stopping the instance or detaching the volume from it. For more information about modifying EBS volumes, see
 * Amazon EBS Elastic Volumes in the Amazon EBS User Guide. When you complete a resize operation on your volume, you
 * need to extend the volume's file-system size to take advantage of the new storage capacity. For more information, see
 * Extend the file system. For more information, see Monitor the progress of volume modifications in the Amazon EBS User
 * Guide. With previous-generation instance types, resizing an EBS volume might require detaching and reattaching the
 * volume or stopping and restarting the instance. After you initiate a volume modification, you must wait for that
 * modification to reach the completed state before you can initiate another modification for the same volume. You can
 * modify a volume up to four times within a rolling 24-hour period, as long as the volume is in the in-use or available
 * state, and all previous modifications for that volume are completed. If you exceed this limit, you get an error
 * message that indicates when you can perform your next modification.
 */
final class ModifyVolumeOperation implements OperationInterface
{
    public const NAME = 'ModifyVolume';
    public const ID = 'com.amazonaws.ec2#ModifyVolume';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyVolumeRequest::class;
    public const OUTPUT_CLASS = ModifyVolumeResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyVolume';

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
            id: 'com.amazonaws.ec2#ModifyVolume',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyVolumeRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyVolumeResult::schema();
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
        return ModifyVolumeRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyVolumeResult::fromMembers($members);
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
