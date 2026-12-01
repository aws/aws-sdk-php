<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\StartInstancesRequest;
use Aws\Services\Ec2\Output\StartInstancesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Starts an Amazon EBS-backed instance that you've previously stopped. Instances that use Amazon EBS volumes as their
 * root devices can be quickly stopped and started. When an instance is stopped, the compute resources are released and
 * you are not billed for instance usage. However, your root partition Amazon EBS volume remains and continues to
 * persist your data, and you are charged for Amazon EBS volume usage. You can restart your instance at any time. Every
 * time you start your instance, Amazon EC2 charges a one-minute minimum for instance usage, and thereafter charges per
 * second for instance usage. Before stopping an instance, make sure it is in a state from which it can be restarted.
 * Stopping an instance does not preserve data stored in RAM. Performing this operation on an instance that uses an
 * instance store as its root device returns an error. If you attempt to start a T3 instance with host tenancy and the
 * unlimited CPU credit option, the request fails. The unlimited CPU credit option is not supported on Dedicated Hosts.
 * Before you start the instance, either change its CPU credit option to standard, or change its tenancy to default or
 * dedicated. For more information, see Stop and start Amazon EC2 instances in the Amazon EC2 User Guide.
 */
final class StartInstancesOperation implements OperationInterface
{
    public const NAME = 'StartInstances';
    public const ID = 'com.amazonaws.ec2#StartInstances';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = StartInstancesRequest::class;
    public const OUTPUT_CLASS = StartInstancesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'StartInstances';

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
            id: 'com.amazonaws.ec2#StartInstances',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return StartInstancesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return StartInstancesResult::schema();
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
        return StartInstancesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return StartInstancesResult::fromMembers($members);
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
