<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeInstanceCreditSpecificationsRequest;
use Aws\Services\Ec2\Output\DescribeInstanceCreditSpecificationsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes the credit option for CPU usage of the specified burstable performance instances. The credit options are
 * standard and unlimited. If you do not specify an instance ID, Amazon EC2 returns burstable performance instances with
 * the unlimited credit option, as well as instances that were previously configured as T2, T3, and T3a with the
 * unlimited credit option. For example, if you resize a T2 instance, while it is configured as unlimited, to an M4
 * instance, Amazon EC2 returns the M4 instance. If you specify one or more instance IDs, Amazon EC2 returns the credit
 * option (standard or unlimited) of those instances. If you specify an instance ID that is not a burstable performance
 * instance, Amazon EC2 returns the standard credit option. Recently terminated instances might appear in the returned
 * results. This interval is usually less than one hour. If an Availability Zone is experiencing a service disruption
 * and you specify instance IDs in the affected zone, or do not specify any instance IDs at all, the call fails. If you
 * specify only instance IDs in an unaffected zone, the call works normally. For more information, see Burstable
 * performance instances in the Amazon EC2 User Guide.
 */
final class DescribeInstanceCreditSpecificationsOperation implements OperationInterface
{
    public const NAME = 'DescribeInstanceCreditSpecifications';
    public const ID = 'com.amazonaws.ec2#DescribeInstanceCreditSpecifications';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeInstanceCreditSpecificationsRequest::class;
    public const OUTPUT_CLASS = DescribeInstanceCreditSpecificationsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeInstanceCreditSpecifications';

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
            id: 'com.amazonaws.ec2#DescribeInstanceCreditSpecifications',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'InstanceCreditSpecifications',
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
        return DescribeInstanceCreditSpecificationsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeInstanceCreditSpecificationsResult::schema();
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
        return DescribeInstanceCreditSpecificationsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeInstanceCreditSpecificationsResult::fromMembers($members);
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
