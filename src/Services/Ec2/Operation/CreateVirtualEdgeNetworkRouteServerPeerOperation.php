<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateVirtualEdgeNetworkRouteServerPeerRequest;
use Aws\Services\Ec2\Output\CreateVirtualEdgeNetworkRouteServerPeerResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a virtual edge network route server peer in a secondary subnet. A route server peer authorizes Border Gateway
 * Protocol (BGP) sessions between a route server endpoint and your instances that run a BGP daemon in the secondary
 * subnet. Each secondary subnet has two route server endpoints, endpoint-1 and endpoint-2. Each route server peer
 * connects to one endpoint, so for redundancy, create a route server peer for each endpoint with the same settings.
 */
final class CreateVirtualEdgeNetworkRouteServerPeerOperation implements OperationInterface
{
    public const NAME = 'CreateVirtualEdgeNetworkRouteServerPeer';
    public const ID = 'com.amazonaws.ec2#CreateVirtualEdgeNetworkRouteServerPeer';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateVirtualEdgeNetworkRouteServerPeerRequest::class;
    public const OUTPUT_CLASS = CreateVirtualEdgeNetworkRouteServerPeerResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateVirtualEdgeNetworkRouteServerPeer';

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
            id: 'com.amazonaws.ec2#CreateVirtualEdgeNetworkRouteServerPeer',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateVirtualEdgeNetworkRouteServerPeerRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateVirtualEdgeNetworkRouteServerPeerResult::schema();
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
        return CreateVirtualEdgeNetworkRouteServerPeerRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateVirtualEdgeNetworkRouteServerPeerResult::fromMembers($members);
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
