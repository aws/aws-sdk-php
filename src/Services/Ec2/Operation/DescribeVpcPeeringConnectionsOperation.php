<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeVpcPeeringConnectionsRequest;
use Aws\Services\Ec2\Output\DescribeVpcPeeringConnectionsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes your VPC peering connections. The default is to describe all your VPC peering connections. Alternatively,
 * you can specify specific VPC peering connection IDs or filter the results to include only the VPC peering connections
 * that match specific criteria.
 */
final class DescribeVpcPeeringConnectionsOperation implements OperationInterface
{
    public const NAME = 'DescribeVpcPeeringConnections';
    public const ID = 'com.amazonaws.ec2#DescribeVpcPeeringConnections';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeVpcPeeringConnectionsRequest::class;
    public const OUTPUT_CLASS = DescribeVpcPeeringConnectionsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeVpcPeeringConnections';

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
            id: 'com.amazonaws.ec2#DescribeVpcPeeringConnections',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'VpcPeeringConnections',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'VpcPeeringConnectionDeleted' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'VpcPeeringConnections[].Status.Code',
                                        'expected' => 'deleted',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'errorType' => 'InvalidVpcPeeringConnectionID.NotFound'
                                ]
                            ]
                        ],
                        'minDelay' => 15
                    ],
                    'VpcPeeringConnectionExists' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'success' => true
                                ]
                            ],
                            [
                                'state' => 'retry',
                                'matcher' => [
                                    'errorType' => 'InvalidVpcPeeringConnectionID.NotFound'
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
        return DescribeVpcPeeringConnectionsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeVpcPeeringConnectionsResult::schema();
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
        return DescribeVpcPeeringConnectionsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeVpcPeeringConnectionsResult::fromMembers($members);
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
