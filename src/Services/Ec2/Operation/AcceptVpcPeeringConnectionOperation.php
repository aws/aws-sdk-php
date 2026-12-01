<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AcceptVpcPeeringConnectionRequest;
use Aws\Services\Ec2\Output\AcceptVpcPeeringConnectionResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Accept a VPC peering connection request. To accept a request, the VPC peering connection must be in the
 * pending-acceptance state, and you must be the owner of the peer VPC. Use DescribeVpcPeeringConnections to view your
 * outstanding VPC peering connection requests. For an inter-Region VPC peering connection request, you must accept the
 * VPC peering connection in the Region of the accepter VPC. If the requester allows multipath resilience, accepting the
 * request also allows multipath resilience for the accepter VPC, and the multipathResilienceStatus of the VPC peering
 * connection becomes enabled. Additional charges apply. For more information, see Amazon VPC pricing. To stop allowing
 * multipath resilience for the accepter VPC, use ModifyVpcPeeringConnectionOptions and set AllowMultipathResilience to
 * false.
 */
final class AcceptVpcPeeringConnectionOperation implements OperationInterface
{
    public const NAME = 'AcceptVpcPeeringConnection';
    public const ID = 'com.amazonaws.ec2#AcceptVpcPeeringConnection';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AcceptVpcPeeringConnectionRequest::class;
    public const OUTPUT_CLASS = AcceptVpcPeeringConnectionResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AcceptVpcPeeringConnection';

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
            id: 'com.amazonaws.ec2#AcceptVpcPeeringConnection',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AcceptVpcPeeringConnectionRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AcceptVpcPeeringConnectionResult::schema();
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
        return AcceptVpcPeeringConnectionRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AcceptVpcPeeringConnectionResult::fromMembers($members);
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
