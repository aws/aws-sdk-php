<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyVpnConnectionRequest;
use Aws\Services\Ec2\Output\ModifyVpnConnectionResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the customer gateway or the target gateway of an Amazon Web Services Site-to-Site VPN connection. To modify
 * the target gateway, the following migration options are available: An existing virtual private gateway to a new
 * virtual private gateway An existing virtual private gateway to a transit gateway An existing transit gateway to a new
 * transit gateway An existing transit gateway to a virtual private gateway Before you perform the migration to the new
 * gateway, you must configure the new gateway. Use CreateVpnGateway to create a virtual private gateway, or
 * CreateTransitGateway to create a transit gateway. This step is required when you migrate from a virtual private
 * gateway with static routes to a transit gateway. You must delete the static routes before you migrate to the new
 * gateway. Keep a copy of the static route before you delete it. You will need to add back these routes to the transit
 * gateway after the VPN connection migration is complete. After you migrate to the new gateway, you might need to
 * modify your VPC route table. Use CreateRoute and DeleteRoute to make the changes described in Update VPC route tables
 * in the Amazon Web Services Site-to-Site VPN User Guide. When the new gateway is a transit gateway, modify the transit
 * gateway route table to allow traffic between the VPC and the Amazon Web Services Site-to-Site VPN connection. Use
 * CreateTransitGatewayRoute to add the routes. If you deleted VPN static routes, you must add the static routes to the
 * transit gateway route table. After you perform this operation, the VPN endpoint's IP addresses on the Amazon Web
 * Services side and the tunnel options remain intact. Your Amazon Web Services Site-to-Site VPN connection will be
 * temporarily unavailable for a brief period while we provision the new endpoints.
 */
final class ModifyVpnConnectionOperation implements OperationInterface
{
    public const NAME = 'ModifyVpnConnection';
    public const ID = 'com.amazonaws.ec2#ModifyVpnConnection';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyVpnConnectionRequest::class;
    public const OUTPUT_CLASS = ModifyVpnConnectionResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyVpnConnection';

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
            id: 'com.amazonaws.ec2#ModifyVpnConnection',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyVpnConnectionRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyVpnConnectionResult::schema();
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
        return ModifyVpnConnectionRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyVpnConnectionResult::fromMembers($members);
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
