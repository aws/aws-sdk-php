<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\StopInstancesRequest;
use Aws\Services\Ec2\Output\StopInstancesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Stops an Amazon EBS-backed instance. You can restart your instance at any time using the StartInstances API. For more
 * information, see Stop and start Amazon EC2 instances in the Amazon EC2 User Guide. When you stop or hibernate an
 * instance, we shut it down. By default, this includes a graceful operating system (OS) shutdown. To bypass the
 * graceful shutdown, use the skipOsShutdown parameter; however, this might risk data integrity. You can use the
 * StopInstances operation together with the Hibernate parameter to hibernate an instance if the instance is enabled for
 * hibernation and meets the hibernation prerequisites. Stopping an instance doesn't preserve data stored in RAM, while
 * hibernation does. If hibernation fails, a normal shutdown occurs. For more information, see Hibernate your Amazon EC2
 * instance in the Amazon EC2 User Guide. If your instance appears stuck in the stopping state, there might be an issue
 * with the underlying host computer. You can use the StopInstances operation together with the Force parameter to force
 * stop your instance. For more information, see Troubleshoot Amazon EC2 instance stop issues in the Amazon EC2 User
 * Guide. Stopping and hibernating an instance differs from rebooting or terminating it. For example, a stopped or
 * hibernated instance retains its root volume and any data volumes, unlike terminated instances where these volumes are
 * automatically deleted. For more information about the differences between stopping, hibernating, rebooting, and
 * terminating instances, see Amazon EC2 instance state changes in the Amazon EC2 User Guide. We don't charge for
 * instance usage or data transfer fees when an instance is stopped. However, the root volume and any data volumes
 * remain and continue to persist your data, and you're charged for volume usage. Every time you start your instance,
 * Amazon EC2 charges a one-minute minimum for instance usage, followed by per-second billing. You can't stop or
 * hibernate instance store-backed instances.
 */
final class StopInstancesOperation implements OperationInterface
{
    public const NAME = 'StopInstances';
    public const ID = 'com.amazonaws.ec2#StopInstances';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = StopInstancesRequest::class;
    public const OUTPUT_CLASS = StopInstancesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'StopInstances';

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
            id: 'com.amazonaws.ec2#StopInstances',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return StopInstancesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return StopInstancesResult::schema();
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
        return StopInstancesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return StopInstancesResult::fromMembers($members);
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
