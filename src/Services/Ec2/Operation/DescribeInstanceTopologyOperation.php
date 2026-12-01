<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeInstanceTopologyRequest;
use Aws\Services\Ec2\Output\DescribeInstanceTopologyResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes a tree-based hierarchy that represents the physical host placement of your EC2 instances within an
 * Availability Zone or Local Zone. You can use this information to determine the relative proximity of your EC2
 * instances within the Amazon Web Services network to support your tightly coupled workloads. Instance topology is
 * supported for specific instance types only. For more information, see Prerequisites for Amazon EC2 instance topology
 * in the Amazon EC2 User Guide. The Amazon EC2 API follows an eventual consistency model due to the distributed nature
 * of the system supporting it. As a result, when you call the DescribeInstanceTopology API command immediately after
 * launching instances, the response might return a null value for capacityBlockId because the data might not have fully
 * propagated across all subsystems. For more information, see Eventual consistency in the Amazon EC2 API in the Amazon
 * EC2 Developer Guide. For more information, see Amazon EC2 topology in the Amazon EC2 User Guide.
 */
final class DescribeInstanceTopologyOperation implements OperationInterface
{
    public const NAME = 'DescribeInstanceTopology';
    public const ID = 'com.amazonaws.ec2#DescribeInstanceTopology';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeInstanceTopologyRequest::class;
    public const OUTPUT_CLASS = DescribeInstanceTopologyResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeInstanceTopology';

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
            id: 'com.amazonaws.ec2#DescribeInstanceTopology',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'Instances',
                    'pageSize' => 'MaxResults'
                ]
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DescribeInstanceTopologyRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeInstanceTopologyResult::schema();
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
        return DescribeInstanceTopologyRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeInstanceTopologyResult::fromMembers($members);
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
