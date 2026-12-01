<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeReservedInstancesOfferingsRequest;
use Aws\Services\Ec2\Output\DescribeReservedInstancesOfferingsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes Reserved Instance offerings that are available for purchase. With Reserved Instances, you purchase the
 * right to launch instances for a period of time. During that time period, you do not receive insufficient capacity
 * errors, and you pay a lower usage rate than the rate charged for On-Demand instances for the actual time used. If you
 * have listed your own Reserved Instances for sale in the Reserved Instance Marketplace, they will be excluded from
 * these results. This is to ensure that you do not purchase your own Reserved Instances. For more information, see Sell
 * in the Reserved Instance Marketplace in the Amazon EC2 User Guide. The order of the elements in the response,
 * including those within nested structures, might vary. Applications should not assume the elements appear in a
 * particular order.
 */
final class DescribeReservedInstancesOfferingsOperation implements OperationInterface
{
    public const NAME = 'DescribeReservedInstancesOfferings';
    public const ID = 'com.amazonaws.ec2#DescribeReservedInstancesOfferings';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeReservedInstancesOfferingsRequest::class;
    public const OUTPUT_CLASS = DescribeReservedInstancesOfferingsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeReservedInstancesOfferings';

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
            id: 'com.amazonaws.ec2#DescribeReservedInstancesOfferings',
            type: ShapeType::Operation,
            traits: [
                Schema::T_PAGINATED => [
                    'inputToken' => 'NextToken',
                    'outputToken' => 'NextToken',
                    'items' => 'ReservedInstancesOfferings',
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
        return DescribeReservedInstancesOfferingsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeReservedInstancesOfferingsResult::schema();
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
        return DescribeReservedInstancesOfferingsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeReservedInstancesOfferingsResult::fromMembers($members);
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
