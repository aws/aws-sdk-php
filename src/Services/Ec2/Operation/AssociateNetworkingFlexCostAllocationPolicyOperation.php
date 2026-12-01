<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\AssociateNetworkingFlexCostAllocationPolicyRequest;
use Aws\Services\Ec2\Output\AssociateNetworkingFlexCostAllocationPolicyResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Associates a flex cost allocation policy with one or more network resources. You can associate the policy directly
 * with specific resources by resource ID, or you can associate it with a scope of resources in an account, Amazon VPC,
 * or subnet. The following limits apply: A request can associate up to 20 resources. A policy can have up to 100 active
 * associations. A network resource can have only one active association, across all policies. If a resource is already
 * associated, the response includes it in the failures with the code ResourceAlreadyAssociated.
 */
final class AssociateNetworkingFlexCostAllocationPolicyOperation implements OperationInterface
{
    public const NAME = 'AssociateNetworkingFlexCostAllocationPolicy';
    public const ID = 'com.amazonaws.ec2#AssociateNetworkingFlexCostAllocationPolicy';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = AssociateNetworkingFlexCostAllocationPolicyRequest::class;
    public const OUTPUT_CLASS = AssociateNetworkingFlexCostAllocationPolicyResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'AssociateNetworkingFlexCostAllocationPolicy';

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
            id: 'com.amazonaws.ec2#AssociateNetworkingFlexCostAllocationPolicy',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return AssociateNetworkingFlexCostAllocationPolicyRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return AssociateNetworkingFlexCostAllocationPolicyResult::schema();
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
        return AssociateNetworkingFlexCostAllocationPolicyRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return AssociateNetworkingFlexCostAllocationPolicyResult::fromMembers($members);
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
