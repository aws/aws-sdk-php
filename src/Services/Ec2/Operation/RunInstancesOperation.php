<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\RunInstancesRequest;
use Aws\Services\Ec2\Output\Reservation;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Launches the specified number of instances using an AMI for which you have permissions. You can specify a number of
 * options, or leave the default options. The following rules apply: If you don't specify a subnet ID, we choose a
 * default subnet from your default VPC for you. If you don't have a default VPC, you must specify a subnet ID in the
 * request. All instances have a network interface with a primary private IPv4 address. If you don't specify this
 * address, we choose one from the IPv4 range of your subnet. Not all instance types support IPv6 addresses. For more
 * information, see Instance types. If you don't specify a security group ID, we use the default security group for the
 * VPC. For more information, see Security groups. If any of the AMIs have a product code attached for which the user
 * has not subscribed, the request fails. You can create a launch template, which is a resource that contains the
 * parameters to launch an instance. When you launch an instance using RunInstances, you can specify the launch template
 * instead of specifying the launch parameters. To ensure faster instance launches, break up large requests into smaller
 * batches. For example, create five separate launch requests for 100 instances each instead of one launch request for
 * 500 instances. RunInstances is subject to both request rate limiting and resource rate limiting. For more
 * information, see Request throttling. An instance is ready for you to use when it's in the running state. You can
 * check the state of your instance using DescribeInstances. You can tag instances and EBS volumes during launch, after
 * launch, or both. For more information, see CreateTags and Tagging your Amazon EC2 resources. Linux instances have
 * access to the public key of the key pair at boot. You can use this key to provide secure access to the instance.
 * Amazon EC2 public images use this feature to provide secure access without passwords. For more information, see Key
 * pairs. For troubleshooting, see What to do if an instance immediately terminates, and Troubleshooting connecting to
 * your instance.
 */
final class RunInstancesOperation implements OperationInterface
{
    public const NAME = 'RunInstances';
    public const ID = 'com.amazonaws.ec2#RunInstances';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = RunInstancesRequest::class;
    public const OUTPUT_CLASS = Reservation::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'RunInstances';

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
            id: 'com.amazonaws.ec2#RunInstances',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return RunInstancesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return Reservation::schema();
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
        return RunInstancesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return Reservation::fromMembers($members);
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
