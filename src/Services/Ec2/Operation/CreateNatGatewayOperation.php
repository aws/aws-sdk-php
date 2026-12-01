<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateNatGatewayRequest;
use Aws\Services\Ec2\Output\CreateNatGatewayResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a NAT gateway in the specified subnet. This action creates a network interface in the specified subnet with a
 * private IP address from the IP address range of the subnet. You can create either a public NAT gateway or a private
 * NAT gateway. With a public NAT gateway, internet-bound traffic from a private subnet can be routed to the NAT
 * gateway, so that instances in a private subnet can connect to the internet. With a private NAT gateway, private
 * communication is routed across VPCs and on-premises networks through a transit gateway or virtual private gateway.
 * Common use cases include running large workloads behind a small pool of allowlisted IPv4 addresses, preserving
 * private IPv4 addresses, and communicating between overlapping networks. For more information, see NAT gateways in the
 * Amazon VPC User Guide. When you create a public NAT gateway and assign it an EIP or secondary EIPs, the network
 * border group of the EIPs must match the network border group of the Availability Zone (AZ) that the public NAT
 * gateway is in. If it's not the same, the NAT gateway will fail to launch. You can see the network border group for
 * the subnet's AZ by viewing the details of the subnet. Similarly, you can view the network border group of an EIP by
 * viewing the details of the EIP address. For more information about network border groups and EIPs, see Allocate an
 * Elastic IP address in the Amazon VPC User Guide.
 */
final class CreateNatGatewayOperation implements OperationInterface
{
    public const NAME = 'CreateNatGateway';
    public const ID = 'com.amazonaws.ec2#CreateNatGateway';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateNatGatewayRequest::class;
    public const OUTPUT_CLASS = CreateNatGatewayResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateNatGateway';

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
            id: 'com.amazonaws.ec2#CreateNatGateway',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateNatGatewayRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateNatGatewayResult::schema();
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
        return CreateNatGatewayRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateNatGatewayResult::fromMembers($members);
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
