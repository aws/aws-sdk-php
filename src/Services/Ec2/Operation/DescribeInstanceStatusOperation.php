<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeInstanceStatusRequest;
use Aws\Services\Ec2\Output\DescribeInstanceStatusResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the status of the specified instances or all of your instances. By default, only running instances are
 * described, unless you specifically indicate to return the status of all instances. Instance status includes the
 * following components: Status checks - Amazon EC2 performs status checks on running EC2 instances to identify hardware
 * and software issues. For more information, see Status checks for your instances and Troubleshoot instances with
 * failed status checks in the Amazon EC2 User Guide. Application status checks - Amazon EC2 reports application-level
 * health status for instances, indicating whether applications running on the instance are functioning properly.
 * Performance status checks - Amazon EC2 monitors for hardware issues that affect the performance of accelerated
 * computing instances without making the instance unreachable. Performance status checks run only on supported
 * accelerated instance types. For more information, see Status checks for your instances in the Amazon EC2 User Guide.
 * Scheduled events - Amazon EC2 can schedule events (such as reboot, stop, or terminate) for your instances related to
 * hardware issues, software updates, or system maintenance. For more information, see Scheduled events for your
 * instances in the Amazon EC2 User Guide. Instance state - You can manage your instances from the moment you launch
 * them through their termination. For more information, see Instance lifecycle in the Amazon EC2 User Guide. The Amazon
 * EC2 API follows an eventual consistency model. This means that the result of an API command you run that creates or
 * modifies resources might not be immediately available to all subsequent commands you run. For guidance on how to
 * manage eventual consistency, see Eventual consistency in the Amazon EC2 API in the Amazon EC2 Developer Guide. The
 * order of the elements in the response, including those within nested structures, might vary. Applications should not
 * assume the elements appear in a particular order.
 */
final class DescribeInstanceStatusOperation implements OperationInterface
{
    public const NAME = 'DescribeInstanceStatus';
    public const ID = 'com.amazonaws.ec2#DescribeInstanceStatus';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeInstanceStatusRequest::class;
    public const OUTPUT_CLASS = DescribeInstanceStatusResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeInstanceStatus';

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
            id: 'com.amazonaws.ec2#DescribeInstanceStatus',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'InstanceStatuses',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'InstanceStatusOk' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'InstanceStatuses[].InstanceStatus.Status',
                                        'expected' => 'ok',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'retry',
                                'matcher' => [
                                    'errorType' => 'InvalidInstanceID.NotFound'
                                ]
                            ]
                        ],
                        'minDelay' => 15
                    ],
                    'SystemStatusOk' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'InstanceStatuses[].SystemStatus.Status',
                                        'expected' => 'ok',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ]
                        ],
                        'minDelay' => 15
                    ]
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
        return DescribeInstanceStatusRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeInstanceStatusResult::schema();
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
        return DescribeInstanceStatusRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeInstanceStatusResult::fromMembers($members);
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
