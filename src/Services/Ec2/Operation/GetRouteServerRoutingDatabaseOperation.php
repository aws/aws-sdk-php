<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\GetRouteServerRoutingDatabaseRequest;
use Aws\Services\Ec2\Output\GetRouteServerRoutingDatabaseResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Gets the routing database for the specified route server. The Routing Information Base (RIB) serves as a database
 * that stores all the routing information and network topology data collected by a router or routing system, such as
 * routes learned from BGP peers. The RIB is constantly updated as new routing information is received or existing
 * routes change. This ensures that the route server always has the most current view of the network topology and can
 * make optimal routing decisions. Amazon VPC Route Server simplifies routing for traffic between workloads that are
 * deployed within a VPC and its internet gateways. With this feature, VPC Route Server dynamically updates VPC and
 * internet gateway route tables with your preferred IPv4 or IPv6 routes to achieve routing fault tolerance for those
 * workloads. This enables you to automatically reroute traffic within a VPC, which increases the manageability of VPC
 * routing and interoperability with third-party workloads. Route server supports the follow route table types: VPC
 * route tables not associated with subnets Subnet route tables Internet gateway route tables Route server does not
 * support route tables associated with virtual private gateways. To propagate routes into a transit gateway route
 * table, use Transit Gateway Connect.
 */
final class GetRouteServerRoutingDatabaseOperation implements OperationInterface
{
    public const NAME = 'GetRouteServerRoutingDatabase';
    public const ID = 'com.amazonaws.ec2#GetRouteServerRoutingDatabase';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = GetRouteServerRoutingDatabaseRequest::class;
    public const OUTPUT_CLASS = GetRouteServerRoutingDatabaseResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'GetRouteServerRoutingDatabase';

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
            id: 'com.amazonaws.ec2#GetRouteServerRoutingDatabase',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetRouteServerRoutingDatabaseRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetRouteServerRoutingDatabaseResult::schema();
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
        return GetRouteServerRoutingDatabaseRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetRouteServerRoutingDatabaseResult::fromMembers($members);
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
