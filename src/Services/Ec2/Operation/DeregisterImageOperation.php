<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DeregisterImageRequest;
use Aws\Services\Ec2\Output\DeregisterImageResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Deregisters the specified AMI. A deregistered AMI can't be used to launch new instances. If a deregistered EBS-backed
 * AMI matches a Recycle Bin retention rule, it moves to the Recycle Bin for the specified retention period. It can be
 * restored before its retention period expires, after which it is permanently deleted. If the deregistered AMI doesn't
 * match a retention rule, it is permanently deleted immediately. For more information, see Recover deleted Amazon EBS
 * snapshots and EBS-backed AMIs with Recycle Bin in the Amazon EBS User Guide. When deregistering an EBS-backed AMI,
 * you can optionally delete its associated snapshots at the same time. However, if a snapshot is associated with
 * multiple AMIs, it won't be deleted even if specified for deletion, although the AMI will still be deregistered.
 * Deregistering an AMI does not delete the following: Instances already launched from the AMI. You'll continue to incur
 * usage costs for the instances until you terminate them. For EBS-backed AMIs: Snapshots that are associated with
 * multiple AMIs. You'll continue to incur snapshot storage costs. For instance store-backed AMIs: The files uploaded to
 * Amazon S3 during AMI creation. You'll continue to incur S3 storage costs. For more information, see Deregister an
 * Amazon EC2 AMI in the Amazon EC2 User Guide.
 */
final class DeregisterImageOperation implements OperationInterface
{
    public const NAME = 'DeregisterImage';
    public const ID = 'com.amazonaws.ec2#DeregisterImage';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DeregisterImageRequest::class;
    public const OUTPUT_CLASS = DeregisterImageResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DeregisterImage';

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
            id: 'com.amazonaws.ec2#DeregisterImage',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DeregisterImageRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DeregisterImageResult::schema();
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
        return DeregisterImageRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DeregisterImageResult::fromMembers($members);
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
