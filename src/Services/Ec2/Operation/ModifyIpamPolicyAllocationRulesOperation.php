<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifyIpamPolicyAllocationRulesRequest;
use Aws\Services\Ec2\Output\ModifyIpamPolicyAllocationRulesResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies the allocation rules in an IPAM policy. An IPAM policy is a set of rules that define how public IPv4
 * addresses from IPAM pools are allocated to Amazon Web Services resources. Each rule maps an Amazon Web Services
 * service to IPAM pools that the service will use to get IP addresses. A single policy can have multiple rules and be
 * applied to multiple Amazon Web Services Regions. If the IPAM pool run out of addresses then the services fallback to
 * Amazon-provided IP addresses. A policy can be applied to an individual Amazon Web Services account or an entity
 * within Amazon Web Services Organizations. Allocation rules are optional configurations within an IPAM policy that map
 * Amazon Web Services resource types to specific IPAM pools. If no rules are defined, the resource types default to
 * using Amazon-provided IP addresses.
 */
final class ModifyIpamPolicyAllocationRulesOperation implements OperationInterface
{
    public const NAME = 'ModifyIpamPolicyAllocationRules';
    public const ID = 'com.amazonaws.ec2#ModifyIpamPolicyAllocationRules';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifyIpamPolicyAllocationRulesRequest::class;
    public const OUTPUT_CLASS = ModifyIpamPolicyAllocationRulesResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifyIpamPolicyAllocationRules';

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
            id: 'com.amazonaws.ec2#ModifyIpamPolicyAllocationRules',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifyIpamPolicyAllocationRulesRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifyIpamPolicyAllocationRulesResult::schema();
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
        return ModifyIpamPolicyAllocationRulesRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifyIpamPolicyAllocationRulesResult::fromMembers($members);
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
