<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeVirtualEdgeNetworkGatewayRouteTableRibRequest;
use Aws\Services\Ec2\Output\DescribeVirtualEdgeNetworkGatewayRouteTableRibResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the routing information base (RIB) of a virtual edge network gateway route table. The RIB contains all
 * candidate routes for the route table, including static routes and routes learned from route server peers. For each
 * route, filtered indicates whether the route is filtered out of the forwarding information base (FIB), and
 * filteredReason indicates why. To view only the routes that are applied to traffic, use
 * DescribeVirtualEdgeNetworkGatewayRouteTableFib.
 */
final class DescribeVirtualEdgeNetworkGatewayRouteTableRibOperation implements OperationInterface
{
    public const NAME = 'DescribeVirtualEdgeNetworkGatewayRouteTableRib';
    public const ID = 'com.amazonaws.ec2#DescribeVirtualEdgeNetworkGatewayRouteTableRib';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeVirtualEdgeNetworkGatewayRouteTableRibRequest::class;
    public const OUTPUT_CLASS = DescribeVirtualEdgeNetworkGatewayRouteTableRibResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeVirtualEdgeNetworkGatewayRouteTableRib';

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
            id: 'com.amazonaws.ec2#DescribeVirtualEdgeNetworkGatewayRouteTableRib',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'VirtualEdgeNetworkGatewayRoutes',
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
        return DescribeVirtualEdgeNetworkGatewayRouteTableRibRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeVirtualEdgeNetworkGatewayRouteTableRibResult::schema();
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
        return DescribeVirtualEdgeNetworkGatewayRouteTableRibRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeVirtualEdgeNetworkGatewayRouteTableRibResult::fromMembers($members);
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
