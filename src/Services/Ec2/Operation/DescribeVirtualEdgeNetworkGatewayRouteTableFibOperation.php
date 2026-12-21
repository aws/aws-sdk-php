<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeVirtualEdgeNetworkGatewayRouteTableFibRequest;
use Aws\Services\Ec2\Output\DescribeVirtualEdgeNetworkGatewayRouteTableFibResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the forwarding information base (FIB) of a virtual edge network gateway route table. The FIB contains the
 * routes that are applied to traffic. For more information about viewing all candidate routes, including routes that
 * are filtered out of the FIB, see DescribeVirtualEdgeNetworkGatewayRouteTableRib.
 */
final class DescribeVirtualEdgeNetworkGatewayRouteTableFibOperation implements OperationInterface
{
    public const NAME = 'DescribeVirtualEdgeNetworkGatewayRouteTableFib';
    public const ID = 'com.amazonaws.ec2#DescribeVirtualEdgeNetworkGatewayRouteTableFib';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeVirtualEdgeNetworkGatewayRouteTableFibRequest::class;
    public const OUTPUT_CLASS = DescribeVirtualEdgeNetworkGatewayRouteTableFibResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeVirtualEdgeNetworkGatewayRouteTableFib';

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
            id: 'com.amazonaws.ec2#DescribeVirtualEdgeNetworkGatewayRouteTableFib',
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
        return DescribeVirtualEdgeNetworkGatewayRouteTableFibRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeVirtualEdgeNetworkGatewayRouteTableFibResult::schema();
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
        return DescribeVirtualEdgeNetworkGatewayRouteTableFibRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeVirtualEdgeNetworkGatewayRouteTableFibResult::fromMembers($members);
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
