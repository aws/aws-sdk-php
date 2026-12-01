<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ValidateSecurityGroupQuotasForInterfaceRequest;
use Aws\Services\Ec2\Output\ValidateSecurityGroupQuotasForInterfaceResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Validates whether the specified security groups can be associated with a single network interface. The operation
 * checks Amazon Virtual Private Cloud (Amazon VPC) quotas. It checks inbound or outbound rules per security group and
 * security groups per network interface. Only authorized Amazon Web Services services can call this operation. For more
 * information about security group quotas, see Amazon VPC quotas in the Amazon VPC User Guide.
 */
final class ValidateSecurityGroupQuotasForInterfaceOperation implements OperationInterface
{
    public const NAME = 'ValidateSecurityGroupQuotasForInterface';
    public const ID = 'com.amazonaws.ec2#ValidateSecurityGroupQuotasForInterface';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ValidateSecurityGroupQuotasForInterfaceRequest::class;
    public const OUTPUT_CLASS = ValidateSecurityGroupQuotasForInterfaceResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ValidateSecurityGroupQuotasForInterface';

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
            id: 'com.amazonaws.ec2#ValidateSecurityGroupQuotasForInterface',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ValidateSecurityGroupQuotasForInterfaceRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ValidateSecurityGroupQuotasForInterfaceResult::schema();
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
        return ValidateSecurityGroupQuotasForInterfaceRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ValidateSecurityGroupQuotasForInterfaceResult::fromMembers($members);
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
