<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsRequest;
use Aws\Services\Ec2\Output\DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes one or more virtual edge network gateway route table associations.
 */
final class DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsOperation implements OperationInterface
{
    public const NAME = 'DescribeVirtualEdgeNetworkGatewayRouteTableAssociations';
    public const ID = 'com.amazonaws.ec2#DescribeVirtualEdgeNetworkGatewayRouteTableAssociations';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsRequest::class;
    public const OUTPUT_CLASS = DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeVirtualEdgeNetworkGatewayRouteTableAssociations';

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
            id: 'com.amazonaws.ec2#DescribeVirtualEdgeNetworkGatewayRouteTableAssociations',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'VirtualEdgeNetworkGatewayRouteTableAssociations',
                    'pageSize' => 'MaxResults'
                ],
                Schema::T_WAITABLE => [
                    'VirtualEdgeNetworkGatewayRouteTableAssociationCreateComplete' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'VirtualEdgeNetworkGatewayRouteTableAssociations[].State',
                                        'expected' => 'create-complete',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'VirtualEdgeNetworkGatewayRouteTableAssociations[].State',
                                        'expected' => 'create-failed',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'retry',
                                'matcher' => [
                                    'errorType' => 'InvalidVirtualEdgeNetworkGatewayRouteTableAssociationId.NotFound'
                                ]
                            ]
                        ],
                        'minDelay' => 10
                    ],
                    'VirtualEdgeNetworkGatewayRouteTableAssociationDeleteComplete' => [
                        'acceptors' => [
                            [
                                'state' => 'success',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'VirtualEdgeNetworkGatewayRouteTableAssociations[].State',
                                        'expected' => 'delete-complete',
                                        'comparator' => 'allStringEquals'
                                    ]
                                ]
                            ],
                            [
                                'state' => 'failure',
                                'matcher' => [
                                    'output' => [
                                        'path' => 'VirtualEdgeNetworkGatewayRouteTableAssociations[].State',
                                        'expected' => 'delete-failed',
                                        'comparator' => 'anyStringEquals'
                                    ]
                                ]
                            ]
                        ],
                        'minDelay' => 10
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
        return DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsResult::schema();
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
        return DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeVirtualEdgeNetworkGatewayRouteTableAssociationsResult::fromMembers($members);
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
