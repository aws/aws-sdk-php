<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Aws\Services\Ec2\Operation;

use Aws\Services\Ec2\Exception\Ec2Exception;
use Aws\Services\Ec2\Input\PurchaseReservedInstancesOfferingRequest;
use Aws\Services\Ec2\Output\PurchaseReservedInstancesOfferingResult;
use Smithy\Core\Serde\Schema;
use Smithy\Core\Serde\SerializableStructInterface;
use Smithy\Core\Shape\OperationInterface;
use Smithy\Core\Shape\ShapeType;

/**
 * Purchases a Reserved Instance for use with your account. With Reserved Instances, you pay a lower hourly rate
 * compared to On-Demand instance pricing. Use DescribeReservedInstancesOfferings to get a list of Reserved Instance
 * offerings that match your specifications. After you've purchased a Reserved Instance, you can check for your new
 * Reserved Instance with DescribeReservedInstances. To queue a purchase for a future date and time, specify a purchase
 * time. If you do not specify a purchase time, the default is the current time. For more information, see Reserved
 * Instances and Sell in the Reserved Instance Marketplace in the Amazon EC2 User Guide.
 */
final class PurchaseReservedInstancesOfferingOperation implements OperationInterface
{
    public const NAME = 'PurchaseReservedInstancesOffering';
    public const ID = 'com.amazonaws.ec2#PurchaseReservedInstancesOffering';
    public const SERVICE_ID = 'com.amazonaws.ec2#AmazonEC2';
    public const INPUT_CLASS = PurchaseReservedInstancesOfferingRequest::class;
    public const OUTPUT_CLASS = PurchaseReservedInstancesOfferingResult::class;
    public const AUTH_SCHEMES = [
        'aws.auth#sigv4'
    ];
    public const ERRORS = [];
    public const TARGET = 'PurchaseReservedInstancesOffering';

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
            id: 'com.amazonaws.ec2#PurchaseReservedInstancesOffering',
            type: ShapeType::Operation
        );
    }

    public function getSchema(): Schema
    {
        return self::schema();
    }

    public static function inputSchema(): Schema
    {
        return PurchaseReservedInstancesOfferingRequest::schema();
    }

    public function getInputSchema(): Schema
    {
        return self::inputSchema();
    }

    public static function outputSchema(): Schema
    {
        return PurchaseReservedInstancesOfferingResult::schema();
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
        return PurchaseReservedInstancesOfferingRequest::fromMembers($members);
    }

    public function createOutput(array $members): SerializableStructInterface
    {
        return PurchaseReservedInstancesOfferingResult::fromMembers($members);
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
