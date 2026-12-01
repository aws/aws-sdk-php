<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateVpcPeeringConnectionRequest;
use Aws\Services\Ec2\Output\CreateVpcPeeringConnectionResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Requests a VPC peering connection between two VPCs: a requester VPC that you own and an accepter VPC with which to
 * create the connection. The accepter VPC can belong to another Amazon Web Services account and can be in a different
 * Region to the requester VPC. The requester VPC and accepter VPC cannot have overlapping CIDR blocks. Limitations and
 * rules apply to a VPC peering connection. For more information, see the VPC peering limitations in the VPC Peering
 * Guide. The owner of the accepter VPC must accept the peering request to activate the peering connection. The VPC
 * peering connection request expires after 7 days, after which it cannot be accepted or rejected. Multipath resilience
 * replicates the traffic of an inter-Region VPC peering connection across multiple network paths. If you create a VPC
 * peering connection request between VPCs with overlapping CIDR blocks, the VPC peering connection has a status of
 * failed.
 */
final class CreateVpcPeeringConnectionOperation implements OperationInterface
{
    public const NAME = 'CreateVpcPeeringConnection';
    public const ID = 'com.amazonaws.ec2#CreateVpcPeeringConnection';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateVpcPeeringConnectionRequest::class;
    public const OUTPUT_CLASS = CreateVpcPeeringConnectionResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateVpcPeeringConnection';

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
            id: 'com.amazonaws.ec2#CreateVpcPeeringConnection',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateVpcPeeringConnectionRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateVpcPeeringConnectionResult::schema();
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
        return CreateVpcPeeringConnectionRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateVpcPeeringConnectionResult::fromMembers($members);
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
