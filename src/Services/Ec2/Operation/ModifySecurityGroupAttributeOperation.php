<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ModifySecurityGroupAttributeRequest;
use Aws\Services\Ec2\Output\ModifySecurityGroupAttributeResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Modifies an attribute of the specified security group. To modify the maximum number of inbound or outbound rules,
 * specify MaxRules. If you don't specify an attribute, the request fails. Use MaxRules to set a limit for one security
 * group that differs from your quota for inbound or outbound rules per security group. The value applies separately to
 * IPv4 inbound, IPv4 outbound, IPv6 inbound, and IPv6 outbound rules. The update is asynchronous. The operation returns
 * maxRulesUpdate with a status of modify-in-progress. To check the result, use DescribeSecurityGroups. The update fails
 * if the security group has more rules than the new value, or if a network interface that uses the security group would
 * exceed its quota for security group rules per network interface. If another update is in progress, the request fails
 * with an IncorrectState error. To remove MaxRules, use ResetSecurityGroupAttribute. For more information about
 * MaxRules and security group quotas, see Amazon VPC quotas in the Amazon VPC User Guide.
 */
final class ModifySecurityGroupAttributeOperation implements OperationInterface
{
    public const NAME = 'ModifySecurityGroupAttribute';
    public const ID = 'com.amazonaws.ec2#ModifySecurityGroupAttribute';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ModifySecurityGroupAttributeRequest::class;
    public const OUTPUT_CLASS = ModifySecurityGroupAttributeResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ModifySecurityGroupAttribute';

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
            id: 'com.amazonaws.ec2#ModifySecurityGroupAttribute',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ModifySecurityGroupAttributeRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ModifySecurityGroupAttributeResult::schema();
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
        return ModifySecurityGroupAttributeRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ModifySecurityGroupAttributeResult::fromMembers($members);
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
