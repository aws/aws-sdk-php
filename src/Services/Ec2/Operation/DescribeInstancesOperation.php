<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeInstancesRequest;
use Aws\Services\Ec2\Output\DescribeInstancesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the specified instances or all instances. If you specify instance IDs, the output includes information for
 * only the specified instances. If you specify filters, the output includes information for only those instances that
 * meet the filter criteria. If you do not specify instance IDs or filters, the output includes information for all
 * instances, which can affect performance. We recommend that you use pagination to ensure that the operation returns
 * quickly and successfully. The response includes SQL license exemption status information for instances registered
 * with the SQL LE service, providing visibility into license exemption configuration and status. If you specify an
 * instance ID that is not valid, an error is returned. If you specify an instance that you do not own, it is not
 * included in the output. Recently terminated instances might appear in the returned results. This interval is usually
 * less than one hour. If you describe instances in the rare case where an Availability Zone is experiencing a service
 * disruption and you specify instance IDs that are in the affected zone, or do not specify any instance IDs at all, the
 * call fails. If you describe instances and specify only instance IDs that are in an unaffected zone, the call works
 * normally. The Amazon EC2 API follows an eventual consistency model. This means that the result of an API command you
 * run that creates or modifies resources might not be immediately available to all subsequent commands you run. For
 * guidance on how to manage eventual consistency, see Eventual consistency in the Amazon EC2 API in the Amazon EC2
 * Developer Guide. We strongly recommend using only paginated requests. Unpaginated requests are susceptible to
 * throttling and timeouts. The order of the elements in the response, including those within nested structures, might
 * vary. Applications should not assume the elements appear in a particular order.
 */
final class DescribeInstancesOperation implements OperationInterface
{
    public const NAME = 'DescribeInstances';
    public const ID = 'com.amazonaws.ec2#DescribeInstances';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeInstancesRequest::class;
    public const OUTPUT_CLASS = DescribeInstancesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeInstances';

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
            id: 'com.amazonaws.ec2#DescribeInstances',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'Reservations',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'InstanceExists' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'length(Reservations[]) > `0`',
                                        'expected' => 'true',
                                        'comparator' => 'booleanEquals'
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
                        'minDelay' => 5
                    ],
                    'InstanceRunning' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'running',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'shutting-down',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'terminated',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'stopping',
                                        'comparator' => 'anyStringEquals'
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
                    'InstanceStopped' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'stopped',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'pending',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'terminated',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ]
                        ],
                        'minDelay' => 15
                    ],
                    'InstanceTerminated' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'terminated',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'pending',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'Reservations[].Instances[].State.Name',
                                        'expected' => 'stopping',
                                        'comparator' => 'anyStringEquals'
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
        return DescribeInstancesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeInstancesResult::schema();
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
        return DescribeInstancesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeInstancesResult::fromMembers($members);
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
