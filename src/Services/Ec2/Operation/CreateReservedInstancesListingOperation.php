<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\CreateReservedInstancesListingRequest;
use Aws\Services\Ec2\Output\CreateReservedInstancesListingResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Creates a listing for Amazon EC2 Standard Reserved Instances to be sold in the Reserved Instance Marketplace. You can
 * submit one Standard Reserved Instance listing at a time. To get a list of your Standard Reserved Instances, you can
 * use the DescribeReservedInstances operation. Only Standard Reserved Instances can be sold in the Reserved Instance
 * Marketplace. Convertible Reserved Instances cannot be sold. The Reserved Instance Marketplace matches sellers who
 * want to resell Standard Reserved Instance capacity that they no longer need with buyers who want to purchase
 * additional capacity. Reserved Instances bought and sold through the Reserved Instance Marketplace work like any other
 * Reserved Instances. To sell your Standard Reserved Instances, you must first register as a seller in the Reserved
 * Instance Marketplace. After completing the registration process, you can create a Reserved Instance Marketplace
 * listing of some or all of your Standard Reserved Instances, and specify the upfront price to receive for them. Your
 * Standard Reserved Instance listings then become available for purchase. To view the details of your Standard Reserved
 * Instance listing, you can use the DescribeReservedInstancesListings operation. For more information, see Sell in the
 * Reserved Instance Marketplace in the Amazon EC2 User Guide.
 */
final class CreateReservedInstancesListingOperation implements OperationInterface
{
    public const NAME = 'CreateReservedInstancesListing';
    public const ID = 'com.amazonaws.ec2#CreateReservedInstancesListing';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = CreateReservedInstancesListingRequest::class;
    public const OUTPUT_CLASS = CreateReservedInstancesListingResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'CreateReservedInstancesListing';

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
            id: 'com.amazonaws.ec2#CreateReservedInstancesListing',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return CreateReservedInstancesListingRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return CreateReservedInstancesListingResult::schema();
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
        return CreateReservedInstancesListingRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return CreateReservedInstancesListingResult::fromMembers($members);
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
