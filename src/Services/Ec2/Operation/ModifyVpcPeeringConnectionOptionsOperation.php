<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyVpcPeeringConnectionOptionsRequest;
use Aws\Services\Ec2\Output\ModifyVpcPeeringConnectionOptionsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the VPC peering connection options on one side of a VPC peering connection. If the peered VPCs are in the
 * same Amazon Web Services account, you can enable DNS resolution for queries from the local VPC. This ensures that
 * queries from the local VPC resolve to private IP addresses in the peer VPC. This option is not available if the
 * peered VPCs are in different Amazon Web Services accounts or different Regions. For peered VPCs in different Amazon
 * Web Services accounts, each Amazon Web Services account owner must initiate a separate request to modify the peering
 * connection options. For inter-region peering connections, you must use the Region for the requester VPC to modify the
 * requester VPC peering options and the Region for the accepter VPC to modify the accepter VPC peering options. To
 * verify which VPCs are the accepter and the requester for a VPC peering connection, use the
 * DescribeVpcPeeringConnections command. Multipath resilience replicates the traffic of an inter-Region VPC peering
 * connection across multiple network paths. You can allow multipath resilience for your side of the connection if both
 * of its Regions are supported. It takes effect only when both the requester and the accepter allow it. Additional
 * charges apply when multipath resilience is in effect. For more information, see Amazon VPC pricing. To check whether
 * multipath resilience is in effect, use DescribeVpcPeeringConnections and check multipathResilienceStatus.
 */
final class ModifyVpcPeeringConnectionOptionsOperation implements OperationInterface
{
    public const NAME = 'ModifyVpcPeeringConnectionOptions';
    public const ID = 'com.amazonaws.ec2#ModifyVpcPeeringConnectionOptions';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyVpcPeeringConnectionOptionsRequest::class;
    public const OUTPUT_CLASS = ModifyVpcPeeringConnectionOptionsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyVpcPeeringConnectionOptions';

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
            id: 'com.amazonaws.ec2#ModifyVpcPeeringConnectionOptions',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyVpcPeeringConnectionOptionsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyVpcPeeringConnectionOptionsResult::schema();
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
        return ModifyVpcPeeringConnectionOptionsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyVpcPeeringConnectionOptionsResult::fromMembers($members);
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
