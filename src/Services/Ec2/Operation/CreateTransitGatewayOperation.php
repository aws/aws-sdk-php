<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateTransitGatewayRequest;
use Aws\Services\Ec2\Output\CreateTransitGatewayResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a transit gateway. You can use a transit gateway to interconnect your virtual private clouds (VPC) and
 * on-premises networks. After the transit gateway enters the available state, you can attach your VPCs and VPN
 * connections to the transit gateway. To attach your VPCs, use CreateTransitGatewayVpcAttachment. To attach a VPN
 * connection, use CreateCustomerGateway to create a customer gateway and specify the ID of the customer gateway and the
 * ID of the transit gateway in a call to CreateVpnConnection. When you create a transit gateway, we create a default
 * transit gateway route table and use it as the default association route table and the default propagation route
 * table. You can use CreateTransitGatewayRouteTable to create additional transit gateway route tables. If you disable
 * automatic route propagation, we do not create a default transit gateway route table. You can use
 * EnableTransitGatewayRouteTablePropagation to propagate routes from a resource attachment to a transit gateway route
 * table. If you disable automatic associations, you can use AssociateTransitGatewayRouteTable to associate a resource
 * attachment with a transit gateway route table.
 */
final class CreateTransitGatewayOperation implements OperationInterface
{
    public const NAME = 'CreateTransitGateway';
    public const ID = 'com.amazonaws.ec2#CreateTransitGateway';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateTransitGatewayRequest::class;
    public const OUTPUT_CLASS = CreateTransitGatewayResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateTransitGateway';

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
            id: 'com.amazonaws.ec2#CreateTransitGateway',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateTransitGatewayRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateTransitGatewayResult::schema();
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
        return CreateTransitGatewayRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateTransitGatewayResult::fromMembers($members);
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
