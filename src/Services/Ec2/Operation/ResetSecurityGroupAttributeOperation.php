<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ResetSecurityGroupAttributeRequest;
use Aws\Services\Ec2\Output\ResetSecurityGroupAttributeResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Resets an attribute of the specified security group to its default value. To reset MaxRules and use your
 * account-level quota for inbound or outbound rules per security group, specify maxRules for Attribute. The reset is
 * asynchronous. To check the result, use DescribeSecurityGroups. The reset fails if the security group has more rules
 * than that quota, or if a network interface that uses the security group would exceed one of its security group
 * quotas. If another update is in progress, the request fails with an IncorrectState error. For more information about
 * MaxRules and security group quotas, see Amazon VPC quotas in the Amazon VPC User Guide.
 */
final class ResetSecurityGroupAttributeOperation implements OperationInterface
{
    public const NAME = 'ResetSecurityGroupAttribute';
    public const ID = 'com.amazonaws.ec2#ResetSecurityGroupAttribute';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ResetSecurityGroupAttributeRequest::class;
    public const OUTPUT_CLASS = ResetSecurityGroupAttributeResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ResetSecurityGroupAttribute';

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
            id: 'com.amazonaws.ec2#ResetSecurityGroupAttribute',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ResetSecurityGroupAttributeRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ResetSecurityGroupAttributeResult::schema();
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
        return ResetSecurityGroupAttributeRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ResetSecurityGroupAttributeResult::fromMembers($members);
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
