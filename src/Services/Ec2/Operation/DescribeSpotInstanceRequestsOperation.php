<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeSpotInstanceRequestsRequest;
use Aws\Services\Ec2\Output\DescribeSpotInstanceRequestsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the specified Spot Instance requests. You can use DescribeSpotInstanceRequests to find a running Spot
 * Instance by examining the response. If the status of the Spot Instance is fulfilled, the instance ID appears in the
 * response and contains the identifier of the instance. Alternatively, you can use DescribeInstances with a filter to
 * look for instances where the instance lifecycle is spot. We recommend that you set MaxResults to a value between 5
 * and 1000 to limit the number of items returned. This paginates the output, which makes the list more manageable and
 * returns the items faster. If the list of items exceeds your MaxResults value, then that number of items is returned
 * along with a NextToken value that can be passed to a subsequent DescribeSpotInstanceRequests request to retrieve the
 * remaining items. Spot Instance requests are deleted four hours after they are canceled and their instances are
 * terminated.
 */
final class DescribeSpotInstanceRequestsOperation implements OperationInterface
{
    public const NAME = 'DescribeSpotInstanceRequests';
    public const ID = 'com.amazonaws.ec2#DescribeSpotInstanceRequests';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeSpotInstanceRequestsRequest::class;
    public const OUTPUT_CLASS = DescribeSpotInstanceRequestsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeSpotInstanceRequests';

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
            id: 'com.amazonaws.ec2#DescribeSpotInstanceRequests',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'SpotInstanceRequests',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'SpotInstanceRequestFulfilled' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'SpotInstanceRequests[].Status.Code',
                                        'expected' => 'fulfilled',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'SpotInstanceRequests[].Status.Code',
                                        'expected' => 'request-canceled-and-instance-running',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'SpotInstanceRequests[].Status.Code',
                                        'expected' => 'schedule-expired',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'SpotInstanceRequests[].Status.Code',
                                        'expected' => 'canceled-before-fulfillment',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'SpotInstanceRequests[].Status.Code',
                                        'expected' => 'bad-parameters',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'SpotInstanceRequests[].Status.Code',
                                        'expected' => 'system-error',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'retry',
                                'matcher' => [
                                    'errorType' => 'InvalidSpotInstanceRequestID.NotFound'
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
        return DescribeSpotInstanceRequestsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeSpotInstanceRequestsResult::schema();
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
        return DescribeSpotInstanceRequestsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeSpotInstanceRequestsResult::fromMembers($members);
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
