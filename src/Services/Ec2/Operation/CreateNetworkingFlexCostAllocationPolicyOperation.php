<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateNetworkingFlexCostAllocationPolicyRequest;
use Aws\Services\Ec2\Output\CreateNetworkingFlexCostAllocationPolicyResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a flex cost allocation policy for Networking Flexible Cost Allocation (FCA), a feature of Amazon Virtual
 * Private Cloud (Amazon VPC). The policy allocates the charges of a shared networking resource at the reporting
 * granularity that you specify. You can create a policy for one of the following resource types: NAT gateways, Amazon
 * VPC peering connections, or EC2 instances. Policies can allocate data transfer charges for all three types, and data
 * processing charges for NAT gateways. You can have up to 100 policies per account in each Amazon Web Services Region,
 * plus one additional policy per network resource type created by a declarative policy, for a maximum of 103 policies
 * in an Amazon Web Services Region.
 */
final class CreateNetworkingFlexCostAllocationPolicyOperation implements OperationInterface
{
    public const NAME = 'CreateNetworkingFlexCostAllocationPolicy';
    public const ID = 'com.amazonaws.ec2#CreateNetworkingFlexCostAllocationPolicy';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateNetworkingFlexCostAllocationPolicyRequest::class;
    public const OUTPUT_CLASS = CreateNetworkingFlexCostAllocationPolicyResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateNetworkingFlexCostAllocationPolicy';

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
            id: 'com.amazonaws.ec2#CreateNetworkingFlexCostAllocationPolicy',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateNetworkingFlexCostAllocationPolicyRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateNetworkingFlexCostAllocationPolicyResult::schema();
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
        return CreateNetworkingFlexCostAllocationPolicyRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateNetworkingFlexCostAllocationPolicyResult::fromMembers($members);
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
