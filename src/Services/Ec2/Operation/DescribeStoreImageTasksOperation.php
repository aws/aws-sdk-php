<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeStoreImageTasksRequest;
use Aws\Services\Ec2\Output\DescribeStoreImageTasksResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the progress of the AMI store tasks. You can describe the store tasks for specified AMIs. If you don't
 * specify the AMIs, you get a paginated list of store tasks from the last 31 days. For each AMI task, the response
 * indicates if the task is InProgress, Completed, or Failed. For tasks InProgress, the response shows the estimated
 * progress as a percentage. Tasks are listed in reverse chronological order. Currently, only tasks from the past 31
 * days can be viewed. To use this API, you must have the required permissions. For more information, see Permissions
 * for storing and restoring AMIs using S3 in the Amazon EC2 User Guide. For more information, see Store and restore an
 * AMI using S3 in the Amazon EC2 User Guide.
 */
final class DescribeStoreImageTasksOperation implements OperationInterface
{
    public const NAME = 'DescribeStoreImageTasks';
    public const ID = 'com.amazonaws.ec2#DescribeStoreImageTasks';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeStoreImageTasksRequest::class;
    public const OUTPUT_CLASS = DescribeStoreImageTasksResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeStoreImageTasks';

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
            id: 'com.amazonaws.ec2#DescribeStoreImageTasks',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'StoreImageTaskResults',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'StoreImageTaskComplete' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'StoreImageTaskResults[].StoreTaskState',
                                        'expected' => 'Completed',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'StoreImageTaskResults[].StoreTaskState',
                                        'expected' => 'Failed',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'retry',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'StoreImageTaskResults[].StoreTaskState',
                                        'expected' => 'InProgress',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ]
                        ],
                        'minDelay' => 5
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
        return DescribeStoreImageTasksRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeStoreImageTasksResult::schema();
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
        return DescribeStoreImageTasksRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeStoreImageTasksResult::fromMembers($members);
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
