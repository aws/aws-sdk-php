<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DisableRouteServerPropagationRequest;
use Aws\Services\Ec2\Output\DisableRouteServerPropagationResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Disables route propagation from a route server to a specified route table. When enabled, route server propagation
 * installs the routes in the FIB on the route table you've specified. Route server supports IPv4 and IPv6 route
 * propagation. Amazon VPC Route Server simplifies routing for traffic between workloads that are deployed within a VPC
 * and its internet gateways. With this feature, VPC Route Server dynamically updates VPC and internet gateway route
 * tables with your preferred IPv4 or IPv6 routes to achieve routing fault tolerance for those workloads. This enables
 * you to automatically reroute traffic within a VPC, which increases the manageability of VPC routing and
 * interoperability with third-party workloads. Route server supports the follow route table types: VPC route tables not
 * associated with subnets Subnet route tables Internet gateway route tables Route server does not support route tables
 * associated with virtual private gateways. To propagate routes into a transit gateway route table, use Transit Gateway
 * Connect. For more information see Dynamic routing in your VPC with VPC Route Server in the Amazon VPC User Guide.
 */
final class DisableRouteServerPropagationOperation implements OperationInterface
{
    public const NAME = 'DisableRouteServerPropagation';
    public const ID = 'com.amazonaws.ec2#DisableRouteServerPropagation';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DisableRouteServerPropagationRequest::class;
    public const OUTPUT_CLASS = DisableRouteServerPropagationResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DisableRouteServerPropagation';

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
            id: 'com.amazonaws.ec2#DisableRouteServerPropagation',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DisableRouteServerPropagationRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DisableRouteServerPropagationResult::schema();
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
        return DisableRouteServerPropagationRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DisableRouteServerPropagationResult::fromMembers($members);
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
