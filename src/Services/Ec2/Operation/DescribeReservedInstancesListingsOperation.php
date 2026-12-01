<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\DescribeReservedInstancesListingsRequest;
use Aws\Services\Ec2\Output\DescribeReservedInstancesListingsResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Describes your account's Reserved Instance listings in the Reserved Instance Marketplace. The Reserved Instance
 * Marketplace matches sellers who want to resell Reserved Instance capacity that they no longer need with buyers who
 * want to purchase additional capacity. Reserved Instances bought and sold through the Reserved Instance Marketplace
 * work like any other Reserved Instances. As a seller, you choose to list some or all of your Reserved Instances, and
 * you specify the upfront price to receive for them. Your Reserved Instances are then listed in the Reserved Instance
 * Marketplace and are available for purchase. As a buyer, you specify the configuration of the Reserved Instance to
 * purchase, and the Marketplace matches what you're searching for with what's available. The Marketplace first sells
 * the lowest priced Reserved Instances to you, and continues to sell available Reserved Instance listings to you until
 * your demand is met. You are charged based on the total price of all of the listings that you purchase. For more
 * information, see Sell in the Reserved Instance Marketplace in the Amazon EC2 User Guide. The order of the elements in
 * the response, including those within nested structures, might vary. Applications should not assume the elements
 * appear in a particular order.
 */
final class DescribeReservedInstancesListingsOperation implements OperationInterface
{
    public const NAME = 'DescribeReservedInstancesListings';
    public const ID = 'com.amazonaws.ec2#DescribeReservedInstancesListings';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = DescribeReservedInstancesListingsRequest::class;
    public const OUTPUT_CLASS = DescribeReservedInstancesListingsResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'DescribeReservedInstancesListings';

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
            id: 'com.amazonaws.ec2#DescribeReservedInstancesListings',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return DescribeReservedInstancesListingsRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return DescribeReservedInstancesListingsResult::schema();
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
        return DescribeReservedInstancesListingsRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return DescribeReservedInstancesListingsResult::fromMembers($members);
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
