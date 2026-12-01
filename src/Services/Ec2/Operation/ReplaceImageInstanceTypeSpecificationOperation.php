<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\ReplaceImageInstanceTypeSpecificationRequest;
use Aws\Services\Ec2\Output\ReplaceImageInstanceTypeSpecificationResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Replaces or removes the instance type specification for an AMI. The instance type specification defines which
 * instance types are compatible with the AMI. When you launch an instance using RunInstances, Amazon EC2 validates the
 * requested instance type against the AMI's instance type specification. If the instance type is not compatible, the
 * request fails with an InvalidParameterCombination error. You can specify supported instance types, unsupported
 * instance types, or both. The evaluation logic is as follows: No specification set – all instance types are allowed.
 * Only UnsupportedInstanceTypes set – All instance types are allowed except those that match the unsupported list.
 * SupportedInstanceTypes set – The instance type must match the supported list and must not match the unsupported
 * list. Instance type entries support wildcard patterns using * (for example, t3.* matches all t3 sizes). To remove an
 * existing instance type specification, omit the InstanceTypeSpecification parameter or set it to null. To set the
 * instance type specification, you must be the AMI owner. You cannot set an instance type specification on an AMI that
 * is listed in Amazon Web Services Marketplace, and you cannot list an AMI in Amazon Web Services Marketplace if it has
 * an instance type specification set.
 */
final class ReplaceImageInstanceTypeSpecificationOperation implements OperationInterface
{
    public const NAME = 'ReplaceImageInstanceTypeSpecification';
    public const ID = 'com.amazonaws.ec2#ReplaceImageInstanceTypeSpecification';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = ReplaceImageInstanceTypeSpecificationRequest::class;
    public const OUTPUT_CLASS = ReplaceImageInstanceTypeSpecificationResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'ReplaceImageInstanceTypeSpecification';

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
            id: 'com.amazonaws.ec2#ReplaceImageInstanceTypeSpecification',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return ReplaceImageInstanceTypeSpecificationRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return ReplaceImageInstanceTypeSpecificationResult::schema();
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
        return ReplaceImageInstanceTypeSpecificationRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return ReplaceImageInstanceTypeSpecificationResult::fromMembers($members);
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
