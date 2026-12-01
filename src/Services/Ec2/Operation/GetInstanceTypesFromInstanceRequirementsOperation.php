<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\GetInstanceTypesFromInstanceRequirementsRequest;
use Aws\Services\Ec2\Output\GetInstanceTypesFromInstanceRequirementsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Returns a list of instance types with the specified instance attributes. You can use the response to preview the
 * instance types without launching instances. Note that the response does not consider capacity. When you specify
 * multiple parameters, you get instance types that satisfy all of the specified parameters. If you specify multiple
 * values for a parameter, you get instance types that satisfy any of the specified values. For more information, see
 * Preview instance types with specified attributes, Specify attributes for instance type selection for EC2 Fleet or
 * Spot Fleet, and Spot placement score in the Amazon EC2 User Guide, and Creating mixed instance groups using
 * attribute-based instance type selection in the Amazon EC2 Auto Scaling User Guide.
 */
final class GetInstanceTypesFromInstanceRequirementsOperation implements OperationInterface
{
    public const NAME = 'GetInstanceTypesFromInstanceRequirements';
    public const ID = 'com.amazonaws.ec2#GetInstanceTypesFromInstanceRequirements';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = GetInstanceTypesFromInstanceRequirementsRequest::class;
    public const OUTPUT_CLASS = GetInstanceTypesFromInstanceRequirementsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'GetInstanceTypesFromInstanceRequirements';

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
            id: 'com.amazonaws.ec2#GetInstanceTypesFromInstanceRequirements',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'InstanceTypes',
                    'pageSize' => 'MaxResults'
                ]
            ]
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return GetInstanceTypesFromInstanceRequirementsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return GetInstanceTypesFromInstanceRequirementsResult::schema();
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
        return GetInstanceTypesFromInstanceRequirementsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return GetInstanceTypesFromInstanceRequirementsResult::fromMembers($members);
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
